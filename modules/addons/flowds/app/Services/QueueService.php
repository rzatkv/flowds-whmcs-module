<?php
/**
 * FlowDS WHMCS module — traffic queue hook logic.
 *
 *  - processCron (AfterCronJob): the dedicated queue processor.
 *    WHMCS has no public API to register a custom cron task, so the
 *    queue is processed on every WHMCS cron run (system cron every
 *    5 minutes), a small batch at a time, one purchase at a time
 *    inside Queue::processBatch.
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

namespace WHMCS\Module\Addon\Flowds\Services;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Models\Addon;
use WHMCS\Module\Addon\Flowds\Models\HostingAddon;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\ModuleConfiguration;
use WHMCS\Database\Capsule;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Support\Config;
use WHMCS\Module\Addon\Flowds\Support\ShamsiDate;

final class QueueService
{
    use Concerns\QueueHooks;




    /** Apply one purchase immediately; queue/cron is only retry fallback. */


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
     * Traffic amount (GB) for a purchased addon instance. The only
     * source is the addon product's Module Settings field "Traffic
     * Amount (GB)", stored by WHMCS as tbladdons.configoption1. The
     * addon has no custom field and the amount is not set anywhere else.
     */
    private static function trafficAmount($hostingAddonId, $addonId): ?float
    {
        if (empty($addonId)) {
            return null;
        }
        try {
            $stored = null;
            if (Capsule::schema()->hasTable('tblmodule_configuration')) {
                $stored = ModuleConfiguration::query()
                    ->where('entity_id', (int) $addonId)
                    ->whereIn('setting_name', ['traffic_amount', 'configoption1'])
                    ->value('value');
            }
            if (($stored === null || $stored === '')
                && Capsule::schema()->hasColumn('tbladdons', 'configoption1')) {
                $stored = Addon::query()
                    ->where('id', (int) $addonId)
                    ->value('configoption1');
            }
        } catch (\Throwable $e) {
            return null;
        }
        $amount = self::number($stored);
        return ($amount !== null && $amount > 0) ? $amount : null;
    }

    /**
     * Enqueue one purchased traffic addon instance if its parent service is
     * Active and its amount/quantity are valid. Idempotent via Queue,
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

        $parent = HostingService::query()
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
            self::log('traffic addon #' . (int) $hostingAddon->id . ' skipped: traffic amount is not set on the ' .
                'addon product Module Settings tab (Traffic Amount GB)');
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

        Queue::ensureTables();

        // A previously cancelled/failed row would block re-granting via the
        // idempotency key forever; re-activation requeues it.
        try {
            $existing = Queue::query()
                ->where('hostingaddon_id', (int) $hostingAddon->id)
                ->orderBy('id', 'desc')
                ->first();
            if ($existing && isset($existing->status)
                && in_array(strtolower((string) $existing->status), ['cancelled', 'canceled', 'failed'], true)) {
                Queue::query()->where('id', $existing->id)->update([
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
        $result = Queue::enqueueTraffic(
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
            $queued = Queue::query()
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
            $module = Addon::query()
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
        $name = Config::settings(null)['language'] === 'english' ? 'english' : 'farsi';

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
