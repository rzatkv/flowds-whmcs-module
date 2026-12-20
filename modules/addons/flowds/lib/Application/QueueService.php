<?php
/**
 * FlowDS WHMCS module — traffic queue hook logic.
 *
 *  - processCron (AfterCronJob): the dedicated queue processor.
 *    WHMCS has no public API to register a custom cron task, so the
 *    queue is processed on every WHMCS cron run (system cron every
 *    5 minutes), a small batch at a time, one purchase at a time
 *    inside QueueRepository::processBatch.
 *  - dailyReconcile (DailyCronJob): Active flowdstraffic addon
 *    instances with no queue row are enqueued (covers a missed
 *    provisioning or a hook that was not yet registered when the
 *    addon was bought).
 *  - addonActivation (AddonActivation): backup enqueue with the
 *    same idempotency key as the traffic module's CreateAccount, so
 *    traffic is never granted twice. AddonActivated is deliberately
 *    NOT used for granting: it also fires on manual admin status
 *    changes.
 *  - validateCheckout (ShoppingCartValidateCheckout): best-effort
 *    early block when a traffic addon is being bought for an
 *    existing, non-active service. The authoritative enforcement is
 *    CreateAccount in the traffic module; the cart hook only blocks
 *    when it can positively identify the addon and its parent
 *    service, and otherwise stays silent rather than risk breaking
 *    checkout for unrelated purchases.
 *
 * Every entry point is wrapped in try/catch and never throws: a
 * FlowDS failure must not break WHMCS cron, checkout or order
 * automation. Log lines never contain the API key or other secrets.
 */

namespace WHMCS\Module\Addon\Flowds\Application;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Database\Capsule;
use WHMCS\Module\Addon\Flowds\Repository\QueueRepository;
use WHMCS\Module\Addon\Flowds\Support\Config;

final class QueueService
{
    /**
     * Dedicated queue processing: every WHMCS cron run, small batch,
     * applied one-by-one inside the queue processor.
     */
    public static function processCron(): void
    {
        try {
            QueueRepository::ensureTables();
            $result = QueueRepository::processBatch(5);
            if (is_array($result)) {
                $summary = [];
                foreach ($result as $key => $value) {
                    if (is_numeric($value)) {
                        $summary[] = $key . '=' . $value;
                    }
                }
                if ($summary) {
                    self::log('traffic queue processed: ' . implode(', ', $summary));
                }
            }
        } catch (\Throwable $e) {
            self::log('traffic queue processing error: ' . $e->getMessage());
        }
    }

    /**
     * Daily reconciliation: Active traffic addon instances whose parent
     * service is Active but which have no queue row get enqueued.
     * Bounded per run; anything left over is picked up the next day
     * (and enqueue is idempotent, so overlap is harmless).
     */
    public static function dailyReconcile(): void
    {
        try {
            QueueRepository::ensureTables();

            $query = Capsule::table('tblhostingaddons')
                ->join('tbladdons', 'tbladdons.id', '=', 'tblhostingaddons.addonid')
                ->join('tblhosting', 'tblhosting.id', '=', 'tblhostingaddons.hostingid')
                ->where('tbladdons.module', 'flowdstraffic')
                ->where('tblhostingaddons.status', 'Active')
                ->where('tblhosting.domainstatus', 'Active');

            $queueIdColumn = self::queueColumn([
                'hostingaddon_id', 'hosting_addon_id', 'hostingaddonid',
                'hosting_addonid', 'addon_instance_id',
            ]);
            if ($queueIdColumn !== null) {
                $query->leftJoin(
                    'mod_flowds_queue',
                    'mod_flowds_queue.' . $queueIdColumn,
                    '=',
                    'tblhostingaddons.id'
                )->whereNull('mod_flowds_queue.id');
            }
            // Without a recognisable queue column we still enqueue:
            // idempotency makes already-queued purchases a no-op.

            $rows = $query
                ->select('tblhostingaddons.*')
                ->orderBy('tblhostingaddons.id')
                ->limit(100)
                ->get();

            $enqueued = 0;
            foreach ($rows as $row) {
                try {
                    if (self::enqueueTraffic($row)) {
                        $enqueued++;
                    }
                } catch (\Throwable $e) {
                    self::log('daily reconciliation error for traffic addon #'
                        . (int) $row->id . ': ' . $e->getMessage());
                }
            }
            if ($enqueued > 0) {
                self::log('daily reconciliation enqueued ' . $enqueued . ' traffic purchase(s)');
            }
        } catch (\Throwable $e) {
            self::log('daily reconciliation error: ' . $e->getMessage());
        }
    }

