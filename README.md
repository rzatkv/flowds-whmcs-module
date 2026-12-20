# FlowDS WHMCS Module
Version: 1.0.12

WHMCS integration for FlowDS dedicated-server traffic management. The module connects WHMCS to the FlowDS web service (`/api/v1/`) and covers the full service lifecycle: manual provisioning, traffic usage in the client area, one-time traffic addons with a managed queue, and a live admin dashboard.

## Components

| Module | Type | Purpose |
|---|---|---|
| `flowds` | Addon | Admin dashboard, customers, services, settings, purchase reports, help |
| `flowds` | Server | Dedicated-server service lifecycle and client-area usage |
| `flowdstraffic` | Server | One-time traffic purchase addon, queued delivery |

## Features

- Admin area with six tabs, live Ajax refresh (default every 2 minutes, configurable)
- Grafana-style traffic chart with active services / purchased / used cards
- Service stays Pending until an admin fills the custom fields and clicks Create
- Customer is checked in FlowDS first and created automatically when missing
- `customer_code` is the WHMCS user id, `service_code` is the WHMCS service id
- Service period is managed in WHMCS (registration and next due dates)
- Nine admin-only product custom fields, added to a product group with one button
- Device and monitor dropdown options refreshed from the API with a button
- Suspend blocks the service in FlowDS, unsuspend unblocks it, terminate ends it
- Traffic addon is one-time and non-renewable, only for active services; its
  traffic amount is set per addon product on the addon product's Module
  Settings tab (Traffic Amount in GB) — the addon has no custom field
- Traffic purchases are queued and delivered one by one from the WHMCS cron
- Client area without Ajax: circular usage gauge, chart, purchases, usage detail
- Persian and English interface, theme-scoped CSS for admin and client templates

## Requirements

- WHMCS 8.13 or later
- PHP 7.4 or later with cURL
- A FlowDS panel with a web-service API key holding these permissions:
  `services.read`, `services.write`, `services.control`, `services.add_traffic`,
  `customers.read`, `customers.write`, `charts.read`, `purchases.read`
- WHMCS system cron running every 5 minutes

## Step-by-step guide

The same guide is available inside the module on the Help tab
(Addons → FlowDS → Help).

### Step 1 — Install the files

1) Extract the release zip at your WHMCS root, keeping the folder structure exactly as it is. 2) This installs the three modules under modules/ (the FlowDS addon module and the FlowDS and FlowDS Traffic Addon server modules) plus the hooks file includes/hooks/flowds.php. The hooks live there because some WHMCS installs ignore hooks placed inside a module folder — do not move or rename that file. 3) Upgrading from an older copy: if modules/addons/flowds/hooks.php still exists, delete it so the hooks are not registered twice.

### Step 2 — Activate the addon module and connect to FlowDS

1) In WHMCS admin go to Configuration, System Settings, Addon Modules. 2) Activate FlowDS, then click Configure. 3) Enter the API base URL (for example https://panel.example.com/api/v1/), the API key from your FlowDS panel, the admin refresh interval in minutes (default 2), and the module language (Persian or English). 4) Assign the admin roles that may open this module. 5) Save. The API key is stored in the addon module settings and is never shown in the admin panel, the client area, or logs.

### Step 3 — Check the connection and the phone field (Settings tab)

1) Open Addons, FlowDS, Settings tab. 2) The API Connection Status box must show Connected, with your base URL, API key state, refresh interval and language. If it shows Not connected, fix the base URL or API key in Step 2 first — nothing else works until this is green. 3) In the Mobile Phone Field box, choose where the customer phone number is read from when a customer is created in FlowDS: the default mobile phone field, or one of the client custom fields. The choice saves immediately.

### Step 4 — Product group and the nine service fields

