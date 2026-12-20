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

    /**
     * The one field on the addon product's Module Settings tab
     * (Configuration -> Product Addons -> edit addon -> Module Settings):
     * how much traffic one purchase of this addon adds, in gigabytes.
     * WHMCS stores it as configoption1 on the addon product
     * (tbladdons.configoption1); that is the only source of the amount.
     * The addon has no custom field. Pricing must be One Time in WHMCS so
     * the addon can never renew.
     */
    public static function configOptions()
    {        return [
            Translator::translate([], 'config_traffic_amount') => [
                'Type' => 'text',
                'Size' => '10',
                'Default' => '',
                'Description' => Translator::translate([], 'config_traffic_amount_description'),
            ],
        ];
    }
}