    /**
     * Backup enqueue when a traffic addon is activated through invoice
     * payment / order acceptance. Same idempotency key as CreateAccount,
     * so this can never grant the traffic twice.
     */
    public static function addonActivation($vars): void
    {
        try {
            if (!is_array($vars)) {
                return;
            }
            $row = null;
            foreach (['hostingaddonid', 'hosting_addon_id', 'id'] as $key) {
                $candidate = self::number(isset($vars[$key]) ? $vars[$key] : null);
                if ($candidate !== null && $candidate > 0) {
                    $found = Capsule::table('tblhostingaddons')
                        ->where('id', (int) $candidate)
                        ->first();
                    if ($found) {
                        $row = $found;
                        break;
                    }
                }
            }

            if (!$row) {
                // Fall back to service + addon definition, newest first.
                $serviceId = self::number(isset($vars['serviceid']) ? $vars['serviceid'] : null);
                if ($serviceId === null) {
                    $serviceId = self::number(isset($vars['hostingid']) ? $vars['hostingid'] : null);
                }
                $addonId = self::number(isset($vars['addonid']) ? $vars['addonid'] : null);
                if ($serviceId !== null && $addonId !== null) {
                    $row = Capsule::table('tblhostingaddons')
                        ->where('hostingid', (int) $serviceId)
                        ->where('addonid', (int) $addonId)
                        ->orderBy('id', 'desc')
                        ->first();
                }
            }

            if (!$row || !self::isTrafficAddon(isset($row->addonid) ? $row->addonid : null)) {
                return;
            }

            self::enqueueTraffic($row);
        } catch (\Throwable $e) {
            self::log('AddonActivation backup enqueue error: ' . $e->getMessage());
        }
    }

    /**
     * Best-effort checkout validation: block buying a traffic addon for
     * an existing service that is not Active (or not the buyer's).
     * Returns an array of error strings per the WHMCS hook contract;
     * an empty array allows checkout. Only positively identified
     * addon-for-existing-service cart entries are checked — an addon
     * bought together with a new product has no parent service yet and
     * is enforced later by CreateAccount instead.
     */
    public static function validateCheckout($vars): array
    {
        try {
            $cart = isset($_SESSION['cart']) && is_array($_SESSION['cart'])
                ? $_SESSION['cart']
                : null;
            if ($cart === null && is_array($vars) && isset($vars['cart']) && is_array($vars['cart'])) {
                $cart = $vars['cart'];
            }
            if ($cart === null) {
                return [];
            }

            // Collect [addonId, serviceId] pairs from cart entries that
            // reference both an addon definition and an existing service.
            $pairs = [];
            $scan = function ($node) use (&$scan, &$pairs) {
                if (!is_array($node)) {
                    return;
                }
                $addonId = null;
                foreach (['addonid', 'addon_id', 'aid'] as $key) {
                    if (isset($node[$key])) {
                        $addonId = self::number($node[$key]);
                        break;
                    }
                }
                $serviceId = null;
                foreach (['serviceid', 'service_id', 'hostingid', 'hosting_id'] as $key) {
                    if (isset($node[$key])) {
                        $serviceId = self::number($node[$key]);
                        break;
                    }
                }
                if ($addonId !== null && $addonId > 0 && $serviceId !== null && $serviceId > 0) {
                    $pairs[(int) $addonId . ':' . (int) $serviceId] = [(int) $addonId, (int) $serviceId];
                }
                foreach ($node as $child) {
                    if (is_array($child)) {
                        $scan($child);
                    }
                }
            };
            $scan($cart);

            if (!$pairs) {
                return [];
            }

            $sessionUserId = isset($_SESSION['uid'])
                ? self::number($_SESSION['uid'])
                : null;

            foreach ($pairs as $pair) {
                list($addonId, $serviceId) = $pair;
                if (!self::isTrafficAddon($addonId)) {
                    continue;
                }
                $parent = Capsule::table('tblhosting')
                    ->where('id', $serviceId)
                    ->first();
                if (!$parent
                    || !isset($parent->domainstatus)
                    || strcasecmp((string) $parent->domainstatus, 'Active') !== 0
                    || ($sessionUserId !== null && $sessionUserId > 0
                        && isset($parent->userid)
                        && (int) $parent->userid !== (int) $sessionUserId)) {
                    return [self::cartError()];
                }
            }

            return [];
        } catch (\Throwable $e) {
            // Never break checkout because of this check; CreateAccount
            // remains the authoritative enforcement point.
            self::log('cart validation error: ' . $e->getMessage());
            return [];
        }
    }

