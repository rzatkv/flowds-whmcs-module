<?php
/**
 * FlowDS WHMCS module — inline admin assets.
 *
 * Module asset files are not reliably web-accessible, so the CSS/JS
 * are inlined into the page. The split files are concatenated in a
 * fixed order that preserves the original cascade (CSS) and the
 * single shared scope of the one-IIFE script (JS: core opens the
 * wrapper, settings closes it).
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class Assets
{
    /** @var string[] CSS files in cascade order. */
    private const CSS_FILES = ['fonts', 'base', 'dashboard', 'tables', 'settings', 'about', 'purchases'];

    /** @var string[] JS files in execution order (one shared IIFE scope). */
    private const JS_FILES = ['core', 'dashboard', 'tables', 'purchases', 'settings'];

    public static function css(): string
    {
        $css = self::concatenate('assets/css/', self::CSS_FILES, '.css');
        return $css === '' ? '' : str_replace('</style', '<\\/style', $css);
    }

    public static function js(): string
    {
        $js = self::concatenate('assets/js/', self::JS_FILES, '.js');
        return $js === '' ? '' : str_replace('</script', '<\\/script', $js);
    }

    /** Sanitised inline logo SVG, or the text fallback. */
    public static function logo(): string
    {
        $logo = '';
        $logoPath = Config::basePath() . '/assets/logo.svg';
        if (is_file($logoPath)) {
            $logo = (string) file_get_contents($logoPath);
            $logo = preg_replace('/<\?xml[^>]*\?>/', '', $logo);
            $logo = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $logo);
            if (strpos($logo, '<svg') === false) {
                $logo = '';
            }
        }
        if ($logo === '') {
            $logo = '<span class="fd-logo-fallback">FlowDS</span>';
        }
        return $logo;
    }

    /**
     * @param string[] $names
     */
    private static function concatenate(string $dir, array $names, string $ext): string
    {
        $out = '';
        foreach ($names as $name) {
            $path = Config::basePath() . '/' . $dir . $name . $ext;
            if (is_file($path)) {
                $out .= (string) file_get_contents($path);
            }
        }
        return $out;
    }
}
