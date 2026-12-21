<?php
/**
 * FlowDS WHMCS module — Ajax actions for the admin panel.
 *
 * POST to the module link with flowds_ajax=1 and a whitelisted
 * action. Mutating actions require POST + a valid WHMCS admin CSRF
 * token (read-only actions are POST + token too, so the endpoint is
 * never usable cross-site). All data is fetched server-side through
 * ApiClient; the API key never reaches the browser. Responses keep
 * the {ok, data, error} shape the admin JS expects.
 */

namespace WHMCS\Module\Addon\Flowds\Http;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Application\ApiClient;
use WHMCS\Module\Addon\Flowds\Application\FieldService;
use WHMCS\Module\Addon\Flowds\Repository\QueueRepository;
use WHMCS\Module\Addon\Flowds\Repository\SettingsRepository;
use WHMCS\Module\Addon\Flowds\Support\Phone;
use WHMCS\Module\Addon\Flowds\Support\ShamsiDate;
use WHMCS\Module\Addon\Flowds\Support\Translator;

final class ApiController
{
    /** @var array{base_url:string,api_key:string,refresh_minutes:int,language:string} */
    private array $settings;

    private Translator $translator;

    public function __construct(array $settings, Translator $translator)
    {
        $this->settings = $settings;
        $this->translator = $translator;
    }

    /** First present, non-empty value among $keys in $row. */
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

    /** Numeric GiB value from a row: GiB keys first, then byte keys. */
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

    /** Human label for a value that may be a scalar, an id, or a nested row. */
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

    /** Unix timestamp (seconds) for an API date value, or null. */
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

    /** Display date: Jalali for farsi, Gregorian otherwise; time kept if present. */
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

    /** Extract the row list from an API result envelope. */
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

    /** Normalised service status string. */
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

