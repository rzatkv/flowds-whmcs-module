<?php
/**
 * FlowDS web routes — admin page rendering via PageController,
 * exactly as before; this file only names the routes.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

return [
    'page' => 'WHMCS\\Module\\Addon\\Flowds\\Http\\Controllers\\PageController::output',
    'sidebar' => 'WHMCS\\Module\\Addon\\Flowds\\Http\\Controllers\\PageController::sidebar',
];
