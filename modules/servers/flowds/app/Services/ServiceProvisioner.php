<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Services;

use WHMCS\Module\Addon\Flowds\Models\Client;
use WHMCS\Module\Addon\Flowds\Models\Link;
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
    use Concerns\ProvisioningActions;
    /** Create (or adopt) the customer and service in FlowDS. */

    /** Suspend = block the service in FlowDS. */

    /** Unsuspend = unblock the service in FlowDS. */

    /** Terminate = end the service in FlowDS. */

    /** Renew: push the WHMCS period dates to FlowDS. */

    /** Admin custom button: pull usage from FlowDS and refresh the link row. */

    /** Admin service tab: live FlowDS status and usage. */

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
            $row = Client::query()->where('id', (int) $userid)->first();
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
        // Iranian mobile: take the final 9xxxxxxxxx, whatever prefix
        // WHMCS or the client field put before it (+98, 0098, 98, 0,
        // or a stray prefix such as 10 in 109197157139).
        if (preg_match('/(9\d{9})$/', $digits, $m)) {
            return '0' . $m[1];
        }
        return $digits;
    }

    /** WHMCS phone for this client, normalized for FlowDS ('' when none). */
    private static function clientPhone(array $params, $userid)
    {
        $details = (isset($params['clientsdetails']) && is_array($params['clientsdetails']))
            ? $params['clientsdetails'] : array();
        $phone = isset($details['phonenumber']) ? (string) $details['phonenumber'] : '';
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Models\\Setting')
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Models\\Setting', 'phoneForClient')) {
            $selected = \WHMCS\Module\Addon\Flowds\Models\Setting::phoneForClient((int) $userid);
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
            $existing = Link::query()->where('serviceid', $serviceid)->first();
            if ($existing) {
                Link::query()->where('serviceid', $serviceid)->update($row);
            } else {
                $row['created_at'] = $now;
                Link::query()->insert($row);
            }
        } catch (\Throwable $e) {
            // Link bookkeeping only; provisioning result stands.
        }
    }
}
