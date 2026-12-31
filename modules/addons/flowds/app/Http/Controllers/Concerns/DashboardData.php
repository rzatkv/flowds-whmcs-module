<?php
/** DashboardData — extracted from ApiController; same methods, same behavior. */

namespace WHMCS\Module\Addon\Flowds\Http\Controllers\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Client;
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

trait DashboardData
{
    private function dataDashboard(): array
    {
        $api = $this->api();
        $errors = [];

        $trafficRange = self::trafficChartRange($_POST['traffic_range'] ?? '30d');
        $purchasesRange = self::chartRange($_POST['purchases_range'] ?? '30d');
        list($series, $trafficError) =
            $this->trafficChartSeries($api, $trafficRange);
        if ($trafficError !== null) {
            $errors[] = $trafficError;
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
                    $extra = self::gb($service, ['extra_traffic_gb', 'purchased_gb'], ['extra_traffic_bytes',
                        'purchased_bytes']);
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
                $gb = self::gb($purchase, ['gb', 'amount_gb', 'traffic_gb', 'purchased_gb', 'extra_traffic_gb'],
                    ['bytes', 'amount_bytes', 'extra_traffic_bytes']);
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
            'traffic_range' => $trafficRange,
            'purchases_series' => $purchasesError === null
                ? self::purchasesChartSeries(
                    $purchases, $purchasesRange, $this->settings['language'])
                : [],
            'purchases_range' => $purchasesRange,
            'errors' => array_values(array_unique($errors)),
        ];
    }


    /**
     * Purchases chart ranges: key => [window seconds, bucket seconds].
     * Bucketed here from the purchases list the dashboard already
     * reads, so every requested range works with the current API.
     */
    private static function chartRanges(): array
    {
        return [
            '30m' => [1800, 60],
            '1h' => [3600, 120],
            '3h' => [10800, 300],
            '6h' => [21600, 600],
            '1d' => [86400, 1800],
            '2d' => [172800, 3600],
            '7d' => [604800, 10800],
            '30d' => [2592000, 86400],
            '180d' => [15552000, 259200],
            '365d' => [31536000, 604800],
            '730d' => [63072000, 1209600],
        ];
    }

    private static function chartRange($value): string
    {
        $value = is_string($value) ? trim($value) : '';
        return isset(self::chartRanges()[$value]) ? $value : '30d';
    }

    /**
     * Traffic chart ranges the FlowDS charts API actually accepts
     * (backend/core/stats.py chart_data + docs_data.py in rzatkv/FlowDS):
     * 24h, 7d, month (current Jalali month) and 30d, all per-day
     * points. Anything else silently falls back to 30d upstream, so
     * no other range is ever offered or sent.
     */
    private static function trafficChartRange($value): string
    {
        $value = is_string($value) ? trim($value) : '';
        return in_array($value, ['24h', '7d', 'month', '30d'], true)
            ? $value : '30d';
    }

    /**
     * Traffic (per-monitor) series for one API-supported range.
     *
     * @return array{0:array,1:?string} [series, error]
     */
    private function trafficChartSeries($api, string $range): array
    {
        if ($api === null) {
            return [[], 'FlowDS API client is not available.'];
        }
        try {
            $charts = $api->charts(['kind' => 'monitor', 'range' => $range]);
            if (is_array($charts) && !empty($charts['ok'])) {
                return [self::chartSeries(
                    isset($charts['data']) ? $charts['data'] : null,
                    $this->settings['language']
                ), null];
            }
            return [[], self::resultError(
                $charts, 'Chart data could not be loaded.')];
        } catch (\Throwable $e) {
            return [[], $e->getMessage()];
        }
    }

