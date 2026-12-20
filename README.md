# FlowDS WHMCS Module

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
- Traffic addon is one-time and non-renewable, only for active services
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

## Installation

1. Extract the release zip at your WHMCS root, keeping the structure.
   This installs all three modules (`modules/`) plus the hooks file
   (`includes/hooks/flowds.php`) — hooks live there because some WHMCS
   installs ignore hooks inside a module folder. Upgrading from an older
   copy: delete `modules/addons/flowds/hooks.php` if it still exists.
2. In WHMCS admin go to Configuration → System Settings → Addon Modules,
   activate **FlowDS**, then Configure: enter the API base URL
   (for example `https://panel.example.com/api/v1/`), the API key, the admin
   refresh interval in minutes, and the language. Assign admin roles and save.
3. Open Addons → FlowDS → Settings. Confirm the API connection status,
   select your dedicated-server product group, and use **Add fields** on each
   product. Use **Refresh devices / monitors** whenever devices change in FlowDS.
4. Edit each dedicated-server product: Module Settings → module **FlowDS**,
   and set automatic setup to **Do not automatically setup this product**.
5. Create the traffic addon under Product Addons: type **Independent Product**,
   payment type **One Time**, module **FlowDS Traffic Addon**, applicable
   products set to your dedicated-server products. Then open Addons → FlowDS →
   Settings → **Traffic Addons** and set the **Traffic Amount (GB)** for the
   addon; quantity multiplies it. Saving the amount also switches the addon to
   automatic activation on payment, so purchases are never left pending. A
   traffic addon can only be bought for an **Active** service.

## Defaults

- Reset mode: `billing` (configurable per product: billing, Jalali monthly, none)
- Suspend → FlowDS block, unsuspend → unblock, terminate → ended
- Traffic amount comes from Addons → FlowDS → Settings → Traffic Addons (GB) × quantity; the legacy addon custom field `Traffic GB` is still read as a fallback

## Notes

- The API key is stored in the addon module settings and is never shown in
  the admin panel, client area, or logs.
- Deactivating the addon module keeps queue and link data intact.

Persian documentation: [README.fa.md](README.fa.md)
