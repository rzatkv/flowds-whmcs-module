<?php
/** ServicesPurchasesData — extracted from ApiController; same methods, same behavior. */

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

trait ServicesPurchasesData
{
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
                $rows = HostingService::query()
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
        // Names instead of ids: customer from WHMCS, device/monitor
        // names resolved through the FlowDS API lists.
        $customerNames = [];
        if (self::capsuleAvailable()) {
            try {
                foreach (Client::query()
                    ->select('id', 'firstname', 'lastname', 'companyname')
                    ->get() as $row) {
                    $name = trim(trim((string) ($row->firstname ?? '')) . ' '
                        . trim((string) ($row->lastname ?? '')));
                    if ($name === '') {
                        $name = trim((string) ($row->companyname ?? ''));
                    }
                    $customerNames[(string) (int) $row->id] = $name;
                }
            } catch (\Throwable $e) {
                $customerNames = [];
            }
        }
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
        $resolveName = static function ($value, array $map) {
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
        };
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
                'customer_name' => ($customerNames[$customerCode] ?? '') !== ''
                    ? $customerNames[$customerCode]
                    : self::label(self::pick(
                        $service,
                        ['customer_name', 'customer']
                    )),
                'device' => $resolveName(
                    self::pick($service, ['device_name', 'device', 'device_id']),
                    $nameMaps['devices']
                ),
                'monitor' => $resolveName(
                    self::pick($service, ['monitor_name', 'monitor', 'monitor_id']),
                    $nameMaps['monitors']
                ),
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
        $params = $this->purchaseParams();
        list($rows, $errors, $options) = $this->purchaseRows($params);
        return [
            'purchases' => $rows,
            'filter' => $params['filter'],
            'sort' => $params['sort'],
            'options' => $options,
            'errors' => $errors,
        ];
    }

    private static function queueStats(): array
    {
        $empty = ['pending' => 0, 'processing' => 0, 'done' => 0, 'failed' => 0, 'total' => 0,
            'last_processed_at' => null];
        try {
            $stats = Queue::stats();
            return is_array($stats) ? array_merge($empty, $stats) : $empty;
        } catch (\Throwable $e) {
            return $empty;
        }
    }

}
