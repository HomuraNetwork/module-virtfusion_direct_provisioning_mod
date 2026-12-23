<?php
/**
 * en_us language for the VirtFusion Direct Provisioning module.
 */
// Basics
$lang['VirtfusionDirectProvisioningMod.name'] = 'VirtFusion Direct Provisioning Mod';
$lang['VirtfusionDirectProvisioningMod.description'] = 'Unofficial VirtFusion provisioning module for Blesta with extended server management, networking, firewall and traffic blocks.';
$lang['VirtfusionDirectProvisioningMod.module_row'] = 'Server';
$lang['VirtfusionDirectProvisioningMod.module_row_plural'] = 'Servers';
$lang['VirtfusionDirectProvisioningMod.module_group'] = 'Server Group';

$lang['Virtfusion.back_to_manage'] = 'Back';

// Module management
$lang['VirtfusionDirectProvisioningMod.add_module_row'] = 'Add Server';
$lang['VirtfusionDirectProvisioningMod.manage.module_rows_title'] = 'Servers';

$lang['VirtfusionDirectProvisioningMod.manage.module_rows_heading.name'] = 'Name';
$lang['VirtfusionDirectProvisioningMod.manage.module_rows_heading.options'] = 'Options';
$lang['VirtfusionDirectProvisioningMod.manage.module_rows.edit'] = 'Edit';
$lang['VirtfusionDirectProvisioningMod.manage.module_rows.delete'] = 'Delete';
$lang['VirtfusionDirectProvisioningMod.manage.module_rows.confirm_delete'] = 'Are you sure you want to delete this Server';

$lang['VirtfusionDirectProvisioningMod.manage.module_rows_no_results'] = 'There are no Servers.';

$lang['VirtfusionDirectProvisioningMod.sync.heading'] = 'Official Module Data Sync';
$lang['VirtfusionDirectProvisioningMod.sync.description'] = 'Move module rows, groups, packages, and module metadata between the official module and this mod. Existing services keep the same module row IDs and remote servers are not changed.';
$lang['VirtfusionDirectProvisioningMod.sync.from_official'] = 'Sync from official';
$lang['VirtfusionDirectProvisioningMod.sync.to_official'] = 'Sync to official';
$lang['VirtfusionDirectProvisioningMod.sync.resume_fields'] = 'Resume field migration';
$lang['VirtfusionDirectProvisioningMod.sync.confirm.resume_fields'] = 'Convert remaining legacy service fields in this module? This will not transfer ownership or contact VirtFusion.';
$lang['VirtfusionDirectProvisioningMod.sync.success.resume_fields'] = 'Legacy field migration is complete for this module.';
$lang['VirtfusionDirectProvisioningMod.sync.error.instance'] = 'The current module could not be identified for this company.';
$lang['VirtfusionDirectProvisioningMod.sync.open_destination'] = 'Open destination module';
$lang['VirtfusionDirectProvisioningMod.sync.confirm.from_official'] = 'Move all official VirtFusion module ownership to this mod?';
$lang['VirtfusionDirectProvisioningMod.sync.confirm.to_official'] = 'Move all mod ownership back to the official VirtFusion module?';
$lang['VirtfusionDirectProvisioningMod.sync.success.from_official'] = 'Official module data now belongs to the mod. Existing services continue using their original module row IDs.';
$lang['VirtfusionDirectProvisioningMod.sync.success.to_official'] = 'Mod data now belongs to the official module. Existing services continue using their original module row IDs.';
$lang['VirtfusionDirectProvisioningMod.sync.error.modules_missing'] = 'Both the official module and the mod must be installed for synchronization.';
$lang['VirtfusionDirectProvisioningMod.sync.error.destination_not_empty'] = 'The destination module already owns rows, groups, packages, or metadata. Synchronization was stopped to avoid merging data.';
$lang['VirtfusionDirectProvisioningMod.sync.error.database'] = 'The database synchronization failed and was rolled back.';
$lang['VirtfusionDirectProvisioningMod.sync.confirm.to_official_checkbox'] = 'I understand this moves all rows, groups and packages back to the official module and that Traffic Block and other mod-only packages must be removed first.';
$lang['VirtfusionDirectProvisioningMod.sync.error.confirm_to_official'] = 'Confirm the sync to official with the checkbox before submitting.';
$lang['VirtfusionDirectProvisioningMod.sync.error.mod_only_products'] = 'Sync to official was stopped: this module has packages without an official equivalent (Traffic Block package IDs: %1$s). Remove or reassign them before syncing back.';
$lang['VirtfusionDirectProvisioningMod.sync.error.service_fields'] = 'Service #%1$s could not be converted to the field layout required by the official module. Synchronization was not started.';
$lang['VirtfusionDirectProvisioningMod.sync.warning.service_fields'] = 'Ownership was synchronized, but service #%1$s kept its official field layout because field cleanup failed. Review the service and use Resume field migration to continue.';

$lang['VirtfusionDirectProvisioningMod.order_options.first'] = 'First';

// Add row
$lang['VirtfusionDirectProvisioningMod.add_row.box_title'] = 'VirtFusion Direct Provisioning Mod - Add Server';
$lang['VirtfusionDirectProvisioningMod.add_row.add_btn'] = 'Add Server';


// Edit row
$lang['VirtfusionDirectProvisioningMod.edit_row.box_title'] = 'VirtFusion Direct Provisioning Mod - Edit Server';
$lang['VirtfusionDirectProvisioningMod.edit_row.edit_btn'] = 'Update Server';


// Row meta
$lang['VirtfusionDirectProvisioningMod.row_meta.name'] = 'Name';
$lang['VirtfusionDirectProvisioningMod.row_meta.hostname'] = 'Hostname';
$lang['VirtfusionDirectProvisioningMod.row_meta.api_token'] = 'API Token';
$lang['VirtfusionDirectProvisioningMod.row_meta.admin_server_url'] = 'Admin Server URL Template';
$lang['VirtfusionDirectProvisioningMod.row_meta.admin_server_url.help_text'] = 'Used for the admin-only direct server link without creating a client login token. HTTPS and the configured VirtFusion hostname are required. Available placeholders: {hostname}, {server_id}.';
$lang['VirtfusionDirectProvisioningMod.row_meta.allow_insecure_tls'] = 'Allow insecure TLS certificates';
$lang['VirtfusionDirectProvisioningMod.row_meta.allow_insecure_tls.help_text'] = 'Not recommended. Disables certificate verification only for this module row and should be used only with a trusted self-signed VirtFusion endpoint.';




