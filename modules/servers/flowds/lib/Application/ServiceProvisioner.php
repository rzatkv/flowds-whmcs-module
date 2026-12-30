<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Application;

use WHMCS\Database\Capsule;
use WHMCS\Module\Server\Flowds\Support\ApiResult;
use WHMCS\Module\Server\Flowds\Support\Config;
use WHMCS\Module\Server\Flowds\Support\ServiceDates;
use WHMCS\Module\Server\Flowds\Support\SharedLibrary;
use WHMCS\Module\Server\Flowds\Support\UsageParser;

/**
 * Provisioning lifecycle for a FlowDS dedicated-server service.
 *
 * Identity mapping (no prefixes):
 *   FlowDS customer_code = WHMCS userid   (tblclients.id)
 *   FlowDS service_code  = WHMCS serviceid (tblhosting.id)
 *
 * The billing period is managed by WHMCS: regdate / nextduedate are read
 * from tblhosting and sent to the API as ISO8601 (+03:30). Jalali is
 * display-only. Suspend maps to API block, Unsuspend to unblock,
 * Terminate to end.
 *
 * Every lifecycle method returns exactly 'success' or an error string
 * and is idempotent, because WHMCS may call it again (manual Create,
 * cron, payment automation, module queue retry).
 */
final class ServiceProvisioner
{
    /** Create (or adopt) the customer and service in FlowDS. */
    public static function create(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return SharedLibrary::missingError();
            }

            $userid = isset($params['userid']) ? (int) $params['userid'] : 0;
            $serviceid = isset($params['serviceid']) ? (int) $params['serviceid'] : 0;
            if ($userid <= 0 || $serviceid <= 0) {
                return 'FlowDS: missing WHMCS user or service id.';
            }
            $customerCode = (string) $userid;
            $serviceCode = (string) $serviceid;

            // --- Validate the 9 admin custom fields ---------------------------
            $fields = (isset($params['customfields']) && is_array($params['customfields']))
                ? $params['customfields'] : array();
            $field = function ($name) use ($fields) {
                return isset($fields[$name]) ? trim((string) $fields[$name]) : '';
            };
            $errors = array();

            $serverName = $field('Server Name');
            if ($serverName === '') {
                $errors[] = 'Server Name is required';
            }

            $interfaceTypeMap = array(
                'port-channel' => 'Port-channel',
                'vlan'         => 'vlan',
                'ethernet'     => 'Ethernet',
            );
            $interfaceTypeRaw = strtolower($field('Interface Type'));
            $interfaceType = isset($interfaceTypeMap[$interfaceTypeRaw])
                ? $interfaceTypeMap[$interfaceTypeRaw] : null;
            if ($interfaceType === null) {
                $errors[] = 'Interface Type must be one of Port-Channel, vlan, ethernet';
            }

            $interfaceName = $field('Interface Name');
            if ($interfaceName === '' || !preg_match('/^[0-9.\/]+$/', $interfaceName)) {
                $errors[] = 'Interface Name may contain digits, "." and "/" only (for example 2.110)';
            }

            $bandwidthRaw = $field('Bandwidth Mbps');
            $bandwidth = is_numeric($bandwidthRaw) ? (int) round((float) $bandwidthRaw) : null;
            if ($bandwidth === null || $bandwidth <= 0) {
                $errors[] = 'Bandwidth Mbps must be a positive number';
            }

            $trafficRaw = $field('Monthly Traffic GB');
            $monthlyTraffic = is_numeric($trafficRaw) ? (float) $trafficRaw : null;
            if ($monthlyTraffic === null || $monthlyTraffic <= 0) {
                $errors[] = 'Monthly Traffic GB must be a positive number (gigabytes)';
            }
            // Send an int when the value is whole, so the API sees 1000 not 1000.0.
            if ($monthlyTraffic !== null && floor($monthlyTraffic) === $monthlyTraffic) {
                $monthlyTraffic = (int) $monthlyTraffic;
            }

            $trafficCalc = strtolower($field('Traffic Calc'));
            if (!in_array($trafficCalc, array('download', 'upload', 'both'), true)) {
                $errors[] = 'Traffic Calc must be one of download, upload, both';
            }

            $deviceId = SharedLibrary::optionId($field('Device'));
            if ($deviceId === null) {
                $errors[] = 'Device must be selected (refresh the options from the FlowDS addon settings)';
            }
            $monitorId = SharedLibrary::optionId($field('Monitor'));
            if ($monitorId === null) {
                $errors[] = 'Monitor must be selected (refresh the options from the FlowDS addon settings)';
            }

