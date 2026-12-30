<?php
declare(strict_types=1);

/**
 * FlowDS server module controller — WHMCS entry actions delegate
 * here, then to the Services layer. Pure pass-through: same calls,
 * same return values as before.
 */

namespace WHMCS\Module\Server\Flowds\Http\Controllers;

use WHMCS\Module\Server\Flowds\Services\ClientAreaPresenter;
use WHMCS\Module\Server\Flowds\Services\ServiceProvisioner;

final class ServiceController
{
    public static function create(array $params)
    {
        return ServiceProvisioner::create($params);
    }

    public static function suspend(array $params)
    {
        return ServiceProvisioner::suspend($params);
    }

    public static function unsuspend(array $params)
    {
        return ServiceProvisioner::unsuspend($params);
    }

    public static function terminate(array $params)
    {
        return ServiceProvisioner::terminate($params);
    }

    public static function renew(array $params)
    {
        return ServiceProvisioner::renew($params);
    }

    public static function syncUsage(array $params)
    {
        return ServiceProvisioner::syncUsage($params);
    }

    public static function adminTabFields(array $params)
    {
        return ServiceProvisioner::adminTabFields($params);
    }

    public static function clientArea(array $params)
    {
        return ClientAreaPresenter::present($params);
    }
}
