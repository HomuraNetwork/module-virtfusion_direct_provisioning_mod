# VirtFusion Direct Provisioning Mod for Blesta

VirtFusion provisioning for Blesta with a separate module identity, configurable server resources, controlled service upgrades, one-time Traffic Block products, and expanded service management.

This module is named `virtfusion_direct_provisioning_mod`, so official-module updates do not replace it. Use one module for provisioning at a time.

## Requirements

- Blesta 6.0.0-b4 or later
- VirtFusion 8.0 or later with API access
- A VirtFusion API token

## Installation

Copy the module to:

```text
/path/to/blesta/components/modules/virtfusion_direct_provisioning_mod/
```

Then open **Settings > Modules > Available** in Blesta and install **VirtFusion Direct Provisioning Mod**.

Do not rename the module directory.

## Updating an existing installation

For an installed Mod, back up the database and module directory, replace the complete module folder (including `lib/`) and run **Upgrade** in Blesta. Keep the existing module, API rows, package IDs, service fields and option IDs. An in-place Mod update requires no ownership sync. Verify that the token can read server tasks, traffic, network interfaces and modify the intended addresses on VF 8.

Before enabling customer access, check services that were restricted using a local IPv6 flag. The remote interface and subnet now determine the controls. Check custom welcome emails and any paid options tied to the former OS selector. The existing legacy backup plan option remains available. Check it separately before moving to Backup Manager.


## Moving existing services from the official module

Install this module without uninstalling the official module, then open its management page and select **Sync from official**.

The sync moves the existing VirtFusion module rows, groups, and packages to this module. Existing services keep the same `module_row_id` and VirtFusion server ID, so they remain manageable without being recreated. Service IP fields are converted to the destination module's expected layout in either direction.

After checking an existing service's Manage page, the official module may be disabled. **Sync to official** reverses the change if you need to move the packages and module configuration back.

Back up the Blesta database before running either sync action. Both modules must be installed once in the same company and the destination must be empty. Sync acts on all source rows, groups and packages. A warning after moving ownership means a service field conversion needs review. Check the reported ID and use **Resume field migration** after resolving the issue. This scans the current Mod instance for legacy fields and skips already converted services. It can run after the official module is disabled. Custom Mod products such as Traffic Blocks have no official equivalent.

Existing official Configurable Options can retain their names. The module resolves these aliases in memory. Explicit Mod values, including zero, take precedence.

| Official option | Mod equivalent |
| --- | --- |
| `additional_num_ips` | `additionalIpv4` |
| `additional_bandwidth` | `additionalTraffic` |
| `dynamic_hypervisor_group_id` | `hypervisorId` |

The legacy service field also named `additional_num_ips` stores addresses. Its contents never determine the purchased quantity.

## Add a VirtFusion server

Open the installed module and add a server with the following settings:

| Setting | Description |
| --- | --- |
| Name | An internal name for this VirtFusion installation. |
| Hostname | VirtFusion hostname without `https://`, for example `vf.example.com`. |
| API Token | VirtFusion API token. |
| Admin Server URL Template | Optional admin-only server link. The default is `https://{hostname}/admin/servers/{server_id}`. |
| Log validation fields | Optional per-row HTTP 422 diagnostics. Only recognized field names are logged. |
| Allow insecure TLS certificates | Disables certificate verification for this server. Use only for a trusted self-signed installation. |

Saving the server checks the API connection.

## Create a server package

Create a Blesta package and select this module. Blesta displays its normal **Module**, **Server Group**, and **Server** selectors.

The module adds these Module Options:

| Module Option | Applies to | Value |
| --- | --- | --- |
| Product Type | All packages | Select **VirtFusion Server** or **Traffic Block**. |
| Hypervisor Group ID | Server | Default VirtFusion hypervisor group ID. |
| Default IPv4 | Server | Number of IPv4 addresses included by default. |
| Package ID | Server | VirtFusion package ID used to create the server. |
| Block Size (GB or GiB) | Traffic Block | Default positive whole-number capacity purchased by this package. |

Backup plan, port speed, and server resource choices belong in Blesta **Configurable Options**, not Module Options. New services are always created unbuilt; customers install an operating system from the service Manage page.

## Configurable Options

The configurable-option **Name** must match the value shown below. The customer-facing label may be changed or translated.

Configurable Option names use the VirtFusion API field names. The module does not accept legacy aliases.

### Module controls

