<?php
/** TrafficAddonActions — extracted from TrafficAddonService; same methods, same behavior. */

namespace WHMCS\Module\Server\FlowdsTraffic\Services\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Addon;
use WHMCS\Module\Addon\Flowds\Models\HostingAddon;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\ModuleConfiguration;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Database\Capsule;
use WHMCS\Module\Server\FlowdsTraffic\Support\NumberParser;
use WHMCS\Module\Server\FlowdsTraffic\Support\SharedLibrary;
use WHMCS\Module\Server\FlowdsTraffic\Support\Translator;

trait TrafficAddonActions
{
    /**
     * Provision a purchased traffic addon: validate, then enqueue the
     * traffic grant. The actual add-traffic API call is made later by the
     * FlowDS cron queue processor, one purchase at a time.
     *
     * @return string 'success' or an error message for the admin/module queue.
     */
    public static function create(array $params)
    {        try {
            $resolved = self::resolve($params);

            if (empty($resolved['hostingaddon_id'])) {
                return Translator::translate($params, 'error_addon_not_found');
            }
            if (empty($resolved['service_id'])) {
                return Translator::translate($params, 'error_parent_not_found');
            }

            // Only an active product may buy traffic.
            $parent = HostingService::query()
                ->where('id', (int) $resolved['service_id'])
                ->first();
            if (!$parent) {
                return Translator::translate($params, 'error_parent_not_found');
            }
            if (!isset($parent->domainstatus)
                || strcasecmp((string) $parent->domainstatus, 'Active') !== 0) {
                return Translator::translate($params, 'error_parent_not_active');
            }

            $userId = !empty($resolved['user_id'])
                ? (int) $resolved['user_id']
                : (isset($parent->userid) ? (int) $parent->userid : 0);
            if ($userId <= 0) {
                return Translator::translate($params, 'error_user_not_found');
            }

            $amount = self::trafficAmount($params, $resolved);
            if ($amount === null || $amount <= 0) {
                return Translator::translate($params, 'error_invalid_traffic_amount');
            }

            $qty = $resolved['qty'];
            if (!is_numeric($qty) || $qty <= 0) {
                return Translator::translate($params, 'error_invalid_quantity');
            }
            $gb = $amount * $qty;

            SharedLibrary::load();
            if (!SharedLibrary::queueAvailable()) {
                self::log('shared library not found; is the FlowDS addon module installed?');
                return Translator::translate($params, 'error_enqueue_failed');
            }

            SharedLibrary::ensureQueueTables();

            // A previously cancelled/failed row would block re-granting via
            // the idempotency key forever; a fresh Create requeues it.
            $existing = self::queueRow($resolved['hostingaddon_id']);
            if ($existing && isset($existing->id, $existing->status)
                && in_array(strtolower((string) $existing->status), ['cancelled', 'canceled', 'failed'], true)) {
                try {
                    $reset = ['status' => 'pending'];
                    foreach (['gb' => $gb, 'attempts' => 0, 'next_attempt_at' => null,
                              'last_error' => null, 'updated_at' => date('Y-m-d H:i:s')] as $column => $value) {
                        if (self::queueColumn([$column]) !== null) {
                            $reset[$column] = $value;
                        }
                    }
                    Queue::query()->where('id', $existing->id)->update($reset);
                } catch (\Throwable $e) {
                    self::log('requeue of cancelled/failed row failed for hosting addon #'
                        . (int) $resolved['hostingaddon_id']);
                }
            }

            // Idempotent per hosting-addon instance: a repeated Create (or
            // the AddonActivation backup hook) never grants traffic twice.
            // Note enqueueTraffic() returns false when the purchase was
            // already queued, so success is proven by the queue row
            // existing, not by the return value alone.
            $result = \WHMCS\Module\Addon\Flowds\Models\Queue::enqueueTraffic(
                (int) $resolved['hostingaddon_id'],
                (int) $resolved['service_id'],
                $userId,
                $gb
            );

            $explicitFailure = is_array($result)
                && isset($result['ok']) && $result['ok'] === false;
            if ($explicitFailure
                || !self::queueRow($resolved['hostingaddon_id'])) {
                self::log('enqueue failed for hosting addon #' . (int) $resolved['hostingaddon_id']);
                return Translator::translate($params, 'error_enqueue_failed');
            }

            // Immediate apply: customer must not wait for WHMCS cron.
            // Queue + dedicated cron remain only as retry fallback.
            try {
                if (class_exists('WHMCS\Module\Addon\Flowds\Models\Queue')) {
                    \WHMCS\Module\Addon\Flowds\Models\Queue::processOne(
                        (int) $resolved['hostingaddon_id']);
                }
            } catch (\Throwable $e) {
                self::log('immediate apply deferred to queue: ' . $e->getMessage());
            }
            return 'success';
        } catch (\Throwable $e) {
            self::log('CreateAccount error: ' . $e->getMessage());
            return Translator::translate($params, 'error_generic');
        }
    }

