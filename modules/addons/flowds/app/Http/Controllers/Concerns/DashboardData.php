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

        // WHMCS services by id: owner + domain, used to name a
        // customer's active dedicated servers (never just count them).
        $whmcsServices = [];
        if (self::capsuleAvailable()) {
            try {
                foreach (HostingService::query()
                    ->select('id', 'userid', 'domain')
                    ->get() as $row) {
                    $whmcsServices[(string) (int) $row->id] = [
                        'userid' => (string) (int) $row->userid,
                        'domain' => trim((string) ($row->domain ?? '')),
                    ];
                }
            } catch (\Throwable $e) {
                $whmcsServices = [];
            }
        }

        // Active service counts and names, keyed by customer_code
        // and by internal id. The name is the dedicated server name
        // from FlowDS, falling back to the WHMCS service domain.
        $byCode = [];
        $byId = [];
        $namesByCode = [];
        $namesById = [];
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
            foreach ($ownerCodes as $ownerCode) {
                $byCode[$ownerCode] = isset($byCode[$ownerCode])
                    ? $byCode[$ownerCode] + 1 : 1;
                if ($serviceName !== null && $serviceName !== '') {
                    $namesByCode[$ownerCode][$nameKey] = $serviceName;
                }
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
            if ($servicesError === null) {
                $count = 0;
                if ($apiCode !== null && isset($byCode[$apiCode])) {
                    $count = $byCode[$apiCode];
                    $serviceNames = array_values($namesByCode[$apiCode] ?? []);
                } elseif (isset($byCode[$code])) {
                    $count = $byCode[$code];
                    $serviceNames = array_values($namesByCode[$code] ?? []);
                } elseif ($customer['_id'] !== null && isset($byId[(string) $customer['_id']])) {
                    $count = $byId[(string) $customer['_id']];
                    $serviceNames = array_values(
                        $namesById[(string) $customer['_id']] ?? []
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

        // Ajax search: id, name, email, company, phone, service id/name.
        $query = trim((string) ($_POST['q'] ?? ''));
        if ($query !== '') {
            $needle = mb_strtolower($query);
            $digits = preg_replace('/\D+/', '', $query);
            $out = array_values(array_filter(
                $out,
                static function ($row) use ($needle, $digits) {
                    $haystack = mb_strtolower(implode(' ', [
                        (string) ($row['customer_code'] ?? ''),
                        (string) ($row['name'] ?? ''),
                        (string) ($row['email'] ?? ''),
                        (string) ($row['company'] ?? ''),
                        (string) ($row['phone'] ?? ''),
                        (string) ($row['services_search'] ?? ''),
                    ]));
                    if (strpos($haystack, $needle) !== false) {
                        return true;
                    }
                    return $digits !== ''
                        && strpos(
                            preg_replace('/\D+/', '', $haystack),
                            $digits
                        ) !== false;
                }
            ));
        }

        return ['customers' => $out, 'errors' => array_values(array_unique($errors))];
    }

}
