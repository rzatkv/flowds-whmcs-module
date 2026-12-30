<?php
/**
 * FlowDS API routes — Ajax JSON actions handled by ApiController.
 * The action name arrives in the flowds_ajax request marker, exactly
 * as before; this file only names the route.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

return [
    'flowds_ajax' => 'WHMCS\\Module\\Addon\\Flowds\\Http\\Controllers\\ApiController::handle',
];