    /**
     * Terminate a traffic addon instance. Traffic already applied cannot be
     * taken back, so this only cancels a queue row that has not been
     * applied yet (pending/failed), preventing a later grant. A row that is
     * mid-processing is left alone — it may already have reached the API.
     *
     * @return string Always 'success'; termination must not be blocked.
     */
    public static function terminate(array $params)
    {        try {
            $resolved = self::resolve($params);
            if (empty($resolved['hostingaddon_id'])) {
                return 'success';
            }

            SharedLibrary::load();
            SharedLibrary::ensureQueueTables();

            $row = self::queueRow($resolved['hostingaddon_id']);
            if (!$row || !isset($row->id)) {
                return 'success';
            }

            $status = isset($row->status) ? strtolower((string) $row->status) : '';
            if (!in_array($status, ['pending', 'queued', 'new', 'retry', 'failed'], true)) {
                return 'success';
            }

            $noteColumn = self::queueColumn(['last_error', 'error', 'note', 'notes', 'message']);
            $updatedColumn = self::queueColumn(['updated_at']);
            $note = Translator::translate($params, 'terminate_cancelled_note');

            foreach (['cancelled', 'failed'] as $newStatus) {
                try {
                    $update = ['status' => $newStatus];
                    if ($noteColumn !== null) {
                        $update[$noteColumn] = $note;
                    }
                    if ($updatedColumn !== null) {
                        $update[$updatedColumn] = date('Y-m-d H:i:s');
                    }
                    Queue::query()
                        ->where('id', $row->id)
                        ->update($update);
                    break;
                } catch (\Throwable $e) {
                    // 'cancelled' may not be an allowed status value in the
                    // queue schema; fall back to 'failed' with the note.
                    continue;
                }
            }
        } catch (\Throwable $e) {
            self::log('TerminateAccount error: ' . $e->getMessage());
        }
        return 'success';
    }

    /**
     * Client area output for the purchased addon: amount and whether the
     * queued traffic has been applied yet. Server-rendered HTML only —
     * no Ajax, no template file, no identifiers taken from the request.
     */
    public static function clientArea(array $params)
    {        $escape = function ($value) {
            return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
        };

        try {
            $resolved = self::resolve($params);
            SharedLibrary::load();
            SharedLibrary::ensureQueueTables();
            $row = self::queueRow($resolved['hostingaddon_id']);
        } catch (\Throwable $e) {
            $resolved = ['hostingaddon_id' => null, 'qty' => 1.0];
            $row = null;
        }

        // Amount: queue row first, then the configured amount x quantity.
        $gb = null;
        if ($row) {
            foreach (['gb', 'traffic_gb', 'amount_gb', 'amount'] as $column) {
                if (isset($row->$column)) {
                    $gb = NumberParser::parse($row->$column);
                    if ($gb !== null) {
                        break;
                    }
                }
            }
        }
        if ($gb === null) {
            $amount = self::trafficAmount($params, $resolved);
            if ($amount !== null && $resolved['qty'] > 0) {
                $gb = $amount * $resolved['qty'];
            }
        }
        // Display via the one shared formatter (decimal auto-scale by
        // 1000, number before unit): 3000 GB reads «3 ترابایت» / "3 TB".
        $gbText = null;
        if ($gb !== null) {
            SharedLibrary::load();
            if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\TrafficFormat')) {
                $gbText = \WHMCS\Module\Addon\Flowds\Support\TrafficFormat::formatGb(
                    $gb, Translator::language($params)
                );
            }
        }
        if ($gbText === null) {
            if ($gb === null) {
                $gbText = '—';
            } else {
                $unit = Translator::translate($params, 'client_gigabytes');
                $open = preg_match('/\p{Arabic}|\p{Hebrew}/u', (string) $unit)
                    ? "\xE2\x81\xA7" : "\xE2\x81\xA6";
                $gbText = $open
                    . rtrim(rtrim(number_format($gb, 3, '.', ''), '0'), '.')
                    . ' ' . $unit . "\xE2\x81\xA9";
            }
        }

        $status = $row && isset($row->status) ? strtolower((string) $row->status) : '';
        $statusKeys = [
            'pending' => 'client_status_queued',
            'queued' => 'client_status_queued',
            'new' => 'client_status_queued',
            'retry' => 'client_status_queued',
            'processing' => 'client_status_processing',
            'done' => 'client_status_applied',
            'applied' => 'client_status_applied',
            'success' => 'client_status_applied',
            'completed' => 'client_status_applied',
            'failed' => 'client_status_failed',
            'error' => 'client_status_failed',
            'cancelled' => 'client_status_cancelled',
            'canceled' => 'client_status_cancelled',
        ];
        $statusText = isset($statusKeys[$status])
            ? Translator::translate($params, $statusKeys[$status])
            : ($row
                ? Translator::translate($params, 'client_status_unknown')
                : Translator::translate($params, 'client_no_record'));

