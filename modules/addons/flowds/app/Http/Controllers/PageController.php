<?php
/**
 * FlowDS WHMCS module — admin page and sidebar rendering.
 *
 * Live Ajax admin panel for the FlowDS traffic API: dashboard with
 * monitor chart + stat cards, customers, services, settings (API
 * status, product-group field setup, purchase queue), purchase
 * reports and help. Farsi renders RTL, english LTR; those are the
 * only two module languages. Assets are inlined on this module page
 * only, scoped under .flowds-admin.
 */

namespace WHMCS\Module\Addon\Flowds\Http\Controllers;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Support\Assets;
use WHMCS\Module\Addon\Flowds\Support\Config;
use WHMCS\Module\Addon\Flowds\Support\Redactor;
use WHMCS\Module\Addon\Flowds\Support\Translator;
use WHMCS\Module\Addon\Flowds\Support\Version;
use WHMCS\Module\Addon\Flowds\View\View;

final class PageController
{
    /** @var array */
    private $vars;

    /** @var array{base_url:string,api_key:string,refresh_minutes:int,language:string} */
    private array $settings;

    private Translator $translator;

    /**
     * @param array|null $vars WHMCS module vars.
     */
    public function __construct($vars, array $settings, Translator $translator)
    {
        $this->vars = is_array($vars) ? $vars : [];
        $this->settings = $settings;
        $this->translator = $translator;
    }

    public function output(): void
    {
        $language = $this->settings['language'];
        $moduleLink = isset($this->vars['modulelink']) && $this->vars['modulelink'] !== ''
            ? (string) $this->vars['modulelink']
            : 'addonmodules.php?module=flowds';
        $version = Version::CURRENT; // code version, not the stale installed-version var
        $token = function_exists('generate_token') ? (string) generate_token('plain', 'WHMCS.admin.default') : '';
        $initialTab = isset($_GET['tab']) ? (string) $_GET['tab'] : 'dashboard';
        if (!in_array($initialTab, ['dashboard', 'customers', 'services', 'settings', 'purchases', 'help', 'about'],
            true)) {
            $initialTab = 'dashboard';
        }

        $translator = $this->translator;
        $L = static function ($key, $en, $fa) use ($translator) {
            return $translator->get($key, $en, $fa);
        };

        $tabs = [
            'dashboard' => $L('tab_dashboard', 'Dashboard', 'داشبورد'),
            'customers' => $L('tab_customers', 'Customers', 'مشتریان'),
            'services' => $L('tab_services', 'Services', 'سرویس‌ها'),
            'settings' => $L('tab_settings', 'Settings', 'تنظیمات'),
            'purchases' => $L('tab_purchases', 'Purchases', 'خریدها'),
            'help' => $L('tab_help', 'Help', 'راهنما'),
            'about' => $L('tab_about', 'About Us', 'درباره ما'),
        ];

        $refreshNote = $this->settings['refresh_minutes'] > 0
            ? $L('refresh_every', 'Automatically refreshes every', 'به‌صورت خودکار هر')
                . ' ' . $this->settings['refresh_minutes'] . ' '
                . $L('minutes', 'minutes', 'دقیقه') . '. '
                . $L(
                    'refresh_note',
                    'Change the interval in the module configuration. Refreshing pauses while the browser tab is ' .
                        'hidden.',
                    'برای تغییر فاصله، پیکربندی ماژول را ویرایش کنید. هنگام پنهان بودن زبانه مرورگر، به‌روزرسانی ' .
                        'متوقف می‌شود.'
                )
            : $L('refresh_off', 'Automatic refresh is off.', 'به‌روزرسانی خودکار خاموش است.');

        $partialData = [
            'L' => $L,
            'initialTab' => $initialTab,
            'loading' => View::e($L('loading', 'Loading…', 'در حال بارگذاری…')),
            'searchPlaceholder' => View::e($L('filter_search_placeholder', 'Search…', 'جستجو…')),
            'refreshNote' => $refreshNote,
            'helpSections' => $this->translator->helpSections(),
            'logo' => Assets::logo(),
            'version' => $version,
        ];

        $view = new View();
        $html = $view->render('page', [
            'L' => $L,
            'dir' => Config::direction($language),
            'language' => $language,
            'moduleLink' => $moduleLink,
            'token' => $token,
            'refreshMinutes' => $this->settings['refresh_minutes'],
            'initialTab' => $initialTab,
            'version' => $version,
            'css' => Assets::css(),
            'js' => Assets::js(),
            'logo' => Assets::logo(),
            'i18nJson' => json_encode(
                $this->translator->jsStrings(),
                JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
            ),
            'tabs' => $tabs,
            'partialData' => $partialData,
        ]);

        echo Redactor::sanitize($html, $this->settings['api_key']);
    }

    public function sidebar(): string
    {
        $moduleLink = isset($this->vars['modulelink']) && $this->vars['modulelink'] !== ''
            ? (string) $this->vars['modulelink']
            : 'addonmodules.php?module=flowds';
        $separator = strpos($moduleLink, '?') === false ? '?' : '&';
        $dir = Config::direction($this->settings['language']);
        $translator = $this->translator;
        $L = static function ($key, $en, $fa) use ($translator) {
            return $translator->get($key, $en, $fa);
        };
        $tabs = [
            'dashboard' => $L('tab_dashboard', 'Dashboard', 'داشبورد'),
            'customers' => $L('tab_customers', 'Customers', 'مشتریان'),
            'services' => $L('tab_services', 'Services', 'سرویس‌ها'),
            'settings' => $L('tab_settings', 'Settings', 'تنظیمات'),
            'purchases' => $L('tab_purchases', 'Purchases', 'خریدها'),
            'help' => $L('tab_help', 'Help', 'راهنما'),
            'about' => $L('tab_about', 'About Us', 'درباره ما'),
        ];
        $html = '<div dir="' . $dir . '"><p style="font-weight:700;margin:0 0 8px">'
            . View::e($L('module_title', 'Dedicated Server Traffic Flow Management', 'مدیریت جریان ترافیک سرورهای اختصاصی'))
            . '</p><ul style="list-style:none;margin:0;padding:0">';
        foreach ($tabs as $tab => $label) {
            $html .= '<li style="margin:4px 0"><a href="'
                . View::e($moduleLink . $separator . 'tab=' . $tab) . '">'
                . View::e($label) . '</a></li>';
        }
        $html .= '</ul></div>';
        return $html;
    }
}