    /** Purchases series: applied purchases summed into time buckets. */
    private static function purchasesChartSeries(
        array $purchases, string $range, string $language
    ): array {
        list($window, $bucket) = self::chartRanges()[$range];
        $now = time();
        $start = $now - $window;
        // Align day-sized buckets to local midnight, finer ones to epoch.
        $offset = $bucket >= 86400
            ? (int) date('Z', $now) : 0;
        $first = (int) (floor(($start + $offset) / $bucket) * $bucket) - $offset;
        $points = [];
        for ($t = $first; $t <= $now; $t += $bucket) {
            $points[$t] = 0.0;
        }
        foreach ($purchases as $purchase) {
            if (!is_array($purchase)) {
                continue;
            }
            $ts = self::ts(self::pick($purchase, [
                'created_at', 'purchased_at', 'date', 'timestamp',
                'applied_at',
            ]));
            $gb = self::gb($purchase, [
                'gb', 'amount_gb', 'traffic_gb', 'purchased_gb',
                'extra_traffic_gb',
            ], ['bytes', 'amount_bytes', 'extra_traffic_bytes']);
            if ($ts === null || $gb === null || $gb < 0
                || $ts < $start || $ts > $now) {
                continue;
            }
            $key = (int) (floor(($ts + $offset) / $bucket) * $bucket) - $offset;
            if (isset($points[$key])) {
                $points[$key] += $gb;
            }
        }
        $out = [];
        foreach ($points as $t => $v) {
            $out[] = ['t' => $t * 1000, 'v' => round($v, 6)];
        }
        return [[
            'name' => $language === 'farsi'
                ? 'خریدهای ترافیک' : 'Traffic purchases',
            'points' => $out,
        ]];
    }

