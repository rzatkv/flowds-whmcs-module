<?php
/** ApiHelpers — extracted from ApiController; same methods, same behavior. */

namespace WHMCS\Module\Addon\Flowds\Http\Controllers\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Client;
use WHMCS\Module\Addon\Flowds\Models\Currency;
use WHMCS\Module\Addon\Flowds\Models\CustomField;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\Product;
use WHMCS\Module\Addon\Flowds\Models\ProductGroup;
use WHMCS\Module\Addon\Flowds\Http\JsonResponse;
use WHMCS\Module\Addon\Flowds\Services\ApiClient;
use WHMCS\Module\Addon\Flowds\Services\FieldService;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Models\Setting;
use WHMCS\Module\Addon\Flowds\Support\Phone;
use WHMCS\Module\Addon\Flowds\Support\ShamsiDate;
use WHMCS\Module\Addon\Flowds\Support\Translator;

trait ApiHelpers
{
    private static function pick($row, array $keys, $default = null)
    {
        if (!is_array($row)) {
            return $default;
        }
        foreach ($keys as $key) {
            if (isset($row[$key]) && $row[$key] !== '' && $row[$key] !== null) {
                return $row[$key];
            }
        }
        return $default;
    }

    private static function gb($row, array $gbKeys, array $byteKeys = []): ?float
    {
        $value = self::pick($row, $gbKeys);
        if ($value !== null && is_numeric($value)) {
            return (float) $value;
        }
        $bytes = self::pick($row, $byteKeys);
        if ($bytes !== null && is_numeric($bytes)) {
            return (float) $bytes / 1073741824; // GiB, exact binary unit
        }
        return null;
    }

