<?php
/**
 * FlowDS WHMCS module — module language strings.
 *
 * The module's own lang/<language>.php wins (so the language setting
 * is honoured even if the admin's WHMCS language differs);
 * $vars['_lang'] / $_ADDONLANG are the fallback. Farsi (RTL) and
 * english (LTR) are the only two languages; a missing key falls back
 * to a literal in the configured language, so the UI is never
 * mixed-language.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class Translator
{
    use Concerns\HelpSections;
    /** @var array */
    private $vars;

    private string $language;

    /** @var array|null */
    private $strings;

    /**
     * @param array|null $vars WHMCS module vars (for the _lang fallback).
     */
    public function __construct($vars, string $language)
    {
        $this->vars = is_array($vars) ? $vars : [];
        $this->language = in_array($language, Config::LANGUAGES, true)
            ? $language : 'english';
        $this->strings = null;
    }

    public function language(): string
    {
        return $this->language;
    }

    /**
     * Translate $key from $_ADDONLANG, falling back to a literal in the
     * configured language (Persian literal for farsi, English otherwise),
     * so the UI is never mixed-language even if a key is missing.
     */
    public function get(string $key, string $fallbackEn, ?string $fallbackFa = null): string
    {
        $lang = $this->strings();
        if (isset($lang[$key]) && trim((string) $lang[$key]) !== '') {
            return (string) $lang[$key];
        }
        if ($this->language === 'farsi' && $fallbackFa !== null) {
            return $fallbackFa;
        }
        return $fallbackEn;
    }

    /** Strings handed to the admin JS (already in the configured language). */
    public function jsStrings(): array
    {
        $L = function ($key, $en, $fa) {
            return $this->get($key, $en, $fa);
        };
        return [
            'loading' => $L('loading', 'Loading…', 'در حال بارگذاری…'),
            'load_error' => $L('msg_loading_error', 'Failed to load the data.', 'بارگذاری داده‌ها ناموفق بود.'),
            'no_data' => $L('no_data', 'There is no data to display.', 'داده‌ای برای نمایش وجود ندارد.'),
            'last_updated' => $L('last_refresh', 'Last Refresh', 'آخرین به‌روزرسانی'),
            'view_client' => $L('btn_client_profile', 'Client Profile', 'پروفایل مشتری'),
            'view_service' => $L('btn_view_service', 'View Service', 'مشاهده سرویس'),
            'view_services' => $L('btn_view_services', 'View Services', 'مشاهده سرویس‌ها'),
            'customer_services' => $L('report_customer_services',
                'Customer Active Services', 'سرویس‌های فعال مشتری'),
            'active' => $L('status_active', 'Active', 'فعال'),
            'suspended' => $L('status_suspended', 'Suspended', 'معلق'),
            'cancelled' => $L('status_cancelled', 'Cancelled', 'لغوشده'),
            'pending' => $L('state_pending', 'Pending', 'در انتظار'),
            'processing' => $L('state_processing', 'Processing', 'در حال پردازش'),
            'done' => $L('state_done', 'Done', 'انجام‌شده'),
            'failed' => $L('state_failed', 'Failed', 'ناموفق'),
            'applied' => $L('state_applied', 'Applied', 'اعمال‌شده'),
            'not_applied' => $L('filter_not_applied', 'Not Applied', 'اعمال‌نشده'),
            'ended' => $L('status_ended', 'Ended', 'پایان‌یافته'),
            'blocked' => $L('status_blocked', 'Blocked', 'مسدود'),
            'limited' => $L('status_limited', 'Limited', 'محدودشده'),
            'unknown' => $L('status_unknown', 'Unknown', 'نامشخص'),
            'pager_prev' => $L('pager_prev', 'Previous', 'قبلی'),
            'pager_next' => $L('pager_next', 'Next', 'بعدی'),
            'pager_per_page' => $L('pager_per_page', 'Rows per page', 'تعداد در صفحه'),
            'pager_all' => $L('pager_all', 'All', 'همه'),
            'pager_showing' => $L('pager_showing', 'Showing {from}–{to} of {total}',
                'نمایش {from} تا {to} از {total}'),
            'total_rows' => $L('total_rows', 'Total: {n}', 'مجموع: {n}'),
            'api_connected' => $L('settings_connected', 'Connected', 'متصل'),
            'api_disconnected' => $L('settings_not_connected', 'Not Connected', 'قطع'),
            'select_group' => $L('settings_select_group', 'Select a product group', 'یک گروه محصول انتخاب کنید'),
            'select_group_first' => $L('select_group_first', 'Select a product group first',
                'ابتدا یک گروه محصول انتخاب کنید'),
            'add_fields' => $L('btn_add_fields', 'Add Custom Fields', 'افزودن فیلدهای سفارشی'),
            'refresh_options' => $L('btn_refresh_options', 'Refresh Options', 'به‌روزرسانی گزینه‌ها'),
            'fields_added' => $L('msg_fields_added', 'Custom fields were added successfully.',
                'فیلدهای سفارشی با موفقیت افزوده شدند.'),
            'options_refreshed' => $L('msg_options_refreshed', 'Options were refreshed successfully.',
                'گزینه‌ها با موفقیت به‌روزرسانی شدند.'),
            'queue_processed' => $L('msg_queue_processed', 'The queue was processed successfully.',
                'صف با موفقیت پردازش شد.'),
            'fields_exist' => $L('fields_exist', 'Fields added', 'فیلدها افزوده شده‌اند'),
            'fields_missing' => $L('fields_missing', 'No fields yet', 'هنوز فیلدی ندارد'),
            'api_key_set' => $L('api_key_set', 'Set', 'ثبت شده است'),
            'api_key_not_set' => $L('api_key_not_set', 'Not set', 'ثبت نشده است'),
            'language_name' => $L('language_name', 'English', 'فارسی'),
            'language_farsi' => $L('language_farsi', 'Persian', 'فارسی'),
            'language_english' => $L('language_english', 'English', 'انگلیسی'),
            'last_processed' => $L('last_processed', 'Last processed', 'آخرین پردازش'),
            'phone_field_default' => $L('phone_field_default', 'Default Mobile Phone Field',
                'فیلد پیش‌فرض تلفن همراه'),
            'phone_field_saved' => $L('msg_phone_field_saved', 'The phone field selection was saved.',
                'انتخاب فیلد شماره تلفن ذخیره شد.'),
            'module_not_selected' => $L('msg_module_not_selected', 'The FlowDS module is not selected for this ' .
                'product yet; an admin must first select the FlowDS module in the product Module Settings.', 'برای' .
                ' این محصول هنوز ماژول FlowDS انتخاب نشده است؛ ادمین باید ابتدا در تنظیمات ماژول محصول، ماژول ' .
                'FlowDS را انتخاب کند.'),
        ];
    }


    /**
     * Language strings for the configured module language. The module's own
     * lang/<language>.php wins (so the language setting is honoured even if
     * the admin's WHMCS language differs); $vars['_lang'] / $_ADDONLANG are
     * the fallback.
     */
    private function strings(): array
    {
        if ($this->strings !== null) {
            return $this->strings;
        }
        $language = $this->language;
        $vars = $this->vars;
        $lang = [];
        $file = Config::basePath() . '/lang/' . $language . '.php';
        if (is_file($file)) {
            $loader = static function ($path) {
                $_ADDONLANG = [];
                include $path;
                return is_array($_ADDONLANG) ? $_ADDONLANG : [];
            };
            try {
                $lang = $loader($file);
            } catch (\Throwable $e) {
                $lang = [];
            }
        }
        if (!$lang && is_array($vars) && isset($vars['_lang']) && is_array($vars['_lang'])) {
            $lang = $vars['_lang'];
        }
        if (!$lang && isset($GLOBALS['_ADDONLANG']) && is_array($GLOBALS['_ADDONLANG'])) {
            $lang = $GLOBALS['_ADDONLANG'];
        }
        $this->strings = $lang;
        return $lang;
    }
}
