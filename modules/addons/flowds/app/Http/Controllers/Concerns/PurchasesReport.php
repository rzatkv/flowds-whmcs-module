<?php
/**
 * PurchasesReport — purchase filters, enrichment and Excel/PDF export.
 *
 * Filters: applied state, Jalali (or Gregorian) start/end date,
 * customer and service. Rows are enriched from WHMCS itself
 * (tblclients name/email, tblhosting domain, tblhostingaddons price)
 * so the report never invents values; unknown price stays empty.
 * Exports follow the current module language and direction.
 */

namespace WHMCS\Module\Addon\Flowds\Http\Controllers\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Client;
use WHMCS\Module\Addon\Flowds\Models\HostingAddon;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Services\Export\PdfWriter;
use WHMCS\Module\Addon\Flowds\Services\Export\XlsxWriter;
use WHMCS\Module\Addon\Flowds\Support\Config;
use WHMCS\Module\Addon\Flowds\Support\ShamsiDate;
use WHMCS\Module\Addon\Flowds\Support\TrafficFormat;

trait PurchasesReport
{
    /** @return array{filter:string,sort:string,from:?int,to:?int,customer:string,service:string} */
    private function purchaseParams(): array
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
        return [
            'filter' => $filter,
            'sort' => $sort,
            'from' => self::parseFilterDate($_POST['date_from'] ?? '', false),
            'to' => self::parseFilterDate($_POST['date_to'] ?? '', true),
            'customer' => trim((string) ($_POST['customer_id'] ?? '')),
            'service' => trim((string) ($_POST['service_id'] ?? '')),
        ];
    }

    /**
     * Jalali '1405/10/09' (year < 1700) or Gregorian '2026-12-30' to a
     * local timestamp; end dates cover the whole day.
     */
    private static function parseFilterDate($value, bool $endOfDay): ?int
    {
        $value = trim((string) $value);
        if ($value === ''
            || !preg_match('#^(\d{4})[/-](\d{1,2})[/-](\d{1,2})$#', $value, $m)) {
            return null;
        }
        $y = (int) $m[1];
        $mo = (int) $m[2];
        $d = (int) $m[3];
        if ($y < 1700) {
            if ($mo < 1 || $mo > 12 || $d < 1 || $d > 31) {
                return null;
            }
            [$y, $mo, $d] = ShamsiDate::jalaliToGregorian($y, $mo, $d);
        }
        if (!checkdate($mo, $d, $y)) {
            return null;
        }
        return $endOfDay
            ? mktime(23, 59, 59, $mo, $d, $y)
            : mktime(0, 0, 0, $mo, $d, $y);
    }

    /** WHMCS lookup maps: clients, services, addon prices. */
    private function purchaseMaps(): array
    {
        $clients = [];
        $services = [];
        $prices = [];
        if (!self::capsuleAvailable()) {
            return [$clients, $services, $prices];
        }
        try {
            foreach (Client::query()
                ->select('id', 'firstname', 'lastname', 'companyname', 'email')
                ->get() as $row) {
                $name = trim(((string) ($row->firstname ?? '')) . ' '
                    . ((string) ($row->lastname ?? '')));
                if ($name === '') {
                    $name = trim((string) ($row->companyname ?? ''));
                }
                $clients[(string) (int) $row->id] = [
                    'name' => $name,
                    'email' => trim((string) ($row->email ?? '')),
                ];
            }
        } catch (\Throwable $e) {
            $clients = [];
        }
        try {
            foreach (HostingService::query()
                ->select('id', 'userid', 'domain')
                ->get() as $row) {
                $services[(string) (int) $row->id] = [
                    'userid' => (string) (int) $row->userid,
                    'domain' => trim((string) ($row->domain ?? '')),
                ];
            }
        } catch (\Throwable $e) {
            $services = [];
        }
        try {
            foreach (HostingAddon::query()
                ->select('id', 'hostingid', 'setupfee', 'recurring')
                ->get() as $row) {
                $price = (float) ($row->setupfee ?? 0)
                    + (float) ($row->recurring ?? 0);
                $prices[(string) (int) $row->id] = $price;
            }
        } catch (\Throwable $e) {
            $prices = [];
        }
        return [$clients, $services, $prices];
    }

    /**
     * Filtered, enriched purchase rows shared by the tab and exports.
     *
     * @return array{0:array,1:array,2:array} [rows, errors, options]
     */
    private function purchaseRows(array $params): array
    {
        $filter = $params['filter'];
        $errors = [];
        $rows = [];
        list($clients, $services, $prices) = $this->purchaseMaps();

        // Queue rows (all states) link purchases to WHMCS addon prices.
        $queueAll = [];
        try {
            $queueAll = Queue::recent(5000);
        } catch (\Throwable $e) {
            $queueAll = [];
        }
        $priceByQueueKey = [];
        foreach ((array) $queueAll as $q) {
            if (!is_array($q) || !isset($q['hostingaddon_id'])) {
                continue;
            }
            $addonId = (string) (int) $q['hostingaddon_id'];
            if (!isset($prices[$addonId])) {
                continue;
            }
            $key = ((string) ($q['serviceid'] ?? '')) . '|'
                . (isset($q['gb']) && is_numeric($q['gb'])
                    ? (string) (float) $q['gb'] : '');
            $priceByQueueKey[$key][] = [
                'ts' => self::ts($q['created_at'] ?? null),
                'price' => $prices[$addonId],
            ];
        }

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
                $created = self::pick(
                    $purchase,
                    ['created_at', 'purchased_at', 'date', 'timestamp', 'applied_at']
                );
                $serviceCode = ($v = self::pick(
                    $purchase,
                    ['service_code', 'service']
                )) !== null ? self::label($v) : null;
                $customerCode = ($v = self::pick(
                    $purchase,
                    ['customer_code', 'customer']
                )) !== null ? self::label($v) : null;
                $gb = self::gb(
                    $purchase,
                    ['gb', 'amount_gb', 'traffic_gb', 'purchased_gb',
                        'extra_traffic_gb'],
                    ['bytes', 'amount_bytes', 'extra_traffic_bytes']
                );
                $price = self::pick(
                    $purchase,
                    ['price', 'amount', 'total', 'cost', 'paid_amount',
                        'price_amount']
                );
                $price = is_numeric($price) ? (float) $price : null;
                if ($price === null && $serviceCode !== null && $gb !== null) {
                    $key = $serviceCode . '|' . (string) (float) $gb;
                    if (!empty($priceByQueueKey[$key])) {
                        $price = $priceByQueueKey[$key][0]['price'];
                    }
                }
                $rows[] = $this->enrichPurchase([
                    'id' => self::pick($purchase, ['id']),
                    'source' => 'api',
                    'service_code' => $serviceCode,
                    'customer_code' => $customerCode,
                    'customer_name' => self::label(self::pick(
                        $purchase,
                        ['customer_name', 'name']
                    )),
                    'customer_email' => self::label(self::pick(
                        $purchase,
                        ['customer_email', 'email']
                    )),
                    'gb' => $gb,
                    'price' => $price,
                    'applied' => true,
                    'status' => 'applied',
                    'error' => null,
                    'created_at' => $created !== null ? (string) $created : null,
                    '_ts' => self::ts($created),
                ], $clients, $services);
            }
        }

        if ($filter !== 'applied') {
            foreach ((array) $queueAll as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $status = strtolower((string) self::pick($row, ['status'], 'pending'));
                if (!in_array($status, ['pending', 'processing', 'failed'], true)) {
                    continue;
                }
                $created = self::pick($row, ['created_at', 'updated_at']);
                $addonId = isset($row['hostingaddon_id'])
                    ? (string) (int) $row['hostingaddon_id'] : '';
                $rows[] = $this->enrichPurchase([
                    'id' => isset($row['id']) ? 'Q-' . $row['id'] : null,
                    'source' => 'queue',
                    'service_code' => isset($row['serviceid'])
                        ? (string) $row['serviceid'] : null,
                    'customer_code' => isset($row['userid'])
                        ? (string) $row['userid'] : null,
                    'customer_name' => null,
                    'customer_email' => null,
                    'gb' => isset($row['gb']) && is_numeric($row['gb'])
                        ? (float) $row['gb'] : null,
                    'price' => $prices[$addonId] ?? null,
                    'applied' => false,
                    'status' => $status,
                    'error' => ($v = self::pick($row, ['last_error', 'error']))
                        !== null ? (string) $v : null,
                    'created_at' => $created !== null ? (string) $created : null,
                    '_ts' => self::ts($created),
                ], $clients, $services);
            }
        }

        // Date / customer / service filters.
        $rows = array_values(array_filter($rows, static function ($row) use ($params) {
            if ($params['from'] !== null
                && ($row['_ts'] === null || $row['_ts'] < $params['from'])) {
                return false;
            }
            if ($params['to'] !== null
                && ($row['_ts'] === null || $row['_ts'] > $params['to'])) {
                return false;
            }
            if ($params['customer'] !== ''
                && (string) $row['customer_code'] !== $params['customer']) {
                return false;
            }
            if ($params['service'] !== ''
                && (string) $row['service_code'] !== $params['service']) {
                return false;
            }
            return true;
        }));

        $sort = $params['sort'];
        usort($rows, static function ($a, $b) use ($sort) {
            if ($a['_ts'] === null && $b['_ts'] === null) {
                return 0;
            }
            if ($a['_ts'] === null) {
                return 1;
            }
            if ($b['_ts'] === null) {
                return -1;
            }
            return $sort === 'oldest'
                ? $a['_ts'] <=> $b['_ts']
                : $b['_ts'] <=> $a['_ts'];
        });

        $options = $this->purchaseOptions($clients, $services);
        foreach ($rows as $i => $row) {
            $rows[$i]['created_display'] = self::dateDisplay(
                $row['created_at'],
                $this->settings['language']
            );
            unset($rows[$i]['_ts']);
        }
        return [$rows, array_values(array_unique($errors)), $options];
    }

    private function enrichPurchase(array $row, array $clients, array $services): array
    {
        $customerCode = (string) ($row['customer_code'] ?? '');
        $serviceCode = (string) ($row['service_code'] ?? '');
        if ($customerCode === '' && isset($services[$serviceCode])) {
            $customerCode = $services[$serviceCode]['userid'];
            $row['customer_code'] = $customerCode;
        }
        if (empty($row['customer_name']) && isset($clients[$customerCode])) {
            $row['customer_name'] = $clients[$customerCode]['name'];
        }
        if (empty($row['customer_email']) && isset($clients[$customerCode])) {
            $row['customer_email'] = $clients[$customerCode]['email'];
        }
        $row['service_label'] = isset($services[$serviceCode])
            && $services[$serviceCode]['domain'] !== ''
            ? $services[$serviceCode]['domain'] . ' (#' . $serviceCode . ')'
            : ($serviceCode !== '' ? '#' . $serviceCode : null);
        return $row;
    }

    /** Dropdown options: WHMCS customers and services. */
    private function purchaseOptions(array $clients, array $services): array
    {
        $customerOptions = [];
        foreach ($clients as $id => $client) {
            $label = $client['name'] !== '' ? $client['name'] : ('#' . $id);
            if ($client['email'] !== '') {
                $label .= ' — ' . $client['email'];
            }
            $customerOptions[] = ['id' => $id, 'label' => $label];
        }
        usort($customerOptions, static function ($a, $b) {
            return strcmp($a['label'], $b['label']);
        });
        $serviceOptions = [];
        foreach ($services as $id => $service) {
            $label = $service['domain'] !== ''
                ? $service['domain'] . ' (#' . $id . ')'
                : '#' . $id;
            $serviceOptions[] = [
                'id' => $id,
                'label' => $label,
                'customer_id' => $service['userid'],
            ];
        }
        usort($serviceOptions, static function ($a, $b) {
            return (int) $a['id'] <=> (int) $b['id'];
        });
        return ['customers' => $customerOptions, 'services' => $serviceOptions];
    }

    /** Excel/PDF export of the filtered purchases; sends file and dies. */
    private function exportPurchases(): void
    {
        $format = strtolower((string) ($_POST['format'] ?? 'xlsx'));
        if (!in_array($format, ['xlsx', 'pdf'], true)) {
            $format = 'xlsx';
        }
        $params = $this->purchaseParams();
        list($rows) = $this->purchaseRows($params);
        $report = $this->purchaseReport($rows, $params);

        if ($format === 'pdf') {
            $binary = PdfWriter::build($report);
            $type = 'application/pdf';
            $name = 'flowds-purchases-report.pdf';
        } else {
            $binary = XlsxWriter::build($report);
            $type = 'application/vnd.openxmlformats-officedocument'
                . '.spreadsheetml.sheet';
            $name = 'flowds-purchases-report.xlsx';
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code(200);
            header('Content-Type: ' . $type);
            header('Content-Disposition: attachment; filename="' . $name . '"');
            header('Content-Length: ' . strlen($binary));
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }
        echo $binary;
        die;
    }

    /** Formal report payload in the current module language. */
    private function purchaseReport(array $rows, array $params): array
    {
        $language = $this->settings['language'];
        $rtl = Config::isRtl($language);
        $tr = $this->translator;
        $L = static function ($key, $en, $fa) use ($tr) {
            return $tr->get($key, $en, $fa);
        };
        $units = [
            $L('unit_b', 'B', 'بایت'),
            $L('unit_kb', 'KB', 'کیلوبایت'),
            $L('unit_mb', 'MB', 'مگابایت'),
            $L('unit_gb', 'GB', 'گیگابایت'),
            $L('unit_tb', 'TB', 'ترابایت'),
            $L('unit_pb', 'PB', 'پتابایت'),
        ];
        $statusLabels = [
            'applied' => $L('state_applied', 'Applied', 'اعمال‌شده'),
            'pending' => $L('state_pending', 'Pending', 'در انتظار'),
            'processing' => $L('state_processing', 'Processing', 'در حال پردازش'),
            'failed' => $L('state_failed', 'Failed', 'ناموفق'),
            'done' => $L('state_done', 'Done', 'انجام‌شده'),
        ];

        $outRows = [];
        $totalGb = 0.0;
        $totalPrice = 0.0;
        $hasPrice = false;
        foreach ($rows as $row) {
            $gb = isset($row['gb']) && is_numeric($row['gb'])
                ? (float) $row['gb'] : null;
            if ($gb !== null) {
                $totalGb += $gb;
            }
            $price = isset($row['price']) && is_numeric($row['price'])
                ? (float) $row['price'] : null;
            if ($price !== null) {
                $totalPrice += $price;
                $hasPrice = true;
            }
            $outRows[] = [
                (string) ($row['customer_name'] ?? ''),
                (string) ($row['customer_email'] ?? ''),
                (string) ($row['created_display'] ?? $row['created_at'] ?? ''),
                TrafficFormat::formatGbWithUnits($gb, $units),
                $price,
                $statusLabels[$row['status']] ?? (string) $row['status'],
            ];
        }

        $generated = self::dateDisplay(
            date('Y-m-d H:i:s'),
            $language
        );
        $periodParts = [];
        if ($params['from'] !== null) {
            $periodParts[] = self::dateDisplay(
                date('Y-m-d', $params['from']),
                $language
            );
        }
        if ($params['to'] !== null) {
            $periodParts[] = self::dateDisplay(
                date('Y-m-d', $params['to']),
                $language
            );
        }
        $period = $periodParts ? implode(' — ', $periodParts) : '—';

        $base = Config::basePath();
        $logoPng = is_file($base . '/assets/logo.png')
            ? (string) file_get_contents($base . '/assets/logo.png')
            : null;

        return [
            'title' => $L(
                'report_title',
                'Traffic Purchase Report',
                'گزارش خرید ترافیک'
            ),
            'generated' => $L(
                'report_generated',
                'Report Date',
                'تاریخ تهیه گزارش'
            ) . ': ' . (string) $generated,
            'period' => $L('report_period', 'Report Period', 'بازه گزارش')
                . ': ' . $period,
            'rtl' => $rtl,
            'language' => $language,
            'font' => in_array($language, ['farsi', 'arabic'], true)
                ? 'Vazirmatn' : 'Inter',
            'logoPng' => $logoPng,
            'headers' => [
                $L('col_name', 'Customer Name', 'نام مشتری'),
                $L('col_email', 'Customer Email', 'ایمیل مشتری'),
                $L('col_purchase_datetime', 'Purchase Date & Time',
                    'تاریخ و ساعت خرید ترافیک'),
                $L('col_traffic_amount', 'Purchased Traffic',
                    'مقدار ترافیک خریداری‌شده'),
                $L('col_price', 'Amount', 'مبلغ'),
                $L('col_state', 'Applied State', 'وضعیت اعمال'),
            ],
            'rows' => $outRows,
            'totals' => [
                'label' => $L('total', 'Total', 'مجموع')
                    . ' (' . count($outRows) . ')',
                'traffic' => TrafficFormat::formatGbWithUnits($totalGb, $units),
                'amount' => $hasPrice ? $totalPrice : null,
            ],
            'sheetName' => $L('tab_purchases', 'Purchases', 'خریدها'),
            'fontFiles' => [
                'arabic' => $base . '/assets/fonts/Vazirmatn-Arabic.ttf',
                'latin' => $base . '/assets/fonts/Vazirmatn-Latin.ttf',
                'inter' => $base . '/assets/fonts/Inter.ttf',
            ],
        ];
    }
}
