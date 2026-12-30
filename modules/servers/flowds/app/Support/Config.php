<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

/**
 * Module definition presented to WHMCS. Connection settings (API base
 * URL + key) come from the FlowDS addon settings; this module stores no
 * credentials of its own.
 */
final class Config
{
    /** WHMCS module metadata. */
    public static function metadata()
    {        return array(
            'DisplayName'   => 'FlowDS Dedicated Server',
            'APIVersion'    => '1.1',
            'RequiresServer' => false,
        );
    }

    /** Per-product options shown in the WHMCS product settings. */
    public static function configOptions()
    {        // Connection (API base URL + key) comes from the FlowDS addon settings.
        // The only per-product choice is how FlowDS resets the traffic period;
        // WHMCS drives the period dates either way.
        return array(
            'Traffic Reset Mode' => array(
                'Type'        => 'dropdown',
                'Options'     => 'billing,jalali_monthly,none',
                'Default'     => 'billing',
                'Description' => 'How FlowDS resets monthly traffic. "billing" follows the WHMCS registration / ' .
                    'next due dates.',
            ),
        );
    }

    /** Traffic reset mode from the product config option, defaulting to billing. */
    public static function resetMode(array $params)
    {        $mode = isset($params['configoption1']) ? strtolower(trim((string) $params['configoption1'])) : '';
        return in_array($mode, array('billing', 'jalali_monthly', 'none'), true) ? $mode : 'billing';
    }
}
