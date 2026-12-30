<?php
/** Services tab: searchable service table (filled via Ajax). */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'services' ? ' fd-active' : '' ?>" data-panel="services">
<div class="fd-box"><div class="fd-toolbar"><input type="search" class="fd-input fd-search" id="fd-services-search"
placeholder="<?= $searchPlaceholder ?>"></div><div class="fd-table-wrap"><table class="fd-table"><thead><tr><th>
<?= $e($L('col_service', 'Service', 'سرویس')) ?></th><th><?= $e($L('col_server', 'Server', 'سرور')) ?></th><th>
<?= $e($L('col_customer', 'Customer', 'مشتری')) ?></th><th><?= $e($L('col_device', 'Device', 'دستگاه')) ?></th><th>
<?= $e($L('col_monitor', 'Monitor', 'پایشگر')) ?></th><th><?= $e($L('col_status', 'Status', 'وضعیت')) ?></th><th>
<?= $e($L('col_used', 'Used', 'مصرف‌شده')) ?></th><th><?= $e($L('col_total_traffic', 'Total Traffic',
'کل ترافیک')) ?></th><th><?= $e($L('col_ends_at', 'Ends At', 'تاریخ پایان')) ?></th><th><?= $e($L('col_actions',
'Actions', 'عملیات')) ?></th></tr></thead><tbody id="fd-services-body"><tr class="fd-empty-row"><td colspan="10">
<?= $loading ?></td></tr></tbody></table></div><div class="fd-count" id="fd-services-count"></div><div
class="fd-pager" id="fd-services-pager"></div></div>
</section>