// Errors
$lang['VirtfusionDirectProvisioningMod.!error.name.empty'] = 'Please enter a valid name';
$lang['VirtfusionDirectProvisioningMod.!error.hostname.empty'] = 'Please enter a valid Hostname';
$lang['VirtfusionDirectProvisioningMod.!error.api_token.empty'] = 'Please enter API Token';
$lang['VirtfusionDirectProvisioningMod.!error.api_token.valid'] = 'Invalid API Token';
$lang['VirtfusionDirectProvisioningMod.!error.admin_server_url.valid'] = 'The admin server URL must use HTTPS and the configured VirtFusion hostname.';
$lang['VirtfusionDirectProvisioningMod.!error.operation.persist'] = 'The operation state could not be saved safely. No further remote changes were attempted.';
$lang['VirtfusionDirectProvisioningMod.!error.module_row.missing'] = 'An internal error occurred. The module row is unavailable.';
$lang['VirtfusionDirectProvisioningMod.!error.meta[hypervisor_group_id].valid'] = 'Invalid Hypervisor Group ID.';
$lang['VirtfusionDirectProvisioningMod.!error.meta[default_ipv4].valid'] = 'Invalid number of IPv4 addresses.';
$lang['VirtfusionDirectProvisioningMod.!error.meta[package_id].valid'] = 'Invalid package id.';
$lang['VirtfusionDirectProvisioningMod.!error.meta.cpu_throttle.valid'] = 'CPU throttle must be a whole number from 0 to 99, or left blank.';
$lang['VirtfusionDirectProvisioningMod.!error.server_id.valid'] = 'Invalid server ID.';
$lang['VirtfusionDirectProvisioningMod.!error.label.valid'] = 'Invalid service label.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.numeric'] = 'The %1$s configurable option must be numeric.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.ipv4.minimum'] = 'The ipv4 quantity must be at least 1.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.ipv4.package_minimum'] = 'The ipv4 quantity cannot be lower than the package Default IPv4 value.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.ipv4.additional_minimum'] = 'additionalIpv4 must be zero or greater.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.create_only'] = '%1$s can only be selected when the service is created.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.network_speed.format'] = 'Network speed must be a non-negative raw API value or use Mbps/Gbps, for example 100 Mbps or 1 Gbps.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.hypervisor.minimum'] = 'hypervisorId must be at least 1.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.memory.minimum'] = 'Memory must be at least 256 MB.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.cpu.minimum'] = 'CPU cores must be at least 1.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.cpu.maximum'] = 'VirtFusion supports at most 600 CPU cores.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.traffic.minimum'] = 'Traffic must be zero or greater.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.traffic.maximum'] = 'VirtFusion traffic must not exceed 999999999 GB.';
$lang['VirtfusionDirectProvisioningMod.!error.configoption.network_speed.edit'] = 'VirtFusion does not provide a documented API for changing a custom network speed after creation. Change to a VirtFusion package with the required speed instead.';
$lang['VirtfusionDirectProvisioningMod.!error.storage.downgrade'] = 'Enter a positive whole number of GB. The purchased disk size cannot be reduced.';
$lang['VirtfusionDirectProvisioningMod.!error.storage.pending'] = 'Cannot confirm the primary disk or its pending operation. Check the disk state in VirtFusion before retrying.';
$lang['VirtfusionDirectProvisioningMod.!error.resource.current'] = 'The current VirtFusion server resources could not be retrieved.';
$lang['VirtfusionDirectProvisioningMod.!error.resource.traffic'] = 'VirtFusion did not accept the traffic allowance change.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.name'] = 'Enter a server name of 255 characters or fewer.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.hostname'] = 'If provided, enter a valid fully qualified hostname, such as server.example.com.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.ssh_keys'] = 'One or more selected SSH keys are not available to this server owner.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.ssh_key_required'] = 'Select or import an SSH key, or choose password login.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.ssh_key_name'] = 'Enter a name for the SSH key.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.ssh_public_key'] = 'Enter a valid OpenSSH public key. Private keys are not accepted.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.ssh_key_owner'] = 'The VirtFusion owner for this server could not be identified, so the SSH key was not imported.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.ipv6_unavailable'] = 'Sorry, IPv6 is currently unavailable for this server. Disable IPv6 and try again, or contact support.';
$lang['VirtfusionDirectProvisioningMod.!error.package.target'] = 'The target VirtFusion package could not be retrieved.';
$lang['VirtfusionDirectProvisioningMod.!error.package.change'] = 'VirtFusion did not accept the package change.';
$lang['VirtfusionDirectProvisioningMod.!error.tasks.pending'] = 'VirtFusion has a task that conflicts with this action. Wait for it to finish before trying again.';
$lang['VirtfusionDirectProvisioningMod.!error.tasks.active'] = 'VirtFusion is currently building or updating this server. Only Manage Server is available until it finishes.';
$lang['VirtfusionDirectProvisioningMod.!error.password.missing'] = 'VirtFusion accepted the password reset but did not return the new password.';
$lang['VirtfusionDirectProvisioningMod.!error.vnc.details'] = 'VirtFusion did not return the VNC WebSocket URL and password.';
$lang['VirtfusionDirectProvisioningMod.!error.vnc.disable'] = 'VirtFusion could not disable the VNC console.';
$lang['VirtfusionDirectProvisioningMod.!error.server.not_built'] = 'This server has not been built yet. Only Manage Server is available.';
$lang['VirtfusionDirectProvisioningMod.!error.server.unavailable'] = 'VirtFusion server state is currently unavailable. Refresh the page and try again.';
$lang['VirtfusionDirectProvisioningMod.!error.service_fields.migration'] = 'The Service Fields for service #%1$s could not be migrated to the current schema.';
$lang['VirtfusionDirectProvisioningMod.!error.api.action'] = 'The VirtFusion action failed unexpectedly. Review the module log for the non-sensitive exception details.';
$lang['VirtfusionDirectProvisioningMod.!error.meta.service_type.valid'] = 'Select a valid VirtFusion product type.';
$lang['VirtfusionDirectProvisioningMod.!error.meta.traffic_block_gb.valid'] = 'Enter a positive whole number for the Traffic Block size in the panel’s traffic unit.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.parent'] = 'A Traffic Block requires an active, provisioned parent server service.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.amount'] = 'The Traffic Block size must be a positive whole number of panel traffic units.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.server_id'] = 'The parent service does not contain a valid VirtFusion server ID.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.module_row'] = 'The Traffic Block must use the same VirtFusion module row as its parent server.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.pending_required'] = 'For safe one-time provisioning, create and invoice the Traffic Block as a pending service before activation.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.locked'] = 'Another Traffic Block operation is running for this server. Try again after it finishes.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.conflict'] = 'The saved Traffic Block operation does not match this activation request. Manual review is required.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.unknown'] = 'VirtFusion may have accepted this Traffic Block, but the result cannot be identified uniquely. Automatic repurchase is disabled; an administrator must reconcile the saved operation with VirtFusion.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.reconcile'] = 'Only an unknown Traffic Block operation can be reconciled.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.ambiguous'] = 'A matching Traffic Block exists. Verify its ID and ownership in VirtFusion before linking it.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.period_changed'] = 'The original VirtFusion traffic period has ended. This operation cannot be retried into a different period.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.period'] = 'VirtFusion did not return a current traffic billing period for this server.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.expiry_save'] = 'The Traffic Block service end date could not be updated safely. No remote Traffic Block was submitted.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.onetime'] = 'Traffic Block package pricing must use the one-time period.';
$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.immutable'] = 'A purchased Traffic Block is immutable and cannot be upgraded or downgraded.';
$lang['VirtfusionDirectProvisioningMod.!error.resource.locked'] = 'Another resource change is running for this server. Try again after it finishes.';
$lang['VirtfusionDirectProvisioningMod.!error.resource.conflict'] = 'A different incomplete resource change is already recorded for this service. Reconcile or retry that change first.';
$lang['VirtfusionDirectProvisioningMod.!error.resource.partial'] = 'VirtFusion did not complete every resource change. The actual remote resources and completed steps were recorded; retry the same change to continue safely.';
$lang['VirtfusionDirectProvisioningMod.!error.service_extra.package'] = 'The selected package is not an available service extra for this parent service.';
$lang['VirtfusionDirectProvisioningMod.!error.rebuild.template'] = 'Select an operating system currently available for this server.';

