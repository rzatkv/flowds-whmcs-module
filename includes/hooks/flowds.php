<?php
/**
 * FlowDS hooks — traffic queue processing and safety nets.
 *
 * This file lives in includes/hooks/ because some WHMCS installs
 * ignore hooks placed inside a module folder. Registrations only;
 * the logic lives in the addon module's Application\QueueService.
 * Every hook is scoped to FlowDS traffic addons and guarded with
 * try/catch there, so a FlowDS failure can never break WHMCS cron,
 * checkout or order automation, and nothing is output outside the
 * module's own pages.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

if (!defined('FLOWDS_HOOKS_REGISTERED')) {
    define('FLOWDS_HOOKS_REGISTERED', true);

    $flowdsAutoload = __DIR__ . '/../../modules/addons/flowds/lib/autoload.php';
    if (is_file($flowdsAutoload)) {
        require_once $flowdsAutoload;
    }

    if (function_exists('add_hook')
        && class_exists('WHMCS\\Module\\Addon\\Flowds\\Application\\QueueService')
    ) {
        /** Dedicated queue processing on every WHMCS cron run. */
        add_hook('AfterCronJob', 1, static function ($vars) {
            \WHMCS\Module\Addon\Flowds\Application\QueueService::processCron();
        });

        /** Daily reconciliation of missed traffic purchases. */
        add_hook('DailyCronJob', 1, static function ($vars) {
            \WHMCS\Module\Addon\Flowds\Application\QueueService::dailyReconcile();
        });

        /** Backup enqueue when a traffic addon is activated. */
        add_hook('AddonActivation', 1, static function ($vars) {
            \WHMCS\Module\Addon\Flowds\Application\QueueService::addonActivation($vars);
        });

        /**
         * Next due date sync: admin service edits (incl. nextduedate)
         * push the new end date to FlowDS immediately.
         */
        add_hook('ServiceEdit', 1, static function ($vars) {
            \WHMCS\Module\Addon\Flowds\Application\QueueService::serviceEdit($vars);
        });

        /** Best-effort checkout validation for traffic addons. */
        add_hook('ShoppingCartValidateCheckout', 1, static function ($vars) {
            return \WHMCS\Module\Addon\Flowds\Application\QueueService::validateCheckout($vars);
        });
    }
}
