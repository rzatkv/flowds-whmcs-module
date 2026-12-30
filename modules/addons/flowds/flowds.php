<?php
/**
 * FlowDS — WHMCS addon module (admin area).
 *
 * Thin WHMCS entry point only: the module definition and lifecycle
 * live in Base, request routing in Http\Router (Ajax JSON via
 * Http\Controllers\ApiController, the admin page via Http\Controllers\PageController).
 * Function names, signatures and return shapes are the WHMCS addon
 * contract and stay exactly as WHMCS expects them.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once __DIR__ . '/vendor/autoload.php';

use WHMCS\Module\Addon\Flowds\Base;
use WHMCS\Module\Addon\Flowds\Http\Router;

function flowds_config()
{
    return Base::config();
}

function flowds_activate()
{
    return Base::activate();
}

function flowds_deactivate()
{
    return Base::deactivate();
}

function flowds_upgrade($vars = null)
{
    return Base::upgrade($vars);
}

function flowds_output($vars)
{
    Router::output($vars);
}

function flowds_sidebar($vars)
{
    // No sidebar output: the module tabs live inside the module page.
    // Returning markup here leaked/clipped into the WHMCS admin sidebar.
    return '';
}
