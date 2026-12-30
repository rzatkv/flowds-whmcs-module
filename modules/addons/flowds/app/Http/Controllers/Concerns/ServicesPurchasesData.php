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
                    'gb' => self::gb($purchase, ['gb', 'amount_gb', 'traffic_gb', 'purchased_gb', 'extra_traffic_gb'],
                        ['bytes', 'amount_bytes', 'extra_traffic_bytes']),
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
                $queueRows = Queue::recent(500);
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
