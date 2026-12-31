<?php
/** Customers tab: searchable customer table (filled via Ajax). */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'customers' ? ' fd-active' : '' ?>" data-panel="customers">
<div class="fd-box"><div class="fd-toolbar"><input type="search" class="fd-input fd-search" id="fd-customers-search"
placeholder="<?= $searchPlaceholder ?>"></div><div class="fd-table-wrap"><table class="fd-table"><thead><tr><th>
<?= $e($L('col_customer_code', 'Customer Code', 'کد مشتری')) ?></th><th><?= $e($L('col_name', 'Name', 'نام')) ?></th>
<th><?= $e($L('col_email', 'Email', 'ایمیل')) ?></th><th><?= $e($L('card_active_services', 'Active Services',
'سرویس‌های فعال')) ?></th><th><?= $e($L('col_actions', 'Actions', 'عملیات')) ?></th></tr></thead><tbody
id="fd-customers-body"><tr class="fd-empty-row"><td colspan="5"><?= $loading ?></td></tr></tbody></table></div><div
class="fd-count" id="fd-customers-count"></div><div class="fd-pager" id="fd-customers-pager"></div></div>

<div class="fd-modal" id="fd-services-modal" hidden><div class="fd-modal-backdrop"
data-fd-modal-close></div><div class="fd-modal-dialog" role="dialog" aria-modal="true"
aria-labelledby="fd-services-modal-title"><div class="fd-modal-head"><span class="fd-box-icon" aria-hidden="true"><?= \WHMCS\Module\Addon\Flowds\Support\Icons::svg('modal-services') ?></span><h3
id="fd-services-modal-title"></h3><button type="button" class="fd-btn fd-btn-sm"
data-fd-modal-close><?= \WHMCS\Module\Addon\Flowds\Support\Icons::svg('modal-close', 'fd-btn-icon', '2') ?><?= $e($L('btn_close', 'Close', 'بستن')) ?></button></div>
<div class="fd-toolbar fd-modal-toolbar"><input type="search" class="fd-input fd-search"
id="fd-services-modal-search" placeholder="<?= $searchPlaceholder ?>">
<select class="fd-select" id="fd-services-modal-status"><option value="">
<?= $e($L('filter_all_statuses', 'All Statuses', 'همه وضعیت‌ها')) ?></option></select>
<select class="fd-select" id="fd-services-modal-device"><option value="">
<?= $e($L('filter_all_devices', 'All Devices', 'همه دستگاه‌ها')) ?></option></select>
<span class="fd-spacer"></span>
<button type="button" class="fd-btn fd-export-btn" id="fd-services-modal-xlsx"><?= \WHMCS\Module\Addon\Flowds\Support\Icons::svg('modal-export-xlsx', 'fd-btn-icon', '2') ?>
<?= $e($L('export_excel', 'Export Excel', 'خروجی اکسل')) ?></button>
<button type="button" class="fd-btn fd-export-btn" id="fd-services-modal-pdf"><?= \WHMCS\Module\Addon\Flowds\Support\Icons::svg('modal-export-pdf', 'fd-btn-icon', '2') ?>
<?= $e($L('export_pdf', 'Export PDF', 'خروجی PDF')) ?></button></div>
<div class="fd-table-wrap fd-modal-table"><table class="fd-table"><thead><tr><th>
<?= $e($L('col_service_code', 'Service Code', 'کد سرویس')) ?></th><th>
<?= $e($L('col_service', 'Service', 'سرویس')) ?></th><th>
<?= $e($L('col_device', 'Device', 'دستگاه')) ?></th><th>
<?= $e($L('col_monitor', 'Monitor', 'پایشگر')) ?></th><th>
<?= $e($L('col_status', 'Status', 'وضعیت')) ?></th><th>
<?= $e($L('col_used', 'Used', 'مصرف‌شده')) ?></th><th>
<?= $e($L('col_total_traffic', 'Total Traffic', 'کل ترافیک')) ?></th><th>
<?= $e($L('col_ends_at', 'Ends At', 'تاریخ پایان')) ?></th><th>
<?= $e($L('col_price', 'Amount', 'مبلغ')) ?></th><th>
<?= $e($L('col_actions', 'Actions', 'عملیات')) ?></th></tr></thead><tbody
id="fd-services-modal-body"></tbody></table></div><div class="fd-count"
id="fd-services-modal-count"></div><div class="fd-pager" id="fd-services-modal-pager"></div></div></div>
</section>
