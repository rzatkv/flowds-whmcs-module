<?php
/**
 * FlowDS Dedicated Server — WHMCS provisioning (server) module.
 *
 * Thin entry point: WHMCS calls the flowds_* functions below; all logic
 * lives in lib/ (namespace WHMCS\Module\Server\Flowds):
 *   lib/Application/ServiceProvisioner.php  create/suspend/unsuspend/
 *                                           terminate/renew, admin tab
 *   lib/Application/ClientAreaPresenter.php client-area template vars
 *   lib/Support/                            config, translator, API
 *                                           result/usage/date helpers
 *
 * The module connects to the FlowDS API through the shared library that
 * ships with the FlowDS addon module (../../addons/flowds/lib/,
 * namespace WHMCS\Module\Addon\Flowds), loaded via its autoload.php.
 * Connection settings (API base URL + key) come from the addon module
 * settings; this module stores no credentials of its own. If the addon
 * is not installed the module still loads and every function returns a
 * clear error string.
 *
 * Identity mapping (no prefixes):
 *   FlowDS customer_code = WHMCS userid   (tblclients.id)
 *   FlowDS service_code  = WHMCS serviceid (tblhosting.id)
 *
 * Every lifecycle function returns exactly 'success' or an error string
 * and is idempotent, because WHMCS may call it again (manual Create,
 * cron, payment automation, module queue retry).
 *
 * NOTE: ChangePackage is intentionally not defined. The FlowDS API
 * service update (PATCH) is not part of the shared-lib contract, and a
 * stub returning 'success' would make WHMCS believe a package change
 * was applied remotely.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once __DIR__ . '/lib/autoload.php';

use WHMCS\Module\Server\Flowds\Application\ClientAreaPresenter;
use WHMCS\Module\Server\Flowds\Application\ServiceProvisioner;
use WHMCS\Module\Server\Flowds\Support\Config;
use WHMCS\Module\Server\Flowds\Support\SharedLibrary;

// Shared addon library (guarded inside SharedLibrary::load()).
SharedLibrary::load();

function flowds_MetaData()
{
    return Config::metadata();
}

function flowds_ConfigOptions()
{
    return Config::configOptions();
}

function flowds_CreateAccount(array $params)
{
    return ServiceProvisioner::create($params);
}

function flowds_SuspendAccount(array $params)
{
    return ServiceProvisioner::suspend($params);
}

function flowds_UnsuspendAccount(array $params)
{
    return ServiceProvisioner::unsuspend($params);
}

function flowds_TerminateAccount(array $params)
{
    return ServiceProvisioner::terminate($params);
}

function flowds_Renew(array $params)
{
    return ServiceProvisioner::renew($params);
}

function flowds_AdminCustomButtonArray()
{
    return array(
        'Sync Usage' => 'syncusage',
    );
}

/** Admin custom button: pull usage from FlowDS and refresh the link row. */
function flowds_syncusage(array $params)
{
    return ServiceProvisioner::syncUsage($params);
}

function flowds_AdminServicesTabFields(array $params)
{
    return ServiceProvisioner::adminTabFields($params);
}

/**
 * Client area (no Ajax: everything is fetched server-side on page load;
 * ownership comes from $params only, never from request input).
 */
function flowds_ClientArea(array $params)
{
    return ClientAreaPresenter::present($params);
}