            $ipRaw = $field('IP Addresses');
            $ips = array();
            if ($ipRaw !== '') {
                foreach (preg_split('/[\s,;]+/', $ipRaw) as $candidate) {
                    $candidate = trim($candidate);
                    if ($candidate === '') {
                        continue;
                    }
                    $address = $candidate;
                    if (strpos($candidate, '/') !== false) {
                        list($address, $prefix) = explode('/', $candidate, 2);
                        $maxPrefix = (strpos($address, ':') !== false) ? 128 : 32;
                        if (!ctype_digit($prefix) || (int) $prefix > $maxPrefix) {
                            $errors[] = 'IP Addresses contains an invalid CIDR entry: ' . $candidate;
                            continue;
                        }
                    }
                    if (filter_var($address, FILTER_VALIDATE_IP) === false) {
                        $errors[] = 'IP Addresses contains an invalid IP address: ' . $candidate;
                        continue;
                    }
                    $ips[] = $candidate;
                }
            }
            if (empty($ips) && $ipRaw === '') {
                $errors[] = 'IP Addresses is required';
            }

            if (!empty($errors)) {
                return 'FlowDS: ' . implode('; ', $errors) . '.';
            }

            // --- Idempotent: service already exists in FlowDS -----------------
            $existing = $api->usage($serviceCode);
            if (ApiResult::ok($existing)) {
                $companyError = self::syncCompany($api, $params, $userid, $customerCode);
                if ($companyError !== null) {
                    return $companyError;
                }
                self::recordLink($params, null, 'synced');
                return 'success';
            }

            // --- Customer: exists? create when missing ------------------------
            $customerId = null;
            $existsResult = $api->customerExists($customerCode);
            if (ApiResult::ok($existsResult)) {
                $existsData = ApiResult::data($existsResult);
                $exists = false;
                if (is_bool($existsData)) {
                    $exists = $existsData;
                } elseif (is_array($existsData)) {
                    $exists = !empty($existsData['exists']);
                    if (isset($existsData['customer']) && is_array($existsData['customer'])
                        && isset($existsData['customer']['id'])) {
                        $customerId = (int) $existsData['customer']['id'];
                    } elseif (isset($existsData['id'])) {
                        $customerId = (int) $existsData['id'];
                    } elseif (isset($existsData['customer_id'])) {
                        $customerId = (int) $existsData['customer_id'];
                    }
                }
                if ($exists && ($customerId === null || $customerId <= 0)) {
                    // Exists but no numeric id in the reply: find it in the list.
                    $listResult = ApiResult::call($api, 'customers', array(
                        array(array('customer_code' => $customerCode)),
                        array(),
                    ));
                    if (ApiResult::ok($listResult)) {
                        foreach (ApiResult::listItems(ApiResult::data($listResult)) as $customer) {
                            if (is_array($customer)
                                && isset($customer['customer_code'])
                                && (string) $customer['customer_code'] === $customerCode
                                && isset($customer['id'])) {
                                $customerId = (int) $customer['id'];
                                break;
                            }
                        }
                    }
                }
                if (!$exists) {
                    $customerId = null;
                }
            }

            if ($customerId !== null && $customerId > 0) {
                $companyError = self::syncCompany($api, $params, $userid, $customerCode);
                if ($companyError !== null) {
                    return $companyError;
                }
            }