1) Still on the Settings tab, in the Products box select your dedicated-server product group. Its products are listed with their custom-field state. 2) For each product click Add fields. This creates the nine admin-only fields a service needs: Server Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor and IP Addresses. 3) Repeat for every product in the group, and again whenever you create a new dedicated-server product. The badge next to each product shows whether its fields exist. The Add fields and Refresh devices/monitors buttons are enabled only for products whose Module Settings module is already FlowDS (Step 6); for any other product they stay disabled with a notice, because an admin must first select the FlowDS module in that product's Module Settings.

### Step 5 — Refresh device and monitor options

The Device and Monitor dropdowns on each service are filled from the FlowDS API. Whenever a device or monitor is added or renamed in FlowDS: 1) Open Addons, FlowDS, Settings, select the product group. 2) Click Refresh devices/monitors for the whole group to update every product at once, or use the Refresh devices/monitors button on a single product row. 3) The new options then appear in the Device and Monitor fields of that product's services. Options are refreshed by this button only, not live.

### Step 6 — Product module settings (manual setup)

For each dedicated-server product: 1) Edit the product and open its Module Settings tab. 2) Set the module to FlowDS. 3) Set automatic setup to Do not automatically setup this product. This is required: every new service must stay Pending until an admin fills in its nine fields and clicks Create (Step 9), so no service is created in FlowDS with empty or wrong values. 4) Save the product.

### Step 7 — Create the traffic addon and set its amount

1) Go to Configuration, Product Addons, Add New Addon and choose Independent Product (never Add-On Feature or a Predefined Addon — those only offer cPanel/Plesk modules, so FlowDS Traffic Addon cannot be selected there; if an addon was already created that way, delete and recreate it as Independent Product). 2) Set its type to Independent Product and its pricing/payment type to One Time. A one-time addon cannot be renewed and has no next due date. 3) Set Applicable Products to your dedicated-server products only. 4) Open the addon product's Module Settings tab, set the module to FlowDS Traffic Addon, and in the Traffic Amount (GB) field enter how much traffic one purchase of this addon adds, in gigabytes, as a positive number (decimals allowed, for example 500 or 1.5). This field is the only place the amount is set — the addon has no custom field, so do not create one. The purchased quantity multiplies this amount. 5) Set the addon activation to automatic after payment, so a paid purchase is activated at once and never waits for manual approval. 6) Save. Repeat for each traffic package you sell (for example 500 GB and 2000 GB addons), each with its own amount in its own Module Settings tab. A traffic addon can only be bought for an Active service; checkout, activation and the queue all enforce this.

### Step 8 — WHMCS cron (every 5 minutes) and the purchase queue

1) Make sure the WHMCS system cron runs every 5 minutes (Configuration, System Settings, Automation Settings shows the cron command; schedule it on the server if it is not running yet). 2) Paid traffic purchases are not sent to FlowDS at checkout: they enter a queue and the cron delivers them one by one, so the FlowDS API is never flooded. 3) On the Settings tab, the Processing Queue box shows pending, processing, done and failed counts and the last processed time. 4) To deliver waiting purchases immediately, click Process Queue in that box. 5) The Purchases tab lists every traffic purchase and whether it has been applied.

### Step 9 — Service lifecycle: Pending, Create, renew, suspend, terminate

1) When a customer orders a dedicated server, the service stays Pending (Step 6). 2) Open the service in WHMCS admin and fill in all nine fields: Server Name, Interface Type, Interface Name, Bandwidth Mbps, Monthly Traffic GB, Traffic Calc, Device, Monitor and IP Addresses. 3) Click Create. The customer is checked in FlowDS first and created automatically when missing (the phone number comes from the field chosen in Step 3); then the service is created. The customer code is the WHMCS user id and the service code is the WHMCS service id — no prefixes. 4) Renewal follows the WHMCS registration and next due dates; the traffic reset mode is chosen per product in its Module Settings (billing, Jalali monthly, or none). 5) Suspend blocks the service in FlowDS, Unsuspend unblocks it, and Terminate ends it in FlowDS.

### Step 10 — Client area and daily use