    /**
     * One dashboard chart only, so changing a range never re-reads
     * the whole dashboard on the production system.
     */
    private function dataDashboardChart(): array
    {
        $api = $this->api();
        $chart = (string) ($_POST['chart'] ?? '');
        if ($chart === 'purchases') {
            $range = self::chartRange($_POST['range'] ?? '30d');
            list($purchases, $error) = $this->all($api, 'purchases');
            return [
                'chart' => 'purchases',
                'range' => $range,
                'series' => $error === null
                    ? self::purchasesChartSeries(
                        $purchases, $range, $this->settings['language'])
                    : [],
                'errors' => $error === null ? [] : [$error],
            ];
        }
        $range = self::trafficChartRange($_POST['range'] ?? '30d');
        list($series, $error) = $this->trafficChartSeries($api, $range);
        return [
            'chart' => 'traffic',
            'range' => $range,
            'series' => $series,
            'errors' => $error === null ? [] : [$error],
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

        // WHMCS services by id: owner + domain, used to name a
        // customer's active dedicated servers (never just count them).
        $whmcsServices = [];
        if (self::capsuleAvailable()) {
            try {
                foreach (HostingService::query()
                    ->select('id', 'userid', 'domain', 'amount')
                    ->get() as $row) {
                    $whmcsServices[(string) (int) $row->id] = [
                        'userid' => (string) (int) $row->userid,
                        'domain' => trim((string) ($row->domain ?? '')),
                        'amount' => isset($row->amount)
                            && is_numeric($row->amount)
                            ? (float) $row->amount : null,
                    ];
                }
            } catch (\Throwable $e) {
                $whmcsServices = [];
            }
        }

        // Device/monitor names for the popup rows (never bare ids).
        $nameMaps = $services ? $this->nameMaps($api)
            : ['devices' => [], 'monitors' => []];
        $currencySuffixes = $this->currencySuffixes();

        // Active service counts and names, keyed by customer_code
        // and by internal id. The name is the dedicated server name
        // from FlowDS, falling back to the WHMCS service domain.
        $byCode = [];
        $byId = [];
        $namesByCode = [];
        $namesById = [];
        $listByCode = [];
        $listById = [];
        foreach ($services as $service) {
            if (!is_array($service) || !self::isActiveService($service)) {
                continue;
            }
            $serviceCode = self::pick($service, ['service_code', 'code', 'id']);
            $whmcsService = ($serviceCode !== null
                && ctype_digit((string) $serviceCode))
                ? ($whmcsServices[(string) (int) $serviceCode] ?? null)
                : null;
            $serviceName = self::label(self::pick(
                $service,
                ['name', 'server_name', 'hostname', 'title', 'domain']
            ));
            if ($serviceName === null && $whmcsService !== null
                && $whmcsService['domain'] !== '') {
                $serviceName = $whmcsService['domain'];
            }
            $nameKey = ($serviceCode !== null && $serviceCode !== '')
                ? (string) $serviceCode : (string) $serviceName;
            $code = self::pick($service, ['customer_code']);
            if ($code === null && isset($service['customer']) && is_array($service['customer'])) {
                $code = self::pick($service['customer'], ['customer_code', 'code']);
            }
            $ownerCodes = [];
            if ($code !== null && $code !== '') {
                $ownerCodes[] = (string) $code;
            }
            if ($whmcsService !== null
                && !in_array($whmcsService['userid'], $ownerCodes, true)) {
                $ownerCodes[] = $whmcsService['userid'];
            }
            // Full row for the customer's active-services popup,
            // built from this same fetch (no extra API request).
            $endsAt = self::pick($service, ['ends_at', 'end_at',
                'expires_at', 'expiry_date', 'next_due_date']);
            $serviceRow = [
                'service_code' => $serviceCode !== null
                    ? (string) $serviceCode : null,
                'name' => $serviceName,
                'device' => self::resolveName(
                    self::pick($service,
                        ['device_name', 'device', 'device_id']),
                    $nameMaps['devices']),
                'monitor' => self::resolveName(
                    self::pick($service,
                        ['monitor_name', 'monitor', 'monitor_id']),
                    $nameMaps['monitors']),
                'status' => self::serviceStatus($service),
                'used_gb' => self::serviceUsedGb($service),
                'total_gb' => self::serviceTotalGb($service),
                'ends_at' => $endsAt !== null ? (string) $endsAt : null,
                'ends_display' => self::dateDisplay(
                    $endsAt, $this->settings['language']),
                'amount' => $whmcsService['amount'] ?? null,
                'currency_suffix' => $currencySuffixes['services']
                    [(string) $serviceCode]
                    ?? $currencySuffixes['default'],
                'whmcs_url' => ($serviceCode !== null
                    && ctype_digit((string) $serviceCode))
                    ? 'clientsservices.php?id=' . (int) $serviceCode
                    : null,
            ];
            foreach ($ownerCodes as $ownerCode) {
                $byCode[$ownerCode] = isset($byCode[$ownerCode])
                    ? $byCode[$ownerCode] + 1 : 1;
                if ($serviceName !== null && $serviceName !== '') {
                    $namesByCode[$ownerCode][$nameKey] = $serviceName;
                }
                $listByCode[$ownerCode][$nameKey] = $serviceRow;
            }
            $customerId = self::pick($service, ['customer_id']);
            if ($customerId === null && isset($service['customer']) && is_numeric($service['customer'])) {
                $customerId = $service['customer'];
            }
            if ($customerId !== null && $customerId !== '') {
                $byId[(string) $customerId] = isset($byId[(string) $customerId]) ? $byId[(string) $customerId] + 1
                    : 1;
                if ($serviceName !== null && $serviceName !== '') {
                    $namesById[(string) $customerId][$nameKey] = $serviceName;
                }
                $listById[(string) $customerId][$nameKey] = $serviceRow;
            }
        }

        // Service search index: service id/name per customer, so the
        // customers search also finds a customer by their service.
        $serviceIndex = [];
        foreach ($services as $service) {
            if (!is_array($service)) {
                continue;
            }
            $svcCode = self::pick($service, ['service_code', 'code', 'id']);
            $svcName = self::label(self::pick(
                $service,
                ['name', 'server_name', 'hostname', 'title', 'domain']
            ));
            $owner = self::pick($service, ['customer_code']);
            if ($owner === null && isset($service['customer'])
                && is_array($service['customer'])) {
                $owner = self::pick($service['customer'], ['customer_code', 'code']);
            }
            if ($owner !== null && $owner !== '') {
                $serviceIndex[(string) $owner][] = trim(
                    ((string) ($svcCode ?? '')) . ' ' . ((string) ($svcName ?? ''))
                );
            }
        }
        foreach ($whmcsServices as $serviceId => $whmcsService) {
            $serviceIndex[$whmcsService['userid']][] = trim(
                $serviceId . ' ' . $whmcsService['domain']
            );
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
                    'name' => self::label(self::pick($customer, ['name', 'full_name', 'company', 'company_name',
                        'title'])),
                    'email' => $email !== null ? (string) $email : null,
                    'phone' => ($phone = self::pick($customer, ['phone', 'mobile', 'phonenumber'])) !== null
                        ? (string) $phone : null,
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
                $rows = Client::query()
                    ->select('id', 'firstname', 'lastname', 'companyname', 'email', 'phonenumber')
                    ->get();
                foreach ($rows as $row) {
                    $client = [
                        'id' => (int) $row->id,
                        'name' => trim(trim((string) ($row->firstname ?? '')) . ' ' . trim((string) (
                            $row->lastname ?? ''))),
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
            $serviceNames = [];
            $serviceList = [];
            if ($servicesError === null) {
                $count = 0;
                if ($apiCode !== null && isset($byCode[$apiCode])) {
                    $count = $byCode[$apiCode];
                    $serviceNames = array_values($namesByCode[$apiCode] ?? []);
                    $serviceList = array_values($listByCode[$apiCode] ?? []);
                } elseif (isset($byCode[$code])) {
                    $count = $byCode[$code];
                    $serviceNames = array_values($namesByCode[$code] ?? []);
                    $serviceList = array_values($listByCode[$code] ?? []);
                } elseif ($customer['_id'] !== null && isset($byId[(string) $customer['_id']])) {
                    $count = $byId[(string) $customer['_id']];
                    $serviceNames = array_values(
                        $namesById[(string) $customer['_id']] ?? []
                    );
                    $serviceList = array_values(
                        $listById[(string) $customer['_id']] ?? []
                    );
                }
            }
            $out[] = [
                'customer_code' => $code,
                'company' => $client['company'],
                'services_search' => implode(' ', array_merge(
                    $serviceIndex[$code] ?? [],
                    $apiCode !== null ? ($serviceIndex[(string) $apiCode] ?? []) : []
                )),
                'name' => $client['name'] !== '' ? $client['name'] : $customer['name'],
                'email' => $client['email'] !== '' ? $client['email'] : $customer['email'],
                'phone' => $client['phone'] !== '' ? $client['phone'] : Phone::normalize((string) $customer['phone']),
                'active_services' => $count,
                'active_service_names' => $serviceNames,
                'active_service_list' => $serviceList,
                // customer_code is the WHMCS client id (numeric, no prefix).
                'whmcs_url' => ($code !== null && ctype_digit($code))
                    ? 'clientssummary.php?userid=' . (int) $code
                    : null,
            ];
        }
        usort($out, static function ($a, $b) {
            $cmp = strcasecmp((string) $a['name'], (string) $b['name']);
            return $cmp !== 0 ? $cmp : strcmp((string) $a['customer_code'], (string) $b['customer_code']);
        });

        // Ajax search over the displayed table fields. The admin UI
        // filters locally; this stays correct for any other caller:
        // per-field matching with Persian/Arabic digit and letter
        // normalisation, every query word required, and no
        // digits-of-everything fallback (that matched «1» anywhere).
        $query = trim((string) ($_POST['q'] ?? ''));
        if ($query !== '') {
            $normalise = static function ($value) {
                $text = is_array($value)
                    ? implode(' ', $value) : (string) $value;
                $text = strtr($text, [
                    '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3',
                    '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7',
                    '۸' => '8', '۹' => '9',
                    '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3',
                    '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7',
                    '٨' => '8', '٩' => '9',
                    'ي' => 'ی', 'ك' => 'ک',
                    "\xE2\x80\x8C" => '', "\xE2\x80\x8D" => '',
                    ',' => '', '٬' => '',
                ]);
                return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $text)));
            };
            $words = explode(' ', $normalise($query));
            $out = array_values(array_filter(
                $out,
                static function ($row) use ($words, $normalise) {
                    $haystack = $normalise(implode(' ', [
                        (string) ($row['customer_code'] ?? ''),
                        (string) ($row['name'] ?? ''),
                        (string) ($row['company'] ?? ''),
                        (string) ($row['email'] ?? ''),
                        (string) ($row['active_services'] ?? ''),
                        implode(' ', $row['active_service_names'] ?? []),
                    ]));
                    foreach ($words as $word) {
                        if ($word !== ''
                            && strpos($haystack, $word) === false) {
                            return false;
                        }
                    }
                    return true;
                }
            ));
        }

        return ['customers' => $out, 'errors' => array_values(array_unique($errors))];
    }

}
