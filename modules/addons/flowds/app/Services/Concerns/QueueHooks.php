<?php
/** QueueHooks — extracted from QueueService; same methods, same behavior. */

namespace WHMCS\Module\Addon\Flowds\Services\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Addon;
use WHMCS\Module\Addon\Flowds\Models\HostingAddon;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\ModuleConfiguration;
use WHMCS\Database\Capsule;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Support\Config;
use WHMCS\Module\Addon\Flowds\Support\ShamsiDate;

trait QueueHooks
{
    /**
     * Dedicated queue processing: every WHMCS cron run, small batch,
     * applied one-by-one inside the queue processor.
     */
    public static function processCron(): void
    {
        try {
            Queue::ensureTables();
            $result = Queue::processBatch(5);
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
            Queue::ensureTables();

            $query = HostingAddon::query()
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
                    $found = HostingAddon::query()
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
                    $row = HostingAddon::query()
                        ->where('hostingid', (int) $serviceId)
                        ->where('addonid', (int) $addonId)
                        ->orderBy('id', 'desc')
                        ->first();
                }
            }

            if (!$row || !self::isTrafficAddon(isset($row->addonid) ? $row->addonid : null)) {
                return;
            }

            if (self::enqueueTraffic($row)) { self::processNow((int) $row->id); }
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
                $parent = HostingService::query()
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

    public static function processNow(int $hostingAddonId): void
    {
        try { Queue::processOne($hostingAddonId); }
        catch (\Throwable $e) { self::log('immediate traffic apply error: ' . $e->getMessage()); }
    }

    /**
     * ServiceEdit hook: when an admin edits a FlowDS service in WHMCS
     * (including its next due date), push the new nextduedate to
     * FlowDS as the current period end (ends_at) immediately, so both
     * sides always agree. Official WHMCS hook vars: userid, serviceid
     * (fired after the changes are saved); the date itself is read
     * from tblhosting. Only services whose product module is flowds
     * are touched, only with a valid non-empty nextduedate, and a
     * FlowDS failure is logged, never thrown: the WHMCS save that
     * already happened must not break.
     */
    public static function serviceEdit($vars): void
    {
        try {
            $serviceId = isset($vars['serviceid']) ? (int) $vars['serviceid'] : 0;
            if ($serviceId <= 0) {
                return;
            }
            $row = HostingService::query()
                ->join('tblproducts', 'tblproducts.id', '=', 'tblhosting.packageid')
                ->where('tblhosting.id', $serviceId)
                ->first(['tblhosting.nextduedate', 'tblproducts.servertype']);
            if (!$row
                || strcasecmp(trim((string) $row->servertype), 'flowds') !== 0) {
                return;
            }
            $endsAt = ShamsiDate::toIso((string) ($row->nextduedate ?? ''));
            if ($endsAt === null) {
                return;
            }
            $result = ApiClient::fromSettings()
                ->updatePeriod((string) $serviceId, $endsAt);
            if (is_array($result) && !empty($result['ok'])) {
                self::log('next due date synced to FlowDS for service #'
                    . $serviceId . ' (ends_at ' . $endsAt . ')');
            } else {
                $error = is_array($result) && isset($result['error'])
                    ? (string) $result['error'] : 'unknown error';
                self::log('next due date sync to FlowDS failed for service #'
                    . $serviceId . ': ' . $error);
            }
        } catch (\Throwable $e) {
            self::log('next due date sync error: ' . $e->getMessage());
        }
    }

}
