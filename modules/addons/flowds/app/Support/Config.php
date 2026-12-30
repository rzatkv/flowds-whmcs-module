<?php
/**
 * FlowDS WHMCS module — effective module settings.
 *
 * Values saved at activation arrive in $vars on the output/sidebar
 * calls; Setting (tbladdonmodules) is the fallback for
 * every other context. The api_key stays server-side. The module is
 * bilingual: farsi (RTL) and english (LTR) only.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Models\Setting;

final class Config
{
    /** Absolute path of the addon module directory. */
    public static function basePath(): string
    {
        return dirname(__DIR__, 2);
    }

    /**
     * @param array|null $vars WHMCS module vars, when available.
     * @return array{base_url:string,api_key:string,refresh_minutes:int,language:string}
     */
    public static function settings($vars): array
    {
        static $cache = [];
        $cacheKey = md5(json_encode([
            isset($vars['base_url']) ? $vars['base_url'] : null,
            isset($vars['api_key']) ? $vars['api_key'] : null,
            isset($vars['refresh_minutes']) ? $vars['refresh_minutes'] : null,
        ]));
        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }
        $settings = [
            'base_url' => '',
            'api_key' => '',
            'refresh_minutes' => 2,
            'language' => 'farsi',
        ];
        try {
            $fromDb = Setting::get();
            if (is_array($fromDb)) {
                $settings = array_merge($settings, $fromDb);
            }
        } catch (\Throwable $e) {
            // Keep defaults; the settings tab will show the API as down.
        }
        if (is_array($vars)) {
            foreach (['base_url', 'api_key'] as $key) {
                if (isset($vars[$key]) && trim((string) $vars[$key]) !== '') {
                    $settings[$key] = trim((string) $vars[$key]);
                }
            }
            if (isset($vars['refresh_minutes']) && is_numeric($vars['refresh_minutes'])) {
                $settings['refresh_minutes'] = (int) $vars['refresh_minutes'];
            }
        }
        $settings['base_url'] = trim((string) $settings['base_url']);
        $settings['api_key'] = trim((string) $settings['api_key']);
        $settings['refresh_minutes'] = max(0, (int) $settings['refresh_minutes']);
        // Language is never a module setting: it follows the WHMCS
        // user viewing the module (admin in admin area, client in
        // client area). Any stored legacy value is ignored.
        $settings['language'] = self::currentLanguage();
        $cache[$cacheKey] = $settings;
        return $settings;
    }

    /**
     * Phone field source for customer creation (see
     * Setting::phoneFieldSource()).
     *
     * @return array{type:string, field_id:?int}
     */
    public static function phoneFieldSource(): array
    {
        return Setting::phoneFieldSource();
    }


    /** WHMCS languages the module ships translations for. */
    public const LANGUAGES = [
        'arabic', 'azerbaijani', 'catalan', 'chinese', 'croatian',
        'czech', 'danish', 'dutch', 'english', 'estonian', 'farsi',
        'french', 'german', 'hebrew', 'hungarian', 'italian',
        'macedonian', 'norwegian', 'portuguese-br', 'portuguese-pt',
        'romanian', 'russian', 'spanish', 'swedish', 'turkish',
        'ukranian',
    ];

    /** Normalize a WHMCS language name to a shipped translation. */
    private static function normalize($language): ?string
    {
        $language = strtolower(trim((string) $language));
        if ($language === '') {
            return null;
        }
        $aliases = [
            'persian' => 'farsi', 'fa' => 'farsi',
            'portugues' => 'portuguese-pt',
            'portugues-br' => 'portuguese-br',
            'portuguese' => 'portuguese-pt',
            'ukrainian' => 'ukranian',
        ];
        $language = $aliases[$language] ?? $language;
        return in_array($language, self::LANGUAGES, true)
            ? $language : 'english';
    }

    public static function isRtl(string $language): bool
    {
        return in_array($language, ['farsi', 'arabic', 'hebrew'], true);
    }

    /** Language of the WHMCS admin viewing the module. */
    public static function adminLanguage(): string
    {
        $candidates = [];
        if (!empty($_SESSION['adminlang'])) {
            $candidates[] = $_SESSION['adminlang'];
        }
        if (!empty($_SESSION['adminid'])) {
            try {
                if (class_exists('\WHMCS\\Database\\Capsule')) {
                    $candidates[] = \WHMCS\Database\Capsule::table('tbladmins')
                        ->where('id', (int) $_SESSION['adminid'])
                        ->value('language');
                }
            } catch (\Throwable $e) {
            }
        }
        $candidates[] = self::whmcsDefaultLanguage();
        foreach ($candidates as $candidate) {
            $language = self::normalize($candidate);
            if ($language !== null) {
                return $language;
            }
        }
        return 'farsi';
    }

    /** Language of the WHMCS client viewing the module. */
    public static function clientLanguage(): string
    {
        $candidates = [];
        if (!empty($_SESSION['language'])) {
            $candidates[] = $_SESSION['language'];
        }
        if (!empty($_SESSION['uid'])) {
            try {
                if (class_exists('\WHMCS\\Database\\Capsule')) {
                    $candidates[] = \WHMCS\Database\Capsule::table('tblclients')
                        ->where('id', (int) $_SESSION['uid'])
                        ->value('language');
                }
            } catch (\Throwable $e) {
            }
        }
        $candidates[] = self::whmcsDefaultLanguage();
        foreach ($candidates as $candidate) {
            $language = self::normalize($candidate);
            if ($language !== null) {
                return $language;
            }
        }
        return 'farsi';
    }

    private static function whmcsDefaultLanguage(): ?string
    {
        try {
            if (class_exists('\WHMCS\\Config\\Setting')) {
                return \WHMCS\Config\Setting::getValue('Language');
            }
        } catch (\Throwable $e) {
        }
        return null;
    }

    /** Admin language in admin area, client language in client area. */
    public static function currentLanguage(): string
    {
        return !empty($_SESSION['adminid'])
            ? self::adminLanguage()
            : self::clientLanguage();
    }

    /** Text direction for the configured language: farsi RTL, english LTR. */
    public static function direction(string $language): string
    {
        return self::isRtl($language) ? 'rtl' : 'ltr';
    }
}

