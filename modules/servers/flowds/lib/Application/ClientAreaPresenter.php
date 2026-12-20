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
                $unit = isset($lang['unit_gib']) ? $lang['unit_gib'] : 'GiB';
                $vars['flowds_used_display'] = ApiResult::formatNumber($usage['used_gib']) . ' ' . $unit;
                $vars['flowds_remaining_display'] = ApiResult::formatNumber($usage['remaining_gib']) . ' ' . $unit;
                $vars['flowds_total_display'] = ApiResult::formatNumber($usage['total_gib']) . ' ' . $unit;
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
                    $series = array();
                    if (!empty($chartData['datasets'][0]['data']) && is_array($chartData['datasets'][0]['data'])) {
                        $series = $chartData['datasets'][0]['data'];
                    } elseif (!empty($chartData['series'][0]['data']) && is_array($chartData['series'][0]['data'])) {
                        $series = $chartData['series'][0]['data'];
                    } elseif (!empty($chartData['data']) && is_array($chartData['data'])) {
                        $series = $chartData['data'];
                    }
                    foreach (array_values($series) as $point) {
                        $values[] = is_array($point)
                            ? (float) ApiResult::number($point, array('gb', 'data_gb', 'value', 'usage_gb', 'total_gb', 'y'))
                            : (float) $point;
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
                        $value = ApiResult::number($point, array('gb', 'data_gb', 'value', 'usage_gb', 'total_gb', 'y'));
                        $labels[] = $label;
                        $values[] = $value !== null ? $value : 0.0;
                    }
                }

                $count = min(count($labels), count($values));
                $labels = array_slice($labels, 0, $count);
                $values = array_slice($values, 0, $count);

                $displayLabels = array();
                $detailRows = array();
                foreach ($labels as $i => $label) {
                    $display = (string) $label;
                    if ($isRtl && strtotime($display) !== false) {
                        $display = SharedLibrary::jalali($display);
                    }
                    $displayLabels[] = $display;
                    $detailRows[] = array(
                        'label'        => $display,
                        'data_gb'      => $values[$i],
                        'data_display' => ApiResult::formatNumber($values[$i]) . ' '
                            . (isset($lang['unit_gb']) ? $lang['unit_gb'] : 'GB'),
                    );
                }

                $vars['flowds_chart_empty'] = ($count === 0);
                $vars['flowds_detail_rows'] = array_reverse($detailRows);
                $json = json_encode(
                    array(
                        'labels' => $displayLabels,
                        'values' => $values,
                        'unit'   => isset($lang['unit_gb']) ? $lang['unit_gb'] : 'GB',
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
                        'amount_display' => ApiResult::formatNumber($gb) . ' '
                            . (isset($lang['unit_gb']) ? $lang['unit_gb'] : 'GB'),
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
