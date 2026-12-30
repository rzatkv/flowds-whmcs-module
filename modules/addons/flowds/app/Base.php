<?php
/**
 * FlowDS WHMCS module — module definition and lifecycle.
 *
 * Activation only creates the module's own mod_flowds_* tables
 * (see Models\Schema); deactivation deliberately keeps queue
 * and link data so reactivating loses nothing. No WHMCS core table
 * is altered by the lifecycle.
 */

namespace WHMCS\Module\Addon\Flowds;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Support\Version;

final class Base
{
    /**
     * Language of the WHMCS admin viewing the module list, so the
     * module name/description follow each admin's own WHMCS language:
     * session language first, then the admin record, then the WHMCS
     * default language. Persian admins get Persian, others English.
     */
    private static function adminLanguage(): string
    {
        $candidates = [];
        if (!empty($_SESSION['adminlang'])) {
            $candidates[] = (string) $_SESSION['adminlang'];
        }
        if (!empty($_SESSION['adminid'])) {
            try {
                if (class_exists('\WHMCS\Database\Capsule')) {
                    $language = \WHMCS\Database\Capsule::table('tbladmins')
                        ->where('id', (int) $_SESSION['adminid'])
                        ->value('language');
                    if ($language) {
                        $candidates[] = (string) $language;
                    }
                }
            } catch (\Throwable $e) {
                // Fall through to the WHMCS default language.
            }
        }
        try {
            if (class_exists('\WHMCS\Config\Setting')) {
                $language = \WHMCS\Config\Setting::getValue('Language');
                if ($language) {
                    $candidates[] = (string) $language;
                }
            }
        } catch (\Throwable $e) {
            // Fall through to the module default below.
        }
        foreach ($candidates as $candidate) {
            $candidate = strtolower(trim($candidate));
            if ($candidate === 'farsi' || $candidate === 'persian' || $candidate === 'fa') {
                return 'farsi';
            }
            if ($candidate !== '') {
                return 'english';
            }
        }
        return 'farsi';
    }