            if ($customerId === null || $customerId <= 0) {
                $details = (isset($params['clientsdetails']) && is_array($params['clientsdetails']))
                    ? $params['clientsdetails'] : array();
                $fullName = trim(
                    (isset($details['firstname']) ? $details['firstname'] : '') . ' '
                    . (isset($details['lastname']) ? $details['lastname'] : '')
                );
                if ($fullName === '' && !empty($details['fullname'])) {
                    $fullName = trim((string) $details['fullname']);
                }
                // Phone comes from the source the admin selected in the
                // addon settings (default phone field or a client custom
                // field); only the field name is shown in the dropdown.
                $phone = self::normalizePhone(isset($details['phonenumber']) ? (string) $details['phonenumber'] : '');
                if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\SettingsRepository')
                    && method_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\SettingsRepository',
                        'phoneForClient')) {
                    $selected = \WHMCS\Module\Addon\Flowds\Repository\SettingsRepository::phoneForClient(
                        (int) $customerCode);
                    $phone = $selected !== null ? self::normalizePhone((string) $selected) : '';
                }
                $createCustomer = $api->createCustomer(array(
                    'customer_code' => $customerCode,
                    'full_name'     => $fullName !== '' ? $fullName : ('WHMCS User ' . $customerCode),
                    'company_name'  => self::companyName($params, $userid),
                    'email'         => isset($details['email']) ? (string) $details['email'] : '',
                    'phone'         => $phone,
                ));
                if (!ApiResult::ok($createCustomer)) {
                    return 'FlowDS: could not create customer ' . $customerCode . ' — '
                        . ApiResult::error($createCustomer);
                }
                $created = ApiResult::data($createCustomer);
                if (is_array($created)) {
                    if (isset($created['id'])) {
                        $customerId = (int) $created['id'];
                    } elseif (isset($created['customer']['id'])) {
                        $customerId = (int) $created['customer']['id'];
                    }
                }
                if ($customerId === null || $customerId <= 0) {
                    return 'FlowDS: customer was created but the API returned no numeric customer id.';
                }
            }

            // --- Service -------------------------------------------------------
            list($regdate, $nextDueDate) = ServiceDates::dates($params);
            $resetMode = Config::resetMode($params);
            if ($resetMode === 'billing' && (empty($regdate) || empty($nextDueDate))) {
                return 'FlowDS: registration date and next due date are required in WHMCS for billing reset mode.';
            }

            $payload = array(
                'service_code'       => $serviceCode,
                'server_name'        => $serverName,
                'ip_addresses'       => implode(', ', $ips),
                'interface_type'     => $interfaceType,
                'interface_name'     => $interfaceName,
                'bandwidth_mbps'     => $bandwidth,
                'monthly_traffic_gb' => $monthlyTraffic,
                'traffic_calc'       => $trafficCalc,
                'device'             => $deviceId,
                'monitor'            => $monitorId,
                'customer'           => $customerId,
                'reset_mode'         => $resetMode,
            );
            $startsAt = SharedLibrary::toIso($regdate ?: date('Y-m-d'));
            if ($startsAt !== null) {
                $payload['starts_at'] = $startsAt;
            }
            $endsAt = SharedLibrary::toIso($nextDueDate);
            if ($endsAt !== null) {
                $payload['ends_at'] = $endsAt;
            }

            $createService = $api->createService($payload);
            if (!ApiResult::ok($createService)) {
                // A duplicate-code reply means a previous attempt actually
                // created it; confirm through usage before reporting failure.
                $recheck = $api->usage($serviceCode);
                if (ApiResult::ok($recheck)) {
                    self::recordLink($params, $customerId, 'synced');
                    return 'success';
                }
                return 'FlowDS: could not create service ' . $serviceCode . ' — '
                    . ApiResult::error($createService);
            }

            self::recordLink($params, $customerId, 'synced');
            return 'success';
        } catch (\Throwable $e) {
            return 'FlowDS: ' . $e->getMessage();
        }
    }

    /** Suspend = block the service in FlowDS. */
    public static function suspend(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return SharedLibrary::missingError();
            }
            $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);
            $result = ApiResult::call($api, 'control', array(
                array($code, 'block'),
                array($code, array('action' => 'block')),
            ));
            if (ApiResult::ok($result)) {
                self::recordLink($params, null, 'blocked');
                return 'success';
            }
            $error = ApiResult::error($result);
            // Already blocked / not in FlowDS: suspension goal is met.
            if (preg_match('/already|blocked|not found|404/i', $error)
                || (isset($result['status']) && (int) $result['status'] === 404)) {
                return 'success';
            }
            return 'FlowDS: could not block service ' . $code . ' — ' . $error;
        } catch (\Throwable $e) {
            return 'FlowDS: ' . $e->getMessage();
        }
    }

    /** Unsuspend = unblock the service in FlowDS. */
    public static function unsuspend(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return SharedLibrary::missingError();
            }
            $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);
            $result = ApiResult::call($api, 'control', array(
                array($code, 'unblock'),
                array($code, array('action' => 'unblock')),
            ));
            if (ApiResult::ok($result)) {
                self::recordLink($params, null, 'synced');
                return 'success';
            }
            $error = ApiResult::error($result);
            if (preg_match('/already|not blocked|not found|404/i', $error)
                || (isset($result['status']) && (int) $result['status'] === 404)) {
                return 'success';
            }
            return 'FlowDS: could not unblock service ' . $code . ' — ' . $error;
        } catch (\Throwable $e) {
            return 'FlowDS: ' . $e->getMessage();
        }
    }

    /** Terminate = end the service in FlowDS. */
    public static function terminate(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return SharedLibrary::missingError();
            }
            $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);
            $result = $api->endService($code);
            if (ApiResult::ok($result)) {
                self::recordLink($params, null, 'ended');
                return 'success';
            }
            $error = ApiResult::error($result);
            // Already ended/deleted in FlowDS: termination goal is met. Anything
            // else (e.g. the collection-shell cleanup failed and the service is
            // still "ended" pending retry) is returned so the admin can retry
            // from the module queue instead of WHMCS silently dropping it.
            if (preg_match('/already (ended|deleted|terminated)|not found|404/i', $error)
                || (isset($result['status']) && (int) $result['status'] === 404)) {
                self::recordLink($params, null, 'ended');
                return 'success';
            }
            return 'FlowDS: could not end service ' . $code . ' — ' . $error;
        } catch (\Throwable $e) {
            return 'FlowDS: ' . $e->getMessage();
        }
    }

    /** Renew: push the WHMCS period dates to FlowDS. */
    public static function renew(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return SharedLibrary::missingError();
            }
            $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);
            list($regdate, $nextDueDate) = ServiceDates::dates($params);
            if (empty($nextDueDate)) {
                return 'FlowDS: next due date is missing in WHMCS; cannot renew service ' . $code . '.';
            }
            // WHMCS drives the period; the API itself decides applied vs pending.
            $result = $api->renew(
                $code,
                SharedLibrary::toIso($regdate ?: date('Y-m-d')),
                SharedLibrary::toIso($nextDueDate)
            );
            if (ApiResult::ok($result)) {
                self::recordLink($params, null, 'synced');
                return 'success';
            }
            return 'FlowDS: could not renew service ' . $code . ' — ' . ApiResult::error($result);
        } catch (\Throwable $e) {
            return 'FlowDS: ' . $e->getMessage();
        }
    }

    /** Admin custom button: pull usage from FlowDS and refresh the link row. */
    public static function syncUsage(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return SharedLibrary::missingError();
            }
            $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);
            $result = $api->usage($code);
            if (!ApiResult::ok($result)) {
                return 'FlowDS: usage sync failed for service ' . $code . ' — '
                    . ApiResult::error($result);
            }
            $usage = UsageParser::parse(ApiResult::data($result));
            self::recordLink($params, null, $usage['status'] === 'blocked' ? 'blocked' : 'synced');
            return 'success';
        } catch (\Throwable $e) {
            return 'FlowDS: ' . $e->getMessage();
        }
    }

    /** Admin service tab: live FlowDS status and usage. */
    public static function adminTabFields(array $params)
    {        try {
            $api = SharedLibrary::api();
            if ($api === null) {
                return array('FlowDS' => htmlspecialchars(SharedLibrary::missingError(), ENT_QUOTES, 'UTF-8'));
            }
            $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);
            $result = $api->usage($code);
            if (!ApiResult::ok($result)) {
                return array(
                    'FlowDS Status' => htmlspecialchars(
                        'Not reachable / not created in FlowDS: ' . ApiResult::error($result),
                        ENT_QUOTES,
                        'UTF-8'
                    ),
                );
            }
            $usage = UsageParser::parse(ApiResult::data($result));
            list($regdate, $nextDueDate) = ServiceDates::dates($params);
            $periodStart = $usage['starts_at'] ?: $regdate;
            $periodEnd = $usage['ends_at'] ?: $nextDueDate;

            $esc = function ($value) {
                return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
            };
            $faTab = SharedLibrary::language() === 'farsi';
            $tabUnits = ApiResult::trafficUnits($faTab ? 'farsi' : 'english');
            $fields = array(
                'FlowDS Status'    => $esc(ucfirst($usage['status'])),
                ($faTab ? 'مصرف‌شده FlowDS' : 'FlowDS Used')
                    => $esc(ApiResult::formatTraffic($usage['used_gib'], $tabUnits)),
                ($faTab ? 'باقی‌مانده FlowDS' : 'FlowDS Remaining')
                    => $esc(ApiResult::formatTraffic($usage['remaining_gib'], $tabUnits)),
                ($faTab ? 'کل ترافیک FlowDS' : 'FlowDS Total')
                    => $esc(ApiResult::formatTraffic($usage['total_gib'], $tabUnits)),
                'FlowDS Usage'     => $esc(ApiResult::formatNumber($usage['percent']) . '%'),
            );
            if ($periodStart || $periodEnd) {
                $fa = SharedLibrary::language() === 'farsi';
                $fmt = function ($d) use ($fa) {
                    if (!$d) { return ''; }
                    if ($fa) { return SharedLibrary::jalali($d); }
                    $ts = strtotime((string) $d);
                    return $ts === false ? (string) $d : date('Y-m-d', $ts);
                };
                $fields[$fa ? 'دوره FlowDS (شمسی)' : 'FlowDS Period'] = $esc(
                    $fmt($periodStart) . ' — ' . $fmt($periodEnd)
                );
            }
            return $fields;
        } catch (\Throwable $e) {
            return array('FlowDS' => htmlspecialchars('FlowDS: ' . $e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
    }

    /** WHMCS company name for this client ('' when none). */
    private static function companyName(array $params, $userid)
    {
        $details = (isset($params['clientsdetails']) && is_array($params['clientsdetails']))
            ? $params['clientsdetails'] : array();
        foreach (array('companyname', 'company_name', 'company') as $key) {
            if (!empty($details[$key])) {
                return trim((string) $details[$key]);
            }
        }
        try {
            $row = Capsule::table('tblclients')->where('id', (int) $userid)->first();
            if ($row && !empty($row->companyname)) {
                return trim((string) $row->companyname);
            }
        } catch (\Throwable $e) {
        }
        return '';
    }

    /**
     * Phone in the plain local format FlowDS expects: WHMCS grouping
     * spaces removed and the +98 country code stripped (09xxxxxxxxx).
     */
    private static function normalizePhone($value)
    {
        $class = 'WHMCS\\Module\\Addon\\Flowds\\Support\\Phone';
        if (class_exists($class) && method_exists($class, 'normalize')) {
            return $class::normalize((string) $value);
        }
        $digits = preg_replace('/\D+/', '', (string) $value);
        if ($digits === null || $digits === '') {
            return '';
        }
        if (strpos($digits, '0098') === 0) {
            $digits = substr($digits, 4);
        } elseif (strpos($digits, '98') === 0 && strlen($digits) === 12) {
            $digits = substr($digits, 2);
        }
        if (strlen($digits) === 10 && $digits[0] === '9') {
            $digits = '0' . $digits;
        }
        return $digits;
    }

    /** WHMCS phone for this client, normalized for FlowDS ('' when none). */
    private static function clientPhone(array $params, $userid)
    {
        $details = (isset($params['clientsdetails']) && is_array($params['clientsdetails']))
            ? $params['clientsdetails'] : array();
        $phone = isset($details['phonenumber']) ? (string) $details['phonenumber'] : '';
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\SettingsRepository')
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\SettingsRepository', 'phoneForClient')) {
            $selected = \WHMCS\Module\Addon\Flowds\Repository\SettingsRepository::phoneForClient((int) $userid);
            $phone = $selected !== null ? (string) $selected : '';
        }
        return self::normalizePhone($phone);
    }

    /** Push the WHMCS company name and phone to an existing FlowDS customer. */
    private static function syncCompany($api, array $params, $userid, $customerCode)
    {
        $update = array();
        $company = self::companyName($params, $userid);
        if ($company !== '') {
            $update['company_name'] = $company;
        }
        $phone = self::clientPhone($params, $userid);
        if ($phone !== '') {
            $update['phone'] = $phone;
        }
        if ($update === array() || !method_exists($api, 'updateCustomer')) {
            return null;
        }
        $result = $api->updateCustomer($customerCode, $update);
        return ApiResult::ok($result) ? null
            : 'FlowDS: could not update customer ' . $customerCode . ' — '
                . ApiResult::error($result);
    }

    /**
     * Record/refresh the WHMCS<->API link row. Best-effort: a missing table or a
     * column mismatch must never fail provisioning itself.
     */
    private static function recordLink(array $params, $customerId = null, $status = 'synced')
    {        try {
            SharedLibrary::ensureQueueTables();
            if (!Capsule::schema()->hasTable('mod_flowds_links')) {
                return;
            }
            $userid = isset($params['userid']) ? (int) $params['userid'] : 0;
            $serviceid = isset($params['serviceid']) ? (int) $params['serviceid'] : 0;
            if ($serviceid <= 0) {
                return;
            }
            $now = date('Y-m-d H:i:s');
            $row = array(
                'userid'        => $userid,
                'customer_code' => (string) $userid,
                'serviceid'     => $serviceid,
                'service_code'  => (string) $serviceid,
                'last_sync_status' => $status,
                'updated_at'    => $now,
            );
            if ($customerId !== null && (int) $customerId > 0) {
                $row['customer_id'] = (int) $customerId;
            }
            $existing = Capsule::table('mod_flowds_links')->where('serviceid', $serviceid)->first();
            if ($existing) {
                Capsule::table('mod_flowds_links')->where('serviceid', $serviceid)->update($row);
            } else {
                $row['created_at'] = $now;
                Capsule::table('mod_flowds_links')->insert($row);
            }
        } catch (\Throwable $e) {
            // Link bookkeeping only; provisioning result stands.
        }
    }
}
