<?php
/** Settings tab: API status, product field setup, purchase queue. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
$fdBoxIcon = static function ($key) {
    return '<span class="fd-box-icon" aria-hidden="true">'
        . \WHMCS\Module\Addon\Flowds\Support\Icons::svg('box-' . $key)
        . '</span>';
};
$fdKvIcon = static function ($key) {
    return '<span class="fd-kv-icon" aria-hidden="true">'
        . \WHMCS\Module\Addon\Flowds\Support\Icons::svg('kv-' . $key, '', '2')
        . '</span>';
};
?>
<section class="fd-panel<?= $initialTab === 'settings' ? ' fd-active' : '' ?>" data-panel="settings">
<div class="fd-box"><h3><?= $fdBoxIcon('api') ?><?= $e($L('settings_api_status', 'API Connection Status', 'وضعیت اتصال API')) ?></h3><p><span
class="fd-badge" id="fd-api-status"><?= $loading ?></span></p><div class="fd-alert fd-alert-error" id="fd-api-error"
style="display:none"></div><div class="fd-kv"><div class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('url') ?>
<?= $e($L('settings_base_url', 'API Base URL', 'آدرس پایه API')) ?></div><div class="fd-kv-value fd-ltr"
id="fd-set-base">—</div></div><div class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('key') ?><?= $e($L('settings_api_key',
'API Key', 'کلید API')) ?></div><div class="fd-kv-value" id="fd-set-key">—</div></div><div class="fd-kv-item"><div
class="fd-kv-label"><?= $fdKvIcon('refresh') ?><?= $e($L('settings_refresh_interval', 'Automatic Refresh Interval',
'فاصله به‌روزرسانی خودکار')) ?></div><div class="fd-kv-value"><span id="fd-set-refresh">—</span> <?= $e($L('minutes',
'minutes', 'دقیقه')) ?></div></div><div class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('language') ?><?= $e($L('settings_language',
'Module Language', 'زبان ماژول')) ?></div><div class="fd-kv-value"
id="fd-set-language">—</div></div></div><p
class="fd-note"><?= $e($refreshNote) ?></p></div>
<div class="fd-box"><h3><?= $fdBoxIcon('phone') ?><?= $e($L('settings_phone_field', 'Mobile Phone Field', 'فیلد شماره تلفن همراه')) ?></h3><div
class="fd-toolbar"><label for="fd-phone-field-select"><?= $e($L('settings_phone_field', 'Mobile Phone Field',
'فیلد شماره تلفن همراه')) ?></label><select class="fd-select" id="fd-phone-field-select"><option value="default">
<?= $e($L('phone_field_default', 'Default Mobile Phone Field', 'فیلد پیش‌فرض تلفن همراه')) ?></option></select></div>
<p class="fd-note"><?= $e($L('settings_phone_field_note', 'The customer phone number is read from this field when ' .
'the customer is created in FlowDS: the default field or one of the client custom fields.', 'شماره تلفن مشتری ' .
'هنگام ساخت مشتری در FlowDS از این فیلد خوانده می‌شود؛ فیلد پیش‌فرض یا یکی از فیلدهای سفارشی مشتری.')) ?></p></div>
<div class="fd-box"><h3><?= $fdBoxIcon('products') ?><?= $e($L('settings_products', 'Products', 'محصولات')) ?></h3><div class="fd-toolbar"><label
for="fd-group-select"><?= $e($L('settings_group', 'Product Group', 'گروه محصول')) ?></label><select class="fd-select"
id="fd-group-select"><option value=""><?= $e($L('settings_select_group', 'Select a product group',
'یک گروه محصول انتخاب کنید')) ?></option></select><span class="fd-spacer"></span><button type="button" class="fd-btn"
id="fd-refresh-all-btn"><?= $e($L('btn_refresh_all_options', 'Refresh devices/monitors for the whole group',
'به‌روزرسانی دستگاه/پایشگر همه محصولات گروه')) ?></button></div><div class="fd-table-wrap"><table class="fd-table">
<thead><tr><th><?= $e($L('col_id', 'ID', 'شناسه')) ?></th><th><?= $e($L('col_product', 'Product', 'محصول')) ?></th>
<th><?= $e($L('col_fields', 'Custom Fields', 'فیلدهای سفارشی')) ?></th><th><?= $e($L('col_actions', 'Actions',
'عملیات')) ?></th></tr></thead><tbody id="fd-products-body"><tr class="fd-empty-row"><td colspan="4">
<?= $e($L('settings_select_group', 'Select a product group', 'یک گروه محصول انتخاب کنید')) ?></td></tr></tbody>
</table></div><div class="fd-pager" id="fd-products-pager"></div><p class="fd-note"><?= $e($L('settings_fields_note',
'Add fields creates the FlowDS custom fields on the product; refresh reloads the device and monitor dropdown ' .
'options from the API.', 'افزودن فیلدها، فیلدهای سفارشی FlowDS را روی محصول می‌سازد؛ به‌روزرسانی، گزینه‌های دستگاه' .
' و پایشگر را دوباره از API می‌خواند.')) ?></p></div>
<div class="fd-box"><h3><?= $fdBoxIcon('queue') ?><?= $e($L('settings_queue', 'Processing Queue', 'صف پردازش')) ?></h3><div class="fd-kv"><div
class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('pending') ?><?= $e($L('state_pending', 'Pending', 'در انتظار')) ?></div><div
class="fd-kv-value" id="fd-queue-pending">—</div></div><div class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('processing') ?>
<?= $e($L('state_processing', 'Processing', 'در حال پردازش')) ?></div><div class="fd-kv-value"
id="fd-queue-processing">—</div></div><div class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('done') ?><?= $e($L('state_done', 'Done',
'انجام‌شده')) ?></div><div class="fd-kv-value" id="fd-queue-done">—</div></div><div class="fd-kv-item"><div
class="fd-kv-label"><?= $fdKvIcon('failed') ?><?= $e($L('state_failed', 'Failed', 'ناموفق')) ?></div><div class="fd-kv-value"
id="fd-queue-failed">—</div></div><div class="fd-kv-item"><div class="fd-kv-label"><?= $fdKvIcon('total') ?><?= $e($L('total', 'Total',
'مجموع')) ?></div><div class="fd-kv-value" id="fd-queue-total">—</div></div></div><p class="fd-note"
id="fd-queue-last"></p><p class="fd-note fd-ltr" dir="ltr">* * * * * php -q <?= $e(dirname(__DIR__,
6)) ?>/crons/flowds_queue.php</p><div class="fd-toolbar" style="margin-top:12px"><button type="button"
class="fd-btn fd-btn-primary" id="fd-process-queue-btn"><?= $e($L('btn_process_queue', 'Process Queue',
'پردازش صف')) ?></button></div></div>
</section>
