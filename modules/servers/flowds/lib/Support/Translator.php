<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

/** Client-area language strings (farsi / english, fallback english). */
final class Translator
{
    /** Load client-area language strings; whitelist farsi/english, fallback english. */
    public static function load(array $params)
    {        $candidates = array();
        if (!empty($params['clientsdetails']['language'])) {
            $candidates[] = $params['clientsdetails']['language'];
        }
        if (!empty($_SESSION['Language'])) {
            $candidates[] = $_SESSION['Language'];
        }
        $name = 'english';
        foreach ($candidates as $candidate) {
            $candidate = strtolower(trim((string) $candidate));
            if (in_array($candidate, array('farsi', 'fa', 'persian', 'fa_ir', 'fa-ir'), true)) {
                $name = 'farsi';
                break;
            }
            if (in_array($candidate, array('english', 'en', 'en_us', 'en-us', 'en_gb'), true)) {
                $name = 'english';
                break;
            }
        }
        $_FLOWDSLANG = array();
        $file = dirname(__DIR__, 2) . '/lang/' . $name . '.php';
        if (!is_file($file)) {
            $file = __DIR__ . '/lang/english.php';
            $name = 'english';
        }
        if (is_file($file)) {
            include $file;
        }
        return array(is_array($_FLOWDSLANG) ? $_FLOWDSLANG : array(), $name);
    }
}