        // Light-only by design: a fixed light palette with color-scheme:light,
        // fully scoped under .flowdstraffic-client, so the card looks the same
        // inside any WHMCS client template and never inherits its colours.
        $isFarsi = Translator::language($params) === 'farsi';
        $dir = $isFarsi ? 'rtl' : 'ltr';
        $tone = 'unknown';
        if (in_array($status, ['done', 'applied', 'success', 'completed'], true)) {
            $tone = 'applied';
        } elseif (in_array($status, ['failed', 'error', 'cancelled', 'canceled'], true)) {
            $tone = 'failed';
        } elseif ($row) {
            $tone = 'pending';
        }

        $html = '<style>'
            . '.flowdstraffic-client{color-scheme:light;font-family:Vazirmatn,"Segoe UI",Tahoma,Arial,sans-serif;'
            . 'color:#16233a;background:linear-gradient(180deg,#ffffff 0%,#f7faff 100%);'
            . 'border:1px solid #dbe5f3;border-radius:18px;'
            . 'box-shadow:0 12px 32px rgba(22,35,58,.08),0 2px 8px rgba(22,35,58,.05);'
            . 'padding:22px;margin:16px 0;box-sizing:border-box;max-width:100%;min-width:0;line-height:1.6}'
            . '.flowdstraffic-client[dir="rtl"]{text-align:right}'
            . '.flowdstraffic-client[dir="ltr"]{text-align:left}'
            . '.flowdstraffic-client *{box-sizing:border-box;max-width:100%}'
            . '.flowdstraffic-client .flowdstraffic-title{font-size:18px;font-weight:800;margin:0 0 16px;color:' .
                '#16233a}'
            . '.flowdstraffic-client .flowdstraffic-grid{display:grid;grid-template-columns:repeat(auto-fit,' .
                'minmax(180px,1fr));gap:12px;margin-bottom:14px}'
            . '.flowdstraffic-client .flowdstraffic-stat{background:linear-gradient(180deg,#ffffff,#f8fbff);'
            . 'border:1px solid #dbe5f3;border-inline-start:4px solid #2563eb;border-radius:14px;'
            . 'padding:14px 16px;box-shadow:0 3px 10px rgba(22,35,58,.05)}'
            . '.flowdstraffic-client .flowdstraffic-stat-status{border-inline-start-color:#16a34a}'
            . '.flowdstraffic-client .flowdstraffic-label{font-size:13px;color:#64748b;font-weight:600;' .
                'margin-bottom:6px}'
            . '.flowdstraffic-client .flowdstraffic-amount{font-size:22px;font-weight:800;color:#16233a}'
            . '.flowdstraffic-client .flowdstraffic-num{direction:ltr;unicode-bidi:plaintext}'
            . '.flowdstraffic-client .flowdstraffic-badge{display:inline-flex;align-items:center;gap:7px;'
            . 'padding:4px 13px;border-radius:999px;font-size:13px;font-weight:700;'
            . 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;text-align:start;line-height:1.5}'
            . '.flowdstraffic-client .flowdstraffic-badge::before{content:"";width:8px;height:8px;'
            . 'border-radius:50%;background:currentColor;flex:0 0 auto}'
            . '.flowdstraffic-client .flowdstraffic-badge-applied{background:#ecfdf5;color:#15803d;border-color:' .
                '#bbf7d0}'
            . '.flowdstraffic-client .flowdstraffic-badge-pending{background:#fffbeb;color:#b45309;border-color:' .
                '#fde68a}'
            . '.flowdstraffic-client .flowdstraffic-badge-failed{background:#fef2f2;color:#b91c1c;border-color:' .
                '#fecaca}'
            . '.flowdstraffic-client .flowdstraffic-note{margin:0;font-size:13.5px;color:#64748b}'
            . '@media (max-width:560px){.flowdstraffic-client{padding:16px;border-radius:15px}'
            . '.flowdstraffic-client .flowdstraffic-title{font-size:16.5px}}'
            . '</style>';

        $html .= '<div class="flowdstraffic-client" dir="' . $dir . '">';
        $html .= '<h4 class="flowdstraffic-title">'
            . $escape(Translator::translate($params, 'client_title')) . '</h4>';
        $html .= '<div class="flowdstraffic-grid">';
        $html .= '<div class="flowdstraffic-stat">'
            . '<div class="flowdstraffic-label">' . $escape(Translator::translate($params, 'client_amount'))
                . '</div>'
            . '<div class="flowdstraffic-amount">' . $escape($gbText) . '</div>'
            . '</div>';
        $html .= '<div class="flowdstraffic-stat flowdstraffic-stat-status">'
            . '<div class="flowdstraffic-label">' . $escape(Translator::translate($params, 'client_status'))
                . '</div>'
            . '<span class="flowdstraffic-badge flowdstraffic-badge-' . $tone . '">'
            . $escape($statusText) . '</span>'
            . '</div>';
        $html .= '</div>';
        $html .= '<p class="flowdstraffic-note">' . $escape(Translator::translate($params, 'client_note')) . '</p>';
        $html .= '</div>';

        return $html;
    }

}
