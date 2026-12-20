<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Support;

/** Module definition presented to WHMCS. */
final class Config
{
    /** WHMCS module metadata. */
    public static function metadata()
    {        return [
            'DisplayName' => 'FlowDS Traffic Addon',
            'APIVersion' => '1.1',
            'RequiresServer' => false,
        ];
    }

    /** Per-addon-product options shown in the WHMCS addon settings. */
    public static function configOptions()
    {        // Minimal on purpose: the traffic amount normally comes from the
        // "Traffic GB" addon custom field. This single optional value is
        // only a per-addon-product fallback. Pricing must be One Time in
        // WHMCS so the addon can never renew (see file header).
        return [
            'Traffic GB (fallback)' => [
                'Type' => 'text',
                'Size' => '10',
                'Default' => '',
                'Description' => Translator::translate([], 'config_traffic_gb_description'),
            ],
        ];
    }
}
