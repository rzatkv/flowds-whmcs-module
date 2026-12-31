<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

$_ADDONLANG = array(
    'module_title' => 'Dedicated Server Traffic Flow Management',

    'tab_dashboard' => 'Dashboard',
    'tab_customers' => 'Customers',
    'tab_services' => 'Services',
    'tab_settings' => 'Settings',
    'tab_purchases' => 'Purchases',
    'tab_about' => 'About Us',
    'about_title' => 'About FlowDS',
    'about_tagline' => 'Dedicated-server traffic management, connected to WHMCS',
    'about_card1_title' => 'Live Traffic Monitoring',
    'about_card1_body' => 'Dedicated-server traffic is measured exactly, byte by byte, ' .
        'with no rounding, and shown live in WHMCS.',
    'about_card2_title' => 'Always Counting',
    'about_card2_body' => 'Usage keeps accumulating safely in the database, so a gap or ' .
        'a deleted raw file never loses a customer counter.',
    'about_card3_title' => 'Full WHMCS Integration',
    'about_card3_body' => 'Dashboard, customers, services, traffic purchases, alerts and ' .
        'product setup, in Persian and English.',
    'about_foot' => 'Made for exact traffic accounting: every byte counted, every ' .
        'customer counter safe.',
    'about_credit' => 'Designed and developed with ❤️ by Reza Karimi',
    'tab_help' => 'Help',

    'card_active_services' => 'Active Services',
    'card_purchased' => 'Purchased Traffic',
    'card_used' => 'Used Traffic',
    'card_total_customers' => 'Total Customers',
    'card_total_services' => 'Total Services',
    'card_pending_queue' => 'Pending in Queue',

    'chart_title' => 'Purchased vs Used Traffic Chart',
    'chart_traffic_title' => 'Traffic Chart',
    'chart_purchases_title' => 'Traffic Purchases Chart',
    'chart_per_monitor' => 'Per monitor',
    'chart_range_label' => 'Time range',

    'col_customer' => 'Customer',
    'col_name' => 'Name',
    'col_services' => 'Services',
    'col_actions' => 'Actions',
    'col_service' => 'Service',
    'col_server' => 'Server',
    'col_status' => 'Status',
    'col_used' => 'Used',
    'col_remaining' => 'Remaining',
    'col_percent' => 'Usage Percent',
    'col_date' => 'Date',
    'col_amount' => 'Amount',
    'col_state' => 'Applied State',
    'col_product' => 'Product',

    'btn_view' => 'View',
    'btn_client_profile' => 'Client Profile',
    'btn_view_service' => 'View Service',
    'btn_add_fields' => 'Add Custom Fields',
    'btn_refresh_options' => 'Refresh Options',
    'btn_process_queue' => 'Process Queue',
    'btn_save' => 'Save',
    'btn_cancel' => 'Cancel',
    'btn_close' => 'Close',
    'btn_search' => 'Search',
    'btn_filter' => 'Filter',
    'btn_reset' => 'Reset',
    'btn_retry' => 'Retry',

    'settings_api_status' => 'API Connection Status',
    'settings_connected' => 'Connected',
    'settings_not_connected' => 'Not Connected',
    'settings_base_url' => 'API Base URL',
    'settings_refresh' => 'Refresh',
    'settings_group' => 'Product Group',
    'settings_products' => 'Products',
    'settings_queue' => 'Processing Queue',
    'settings_api_key' => 'API Key',
    'settings_select_group' => 'Select a product group',
    'settings_select_products' => 'Select products',
    'settings_refresh_interval' => 'Automatic Refresh Interval',
    'settings_queue_status' => 'Queue Status',
    'settings_phone_field' => 'Mobile Phone Field',
    'settings_phone_field_note' => 'The customer phone number is read from this field when the customer is created' .
        ' in FlowDS: the default field or one of the client custom fields.',
    'phone_field_default' => 'Default Mobile Phone Field',

    'filter_applied' => 'Applied',
    'filter_not_applied' => 'Not Applied',
    'filter_oldest' => 'Oldest First',
    'filter_newest' => 'Newest First',
    'filter_all' => 'All',
    'filter_search_placeholder' => 'Search…',

    'state_applied' => 'Applied',
    'state_pending' => 'Pending',
    'state_processing' => 'Processing',
    'state_done' => 'Done',
    'state_failed' => 'Failed',

    'status_active' => 'Active',
    'status_suspended' => 'Suspended',
    'status_terminated' => 'Terminated',
    'status_pending' => 'Pending',
    'status_cancelled' => 'Cancelled',

    'help_title' => 'Setup and Usage Guide',
    'help_install_title' => 'Step 1 — Install the files',
    'help_install_body' => '1) Extract the release zip at your WHMCS root, keeping the folder structure exactly as' .
        ' it is. 2) This installs the three modules under modules/ (the FlowDS addon module and the FlowDS and ' .
        'FlowDS Traffic Addon server modules) plus the hooks file includes/hooks/flowds.php. The hooks live there ' .
        'because some WHMCS installs ignore hooks placed inside a module folder — do not move or rename that file.' .
        ' 3) Upgrading from an older copy: if modules/addons/flowds/hooks.php still exists, delete it so the hooks' .
        ' are not registered twice.',
    'help_activation_title' => 'Step 2 — Activate the addon module and connect to FlowDS',
    'help_activation_body' => '1) In WHMCS admin go to Configuration, System Settings, Addon Modules. 2) Activate ' .
        'FlowDS, then click Configure. 3) Enter the API base URL (for example https://panel.example.com/api/v1/), ' .
        'the API key from your FlowDS panel, the admin refresh interval in minutes (default 2), and the module ' .
        'language (Persian or English). 4) Assign the admin roles that may open this module. 5) Save. The API key ' .
        'is stored in the addon module settings and is never shown in the admin panel, the client area, or logs.',
    'help_settings_check_title' => 'Step 3 — Check the connection and the phone field (Settings tab)',
    'help_settings_check_body' => '1) Open Addons, FlowDS, Settings tab. 2) The API Connection Status box must ' .
        'show Connected, with your base URL, API key state, refresh interval and language. If it shows Not ' .
        'connected, fix the base URL or API key in Step 2 first — nothing else works until this is green. 3) In ' .
        'the Mobile Phone Field box, choose where the customer phone number is read from when a customer is ' .
        'created in FlowDS: the default mobile phone field, or one of the client custom fields. The choice saves ' .
        'immediately.',
    'help_fields_title' => 'Step 4 — Product group and the nine service fields',
    'help_fields_body' => '1) Still on the Settings tab, in the Products box select your dedicated-server product ' .
        'group. Its products are listed with their custom-field state. 2) For each product click Add fields. This ' .
        'creates the nine admin-only fields a service needs: Server Name, Interface Type, Interface Name, ' .
        'Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor and IP Addresses. 3) Repeat for every ' .
        'product in the group, and again whenever you create a new dedicated-server product. The badge next to ' .
        'each product shows whether its fields exist. The Add fields and Refresh devices/monitors buttons are ' .
        'enabled only for products whose Module Settings module is already FlowDS (Step 6); for any other product ' .
        'they stay disabled with a notice, because an admin must first select the FlowDS module in that product\'s' .
        ' Module Settings.',
    'help_refresh_title' => 'Step 5 — Refresh device and monitor options',
    'help_refresh_body' => 'The Device and Monitor dropdowns on each service are filled from the FlowDS API. ' .
        'Whenever a device or monitor is added or renamed in FlowDS: 1) Open Addons, FlowDS, Settings, select the ' .
        'product group. 2) Click Refresh devices/monitors for the whole group to update every product at once, or ' .
        'use the Refresh devices/monitors button on a single product row. 3) The new options then appear in the ' .
        'Device and Monitor fields of that product\'s services. Options are refreshed by this button only, not live.',
    'help_product_module_title' => 'Step 6 — Product module settings (manual setup)',
    'help_product_module_body' => 'For each dedicated-server product: 1) Edit the product and open its Module ' .
        'Settings tab. 2) Set the module to FlowDS. 3) Set automatic setup to Do not automatically setup this ' .
        'product. This is required: every new service must stay Pending until an admin fills in its nine fields ' .
        'and clicks Create (Step 9), so no service is created in FlowDS with empty or wrong values. 4) Save the ' .
        'product.',
    'help_traffic_addon_title' => 'Step 7 — Create the traffic addon and set its amount',
    'help_traffic_addon_body' => '1) Go to Configuration, Product Addons and create a new addon. 2) Set its type ' .
        'to Independent Product and its pricing/payment type to One Time. A one-time addon cannot be renewed and ' .
        'has no next due date. 3) Set Applicable Products to your dedicated-server products only. 4) Open the ' .
        'addon product\'s Module Settings tab, set the module to FlowDS Traffic Addon, and in the Traffic Amount ' .
        '(GB) field enter how much traffic one purchase of this addon adds, in gigabytes, as a positive number ' .
        '(decimals allowed, for example 500 or 1.5). This field is the only place the amount is set — the addon ' .
        'has no custom field, so do not create one. The purchased quantity multiplies this amount. 5) Set the ' .
        'addon activation to automatic after payment, so a paid purchase is activated at once and never waits for ' .
        'manual approval. 6) Save. Repeat for each traffic package you sell (for example 500 GB and 2 TB addons — ' .
        'enter 2000 for the 2 TB one, amounts are always entered in GB; displayed values auto-scale, so 3000 GB ' .
        'shows as 3 TB), each with its own amount in its own Module Settings tab. A traffic addon can only be ' .
        'bought for an Active service; checkout, activation and the queue all enforce this. 7) Every traffic ' .
        'purchase carries a stable idempotency key tied to its WHMCS addon order, and the same key is sent on ' .
        'every delivery attempt: if a request times out after FlowDS already applied the traffic, the retry is ' .
        'recognised as the same purchase and the traffic is never added twice.',
    'help_cron_title' => 'Step 8 — WHMCS cron (every 5 minutes) and the purchase queue',
    'help_cron_body' => '1) Make sure the WHMCS system cron runs every 5 minutes (Configuration, System Settings, ' .
        'Automation Settings shows the cron command; schedule it on the server if it is not running yet). 2) Paid ' .
        'traffic purchases are not sent to FlowDS at checkout: they enter a queue and the cron delivers them one ' .
        'by one, so the FlowDS API is never flooded. 3) On the Settings tab, the Processing Queue box shows ' .
        'pending, processing, done and failed counts and the last processed time. 4) To deliver waiting purchases ' .
        'immediately, click Process Queue in that box. 5) The Purchases tab lists every traffic purchase and ' .
        'whether it has been applied.',
    'help_lifecycle_title' => 'Step 9 — Service lifecycle: Pending, Create, renew, suspend, terminate',
    'help_lifecycle_body' => '1) When a customer orders a dedicated server, the service stays Pending (Step 6). 2)' .
        ' Open the service in WHMCS admin and fill in all nine fields: Server Name, Interface Type, Interface ' .
        'Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor and IP Addresses. 3) Click ' .
        'Create. The customer is checked in FlowDS first and created automatically when missing (the phone number ' .
        'comes from the field chosen in Step 3); then the service is created. The customer code is the WHMCS user ' .
        'id and the service code is the WHMCS service id — no prefixes. 4) Renewal follows the WHMCS registration ' .
        'and next due dates; the traffic reset mode is chosen per product in its Module Settings (billing, Jalali ' .
        'monthly, or none). 5) Suspend blocks the service in FlowDS, Unsuspend unblocks it, and Terminate ends it ' .
        'in FlowDS.',
    'help_client_title' => 'Step 10 — Client area and daily use',
    'help_client_body' => 'In the client area the customer sees the purchased, used and remaining traffic of their' .
        ' service, a usage chart and their traffic purchases, and can buy a traffic addon for the same service ' .
        '(Active services only). In the admin module, the Dashboard shows overall statistics and the traffic ' .
        'chart, the Customers tab lists only customers present in both WHMCS and FlowDS, the Services tab likewise' .
        ' lists only services present in both WHMCS and FlowDS and shows usage and remaining traffic per service, ' .
        'and Purchases tracks every traffic purchase and its applied state. The admin tabs refresh automatically ' .
        'at the interval set in Step 2. When an admin edits a service next due date (nextduedate) in WHMCS, the ' .
        'period end date (ends_at) in FlowDS is corrected at the same moment so both sides always agree; the sync ' .
        'is automatic and a FlowDS failure is only written to the WHMCS activity log, never breaking the service ' .
        'save.',
    'help_calc_title' => 'How traffic is calculated',
    'help_calc_body' => 'Counting is based on raw bytes and is never rounded: every byte the device reports is added '
        . 'exactly as-is. Units are decimal and shown with the number before the unit, for example 100 GB '
        . 'and 3 TB, where 1000 GB equals 1 TB. A service\'s total allowance is its monthly quota plus any '
        . 'purchased traffic addon amount. Remaining traffic is the total allowance minus the used traffic. '
        . 'All counting and calculation happens inside FlowDS; this module only displays the numbers FlowDS '
        . 'reports and never recalculates or rounds them.',
    'help_troubleshooting_title' => 'Troubleshooting',
    'help_troubleshooting_body' => 'API not connected: check the base URL (it must end with /api/v1/), the API key' .
        ' and its permissions, then re-check the Settings tab status box. Fields missing on a product: select its ' .
        'product group on the Settings tab and click Add fields for that product (Step 4); if that button is ' .
        'disabled, the FlowDS module is not selected for the product yet — select it in the product Module ' .
        'Settings first (Step 6). Device or Monitor list empty: confirm the connection is green, then click ' .
        'Refresh devices/monitors for the group (Step 5); if it stays empty, the device or monitor does not exist ' .
        'in FlowDS yet. Traffic purchase not applied: check the purchase on the Purchases tab and the queue counts' .
        ' on the Settings tab, confirm the WHMCS cron runs every 5 minutes, and click Process Queue to deliver it ' .
        'now; also confirm the addon product\'s Module Settings Traffic Amount (GB) is filled in (Step 7) — ' .
        'without it the purchase cannot be queued. Parent service not active: traffic can only be bought for an ' .
        'Active service, so activate or unsuspend the service first, then let the customer buy again.',

    'msg_error' => 'An error occurred. Please try again.',
    'msg_success' => 'The operation completed successfully.',
    'msg_api_error' => 'The FlowDS response is invalid.',
    'msg_api_unreachable' => 'Could not connect to FlowDS. Check the base URL and API key.',
    'msg_no_products' => 'No products were found for this group.',
    'msg_fields_added' => 'Custom fields were added successfully.',
    'fields_exist' => 'Fields added',
    'fields_missing' => 'No fields yet',
    'msg_fields_exist' => 'Custom fields for this product already exist.',
    'msg_options_refreshed' => 'Options were refreshed successfully.',
    'msg_options_empty' => 'Warning: the API returned no devices or no monitors, so that dropdown stays empty. ' .
        'Check the API key permissions (devices/monitors read) and that devices/monitors exist in FlowDS.',
    'msg_invalid_token' => 'Invalid security token. Reload the module page and try again.',
    'msg_queue_processed' => 'The queue was processed successfully.',
    'msg_settings_saved' => 'Settings were saved successfully.',
    'msg_module_not_selected' => 'The FlowDS module is not selected for this product yet; an admin must first ' .
        'select the FlowDS module in the product Module Settings.',
    'msg_phone_field_saved' => 'The phone field selection was saved.',
    'msg_invalid_request' => 'The request is invalid.',
    'msg_permission_denied' => 'You do not have permission to perform this action.',
    'msg_loading_error' => 'Failed to load the data.',

    'btn_save' => 'Save',
    'unit_b' => 'B',
    'unit_kb' => 'KB',
    'unit_mb' => 'MB',
    'unit_gb' => 'GB',
    'unit_tb' => 'TB',
    'unit_pb' => 'PB',
    'loading' => 'Loading…',
    'no_data' => 'There is no data to display.',
    'last_refresh' => 'Last Refresh',
    'refresh_every' => 'Automatically refreshes every',
    'minutes' => 'minutes',
    'pager_prev' => 'Previous',
    'pager_next' => 'Next',
    'pager_per_page' => 'Rows per page',
    'pager_all' => 'All',
    'pager_showing' => 'Showing {from}–{to} of {total}',
    'total' => 'Total',

    'export_excel' => 'Export to Excel',
    'export_pdf' => 'Export to PDF',
    'filter_date_from' => 'From date',
    'filter_date_to' => 'To date',
    'calendar_month' => 'Month',
    'calendar_year' => 'Year',
    'filter_customer' => 'Customer',
    'filter_service' => 'Service',
    'filter_all_customers' => 'All customers',
    'filter_all_services' => 'All services',
    'filter_apply' => 'Apply filter',
    'filter_clear' => 'Clear',
    'col_email' => 'Customer email',
    'col_price' => 'Price',
    'col_purchase_datetime' => 'Traffic purchase date and time',
    'col_traffic_amount' => 'Purchased traffic amount',
    'report_title' => 'Traffic Purchase Report',
    'report_generated' => 'Report generation date',
    'report_period' => 'Report period',
    'report_total_rows' => 'Number of purchases',
    'report_total_traffic' => 'Total purchased traffic',
    'report_total_amount' => 'Total amount',
    'help_purchases_title' => 'Purchases tab: filters and Excel/PDF export',
    'help_purchases_body' => 'On the Purchases tab you can filter traffic purchases by a Jalali start and end date ' .
        'and by customer and service using the dropdown lists. In the Jalali calendar, month and year are dropdowns so you can jump between months and years quickly. Apply the filter to narrow the list, or clear it to ' .
        'show everything again. The Excel and PDF exports contain the customer name and email, the service, the ' .
        'traffic purchase date and time, the purchased traffic amount and the price. The export follows the filters ' .
        'you have selected and the current module language. Persian and Arabic exports are right-to-left with a ' .
        'Persian font; all other languages are left-to-right.',
    'help_language_title' => 'Language and display direction',
    'help_language_body' => 'There is no language setting inside the module. In the admin area the language comes ' .
        'from the WHMCS admin language, and in the client area it comes from the client\'s language. Translations ' .
        'for all WHMCS languages are shipped as files in the module lang/ folder. Persian, Arabic and Hebrew are ' .
        'shown right-to-left; the other languages are left-to-right. Excel and PDF exports follow the current ' .
        'language.',
    'page_title' => 'FlowDS Management',
    'filter_sort' => 'Sort',
    'col_id' => 'ID',
    'language_name' => 'English',
    'settings_language' => 'Module Language',
    'btn_view_services' => 'View Services',
    'report_customer_services' => 'Customer Active Services',
    'filter_all_statuses' => 'All Statuses',
    'filter_all_devices' => 'All Devices',
    'col_service_code' => 'Service Code',
    'help_latest_title' => 'Dashboard, search and the customer services popup',
    'help_latest_body' => 'The Dashboard shows active services, purchased and used traffic cards and two charts side by side on large screens (stacked on mobile): the traffic usage chart and the traffic purchases chart. The purchases chart offers ranges from 30 minutes to 2 years; the usage chart offers the ranges the FlowDS API supports (1 day, 1 week, current Jalali month, 1 month). Search on the Customers and Services tabs matches every table field, with Persian and English digits treated the same. On the Customers tab the View Services button opens a popup listing that customer\'s active services with search, status and device filters (device and monitor names, never ids), pagination with a rows-per-page selector, and Excel and PDF export of the filtered rows. Amounts show the WHMCS currency suffix of each service (for example 10,000 تومان) on the Purchases tab, in the popup and in both exports, in every language. The Purchases date picker has a seasonal Japanese scenery background that changes with the Jalali season, and its calendar and dropdowns open only when the field itself is clicked. Client Profile and View Service buttons open in a new browser tab.',
);
