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
        $this->language = $language === 'english' ? 'english' : 'farsi';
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
            'view_client' => $L('btn_open_whmcs', 'Open in WHMCS', 'مشاهده در WHMCS'),
            'view_service' => $L('btn_open_whmcs', 'Open in WHMCS', 'مشاهده در WHMCS'),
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
            'total_rows' => $L('total_rows', 'Total: {n}', 'مجموع: {n}'),
            'api_connected' => $L('settings_connected', 'Connected', 'متصل'),
            'api_disconnected' => $L('settings_not_connected', 'Not Connected', 'قطع'),
            'select_group' => $L('settings_select_group', 'Select a product group', 'یک گروه محصول انتخاب کنید'),
            'select_group_first' => $L('select_group_first', 'Select a product group first', 'ابتدا یک گروه محصول انتخاب کنید'),
            'add_fields' => $L('btn_add_fields', 'Add Custom Fields', 'افزودن فیلدهای سفارشی'),
            'refresh_options' => $L('btn_refresh_options', 'Refresh Options', 'به‌روزرسانی گزینه‌ها'),
            'fields_added' => $L('msg_fields_added', 'Custom fields were added successfully.', 'فیلدهای سفارشی با موفقیت افزوده شدند.'),
            'options_refreshed' => $L('msg_options_refreshed', 'Options were refreshed successfully.', 'گزینه‌ها با موفقیت به‌روزرسانی شدند.'),
            'queue_processed' => $L('msg_queue_processed', 'The queue was processed successfully.', 'صف با موفقیت پردازش شد.'),
            'fields_exist' => $L('fields_exist', 'Fields added', 'فیلدها افزوده شده‌اند'),
            'fields_missing' => $L('fields_missing', 'No fields yet', 'هنوز فیلدی ندارد'),
            'api_key_set' => $L('api_key_set', 'Set', 'ثبت شده است'),
            'api_key_not_set' => $L('api_key_not_set', 'Not set', 'ثبت نشده است'),
            'language_farsi' => $L('language_farsi', 'Persian', 'فارسی'),
            'language_english' => $L('language_english', 'English', 'انگلیسی'),
            'last_processed' => $L('last_processed', 'Last processed', 'آخرین پردازش'),
            'phone_field_default' => $L('phone_field_default', 'Default Mobile Phone Field', 'فیلد پیش‌فرض تلفن همراه'),
            'phone_field_saved' => $L('msg_phone_field_saved', 'The phone field selection was saved.', 'انتخاب فیلد شماره تلفن ذخیره شد.'),
        ];
    }

    public function helpSections(): array
    {
        $L = function ($key, $en, $fa) {
            return $this->get($key, $en, $fa);
        };
        return [
            [
                $L('help_install_title', 'Installing the Modules', 'نصب ماژول‌ها'),
                $L(
                    'help_install_body',
                    'Upload the module folders into the WHMCS modules directory; the addon module and both server modules must be in place, then activate the addon from the addon modules section.',
                    'پوشه‌های ماژول را در پوشه ماژول‌های WHMCS قرار دهید؛ ماژول افزونه و هر دو ماژول سرور باید سر جای خود باشند، سپس افزونه را از بخش ماژول‌های افزونه فعال کنید.'
                ),
            ],
            [
                $L('help_activation_title', 'Activation and Connection', 'فعال‌سازی و اتصال'),
                $L(
                    'help_activation_body',
                    'During activation, enter the FlowDS base URL and API key. After saving, the connection status is checked and shown on the Settings tab.',
                    'هنگام فعال‌سازی، آدرس پایه و کلید API سامانه FlowDS را وارد کنید. پس از ذخیره، وضعیت اتصال بررسی و در تب تنظیمات نمایش داده می‌شود.'
                ),
            ],
            [
                $L('help_fields_title', 'Product Custom Fields', 'فیلدهای سفارشی محصول'),
                $L(
                    'help_fields_body',
                    'On the Settings tab, select the product group and the products you want, then use the Add Custom Fields button to create the required fields for each product. Repeat this for every new product.',
                    'در تب تنظیمات، گروه محصول و محصولات موردنظر را انتخاب کنید و با دکمه افزودن فیلدهای سفارشی، فیلدهای لازم هر محصول را بسازید. این کار را برای هر محصول جدید تکرار کنید. هر وقت دستگاه یا پایشگر جدیدی به FlowDS اضافه شد، دکمه به‌روزرسانی گزینه‌ها را بزنید تا فهرست انتخاب‌ها تازه شود.'
                ),
            ],
            [
                $L('help_manual_title', 'Manual Service Creation', 'ساخت دستی سرویس'),
                $L(
                    'help_manual_body',
                    'Set the product to manual setup (do not automatically setup) so each service stays Pending. Fill in the custom fields on the service page, then click Create: the customer is added to FlowDS first if missing, then the service is created with the WHMCS service id.',
                    'محصول را روی ساخت دستی تنظیم کنید تا هر سرویس در حالت انتظار بماند. فیلدهای سفارشی را در صفحه سرویس کامل کنید و دکمه ایجاد را بزنید: اگر مشتری در FlowDS نباشد ابتدا ساخته می‌شود و سپس سرویس با شناسه سرویس WHMCS ایجاد می‌شود.'
                ),
            ],
            [
                $L('help_traffic_addon_title', 'Traffic Purchase Addon', 'افزودنی خرید ترافیک'),
                $L(
                    'help_traffic_addon_body',
                    'Create a one-time product addon, assign the FlowDS traffic server module to it, and choose the applicable products. One-time addons cannot be renewed. Purchases are queued and sent to FlowDS one by one so the API is never flooded.',
                    'یک افزودنی محصول یک‌باره بسازید، ماژول سرور ترافیک FlowDS را روی آن فعال کنید و محصولات قابل اعمال را انتخاب کنید. افزودنی یک‌باره قابل تمدید نیست. خریدها در صف قرار می‌گیرند و یکی‌یکی به FlowDS ارسال می‌شوند تا روی API بار سنگین نیاید.'
                ),
            ],
            [
                $L('help_addon_title', 'Using This Addon', 'کار با این افزونه'),
                $L(
                    'help_addon_body',
                    'On the Dashboard, view the overall statistics and the traffic chart; on the Customers and Services tabs, review usage and remaining traffic for each service; and on the Purchases tab, track traffic purchases and their applied state.',
                    'در داشبورد، آمار کلی و نمودار ترافیک را ببینید؛ در تب‌های مشتریان و سرویس‌ها مصرف و ترافیک باقی‌مانده هر سرویس را بررسی کنید؛ و در تب خریدها، خریدهای ترافیک و وضعیت اعمال آن‌ها را دنبال کنید.'
                ),
            ],
            [
                $L('help_cron_title', 'Queue Cron Job', 'کرون پردازش صف'),
                $L(
                    'help_cron_body',
                    'Traffic purchases are placed in a queue and the cron job processes them in order. For immediate processing, use the Process Queue button on the Settings tab.',
                    'خریدهای ترافیک در صف قرار می‌گیرند و کرون آن‌ها را به ترتیب پردازش می‌کند. کرون سیستمی WHMCS باید هر ۵ دقیقه اجرا شود. برای پردازش فوری، از دکمه پردازش صف در تب تنظیمات استفاده کنید.'
                ),
            ],
            [
                $L('help_client_title', 'Client Area', 'ناحیه مشتری'),
                $L(
                    'help_client_body',
                    'In the client area, the customer sees the purchased, used and remaining traffic of their service and can buy additional traffic for the same service.',
                    'در ناحیه مشتری، کاربر ترافیک خریداری‌شده، مصرف‌شده و باقی‌مانده سرویس خود را می‌بیند و می‌تواند برای همان سرویس ترافیک اضافه بخرد.'
                ),
            ],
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
        $file = Config::basePath() . '/lang/' . ($language === 'english' ? 'english' : 'farsi') . '.php';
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
