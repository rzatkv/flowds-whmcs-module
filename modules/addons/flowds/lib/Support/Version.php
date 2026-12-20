<?php
/**
 * FlowDS WHMCS module — single source of the module version.
 * Bump this with every release; the addon config, admin header and
 * help all read it from here so they never disagree with the release.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

final class Version
{
    public const CURRENT = '1.0.11';
}