| Name | Suggested type | Use |
| --- | --- | --- |
| `networkSpeed` | Quantity or Dropdown | Create only. Module-provided combined speed applied to both `networkSpeedInbound` and `networkSpeedOutbound`. Prefer values such as `100 Mbps` or `1 Gbps`; bare numbers are treated as raw API values. |
| `additionalIpv4` | Quantity | Adds IPv4 addresses to the Module Option **Default IPv4** quantity. Ignored when an absolute `ipv4` value is supplied. |
| `additionalTraffic` | Quantity or Dropdown | Adds panel traffic units to the selected VirtFusion package's base traffic. Ignored when an absolute `traffic` value is supplied. |
| `backupPlanId` | Dropdown | Backup-plan ID applied after creation and changeable later. Use `0` to remove the plan. |
| `cpuThrottle` | Quantity or Dropdown | CPU throttle percentage from 0 to 99, applied after creation and changeable later. |
| `addon_traffic` | Quantity or Dropdown | Traffic Block capacity in panel units. For Traffic Block products this overrides `traffic` and the package **Block Size (GB or GiB)**. |

Legacy `autoBuild`, `operatingSystemId`, `sshKeys`, `email`, and `swap` options are ignored and hidden on all service forms. Installation settings are selected from the service Manage page after provisioning.

### Create Server API options

| Name | Use |
| --- | --- |
| `hypervisorId` | Overrides the Module Option **Hypervisor Group ID**. |
| `ipv4` | Absolute total IPv4 quantity. Overrides **Default IPv4** and cannot be lower than it. |
| `storage` | Primary disk capacity in GB. |
| `traffic` | Absolute traffic allowance in panel units, `0` means unlimited. |
| `memory` | Memory in MB. |
| `cpuCores` | CPU core count. |
| `networkSpeedInbound` | Inbound speed. Accepts Mbps/Gbps or a bare raw API value. Overridden by `networkSpeed`. |
| `networkSpeedOutbound` | Outbound speed. Accepts Mbps/Gbps or a bare raw API value. Overridden by `networkSpeed`. |
| `storageProfile` | Storage-profile ID. |
| `networkProfile` | Network-profile ID. |
| `firewallRulesets` | Comma-separated firewall-ruleset IDs. |
| `hypervisorAssetGroups` | Comma-separated hypervisor asset-group IDs. |
| `additionalStorage1Enable` | Enable or disable the first additional disk. |
| `additionalStorage1Profile` | First additional-disk profile ID. |
| `additionalStorage1Capacity` | First additional-disk capacity in GB. |
| `additionalStorage2Enable` | Enable or disable the second additional disk. |
| `additionalStorage2Profile` | Second additional-disk profile ID. |
| `additionalStorage2Capacity` | Second additional-disk capacity in GB. |

Use `additionalIpv4` for a normally priced Extra IP quantity. Use `ipv4` only when the Configurable Option value should represent the complete API quantity. `ipv4` takes priority if both are attached.

`networkSpeed`, `networkSpeedInbound`, `networkSpeedOutbound`, placement, profiles, and storage layout are create-only. This release keeps those options hidden during service edits.

Blesta stores the server ID after creation. Installation is asynchronous. The Manage page checks the scoped VF queue for a new build job and can use a changed remote build timestamp when job data is unavailable. A local build field records history.

IPv6 controls follow both the host capability and the server's current state. A host without IPv6 blocks shows IPv6 as not available. A host with IPv6 blocks where the server is not enabled offers a staff-only direct enable action that attaches a subnet through the VF 8 interface IPv6 API. Client users do not see the IPv6 enable control. Once IPv6 is enabled there is no disable action from this module, and build/reinstall keeps it enabled. The network card displays actual IPv6 addresses with prefixes from the server rather than only the subnet block.

VNC is not a Configurable Option. It is enabled only when the client or administrator opens the console from the service Manage page. The noVNC popup supports reconnect, full screen, fit-to-window, view-only mode, remote display resizing, Ctrl+Alt+Del, and clipboard exchange. Closing the popup requests VNC deactivation. If it fails, use the retry button or check VirtFusion directly.

## Service upgrades and downgrades

Use Blesta's normal service-change and configurable-option upgrade process. Blesta handles pricing, invoicing, and proration before the module applies the paid change to VirtFusion.

For a downgrade, Blesta calculates the unused-time difference as a negative prorated total. To automatically place that amount in the customer's Blesta account balance, enable **Settings > Company > Billing/Payment > Invoice and Charge Options > Allow Prorated Credits to be Issued for Service Downgrades**. A client-group setting can override the company default. This creates in-house account credit; it is not an automatic refund to the original payment method. If the option is disabled, Blesta applies the downgrade without issuing the negative difference as credit.

The module can change:

- memory;
- CPU cores;
- traffic allowance;
- additional traffic;
- IPv4 quantity;
- backup plan;
- CPU throttle;
- the selected VirtFusion package.

