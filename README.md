# VirtFusion Direct Provisioning Mod for Blesta

A VirtFusion provisioning module for Blesta 6 with extended server management, network controls, an interface firewall UI and one-time Traffic Block products.

This module uses its own directory (`virtfusion_direct_provisioning_mod`) and module row/package identity, so it can be installed next to the official VirtFusion module. Provision new services from one module only.

> **Unofficial module.** This is a community-maintained module by Homura Network, based on the original VirtFusion Direct Provisioning module for Blesta. It is not affiliated with or endorsed by VirtFusion or Blesta.

## Features

- Create, suspend, unsuspend and cancel VirtFusion 8 servers through the Blesta service lifecycle.
- Configurable resources (CPU, memory, disk, traffic, IPv4, network speed, profiles) through Blesta Configurable Options.
- Service upgrades/downgrades through Blesta's normal change-service flow, including disk growth without forced reboots.
- Asynchronous OS installation and reinstallation with owner SSH key import, build progress polling over authenticated JSON.
- Network management for IPv4 addresses and IPv6 enablement (staff), displaying real IPv6 addresses with prefix.
- Optional one-time Traffic Block products, integrated with the Service Extras plugin.
- Staff and client firewall tabs with a shared execution-ordered rule table, inline rule management and owner access control.
- Optional VNC console popup from the Manage page.
- Client portal support for the classic Bootstrap 4 theme and Blesta 6.1 Meridian (Bootstrap 5) with view directory fallback.

## Requirements

- Blesta 6.0.x
- PHP 8.2–8.4
- VirtFusion 8.0.1 or later (VirtFusion 8.0.1 fixes native IPv6 network filtering; regenerate filters on native v2 hypervisors after updating from 8.0.0)
- A VirtFusion Global API token

## Installation

1. Copy the module to:

   ```text
   /path/to/blesta/components/modules/virtfusion_direct_provisioning_mod/
   ```

2. In Blesta, open **Settings > Modules > Available**.
3. Install **VirtFusion Direct Provisioning Mod**.
4. Add a server (module row) and create packages as described below.

Download a Release archive and copy its module files so they sit directly inside `components/modules/virtfusion_direct_provisioning_mod/` (do not keep the versioned folder from a GitHub source ZIP as an extra directory level). Do not rename the module directory.

For upgrades, back up the database and module directory, replace the complete module folder and run **Upgrade** in Blesta. Existing rows, packages, services and option IDs are preserved.

The Blesta module version in `config.json` uses SemVer and matches the GitHub release tag (`1.0.0` / `v1.0.0`). Later releases follow `v1.0.1` for fixes, `v1.1.0` for features and `v2.0.0` for breaking changes. Earlier mod releases used date-based versions (`2026.x`).

## Module setup

Add a server with the following settings:

| Setting | Description |
| --- | --- |
| Name | Internal name for this VirtFusion installation. |
| Hostname | VirtFusion hostname without scheme, e.g. `vf.example.com`. |
| API Token | VirtFusion Global API token. |
| Admin Server URL Template | Optional admin-only server link. Default: `https://{hostname}/admin/servers/{server_id}`. |
| Log validation fields | Optional per-row HTTP 422 diagnostics. |
| Allow insecure TLS certificates | Disables TLS verification. Use only for trusted self-signed installations. |

Saving a server validates the API connection.

## Package setup

Create a Blesta package with this module and select the **Server Group** and **Server** rows. The module adds these Module Options:

| Module Option | Applies to | Value |
| --- | --- | --- |
| Product Type | All | `VirtFusion Server` or `Traffic Block`. |
| Hypervisor Group ID | Server | Default VirtFusion hypervisor group ID. |
| Default IPv4 | Server | IPv4 addresses included by default. |
| Package ID | Server | VirtFusion package ID used to create the server. |
| CPU Throttle (%) | Server | Optional CPU throttle from 0 to 99 applied when the server is created. Blank leaves throttling to VirtFusion; explicit `0` removes an existing throttle. |
| Block Size (GB or GiB) | Traffic Block | Default capacity for the Traffic Block product. |

Port speed and resource sizes are configured as Blesta **Configurable Options**, not Module Options. New services are created unbuilt; customers or staff install an operating system from the Manage page.

### Configurable Options

