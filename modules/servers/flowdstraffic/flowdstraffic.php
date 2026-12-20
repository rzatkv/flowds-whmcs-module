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

require_once __DIR__ . '/lib/autoload.php';

use WHMCS\Module\Server\FlowdsTraffic\Application\TrafficAddonService;
use WHMCS\Module\Server\FlowdsTraffic\Support\Config;

function flowdstraffic_MetaData()
{
    return Config::metadata();
}

function flowdstraffic_ConfigOptions()
{
    return Config::configOptions();
}

/**
 * Provision a purchased traffic addon: validate, then enqueue the
 * traffic grant for the FlowDS cron queue processor.
 *
 * @return string 'success' or an error message for the admin/module queue.
 */
function flowdstraffic_CreateAccount(array $params)
{
    return TrafficAddonService::create($params);
}

/**
 * Terminate a traffic addon instance: cancel a not-yet-applied queue
 * row. Traffic already applied cannot be taken back.
 *
 * @return string Always 'success'; termination must not be blocked.
 */
function flowdstraffic_TerminateAccount(array $params)
{
    return TrafficAddonService::terminate($params);
}

/**
 * Client area output for the purchased addon: amount and whether the
 * queued traffic has been applied yet. Server-rendered, light-only
 * HTML — no Ajax, no identifiers taken from the request.
 */
function flowdstraffic_ClientArea(array $params)
{
    return TrafficAddonService::clientArea($params);
}
