<?php
/** Purchases tab: traffic purchase report with filter/sort. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'purchases' ? ' fd-active' : '' ?>" data-panel="purchases">
<div class="fd-box"><div class="fd-toolbar"><label for="fd-purchases-filter"><?= $e($L('col_state', 'Applied State',
'وضعیت اعمال')) ?></label><select class="fd-select" id="fd-purchases-filter"><option value="all">
<?= $e($L('filter_all', 'All', 'همه')) ?></option><option value="applied"><?= $e($L('filter_applied', 'Applied',
'اعمال‌شده')) ?></option><option value="not_applied"><?= $e($L('filter_not_applied', 'Not Applied',
'اعمال‌نشده')) ?></option></select><label for="fd-purchases-sort"><?= $e($L('filter_sort', 'Sort',
'مرتب‌سازی')) ?></label><select class="fd-select" id="fd-purchases-sort"><option value="newest">
<?= $e($L('filter_newest', 'Newest First', 'جدیدترین اول')) ?></option><option value="oldest">
<?= $e($L('filter_oldest', 'Oldest First', 'قدیمی‌ترین اول')) ?></option></select></div><div class="fd-table-wrap">
<table class="fd-table"><thead><tr><th><?= $e($L('col_date', 'Date', 'تاریخ')) ?></th><th><?= $e($L('col_service',
'Service', 'سرویس')) ?></th><th><?= $e($L('col_customer', 'Customer', 'مشتری')) ?></th><th><?= $e($L('col_amount',
'Amount', 'مقدار')) ?></th><th><?= $e($L('col_state', 'Applied State', 'وضعیت اعمال')) ?></th><th><?= $e($L('col_id',
'ID', 'شناسه')) ?></th></tr></thead><tbody id="fd-purchases-body"><tr class="fd-empty-row"><td colspan="6">
<?= $loading ?></td></tr></tbody></table></div><div class="fd-count" id="fd-purchases-count"></div><div
class="fd-pager" id="fd-purchases-pager"></div></div>
</section>
