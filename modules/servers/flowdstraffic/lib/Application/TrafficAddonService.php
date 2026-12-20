<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Application;

use WHMCS\Database\Capsule;
use WHMCS\Module\Server\FlowdsTraffic\Support\NumberParser;
use WHMCS\Module\Server\FlowdsTraffic\Support\SharedLibrary;
use WHMCS\Module\Server\FlowdsTraffic\Support\Translator;

/**
 * One-time traffic addon provisioning.
 *
 * Create does NOT call the FlowDS add-traffic API directly. It validates
 * that the parent service is Active, reads the traffic amount from the
 * addon custom field named "Traffic GB"
 * (label «مقدار ترافیک (گیگابایت)», admin-set), multiplies it by the
 * purchased quantity, and enqueues the grant in the shared FlowDS queue
 * (QueueRepository::enqueueTraffic, idempotent per hosting addon
 * instance). The FlowDS addon module's AfterCronJob hook processes the
 * queue one-by-one and performs the actual API call. The
 * AddonActivation hook is a backup enqueue path with the same
 * idempotency key.
 *
 * "Only an active product may buy" has no native WHMCS setting, so it is
 * enforced here (and, best-effort, at cart checkout and in the backup
 * hooks). Applicable Products should still be limited to the FlowDS
 * product group in the addon configuration.
 */
