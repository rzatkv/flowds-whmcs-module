<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Services;

use WHMCS\Module\Addon\Flowds\Models\Addon;
use WHMCS\Module\Addon\Flowds\Models\HostingAddon;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\ModuleConfiguration;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Database\Capsule;
use WHMCS\Module\Server\FlowdsTraffic\Support\NumberParser;
use WHMCS\Module\Server\FlowdsTraffic\Support\SharedLibrary;
use WHMCS\Module\Server\FlowdsTraffic\Support\Translator;

/**
 * One-time traffic addon provisioning.
 *
 * Create does NOT call the FlowDS add-traffic API directly. It validates
 * that the parent service is Active, reads the traffic amount from the
 * addon product's Module Settings tab (the "Traffic Amount (GB)" config
 * option, configoption1), multiplies it by the purchased quantity,
 * and enqueues the grant in the shared FlowDS queue
 * (Queue::enqueueTraffic, idempotent per hosting addon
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
    use Concerns\TrafficAddonActions;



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
                $found = HostingAddon::query()->where('id', $candidateId)->first();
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
     * Read the traffic amount (GB) for this addon purchase. The only
     * source is the addon product's Module Settings field "Traffic
     * Amount (GB)" (configoption1): first as WHMCS passes it in $params,
     * then from tbladdons.configoption1 for this addon product. The
     * addon has no custom field and the amount is not set anywhere else.
     *
     * @return float|null Positive amount, or null when unset/invalid.
     */
    private static function trafficAmount(array $params, array $resolved)
    {
        $amount = NumberParser::parse(
            isset($params['configoption1']) ? $params['configoption1'] : null
        );
        if ($amount !== null && $amount > 0) {
            return $amount;
        }
        if (!empty($resolved['addon_id'])) {
            try {
                if (Capsule::schema()->hasTable('tblmodule_configuration')) {
                    $stored = ModuleConfiguration::query()
                        ->where('entity_id', (int) $resolved['addon_id'])
                        ->whereIn('setting_name', ['traffic_amount', 'configoption1'])
                        ->value('value');
                    $amount = NumberParser::parse($stored);
                    if ($amount !== null && $amount > 0) {
                        return $amount;
                    }
                }
                if (Capsule::schema()->hasColumn('tbladdons', 'configoption1')) {
                    $stored = Addon::query()
                        ->where('id', (int) $resolved['addon_id'])
                        ->value('configoption1');
                    $amount = NumberParser::parse($stored);
                    if ($amount !== null && $amount > 0) {
                        return $amount;
                    }
                }
            } catch (\Throwable $e) {
                return null;
            }
        }
        return null;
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
                return Queue::query()
                    ->where($idColumn, (int) $hostingAddonId)
                    ->orderBy('id', 'desc')
                    ->first();
            }
            $keyColumn = self::queueColumn(['idempotency_key']);
            if ($keyColumn !== null) {
                return Queue::query()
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
