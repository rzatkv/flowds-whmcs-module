<?php
/**
 * FlowDS Traffic Addon — WHMCS provisioning (server) module for the
 * one-time traffic product addon.
 *
 * Thin entry point: WHMCS calls the flowdstraffic_* functions below;
 * all logic lives in lib/ (namespace WHMCS\Module\Server\FlowdsTraffic):
 *   lib/Application/TrafficAddonService.php create/terminate/client area
 *   lib/Support/                            config, translator, number
 *                                           parsing, shared-lib bridge
 *
 * This module is attached to a WHMCS Product Addon (Independent Product)
 * whose pricing type MUST be set to "One Time" in WHMCS. A one-time addon
 * is not renewable and has no next due date, so WHMCS never creates a
 * renewal invoice for it; this module likewise never renews anything.
 * There are intentionally no Suspend/Unsuspend/Renew functions: granted
 * traffic cannot be suspended or renewed, and defining stubs that report
 * success without doing anything would be lying to WHMCS.
 *
 * CreateAccount enqueues the traffic grant in the shared FlowDS queue
 * (see TrafficAddonService); the actual add-traffic API call is made
 * later by the FlowDS addon module's cron queue processor.
 *
 * Shared code lives in the FlowDS addon module:
 *   ../../addons/flowds/lib/   (namespace WHMCS\Module\Addon\Flowds)
 * loaded lazily through its autoload.php, with a graceful error when
 * the addon is not installed.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

// Discovery (MetaData/ConfigOptions) is intentionally dependency-free:
// WHMCS lists provisioning modules by loading this file, so nothing here
// may touch the autoloader, language files or the database. The lib/
// autoloader is loaded lazily inside the lifecycle functions below.
function flowdstraffic_load_lib()
{
    require_once __DIR__ . '/vendor/autoload.php';
}

function flowdstraffic_MetaData()
{
    return array(
        'DisplayName' => 'FlowDS Traffic Addon',
        'APIVersion' => '1.1',
        'RequiresServer' => false,
    );
}

function flowdstraffic_ConfigOptions()
{
    return array(
        'traffic_amount' => array(
            'FriendlyName' => 'مقدار ترافیک (گیگابایت)',
            'Type' => 'text',
            'Size' => '10',
            'Default' => '',
            'Description' => 'یک عدد مثبت وارد کنید (عدد اعشاری هم مجاز است، مثلاً 500 یا 1.5). هر خرید این ' .
                'افزودنی چقدر ترافیک اضافه می‌کند، بر حسب گیگابایت؛ تعداد خرید در آن ضرب می‌شود. نوع قیمت‌گذاری ' .
                'افزودنی را یک‌باره و فعال‌سازی را خودکار پس از پرداخت بگذارید. ترافیک فقط برای سرویس فعال قابل ' .
                'خرید است.',
        ),
    );
}

/**
 * Provision a purchased traffic addon: validate, then enqueue the
 * traffic grant for the FlowDS cron queue processor.
 *
 * @return string 'success' or an error message for the admin/module queue.
 */
function flowdstraffic_CreateAccount(array $params)
{
    flowdstraffic_load_lib();
    return \WHMCS\Module\Server\FlowdsTraffic\Http\Controllers\TrafficAddonController::create($params);
}

/**
 * Terminate a traffic addon instance: cancel a not-yet-applied queue
 * row. Traffic already applied cannot be taken back.
 *
 * @return string Always 'success'; termination must not be blocked.
 */
function flowdstraffic_TerminateAccount(array $params)
{
    flowdstraffic_load_lib();
    return \WHMCS\Module\Server\FlowdsTraffic\Http\Controllers\TrafficAddonController::terminate($params);
}

/**
 * Client area output for the purchased addon: amount and whether the
 * queued traffic has been applied yet. Server-rendered, light-only
 * HTML — no Ajax, no identifiers taken from the request.
 */
function flowdstraffic_ClientArea(array $params)
{
    flowdstraffic_load_lib();
    return \WHMCS\Module\Server\FlowdsTraffic\Http\Controllers\TrafficAddonController::clientArea($params);
}
