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
            'view_client' => $L('btn_client_profile', 'Client Profile', 'پروفایل مشتری'),
            'view_service' => $L('btn_view_service', 'View Service', 'مشاهده سرویس'),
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

    public function helpSections(): array
    {
        $L = function ($key, $en, $fa) {
            return $this->get($key, $en, $fa);
        };
        return [
            [
                $L('help_install_title', 'Step 1 — Install the files', 'گام ۱ — نصب فایل‌ها'),
                $L('help_install_body', '1) Extract the release zip at your WHMCS root, keeping the folder ' .
                    'structure exactly as it is. 2) This installs the three modules under modules/ (the FlowDS ' .
                    'addon module and the FlowDS and FlowDS Traffic Addon server modules) plus the hooks file ' .
                    'includes/hooks/flowds.php. The hooks live there because some WHMCS installs ignore hooks ' .
                    'placed inside a module folder — do not move or rename that file. 3) Upgrading from an older ' .
                    'copy: if modules/addons/flowds/hooks.php still exists, delete it so the hooks are not ' .
                    'registered twice.', '۱) فایل زیپ را با همان ساختار پوشه‌ها در ریشه WHMCS استخراج کنید. ۲) با ' .
                    'این کار هر سه ماژول در پوشه modules نصب می‌شوند (ماژول افزودنی FlowDS و دو ماژول سرور FlowDS ' .
                    'و افزودنی ترافیک FlowDS) و فایل هوک‌ها هم در مسیر includes/hooks/flowds.php قرار می‌گیرد. ' .
                    'هوک‌ها آنجا هستند چون بعضی نصب‌های WHMCS هوک داخل پوشه ماژول را نادیده می‌گیرند؛ این فایل را ' .
                    'جابه‌جا یا تغییر نام ندهید. ۳) هنگام به‌روزرسانی از نسخه قدیمی، اگر فایل ' .
                    'modules/addons/flowds/hooks.php هنوز وجود دارد حذفش کنید تا هوک‌ها دو بار ثبت نشوند.'),
            ],
            [
                $L('help_activation_title', 'Step 2 — Activate the addon module and connect to FlowDS', 'گام ۲ — ' .
                    'فعال‌سازی ماژول افزودنی و اتصال به FlowDS'),
                $L('help_activation_body', '1) In WHMCS admin go to Configuration, System Settings, Addon Modules.' .
                    ' 2) Activate FlowDS, then click Configure. 3) Enter the API base URL (for example https:' .
                    '//panel.example.com/api/v1/), the API key from your FlowDS panel, the admin refresh interval ' .
                    'in minutes (default 2), and the module language (Persian or English). 4) Assign the admin ' .
                    'roles that may open this module. 5) Save. The API key is stored in the addon module settings ' .
                    'and is never shown in the admin panel, the client area, or logs.', '۱) در ادمین WHMCS به ' .
                    'پیکربندی، تنظیمات سیستم، ماژول‌های افزودنی بروید. ۲) ماژول FlowDS را فعال کنید و روی پیکربندی' .
                    ' بزنید. ۳) آدرس پایه API (مثلاً https://panel.example.com/api/v1/)، کلید API پنل FlowDS، ' .
                    'فاصله به‌روزرسانی خودکار ادمین به دقیقه (پیش‌فرض ۲) و زبان ماژول (فارسی یا انگلیسی) را وارد ' .
                    'کنید. ۴) نقش‌های ادمینی را که اجازه باز کردن این ماژول را دارند تعیین کنید. ۵) ذخیره کنید. ' .
                    'کلید API در تنظیمات ماژول افزودنی ذخیره می‌شود و هرگز در پنل ادمین، ناحیه مشتری یا لاگ‌ها ' .
                    'نمایش داده نمی‌شود.'),
            ],
            [
                $L('help_settings_check_title', 'Step 3 — Check the connection and the phone field (Settings tab)',
                    'گام ۳ — بررسی اتصال و فیلد تلفن همراه (تب تنظیمات)'),
                $L('help_settings_check_body', '1) Open Addons, FlowDS, Settings tab. 2) The API Connection Status' .
                    ' box must show Connected, with your base URL, API key state, refresh interval and language. ' .
                    'If it shows Not connected, fix the base URL or API key in Step 2 first — nothing else works ' .
                    'until this is green. 3) In the Mobile Phone Field box, choose where the customer phone number' .
                    ' is read from when a customer is created in FlowDS: the default mobile phone field, or one of' .
                    ' the client custom fields. The choice saves immediately.', '۱) از منوی افزودنی‌ها وارد FlowDS' .
                    ' و تب تنظیمات شوید. ۲) در باکس وضعیت اتصال API باید «متصل است» دیده شود و آدرس پایه، وضعیت ' .
                    'کلید API، فاصله به‌روزرسانی و زبان نمایش داده شوند. اگر «متصل نیست» بود، اول آدرس پایه یا ' .
                    'کلید API را در گام ۲ درست کنید؛ تا این وضعیت سبز نشود بقیه کارها انجام نمی‌شود. ۳) در باکس ' .
                    'فیلد شماره تلفن همراه انتخاب کنید شماره تلفن مشتری هنگام ساخت مشتری در FlowDS از کجا خوانده ' .
                    'شود: فیلد پیش‌فرض تلفن همراه یا یکی از فیلدهای سفارشی مشتری. انتخاب شما همان لحظه ذخیره ' .
                    'می‌شود.'),
            ],
            [
                $L('help_fields_title', 'Step 4 — Product group and the nine service fields',
                    'گام ۴ — گروه محصول و نه فیلد سرویس'),
                $L('help_fields_body', '1) Still on the Settings tab, in the Products box select your ' .
                    'dedicated-server product group. Its products are listed with their custom-field state. 2) For' .
                    ' each product click Add fields. This creates the nine admin-only fields a service needs: ' .
                    'Server Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic ' .
                    'Calc, Device, Monitor and IP Addresses. 3) Repeat for every product in the group, and again ' .
                    'whenever you create a new dedicated-server product. The badge next to each product shows ' .
                    'whether its fields exist. The Add fields and Refresh devices/monitors buttons are enabled ' .
                    'only for products whose Module Settings module is already FlowDS (Step 6); for any other ' .
                    'product they stay disabled with a notice, because an admin must first select the FlowDS ' .
                    'module in that product\'s Module Settings.', '۱) در همان تب تنظیمات، در باکس محصولات گروه ' .
                    'محصول سرور اختصاصی خود را انتخاب کنید؛ محصولات گروه همراه وضعیت فیلدهایشان فهرست می‌شوند. ۲) ' .
                    'برای هر محصول دکمه افزودن فیلدها را بزنید تا نه فیلد فقط‌ادمین لازم برای سرویس ساخته شود: نام' .
                    ' سرور اختصاصی، نوع اینترفیس، نام اینترفیس، پهنای باند (مگابیت)، ترافیک ماهانه (گیگابایت)، نوع' .
                    ' محاسبه ترافیک، دستگاه، پایشگر و آدرس‌های آی‌پی. ۳) این کار را برای همه محصولات گروه و هر ' .
                    'محصول سرور اختصاصی جدیدی که بعداً می‌سازید تکرار کنید. نشان کنار هر محصول نشان می‌دهد ' .
                    'فیلدهایش ساخته شده‌اند یا نه. دکمه‌های افزودن فیلدها و به‌روزرسانی دستگاه‌ها و پایشگرها فقط ' .
                    'برای محصولی فعال‌اند که ماژولش در تنظیمات ماژول محصول از قبل FlowDS انتخاب شده باشد (گام ۶)؛ ' .
                    'برای بقیه محصولات دکمه‌ها غیرفعال می‌مانند و یک اعلان نشان داده می‌شود، چون ادمین باید ابتدا ' .
                    'در تنظیمات ماژول آن محصول، ماژول FlowDS را انتخاب کند.'),
            ],
            [
                $L('help_refresh_title', 'Step 5 — Refresh device and monitor options', 'گام ۵ — به‌روزرسانی ' .
                    'گزینه‌های دستگاه و پایشگر'),
                $L('help_refresh_body', 'The Device and Monitor dropdowns on each service are filled from the ' .
                    'FlowDS API. Whenever a device or monitor is added or renamed in FlowDS: 1) Open Addons, ' .
                    'FlowDS, Settings, select the product group. 2) Click Refresh devices/monitors for the whole ' .
                    'group to update every product at once, or use the Refresh devices/monitors button on a single' .
                    ' product row. 3) The new options then appear in the Device and Monitor fields of that ' .
                    'product\'s services. Options are refreshed by this button only, not live.', 'فهرست‌های انتخاب' .
                    ' دستگاه و پایشگر هر سرویس از API سامانه FlowDS پر می‌شوند. هر وقت دستگاه یا پایشگری در FlowDS' .
                    ' اضافه یا تغییر نام داده شد: ۱) از افزودنی‌ها وارد FlowDS و تب تنظیمات شوید و گروه محصول را ' .
                    'انتخاب کنید. ۲) دکمه به‌روزرسانی دستگاه/پایشگر همه محصولات گروه را بزنید تا همه محصولات یکجا ' .
                    'تازه شوند، یا از دکمه به‌روزرسانی دستگاه‌ها و پایشگرها روی ردیف یک محصول استفاده کنید. ۳) ' .
                    'گزینه‌های جدید در فیلدهای دستگاه و پایشگر سرویس‌های آن محصول دیده می‌شوند. گزینه‌ها فقط با ' .
                    'همین دکمه به‌روز می‌شوند، نه به‌صورت زنده.'),
            ],
            [
                $L('help_product_module_title', 'Step 6 — Product module settings (manual setup)', 'گام ۶ — ' .
                    'تنظیمات ماژول محصول (راه‌اندازی دستی)'),
                $L('help_product_module_body', 'For each dedicated-server product: 1) Edit the product and open ' .
                    'its Module Settings tab. 2) Set the module to FlowDS. 3) Set automatic setup to Do not ' .
                    'automatically setup this product. This is required: every new service must stay Pending until' .
                    ' an admin fills in its nine fields and clicks Create (Step 9), so no service is created in ' .
                    'FlowDS with empty or wrong values. 4) Save the product.', 'برای هر محصول سرور اختصاصی: ۱) ' .
                    'محصول را ویرایش کنید و تب تنظیمات ماژول آن را باز کنید. ۲) ماژول را روی FlowDS بگذارید. ۳) ' .
                    'راه‌اندازی خودکار را روی «محصول به صورت اتوماتیک راه‌اندازی نشود» بگذارید. این کار لازم است: ' .
                    'هر سرویس جدید باید در حالت انتظار بماند تا ادمین نه فیلدش را کامل کند و دکمه ایجاد را بزند ' .
                    '(گام ۹) تا هیچ سرویسی با مقدار خالی یا اشتباه در FlowDS ساخته نشود. ۴) محصول را ذخیره کنید.'),
            ],
            [
                $L('help_traffic_addon_title', 'Step 7 — Create the traffic addon and set its amount', 'گام ۷ — ' .
                    'ساخت افزودنی ترافیک و تعیین مقدار آن'),
                $L('help_traffic_addon_body', '1) Go to Configuration, Product Addons, Add New Addon and choose ' .
                    'Independent Product (never Add-On Feature or a Predefined Addon — those only offer ' .
                    'cPanel/Plesk modules, so FlowDS Traffic Addon cannot be selected there; if an addon was ' .
                    'already created that way, delete and recreate it as Independent Product). 2) Set its type to ' .
                    'Independent Product and its pricing/payment type to One Time. A one-time addon cannot be ' .
                    'renewed and has no next due date. 3) Set Applicable Products to your dedicated-server ' .
                    'products only. 4) Open the addon product\'s Module Settings tab, set the module to FlowDS ' .
                    'Traffic Addon, and in the Traffic Amount (GB) field enter how much traffic one purchase of ' .
                    'this addon adds, in gigabytes, as a positive number (decimals allowed, for example 500 or 1.' .
                    '5). This field is the only place the amount is set — the addon has no custom field, so do not' .
                    ' create one. The purchased quantity multiplies this amount. 5) Set the addon activation to ' .
                    'automatic after payment, so a paid purchase is activated at once and never waits for manual ' .
                    'approval. 6) Save. Repeat for each traffic package you sell (for example 500 GB and 2 TB ' .
                    'addons — enter 2000 for the 2 TB one, amounts are always entered in GB; displayed values ' .
                    'auto-scale, so 3000 GB shows as 3 TB), each with its own amount in its own Module Settings ' .
                    'tab. A traffic addon can only be bought for an Active service; checkout, activation and the ' .
                    'queue all enforce this. 7) Every traffic purchase carries a stable idempotency key tied to ' .
                    'its WHMCS addon order, and the same key is sent on every delivery attempt: if a request times' .
                    ' out after FlowDS already applied the traffic, the retry is recognised as the same purchase ' .
                    'and the traffic is never added twice.', '۱) به پیکربندی، افزودنی‌های محصول بروید، افزودن ' .
                    'افزودنی جدید را بزنید و «محصول مستقل» را انتخاب کنید (هرگز «قابلیت افزودنی» یا افزودنی از پیش' .
                    ' تعریف‌شده را انتخاب نکنید؛ آنجا فقط ماژول‌های cPanel/Plesk قابل انتخاب‌اند و ماژول افزودنی ' .
                    'ترافیک FlowDS دیده نمی‌شود؛ اگر افزودنی را آن‌طور ساخته‌اید حذف و به‌صورت محصول مستقل دوباره ' .
                    'بسازید). ۲) نوع آن را محصول مستقل و نوع قیمت‌گذاری و پرداختش را یک‌باره بگذارید. افزودنی ' .
                    'یک‌باره قابل تمدید نیست و تاریخ سررسید بعدی ندارد. ۳) محصولات قابل اعمال را فقط محصولات سرور ' .
                    'اختصاصی خودتان انتخاب کنید. ۴) تب تنظیمات ماژول محصول افزودنی را باز کنید، ماژول را روی ' .
                    'افزودنی ترافیک FlowDS بگذارید و در فیلد «مقدار ترافیک (گیگابایت)» به‌صورت یک عدد مثبت وارد ' .
                    'کنید هر خرید این افزودنی چقدر ترافیک اضافه می‌کند (عدد اعشاری هم مجاز است، مثلاً ۵۰۰ یا ۱٫۵).' .
                    ' مقدار ترافیک فقط همین‌جا تعیین می‌شود؛ افزودنی فیلد سفارشی ندارد و نباید برایش فیلد سفارشی ' .
                    'بسازید. تعداد خرید در این مقدار ضرب می‌شود. ۵) فعال‌سازی افزودنی را خودکار پس از پرداخت ' .
                    'بگذارید تا خرید پرداخت‌شده همان لحظه فعال شود و هیچ‌وقت منتظر تأیید دستی نماند. ۶) ذخیره ' .
                    'کنید. برای هر بسته ترافیکی که می‌فروشید (مثلاً افزودنی ۵۰۰ گیگابایتی و ۲ ترابایتی — برای ۲ ' .
                    'ترابایت مقدار ۲۰۰۰ را وارد کنید، مقدار همیشه بر حسب گیگابایت وارد می‌شود؛ مقادیر نمایشی ' .
                    'خودکار مقیاس می‌شوند، یعنی ۳۰۰۰ گیگابایت به‌صورت ۳ ترابایت نشان داده می‌شود) همین کار را ' .
                    'تکرار کنید؛ مقدار هر افزودنی در تب تنظیمات ماژول خودش تعیین می‌شود. افزودنی ترافیک فقط برای ' .
                    'سرویس فعال قابل خرید است و این قانون در پرداخت، فعال‌سازی و صف اعمال می‌شود. ۷) هر خرید ' .
                    'ترافیک یک کلید یکتایی ثابت دارد که به سفارش افزودنی همان خرید در WHMCS بسته شده و در همه ' .
                    'تلاش‌های تحویل همان کلید فرستاده می‌شود؛ اگر درخواستی بعد از اعمال ترافیک در FlowDS با وقفه ' .
                    'زمانی روبه‌رو شود، تلاش بعدی همان خرید قبلی شناخته می‌شود و ترافیک هیچ‌وقت دوبار اضافه ' .
                    'نمی‌شود.'),
            ],
            [
                $L('help_cron_title', 'Step 8 — WHMCS cron (every 5 minutes) and the purchase queue', 'گام ۸ — ' .
                    'کرون WHMCS (هر ۵ دقیقه) و صف خریدها'),
                $L('help_cron_body', '1) Make sure the WHMCS system cron runs every 5 minutes (Configuration, ' .
                    'System Settings, Automation Settings shows the cron command; schedule it on the server if it ' .
                    'is not running yet). 2) Paid traffic purchases are not sent to FlowDS at checkout: they enter' .
                    ' a queue and the cron delivers them one by one, so the FlowDS API is never flooded. 3) On the' .
                    ' Settings tab, the Processing Queue box shows pending, processing, done and failed counts and' .
                    ' the last processed time. 4) To deliver waiting purchases immediately, click Process Queue in' .
                    ' that box. 5) The Purchases tab lists every traffic purchase and whether it has been applied.',
                    '۱) مطمئن شوید کرون سیستمی WHMCS هر ۵ دقیقه اجرا می‌شود (دستور کرون در پیکربندی، تنظیمات ' .
                    'سیستم، تنظیمات خودکارسازی دیده می‌شود؛ اگر هنوز اجرا نمی‌شود روی سرور زمان‌بندی‌اش کنید). ۲) ' .
                    'خریدهای ترافیک پرداخت‌شده هنگام خرید مستقیم به FlowDS فرستاده نمی‌شوند: وارد صف می‌شوند و ' .
                    'کرون آن‌ها را یکی‌یکی تحویل می‌دهد تا روی API سامانه FlowDS بار سنگین نیاید. ۳) در تب ' .
                    'تنظیمات، باکس صف پردازش تعداد در انتظار، در حال پردازش، انجام‌شده و ناموفق و زمان آخرین ' .
                    'پردازش را نشان می‌دهد. ۴) برای تحویل فوری خریدهای منتظر، دکمه پردازش صف را در همان باکس ' .
                    'بزنید. ۵) تب خریدها همه خریدهای ترافیک و اعمال‌شده یا نشدن آن‌ها را فهرست می‌کند.'),
            ],
            [
                $L('help_lifecycle_title', 'Step 9 — Service lifecycle: Pending, Create, renew, suspend, terminate',
                    'گام ۹ — چرخه سرویس: انتظار، ایجاد، تمدید، تعلیق، پایان'),
                $L('help_lifecycle_body', '1) When a customer orders a dedicated server, the service stays Pending' .
                    ' (Step 6). 2) Open the service in WHMCS admin and fill in all nine fields: Server Name, ' .
                    'Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, ' .
                    'Monitor and IP Addresses. 3) Click Create. The customer is checked in FlowDS first and ' .
                    'created automatically when missing (the phone number comes from the field chosen in Step 3); ' .
                    'then the service is created. The customer code is the WHMCS user id and the service code is ' .
                    'the WHMCS service id — no prefixes. 4) Renewal follows the WHMCS registration and next due ' .
                    'dates; the traffic reset mode is chosen per product in its Module Settings (billing, Jalali ' .
                    'monthly, or none). 5) Suspend blocks the service in FlowDS, Unsuspend unblocks it, and ' .
                    'Terminate ends it in FlowDS.', '۱) وقتی مشتری سرور اختصاصی سفارش می‌دهد، سرویس در حالت انتظار' .
                    ' می‌ماند (گام ۶). ۲) سرویس را در ادمین WHMCS باز کنید و هر نه فیلد را کامل کنید: نام سرور ' .
                    'اختصاصی، نوع اینترفیس، نام اینترفیس، پهنای باند (مگابیت)، ترافیک ماهانه (گیگابایت)، نوع ' .
                    'محاسبه ترافیک، دستگاه، پایشگر و آدرس‌های آی‌پی. ۳) دکمه ایجاد را بزنید. مشتری اول در FlowDS ' .
                    'بررسی و اگر نبود خودکار ساخته می‌شود (شماره تلفن از فیلدی خوانده می‌شود که در گام ۳ انتخاب ' .
                    'کردید) و سپس سرویس ایجاد می‌شود. کد مشتری همان شناسه کاربر WHMCS و کد سرویس همان شناسه سرویس ' .
                    'WHMCS است، بدون پیشوند. ۴) تمدید از تاریخ ثبت و سررسید بعدی WHMCS پیروی می‌کند؛ حالت ریست ' .
                    'ترافیک برای هر محصول در تنظیمات ماژول همان محصول انتخاب می‌شود (دوره پرداخت، ماهانه شمسی یا ' .
                    'بدون ریست). ۵) تعلیق، سرویس را در FlowDS مسدود می‌کند، رفع تعلیق آن را آزاد می‌کند و پایان، ' .
                    'سرویس را در FlowDS پایان‌یافته می‌کند.'),
            ],
            [
                $L('help_client_title', 'Step 10 — Client area and daily use', 'گام ۱۰ — ناحیه مشتری و کار روزانه'),
                $L('help_client_body', 'In the client area the customer sees the purchased, used and remaining ' .
                    'traffic of their service, a usage chart and their traffic purchases, and can buy a traffic ' .
                    'addon for the same service (Active services only). In the admin module, the Dashboard shows ' .
                    'overall statistics and the traffic chart, the Customers tab lists only customers present in ' .
                    'both WHMCS and FlowDS, the Services tab likewise lists only services present in both WHMCS ' .
                    'and FlowDS and shows usage and remaining traffic per service, and Purchases tracks every ' .
                    'traffic purchase and its applied state. The admin tabs refresh automatically at the interval ' .
                    'set in Step 2. Client usage detail and chart offer daily/weekly/monthly/yearly ranges and ' .
                    'never show future dates; every admin and client table is paginated with a rows-per-page ' .
                    'selector. When an admin edits a service next due date (nextduedate) in WHMCS, the period end ' .
                    'date (ends_at) in FlowDS is corrected at the same moment so both sides always agree; the sync' .
                    ' is automatic and a FlowDS failure is only written to the WHMCS activity log, never breaking ' .
                    'the service save.', 'مشتری در ناحیه کاربری، ترافیک خریداری‌شده، مصرف‌شده و باقی‌مانده سرویس ' .
                    'خود، نمودار مصرف و خریدهای ترافیکش را می‌بیند و می‌تواند برای همان سرویس افزودنی ترافیک بخرد ' .
                    '(فقط برای سرویس فعال). در ماژول ادمین، پیشخوان آمار کلی و نمودار ترافیک را نشان می‌دهد، تب ' .
                    'مشتریان فقط مشتریانی را نشان می‌دهد که هم در WHMCS و هم در FlowDS هستند و تب سرویس‌ها هم فقط ' .
                    'سرویس‌هایی را نشان می‌دهد که هم در WHMCS و هم در FlowDS هستند و مصرف و باقی‌مانده هر سرویس را' .
                    ' نشان می‌دهد و تب خریدها هر خرید ترافیک و وضعیت اعمال آن را دنبال می‌کند. تب‌های ادمین با ' .
                    'فاصله‌ای که در گام ۲ تعیین کردید خودکار به‌روز می‌شوند. ریز مصرف و نمودار سمت مشتری بازه ' .
                    'روزانه/هفتگی/ماهانه/سالانه دارند و تاریخ آینده نمایش داده نمی‌شود؛ همه جدول‌های ادمین و مشتری' .
                    ' صفحه‌بندی با انتخاب تعداد در صفحه دارند. اگر مدیر در WHMCS تاریخ سررسید/پایان سرویس ' .
                    '(nextduedate) را عوض کند، همان لحظه تاریخ پایان دوره (ends_at) در FlowDS هم اصلاح می‌شود تا ' .
                    'هر دو طرف همیشه یکی باشند؛ این همگام‌سازی خودکار است و اگر FlowDS پاسخ ندهد فقط در لاگ فعالیت' .
                    ' WHMCS ثبت می‌شود و ذخیره سرویس خراب نمی‌شود.'),
            ],
            [
                $L('help_calc_title', 'How traffic is calculated', 'نحوه محاسبه ترافیک'),
                $L('help_calc_body', 'Counting is based on raw bytes and is never rounded: every byte the device ' .
                    'reports is added '
                    . 'exactly as-is. Units are decimal and shown with the number before the unit, for example 100' .
                        ' GB '
                    . 'and 3 TB, where 1000 GB equals 1 TB. A service\'s total allowance is its monthly quota plus' .
                        ' any '
                    . 'purchased traffic addon amount. Remaining traffic is the total allowance minus the used ' .
                        'traffic. '
                    . 'All counting and calculation happens inside FlowDS; this module only displays the numbers ' .
                        'FlowDS '
                    . 'reports and never recalculates or rounds them.',
                    'شمارش بر پایه بایت خام است و هیچ‌وقت گرد نمی‌شود؛ هر بایتی که دستگاه گزارش کند دقیقاً همان‌طور '
                    . 'اضافه می‌شود. واحدها ده‌دهی‌اند و عدد قبل از واحد نمایش داده می‌شود، مثلاً 100 گیگابایت و 3 '
                    . 'ترابایت، که در آن 1000 گیگابایت برابر 1 ترابایت است. سهمیه کل هر سرویس برابر سهمیه ماهانه '
                    . 'به‌علاوه ترافیک خریداری‌شده است و ترافیک باقی‌مانده از کم کردن مصرف از سهمیه کل به دست ' .
                        'می‌آید. '
                    . 'همه شمارش و محاسبه داخل FlowDS انجام می‌شود و این ماژول فقط عددهایی را که FlowDS گزارش می‌کند '
                    . 'نمایش می‌دهد و خودش هیچ محاسبه یا گرد کردنی انجام نمی‌دهد.'),
            ],
            [
                $L('help_troubleshooting_title', 'Troubleshooting', 'رفع اشکال'),
                $L('help_troubleshooting_body', 'API not connected: check the base URL (it must end with /api/v1/)' .
                    ', the API key and its permissions, then re-check the Settings tab status box. Fields missing ' .
                    'on a product: select its product group on the Settings tab and click Add fields for that ' .
                    'product (Step 4); if that button is disabled, the FlowDS module is not selected for the ' .
                    'product yet — select it in the product Module Settings first (Step 6). Device or Monitor list' .
                    ' empty: confirm the connection is green, then click Refresh devices/monitors for the group ' .
                    '(Step 5); if it stays empty, the device or monitor does not exist in FlowDS yet. Traffic ' .
                    'purchase not applied: check the purchase on the Purchases tab and the queue counts on the ' .
                    'Settings tab, confirm the WHMCS cron runs every 5 minutes, and click Process Queue to deliver' .
                    ' it now; also confirm the addon product\'s Module Settings Traffic Amount (GB) is filled in ' .
                    '(Step 7) — without it the purchase cannot be queued. No payment gateways available at ' .
                    'checkout: client credit alone is not a gateway — activate Bank Transfer and tick Show on ' .
                    'Order Form (Step 11). Parent service not active: traffic can only be bought for an Active ' .
                    'service, so activate or unsuspend the service first, then let the customer buy again.',
                    'اتصال API برقرار نیست: آدرس پایه (باید به /api/v1/ ختم شود)، کلید API و دسترسی‌هایش را بررسی ' .
                    'کنید و دوباره باکس وضعیت را در تب تنظیمات ببینید. فیلدهای محصول وجود ندارند: گروه محصول را در' .
                    ' تب تنظیمات انتخاب کنید و برای آن محصول دکمه افزودن فیلدها را بزنید (گام ۴)؛ اگر آن دکمه ' .
                    'غیرفعال بود، ماژول FlowDS هنوز برای محصول انتخاب نشده است و باید اول در تنظیمات ماژول محصول ' .
                    'انتخابش کنید (گام ۶). فهرست دستگاه یا پایشگر خالی است: اول سبز بودن اتصال را بررسی کنید، بعد ' .
                    'دکمه به‌روزرسانی دستگاه‌ها و پایشگرها را برای گروه بزنید (گام ۵)؛ اگر باز هم خالی بود، آن ' .
                    'دستگاه یا پایشگر هنوز در FlowDS ساخته نشده است. خرید ترافیک اعمال نشده است: خرید را در تب ' .
                    'خریدها و شمارنده‌های صف را در تب تنظیمات ببینید، از اجرای کرون WHMCS هر ۵ دقیقه مطمئن شوید و ' .
                    'دکمه پردازش صف را بزنید تا همان لحظه تحویل شود؛ همچنین مطمئن شوید فیلد «مقدار ترافیک ' .
                    '(گیگابایت)» در تب تنظیمات ماژول محصول افزودنی پر شده است (گام ۷)، چون بدون آن خرید وارد صف ' .
                    'نمی‌شود. خطای نبودن درگاه پرداخت هنگام خرید: اعتبار مشتری به‌تنهایی درگاه نیست — انتقال بانکی' .
                    ' را فعال و تیک نمایش در فرم سفارش را بزنید (گام ۱۱). سرویس اصلی فعال نیست: ترافیک فقط برای ' .
                    'سرویس فعال قابل خرید است؛ اول سرویس را فعال یا رفع تعلیق کنید و بعد مشتری دوباره خرید کند.'),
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
