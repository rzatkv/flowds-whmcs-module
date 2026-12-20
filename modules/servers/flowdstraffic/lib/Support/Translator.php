<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Support;

/** Language strings in the configured module language. */
final class Translator
{
    /** Module language setting governs every UI string (farsi/english). */
    public static function language(array $params = [])
    {
        return SharedLibrary::language();
    }

    /**
     * Load language strings (english base, chosen language overlaid so a
     * missing key can never render blank).
     */
    public static function strings(array $params = [])
    {        static $cache = [];
        $language = self::language($params);
        if (isset($cache[$language])) {
            return $cache[$language];
        }

        $strings = [];
        foreach (array_unique(['english', $language]) as $name) {
            $file = dirname(__DIR__, 2) . '/lang/' . $name . '.php';
            if (is_file($file)) {
                $_FLOWDSTRAFFICLANG = [];
                include $file;
                if (is_array($_FLOWDSTRAFFICLANG)) {
                    $strings = array_merge($strings, $_FLOWDSTRAFFICLANG);
                }
            }
        }

        $cache[$language] = $strings;
        return $strings;
    }

    /** Translate a key for the resolved language; the key itself if missing. */
    public static function translate(array $params, $key)
    {        $strings = self::strings($params);
        return isset($strings[$key]) ? $strings[$key] : $key;
    }
}
