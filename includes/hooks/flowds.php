<?php
/**
 * FlowDS hooks — traffic queue processing and safety nets.
 *
 * This file lives in includes/hooks/ because some WHMCS installs
 * ignore hooks placed inside a module folder. Registrations only;
 * the provider (Providers\FlowdsServiceProvider) wires the hooks
 * and the logic lives in Services\QueueService. Every hook is
 * scoped to FlowDS traffic addons and guarded with try/catch there,
 * so a FlowDS failure can never break WHMCS cron, checkout or order
 * automation, and nothing is output outside the module's own pages.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

if (!defined('FLOWDS_HOOKS_REGISTERED')) {
    define('FLOWDS_HOOKS_REGISTERED', true);

    $flowdsAutoload = __DIR__ . '/../../modules/addons/flowds/vendor/autoload.php';
    if (is_file($flowdsAutoload)) {
        require_once $flowdsAutoload;
    }

    if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Providers\\FlowdsServiceProvider')) {
        \WHMCS\Module\Addon\Flowds\Providers\FlowdsServiceProvider::register();
    }
}