    public static function config(): array
    {
        $fa = self::adminLanguage() === 'farsi';
        return [
            'name' => 'FlowDS',
            'description' => $fa
                ? 'اتصال FlowDS به WHMCS برای محاسبه، پایش و فروش ترافیک سرورهای '
                    . 'اختصاصی و کولوکیشن؛ با داشبورد زنده، مدیریت مشتریان و سرویس‌ها، '
                    . 'صف خرید ترافیک و ساخت خودکار فیلدهای محصول.'
                : 'FlowDS traffic management integration for WHMCS: live dashboard, '
                    . 'customers, services, purchase queue and product field setup.',
            'version' => Version::CURRENT,
            'author' => '<div style="text-align:center">'
                . '<a href="mailto:rzatkv@icloud.com" title="rzatkv@icloud.com">'
                . '<img src="'
                . 'data:image/svg+xml;utf8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20view'
                . 'Box%3D%220%200%20120%20120%22%20role%3D%22img%22%20aria-label%3D%22FlowDS%22%3E%0A%20%20%3'
                . 'Cdefs%3E%0A%20%20%20%20%3ClinearGradient%20id%3D%22bg%22%20x1%3D%220%22%20y1%3D%220%22%20x'
                . '2%3D%221%22%20y2%3D%221%22%3E%0A%20%20%20%20%20%20%3Cstop%20offset%3D%220%22%20stop-'
                . 'color%3D%22%23C1165E%22%2F%3E%0A%20%20%20%20%20%20%3Cstop%20offset%3D%22.52%22%20stop-'
                . 'color%3D%22%236D5DF6%22%2F%3E%0A%20%20%20%20%20%20%3Cstop%20offset%3D%221%22%20stop-color%'
                . '3D%22%230284C7%22%2F%3E%0A%20%20%20%20%3C%2FlinearGradient%3E%0A%20%20%20%20%3ClinearGradi'
                . 'ent%20id%3D%22stream%22%20x1%3D%220%22%20y1%3D%221%22%20x2%3D%221%22%20y2%3D%220%22%3E%0A%'
                . '20%20%20%20%20%20%3Cstop%20offset%3D%220%22%20stop-color%3D%22%23FFFFFF%22%20stop-'
                . 'opacity%3D%22.55%22%2F%3E%0A%20%20%20%20%20%20%3Cstop%20offset%3D%221%22%20stop-color%3D%2'
                . '2%23FFFFFF%22%2F%3E%0A%20%20%20%20%3C%2FlinearGradient%3E%0A%20%20%3C%2Fdefs%3E%0A%20%20%3'
                . 'Crect%20width%3D%22120%22%20height%3D%22120%22%20rx%3D%2228%22%20fill%3D%22url%28%23bg%29%'
                . '22%2F%3E%0A%20%20%3C%21--'
                . '%20three%20traffic%20streams%20converging%20into%20one%20flow%2C%20forming%20an%20F%20--'
                . '%3E%0A%20%20%3Cpath%20d%3D%22M34%2092V34c0-4%203-7%207-'
                . '7h38%22%20fill%3D%22none%22%20stroke%3D%22%23fff%22%20stroke-width%3D%2211%22%20stroke-lin'
                . 'ecap%3D%22round%22%2F%3E%0A%20%20%3Cpath%20d%3D%22M34%2062h34%22%20fill%3D%22none%22%20str'
                . 'oke%3D%22%23fff%22%20stroke-width%3D%2211%22%20stroke-linecap%3D%22round%22%2F%3E%0A%20%20'
                . '%3Cpath%20d%3D%22M20%20100c18-4%2030-14%2038-30%207-14%2018-24%2034-'
                . '28%22%20fill%3D%22none%22%20stroke%3D%22url%28%23stream%29%22%20stroke-'
                . 'width%3D%227%22%20stroke-linecap%3D%22round%22%20opacity%3D%22.9%22%2F%3E%0A%20%20%3Ccircl'
                . 'e%20cx%3D%2220%22%20cy%3D%22100%22%20r%3D%226%22%20fill%3D%22%237DD3FC%22%2F%3E%0A%20%20%3'
                . 'Ccircle%20cx%3D%2292%22%20cy%3D%2242%22%20r%3D%227%22%20fill%3D%22%23fff%22%2F%3E%0A%20%20'
                . '%3Ccircle%20cx%3D%2292%22%20cy%3D%2242%22%20r%3D%223%22%20fill%3D%22%236D5DF6%22%2F%3E%0A%'
                . '3C%2Fsvg%3E'
                . '" alt="FlowDS" style="display:block;width:96px;height:96px;'
                . 'margin:0 auto 8px"></a>'
                . '<div style="text-align:center;white-space:nowrap;'
                . 'font-weight:600">Reza Karimi</div>'
                . '<div style="text-align:center;font-size:12px;color:#666;'
                . 'margin-top:4px;line-height:1.8">'
                . ($fa
                    ? 'طراحی و برنامه‌نویسی شده با ❤️ توسط Reza Karimi'
                    : 'Designed and developed with ❤️ by Reza Karimi')
                . '</div></div>',
            'language' => 'farsi',
            'fields' => [
                'base_url' => [
                    'FriendlyName' => $fa ? 'آدرس پایه API فلو دی‌اس' : 'FlowDS API Base URL',
                    'Type' => 'text',
                    'Size' => '60',
                    'Default' => '',
                    'Description' => $fa
                        ? 'آدرس پایه وب‌سرویس پنل FlowDS همراه با /api/v1/ '
                            . '(مثلاً https://panel.example.com/api/v1/).'
                        : 'Base URL of your FlowDS panel web service, including /api/v1/ '
                            . '(for example https://panel.example.com/api/v1/).',
                ],
                'api_key' => [
                    'FriendlyName' => $fa ? 'کلید API فلو دی‌اس' : 'FlowDS API Key',
                    'Type' => 'password',
                    'Size' => '60',
                    'Default' => '',
                    'Description' => $fa
                        ? 'کلید API وب‌سرویس FlowDS. هرگز در پنل نمایش داده نمی‌شود.'
                        : 'Bearer API key of the FlowDS web service. Never shown in the panel.',
                ],
                'refresh_minutes' => [
                    'FriendlyName' => $fa ? 'بازه به‌روزرسانی ادمین (دقیقه)' : 'Admin Refresh Interval (minutes)',
                    'Type' => 'text',
                    'Size' => '10',
                    'Default' => '2',
                    'Description' => $fa
                        ? 'تب‌های ادمین هر چند دقیقه یک‌بار خودشان به‌روز شوند.'
                        : 'How often the admin tabs refresh themselves via Ajax.',
                ],
                'language' => [
                    'FriendlyName' => $fa ? 'زبان ماژول' : 'Module Language',
                    'Type' => 'dropdown',
                    'Options' => 'farsi,english',
                    'Default' => 'farsi',
                    'Description' => $fa
                        ? 'زبان پنل ادمین و ناحیه کاربری FlowDS.'
                        : 'Language of the FlowDS admin panel and client area.',
                ],
            ],
        ];
    }

    public static function activate(): array
    {
        try {
            Queue::ensureTables();
            return [
                'status' => 'success',
                'description' => 'FlowDS module activated. Configure the API base URL and key, '
                    . 'then add the custom fields to your products from the Settings tab.',
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'description' => 'FlowDS activation failed: ' . $e->getMessage(),
            ];
        }
    }

    public static function deactivate(): array
    {
        // Queue/link data is deliberately kept so reactivating loses nothing.
        return [
            'status' => 'success',
            'description' => 'FlowDS module deactivated. Queue and link data were kept.',
        ];
    }

    public static function upgrade($vars = null): array
    {
        try {
            Queue::ensureTables();
            return ['status' => 'success', 'description' => 'FlowDS module upgraded.'];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'description' => 'FlowDS upgrade failed: ' . $e->getMessage()];
        }
    }
}