// Service info
$lang['VirtfusionDirectProvisioningMod.service_info.server_id'] = 'Server ID';
$lang['VirtfusionDirectProvisioningMod.service_info.main_ip'] = 'Main IP Address';
$lang['VirtfusionDirectProvisioningMod.service_info.secondary_ipv4'] = 'Other IPv4 Addresses';
$lang['VirtfusionDirectProvisioningMod.service_info.resources'] = 'Resources';
$lang['VirtfusionDirectProvisioningMod.service_info.resources_current'] = 'Current Resources';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic'] = 'Traffic';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_bandwidth'] = 'Traffic and Bandwidth';
$lang['VirtfusionDirectProvisioningMod.service_info.cpu'] = 'CPU';
$lang['VirtfusionDirectProvisioningMod.service_info.memory'] = 'Memory';
$lang['VirtfusionDirectProvisioningMod.service_info.disk'] = 'Disk';
$lang['VirtfusionDirectProvisioningMod.service_info.usage'] = 'Usage';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_resets'] = 'Next Reset';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_in'] = 'Inbound';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_out'] = 'Outbound';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_sum'] = 'Total';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_server'] = 'Server Traffic';
$lang['VirtfusionDirectProvisioningMod.service_info.traffic_blocks'] = 'Traffic Blocks';
$lang['VirtfusionDirectProvisioningMod.service_info.port_speed'] = 'Port Speed (Inbound / Outbound)';
$lang['VirtfusionDirectProvisioningMod.service_info.port_speed_inbound'] = 'Port Speed Inbound';
$lang['VirtfusionDirectProvisioningMod.service_info.port_speed_outbound'] = 'Port Speed Outbound';
$lang['VirtfusionDirectProvisioningMod.service_info.unlimited'] = 'Unlimited';
$lang['VirtfusionDirectProvisioningMod.service_info.network'] = 'Network';
$lang['VirtfusionDirectProvisioningMod.service_name.traffic_block'] = '%1$s Traffic Block';
$lang['VirtfusionDirectProvisioningMod.service_name.server'] = 'VirtFusion Server';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.amount'] = 'Traffic Block';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.server_id'] = 'Parent VirtFusion Server ID';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.period'] = 'Valid Until';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.block_id'] = 'VirtFusion Block ID';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.operation_status'] = 'Provisioning Operation';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.operation_key'] = 'Operation Key';
$lang['VirtfusionDirectProvisioningMod.traffic_block_info.pending'] = 'Pending payment / activation';
$lang['VirtfusionDirectProvisioningMod.traffic_block.reconcile'] = 'Reconcile Traffic Block';
$lang['VirtfusionDirectProvisioningMod.traffic_block.reconcile_help'] = 'Check the parent server in VirtFusion. Link only the ID verified for this order. If no block was issued, confirm its absence to allow a provisioning retry in the original period. Neither action purchases a block.';
$lang['VirtfusionDirectProvisioningMod.traffic_block.link'] = 'Link verified block';
$lang['VirtfusionDirectProvisioningMod.traffic_block.confirm_absent'] = 'Confirm no block exists';
$lang['VirtfusionDirectProvisioningMod.traffic_block.reconcile_found'] = 'The verified Traffic Block has been linked. The next provisioning attempt can activate the Blesta service without another purchase.';
$lang['VirtfusionDirectProvisioningMod.traffic_block.retry_confirmed'] = 'No matching block exists. The next provisioning attempt is authorized to retry once for the original traffic period.';

// Service Fields
$lang['VirtfusionDirectProvisioningMod.service_fields.server_id'] = 'Server ID';


