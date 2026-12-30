<?php
/**
 * FlowDS WHMCS module — class autoloader shim.
 *
 * The real PSR-4 autoloader is the Composer-generated
 * vendor/autoload.php (see composer.json). This shim stays so the
 * server modules' existing include path keeps working.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once dirname(__DIR__) . '/vendor/autoload.php';
