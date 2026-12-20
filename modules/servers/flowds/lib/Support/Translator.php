<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

/** Client-area strings in the configured module language. */
final class Translator
{
    /** Load strings in the module language setting (admin + client area). */
    public static function load(array $params)
    {
        $name = SharedLibrary::language();
        $_FLOWDSLANG = array();
        $file = dirname(__DIR__, 2) . '/lang/' . $name . '.php';
        if (!is_file($file)) {
            $file = dirname(__DIR__, 2) . '/lang/english.php';
            $name = 'english';
        }
        if (is_file($file)) {
            include $file;
        }
        return array(is_array($_FLOWDSLANG) ? $_FLOWDSLANG : array(), $name);
    }
}