    /** Log without secrets; never let logging break a hook. */
    private static function log(string $message): void
    {
        if (function_exists('logActivity')) {
            try {
                logActivity('FlowDS: ' . $message);
            } catch (\Throwable $e) {
                // Ignore: logging must never break cron/checkout.
            }
        }
    }

    /** Parse a number that may contain Persian/Arabic digits. */
    private static function number($value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        if (!is_string($value)) {
            return null;
        }
        $value = strtr(trim($value), [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '٫' => '.', '٬' => '', ',' => '', ' ' => '',
        ]);
        if ($value === '' || !is_numeric($value)) {
            return null;
        }
        return (float) $value;
    }

    /**
     * Traffic amount (GB) for a purchased addon instance, from the addon
     * custom field named "Traffic GB" («مقدار ترافیک (گیگابایت)»):
     * stored values first (instance, then addon definition), then a numeric
     * fieldoptions value, then the addon product's module config option.
     * Mirrors flowdstraffic_traffic_amount() in the traffic server module.
     */
    private static function trafficAmount($hostingAddonId, $addonId): ?float
    {
        // Amount defined on the module settings tab wins.
        if (!empty($addonId)) {
            $fromSettings = \WHMCS\Module\Addon\Flowds\Repository\SettingsRepository::trafficAddonAmount((int) $addonId);
            if ($fromSettings !== null && $fromSettings > 0) {
                return $fromSettings;
            }
        }
        try {
            $query = Capsule::table('tblcustomfields')
                ->where('type', 'addon')
                ->where(function ($q) {
                    $q->where('fieldname', 'Traffic GB')
                        ->orWhere('fieldname', 'like', 'Traffic GB|%')
                        ->orWhere('fieldname', 'like', '%مقدار ترافیک%');
                });
            if (!empty($addonId)) {
                $query->orderByRaw('CASE WHEN relid = ? THEN 0 ELSE 1 END', [(int) $addonId]);
            }
            $definitions = $query->get();

            foreach ($definitions as $definition) {
                foreach ([$hostingAddonId, $addonId] as $relId) {
                    if (empty($relId)) {
                        continue;
                    }
                    $stored = Capsule::table('tblcustomfieldsvalues')
                        ->where('fieldid', $definition->id)
                        ->where('relid', (int) $relId)
                        ->value('value');
                    $amount = self::number($stored);
                    if ($amount !== null && $amount > 0) {
                        return $amount;
                    }
                }
            }
            foreach ($definitions as $definition) {
                $amount = self::number(isset($definition->fieldoptions) ? $definition->fieldoptions : null);
                if ($amount !== null && $amount > 0) {
                    return $amount;
                }
            }
        } catch (\Throwable $e) {
            // Fall through to the config option below.
        }

        // Module config option fallback stored on the addon product.
        try {
            if (!empty($addonId) && Capsule::schema()->hasColumn('tbladdons', 'configoption1')) {
                $configValue = Capsule::table('tbladdons')
                    ->where('id', (int) $addonId)
                    ->value('configoption1');
                $amount = self::number($configValue);
                if ($amount !== null && $amount > 0) {
                    return $amount;
                }
            }
        } catch (\Throwable $e) {
            // No fallback available.
        }

        return null;
    }

