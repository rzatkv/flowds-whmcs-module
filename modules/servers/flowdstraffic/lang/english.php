<?php
/**
 * FlowDS Traffic Addon — English language strings.
 *
 * Loaded manually by flowdstraffic.php (server modules have no automatic
 * language loading in WHMCS). Keys must stay identical to lang/farsi.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_FLOWDSTRAFFICLANG = [
    'display_name' => 'FlowDS Traffic Addon',
    'description' => 'One-time traffic purchase for an active FlowDS service. The purchased traffic is queued and ' .
        'applied by the FlowDS cron queue; it is never applied directly at checkout.',

    'config_traffic_amount' => 'Traffic Amount (GB)',
    'config_traffic_amount_description' => 'Enter a positive number (decimals allowed, for example 500 or 1.5). ' .
        'How much traffic one purchase of this addon adds, in gigabytes; the purchased quantity multiplies it. Set' .
        ' this addon\'s pricing type to One Time and its activation to automatic after payment: a one-time addon ' .
        'is not renewable, has no next due date, and this module never renews it. Traffic can only be bought for ' .
        'an Active service.',

    'error_addon_not_found' => 'FlowDS traffic addon instance could not be found.',
    'error_parent_not_found' => 'The parent service for this traffic addon could not be found.',
    'error_parent_not_active' => 'Traffic can only be purchased for an active service. The parent service is not ' .
        'active.',
    'error_user_not_found' => 'The owner of this traffic addon could not be determined.',
    'error_invalid_traffic_amount' => 'The traffic amount for this addon is not set. Open the addon product, go to' .
        ' its Module Settings tab, enter the Traffic Amount (GB), save, and try again.',
    'error_invalid_quantity' => 'The quantity of this traffic addon is not a positive number.',
    'error_enqueue_failed' => 'The traffic purchase could not be queued. Please check the FlowDS addon module ' .
        'settings and try again.',
    'error_generic' => 'The traffic purchase could not be processed.',

    'client_title' => 'Purchased traffic',
    'client_amount' => 'Traffic amount',
    'client_gigabytes' => 'GB',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'client_status' => 'Status',
    'client_status_queued' => 'Queued — will be applied shortly',
    'client_status_processing' => 'Being applied',
    'client_status_applied' => 'Applied to your service',
    'client_status_failed' => 'Application failed — please contact support',
    'client_status_cancelled' => 'Cancelled',
    'client_status_unknown' => 'Pending confirmation',
    'client_no_record' => 'No traffic application record was found for this purchase yet.',
    'client_note' => 'This is a one-time traffic purchase. It does not renew automatically; buy a new traffic ' .
        'addon whenever you need more traffic.',

    'cart_error_parent_not_active' => 'Traffic addons can only be purchased for an active service.',
    'terminate_cancelled_note' => 'Cancelled by traffic addon termination before the traffic was applied.',
];
