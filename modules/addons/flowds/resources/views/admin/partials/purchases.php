<?php
/** Purchases tab: traffic purchase report with date/customer/service
 *  filters and Excel/PDF export in the current module language. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'purchases' ? ' fd-active' : '' ?>"
    data-panel="purchases">
<div class="fd-box">
<div class="fd-toolbar fd-purchases-toolbar">
<div class="fd-field">
<label for="fd-purchases-from"><?= $e($L('filter_date_from', 'From Date',
    'از تاریخ')) ?></label>
<input class="fd-input fd-date-input" id="fd-purchases-from" type="text"
    inputmode="numeric" autocomplete="off" placeholder="1405/01/01">
</div>
<div class="fd-field">
<label for="fd-purchases-to"><?= $e($L('filter_date_to', 'To Date',
    'تا تاریخ')) ?></label>
<input class="fd-input fd-date-input" id="fd-purchases-to" type="text"
    inputmode="numeric" autocomplete="off" placeholder="1405/12/29">
</div>
<div class="fd-field fd-field-wide">
<label for="fd-purchases-customer"><?= $e($L('filter_customer', 'Customer',
    'مشتری')) ?></label>
<select class="fd-select" id="fd-purchases-customer">
<option value=""><?= $e($L('filter_all_customers', 'All Customers',
    'همه مشتریان')) ?></option>
</select>
</div>
<div class="fd-field fd-field-wide">
<label for="fd-purchases-service"><?= $e($L('filter_service', 'Service',
    'سرویس')) ?></label>
<select class="fd-select" id="fd-purchases-service">
<option value=""><?= $e($L('filter_all_services', 'All Services',
    'همه سرویس‌ها')) ?></option>
</select>
</div>
<div class="fd-field">
<label for="fd-purchases-filter"><?= $e($L('col_state', 'Applied State',
    'وضعیت اعمال')) ?></label>
<select class="fd-select" id="fd-purchases-filter">
<option value="all"><?= $e($L('filter_all', 'All', 'همه')) ?></option>
<option value="applied"><?= $e($L('filter_applied', 'Applied',
    'اعمال‌شده')) ?></option>
<option value="not_applied"><?= $e($L('filter_not_applied', 'Not Applied',
    'اعمال‌نشده')) ?></option>
</select>
</div>
<div class="fd-field">
<label for="fd-purchases-sort"><?= $e($L('filter_sort', 'Sort',
    'مرتب‌سازی')) ?></label>
<select class="fd-select" id="fd-purchases-sort">
<option value="newest"><?= $e($L('filter_newest', 'Newest First',
    'جدیدترین اول')) ?></option>
<option value="oldest"><?= $e($L('filter_oldest', 'Oldest First',
    'قدیمی‌ترین اول')) ?></option>
</select>
</div>
<div class="fd-field fd-field-actions">
<button type="button" class="fd-btn fd-btn-primary"
    id="fd-purchases-apply"><span class="fd-btn-icon"><svg viewBox="0 0 24 24"
fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
stroke-linejoin="round" aria-hidden="true">
<path d="M4 5h16l-6.2 7.2V19l-3.6 2v-8.8z"/></svg></span><?= $e($L('filter_apply',
    'Apply Filter',
    'اعمال فیلتر')) ?></button>
<button type="button" class="fd-btn fd-btn-clear" id="fd-purchases-clear">
<span class="fd-btn-icon"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
<?= $e($L('filter_clear', 'Clear', 'پاک کردن')) ?></button>
</div>
<div class="fd-field fd-export-cards">
<button type="button" class="fd-export-card fd-export-xlsx"
    id="fd-purchases-export-xlsx">
<span class="fd-export-icon"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16"
height="18" rx="2.5"/><path d="M4 9h16M4 15h16M10 9v12M16 9v12"/></svg></span>
<span class="fd-export-text"><strong><?= $e($L('export_excel',
    'Excel Export', 'خروجی اکسل')) ?></strong><small>XLSX</small></span>
<span class="fd-export-arrow"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg></span>
</button>
<button type="button" class="fd-export-card fd-export-pdf"
    id="fd-purchases-export-pdf">
<span class="fd-export-icon"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
stroke-linejoin="round" aria-hidden="true">
<path d="M7 3h7l4 4v14a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 21V4.5A1.5 1.5 0 0 1 7 3z"/>
<path d="M14 3v4h4M9.5 13h5M9.5 16.5h5"/></svg></span>
<span class="fd-export-text"><strong><?= $e($L('export_pdf',
    'PDF Export', 'خروجی PDF')) ?></strong><small>PDF</small></span>
<span class="fd-export-arrow"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg></span>
</button>
</div>
</div>
<div class="fd-table-wrap">
<table class="fd-table"><thead><tr>
<th><?= $e($L('col_purchase_datetime', 'Purchase Date & Time',
    'تاریخ و ساعت خرید ترافیک')) ?></th>
<th><?= $e($L('col_service', 'Service', 'سرویس')) ?></th>
<th><?= $e($L('col_name', 'Customer Name', 'نام مشتری')) ?></th>
<th><?= $e($L('col_email', 'Customer Email', 'ایمیل مشتری')) ?></th>
<th><?= $e($L('col_traffic_amount', 'Purchased Traffic',
    'مقدار ترافیک خریداری‌شده')) ?></th>
<th><?= $e($L('col_price', 'Amount', 'مبلغ')) ?></th>
<th><?= $e($L('col_state', 'Applied State', 'وضعیت اعمال')) ?></th>
<th><?= $e($L('col_id', 'ID', 'شناسه')) ?></th>
</tr></thead><tbody id="fd-purchases-body">
<tr class="fd-empty-row"><td colspan="8"><?= $loading ?></td></tr>
</tbody></table></div>
<div class="fd-count" id="fd-purchases-count"></div>
<div class="fd-pager" id="fd-purchases-pager"></div>
</div>
</section>
