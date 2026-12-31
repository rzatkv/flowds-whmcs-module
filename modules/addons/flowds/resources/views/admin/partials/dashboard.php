<?php
/** Dashboard tab: stat cards + traffic and purchases charts. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
$fdChartRanges = [
    '30m' => ['30 minutes', '۳۰ دقیقه'],
    '1h' => ['1 hour', '۱ ساعت'],
    '3h' => ['3 hours', '۳ ساعت'],
    '6h' => ['6 hours', '۶ ساعت'],
    '1d' => ['1 day', '۱ روز'],
    '2d' => ['2 days', '۲ روز'],
    '7d' => ['1 week', '۱ هفته'],
    '30d' => ['1 month', '۱ ماه'],
    '180d' => ['6 months', '۶ ماه'],
    '365d' => ['1 year', '۱ سال'],
    '730d' => ['2 years', '۲ سال'],
];
$fdRangeOptions = static function ($ranges) use ($e, $L) {
    $html = '';
    foreach ($ranges as $value => $label) {
        $html .= '<option value="' . $e($value) . '"'
            . ($value === '30d' ? ' selected' : '') . '>'
            . $e($L('chart_range_' . $value, $label[0], $label[1]))
            . '</option>';
    }
    return $html;
};
$fdCardIcon = static function ($key) {
    return '<span class="fd-card-icon" aria-hidden="true">'
        . \WHMCS\Module\Addon\Flowds\Support\Icons::svg('card-' . $key)
        . '</span>';
};
?>
<section class="fd-panel<?= $initialTab === 'dashboard' ? ' fd-active' : '' ?>" data-panel="dashboard">
<div class="fd-cards"><div class="fd-card"><?= $fdCardIcon('services') ?><div class="fd-card-label"><?= $e($L('card_active_services',
'Active Services', 'سرویس‌های فعال')) ?></div><div class="fd-card-value" id="fd-card-services">—</div></div><div
class="fd-card"><?= $fdCardIcon('purchased') ?><div class="fd-card-label"><?= $e($L('card_purchased', 'Purchased Traffic',
'ترافیک خریداری‌شده')) ?></div><div class="fd-card-value" id="fd-card-purchased">—</div></div><div class="fd-card">
<?= $fdCardIcon('used') ?><div class="fd-card-label"><?= $e($L('card_used', 'Used Traffic', 'ترافیک مصرف‌شده')) ?></div><div
class="fd-card-value" id="fd-card-used">—</div></div></div>
<div class="fd-charts-grid">
<div class="fd-chart-box"><div class="fd-chart-head"><h3><?= $e($L('chart_traffic_title', 'Traffic Chart',
'نمودار مصرف ترافیک')) ?></h3><span class="fd-chart-range"><?= $e($L('chart_per_monitor', 'Per monitor',
'به تفکیک پایشگر')) ?></span><select class="fd-select fd-chart-range-select" id="fd-chart-range"
aria-label="<?= $e($L('chart_range_label', 'Time range', 'بازه زمانی')) ?>"><?= $fdRangeOptions([
    '24h' => ['1 day', '۱ روز'],
    '7d' => ['1 week', '۱ هفته'],
    'month' => ['Current Jalali month', 'ماه شمسی جاری'],
    '30d' => ['1 month', '۱ ماه'],
]) ?></select>
</div><div class="fd-chart-wrap" id="fd-chart-wrap"><canvas id="fd-chart">
</canvas><div class="fd-chart-tip" id="fd-chart-tip"></div><div class="fd-chart-empty" id="fd-chart-empty">
<?= $e($L('no_data', 'There is no data to display.', 'داده‌ای برای نمایش وجود ندارد.')) ?></div></div><div
class="fd-chart-legend" id="fd-chart-legend"></div></div>
<div class="fd-chart-box"><div class="fd-chart-head"><h3><?= $e($L('chart_purchases_title',
'Traffic Purchases Chart', 'نمودار خریدهای ترافیک')) ?></h3><select
class="fd-select fd-chart-range-select" id="fd-purchases-chart-range"
aria-label="<?= $e($L('chart_range_label', 'Time range', 'بازه زمانی')) ?>"><?= $fdRangeOptions($fdChartRanges) ?></select>
</div><div class="fd-chart-wrap" id="fd-purchases-chart-wrap"><canvas id="fd-purchases-chart">
</canvas><div class="fd-chart-tip" id="fd-purchases-chart-tip"></div><div class="fd-chart-empty"
id="fd-purchases-chart-empty"><?= $e($L('no_data', 'There is no data to display.',
'داده‌ای برای نمایش وجود ندارد.')) ?></div></div><div class="fd-chart-legend"
id="fd-purchases-chart-legend"></div></div>
</div>
</section>
