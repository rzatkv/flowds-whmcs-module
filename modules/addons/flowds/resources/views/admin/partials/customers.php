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
aria-labelledby="fd-services-modal-title"><div class="fd-modal-head"><span class="fd-box-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 16.5h.01"/></svg></span><h3
id="fd-services-modal-title"></h3><button type="button" class="fd-btn fd-btn-sm"
data-fd-modal-close><svg class="fd-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg><?= $e($L('btn_close', 'Close', 'بستن')) ?></button></div>
<div class="fd-toolbar fd-modal-toolbar"><input type="search" class="fd-input fd-search"
id="fd-services-modal-search" placeholder="<?= $searchPlaceholder ?>">
<select class="fd-select" id="fd-services-modal-status"><option value="">
<?= $e($L('filter_all_statuses', 'All Statuses', 'همه وضعیت‌ها')) ?></option></select>
<select class="fd-select" id="fd-services-modal-device"><option value="">
<?= $e($L('filter_all_devices', 'All Devices', 'همه دستگاه‌ها')) ?></option></select>
<span class="fd-spacer"></span>
<button type="button" class="fd-btn fd-export-btn" id="fd-services-modal-xlsx"><svg class="fd-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M4 9h16M4 15h16M10 3v18"/></svg>
<?= $e($L('export_excel', 'Export Excel', 'خروجی اکسل')) ?></button>
<button type="button" class="fd-btn fd-export-btn" id="fd-services-modal-pdf"><svg class="fd-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M14 3v5h5"/></svg>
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
<?= $e($L('col_actions', 'Actions', 'عملیات')) ?></th></tr></thead><tbody
id="fd-services-modal-body"></tbody></table></div><div class="fd-count"
id="fd-services-modal-count"></div></div></div>
</section>