// Manage
$lang['VirtfusionDirectProvisioningMod.tabManage'] = 'Manage';
$lang['VirtfusionDirectProvisioningMod.!error.provision_config.forbidden'] = 'Only staff can retry provisioning configuration.';
$lang['VirtfusionDirectProvisioningMod.!error.provision_config.none'] = 'There is no pending provisioning configuration to retry.';
$lang['VirtfusionDirectProvisioningMod.!error.provision_config.busy'] = 'Another operation is running for this server. Try again after it finishes.';
$lang['VirtfusionDirectProvisioningMod.!error.provision_config.failed'] = 'The pending provisioning configuration could not be applied. Retry or check VirtFusion.';
$lang['VirtfusionDirectProvisioningMod.!error.provision_config.save'] = 'The provisioning configuration was applied, but the service record could not be saved. Refresh the page to verify.';
$lang['VirtfusionDirectProvisioningMod.tabManage.actions'] = 'Actions';
$lang['VirtfusionDirectProvisioningMod.tabManage.operating_system'] = 'Operating System';
$lang['VirtfusionDirectProvisioningMod.tabManage.more_features'] = 'More Features';
$lang['VirtfusionDirectProvisioningMod.tabManage.open_virtfusion'] = 'Open VirtFusion Control Panel';
$lang['VirtfusionDirectProvisioningMod.tabManage.manage'] = 'Manage Server';
$lang['VirtfusionDirectProvisioningMod.tabManage.manage_admin'] = 'Open VirtFusion Admin';
$lang['VirtfusionDirectProvisioningMod.tabManage.boot'] = 'Boot';
$lang['VirtfusionDirectProvisioningMod.tabManage.restart'] = 'Restart';
$lang['VirtfusionDirectProvisioningMod.tabManage.shutdown'] = 'Shutdown';
$lang['VirtfusionDirectProvisioningMod.tabManage.poweroff'] = 'Power Off';
$lang['VirtfusionDirectProvisioningMod.tabManage.reset_password'] = 'Reset Password';
$lang['VirtfusionDirectProvisioningMod.tabManage.vnc_console'] = 'VNC Console';
$lang['VirtfusionDirectProvisioningMod.tabManage.action_success'] = 'The action was successful.';
$lang['VirtfusionDirectProvisioningMod.tabManage.refresh_state'] = 'Refresh Status';
$lang['VirtfusionDirectProvisioningMod.tabManage.state_refreshed'] = 'Server status refreshed.';
$lang['VirtfusionDirectProvisioningMod.tabManage.vnc_closed'] = 'The VNC console was closed and disabled.';
$lang['VirtfusionDirectProvisioningMod.tabManage.reinstall'] = 'Reinstall Operating System';
$lang['VirtfusionDirectProvisioningMod.tabManage.install'] = 'Install Operating System';
$lang['VirtfusionDirectProvisioningMod.tabManage.os_family'] = 'Operating System';
$lang['VirtfusionDirectProvisioningMod.tabManage.os_template'] = 'Version';
$lang['VirtfusionDirectProvisioningMod.tabManage.select_os_family'] = 'Select an operating system';
$lang['VirtfusionDirectProvisioningMod.tabManage.select_os_template'] = 'Select a version';
$lang['VirtfusionDirectProvisioningMod.tabManage.select_os_first'] = 'Select an operating system first';
$lang['VirtfusionDirectProvisioningMod.tabManage.os_selection_empty'] = 'No operating system selected.';
$lang['VirtfusionDirectProvisioningMod.tabManage.os_version_required'] = 'Select a version to continue.';
$lang['VirtfusionDirectProvisioningMod.tabManage.server_name'] = 'Server Name';
$lang['VirtfusionDirectProvisioningMod.tabManage.hostname'] = 'Hostname (optional)';
$lang['VirtfusionDirectProvisioningMod.tabManage.network_settings'] = 'Network Settings';
$lang['VirtfusionDirectProvisioningMod.tabManage.authentication'] = 'Login Method';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_keys'] = 'SSH Keys';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_key_choice'] = 'Select one or more saved keys, or import a new public key.';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_key_login'] = 'SSH key login';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_key_login_help'] = 'Recommended. Choose a saved key or import a public key.';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_keys_none'] = 'No saved SSH keys are available. Import a public key to continue.';
$lang['VirtfusionDirectProvisioningMod.tabManage.password_login_title'] = 'Password login';
$lang['VirtfusionDirectProvisioningMod.tabManage.password_login'] = 'I will use password login';
$lang['VirtfusionDirectProvisioningMod.tabManage.password_login_warning'] = 'Password login is less secure. A new password will be generated automatically.';
$lang['VirtfusionDirectProvisioningMod.tabManage.password_login_notice'] = 'A password will be generated automatically. Password login is less secure, so store the generated password somewhere safe when it is shown.';
$lang['VirtfusionDirectProvisioningMod.tabManage.import_ssh_key'] = 'Import a new SSH key';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_key_name'] = 'SSH Key Name';
$lang['VirtfusionDirectProvisioningMod.tabManage.ssh_public_key'] = 'OpenSSH Public Key';
$lang['VirtfusionDirectProvisioningMod.tabManage.install_button'] = 'Install';
$lang['VirtfusionDirectProvisioningMod.tabManage.reinstall_button'] = 'Reinstall';
$lang['VirtfusionDirectProvisioningMod.tabManage.install_started'] = 'The operating system installation has started.';
$lang['VirtfusionDirectProvisioningMod.tabManage.reinstall_started'] = 'The operating system reinstall has started.';
$lang['VirtfusionDirectProvisioningMod.tabManage.provision_config_pending'] = 'The server was created, but some provisioning options could not be applied yet:';
$lang['VirtfusionDirectProvisioningMod.tabManage.provision_config_cpu_throttle'] = 'CPU throttle: %1$s%%';
$lang['VirtfusionDirectProvisioningMod.tabManage.provision_config_retry'] = 'Retry configuration';
$lang['VirtfusionDirectProvisioningMod.tabManage.provision_config_applied'] = 'Provisioning configuration applied.';
$lang['VirtfusionDirectProvisioningMod.tabManage.ipv6_title'] = 'IPv6';
$lang['VirtfusionDirectProvisioningMod.tabManage.ipv6_build_help'] = 'Enable IPv6 networking during this installation.';
$lang['VirtfusionDirectProvisioningMod.tabManage.ipv6_enabled_help'] = 'IPv6 is already enabled on this server.';
$lang['VirtfusionDirectProvisioningMod.tabManage.ipv6_not_available'] = 'Not available';
$lang['VirtfusionDirectProvisioningMod.tabManage.ipv6_not_available_help'] = 'IPv6 is not available for this server.';
$lang['VirtfusionDirectProvisioningMod.password_result.heading'] = 'Password Reset Complete';
$lang['VirtfusionDirectProvisioningMod.password_result.notice'] = 'VirtFusion confirmed that the password reset completed. Store the new password now; it may not be displayed again.';
$lang['VirtfusionDirectProvisioningMod.password_result.pending_heading'] = 'Password Reset In Progress';
$lang['VirtfusionDirectProvisioningMod.password_result.pending_notice'] = 'VirtFusion generated the expected password below, but the reset job has not finished yet. The password may not work until the job completes and the server restarts.';
$lang['VirtfusionDirectProvisioningMod.password_result.failed_heading'] = 'Password Reset Failed';
$lang['VirtfusionDirectProvisioningMod.password_result.failed_notice'] = 'VirtFusion reported that the password reset job failed. The expected password below may not have been applied. Retry the reset or contact support.';
$lang['VirtfusionDirectProvisioningMod.password_result.unknown_heading'] = 'Password Reset Status Unavailable';
$lang['VirtfusionDirectProvisioningMod.password_result.unknown_notice'] = 'The expected password is shown below, but VirtFusion did not provide a status that could be confirmed. The password may not have been applied.';
$lang['VirtfusionDirectProvisioningMod.password_result.password'] = 'Expected Password';
$lang['VirtfusionDirectProvisioningMod.password_result.checking'] = 'Checking reset status';
$lang['VirtfusionDirectProvisioningMod.action_working.reset_password'] = 'Resetting Password';
$lang['VirtfusionDirectProvisioningMod.action_working.install'] = 'Starting Installation';
$lang['VirtfusionDirectProvisioningMod.action_working.reinstall'] = 'Starting Reinstall';
$lang['VirtfusionDirectProvisioningMod.action_working.wait'] = 'Sending the request to VirtFusion. Please wait.';
$lang['VirtfusionDirectProvisioningMod.action_working.unconfirmed'] = 'The VirtFusion request status could not be confirmed. Refresh the server state before retrying.';
$lang['VirtfusionDirectProvisioningMod.action_result.close'] = 'Close';
$lang['VirtfusionDirectProvisioningMod.password_result.copy'] = 'Copy Password';
$lang['VirtfusionDirectProvisioningMod.password_result.copied'] = 'Copied';
$lang['VirtfusionDirectProvisioningMod.password_result.saved'] = 'I have saved this password';
$lang['VirtfusionDirectProvisioningMod.build_progress.reinstalling'] = 'Reinstalling operating system';
$lang['VirtfusionDirectProvisioningMod.build_progress.installing'] = 'Installing operating system';
$lang['VirtfusionDirectProvisioningMod.build_progress.ssh_wait'] = 'You selected SSH key authentication. Please wait while VirtFusion installs this server.';
$lang['VirtfusionDirectProvisioningMod.build_progress.ssh_reinstall_wait'] = 'You selected SSH key authentication. Please wait while VirtFusion reinstalls this server.';
$lang['VirtfusionDirectProvisioningMod.build_progress.password_wait'] = 'Password login was selected. Save the generated password below while VirtFusion installs this server.';
$lang['VirtfusionDirectProvisioningMod.build_progress.password_reinstall_wait'] = 'Password login was selected. Save the generated password below while VirtFusion reinstalls this server.';
$lang['VirtfusionDirectProvisioningMod.build_progress.password'] = 'Your password is:';
$lang['VirtfusionDirectProvisioningMod.build_progress.checking'] = 'Checking installation status';
$lang['VirtfusionDirectProvisioningMod.build_progress.complete'] = 'Installation complete';
$lang['VirtfusionDirectProvisioningMod.build_progress.reinstall_complete'] = 'Reinstallation complete';
$lang['VirtfusionDirectProvisioningMod.build_progress.complete_hint'] = 'VirtFusion has finished installing this server.';
$lang['VirtfusionDirectProvisioningMod.build_progress.refresh'] = 'Refresh server details';
$lang['VirtfusionDirectProvisioningMod.vnc.heading'] = 'VNC Console';
$lang['VirtfusionDirectProvisioningMod.vnc.connecting'] = 'Connecting...';
$lang['VirtfusionDirectProvisioningMod.vnc.connected'] = 'Connected';
$lang['VirtfusionDirectProvisioningMod.vnc.disconnected'] = 'Disconnected';
$lang['VirtfusionDirectProvisioningMod.vnc.reconnecting'] = 'Connection lost. Reconnecting in 3 seconds...';
$lang['VirtfusionDirectProvisioningMod.vnc.failed'] = 'The VNC connection failed.';
$lang['VirtfusionDirectProvisioningMod.vnc.ready'] = 'The VNC console is ready.';
$lang['VirtfusionDirectProvisioningMod.vnc.reconnect'] = 'Reconnect';
$lang['VirtfusionDirectProvisioningMod.vnc.keyboard'] = 'Keyboard';
$lang['VirtfusionDirectProvisioningMod.vnc.ctrl_alt_del'] = 'Send Ctrl+Alt+Del';
$lang['VirtfusionDirectProvisioningMod.vnc.fullscreen'] = 'Full Screen';
$lang['VirtfusionDirectProvisioningMod.vnc.exit_fullscreen'] = 'Exit Full Screen';
$lang['VirtfusionDirectProvisioningMod.vnc.fit_window'] = 'Fit to Window';
$lang['VirtfusionDirectProvisioningMod.vnc.view_only'] = 'View Only';
$lang['VirtfusionDirectProvisioningMod.vnc.resize_session'] = 'Resize Remote Display';
$lang['VirtfusionDirectProvisioningMod.vnc.quality'] = 'Quality';
$lang['VirtfusionDirectProvisioningMod.vnc.quality_fast'] = 'Fast';
$lang['VirtfusionDirectProvisioningMod.vnc.quality_balanced'] = 'Balanced';
$lang['VirtfusionDirectProvisioningMod.vnc.quality_best'] = 'Best';
$lang['VirtfusionDirectProvisioningMod.vnc.screenshot'] = 'Screenshot';
$lang['VirtfusionDirectProvisioningMod.vnc.screenshot_saved'] = 'Screenshot saved.';
$lang['VirtfusionDirectProvisioningMod.vnc.screenshot_failed'] = 'The screenshot could not be created.';
$lang['VirtfusionDirectProvisioningMod.vnc.clipboard'] = 'Clipboard';
$lang['VirtfusionDirectProvisioningMod.vnc.clipboard_placeholder'] = 'Enter text to place on the remote clipboard or type into the active remote window.';
$lang['VirtfusionDirectProvisioningMod.vnc.clipboard_help'] = 'Send Clipboard requires guest clipboard support. Send as Keys works at login screens and terminals.';
$lang['VirtfusionDirectProvisioningMod.vnc.send_clipboard'] = 'Send Clipboard';
$lang['VirtfusionDirectProvisioningMod.vnc.send_keys'] = 'Send as Keys';
$lang['VirtfusionDirectProvisioningMod.vnc.send_keys_empty'] = 'Enter text before sending keys.';
$lang['VirtfusionDirectProvisioningMod.vnc.send_keys_typing'] = 'Typing text into the remote window...';
$lang['VirtfusionDirectProvisioningMod.vnc.send_keys_sent'] = 'Text sent as keystrokes.';
$lang['VirtfusionDirectProvisioningMod.vnc.copy_clipboard'] = 'Copy to Device';
$lang['VirtfusionDirectProvisioningMod.vnc.clipboard_received'] = 'Remote clipboard received.';
$lang['VirtfusionDirectProvisioningMod.vnc.clipboard_sent'] = 'Clipboard sent to the server.';
$lang['VirtfusionDirectProvisioningMod.vnc.clipboard_copied'] = 'Clipboard copied to this device.';
$lang['VirtfusionDirectProvisioningMod.vnc.open_virtfusion'] = 'Open in VirtFusion';
$lang['VirtfusionDirectProvisioningMod.vnc.close'] = 'Close and Disable VNC';
$lang['VirtfusionDirectProvisioningMod.build_reconciliation_required'] = 'The automatic build result could not be confirmed. The server was retained so it remains manageable; check its build state in VirtFusion before rebuilding or canceling it.';
$lang['VirtfusionDirectProvisioningMod.tasks.pending_restart'] = 'These actions are outstanding. Some require a restart. Check failed actions in VirtFusion.';
$lang['VirtfusionDirectProvisioningMod.tasks.building'] = 'VirtFusion is building or updating this server. Please wait for it to finish. You can still open the VirtFusion control panel.';
$lang['VirtfusionDirectProvisioningMod.tasks.refreshing'] = 'Checking again in 5 seconds';
$lang['VirtfusionDirectProvisioningMod.confirm.power'] = 'Are you sure you want to perform this power action?';
$lang['VirtfusionDirectProvisioningMod.confirm.reset_password'] = 'Resetting the password will restart this server. Existing SSH configuration may not be updated. The new password will be displayed once on this page and may also be emailed. Continue?';
$lang['VirtfusionDirectProvisioningMod.confirm.reinstall'] = 'Reinstalling permanently erases all data on this server. Are you sure you want to continue?';
$lang['VirtfusionDirectProvisioningMod.confirm.heading'] = 'Confirm Action';
$lang['VirtfusionDirectProvisioningMod.confirm.cancel'] = 'Cancel';
$lang['VirtfusionDirectProvisioningMod.confirm.continue'] = 'Continue';


