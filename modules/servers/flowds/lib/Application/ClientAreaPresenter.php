<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Application;

use WHMCS\Module\Server\Flowds\Support\ApiResult;
use WHMCS\Module\Server\Flowds\Support\ServiceDates;
use WHMCS\Module\Server\Flowds\Support\SharedLibrary;
use WHMCS\Module\Server\Flowds\Support\Translator;
use WHMCS\Module\Server\Flowds\Support\UsageParser;

/**
 * Client-area presenter: builds every template variable for
 * templates/clientarea.tpl server-side on page load (no Ajax).
 * Ownership comes from $params only, never from request input.
 * Light-only presentation; the template owns the styling.
 */
final class ClientAreaPresenter
{
    /** @return array WHMCS client-area output (template + variables). */
    public static function present(array $params)
    {        list($lang, $langName) = Translator::load($params);
        $isRtl = ($langName === 'farsi');
        $code = (string) (isset($params['serviceid']) ? (int) $params['serviceid'] : 0);

        $vars = array(
            'flowds_lang'          => $lang,
            'flowds_is_rtl'        => $isRtl,
            'flowds_dir'           => $isRtl ? 'rtl' : 'ltr',
            'flowds_error'         => '',
            'flowds_has_usage'     => false,
            'flowds_status'        => 'unknown',
            'flowds_status_label'  => isset($lang['status_unknown']) ? $lang['status_unknown'] : 'Unknown',
            'flowds_percent'       => 0,
            'flowds_percent_display' => '0',
            'flowds_used_gib'      => 0,
            'flowds_remaining_gib' => 0,
            'flowds_total_gib'     => 0,
            'flowds_used_display'      => '—',
            'flowds_remaining_display' => '—',
            'flowds_total_display'     => '—',
            'flowds_gauge_dasharray'   => '0 527.79',
            'flowds_gauge_color'       => '#22c55e',
            'flowds_period_start'      => '',
            'flowds_period_end'        => '',
            'flowds_server_name'       => '',
            'flowds_ip_addresses'      => '',
            'flowds_bandwidth_display' => '',
            'flowds_chart_json'        => '{"labels":[],"values":[]}',
            'flowds_chart_empty'       => true,
            'flowds_detail_rows'       => array(),
            'flowds_purchases'         => array(),
        );

        try {
            $fields = (isset($params['customfields']) && is_array($params['customfields']))
                ? $params['customfields'] : array();
            $vars['flowds_server_name'] = isset($fields['Server Name']) ? trim((string) $fields['Server Name']) : '';
            $vars['flowds_ip_addresses'] = isset($fields['IP Addresses']) ? trim((string) $fields['IP Addresses']) : '';
            if (!empty($fields['Bandwidth Mbps']) && is_numeric($fields['Bandwidth Mbps'])) {
                $vars['flowds_bandwidth_display'] = ApiResult::formatNumber((float) $fields['Bandwidth Mbps'])
                    . ' ' . (isset($lang['unit_mbps']) ? $lang['unit_mbps'] : 'Mbps');
            }

            $api = SharedLibrary::api();
            if ($api === null) {
                $vars['flowds_error'] = isset($lang['error_unavailable']) ? $lang['error_unavailable'] : '';
                return array(
                    'tabOverviewModuleOutputTemplate' => 'templates/clientarea.tpl',
                    'templateVariables' => $vars,
                );
            }

            // --- Usage + gauge -------------------------------------------------
            $usageResult = $api->usage($code);
            if (!ApiResult::ok($usageResult)) {
                // Generic message only; the real API error stays in admin/logs.
                $vars['flowds_error'] = isset($lang['error_unavailable']) ? $lang['error_unavailable'] : '';
            } else {
                $usage = UsageParser::parse(ApiResult::data($usageResult));
                $percent = $usage['percent'] !== null ? $usage['percent'] : 0.0;
                $circumference = 527.79; // 2 * pi * r, r = 84 (matches the template SVG)
                $filled = (min($percent, 100.0) / 100.0) * $circumference;

                $vars['flowds_has_usage'] = true;
                $vars['flowds_status'] = $usage['status'];
                $statusKey = 'status_' . $usage['status'];
                $vars['flowds_status_label'] = isset($lang[$statusKey]) ? $lang[$statusKey] : $usage['status'];
                $vars['flowds_percent'] = $percent;
                $vars['flowds_percent_display'] = ApiResult::formatNumber($percent);
                $vars['flowds_used_gib'] = $usage['used_gib'] !== null ? $usage['used_gib'] : 0;
                $vars['flowds_remaining_gib'] = $usage['remaining_gib'] !== null ? $usage['remaining_gib'] : 0;
                $vars['flowds_total_gib'] = $usage['total_gib'] !== null ? $usage['total_gib'] : 0;
                $units = array(
                    isset($lang['unit_gib']) ? $lang['unit_gib'] : 'GiB',
                    isset($lang['unit_mib']) ? $lang['unit_mib'] : 'MiB',
                    isset($lang['unit_bytes']) ? $lang['unit_bytes'] : 'B',
                );
                $vars['flowds_used_display'] = ApiResult::formatTraffic($usage['used_gib'], $units);
                $vars['flowds_remaining_display'] = ApiResult::formatTraffic($usage['remaining_gib'], $units);
                $vars['flowds_total_display'] = ApiResult::formatTraffic($usage['total_gib'], $units);
                $vars['flowds_gauge_dasharray'] = number_format($filled, 2, '.', '') . ' ' . $circumference;
                $vars['flowds_gauge_color'] = $percent >= 90 ? '#ef4444' : ($percent >= 70 ? '#f59e0b' : '#22c55e');

                list($regdate, $nextDueDate) = ServiceDates::dates($params);
                $periodStart = $usage['starts_at'] ?: $regdate;
                $periodEnd = $usage['ends_at'] ?: $nextDueDate;
                $formatDate = function ($date) use ($isRtl) {
                    if (empty($date)) {
                        return '';
                    }
                    if ($isRtl) {
                        return SharedLibrary::jalali($date);
                    }
                    $ts = strtotime((string) $date);
                    return $ts === false ? (string) $date : date('Y-m-d', $ts);
                };
                $vars['flowds_period_start'] = $formatDate($periodStart);
                $vars['flowds_period_end'] = $formatDate($periodEnd);
            }

            // --- Daily chart (30 days) + detail rows ---------------------------
            try {
                $chartResult = ApiResult::call($api, 'charts', array(
                    array(array('service' => $code, 'range' => '30d', 'kind' => 'daily')),
                    array($code, '30d', 'daily'),
                ));
            } catch (\Throwable $e) {
                $chartResult = null;
            }
            if (ApiResult::ok($chartResult)) {
                $chartData = ApiResult::data($chartResult);
                $labels = array();
                $values = array();

                if (is_array($chartData) && isset($chartData['labels']) && is_array($chartData['labels'])) {
                    $labels = array_values($chartData['labels']);
                    // API series: data = bytes, data_gb = GiB. Prefer
                    // data_gb; raw data must be converted from bytes,
                    // never labelled GB as-is.
                    $series = array();
                    $seriesIsBytes = false;
                    foreach (array('datasets', 'series') as $wrap) {
                        if (!empty($chartData[$wrap][0]) && is_array($chartData[$wrap][0])) {
                            if (!empty($chartData[$wrap][0]['data_gb']) && is_array($chartData[$wrap][0]['data_gb'])) {
                                $series = $chartData[$wrap][0]['data_gb'];
                            } elseif (!empty($chartData[$wrap][0]['data']) && is_array($chartData[$wrap][0]['data'])) {
                                $series = $chartData[$wrap][0]['data'];
                                $seriesIsBytes = true;
                            }
                            break;
                        }
                    }
                    if (!$series && !empty($chartData['data_gb']) && is_array($chartData['data_gb'])) {
                        $series = $chartData['data_gb'];
                    } elseif (!$series && !empty($chartData['data']) && is_array($chartData['data'])) {
                        $series = $chartData['data'];
                        $seriesIsBytes = true;
                    }
                    foreach (array_values($series) as $point) {
                        if (is_array($point)) {
                            $gb = ApiResult::number($point, array('data_gb', 'gb', 'usage_gb', 'total_gb'));
                            if ($gb === null) {
                                $bytes = ApiResult::number($point, array('data', 'bytes', 'value', 'y'));
                                $gb = $bytes !== null ? $bytes / 1073741824 : 0.0;
                            }
                            $values[] = (float) $gb;
                        } else {
                            $values[] = $seriesIsBytes ? (float) $point / 1073741824 : (float) $point;
                        }
                    }
                } else {
                    foreach (ApiResult::listItems($chartData) as $point) {
                        if (!is_array($point)) {
                            continue;
                        }
                        $label = '';
                        foreach (array('label', 'date', 'day', 'x', 'created_at') as $key) {
                            if (!empty($point[$key]) && is_scalar($point[$key])) {
                                $label = (string) $point[$key];
                                break;
                            }
                        }
                        $value = ApiResult::number($point, array('data_gb', 'gb', 'usage_gb', 'total_gb'));
                        if ($value === null) {
                            $bytes = ApiResult::number($point, array('data', 'bytes', 'value', 'y'));
                            $value = $bytes !== null ? $bytes / 1073741824 : null;
                        }
                        $labels[] = $label;
                        $values[] = $value !== null ? $value : 0.0;
                    }
                }

                $count = min(count($labels), count($values));
                $labels = array_slice($labels, 0, $count);
                $values = array_slice($values, 0, $count);

                // Never show future dates: drop anything after today in
                // Asia/Tehran (the API may include tomorrow depending on
                // server timezone).
                $todayTehran = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Tehran')))->format('Y-m-d');
                $points = array();
                foreach ($labels as $i => $label) {
                    $raw = trim((string) $label);
                    $day = null;
                    if (preg_match('/^(\d{4}-\d{2}-\d{2})/', $raw, $m)) {
                        $day = $m[1];
                    } elseif (strtotime($raw) !== false) {
                        $day = (new \DateTimeImmutable($raw))
                            ->setTimezone(new \DateTimeZone('Asia/Tehran'))->format('Y-m-d');
                    }
                    if ($day === null || $day > $todayTehran) {
                        continue;
                    }
                    $points[] = array('day' => $day, 'value' => (float) $values[$i]);
                }
                usort($points, function ($a, $b) { return strcmp($a['day'], $b['day']); });

                $unit = isset($lang['unit_gib']) ? $lang['unit_gib'] : 'GiB';
                $units = array($unit,
                    isset($lang['unit_mib']) ? $lang['unit_mib'] : 'MiB',
                    isset($lang['unit_bytes']) ? $lang['unit_bytes'] : 'B');
                $displayDay = function ($day) use ($isRtl) {
                    return $isRtl ? SharedLibrary::jalali($day) : $day;
                };
                // Aggregate the daily points into daily/weekly/monthly/yearly.
                $modes = array();
                foreach (array('daily', 'weekly', 'monthly', 'yearly') as $mode) {
                    $buckets = array();
                    $order = array();
                    foreach ($points as $point) {
                        $dt = new \DateTimeImmutable($point['day'] . ' 00:00:00', new \DateTimeZone('Asia/Tehran'));
                        if ($mode === 'daily') {
                            $key = $point['day'];
                            $label = $displayDay($point['day']);
                        } elseif ($mode === 'weekly') {
                            // Week starts Saturday (fa) / Monday (en).
                            $dow = (int) $dt->format('w'); // 0 Sun .. 6 Sat
                            $back = $isRtl ? (($dow + 1) % 7) : (($dow + 6) % 7);
                            $start = $dt->modify('-' . $back . ' days');
                            $end = $start->modify('+6 days');
                            if ($end->format('Y-m-d') > $todayTehran) {
                                $end = new \DateTimeImmutable($todayTehran . ' 00:00:00', new \DateTimeZone('Asia/Tehran'));
                            }
                            $key = $start->format('Y-m-d');
                            $label = $displayDay($start->format('Y-m-d')) . ' – ' . $displayDay($end->format('Y-m-d'));
                        } elseif ($mode === 'monthly') {
                            if ($isRtl) {
                                $j = explode('/', SharedLibrary::jalali($point['day']));
                                $key = $j[0] . '/' . $j[1];
                                $label = $key;
                            } else {
                                $key = $dt->format('Y-m');
                                $label = $key;
                            }
                        } else {
                            if ($isRtl) {
                                $j = explode('/', SharedLibrary::jalali($point['day']));
                                $key = $j[0];
                                $label = $key;
                            } else {
                                $key = $dt->format('Y');
                                $label = $key;
                            }
                        }
                        if (!isset($buckets[$key])) {
                            $buckets[$key] = array('label' => $label, 'value' => 0.0);
                            $order[] = $key;
                        }
                        $buckets[$key]['value'] += $point['value'];
                    }
                    $modeLabels = array();
                    $modeValues = array();
                    $modeRows = array();
                    foreach ($order as $key) {
                        $modeLabels[] = $buckets[$key]['label'];
                        $modeValues[] = $buckets[$key]['value'];
                        $modeRows[] = array(
                            'label' => $buckets[$key]['label'],
                            'data_gb' => $buckets[$key]['value'],
                            'data_display' => ApiResult::formatTraffic($buckets[$key]['value'], $units),
                        );
                    }
                    $modes[$mode] = array(
                        'labels' => $modeLabels,
                        'values' => $modeValues,
                        'rows' => array_reverse($modeRows),
                    );
                }

                $vars['flowds_chart_empty'] = empty($points);
                $vars['flowds_detail_rows'] = $modes['daily']['rows'];
                $json = json_encode(
                    array(
                        'labels' => $modes['daily']['labels'],
                        'values' => $modes['daily']['values'],
                        'modes' => $modes,
                        'unit' => $unit,
                        'units' => $units,
                    ),
                    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
                );
                if ($json !== false) {
                    $vars['flowds_chart_json'] = $json;
                }
            }

            // --- Traffic purchases ---------------------------------------------
            try {
                $purchaseResult = ApiResult::call($api, 'purchases', array(
                    array(array('service' => $code)),
                    array($code),
                ));
            } catch (\Throwable $e) {
                $purchaseResult = null;
            }
            if (ApiResult::ok($purchaseResult)) {
                $purchases = array();
                foreach (ApiResult::listItems(ApiResult::data($purchaseResult)) as $purchase) {
                    if (!is_array($purchase)) {
                        continue;
                    }
                    $gb = ApiResult::number($purchase, array('gb', 'amount_gb', 'traffic_gb', 'quantity_gb'));
                    if ($gb === null) {
                        $bytes = ApiResult::number($purchase, array('bytes', 'amount_bytes'));
                        $gb = $bytes !== null ? $bytes / 1073741824 : null;
                    }
                    $date = '';
                    foreach (array('created_at', 'date', 'purchased_at') as $key) {
                        if (!empty($purchase[$key]) && is_string($purchase[$key])) {
                            $date = $purchase[$key];
                            break;
                        }
                    }
                    $applied = null;
                    if (isset($purchase['applied'])) {
                        $applied = (bool) $purchase['applied'];
                    } elseif (!empty($purchase['status']) && is_string($purchase['status'])) {
                        $applied = in_array(strtolower($purchase['status']), array('applied', 'done', 'completed'), true);
                    } elseif (!empty($purchase['applied_at'])) {
                        $applied = true;
                    }
                    $purchases[] = array(
                        'date'           => $date === '' ? '' : ($isRtl
                            ? SharedLibrary::jalali($date)
                            : (strtotime($date) !== false ? date('Y-m-d H:i', strtotime($date)) : $date)),
                        'gb'             => $gb !== null ? $gb : 0,
                        'amount_display' => ApiResult::formatTraffic($gb, array(
                            isset($lang['unit_gib']) ? $lang['unit_gib'] : 'GiB',
                            isset($lang['unit_mib']) ? $lang['unit_mib'] : 'MiB',
                            isset($lang['unit_bytes']) ? $lang['unit_bytes'] : 'B',
                        )),
                        'applied'        => $applied,
                        'status_label'   => $applied === null ? '' : ($applied
                            ? (isset($lang['purchase_applied']) ? $lang['purchase_applied'] : 'Applied')
                            : (isset($lang['purchase_pending']) ? $lang['purchase_pending'] : 'Pending')),
                    );
                }
                $vars['flowds_purchases'] = $purchases;
            }
        } catch (\Throwable $e) {
            if ($vars['flowds_error'] === '') {
                $vars['flowds_error'] = isset($lang['error_unavailable']) ? $lang['error_unavailable'] : '';
            }
        }

        return array(
            'tabOverviewModuleOutputTemplate' => 'templates/clientarea.tpl',
            'templateVariables' => $vars,
        );
    }
}
