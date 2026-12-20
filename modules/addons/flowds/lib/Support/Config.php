<?php
/**
 * FlowDS WHMCS module — effective module settings.
 *
 * Values saved at activation arrive in $vars on the output/sidebar
 * calls; SettingsRepository (tbladdonmodules) is the fallback for
 * every other context. The api_key stays server-side. The module is
 * bilingual: farsi (RTL) and english (LTR) only.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Repository\SettingsRepository;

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
            isset($vars['language']) ? $vars['language'] : null,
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
            $fromDb = SettingsRepository::get();
            if (is_array($fromDb)) {
                $settings = array_merge($settings, $fromDb);
            }
        } catch (\Throwable $e) {
            // Keep defaults; the settings tab will show the API as down.
        }
        if (is_array($vars)) {
            foreach (['base_url', 'api_key', 'language'] as $key) {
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
        $settings['language'] = strtolower(trim((string) $settings['language'])) === 'english'
            ? 'english'
            : 'farsi';
        $cache[$cacheKey] = $settings;
        return $settings;
    }

    /**
     * Phone field source for customer creation (see
     * SettingsRepository::phoneFieldSource()).
     *
     * @return array{type:string, field_id:?int}
     */
    public static function phoneFieldSource(): array
    {
        return SettingsRepository::phoneFieldSource();
    }

    /** Text direction for the configured language: farsi RTL, english LTR. */
    public static function direction(string $language): string
    {
        return $language === 'farsi' ? 'rtl' : 'ltr';
    }
}