// Manage IP Address
$lang['VirtfusionDirectProvisioningMod.ipAddresses'] = 'IP Addresses';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.main'] = 'Main IP Address';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6'] = 'IPv6 Address';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv4'] = 'IPv4 Addresses';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_blocks'] = 'IPv6 Addresses';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_available'] = 'IPv6 is available for this service but is not enabled on this server.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.enable_ipv6'] = 'Enable IPv6';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_not_assigned'] = 'Not assigned yet';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_enabled'] = 'IPv6 enabled.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_unavailable'] = 'IPv6 is not available for this server.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_already_enabled'] = 'IPv6 is already enabled on this server.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_busy'] = 'Another IPv6 update is already running. Refresh before retrying.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_enable_failed'] = 'VirtFusion could not attach an IPv6 subnet.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_refresh_failed'] = 'The IPv6 change was submitted, but the server state could not be confirmed. Refresh before retrying.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_forbidden'] = 'Only staff can enable IPv6.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_disable_forbidden'] = 'IPv6 cannot be disabled from this page.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove'] = 'Remove IP';

$lang['VirtfusionDirectProvisioningMod.ipAddresses.ipv6_refresh'] = 'Refresh IPv6';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.none'] = 'None assigned';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.removed'] = 'IP address removed. Billing options are unchanged.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove_confirm'] = 'Remove this IP address? Billing options will stay unchanged.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove_main_confirm'] = 'Remove the main IP address? This is an administrator override and may make the server unreachable. Billing options will stay unchanged.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.set_primary'] = 'Set as primary';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.primary_confirm'] = 'Make this the primary IPv4 address? This changes the address order only. Check the network configuration in the guest OS.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.primary_forbidden'] = 'Only staff can change the primary IPv4 address.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.primary_updated'] = 'Primary IPv4 address updated.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.order_failed'] = 'VirtFusion did not confirm the IPv4 order change. Refresh before retrying.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.order_unconfirmed'] = 'Could not verify the new address order. Check the network in VirtFusion.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.main_badge'] = 'Main';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove_changed'] = 'This address assignment or its primary status has changed. Refresh the page and verify the selected address.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove_invalid'] = 'The selected IPv4 address is unavailable.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove_forbidden'] = 'This service does not allow client IP removal.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.remove_failed'] = 'VirtFusion could not remove the IP address.';
$lang['VirtfusionDirectProvisioningMod.ipAddresses.update_failed'] = 'The remote IP configuration changed, but Blesta could not update its service record.';