final class TrafficAddonService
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
            $parent = Capsule::table('tblhosting')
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
                    Capsule::table('mod_flowds_queue')->where('id', $existing->id)->update($reset);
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
            $result = \WHMCS\Module\Addon\Flowds\Repository\QueueRepository::enqueueTraffic(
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
                    Capsule::table('mod_flowds_queue')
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
        $gbText = $gb === null
            ? '—'
            : rtrim(rtrim(number_format($gb, 3, '.', ''), '0'), '.');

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
            . '.flowdstraffic-client .flowdstraffic-title{font-size:18px;font-weight:800;margin:0 0 16px;color:#16233a}'
            . '.flowdstraffic-client .flowdstraffic-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:14px}'
            . '.flowdstraffic-client .flowdstraffic-stat{background:linear-gradient(180deg,#ffffff,#f8fbff);'
            . 'border:1px solid #dbe5f3;border-inline-start:4px solid #2563eb;border-radius:14px;'
            . 'padding:14px 16px;box-shadow:0 3px 10px rgba(22,35,58,.05)}'
            . '.flowdstraffic-client .flowdstraffic-stat-status{border-inline-start-color:#16a34a}'
            . '.flowdstraffic-client .flowdstraffic-label{font-size:13px;color:#64748b;font-weight:600;margin-bottom:6px}'
            . '.flowdstraffic-client .flowdstraffic-amount{font-size:22px;font-weight:800;color:#16233a}'
            . '.flowdstraffic-client .flowdstraffic-num{direction:ltr;unicode-bidi:plaintext}'
            . '.flowdstraffic-client .flowdstraffic-badge{display:inline-flex;align-items:center;gap:7px;'
            . 'padding:4px 13px;border-radius:999px;font-size:13px;font-weight:700;'
            . 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;text-align:start;line-height:1.5}'
            . '.flowdstraffic-client .flowdstraffic-badge::before{content:"";width:8px;height:8px;'
            . 'border-radius:50%;background:currentColor;flex:0 0 auto}'
            . '.flowdstraffic-client .flowdstraffic-badge-applied{background:#ecfdf5;color:#15803d;border-color:#bbf7d0}'
            . '.flowdstraffic-client .flowdstraffic-badge-pending{background:#fffbeb;color:#b45309;border-color:#fde68a}'
            . '.flowdstraffic-client .flowdstraffic-badge-failed{background:#fef2f2;color:#b91c1c;border-color:#fecaca}'
            . '.flowdstraffic-client .flowdstraffic-note{margin:0;font-size:13.5px;color:#64748b}'
            . '@media (max-width:560px){.flowdstraffic-client{padding:16px;border-radius:15px}'
            . '.flowdstraffic-client .flowdstraffic-title{font-size:16.5px}}'
            . '</style>';

        $html .= '<div class="flowdstraffic-client" dir="' . $dir . '">';
        $html .= '<h4 class="flowdstraffic-title">'
            . $escape(Translator::translate($params, 'client_title')) . '</h4>';
        $html .= '<div class="flowdstraffic-grid">';
        $html .= '<div class="flowdstraffic-stat">'
            . '<div class="flowdstraffic-label">' . $escape(Translator::translate($params, 'client_amount')) . '</div>'
            . '<div class="flowdstraffic-amount"><span class="flowdstraffic-num">' . $escape($gbText) . '</span> '
            . $escape(Translator::translate($params, 'client_gigabytes')) . '</div>'
            . '</div>';
        $html .= '<div class="flowdstraffic-stat flowdstraffic-stat-status">'
            . '<div class="flowdstraffic-label">' . $escape(Translator::translate($params, 'client_status')) . '</div>'
            . '<span class="flowdstraffic-badge flowdstraffic-badge-' . $tone . '">'
            . $escape($statusText) . '</span>'
            . '</div>';
        $html .= '</div>';
        $html .= '<p class="flowdstraffic-note">' . $escape(Translator::translate($params, 'client_note')) . '</p>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Resolve the identifiers for this addon instance.
     *
     * $params['model'] is the purchased addon instance (tblhostingaddons
     * row as a model). The database row, when found, is authoritative for
     * the parent service id, owner, addon definition id and quantity.
     *
     * @return array{hostingaddon_id:?int,service_id:?int,user_id:?int,addon_id:?int,qty:float}
     */
    private static function resolve(array $params)
    {        $resolved = [
            'hostingaddon_id' => null,
            'service_id' => null,
            'user_id' => null,
            'addon_id' => null,
            'qty' => 1.0,
        ];

        $model = isset($params['model']) ? $params['model'] : null;
        $modelId = NumberParser::parse(self::prop($model, 'id'));

        // Candidate hosting-addon instance ids, most trustworthy first.
        $candidateIds = [];
        if ($modelId !== null && $modelId > 0) {
            $candidateIds[] = (int) $modelId;
        }
        foreach (['hostingaddonid', 'hosting_addon_id', 'serviceid'] as $key) {
            $candidate = NumberParser::parse(isset($params[$key]) ? $params[$key] : null);
            if ($candidate !== null && $candidate > 0) {
                $candidateIds[] = (int) $candidate;
            }
        }

        $row = null;
        foreach (array_unique($candidateIds) as $candidateId) {
            try {
                $found = Capsule::table('tblhostingaddons')->where('id', $candidateId)->first();
            } catch (\Throwable $e) {
                $found = null;
            }
            if ($found) {
                $row = $found;
                break;
            }
        }

        if ($row) {
            $resolved['hostingaddon_id'] = (int) $row->id;
            $resolved['service_id'] = isset($row->hostingid) ? (int) $row->hostingid : null;
            $resolved['user_id'] = isset($row->userid) ? (int) $row->userid : null;
            $resolved['addon_id'] = isset($row->addonid) ? (int) $row->addonid : null;
            $qty = NumberParser::parse(isset($row->qty) ? $row->qty : null);
            if ($qty !== null) {
                $resolved['qty'] = $qty;
            }
        } elseif ($modelId !== null && $modelId > 0) {
            // No database row (yet): fall back to the model itself.
            $resolved['hostingaddon_id'] = (int) $modelId;
            $parent = NumberParser::parse(self::prop($model, 'hostingid'));
            if ($parent === null) {
                $parent = NumberParser::parse(self::prop($model, 'serviceid'));
            }
            if ($parent !== null && (int) $parent !== (int) $modelId) {
                $resolved['service_id'] = (int) $parent;
            }
            $addonId = NumberParser::parse(self::prop($model, 'addonid'));
            $resolved['addon_id'] = $addonId !== null ? (int) $addonId : null;
            $qty = NumberParser::parse(self::prop($model, 'qty'));
            if ($qty !== null) {
                $resolved['qty'] = $qty;
            }
        }

        if (empty($resolved['user_id'])) {
            $userId = NumberParser::parse(isset($params['userid']) ? $params['userid'] : null);
            if ($userId === null && isset($params['clientsdetails'])) {
                $userId = NumberParser::parse(self::prop($params['clientsdetails'], 'userid'));
                if ($userId === null) {
                    $userId = NumberParser::parse(self::prop($params['clientsdetails'], 'id'));
                }
            }
            $resolved['user_id'] = $userId !== null ? (int) $userId : null;
        }

        return $resolved;
    }

    /**
     * Read the traffic amount (GB) for this addon purchase.
     *
     * Source order:
     *  1. $params['customfields']['Traffic GB'] as WHMCS passes it.
     *  2. tblcustomfields (type='addon', field "Traffic GB") values in
     *     tblcustomfieldsvalues for this hosting-addon instance, then for
     *     the addon definition.
     *  3. A numeric fieldoptions value on the field definition (admin-set
     *     per addon product).
     *  4. The optional module config option fallback.
     *
     * @return float|null Positive amount, or null when unset/invalid.
     */
    private static function trafficAmount(array $params, array $resolved)
    {
        // 0. Amount defined on the module settings tab wins.
        if (!empty($resolved['addon_id'])) {
            try {
                $fromSettings = Capsule::table('mod_flowds_settings')
                    ->where('setting', 'traffic_gb:' . (int) $resolved['addon_id'])
                    ->value('value');
                $amount = NumberParser::parse($fromSettings);
                if ($amount !== null && $amount > 0) {
                    return $amount;
                }
            } catch (\Throwable $e) {
                // Fall through to the custom field sources.
            }
        }
        // 1. Custom fields passed by WHMCS.
        if (!empty($params['customfields']) && is_array($params['customfields'])) {
            foreach ($params['customfields'] as $name => $value) {
                $fieldName = trim(explode('|', (string) $name)[0]);
                if (strcasecmp($fieldName, 'Traffic GB') !== 0
                    && $fieldName !== 'مقدار ترافیک (گیگابایت)') {
                    continue;
                }
                if (is_array($value)) {
                    $value = isset($value['value']) ? $value['value'] : null;
                }
                $amount = NumberParser::parse($value);
                if ($amount !== null && $amount > 0) {
                    return $amount;
                }
            }
        }

        // 2 + 3. Custom field definition and stored values.
        try {
            $query = Capsule::table('tblcustomfields')
                ->where('type', 'addon')
                ->where(function ($q) {
                    $q->where('fieldname', 'Traffic GB')
                        ->orWhere('fieldname', 'like', 'Traffic GB|%')
                        ->orWhere('fieldname', 'like', '%مقدار ترافیک%');
                });
            if (!empty($resolved['addon_id'])) {
                // Definitions for this addon product first, others after.
                $query->orderByRaw('CASE WHEN relid = ? THEN 0 ELSE 1 END', [(int) $resolved['addon_id']]);
            }
            $definitions = $query->get();

            foreach ($definitions as $definition) {
                foreach ([$resolved['hostingaddon_id'], $resolved['addon_id']] as $relId) {
                    if (empty($relId)) {
                        continue;
                    }
                    $stored = Capsule::table('tblcustomfieldsvalues')
                        ->where('fieldid', $definition->id)
                        ->where('relid', (int) $relId)
                        ->value('value');
                    $amount = NumberParser::parse($stored);
                    if ($amount !== null && $amount > 0) {
                        return $amount;
                    }
                }
            }
            foreach ($definitions as $definition) {
                $amount = NumberParser::parse(isset($definition->fieldoptions) ? $definition->fieldoptions : null);
                if ($amount !== null && $amount > 0) {
                    return $amount;
                }
            }
        } catch (\Throwable $e) {
            // Fall through to the config option; CreateAccount reports a
            // clear error if no source yields a valid amount.
        }

        // 4. Module config option fallback (admin-set per addon product).
        $configValue = null;
        if (!empty($params['configoptions']) && is_array($params['configoptions'])) {
            foreach ($params['configoptions'] as $name => $value) {
                if (stripos((string) $name, 'Traffic GB') !== false) {
                    $configValue = $value;
                    break;
                }
            }
        }
        if ($configValue === null && isset($params['configoption1'])) {
            $configValue = $params['configoption1'];
        }
        $amount = NumberParser::parse($configValue);
        return ($amount !== null && $amount > 0) ? $amount : null;
    }

    /** First existing column of mod_flowds_queue among the candidates. */
    private static function queueColumn(array $candidates)
    {        try {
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

    /** Latest queue row for a hosting-addon instance, or null. */
    private static function queueRow($hostingAddonId)
    {        if (empty($hostingAddonId)) {
            return null;
        }
        $idColumn = self::queueColumn([
            'hostingaddon_id', 'hosting_addon_id', 'hostingaddonid',
            'hosting_addonid', 'addon_instance_id',
        ]);
        try {
            if ($idColumn !== null) {
                return Capsule::table('mod_flowds_queue')
                    ->where($idColumn, (int) $hostingAddonId)
                    ->orderBy('id', 'desc')
                    ->first();
            }
            $keyColumn = self::queueColumn(['idempotency_key']);
            if ($keyColumn !== null) {
                return Capsule::table('mod_flowds_queue')
                    ->whereIn($keyColumn, [
                        (string) (int) $hostingAddonId,
                        'traffic-addon-' . (int) $hostingAddonId,
                        'traffic:' . (int) $hostingAddonId,
                        'hostingaddon:' . (int) $hostingAddonId,
                        'hostingaddon_id:' . (int) $hostingAddonId,
                    ])
                    ->orderBy('id', 'desc')
                    ->first();
            }
        } catch (\Throwable $e) {
            return null;
        }
        return null;
    }

    /** Log without ever including secrets or the full $params array. */
    private static function log($message)
    {        if (function_exists('logActivity')) {
            try {
                \logActivity('FlowDS Traffic Addon: ' . $message);
            } catch (\Throwable $e) {
                // Logging must never break provisioning.
            }
        }
    }

    /** Read a property/key from a WHMCS model object or an array. */
    private static function prop($source, $key)
    {        if (is_object($source) && isset($source->$key)) {
            return $source->$key;
        }
        if (is_array($source) && isset($source[$key])) {
            return $source[$key];
        }
        return null;
    }
}