The Configurable Option **Name** must match one of the names below; the customer-facing label can be changed or translated.

Module controls:

| Name | Type | Use |
| --- | --- | --- |
| `networkSpeed` | Quantity or Dropdown | Create only. Combined inbound/outbound speed (`100 Mbps`, `1 Gbps`, ...). |
| `additionalIpv4` | Quantity | Adds IPv4 addresses to the module Default IPv4 quantity. |
| `additionalTraffic` | Quantity or Dropdown | Adds traffic units to the package's base allowance. |
| `addon_traffic` | Quantity or Dropdown | Traffic Block capacity; overrides `traffic` and the package Block Size. |

Create Server API options:

| Name | Use |
| --- | --- |
| `hypervisorId` | Overrides the module Hypervisor Group ID. |
| `ipv4` | Absolute IPv4 quantity (takes precedence over `additionalIpv4`). |
| `storage` | Primary disk capacity in GB. |
| `traffic` | Absolute traffic allowance in panel units (`0` = unlimited). |
| `memory` | Memory in MB. |
| `cpuCores` | CPU cores. |
| `networkSpeedInbound` / `networkSpeedOutbound` | Inbound/outbound speed; overridden by `networkSpeed`. |
| `storageProfile` / `networkProfile` | Profile IDs. |
| `firewallRulesets` | Comma-separated firewall ruleset IDs. |
| `hypervisorAssetGroups` | Comma-separated hypervisor asset group IDs. |
| `additionalStorage1Enable` / `additionalStorage1Profile` / `additionalStorage1Capacity` | First additional disk. |
| `additionalStorage2Enable` / `additionalStorage2Profile` / `additionalStorage2Capacity` | Second additional disk. |

Legacy option names from the official module are resolved in memory: `additional_num_ips` → `additionalIpv4`, `additional_bandwidth` → `additionalTraffic`, `dynamic_hypervisor_group_id` → `hypervisorId`.

Legacy Configurable Options `backupPlanId` and `cpuThrottle` are ignored and hidden on service forms. VirtFusion 8.0.0 deprecated the legacy backup-plan endpoint (`PUT /servers/{serverId}/backups/plan/{planId}`) in favour of Backup Manager; configure backups in VirtFusion Backup Manager instead. CPU throttle is an administrator-only package Module Option and is no longer a purchasable or client-managed option. Existing Blesta packages may still have paid Configurable Options with these names: review and disable or remove them so customers are not billed for features the module no longer provisions.

Create-only options are `networkSpeed`, `networkSpeedInbound`, `networkSpeedOutbound`, `storageProfile`, `networkProfile`, `firewallRulesets`, `hypervisorAssetGroups` and the `additionalStorage*` placement, profile and capacity options. They are hidden during service edits.

Disk capacity can only grow: a `storage` downgrade is rejected, and an accepted grow is applied by VirtFusion at the next power change without a forced reboot. The package CPU throttle is applied right after server creation; if that request fails, the server ID is kept, the service is still provisioned, and the staff Manage page offers **Retry configuration** instead of creating another server. Clients do not see throttle values or retry controls, and temporary per-server adjustments remain in VirtFusion.

## Service management

The client and staff Manage pages show server state, package, CPU/memory/disk, traffic usage and reset date, IPv4/IPv6 addresses, pending tasks and build progress. Available actions include boot, restart, shutdown, power off, password reset, VNC console, OS install/reinstall, IP management, firewall, server tasks and opening the server in VirtFusion.

- **OS install / reinstall**: select a VirtFusion template, optionally set hostname and SSH keys; build progress is polled over authenticated JSON.
- **IPv4**: staff can add/remove addresses and choose the primary address; customer quantity changes stay within purchased limits.
- **IPv6**: follows host capability and server state. When the host offers IPv6 and the server has none, staff can enable it with `POST /servers/{id}/interfaces/primary/ipv6`. There is no disable action in this module. Enabled IPv6 stays enabled on reinstall. The network card displays actual IPv6 addresses with prefix (e.g. `2a0c:9a40:9b00:2d::a/112`).
- **Traffic Blocks**: show capacity, usage and reconcile actions for interrupted purchases.
- **VNC**: enabled only when opening the console from the Manage page; closing requests deactivation.

## Firewall