// Package Fields
$lang['VirtfusionDirectProvisioningMod.package_fields.service_type'] = 'Product Type';
$lang['VirtfusionDirectProvisioningMod.package_fields.service_type.server'] = 'VirtFusion Server';
$lang['VirtfusionDirectProvisioningMod.package_fields.service_type.traffic_block'] = 'Traffic Block';
$lang['VirtfusionDirectProvisioningMod.package_fields.hypervisor_group_id'] = 'Hypervisor Group ID';
$lang['VirtfusionDirectProvisioningMod.package_fields.default_ipv4'] = 'Default IPv4';
$lang['VirtfusionDirectProvisioningMod.package_fields.package_id'] = 'Package ID';
$lang['VirtfusionDirectProvisioningMod.package_fields.cpu_throttle'] = 'CPU Throttle (%)';
$lang['VirtfusionDirectProvisioningMod.package_fields.cpu_throttle.help_text'] = 'Optional CPU throttle from 0 to 99 applied when the server is created. Leave blank to leave throttling to VirtFusion; 0 removes any existing throttle.';
$lang['VirtfusionDirectProvisioningMod.package_fields.traffic_block_gb'] = 'Block Size (GB or GiB)';
$lang['VirtfusionDirectProvisioningMod.package_fields.traffic_block_gb.help_text'] = 'The default Traffic Block capacity provisioned by this package.';

