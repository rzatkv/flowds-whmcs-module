<?php
/**
 * FlowDS addon module hooks — traffic queue processing and safety
 * nets. Registrations only; the logic lives in
 * Application\QueueService. Every hook is scoped to FlowDS traffic
 * addons and guarded with try/catch there, so a FlowDS failure can
 * never break WHMCS cron, checkout or order automation, and nothing
 * is output outside the module's own pages.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once __DIR__ . '/lib/autoload.php';

use WHMCS\Module\Addon\Flowds\Application\QueueService;

if (function_exists('add_hook')) {
    /** Dedicated queue processing on every WHMCS cron run. */
    add_hook('AfterCronJob', 1, static function ($vars) {
        QueueService::processCron();
    });

    /** Daily reconciliation of missed traffic purchases. */
    add_hook('DailyCronJob', 1, static function ($vars) {
        QueueService::dailyReconcile();
    });

    /** Backup enqueue when a traffic addon is activated. */
    add_hook('AddonActivation', 1, static function ($vars) {
        QueueService::addonActivation($vars);
    });

    /** Best-effort checkout validation for traffic addons. */
    add_hook('ShoppingCartValidateCheckout', 1, static function ($vars) {
        return QueueService::validateCheckout($vars);
    });
}