The firewall tab is available to the server owner when VirtFusion reports `firewallUser: true` on the server and the owner external relation matches the Blesta client. Staff always have access.

- Rules are shown in an execution-ordered table: source, destination, protocol, action and direction.
- Provider rules are read-only and marked **Provider lock**; owner rules can be added or deleted. There is no per-rule on/off switch.
- The add-rule popout uses a select for direction, segmented controls for action/protocol/IP version and paired source/destination address and port inputs. Blank fields match any; CIDR notation is supported.
- Owners choose a 1-10 order, mapped to VirtFusion priority 901-910. Staff rules keep priority 500-1000 and run before owner rules.
- Saving a rule or toggling the interface firewall applies it immediately. Some changes may still require a server restart from the VirtFusion control panel.
- Client and staff use separate views (`firewall.pdt`, `admin_firewall.pdt`) with a shared renderer (`firewall_common.php`).

Client requests are re-validated server-side on every action: service status, owner relation, server `firewallUser` flag, interface inventory and rule lock state. Provider rules cannot be modified or deleted by clients.

## Traffic Block products

Traffic Blocks are separate one-time child services linked to a parent server service:

1. Create a package with this module and set **Product Type** to **Traffic Block**.
2. Set the default **Block Size** and add one-time pricing only.
3. Install the [Service Extras](https://github.com/HomuraNetwork/plugin-service_extras) plugin to offer Traffic Blocks on existing services.

The module validates the parent server, requested capacity and current VirtFusion traffic period. Activation is asynchronous; if a submission is interrupted, use **Reconcile Traffic Block** to link a verified VirtFusion block ID or confirm absence. The remote block expires with the VirtFusion traffic period; the local child service is closed by Blesta at the recorded period end.

## Migrating from the official module

Both modules must be installed in the same company, and the destination module must have no rows, groups or packages.

- **Sync from official** on the module management page moves VirtFusion module rows, groups and packages to this module. Services keep their `module_row_id` and VirtFusion server ID.
- **Sync to official** reverses the move if needed.
- If a service field conversion needs review, fix the reported service and run **Resume field migration**.

**Warning:** Sync to official has no equivalent for products that exist only in this module (such as Traffic Block packages and their services), so it is not a complete rollback. The sync form requires an explicit confirmation checkbox plus a confirmation dialog, and the module refuses the reverse sync server-side while any Traffic Block package still belongs to it. Review or remove Mod-only packages and services before syncing back.

Back up the Blesta database before syncing. Service IP fields use `virtfusion_primary_ipv4` and `virtfusion_secondary_ipv4`; update custom welcome emails that reference the old `{service.virtfusion_ip}` or `{service.virtfusion-base_ips}` tags.

## Client themes and views

The module renders in the client portal under the classic Bootstrap 4 theme and under Blesta 6.1's Meridian (Bootstrap 5) theme (Meridian compatibility is provided for the Blesta 6.1 beta). Icons are inline SVG and colors follow theme CSS variables (`--primary`, `--border-color`, `--text-muted`, ...) including dark mode (`data-theme="dark"` / `data-bs-theme="dark"`).

Following Blesta 6.1's template view resolution, a template-specific directory under `views/<template>/` (e.g. `views/meridian/firewall.pdt`) overrides an individual view when present; otherwise `views/default/` is used. Static assets are always loaded from `views/default/`.

## Development

Run the checks with PHP 8.2+ and Node.js:

```bash
find . -type f \( -name '*.php' -o -name '*.pdt' \) -print0 | xargs -0 -n1 php -l
php tests/review_regressions.php
node tests/manage_state.js
```

`tests/review_regressions.php` includes `tests/server_tools.php`, `tests/native_v8.php` and `tests/migration_activation.php` coverage.

## Credits and license

Based on VirtFusion Direct Provisioning for Blesta (<https://github.com/blesta/module-virtfusion_direct_provisioning>), licensed under the MIT License. Modified by Homura Network. See [LICENSE](LICENSE).

Links:

- VirtFusion API documentation: <https://docs.virtfusion.com/api/openapi.yaml>
- Original module: <https://github.com/blesta/module-virtfusion_direct_provisioning>
- VirtFusion firewall guide: <https://docs.virtfusion.com/guides/server-firewall/>