In the client area the customer sees the purchased, used and remaining traffic of their service, a usage chart, usage detail and their traffic purchases, and can buy a traffic addon for the same service (Active services only). In the admin module, the Dashboard shows overall statistics and the traffic chart, the Customers tab lists only customers present in both WHMCS and FlowDS, the Services tab likewise lists only services present in both WHMCS and FlowDS and shows usage and remaining traffic per service, and Purchases tracks every traffic purchase and its applied state. The admin tabs refresh automatically at the interval set in Step 2. Client usage detail and chart offer daily/weekly/monthly/yearly ranges and never show future dates; every admin and client table is paginated with a rows-per-page selector.

### Step 11 — Paying for the traffic addon from the wallet (client credit)

1) Enable credit: Configuration, System Settings, General Settings, Credit tab — turn the credit system on, turn Automatic Credit Use on, and Save Changes. 2) Add credit to the client: open the client, Summary tab, Manage Credits, Add Credit, enter a description and the amount, then Save Changes (or Billing, Transactions List, Add Transaction, tick Credit). The balance is available immediately. 3) WHMCS always requires at least one active payment gateway at checkout — client credit alone is not a gateway, and without one checkout stops with 'No payment gateways available so order cannot proceed'. So activate a manual gateway: Configuration, Apps & Integrations, Payments, Bank Transfer, Activate; tick Show on Order Form, set the display name (for example Wallet / Bank Transfer) and the transfer instructions, then Save Changes. If the product group restricts gateways, also allow Bank Transfer in that group's Available Payment Gateways. 4) Checkout: the client buys the traffic addon, ticks applying the credit balance to the order, selects Bank Transfer as the payment method, and completes the order. If the credit covers the full amount, no further payment is due, the invoice is paid at once and the addon activates automatically after payment (Step 7) and is delivered by the queue cron (Step 8). If the credit covers only part, the remainder is paid by bank transfer and the addon activates after an admin records that payment on the invoice (Add Payment).

### Troubleshooting

API not connected: check the base URL (it must end with /api/v1/), the API key and its permissions, then re-check the Settings tab status box. Fields missing on a product: select its product group on the Settings tab and click Add fields for that product (Step 4); if that button is disabled, the FlowDS module is not selected for the product yet — select it in the product Module Settings first (Step 6). Device or Monitor list empty: confirm the connection is green, then click Refresh devices/monitors for the group (Step 5); if it stays empty, the device or monitor does not exist in FlowDS yet. Traffic purchase not applied: check the purchase on the Purchases tab and the queue counts on the Settings tab, confirm the WHMCS cron runs every 5 minutes, and click Process Queue to deliver it now; also confirm the addon product's Module Settings Traffic Amount (GB) is filled in (Step 7) — without it the purchase cannot be queued. No payment gateways available at checkout: client credit alone is not a gateway — activate Bank Transfer and tick Show on Order Form (Step 11). Parent service not active: traffic can only be bought for an Active service, so activate or unsuspend the service first, then let the customer buy again. Client-area traffic panel not shown on the service page: the product type must be Server/VPS (or another type whose product details page shows module output), the FlowDS module must be selected in the product Module Settings, the service must exist, and after updating the module clear the WHMCS template cache (Utilities, System Cleanup, Empty Template Cache). All dates in the module follow the module language: Shamsi/Jalali in Persian (admin and client area, even when WHMCS/API dates are Gregorian), Gregorian in English.

## Defaults

- Reset mode: `billing` (configurable per product: billing, Jalali monthly, none)
- Suspend → FlowDS block, unsuspend → unblock, terminate → ended
- Traffic amount comes only from the addon product's Module Settings tab
  (Traffic Amount in GB) × quantity; the addon has no custom field

## Notes

- The API key is stored in the addon module settings and is never shown in
  the admin panel, client area, or logs.
- Deactivating the addon module keeps queue and link data intact.

Persian documentation: [README.fa.md](README.fa.md)