    private static function label($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_array($value)) {
            $name = self::pick($value, ['name', 'hostname', 'title', 'label', 'device_name', 'monitor_name']);
            if ($name !== null) {
                return (string) $name;
            }
            $id = self::pick($value, ['id']);
            return $id !== null ? (string) $id : null;
        }
        return (string) $value;
    }

    private static function ts($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            $n = (float) $value;
            return $n > 9999999999 ? (int) ($n / 1000) : (int) $n; // ms or s epoch
        }
        $ts = strtotime((string) $value);
        return $ts === false ? null : $ts;
    }

    private static function dateDisplay($value, string $language): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $raw = trim((string) $value);
        $time = '';
        if (preg_match('/[T ](\d{2}):(\d{2})/', $raw, $m)) {
            $time = ' ' . $m[1] . ':' . $m[2];
        }
        if ($language === 'farsi') {
            $jalali = ShamsiDate::formatJalali($raw);
            if ($jalali !== '') {
                return $jalali . $time;
            }
        }
        $ts = self::ts($raw);
        if ($ts !== null) {
            return date('Y-m-d', $ts) . $time;
        }
        return $raw;
    }

    private function api(): ?ApiClient
    {
        return ApiClient::fromSettings();
    }

    private static function rows($result): array
    {
        if (!is_array($result) || empty($result['ok'])) {
            return [];
        }
        $data = isset($result['data']) ? $result['data'] : null;
        if (!is_array($data)) {
            return [];
        }
        foreach (['results', 'data', 'items'] as $key) {
            if (isset($data[$key]) && is_array($data[$key])) {
                return array_values($data[$key]);
            }
        }
        // Plain list of rows.
        $isList = $data === [] || array_keys($data) === range(0, count($data) - 1);
        return $isList ? array_values($data) : [];
    }

    private static function resultError($result, string $fallback): string
    {
        if (is_array($result) && isset($result['error']) && trim((string) $result['error']) !== '') {
            return (string) $result['error'];
        }
        return $fallback;
    }

    /**
     * Fetch every page of a list endpoint.
     *
     * @return array{0:array,1:?string} [rows, error|null]
     */
    private function all($api, string $method, array $params = []): array
    {
        if ($api === null) {
            return [[], 'FlowDS API client is not available.'];
        }
        try {
            $result = $api->allPages(
                static function ($q) use ($api, $method) {
                    return $api->$method($q);
                },
                $params
            );
        } catch (\Throwable $e) {
            return [[], $e->getMessage()];
        }
        if (!is_array($result) || empty($result['ok'])) {
            return [[], self::resultError($result, 'FlowDS API request failed.')];
        }
        return [self::rows($result), null];
    }


    /**
     * Device/monitor id => name maps from the FlowDS API lists,
     * so the UI always shows the name the admin knows, never a
     * bare id. Shared by the services tab and the customers popup.
     */
    private function nameMaps($api): array
    {
        $nameMaps = ['devices' => [], 'monitors' => []];
        foreach (array_keys($nameMaps) as $kind) {
            list($items) = $this->all($api, $kind);
            foreach ((array) $items as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $itemName = self::label(self::pick(
                    $item,
                    ['name', 'device_name', 'title', 'label', 'hostname',
                        'nfsen_domain', 'nfsen_ip']
                ));
                foreach (['id', 'code', 'device_code', 'monitor_code'] as $key) {
                    $itemId = self::pick($item, [$key]);
                    if ($itemId !== null && $itemName !== null) {
                        $nameMaps[$kind][(string) $itemId] = $itemName;
                    }
                }
            }
        }
        return $nameMaps;
    }

    /** Resolve a device/monitor reference to its display name. */
    private static function resolveName($value, array $map)
    {
        if ($value === null) {
            return null;
        }
        if (is_array($value)) {
            $nested = self::label($value);
            if ($nested !== null && !ctype_digit($nested)) {
                return $nested;
            }
            $value = $nested;
        }
        $text = trim((string) $value);
        return $map[$text] ?? ($text !== '' ? $text : null);
    }


    /**
     * WHMCS currency suffix per service and per client, read from
     * tblcurrencies through each client's currency (tblclients.currency),
     * falling back to the WHMCS default currency. The suffix is shown
     * exactly as configured in WHMCS (e.g. «تومان») in every language.
     *
     * @return array{services:array,clients:array,default:string}
     */
    private function currencySuffixes(): array
    {
        $out = ['services' => [], 'clients' => [], 'default' => ''];
        if (!self::capsuleAvailable()) {
            return $out;
        }
        $suffixByCurrency = [];
        try {
            foreach (Currency::query()
                ->select('id', 'code', 'suffix', 'default')
                ->get() as $row) {
                $suffix = trim((string) ($row->suffix ?? ''));
                if ($suffix === '') {
                    $suffix = trim((string) ($row->code ?? ''));
                }
                $suffixByCurrency[(string) (int) $row->id] = $suffix;
                if (!empty($row->default)) {
                    $out['default'] = $suffix;
                }
            }
        } catch (\Throwable $e) {
            return $out;
        }
        if ($out['default'] === '' && $suffixByCurrency) {
            $out['default'] = (string) reset($suffixByCurrency);
        }
        try {
            foreach (Client::query()->select('id', 'currency')->get() as $row) {
                $out['clients'][(string) (int) $row->id] =
                    $suffixByCurrency[(string) (int) ($row->currency ?? 0)]
                    ?? $out['default'];
            }
        } catch (\Throwable $e) {
            // Keep the default suffix only.
        }
        try {
            foreach (HostingService::query()
                ->select('id', 'userid')->get() as $row) {
                $out['services'][(string) (int) $row->id] =
                    $out['clients'][(string) (int) $row->userid]
                    ?? $out['default'];
            }
        } catch (\Throwable $e) {
            // Keep client/default suffixes only.
        }
        return $out;
    }

    /** "10,000 تومان" — amount first, WHMCS currency suffix after it. */
    private static function formatMoney($value, string $suffix): ?string
    {
        if ($value === null || !is_numeric($value)) {
            return null;
        }
        $amount = (float) $value;
        $text = number_format(
            $amount,
            floor($amount) === $amount ? 0 : 2,
            '.',
            ','
        );
        if ($suffix !== '') {
            $text .= ' ' . $suffix;
        }
        // Script-appropriate isolate so number/suffix order survives
        // RTL and LTR rendering alike (same rule as traffic amounts).
        $rtl = (bool) preg_match('/[\x{0590}-\x{08FF}]/u', $suffix);
        return ($rtl ? "\u{2067}" : "\u{2066}") . $text . "\u{2069}";
    }

    private static function serviceStatus($row): string
    {
        $status = self::pick($row, ['status', 'state', 'service_status']);
        if ($status === null) {
            if (isset($row['is_active'])) {
                return $row['is_active'] ? 'active' : 'ended';
            }
            if (!empty($row['ended_at']) || !empty($row['is_ended'])) {
                return 'ended';
            }
            return 'active';
        }
        $status = strtolower(trim((string) $status));
        $map = [
            'enabled' => 'active',
            'running' => 'active',
            'online' => 'active',
            'terminated' => 'ended',
            'finished' => 'ended',
            'expired' => 'ended',
            'canceled' => 'cancelled',
        ];
        return isset($map[$status]) ? $map[$status] : $status;
    }

    private static function isActiveService($row): bool
    {
        return !in_array(self::serviceStatus($row), ['ended', 'cancelled', 'terminated'], true);
    }

    private static function serviceUsedGb($row): ?float
    {
        return self::gb(
            $row,
            ['used_gb', 'usage_gb', 'traffic_used_gb', 'used', 'usage'],
            ['used_bytes', 'usage_bytes']
        );
    }

    private static function serviceTotalGb($row): ?float
    {
        // Total = monthly + purchased (extra). The API list carries
        // monthly_traffic_gb AND total_bytes (= monthly + extra); picking
        // the monthly GB field first hid purchased traffic (5 instead of
        // 5+10=15). Prefer explicit total, else sum monthly + extra.
        $total = self::gb($row, ['total_gb'], ['total_bytes']);
        if ($total !== null) {
            return $total;
        }
        $monthly = self::gb($row, ['monthly_traffic_gb', 'traffic_gb', 'quota_gb', 'limit_gb', 'allocated_gb'],
            ['monthly_traffic_bytes', 'quota_bytes', 'limit_bytes']);
        $extra = self::gb($row, ['extra_traffic_gb', 'purchased_gb'], ['extra_traffic_bytes']);
        if ($monthly !== null) {
            return $monthly + ($extra ?? 0.0);
        }
        return $extra;
    }

    private static function chartSeries($data, string $language): array
    {
        $series = [];
        if (!is_array($data)) {
            return $series;
        }
        $monitorLabel = $language === 'farsi' ? 'پایشگر' : 'Monitor';

        $pointValue = static function ($point) {
            if (is_numeric($point)) {
                return (float) $point;
            }
            if (!is_array($point)) {
                return null;
            }
            $value = self::gb(
                $point,
                ['value', 'total_gb', 'gb', 'total', 'used_gb', 'usage_gb', 'traffic_gb', 'y'],
                ['total_bytes', 'bytes', 'value_bytes']
            );
            if ($value !== null) {
                return $value;
            }
            $up = self::gb($point, ['upload_gb', 'up_gb', 'out_gb', 'tx_gb'], ['upload_bytes', 'out_bytes']);
            $down = self::gb($point, ['download_gb', 'down_gb', 'in_gb', 'rx_gb'], ['download_bytes', 'in_bytes']);
            if ($up !== null || $down !== null) {
                return (float) $up + (float) $down;
            }
            return null;
        };
        $pointTime = static function ($point) {
            if (!is_array($point)) {
                return null;
            }
            $raw = self::pick($point, ['t', 'timestamp', 'time', 'date', 'datetime', 'day', 'x', 'bucket', 'period',
                'created_at']);
            $ts = self::ts($raw);
            return $ts === null ? null : $ts * 1000;
        };
        $addSeries = static function ($name, $points) use (&$series, $pointValue, $pointTime) {
            $out = [];
            foreach ((array) $points as $point) {
                $t = $pointTime($point);
                $v = $pointValue($point);
                if ($t !== null && $v !== null) {
                    $out[] = ['t' => $t, 'v' => $v];
                }
            }
            if ($out) {
                usort($out, static function ($a, $b) {
                    return $a['t'] <=> $b['t'];
                });
                // FlowDS kind=monitor series are per-day usage already.
                $series[] = ['name' => (string) $name, 'points' => $out];
            }
        };

        // {series: [{name, points|data: [...]}]}
        $rawSeries = self::pick($data, ['series', 'datasets']);
        if (is_array($rawSeries)) {
            $labels = isset($data['labels']) && is_array($data['labels']) ? $data['labels'] : null;
            foreach ($rawSeries as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $name = self::label(self::pick($item, ['name', 'label', 'monitor', 'monitor_name', 'device',
                    'title']));
                if ($name === null) {
                    $id = self::pick($item, ['monitor_id', 'id']);
                    $name = $monitorLabel . ($id !== null ? ' ' . $id : '');
                } elseif (is_numeric($name)) {
                    $name = $monitorLabel . ' ' . $name;
                }
                // FlowDS series: data_gb is GiB, data is BYTES. Prefer
                // data_gb; never plot raw bytes as GiB (axis exploded).
                $points = self::pick($item, ['data_gb', 'points', 'values', 'results']);
                $pointsAreBytes = false;
                if ($points === null) {
                    $points = self::pick($item, ['data']);
                    $pointsAreBytes = true;
                }
                if (is_array($points) && $labels !== null && isset($points[0]) && is_numeric($points[0])) {
                    $zipped = [];
                    foreach ($points as $i => $v) {
                        $zipped[] = ['t' => isset($labels[$i]) ? $labels[$i] : null,
                            'value' => $pointsAreBytes ? (float) $v / 1073741824 : $v];
                    }
                    $points = $zipped;
                }
                $addSeries($name, is_array($points) ? $points : []);
            }
            if ($series) {
                return $series;
            }
        }

        // Flat list: either series rows or points grouped by monitor/device.
        $rows = self::rows(['ok' => true, 'data' => $data]);
        if (!$rows && isset($data[0]) && is_array($data[0])) {
            $rows = $data;
        }
        $grouped = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $points = self::pick($row, ['points', 'data', 'values']);
            if (is_array($points) && $points && is_array(reset($points))) {
                $name = self::label(self::pick($row, ['name', 'label', 'monitor', 'monitor_name', 'device',
                    'title']));
                $addSeries($name === null ? $monitorLabel : $name, $points);
                continue;
            }
            $group = self::label(self::pick($row, ['monitor', 'monitor_name', 'device', 'name', 'label']));
            if ($group === null) {
                $id = self::pick($row, ['monitor_id', 'device_id']);
                $group = $id !== null ? $monitorLabel . ' ' . $id : $monitorLabel;
            } elseif (is_numeric($group)) {
                $group = $monitorLabel . ' ' . $group;
            }
            $grouped[$group][] = $row;
        }
        foreach ($grouped as $name => $points) {
            $addSeries($name, $points);
        }
        return $series;
    }

    private static function capsuleAvailable(): bool
    {
        return class_exists('\\WHMCS\\Database\\Capsule');
    }

    private static function productGroups(): array
    {
        if (!self::capsuleAvailable()) {
            return [];
        }
        $rows = ProductGroup::query()
            ->select('id', 'name')
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        $groups = [];
        foreach ($rows as $row) {
            $groups[] = ['id' => (int) $row->id, 'name' => (string) $row->name];
        }
        return $groups;
    }

    private static function products($groupId): array
    {
        if (!self::capsuleAvailable()) {
            return [];
        }
        $rows = Product::query()
            ->select('id', 'gid', 'name', 'servertype')
            ->where('gid', (int) $groupId)
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        $products = [];
        $ids = [];
        foreach ($rows as $row) {
            $products[] = [
                'id' => (int) $row->id,
                'gid' => (int) $row->gid,
                'name' => (string) $row->name,
                'servertype' => isset($row->servertype) ? (string) $row->servertype : '',
                'module_selected' => isset($row->servertype)
                    && strcasecmp(trim((string) $row->servertype), 'flowds') === 0,
                'fields_count' => null,
                'fields_added' => false,
            ];
            $ids[] = (int) $row->id;
        }
        if ($ids) {
            try {
                $fieldRows = CustomField::query()
                    ->select('relid', 'fieldname')
                    ->where('type', 'product')
                    ->whereIn('relid', $ids)
                    ->get();
                $required = [];
                foreach (FieldService::definitions() as $definition) {
                    $required[] = $definition['name'];
                }
                $byId = [];
                $namesById = [];
                foreach ($fieldRows as $fieldRow) {
                    $relid = (int) $fieldRow->relid;
                    $byId[$relid] = isset($byId[$relid]) ? $byId[$relid] + 1 : 1;
                    $namesById[$relid][] = trim(explode('|', (string) $fieldRow->fieldname)[0]);
                }
                foreach ($products as $i => $product) {
                    $products[$i]['fields_count'] = isset($byId[$product['id']]) ? $byId[$product['id']] : 0;
                    $present = isset($namesById[$product['id']]) ? $namesById[$product['id']] : [];
                    $products[$i]['fields_added'] = count(array_intersect($required, $present)) === count($required);
                }
            } catch (\Throwable $e) {
                // fields_count stays null; the buttons still work.
            }
        }
        return $products;
    }

    private static function productExists($productId): bool
    {
        if (!self::capsuleAvailable()) {
            return false;
        }
        return Product::query()
            ->where('id', (int) $productId)
            ->exists();
    }

}
