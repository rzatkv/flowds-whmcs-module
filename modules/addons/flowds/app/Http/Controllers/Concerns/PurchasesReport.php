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
        $currencySuffixes = $this->currencySuffixes();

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

        // One real dataset for all three tabs: a purchase is listed
        // only when its service exists in BOTH FlowDS and WHMCS and
        // its customer is that WHMCS service's owner in tblclients.
        // The FlowDS purchase customer field is an internal id, never
        // a WHMCS userid, so it is never used for name/email.
        $flowdsServices = [];
        $api = $this->api();
        list($apiServices) = $this->all($api, 'services');
        foreach ((array) $apiServices as $svc) {
            if (!is_array($svc)) {
                continue;
            }
            $code = self::pick($svc, ['service_code', 'code']);
            if ($code !== null && ctype_digit((string) $code)) {
                $flowdsServices[(string) (int) $code] = self::label(
                    self::pick($svc, ['server_name', 'name', 'hostname'])
                );
            }
        }

        if ($filter !== 'not_applied') {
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
                if ($serviceCode === null
                    || !ctype_digit((string) $serviceCode)
                    || !isset($flowdsServices[(string) (int) $serviceCode])
                    || !isset($services[(string) (int) $serviceCode])) {
                    continue; // Not in both FlowDS and WHMCS.
                }
                $serviceCode = (string) (int) $serviceCode;
                $rows[] = $this->enrichPurchase([
                    'id' => self::pick($purchase, ['id']),
                    'source' => 'api',
                    'server_name' => self::label(self::pick(
                        $purchase,
                        ['server_name']
                    )) ?? $flowdsServices[$serviceCode],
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
                ], $clients, $services, $currencySuffixes);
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
                $queueService = isset($row['serviceid'])
                    ? (string) (int) $row['serviceid'] : '';
                if (!isset($services[$queueService])) {
                    continue; // Not a WHMCS service — never listed.
                }
                $rows[] = $this->enrichPurchase([
                    'server_name' => $flowdsServices[$queueService] ?? null,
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
                ], $clients, $services, $currencySuffixes);
            }
        }

        // Same intersection as customers/services tabs: the WHMCS
        // client must exist too.
        $rows = array_values(array_filter($rows, static function ($row) use ($clients) {
            return isset($clients[(string) $row['customer_code']]);
        }));
        $allValidRows = $rows;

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

        $options = $this->purchaseOptions($allValidRows);
        foreach ($rows as $i => $row) {
            $rows[$i]['created_display'] = self::dateDisplay(
                $row['created_at'],
                $this->settings['language']
            );
            unset($rows[$i]['_ts']);
        }
        return [$rows, array_values(array_unique($errors)), $options];
    }

    private function enrichPurchase(array $row, array $clients, array $services, array $currencySuffixes = []): array
    {
        $serviceCode = (string) ($row['service_code'] ?? '');
        // Customer is always the WHMCS owner of the service; name and
        // email always come from WHMCS, exactly like the other tabs.
        $customerCode = isset($services[$serviceCode])
            ? $services[$serviceCode]['userid'] : '';
        $row['customer_code'] = $customerCode;
        $row['customer_name'] = $clients[$customerCode]['name'] ?? null;
        $row['customer_email'] = $clients[$customerCode]['email'] ?? null;
        $serviceName = trim((string) ($row['server_name'] ?? ''));
        if ($serviceName === '' && isset($services[$serviceCode])) {
            $serviceName = $services[$serviceCode]['domain'];
        }
        $row['service_label'] = $serviceName !== ''
            ? $serviceName . ' (#' . $serviceCode . ')'
            : ($serviceCode !== '' ? '#' . $serviceCode : null);
        $row['currency_suffix'] = $currencySuffixes['services'][$serviceCode]
            ?? $currencySuffixes['clients'][$customerCode]
            ?? ($currencySuffixes['default'] ?? '');
        unset($row['server_name']);
        return $row;
    }

    /** Dropdown options from the same valid purchase rows. */
    private function purchaseOptions(array $validRows): array
    {
        $customers = [];
        $services = [];
        foreach ($validRows as $row) {
            $cid = (string) $row['customer_code'];
            if (!isset($customers[$cid])) {
                $label = (string) ($row['customer_name'] ?? '');
                if ($label === '') {
                    $label = '#' . $cid;
                }
                if (!empty($row['customer_email'])) {
                    $label .= ' — ' . $row['customer_email'];
                }
                $customers[$cid] = ['id' => $cid, 'label' => $label];
            }
            $sid = (string) $row['service_code'];
            if (!isset($services[$sid])) {
                $services[$sid] = [
                    'id' => $sid,
                    'label' => (string) ($row['service_label'] ?? ('#' . $sid)),
                    'customer_id' => $cid,
                ];
            }
        }
        $customerOptions = array_values($customers);
        usort($customerOptions, static function ($a, $b) {
            return strcmp($a['label'], $b['label']);
        });
        $serviceOptions = array_values($services);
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
        $totalSuffix = null;
        $mixedSuffixes = false;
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
                $suffix = (string) ($row['currency_suffix'] ?? '');
                if ($totalSuffix === null) {
                    $totalSuffix = $suffix;
                } elseif ($totalSuffix !== $suffix) {
                    $mixedSuffixes = true;
                }
            }
            $outRows[] = [
                (string) ($row['customer_name'] ?? ''),
                (string) ($row['customer_email'] ?? ''),
                (string) ($row['created_display'] ?? $row['created_at'] ?? ''),
                TrafficFormat::formatGbWithUnits($gb, $units),
                self::formatMoney(
                    $price, (string) ($row['currency_suffix'] ?? '')),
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
                'amount' => $hasPrice
                    ? self::formatMoney(
                        $totalPrice,
                        $mixedSuffixes ? '' : (string) $totalSuffix)
                    : null,
            ],
            'sheetName' => $L('tab_purchases', 'Purchases', 'خریدها'),
            'fontFiles' => [
                'arabic' => $base . '/assets/fonts/Vazirmatn-Arabic.ttf',
                'latin' => $base . '/assets/fonts/Vazirmatn-Latin.ttf',
                'inter' => $base . '/assets/fonts/Inter.ttf',
            ],
        ];
    }

    /** Excel/PDF export of one customer's active services (popup). */
    private function exportCustomerServices(): void
    {
        $format = strtolower((string) ($_POST['format'] ?? 'xlsx'));
        if (!in_array($format, ['xlsx', 'pdf'], true)) {
            $format = 'xlsx';
        }
        $customerCode = trim((string) ($_POST['customer_code'] ?? ''));
        $query = trim((string) ($_POST['q'] ?? ''));
        $status = trim((string) ($_POST['status'] ?? ''));
        $device = trim((string) ($_POST['device'] ?? ''));

        $customer = null;
        foreach ($this->dataCustomers()['customers'] ?? [] as $row) {
            if ((string) ($row['customer_code'] ?? '') === $customerCode) {
                $customer = $row;
                break;
            }
        }
        $rows = [];
        foreach ((array) ($customer['active_service_list'] ?? []) as $row) {
            if ($status !== '' && (string) ($row['status'] ?? '') !== $status) {
                continue;
            }
            if ($device !== '' && (string) ($row['device'] ?? '') !== $device) {
                continue;
            }
            if ($query !== '') {
                $haystack = mb_strtolower(implode(' ', [
                    (string) ($row['service_code'] ?? ''),
                    (string) ($row['name'] ?? ''),
                    (string) ($row['device'] ?? ''),
                    (string) ($row['monitor'] ?? ''),
                    (string) ($row['status'] ?? ''),
                    (string) ($row['ends_display'] ?? ''),
                ]));
                foreach (preg_split('/\s+/', mb_strtolower($query)) as $word) {
                    if ($word !== '' && mb_strpos($haystack, $word) === false) {
                        continue 2;
                    }
                }
            }
            $rows[] = $row;
        }

        $language = $this->settings['language'];
        $tr = $this->translator;
        $L = static function ($key, $en, $fa) use ($tr) {
            return $tr->get($key, $en, $fa);
        };
        $units = [
            $L('unit_b', 'B', 'بایت'), $L('unit_kb', 'KB', 'کیلوبایت'),
            $L('unit_mb', 'MB', 'مگابایت'), $L('unit_gb', 'GB', 'گیگابایت'),
            $L('unit_tb', 'TB', 'ترابایت'), $L('unit_pb', 'PB', 'پتابایت'),
        ];
        $statusLabels = [
            'active' => $L('status_active', 'Active', 'فعال'),
            'limited' => $L('status_limited', 'Limited', 'محدود'),
            'blocked' => $L('status_blocked', 'Blocked', 'مسدود'),
            'suspended' => $L('status_suspended', 'Suspended', 'معلق'),
        ];
        $outRows = [];
        $totalUsed = 0.0;
        $totalAmount = 0.0;
        $hasAmount = false;
        foreach ($rows as $row) {
            $used = isset($row['used_gb']) && is_numeric($row['used_gb'])
                ? (float) $row['used_gb'] : null;
            if ($used !== null) {
                $totalUsed += $used;
            }
            $amount = isset($row['amount']) && is_numeric($row['amount'])
                ? (float) $row['amount'] : null;
            if ($amount !== null) {
                $totalAmount += $amount;
                $hasAmount = true;
            }
            $outRows[] = [
                (string) ($row['service_code'] ?? ''),
                (string) ($row['name'] ?? ''),
                (string) ($row['device'] ?? ''),
                (string) ($row['monitor'] ?? ''),
                $statusLabels[$row['status']] ?? (string) ($row['status'] ?? ''),
                TrafficFormat::formatGbWithUnits($used, $units),
                TrafficFormat::formatGbWithUnits(
                    isset($row['total_gb']) && is_numeric($row['total_gb'])
                        ? (float) $row['total_gb'] : null, $units),
                (string) ($row['ends_display'] ?? $row['ends_at'] ?? ''),
                self::formatMoney(
                    $amount, (string) ($row['currency_suffix'] ?? '')),
            ];
        }
        $base = Config::basePath();
        $report = [
            'title' => $L('report_customer_services',
                'Customer Active Services', 'سرویس‌های فعال مشتری')
                . ($customer ? ' — ' . (string) ($customer['name'] ?? '') : ''),
            'generated' => $L('report_generated', 'Report Date',
                'تاریخ تهیه گزارش') . ': ' . (string) self::dateDisplay(
                date('Y-m-d H:i:s'), $language),
            'period' => $L('col_customer_code', 'Customer Code', 'کد مشتری')
                . ': ' . $customerCode,
            'rtl' => Config::isRtl($language),
            'language' => $language,
            'font' => in_array($language, ['farsi', 'arabic'], true)
                ? 'Vazirmatn' : 'Inter',
            'logoPng' => is_file($base . '/assets/logo.png')
                ? (string) file_get_contents($base . '/assets/logo.png') : null,
            'headers' => [
                $L('col_service_code', 'Service Code', 'کد سرویس'),
                $L('col_service', 'Service', 'سرویس'),
                $L('col_device', 'Device', 'دستگاه'),
                $L('col_monitor', 'Monitor', 'پایشگر'),
                $L('col_status', 'Status', 'وضعیت'),
                $L('col_used', 'Used', 'مصرف‌شده'),
                $L('col_total_traffic', 'Total Traffic', 'کل ترافیک'),
                $L('col_ends_at', 'Ends At', 'تاریخ پایان'),
                $L('col_price', 'Amount', 'مبلغ'),
            ],
            'rows' => $outRows,
            'totals' => [
                'label' => $L('total', 'Total', 'مجموع')
                    . ' (' . count($outRows) . ')',
                'cells' => [
                    5 => TrafficFormat::formatGbWithUnits($totalUsed, $units),
                    8 => $hasAmount ? self::formatMoney(
                        $totalAmount,
                        (string) ($rows[0]['currency_suffix'] ?? '')) : null,
                ],
            ],
            'sheetName' => $L('card_active_services', 'Active Services',
                'سرویس‌های فعال'),
            'fontFiles' => [
                'arabic' => $base . '/assets/fonts/Vazirmatn-Arabic.ttf',
                'latin' => $base . '/assets/fonts/Vazirmatn-Latin.ttf',
                'inter' => $base . '/assets/fonts/Inter.ttf',
            ],
        ];
        $binary = $format === 'pdf'
            ? PdfWriter::build($report) : XlsxWriter::build($report);
        $name = 'flowds-customer-services-' . preg_replace(
            '/[^A-Za-z0-9_-]/', '', $customerCode) . '.' . $format;
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code(200);
            header('Content-Type: ' . ($format === 'pdf'
                ? 'application/pdf'
                : 'application/vnd.openxmlformats-officedocument'
                    . '.spreadsheetml.sheet'));
            header('Content-Disposition: attachment; filename="'
                . $name . '"');
            header('Content-Length: ' . strlen($binary));
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }
        echo $binary;
        die;
    }
}
