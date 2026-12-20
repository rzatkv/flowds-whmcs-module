<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Support;

/** Language strings for this module (farsi / english, fallback english). */
final class Translator
{
    /**
     * Resolve the display language: admin session first, then the client's
     * language, then the WHMCS default. Only farsi/english exist; anything
     * else falls back to english.
     */
    public static function language(array $params = [])
    {        $candidates = [];
        if (!empty($_SESSION['adminlang'])) {
            $candidates[] = $_SESSION['adminlang'];
        }
        if (!empty($params['clientsdetails']['language'])) {
            $candidates[] = $params['clientsdetails']['language'];
        }
        if (!empty($GLOBALS['CONFIG']['Language'])) {
            $candidates[] = $GLOBALS['CONFIG']['Language'];
        }

        foreach ($candidates as $candidate) {
            $candidate = strtolower(trim((string) $candidate));
            if (in_array($candidate, ['farsi', 'persian', 'fa', 'fa_ir', 'fa-ir'], true)) {
                return 'farsi';
            }
            if ($candidate !== '') {
                return 'english';
            }
        }
        return 'english';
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