// Service Extras
$lang['VirtfusionDirectProvisioningMod.service_extra.period_heading'] = 'Estimated traffic reset date: %1$s';
$lang['VirtfusionDirectProvisioningMod.service_extra.period_notice'] = 'This is a preview. Once activated, the Traffic Block will remain valid until this reset date.';

// Option Fields

// Cron Tasks

$lang['VirtfusionDirectProvisioningMod.row_meta.debug'] = 'Log validation fields';
$lang['VirtfusionDirectProvisioningMod.row_meta.debug.help_text'] = 'Log recognized field names for HTTP 422 responses. Values and response bodies are excluded.';
$lang['VirtfusionDirectProvisioningMod.!error.ipv4.reconcile'] = 'Could not confirm the IPv4 quantity. Refresh the addresses and compare the primary interface with the service options before retrying.';
$lang['VirtfusionDirectProvisioningMod.build_progress.failed'] = 'Installation failed';
$lang['VirtfusionDirectProvisioningMod.build_progress.failed_hint'] = 'Check the server tasks in VirtFusion before retrying.';
$lang['VirtfusionDirectProvisioningMod.vnc.retry_disable'] = 'VNC may still be enabled. Retry disabling VNC';

$lang['VirtfusionDirectProvisioningMod.!error.traffic_block.unlimited'] = 'Traffic Blocks cannot be added to an unlimited allowance.';
$lang['VirtfusionDirectProvisioningMod.tasks.failed'] = 'Failed:';