    /**
     * Enqueue one purchased traffic addon instance if its parent service is
     * Active and its amount/quantity are valid. Idempotent via QueueRepository,
     * so calling this from several hooks for the same purchase is safe.
     *
     * @param object $hostingAddon tblhostingaddons row
     * @return bool True when queued (or already queued).
     */
    private static function enqueueTraffic($hostingAddon): bool
    {
        if (!$hostingAddon || empty($hostingAddon->id) || empty($hostingAddon->hostingid)) {
            return false;
        }

        $parent = Capsule::table('tblhosting')
            ->where('id', (int) $hostingAddon->hostingid)
            ->first();
        if (!$parent) {
            self::log('traffic addon #' . (int) $hostingAddon->id . ' skipped: parent service not found');
            return false;
        }
        // Only an active product may buy traffic.
        if (!isset($parent->domainstatus)
            || strcasecmp((string) $parent->domainstatus, 'Active') !== 0) {
            self::log('traffic addon #' . (int) $hostingAddon->id . ' skipped: parent service is not active');
            return false;
        }

        $userId = !empty($hostingAddon->userid)
            ? (int) $hostingAddon->userid
            : (isset($parent->userid) ? (int) $parent->userid : 0);
        if ($userId <= 0) {
            self::log('traffic addon #' . (int) $hostingAddon->id . ' skipped: owner not found');
            return false;
        }

        $amount = self::trafficAmount(
            (int) $hostingAddon->id,
            isset($hostingAddon->addonid) ? (int) $hostingAddon->addonid : null
        );
        if ($amount === null || $amount <= 0) {
            self::log('traffic addon #' . (int) $hostingAddon->id . ' skipped: "Traffic GB" amount missing or invalid');
            return false;
        }

        $qty = self::number(isset($hostingAddon->qty) ? $hostingAddon->qty : null);
        if ($qty === null) {
            $qty = 1.0;
        }
        if ($qty <= 0) {
            self::log('traffic addon #' . (int) $hostingAddon->id . ' skipped: quantity is not positive');
            return false;
        }

        QueueRepository::ensureTables();

        // A previously cancelled/failed row would block re-granting via the
        // idempotency key forever; re-activation requeues it.
        try {
            $existing = Capsule::table('mod_flowds_queue')
                ->where('hostingaddon_id', (int) $hostingAddon->id)
                ->orderBy('id', 'desc')
                ->first();
            if ($existing && isset($existing->status)
                && in_array(strtolower((string) $existing->status), ['cancelled', 'canceled', 'failed'], true)) {
                Capsule::table('mod_flowds_queue')->where('id', $existing->id)->update([
                    'status' => 'pending',
                    'gb' => $amount * $qty,
                    'attempts' => 0,
                    'next_attempt_at' => null,
                    'last_error' => null,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        } catch (\Throwable $e) {
            // enqueueTraffic below still runs; worst case the row stays as-is.
        }

        // Note enqueueTraffic() returns false when the purchase was already
        // queued, so success is proven by the queue row existing, not by
        // the return value alone.
        $result = QueueRepository::enqueueTraffic(
            (int) $hostingAddon->id,
            (int) $hostingAddon->hostingid,
            $userId,
            $amount * $qty
        );

        if (is_array($result) && isset($result['ok']) && $result['ok'] === false) {
            self::log('enqueue failed for traffic addon #' . (int) $hostingAddon->id);
            return false;
        }
        try {
            $queued = Capsule::table('mod_flowds_queue')
                ->where('hostingaddon_id', (int) $hostingAddon->id)
                ->exists();
        } catch (\Throwable $e) {
            $queued = $result !== false;
        }
        if (!$queued) {
            self::log('enqueue failed for traffic addon #' . (int) $hostingAddon->id);
            return false;
        }
        return true;
    }

    /** Is this addon definition handled by the flowdstraffic module? */
    private static function isTrafficAddon($addonId): bool
    {
        if (empty($addonId)) {
            return false;
        }
        try {
            $module = Capsule::table('tbladdons')
                ->where('id', (int) $addonId)
                ->value('module');
            return $module !== null && strcasecmp((string) $module, 'flowdstraffic') === 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** First existing column of mod_flowds_queue among the candidates. */
    private static function queueColumn(array $candidates): ?string
    {
        try {
            $schema = Capsule::schema();
            if (!$schema->hasTable('mod_flowds_queue')) {
                return null;
            }
            foreach ($candidates as $candidate) {
                if ($schema->hasColumn('mod_flowds_queue', $candidate)) {
                    return $candidate;
                }
            }
        } catch (\Throwable $e) {
            return null;
        }
        return null;
    }

    /** Localized cart error, reusing the traffic module's language files. */
    private static function cartError(): string
    {
        $language = '';
        if (!empty($_SESSION['Language'])) {
            $language = strtolower((string) $_SESSION['Language']);
        } elseif (!empty($GLOBALS['CONFIG']['Language'])) {
            $language = strtolower((string) $GLOBALS['CONFIG']['Language']);
        }
        $name = in_array($language, ['farsi', 'persian', 'fa', 'fa_ir', 'fa-ir'], true)
            ? 'farsi'
            : 'english';

        $file = Config::basePath() . '/../../servers/flowdstraffic/lang/' . $name . '.php';
        if (is_file($file)) {
            $_FLOWDSTRAFFICLANG = [];
            include $file;
            if (!empty($_FLOWDSTRAFFICLANG['cart_error_parent_not_active'])) {
                return $_FLOWDSTRAFFICLANG['cart_error_parent_not_active'];
            }
        }
        return 'Traffic addons can only be purchased for an active service.';
    }
}
