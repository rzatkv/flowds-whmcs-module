<?php
/**
 * FlowDS service provider — registers the module's WHMCS hooks.
 *
 * Laravel-style provider: register() wires every hook exactly as
 * before (same hook names, priorities and callbacks into
 * Services\QueueService). Called once from includes/hooks/flowds.php.
 */

namespace WHMCS\Module\Addon\Flowds\Providers;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Services\QueueService;

final class FlowdsServiceProvider
{
    /** Register all FlowDS hooks with WHMCS. */
    public static function register(): void
    {
        if (!function_exists('add_hook')
            || !class_exists('WHMCS\\Module\\Addon\\Flowds\\Services\\QueueService')
        ) {
            return;
        }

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

        /**
         * Next due date sync: admin service edits (incl. nextduedate)
         * push the new end date to FlowDS immediately.
         */
        add_hook('ServiceEdit', 1, static function ($vars) {
            QueueService::serviceEdit($vars);
        });

        /** Best-effort checkout validation for traffic addons. */
        add_hook('ShoppingCartValidateCheckout', 1, static function ($vars) {
            return QueueService::validateCheckout($vars);
        });
    }
}
