<?php
declare(strict_types=1);

/**
 * PSR-4-style autoloader for this module's own classes.
 *
 * Maps WHMCS\Module\Server\Flowds\<...> to app/<...>.php. The shared
 * addon library is loaded separately (see Support\SharedLibrary).
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'WHMCS\\Module\\Server\\FlowdsTraffic\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = dirname(__DIR__) . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
