<?php
/** Dashboard tab: stat cards + per-monitor traffic chart. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'dashboard' ? ' fd-active' : '' ?>" data-panel="dashboard">
<div class="fd-cards"><div class="fd-card"><div class="fd-card-label"><?= $e($L('card_active_services',
'Active Services', 'سرویس‌های فعال')) ?></div><div class="fd-card-value" id="fd-card-services">—</div></div><div
class="fd-card"><div class="fd-card-label"><?= $e($L('card_purchased', 'Purchased Traffic',
'ترافیک خریداری‌شده')) ?></div><div class="fd-card-value" id="fd-card-purchased">—</div></div><div class="fd-card">
<div class="fd-card-label"><?= $e($L('card_used', 'Used Traffic', 'ترافیک مصرف‌شده')) ?></div><div
class="fd-card-value" id="fd-card-used">—</div></div></div>
<div class="fd-chart-box"><div class="fd-chart-head"><h3><?= $e($L('chart_title', 'Traffic Chart',
'نمودار ترافیک')) ?></h3><span class="fd-chart-range"><?= $e($L('chart_range_30d', 'Last 30 days, per monitor',
'۳۰ روز اخیر، به تفکیک پایشگر')) ?></span></div><div class="fd-chart-wrap" id="fd-chart-wrap"><canvas id="fd-chart">
</canvas><div class="fd-chart-tip" id="fd-chart-tip"></div><div class="fd-chart-empty" id="fd-chart-empty">
<?= $e($L('no_data', 'There is no data to display.', 'داده‌ای برای نمایش وجود ندارد.')) ?></div></div><div
class="fd-chart-legend" id="fd-chart-legend"></div></div>
</section>