Disk restrictions:

- a `storage` Configurable Option cannot be reduced;
- a larger `storage` option sets the absolute primary disk target through VF 8 `PUT /servers/{serverId}/disks/a`. An accepted grow runs at the next power change. The module does not reboot the server. Confirmed capacity or a queued/running grow covering the target prevents a duplicate request;
- validation compares package sizes independently of any bonus capacity. The package change never requests a shrink. The disk card uses the VF capacity without comparing it to billing.

Staff can select **Set as primary** on a second IPv4 address of the primary interface. The module validates the current assignment and reads the order back before updating service fields. This operation does not change billing or rewrite the guest OS network configuration.

Memory, CPU, and VirtFusion package changes show **Resource changed; restart recommended**. The module does not restart the server automatically.

A pending VirtFusion resource task does not lock Boot, Restart, Shutdown, or Power Off because a power transition may be required to apply the change. While VirtFusion reports a task as actively executing, power actions are temporarily disabled to avoid submitting a competing operation.

## Suspension and cancellation

The normal Blesta callbacks submit suspension, unsuspension or cancellation to VF. A 204 acknowledges the request. For a suspension conflict the module checks the specific response and verifies the server ID and remote state. Failed or scheduled suspension conflicts, rejected operations, missing bindings and ambiguous timeouts remain visible to Blesta. Its automation determines which services qualify for another attempt. A manual local-only change requires separate verification of the remote outcome. Suspension alone does not guarantee that renewal billing stops.

## One-time Traffic Block products

Traffic Blocks are separate one-time child services. They are not server upgrades and do not change the server package.

To create a Traffic Block product:

1. Create another Blesta package using this module.
2. Set **Product Type** to **Traffic Block**.
3. Enter the package's default **Block Size (GB or GiB)**. The submitted number is passed to VirtFusion unchanged. The Control Server defines the byte size of each unit.
4. Add one-time pricing only.
5. Optionally add a Quantity or Dropdown Configurable Option named `traffic` or `addon_traffic`. The submitted positive whole-number value overrides the fixed Block Size. If both are present, `addon_traffic` takes priority.

