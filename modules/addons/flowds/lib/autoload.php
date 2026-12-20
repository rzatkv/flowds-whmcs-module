<?php
/**
 * FlowDS WHMCS module — class autoloader.
 *
 * Maps WHMCS\Module\Addon\Flowds\... to lib/ subdirectories
 * (PSR-4 style): Http/, Application/, Repository/, Support/, View/
 * and Base.php at the lib/ root. The server modules include this
 * file via ../../addons/flowds/lib/autoload.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'WHMCS\\Module\\Addon\\Flowds\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});