    /** Active = not ended/cancelled; limited/blocked services are still active. */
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
        $monthly = self::gb($row, ['monthly_traffic_gb', 'traffic_gb', 'quota_gb', 'limit_gb', 'allocated_gb'], ['monthly_traffic_bytes', 'quota_bytes', 'limit_bytes']);
        $extra = self::gb($row, ['extra_traffic_gb', 'purchased_gb'], ['extra_traffic_bytes']);
        if ($monthly !== null) {
            return $monthly + ($extra ?? 0.0);
        }
        return $extra;
    }

    /** Normalise a chart payload into [{name, points:[{t:ms, v:GiB}]}]. */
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
            $raw = self::pick($point, ['t', 'timestamp', 'time', 'date', 'datetime', 'day', 'x', 'bucket', 'period', 'created_at']);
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
                // FlowDS kind=monitor series are CUMULATIVE over the range:
                // each point already includes all previous days. The
                // dashboard chart is daily usage, so convert to per-day
                // deltas (first point is that day's usage; a drop means a
                // reset, so that day counts its own value).
                $prev = null;
                foreach ($out as $i => $point) {
                    if ($prev !== null) {
                        $out[$i]['v'] = $point['v'] >= $prev
                            ? $point['v'] - $prev
                            : $point['v'];
                    }
                    $prev = $point['v'];
                }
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
                $name = self::label(self::pick($item, ['name', 'label', 'monitor', 'monitor_name', 'device', 'title']));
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
                $name = self::label(self::pick($row, ['name', 'label', 'monitor', 'monitor_name', 'device', 'title']));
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
        $rows = \WHMCS\Database\Capsule::table('tblproductgroups')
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
        $rows = \WHMCS\Database\Capsule::table('tblproducts')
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
                $fieldRows = \WHMCS\Database\Capsule::table('tblcustomfields')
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
        return \WHMCS\Database\Capsule::table('tblproducts')
            ->where('id', (int) $productId)
            ->exists();
    }

    private function dataDashboard(): array
    {
        $api = $this->api();
        $errors = [];

        $series = [];
        if ($api !== null) {
            try {
                $charts = $api->charts(['kind' => 'monitor', 'range' => '30d']);
                if (is_array($charts) && !empty($charts['ok'])) {
                    $series = self::chartSeries(
                        isset($charts['data']) ? $charts['data'] : null,
                        $this->settings['language']
                    );
                } else {
                    $errors[] = self::resultError($charts, 'Chart data could not be loaded.');
                }
            } catch (\Throwable $e) {
                $errors[] = $e->getMessage();
            }
        } else {
            $errors[] = 'FlowDS API client is not available.';
        }

        list($services, $servicesError) = $this->all($api, 'services');
        if ($servicesError !== null) {
            $errors[] = $servicesError;
        }
        list($purchases, $purchasesError) = $this->all($api, 'purchases');
        if ($purchasesError !== null) {
            $errors[] = $purchasesError;
        }

        $activeServices = null;
        $usedGb = null;
        if ($servicesError === null) {
            $activeServices = 0;
            $usedGb = 0.0;
            foreach ($services as $service) {
                if (!is_array($service)) {
                    continue;
                }
                if (self::isActiveService($service)) {
                    $activeServices++;
                }
                $used = self::serviceUsedGb($service);
                if ($used !== null) {
                    $usedGb += $used;
                }
            }
        }
        // Purchased = extra traffic actually on services (extra_traffic_bytes);
        // purchases list is fallback only (its permission may be absent).
        $purchasedGb = null;
        if ($servicesError === null) {
            $purchasedGb = 0.0;
            foreach ($services as $service) {
                if (is_array($service)) {
                    $extra = self::gb($service, ['extra_traffic_gb', 'purchased_gb'], ['extra_traffic_bytes', 'purchased_bytes']);
                    if ($extra !== null) { $purchasedGb += $extra; }
                }
            }
        }
        if ($purchasedGb === null && $purchasesError === null) {
            $purchasedGb = 0.0;
            foreach ($purchases as $purchase) {
                if (!is_array($purchase)) {
                    continue;
                }
                $gb = self::gb($purchase, ['gb', 'amount_gb', 'traffic_gb', 'purchased_gb', 'extra_traffic_gb'], ['bytes', 'amount_bytes', 'extra_traffic_bytes']);
                if ($gb !== null) {
                    $purchasedGb += $gb;
                }
            }
        }

        return [
            'cards' => [
                'active_services' => $activeServices,
                'purchased_gb' => $purchasedGb,
                'used_gb' => $usedGb,
            ],
            'series' => $series,
            'errors' => array_values(array_unique($errors)),
        ];
    }

    private function dataCustomers(): array
    {
        $api = $this->api();
        $errors = [];
        list($customers, $customersError) = $this->all($api, 'customers');
        if ($customersError !== null) {
            $errors[] = $customersError;
        }
        list($services, $servicesError) = $this->all($api, 'services');
        if ($servicesError !== null) {
            $errors[] = $servicesError;
        }

        // Active service counts keyed by customer_code and by internal id.
        $byCode = [];
        $byId = [];
        foreach ($services as $service) {
            if (!is_array($service) || !self::isActiveService($service)) {
                continue;
            }
            $code = self::pick($service, ['customer_code']);
            if ($code === null && isset($service['customer']) && is_array($service['customer'])) {
                $code = self::pick($service['customer'], ['customer_code', 'code']);
            }
            if ($code !== null && $code !== '') {
                $byCode[(string) $code] = isset($byCode[(string) $code]) ? $byCode[(string) $code] + 1 : 1;
            }
            $customerId = self::pick($service, ['customer_id']);
            if ($customerId === null && isset($service['customer']) && is_numeric($service['customer'])) {
                $customerId = $service['customer'];
            }
            if ($customerId !== null && $customerId !== '') {
                $byId[(string) $customerId] = isset($byId[(string) $customerId]) ? $byId[(string) $customerId] + 1 : 1;
            }
        }

        // Dedupe by customer_code (fallback: internal id, then email).
        $deduped = [];
        foreach ($customers as $customer) {
            if (!is_array($customer)) {
                continue;
            }
            $code = self::pick($customer, ['customer_code', 'code']);
            $id = self::pick($customer, ['id']);
            $email = self::pick($customer, ['email']);
            $key = $code !== null && $code !== ''
                ? 'code:' . $code
                : ($id !== null ? 'id:' . $id : 'email:' . strtolower((string) $email));
            if (!isset($deduped[$key])) {
                $deduped[$key] = [
                    'customer_code' => $code !== null ? (string) $code : null,
                    'name' => self::label(self::pick($customer, ['name', 'full_name', 'company', 'company_name', 'title'])),
                    'email' => $email !== null ? (string) $email : null,
                    'phone' => ($phone = self::pick($customer, ['phone', 'mobile', 'phonenumber'])) !== null ? (string) $phone : null,
                    '_id' => $id,
                ];
            } else {
                foreach (['name', 'email', 'phone'] as $field) {
                    if (empty($deduped[$key][$field])) {
                        $value = self::pick($customer, [$field, 'full_name', 'mobile']);
                        if ($value !== null) {
                            $deduped[$key][$field] = (string) $value;
                        }
                    }
                }
            }
        }

        // Intersection only: a customer is listed only when present in
        // BOTH FlowDS (API list above) and WHMCS (tblclients). Primary
        // match is customer_code = WHMCS userid; exact unique email or
        // phone is only a fallback when the code does not match.
        $whmcsById = [];
        $whmcsByEmail = [];
        $whmcsByPhone = [];
        if (self::capsuleAvailable()) {
            try {
                $rows = \WHMCS\Database\Capsule::table('tblclients')
                    ->select('id', 'firstname', 'lastname', 'companyname', 'email', 'phonenumber')
                    ->get();
                foreach ($rows as $row) {
                    $client = [
                        'id' => (int) $row->id,
                        'name' => trim(trim((string) ($row->firstname ?? '')) . ' ' . trim((string) ($row->lastname ?? ''))),
                        'company' => trim((string) ($row->companyname ?? '')),
                        'email' => trim((string) ($row->email ?? '')),
                        'phone' => Phone::normalize((string) ($row->phonenumber ?? '')),
                    ];
                    if ($client['name'] === '') {
                        $client['name'] = $client['company'];
                    }
                    $whmcsById[(string) $client['id']] = $client;
                    $emailKey = strtolower($client['email']);
                    if ($emailKey !== '') {
                        $whmcsByEmail[$emailKey] = isset($whmcsByEmail[$emailKey]) ? null : $client;
                    }
                    $phoneKey = Phone::normalize($client['phone']);
                    if ($phoneKey !== '' && $phoneKey !== null) {
                        $whmcsByPhone[$phoneKey] = isset($whmcsByPhone[$phoneKey]) ? null : $client;
                    }
                }
            } catch (\Throwable $e) {
                $whmcsById = [];
            }
        }

        $out = [];
        $seenWhmcs = [];
        foreach ($deduped as $customer) {
            $code = $customer['customer_code'];
            $client = ($code !== null && ctype_digit($code) && isset($whmcsById[$code]))
                ? $whmcsById[$code] : null;
            if ($client === null && !empty($customer['email'])) {
                $emailKey = strtolower(trim((string) $customer['email']));
                $client = $whmcsByEmail[$emailKey] ?? null;
            }
            if ($client === null && !empty($customer['phone'])) {
                $phoneKey = Phone::normalize((string) $customer['phone']);
                $client = ($phoneKey !== '' && $phoneKey !== null)
                    ? ($whmcsByPhone[$phoneKey] ?? null) : null;
            }
            if ($client === null || isset($seenWhmcs[$client['id']])) {
                continue; // API-only (or duplicate) — never listed.
            }
            $seenWhmcs[$client['id']] = true;
            $apiCode = $code;
            $code = (string) $client['id'];
            $count = null;
            if ($servicesError === null) {
                $count = 0;
                if ($apiCode !== null && isset($byCode[$apiCode])) {
                    $count = $byCode[$apiCode];
                } elseif (isset($byCode[$code])) {
                    $count = $byCode[$code];
                } elseif ($customer['_id'] !== null && isset($byId[(string) $customer['_id']])) {
                    $count = $byId[(string) $customer['_id']];
                }
            }
            $out[] = [
                'customer_code' => $code,
                'name' => $client['name'] !== '' ? $client['name'] : $customer['name'],
                'email' => $client['email'] !== '' ? $client['email'] : $customer['email'],
                'phone' => $client['phone'] !== '' ? $client['phone'] : Phone::normalize((string) $customer['phone']),
                'active_services' => $count,
                // customer_code is the WHMCS client id (numeric, no prefix).
                'whmcs_url' => ($code !== null && ctype_digit($code))
                    ? 'clientsummary.php?userid=' . (int) $code
                    : null,
            ];
        }
        usort($out, static function ($a, $b) {
            $cmp = strcasecmp((string) $a['name'], (string) $b['name']);
            return $cmp !== 0 ? $cmp : strcmp((string) $a['customer_code'], (string) $b['customer_code']);
        });

        return ['customers' => $out, 'errors' => array_values(array_unique($errors))];
    }

    private function dataServices(): array
    {
        $api = $this->api();
        list($services, $error) = $this->all($api, 'services');
        if ($error !== null) {
            throw new \RuntimeException($error);
        }
        // Intersection only: listed only when present in BOTH FlowDS
        // (API list above) and WHMCS (tblhosting, service_code = id).
        $whmcsServices = [];
        if (self::capsuleAvailable()) {
            try {
                $rows = \WHMCS\Database\Capsule::table('tblhosting')
                    ->select('id', 'userid', 'domain')
                    ->get();
                foreach ($rows as $row) {
                    $whmcsServices[(string) (int) $row->id] = [
                        'userid' => (int) $row->userid,
                        'domain' => trim((string) ($row->domain ?? '')),
                    ];
                }
            } catch (\Throwable $e) {
                $whmcsServices = [];
            }
        }
        $out = [];
        $seenServices = [];
        foreach ($services as $service) {
            if (!is_array($service)) {
                continue;
            }
            $code = self::pick($service, ['service_code', 'code', 'id']);
            if ($code === null || !ctype_digit((string) $code)
                || !isset($whmcsServices[(string) (int) $code])
                || isset($seenServices[(string) (int) $code])) {
                continue; // FlowDS-only (or duplicate) — never listed.
            }
            $seenServices[(string) (int) $code] = true;
            $whmcsService = $whmcsServices[(string) (int) $code];
            $customerCode = self::pick($service, ['customer_code']);
            if ($customerCode === null && isset($service['customer']) && is_array($service['customer'])) {
                $customerCode = self::pick($service['customer'], ['customer_code', 'code']);
            }
            $customerCode = (string) $whmcsService['userid'];
            $endsAt = self::pick($service, ['ends_at', 'end_at', 'expires_at', 'expiry_date', 'next_due_date']);
            $whmcsUrl = null;
            if ($code !== null && ctype_digit((string) $code)) {
                // service_code is the WHMCS service id (numeric, no prefix).
                $whmcsUrl = 'clientsservices.php?'
                    . ($customerCode !== null && ctype_digit((string) $customerCode)
                        ? 'userid=' . (int) $customerCode . '&'
                        : '')
                    . 'id=' . (int) $code;
            }
            $out[] = [
                'service_code' => $code !== null ? (string) $code : null,
                'name' => self::label(self::pick($service, ['name', 'server_name', 'hostname', 'title']))
                    ?? ($whmcsService['domain'] !== '' ? $whmcsService['domain'] : null),
                'customer_code' => $customerCode,
                'device' => self::label(self::pick($service, ['device_name', 'device'])),
                'monitor' => self::label(self::pick($service, ['monitor_name', 'monitor'])),
                'status' => self::serviceStatus($service),
                'used_gb' => self::serviceUsedGb($service),
                'total_gb' => self::serviceTotalGb($service),
                'ends_at' => $endsAt !== null ? (string) $endsAt : null,
                'ends_display' => self::dateDisplay($endsAt, $this->settings['language']),
                'whmcs_url' => $whmcsUrl,
            ];
        }
        usort($out, static function ($a, $b) {
            $rank = static function ($row) {
                return in_array($row['status'], ['ended', 'cancelled'], true) ? 1 : 0;
            };
            $cmp = $rank($a) <=> $rank($b);
            if ($cmp !== 0) {
                return $cmp;
            }
            return (int) $a['service_code'] <=> (int) $b['service_code'];
        });
        return ['services' => $out];
    }

    private function dataPurchases(): array
    {
        $filter = isset($_POST['filter']) ? (string) $_POST['filter'] : 'all';
        if (!in_array($filter, ['all', 'applied', 'not_applied', 'not'], true)) {
            $filter = 'all';
        }
        if ($filter === 'not') {
            $filter = 'not_applied';
        }
        $sort = isset($_POST['sort']) ? (string) $_POST['sort'] : 'newest';
        if (!in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        $errors = [];
        $rows = [];

        // Applied purchases: what the FlowDS API has recorded.
        if ($filter !== 'not_applied') {
            $api = $this->api();
            list($purchases, $error) = $this->all($api, 'purchases');
            if ($error !== null) {
                $errors[] = $error;
            }
            foreach ($purchases as $purchase) {
                if (!is_array($purchase)) {
                    continue;
                }
                $created = self::pick($purchase, ['created_at', 'purchased_at', 'date', 'timestamp', 'applied_at']);
                $rows[] = [
                    'id' => self::pick($purchase, ['id']),
                    'source' => 'api',
                    'service_code' => ($v = self::pick($purchase, ['service_code', 'service'])) !== null
                        ? self::label($v) : null,
                    'customer_code' => ($v = self::pick($purchase, ['customer_code', 'customer'])) !== null
                        ? self::label($v) : null,
                    'gb' => self::gb($purchase, ['gb', 'amount_gb', 'traffic_gb', 'purchased_gb', 'extra_traffic_gb'], ['bytes', 'amount_bytes', 'extra_traffic_bytes']),
                    'applied' => true,
                    'status' => 'applied',
                    'error' => null,
                    'created_at' => $created !== null ? (string) $created : null,
                    'created_display' => self::dateDisplay($created, $this->settings['language']),
                    '_ts' => self::ts($created),
                ];
            }
        }

        // Not applied yet: local queue rows still pending/processing/failed.
        if ($filter !== 'applied') {
            $queueRows = [];
            try {
                $queueRows = QueueRepository::recent(500);
            } catch (\Throwable $e) {
                $errors[] = $e->getMessage();
            }
            foreach ((array) $queueRows as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $status = strtolower((string) self::pick($row, ['status'], 'pending'));
                if (!in_array($status, ['pending', 'processing', 'failed'], true)) {
                    continue; // done rows are already in the API purchases
                }
                $created = self::pick($row, ['created_at', 'updated_at']);
                $rows[] = [
                    'id' => isset($row['id']) ? 'Q-' . $row['id'] : null,
                    'source' => 'queue',
                    'service_code' => isset($row['serviceid']) ? (string) $row['serviceid'] : null,
                    'customer_code' => isset($row['userid']) ? (string) $row['userid'] : null,
                    'gb' => isset($row['gb']) && is_numeric($row['gb']) ? (float) $row['gb'] : null,
                    'applied' => false,
                    'status' => $status,
                    'error' => ($v = self::pick($row, ['last_error', 'error'])) !== null ? (string) $v : null,
                    'created_at' => $created !== null ? (string) $created : null,
                    'created_display' => self::dateDisplay($created, $this->settings['language']),
                    '_ts' => self::ts($created),
                ];
            }
        }

        usort($rows, static function ($a, $b) use ($sort) {
            if ($a['_ts'] === null && $b['_ts'] === null) {
                return 0;
            }
            if ($a['_ts'] === null) {
                return 1; // undated rows last in both directions
            }
            if ($b['_ts'] === null) {
                return -1;
            }
            return $sort === 'oldest' ? $a['_ts'] <=> $b['_ts'] : $b['_ts'] <=> $a['_ts'];
        });
        foreach ($rows as $i => $row) {
            unset($rows[$i]['_ts']);
        }

        return [
            'purchases' => $rows,
            'filter' => $filter,
            'sort' => $sort,
            'errors' => array_values(array_unique($errors)),
        ];
    }

    private static function queueStats(): array
    {
        $empty = ['pending' => 0, 'processing' => 0, 'done' => 0, 'failed' => 0, 'total' => 0, 'last_processed_at' => null];
        try {
            $stats = QueueRepository::stats();
            return is_array($stats) ? array_merge($empty, $stats) : $empty;
        } catch (\Throwable $e) {
            return $empty;
        }
    }

    private function dataSettingsStatus(): array
    {
        $api = $this->api();
        $apiStatus = ['ok' => false, 'status' => 0, 'error' => 'FlowDS API client is not available.'];
        if ($api !== null) {
            try {
                $ping = $api->ping();
                $apiStatus = [
                    'ok' => is_array($ping) && !empty($ping['ok']),
                    'status' => is_array($ping) && isset($ping['status']) ? (int) $ping['status'] : 0,
                    'error' => is_array($ping) && empty($ping['ok'])
                        ? self::resultError($ping, 'FlowDS API is not reachable.')
                        : null,
                ];
            } catch (\Throwable $e) {
                $apiStatus = ['ok' => false, 'status' => 0, 'error' => $e->getMessage()];
            }
        }

        $groups = [];
        $groupsError = null;
        try {
            $groups = self::productGroups();
        } catch (\Throwable $e) {
            $groupsError = $e->getMessage();
        }

        return [
            'api' => $apiStatus,
            'settings' => [
                'base_url' => $this->settings['base_url'],
                'api_key_set' => $this->settings['api_key'] !== '',
                'refresh_minutes' => $this->settings['refresh_minutes'],
                'language' => $this->settings['language'],
            ],
            'queue' => self::queueStats(),
            'groups' => $groups,
            'groups_error' => $groupsError,
            'phone_field' => $this->phoneFieldPayload(),
        ];
    }

    /**
     * Device/monitor dropdown options from the API, normalised to
     * [['id' => int, 'name' => string], ...] for FieldService.
     *
     * @return array{0:array,1:array,2:?string} [devices, monitors, error|null]
     */
    private function deviceMonitorOptions($api): array
    {
        $normalise = static function ($rows) {
            $options = [];
            foreach ($rows as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $id = self::pick($row, ['id']);
                if ($id === null || !is_numeric($id)) {
                    continue;
                }
                $name = self::label(self::pick($row, ['name', 'hostname', 'title', 'label', 'device_name', 'monitor_name']));
                $options[] = ['id' => (int) $id, 'name' => $name !== null ? $name : (string) $id];
            }
            return $options;
        };
        list($devices, $devicesError) = $this->all($api, 'devices');
        if ($devicesError !== null) {
            return [[], [], $devicesError];
        }
        list($monitors, $monitorsError) = $this->all($api, 'monitors');
        if ($monitorsError !== null) {
            return [[], [], $monitorsError];
        }
        return [$normalise($devices), $normalise($monitors), null];
    }

    /** Ensure the FlowDS custom fields on one product; returns a summary. */
    private function ensureFields($productId, array $deviceOptions, array $monitorOptions): array
    {
        $result = FieldService::ensureForProduct(
            (int) $productId,
            $deviceOptions,
            $monitorOptions
        );
        $counts = ['created' => 0, 'updated' => 0, 'exists' => 0];
        $detail = [];
        foreach ((array) $result as $field => $state) {
            $state = (string) $state;
            if (isset($counts[$state])) {
                $counts[$state]++;
            }
            $detail[] = $field . ': ' . $state;
        }
        return [
            'product_id' => (int) $productId,
            'fields' => $result,
            'created' => $counts['created'],
            'updated' => $counts['updated'],
            'exists' => $counts['exists'],
            'detail' => implode(', ', $detail),
        ];
    }

    private function fieldsMessage(array $summary, bool $refreshedOnly): string
    {
        $fa = $this->settings['language'] === 'farsi';
        if ($refreshedOnly) {
            $base = $this->translator->get('msg_options_refreshed', 'Options were refreshed successfully.', 'گزینه‌ها با موفقیت به‌روزرسانی شدند.');
        } elseif ($summary['created'] > 0) {
            $base = $this->translator->get('msg_fields_added', 'Custom fields were added successfully.', 'فیلدهای سفارشی با موفقیت افزوده شدند.');
        } else {
            $base = $this->translator->get('msg_fields_exist', 'Custom fields for this product already exist.', 'فیلدهای سفارشی این محصول از قبل وجود دارند.');
        }
        $parts = [];
        if ($fa) {
            if ($summary['created']) {
                $parts[] = 'ساخته‌شده: ' . $summary['created'];
            }
            if ($summary['updated']) {
                $parts[] = 'به‌روزرسانی‌شده: ' . $summary['updated'];
            }
            if ($summary['exists']) {
                $parts[] = 'موجود: ' . $summary['exists'];
            }
        } else {
            if ($summary['created']) {
                $parts[] = 'created: ' . $summary['created'];
            }
            if ($summary['updated']) {
                $parts[] = 'updated: ' . $summary['updated'];
            }
            if ($summary['exists']) {
                $parts[] = 'existing: ' . $summary['exists'];
            }
        }
        return $parts ? $base . ' (' . implode(', ', $parts) . ')' : $base;
    }

    /** True only when the product's Module Settings module is FlowDS. */
    private static function productModuleSelected($productId): bool
    {
        if (!self::capsuleAvailable()) {
            return false;
        }
        try {
            $servertype = \WHMCS\Database\Capsule::table('tblproducts')
                ->where('id', (int) $productId)
                ->value('servertype');
        } catch (\Throwable $e) {
            return false;
        }
        return strcasecmp(trim((string) $servertype), 'flowds') === 0;
    }

    private function moduleNotSelectedMessage(): string
    {
        return $this->translator->get(
            'msg_module_not_selected',
            'The FlowDS module is not selected for this product yet; an admin must first select the FlowDS module in the product Module Settings.',
            'برای این محصول هنوز ماژول FlowDS انتخاب نشده است؛ ادمین باید ابتدا در تنظیمات ماژول محصول، ماژول FlowDS را انتخاب کند.'
        );
    }


    /** True when all nine FlowDS custom fields already exist on a product. */
    private static function fieldsAlreadyAdded($productId): bool
    {
        if (!self::capsuleAvailable()) {
            return false;
        }
        try {
            $rows = \WHMCS\Database\Capsule::table('tblcustomfields')
                ->select('fieldname')
                ->where('type', 'product')
                ->where('relid', (int) $productId)
                ->get();
        } catch (\Throwable $e) {
            return false;
        }
        $present = [];
        foreach ($rows as $row) {
            $present[] = trim(explode('|', (string) $row->fieldname)[0]);
        }
        foreach (FieldService::definitions() as $definition) {
            if (!in_array($definition['name'], $present, true)) {
                return false;
            }
        }
        return true;
    }

    private function dataAddFields(): array
    {
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        if ($productId <= 0 || !self::productExists($productId)) {
            throw new \InvalidArgumentException(
                $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
            );
        }
        if (!self::productModuleSelected($productId)) {
            throw new \InvalidArgumentException($this->moduleNotSelectedMessage());
        }
        if (self::fieldsAlreadyAdded($productId)) {
            // Duplicate guard: never re-create fields on repeated clicks.
            $summary = [
                'product_id' => $productId,
                'fields' => [],
                'created' => 0,
                'updated' => 0,
                'exists' => count(FieldService::definitions()),
                'detail' => '',
                'fields_added' => true,
            ];
            $summary['message'] = $this->translator->get(
                'fields_exist', 'Fields added', 'فیلدها اضافه شده‌اند'
            );
            return $summary;
        }
        list($devices, $monitors, $error) = $this->deviceMonitorOptions($this->api());
        if ($error !== null) {
            throw new \RuntimeException($error);
        }
        $summary = $this->ensureFields($productId, $devices, $monitors);
        $summary['message'] = $this->fieldsMessage($summary, false);
        $summary['devices_count'] = count($devices);
        $summary['monitors_count'] = count($monitors);
        return $summary;
    }

    private function dataRefreshOptions(): array
    {
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        $groupId = isset($_POST['gid']) ? (int) $_POST['gid'] : 0;

        $productIds = [];
        if ($productId > 0) {
            if (!self::productExists($productId)) {
                throw new \InvalidArgumentException(
                    $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
                );
            }
            if (!self::productModuleSelected($productId)) {
                throw new \InvalidArgumentException($this->moduleNotSelectedMessage());
            }
            $productIds = [$productId];
        } elseif ($groupId > 0) {
            $groupProducts = self::products($groupId);
            foreach ($groupProducts as $product) {
                if (!empty($product['module_selected'])) {
                    $productIds[] = $product['id'];
                }
            }
            if (!$groupProducts) {
                throw new \InvalidArgumentException(
                    $this->translator->get('msg_no_products', 'No products were found for this group.', 'محصولی برای این گروه یافت نشد.')
                );
            }
            if (!$productIds) {
                throw new \InvalidArgumentException($this->moduleNotSelectedMessage());
            }
        } else {
            throw new \InvalidArgumentException(
                $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
            );
        }

        list($devices, $monitors, $error) = $this->deviceMonitorOptions($this->api());
        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        $results = [];
        $errors = [];
        $totals = ['created' => 0, 'updated' => 0, 'exists' => 0];
        foreach ($productIds as $id) {
            try {
                $summary = $this->ensureFields($id, $devices, $monitors);
                $results[] = $summary;
                $totals['created'] += $summary['created'];
                $totals['updated'] += $summary['updated'];
                $totals['exists'] += $summary['exists'];
            } catch (\Throwable $e) {
                $errors[] = '#' . $id . ': ' . $e->getMessage();
            }
        }
        if (!$results && $errors) {
            throw new \RuntimeException(implode(' | ', $errors));
        }
        $message = $this->fieldsMessage($totals, true);
        $message .= $this->settings['language'] === 'farsi'
            ? ' — دستگاه‌ها: ' . count($devices) . '، پایشگرها: ' . count($monitors)
            : ' — devices: ' . count($devices) . ', monitors: ' . count($monitors);
        if (!$devices || !$monitors) {
            $message .= ' | ' . $this->translator->get(
                'msg_options_empty',
                'Warning: the API returned no devices or no monitors, so that dropdown stays empty. Check the API key permissions (devices/monitors read) and that devices/monitors exist in FlowDS.',
                'هشدار: API هیچ دستگاه یا هیچ پایشگری برنگرداند، پس آن فهرست خالی می‌ماند. دسترسی کلید API (خواندن دستگاه‌ها و پایشگرها) و وجود دستگاه و پایشگر در FlowDS را بررسی کنید.'
            );
        }
        if (count($productIds) > 1) {
            $message .= $this->settings['language'] === 'farsi'
                ? ' — محصولات: ' . count($results) . '/' . count($productIds)
                : ' — products: ' . count($results) . '/' . count($productIds);
        }
        if ($errors) {
            $message .= ' | ' . implode(' | ', $errors);
        }
        return [
            'results' => $results,
            'created' => $totals['created'],
            'updated' => $totals['updated'],
            'exists' => $totals['exists'],
            'errors' => $errors,
            'devices_count' => count($devices),
            'monitors_count' => count($monitors),
            'message' => $message,
        ];
    }

    private function dataProcessQueue(): array
    {
        $result = QueueRepository::processBatch(10);
        $processed = is_array($result) && isset($result['processed']) ? (int) $result['processed'] : 0;
        $done = is_array($result) && isset($result['done']) ? (int) $result['done'] : 0;
        $failed = is_array($result) && isset($result['failed']) ? (int) $result['failed'] : 0;
        $errors = is_array($result) && isset($result['errors']) && is_array($result['errors'])
            ? array_values(array_map('strval', $result['errors']))
            : [];
        $fa = $this->settings['language'] === 'farsi';
        $message = $this->translator->get('msg_queue_processed', 'The queue was processed successfully.', 'صف با موفقیت پردازش شد.')
            . ' (' . ($fa ? 'پردازش‌شده' : 'processed') . ': ' . $processed
            . ', ' . ($fa ? 'موفق' : 'done') . ': ' . $done
            . ', ' . ($fa ? 'ناموفق' : 'failed') . ': ' . $failed . ')';
        if ($errors) {
            $message .= ' | ' . implode(' | ', $errors);
        }
        return [
            'processed' => $processed,
            'done' => $done,
            'failed' => $failed,
            'errors' => $errors,
            'queue' => self::queueStats(),
            'message' => $message,
        ];
    }


    /**
     * Phone field dropdown payload: current selection plus the
     * client custom fields. The selection is 'default' (the general
     * phone number field — its raw column name is never sent to the
     * browser) or 'client:<fieldid>'. Field entries carry the name
     * only, in the module language.
     *
     * @return array{source:string, fields:array, error:?string}
     */
    private function phoneFieldPayload(): array
    {
        $source = SettingsRepository::phoneFieldSource();
        $fields = [];
        $error = null;
        try {
            $fields = SettingsRepository::clientFields($this->settings['language']);
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }
        return [
            'source' => $source['type'] === 'client_field' && $source['field_id'] !== null
                ? 'client:' . $source['field_id']
                : 'default',
            'fields' => $fields,
            'error' => $error,
        ];
    }

    /** Save the admin's phone field selection (POST + CSRF, see handle()). */
    private function dataSavePhoneField(): array
    {
        $value = isset($_POST['phone_field']) ? trim((string) $_POST['phone_field']) : '';
        try {
            SettingsRepository::setPhoneFieldSource($value);
        } catch (\InvalidArgumentException $e) {
            throw new \InvalidArgumentException(
                $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
            );
        }
        return [
            'phone_field' => $this->phoneFieldPayload(),
            'message' => $this->translator->get(
                'msg_phone_field_saved',
                'The phone field selection was saved.',
                'انتخاب فیلد شماره تلفن ذخیره شد.'
            ),
        ];
    }

    public function handle(): void
    {
        if (function_exists('ini_set')) {
            ini_set('display_errors', '0');
        }
        $secret = $this->settings['api_key'];

        $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper((string) $_SERVER['REQUEST_METHOD']) : 'GET';
        if ($method !== 'POST') {
            JsonResponse::send(false, null, 'Method not allowed.', 405, $secret);
        }

        // CSRF: WHMCS core token, verified before anything runs. Read-only
        // actions are POST + token too, so the endpoint is never usable
        // cross-site; mutating actions additionally sit behind the same check.
        if (function_exists('check_token')) {
            $valid = check_token('WHMCS.admin.default', isset($_POST['token']) ? (string) $_POST['token'] : '');
            if ($valid === false) {
                JsonResponse::send(false, null, $this->translator->get(
                    'msg_invalid_token',
                    'Invalid security token. Reload the module page and try again.',
                    'توکن امنیتی نامعتبر است. صفحه ماژول را دوباره بارگذاری کنید و دوباره تلاش کنید.'
                ), 403, $secret);
            }
        }

        $action = isset($_POST['action']) ? (string) $_POST['action'] : '';
        $readActions = ['dashboard', 'customers', 'services', 'settings_status', 'products', 'purchases', 'queue_stats', 'phone_fields'];
        $mutatingActions = ['add_fields', 'refresh_options', 'process_queue', 'save_phone_field'];
        if (!in_array($action, array_merge($readActions, $mutatingActions), true)) {
            JsonResponse::send(false, null, 'Unknown action.', 400, $secret);
        }

        try {
            switch ($action) {
                case 'dashboard':
                    $data = $this->dataDashboard();
                    break;
                case 'customers':
                    $data = $this->dataCustomers();
                    break;
                case 'services':
                    $data = $this->dataServices();
                    break;
                case 'purchases':
                    $data = $this->dataPurchases();
                    break;
                case 'settings_status':
                    $data = $this->dataSettingsStatus();
                    break;
                case 'queue_stats':
                    $data = ['queue' => self::queueStats()];
                    break;
                case 'products':
                    $groupId = isset($_POST['gid']) ? (int) $_POST['gid'] : 0;
                    if ($groupId <= 0) {
                        throw new \InvalidArgumentException(
                            $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
                        );
                    }
                    $data = ['products' => self::products($groupId)];
                    break;
                case 'add_fields':
                    $data = $this->dataAddFields();
                    break;
                case 'refresh_options':
                    $data = $this->dataRefreshOptions();
                    break;
                case 'process_queue':
                    $data = $this->dataProcessQueue();
                    break;
                case 'phone_fields':
                    $data = ['phone_field' => $this->phoneFieldPayload()];
                    break;
                case 'save_phone_field':
                    $data = $this->dataSavePhoneField();
                    break;
                default:
                    $data = null;
            }
            JsonResponse::send(true, $data, null, 200, $secret);
        } catch (\InvalidArgumentException $e) {
            JsonResponse::send(false, null, $e->getMessage(), 400, $secret);
        } catch (\Throwable $e) {
            JsonResponse::send(false, null, $e->getMessage(), 500, $secret);
        }
    }
}
