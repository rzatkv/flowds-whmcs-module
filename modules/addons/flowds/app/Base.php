<?php
/**
 * FlowDS WHMCS module — module definition and lifecycle.
 *
 * Activation only creates the module's own mod_flowds_* tables
 * (see Models\Schema); deactivation deliberately keeps queue
 * and link data so reactivating loses nothing. No WHMCS core table
 * is altered by the lifecycle.
 */

namespace WHMCS\Module\Addon\Flowds;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Support\Version;

final class Base
{
    public static function config(): array
    {
        return [
            'name' => 'FlowDS',
            'description' => 'FlowDS traffic management integration for WHMCS: live dashboard, '
                . 'customers, services, purchase queue and product field setup.',
            'version' => Version::CURRENT,
            'author' => '<img src="../modules/addons/flowds/assets/logo.svg" alt="FlowDS" '
                . 'style="height:22px;vertical-align:middle;margin-inline-end:6px">Reza Karimi',
            'language' => 'farsi',
            'fields' => [
                'base_url' => [
                    'FriendlyName' => 'FlowDS API Base URL',
                    'Type' => 'text',
                    'Size' => '60',
                    'Default' => '',
                    'Description' => 'Base URL of your FlowDS panel web service, including /api/v1/ (for example ' .
                        'https://panel.example.com/api/v1/).',
                ],
                'api_key' => [
                    'FriendlyName' => 'FlowDS API Key',
                    'Type' => 'password',
                    'Size' => '60',
                    'Default' => '',
                    'Description' => 'Bearer API key of the FlowDS web service. Never shown in the panel.',
                ],
                'refresh_minutes' => [
                    'FriendlyName' => 'Admin Refresh Interval (minutes)',
                    'Type' => 'text',
                    'Size' => '10',
                    'Default' => '2',
                    'Description' => 'How often the admin tabs refresh themselves via Ajax.',
                ],
                'language' => [
                    'FriendlyName' => 'Module Language',
                    'Type' => 'dropdown',
                    'Options' => 'farsi,english',
                    'Default' => 'farsi',
                    'Description' => 'Language of the FlowDS admin panel and client area.',
                ],
            ],
        ];
    }

    public static function activate(): array
    {
        try {
            Queue::ensureTables();
            return [
                'status' => 'success',
                'description' => 'FlowDS module activated. Configure the API base URL and key, '
                    . 'then add the custom fields to your products from the Settings tab.',
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'description' => 'FlowDS activation failed: ' . $e->getMessage(),
            ];
        }
    }

    public static function deactivate(): array
    {
        // Queue/link data is deliberately kept so reactivating loses nothing.
        return [
            'status' => 'success',
            'description' => 'FlowDS module deactivated. Queue and link data were kept.',
        ];
    }

    public static function upgrade($vars = null): array
    {
        try {
            Queue::ensureTables();
            return ['status' => 'success', 'description' => 'FlowDS module upgraded.'];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'description' => 'FlowDS upgrade failed: ' . $e->getMessage()];
        }
    }
}