// VF 8 server tools
$lang['VirtfusionDirectProvisioningMod.firewall.title'] = 'Firewall';
$lang['VirtfusionDirectProvisioningMod.firewall.owner'] = 'Client firewall access';
$lang['VirtfusionDirectProvisioningMod.firewall.owner_help'] = 'This server-level VirtFusion setting allows the server owner to manage unlocked firewall rules in the client area. The global VirtFusion client firewall setting must also be enabled.';
$lang['VirtfusionDirectProvisioningMod.firewall.rules'] = 'Rules';
$lang['VirtfusionDirectProvisioningMod.firewall.user_rules'] = 'User rules';
$lang['VirtfusionDirectProvisioningMod.firewall.priority_help_admin'] = 'Managed rules use priority 500-1000. They always run before user rules.';
$lang['VirtfusionDirectProvisioningMod.firewall.admin_locked_help'] = 'Rules created here are locked provider rules and always run before user rules.';
$lang['VirtfusionDirectProvisioningMod.firewall.unmatched_allowed'] = 'Traffic that matches no rule is allowed.';
$lang['VirtfusionDirectProvisioningMod.firewall.managed_rules'] = 'Managed rules';
$lang['VirtfusionDirectProvisioningMod.firewall.empty_custom'] = 'No custom rules on this interface.';
$lang['VirtfusionDirectProvisioningMod.firewall.primary'] = 'Primary';
$lang['VirtfusionDirectProvisioningMod.firewall.secondary'] = 'Secondary';
$lang['VirtfusionDirectProvisioningMod.firewall.pending'] = 'Changes pending';
$lang['VirtfusionDirectProvisioningMod.firewall.enable'] = 'Enable firewall';
$lang['VirtfusionDirectProvisioningMod.firewall.disable'] = 'Disable firewall';
$lang['VirtfusionDirectProvisioningMod.firewall.apply'] = 'Apply changes';
$lang['VirtfusionDirectProvisioningMod.firewall.grant'] = 'Allow owner';
$lang['VirtfusionDirectProvisioningMod.firewall.revoke'] = 'Revoke access';
$lang['VirtfusionDirectProvisioningMod.firewall.priority'] = 'Priority';
$lang['VirtfusionDirectProvisioningMod.firewall.any'] = 'Any';
$lang['VirtfusionDirectProvisioningMod.firewall.rank'] = 'Order';
$lang['VirtfusionDirectProvisioningMod.firewall.rank_help'] = '1 runs first.';
$lang['VirtfusionDirectProvisioningMod.firewall.address_help'] = 'Blank matches any address. CIDR is supported, e.g. 203.0.113.0/24 or 2001:db8::/64.';
$lang['VirtfusionDirectProvisioningMod.firewall.port_help'] = 'Blank matches any port. Ports apply to TCP, UDP and SCTP only, e.g. 443 or 8000-8010.';
$lang['VirtfusionDirectProvisioningMod.firewall.source'] = 'Source';
$lang['VirtfusionDirectProvisioningMod.firewall.destination'] = 'Destination';
$lang['VirtfusionDirectProvisioningMod.firewall.rule_action'] = 'Action';
$lang['VirtfusionDirectProvisioningMod.firewall.empty'] = 'No rules on this interface.';
$lang['VirtfusionDirectProvisioningMod.firewall.native_only'] = 'Requires native nft';
$lang['VirtfusionDirectProvisioningMod.firewall.delete'] = 'Delete';
$lang['VirtfusionDirectProvisioningMod.firewall.add'] = 'Add rule';
$lang['VirtfusionDirectProvisioningMod.firewall.new_rule'] = 'New rule';
$lang['VirtfusionDirectProvisioningMod.firewall.save_rule'] = 'Save rule';
$lang['VirtfusionDirectProvisioningMod.firewall.attach_submit'] = 'Attach';
$lang['VirtfusionDirectProvisioningMod.firewall.close'] = 'Close';
$lang['VirtfusionDirectProvisioningMod.firewall.direction'] = 'Direction';
$lang['VirtfusionDirectProvisioningMod.firewall.protocol'] = 'Protocol';
$lang['VirtfusionDirectProvisioningMod.firewall.ipType'] = 'IP version';
$lang['VirtfusionDirectProvisioningMod.firewall.locked'] = 'Provider lock';
$lang['VirtfusionDirectProvisioningMod.firewall.advanced'] = 'Native filter options';
$lang['VirtfusionDirectProvisioningMod.firewall.icmp_type'] = 'ICMP type';
$lang['VirtfusionDirectProvisioningMod.firewall.icmp_code'] = 'ICMP code';
$lang['VirtfusionDirectProvisioningMod.firewall.rate'] = 'New connections';
$lang['VirtfusionDirectProvisioningMod.firewall.per'] = 'Per';
$lang['VirtfusionDirectProvisioningMod.firewall.burst'] = 'Burst';
$lang['VirtfusionDirectProvisioningMod.firewall.second'] = 'Second';
$lang['VirtfusionDirectProvisioningMod.firewall.minute'] = 'Minute';
$lang['VirtfusionDirectProvisioningMod.firewall.per_source'] = 'Per source';
$lang['VirtfusionDirectProvisioningMod.firewall.rule_help'] = 'Rules run in order; the first match decides.';
$lang['VirtfusionDirectProvisioningMod.firewall.attach'] = 'Attach ruleset';
$lang['VirtfusionDirectProvisioningMod.firewall.ruleset_id'] = 'VirtFusion ruleset ID';
$lang['VirtfusionDirectProvisioningMod.firewall.attach_help'] = 'Copy locked rules without replacing other rules. A matching owner rule becomes locked. This does not enable the firewall.';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_attach'] = 'Attach this ruleset and take over any matching owner rules?';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_disable'] = 'Disable filtering on this interface? This may expose services.';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_enable'] = 'Enable the stored firewall rules on this interface?';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_delete'] = 'Remove this rule from the stored firewall configuration?';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_apply'] = 'Apply all pending changes to this interface? Current connections may be interrupted.';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_grant'] = 'Allow the server owner to manage unlocked firewall rules?';
$lang['VirtfusionDirectProvisioningMod.firewall.confirm_revoke'] = 'Revoke firewall management for this server owner?';
$lang['VirtfusionDirectProvisioningMod.firewall.unavailable'] = 'Firewall data is unavailable. Check the server, selected interface and API permissions.';
$lang['VirtfusionDirectProvisioningMod.firewall.denied'] = 'Firewall management is unavailable for this account or selection. Refresh and verify ownership and permissions.';
$lang['VirtfusionDirectProvisioningMod.firewall.invalid'] = 'Check the address family, port range and protocol. Reject requires outbound traffic. Rate limits require a single direction and an allow rule.';
$lang['VirtfusionDirectProvisioningMod.firewall.busy'] = 'Another firewall update is running. Refresh before trying again.';
$lang['VirtfusionDirectProvisioningMod.firewall.saved_applied'] = 'Saved and applied. Some rules may need a server restart from the control panel.';
$lang['VirtfusionDirectProvisioningMod.firewall.saved'] = 'Saved, but applying it was not confirmed. Try Apply changes again; a server restart may also be needed from the control panel.';
$lang['VirtfusionDirectProvisioningMod.firewall.applied'] = 'The hypervisor confirmed the firewall was applied.';
$lang['VirtfusionDirectProvisioningMod.firewall.owner_saved'] = 'Client firewall access updated. The global VirtFusion client firewall setting must also be enabled.';
$lang['VirtfusionDirectProvisioningMod.firewall.duplicate'] = 'An identical rule already exists. No second rule was added.';
$lang['VirtfusionDirectProvisioningMod.firewall.promoted'] = 'The matching owner rule was converted to a locked provider rule.';
$lang['VirtfusionDirectProvisioningMod.firewall.unknown'] = 'The result could not be confirmed. Refresh the interface and check the saved rules and pending changes before retrying.';
$lang['VirtfusionDirectProvisioningMod.firewall.refused'] = 'VirtFusion rejected the request.';
$lang['VirtfusionDirectProvisioningMod.firewall.not_applied'] = 'The hypervisor did not apply the filter. Saved changes remain. Check the host before applying again.';
$lang['VirtfusionDirectProvisioningMod.server_tasks.title'] = 'Server tasks';
$lang['VirtfusionDirectProvisioningMod.server_tasks.help'] = 'The latest 20 items in each list for this server. Deferred actions may wait for a power transition.';
$lang['VirtfusionDirectProvisioningMod.server_tasks.queue'] = 'Queue';
$lang['VirtfusionDirectProvisioningMod.server_tasks.actions'] = 'Deferred actions';
$lang['VirtfusionDirectProvisioningMod.server_tasks.id'] = 'ID';
$lang['VirtfusionDirectProvisioningMod.server_tasks.action'] = 'Action';
$lang['VirtfusionDirectProvisioningMod.server_tasks.state'] = 'State';
$lang['VirtfusionDirectProvisioningMod.server_tasks.progress'] = 'Progress';
$lang['VirtfusionDirectProvisioningMod.server_tasks.requires'] = 'Stage and triggers';
$lang['VirtfusionDirectProvisioningMod.server_tasks.updated'] = 'Last updated';
$lang['VirtfusionDirectProvisioningMod.server_tasks.empty'] = 'No items.';
$lang['VirtfusionDirectProvisioningMod.server_tasks.unavailable'] = 'This list could not be loaded.';
