<?php
declare(strict_types=1);

/**
 * FlowDS traffic addon controller — WHMCS entry actions delegate
 * here, then to the Services layer. Pure pass-through: same calls,
 * same return values as before.
 */

namespace WHMCS\Module\Server\FlowdsTraffic\Http\Controllers;

use WHMCS\Module\Server\FlowdsTraffic\Services\TrafficAddonService;

final class TrafficAddonController
{
    public static function create(array $params)
    {
        return TrafficAddonService::create($params);
    }

    public static function terminate(array $params)
    {
        return TrafficAddonService::terminate($params);
    }

    public static function clientArea(array $params)
    {
        return TrafficAddonService::clientArea($params);
    }
}
