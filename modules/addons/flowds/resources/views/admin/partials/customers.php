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
</section>