Install the separate [Service Extras](https://github.com/HomuraNetwork/plugin-service_extras) plugin to offer the Traffic Block after a server has been created. Create a rule, select the allowed parent server packages, select the product group containing the Traffic Block package, and explicitly add the Traffic Block package to the rule's offered products. The module identifies the action from the package's **Product Type**; no capability name is configured in the plugin.

Service Extras displays the selected Traffic Block products before calling this module. When the customer requests a purchase preview, the module confirms that the parent package is a VirtFusion Server product, validates the selected capacity and billing period, and reads the current VirtFusion traffic period for the review.

The purchase confirmation appends a module-provided notice containing the estimated VirtFusion traffic reset date and explains that the Traffic Block remains valid until that date. Service Extras writes that time to the child service's scheduled cancellation date. If the VirtFusion period changes before payment, the module updates the service to the actual activation-period end before submitting the Traffic Block. Blesta then closes the child service through its normal cancellation automation. The module does not attempt to remove the remote Traffic Block because VirtFusion already controls its lifetime through the traffic period.

Pricing is defined by the Blesta package and optional Configurable Option. The module does not calculate the price. The created service name includes the final capacity, such as **100 GB Traffic Block**. The service name records the purchased count of VirtFusion traffic units. The preview and activation use the VF traffic unit. Completed children retain their activation unit. Historical or pending records without unit metadata use the legacy GB label. Unlimited allowances cannot be extended.

VF 8 acknowledges a grant with an empty HTTP 201. The module saves completion without guessing a block ID. Blesta can repeat the local activation offline. Documented rejections can be retried within the same period and unit. For an interrupted or uncertain submission, use **Reconcile Traffic Block** to link a verified VF block ID or confirm absence after checking VF. Both actions only update the saved operation. Activation remains a separate Blesta step.

## VF 8 firewall and server tasks

Staff manage per-interface firewall state, grant or revoke server owner access, add IPv4/IPv6 rules, enable, disable or delete them, attach a ruleset by ID and apply pending changes. Rules render in an execution-ordered table of source, destination, protocol, action and direction. Owner rules open from a popout dialog on the rules card (native details overlay with a no-JavaScript inline fallback); direction is a select, action, protocol and IP version are segmented controls, and source/destination pair the address with its port using placeholder Any for blanks. Owners pick a 1-10 order (saved as priority 901-910); staff rules keep 500-1000 priority. Rules have no per-rule on/off switch: owners delete what they do not want, and managed provider rules are read-only with a Provider lock marker. Saving a rule or toggling the firewall applies it immediately, and the notice notes that some changes can still require a server restart from the control panel. Counters are not shown. The interface strip shows only the interface identity, pending changes and action buttons, without redundant state badges. The firewall tab uses separate client and staff views with no shared admin markup, and under Blesta 6.1 a template-specific view directory (e.g. views/meridian/) overrides individual views with fallback to the default views. The **Server tasks** tab shows recent queue items and deferred actions without task payloads or output.

Client firewall management uses the existing **Global API token** on the Blesta server. No owner token or separate login is required. The service tab and each action require the live server's `firewallUser` boolean to be true. Missing or unreadable permission data denies client access. Existing module row limits are ignored. Review server owner grants before upgrading, especially if an earlier version hid the client tab.

The module does not mirror the VF client area's global switch or its owner rule count limit. Administrative requests use the panel token's identity and rate limits. To revoke Blesta access, disable owner management on the individual VF server.

Client requests recheck service status, the VF owner external relation, the server's `firewallUser` flag and the current interface and rules. Provider rules remain locked. Client rules are always unlocked. This does not add package metadata or alter existing VF rules during upgrade. See the [VF firewall guide](https://docs.virtfusion.com/guides/server-firewall/) and the [API reference](https://docs.virtfusion.com/api/tags/servers-network-firewall/).

## Service Manage page

The client and administrator Manage pages show available VirtFusion information, including:

- power and build state;
- pending tasks;
- CPU, memory, disk, package, and port speed;
- accounted traffic usage, Traffic Blocks, and traffic reset date, using the Control Server’s reported GB or GiB unit;
- IPv4 and IPv6 addresses;
- restart recommendation and build-status warnings.

Available actions include boot, shutdown, power off, restart, password reset, VNC access, IP management, status refresh, and opening the server in VirtFusion. Boot is shown only while the server is stopped; restart, shutdown, and power off are shown only while it is running.

An administrator may select an individual IPv4 in Manage, including the primary address. VF determines which removals are permitted. The module checks the displayed assignment ID and primary status against the current interface inventory before removal, then reads back the new primary address. If you maintain a custom template, include the new hidden fields for these checks. This action keeps purchased quantities and invoices unchanged. Adjust them separately in Blesta if appropriate. Standard quantity changes only manage the primary interface, and stop for review if the actual quantity matches neither the old nor the new target.

Port speed is displayed automatically in Mbps or Gbps. Services without a hostname use a random public UUID label rather than exposing the sequential VirtFusion server ID.

The administrator link opens the configured VirtFusion admin server URL and does not create a client login session. The client link may use VirtFusion's client login bridge.

The traffic meter uses the VF counting direction for inbound, outbound or combined usage. The sum always represents both directions. Missing units or usage show a dash. A zero base allowance stays unlimited. Dates follow the VF billing period in UTC.

The traffic reset date shown by the module comes from VirtFusion. Changing the Blesta renewal date or granting extra service days does not change that VirtFusion date.

The Manage page uses PDT templates only for its initial structure and action results. Timed status checks and password-job checks use dedicated, authenticated JSON responses; the browser updates existing text, values, progress bars, address lists, visibility, and disabled states in place. Active tasks, password results, and build progress appear as scrollable overlays inside the Manage panel, while VNC remains a dismissible popup. Action requests return filtered state plus only their own optional result instead of re-rendering the complete service tab.

### Blesta Advanced Options

Blesta 5.11 and later add an **Advanced Options** tab to every non-canceled service. This is a Blesta maintenance feature, not a module configuration page. It edits service dates and raw Service Fields without the normal module workflow, so the values should normally be left unchanged. Access can be limited under **Settings > System > Staff > Staff Groups** by disabling **Advanced Edit Service** for the relevant staff group.

This module stores the primary IPv4 address in `virtfusion_primary_ipv4`, the remaining primary-interface addresses in `virtfusion_secondary_ipv4`, and provisioning state in `virtfusion_build_state`. Blesta option quantities and VF assignments can differ. Updating to version `2026.07.18.6` migrates the older IP and build-status fields automatically.

If a package welcome email uses the official module's old IP tags, replace `{service.virtfusion_ip}` with `{service.virtfusion_primary_ipv4}` and `{service.virtfusion-base_ips}` with `{service.virtfusion_secondary_ipv4}`.

## Links

- [VirtFusion API documentation](https://docs.virtfusion.com/api/openapi.yaml)
- [Official VirtFusion Blesta module](https://github.com/blesta/module-virtfusion_direct_provisioning)
- [VirtFusion Direct Provisioning Mod repository](https://github.com/HomuraNetwork/module-virtfusion_direct_provisioning_mod)
