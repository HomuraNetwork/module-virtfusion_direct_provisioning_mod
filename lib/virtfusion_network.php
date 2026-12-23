<?php

trait VirtfusionModNetwork
{
    private function orderedNetworkItems(array $items)
    {
        usort($items, static function ($left, $right) {
            return ($left->order ?? PHP_INT_MAX) <=> ($right->order ?? PHP_INT_MAX);
        });
        return $items;
    }

    // The server endpoint includes per-subnet enabled flags. The interface inventory does not.
    private function serverNetwork($network)
    {
        $result = (object) [
            'ipv4' => [], 'ipv4_ids' => [], 'primary_candidates' => [], 'main_ipv4' => '', 'ipv6_blocks' => [],
            'ipv6_available_blocks' => [], 'ipv6_addresses' => [], 'ipv6_manageable' => false, 'ipv6_assigned' => false,
            'ipv6_host_available' => false, 'ipv6_available' => false, 'ipv6_entries' => []
        ];
        $interfaces = array_merge(
            $this->orderedNetworkItems((array) ($network->interfaces ?? [])),
            $this->orderedNetworkItems((array) ($network->secondaryInterfaces ?? []))
        );
        foreach ($interfaces as $index => $interface) {
            $enabled = $this->boolValue($interface->enabled ?? false);
            $addresses = $this->orderedNetworkItems((array) ($interface->ipv4 ?? []));
            foreach ($addresses as $ip) {
                $address = trim((string) ($ip->address ?? ''));
                if (!$enabled || (isset($ip->enabled) && !$this->boolValue($ip->enabled))
                    || !filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                    continue;
                }
                if ($index === 0 && !empty($network->interfaces)) {
                    if ($result->main_ipv4 === '') {
                        $result->main_ipv4 = $address;
                    } elseif (!empty($ip->id)) {
                        $result->primary_candidates[] = $address;
                    }
                }
                $result->ipv4[] = $address;
                if (!empty($ip->id)) {
                    $result->ipv4_ids[$address] = (int) $ip->id;
                }
            }
            $primary_interface = $index === 0 && !empty($network->interfaces);
            $interface_ref = $primary_interface ? 'primary'
                : (is_scalar($interface->tag ?? null)
                    && preg_match('/^[0-9]{10}$/D', (string) $interface->tag)
                    ? (string) $interface->tag : 'secondary');
            foreach (($interface->ipv6 ?? []) as $ip) {
                $subnet = trim((string) ($ip->subnet ?? ''));
                $cidr = filter_var($ip->cidr ?? null, FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 0, 'max_range' => 128]]);
                if ($cidr === false || !filter_var($subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
                    continue;
                }
                $block = $subnet . '/' . $cidr;
                $ipv6_enabled = !isset($ip->enabled) || $this->boolValue($ip->enabled);
                $result->ipv6_available_blocks[] = $block;
                $address_list = [];
                foreach ((array) ($ip->addressesDetailed ?? []) as $detail) {
                    if (is_object($detail)) {
                        $addr = $detail->address ?? ($detail->ip ?? null);
                        $prefix = $detail->cidr ?? ($detail->prefix ?? $cidr);
                    } else {
                        $addr = $detail;
                        $prefix = $cidr;
                    }
                    $formatted = $this->formatIpv6Display($addr, $prefix);
                    if ($formatted !== null) {
                        $address_list[] = $formatted;
                    }
                }
                foreach ((array) ($ip->addresses ?? []) as $entry) {
                    if (is_object($entry)) {
                        $addr = $entry->address ?? ($entry->ip ?? null);
                        $prefix = $entry->cidr ?? ($entry->prefix ?? $cidr);
                        $formatted = $this->formatIpv6Display($addr, $prefix);
                    } else {
                        $formatted = $this->formatIpv6Display($entry, $cidr);
                    }
                    if ($formatted !== null) {
                        $address_list[] = $formatted;
                    }
                }
                $address_list = array_values(array_unique($address_list));
                if (empty($address_list)) {
                    $address_list[] = $block;
                }
                foreach ($address_list as $formatted) {
                    $result->ipv6_addresses[] = $formatted;
                }
                $result->ipv6_entries[] = (object) [
                    'id' => (int) ($ip->id ?? 0),
                    'block' => $block,
                    'addresses' => $address_list,
                    'enabled' => $ipv6_enabled,
                    'interface' => $interface_ref,
                    'primary' => $primary_interface
                ];
                if ($enabled && isset($ip->enabled)) {
                    $result->ipv6_manageable = true;
                }
                if ($enabled && $ipv6_enabled) {
                    $result->ipv6_blocks[] = $block;
                }
            }
        }
        foreach (['ipv4', 'ipv6_blocks', 'ipv6_available_blocks', 'ipv6_addresses'] as $key) {
            $result->{$key} = array_values(array_unique($result->{$key}));
        }
        return $result;
    }

    private function formatIpv6Display($address, $prefix = null)
    {
        if (is_object($address) || is_array($address)) {
            return null;
        }
        $address = trim((string) $address);
        if ($address === '') {
            return null;
        }
        if (strpos($address, '/') !== false) {
            [$address, $embedded] = explode('/', $address, 2);
            if ($prefix === null) {
                $prefix = $embedded;
            }
        }
        if (!filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            return null;
        }
        $packed = @inet_pton($address);
        if ($packed === false) {
            return null;
        }
        $display = inet_ntop($packed);
        if ($prefix !== null && $prefix !== '') {
            $prefix = filter_var($prefix, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 128]]);
            if ($prefix !== false) {
                $display .= '/' . $prefix;
            }
        }
        return $display;
    }

    private function hostHasIpv6($server_api, $server_data)
    {
        $hypervisor_id = $server_data->hypervisorId ?? ($server_data->hypervisor->id ?? null);
        if (!filter_var($hypervisor_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            || !method_exists($server_api, 'getHypervisorIpBlocks')) {
            return false;
        }
        try {
            $request = $server_api->getHypervisorIpBlocks((int) $hypervisor_id);
        } catch (\Throwable $e) {
            return false;
        }
        if (!$this->apiRequestSucceeded($request, [200])) {
            return false;
        }
        $blocks = json_decode((string) ($request['response'] ?? ''))->data ?? null;
        if (!is_array($blocks)) {
            return false;
        }

        $primary_network = null;
        $interfaces = $this->orderedNetworkItems((array) ($server_data->network->interfaces ?? []));
        $primary = $interfaces[0] ?? null;
        $network_ref = $primary->hypervisorNetwork ?? ($primary->hypervisorConnectivity->id ?? null);
        if (is_object($network_ref)) {
            $network_ref = $network_ref->id ?? null;
        }
        if (is_numeric($network_ref)) {
            $primary_network = (int) $network_ref;
        }

        foreach ($blocks as $block) {
            if (!is_object($block) || (int) ($block->type ?? 0) !== 6
                || (property_exists($block, 'enabled') && !$this->boolValue($block->enabled))) {
                continue;
            }
            $network = $block->network ?? null;
            $network_id = is_object($network) ? ($network->id ?? null)
                : (is_array($network) ? ($network['id'] ?? null) : $network);
            $network_primary = is_object($network) ? !empty($network->primary)
                : (is_array($network) ? !empty($network['primary']) : false);
            if ($primary_network === null || $network_id === null
                || (int) $network_id === $primary_network || $network_primary) {
                return true;
            }
        }
        return false;
    }

    // Only primary-interface addresses participate in the Blesta quantity option.
    private function interfaceInventory($api, $id)
    {
        $response = $api->getInterfaces($id);
        $interfaces = json_decode((string) ($response['response'] ?? ''))->data ?? null;
        if (!$this->apiRequestSucceeded($response, [200]) || !is_array($interfaces)) {
            return null;
        }
        $inventory = [];
        foreach ($interfaces as $interface) {
            $ref = ($interface->role ?? '') === 'primary' ? 'primary' : (string) ($interface->tag ?? '');
            if (($ref !== 'primary' && !preg_match('/^[0-9]{10}$/D', $ref))
                || isset($inventory[$ref]) || !is_array($interface->ipv4 ?? null)) {
                return null;
            }
            $inventory[$ref] = [];
            $orders = [];
            foreach ($this->orderedNetworkItems($interface->ipv4) as $ip) {
                // The primary address and any tail selected by a quantity decrease require an unambiguous order.
                if ($ref === 'primary' && count($interface->ipv4) > 1) {
                    $order = filter_var($ip->order ?? null, FILTER_VALIDATE_INT);
                    if ($order === false || $order < 0 || isset($orders[$order])) {
                        return null;
                    }
                    $orders[$order] = true;
                }
                if (!filter_var($ip->address ?? '', FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
                    || !filter_var($ip->id ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                    || isset($inventory[$ref][$ip->address]) || in_array((int) $ip->id, $inventory[$ref], true)) {
                    return null;
                }
                $inventory[$ref][$ip->address] = (int) $ip->id;
            }
        }
        return isset($inventory['primary']) ? $inventory : null;
    }

    private function primaryAddressFields(array $addresses)
    {
        return [
            self::PRIMARY_IPV4_FIELD => $addresses[0] ?? '',
            self::SECONDARY_IPV4_FIELD => implode(',', array_slice($addresses, 1))
        ];
    }

    private function removeIPAddress($package, $service, $post, $client = false)
    {
        if ($client) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_forbidden', true);
        }
        $fields = $this->normalizeLegacyServiceFields($this->serviceFieldsToObject($service->fields));
        $row = $this->serviceRow($service, $package);
        $address = trim((string) ($post['ip_address'] ?? ''));
        $id = (int) ($fields->virtfusion_server_id ?? 0);
        if (!$row || $id < 1 || !filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_invalid', true);
        }
        $api = $this->getServerApiFromRow($row);
        $inventory = $this->interfaceInventory($api, $id);
        if ($inventory === null) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_failed', true);
        }
        $matches = array_filter($inventory, static fn($ips) => isset($ips[$address]));
        if (count($matches) !== 1) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_invalid', true);
        }
        $ref = array_key_first($matches);
        // Retain support for old custom templates that posted only the address.
        if ((!empty($post['ip_id']) && (string) $post['ip_id'] !== (string) $inventory[$ref][$address])
            || (isset($post['ip_main']) && (string) $post['ip_main'] !==
                ($address === array_key_first($inventory['primary']) ? '1' : '0'))) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_changed', true);
        }
        $request = $api->detachIpv4($id, $ref, [$inventory[$ref][$address]]);
        $success = $this->apiRequestSucceeded($request, [204]);
        $this->log($row->meta->hostname . '| remove ipv4', $this->httpSummary($request)
            . '; server=' . $id . '; address_id=' . $inventory[$ref][$address], 'output', $success);
        if (!$success) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_failed', true);
        }

        // An address ID identifies a VF assignment, not a purchased Blesta option.
        $after = $this->interfaceInventory($api, $id);
        if ($after === null || isset($after[$ref][$address])) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.update_failed', true);
        }
        return $this->savePrimaryAddresses($service, $after['primary']);
    }

    // Called from tabAdminManage only. Reorder assignments on the primary NIC, never detach an IP.
    private function setPrimaryIpv4($package, $service, array $post)
    {
        $context = $this->toolsContext($package, $service);
        $address = $post['ip_address'] ?? null;
        $invalid = Language::_('VirtfusionDirectProvisioningMod.ipAddresses.remove_changed', true);
        if (!$context || !is_string($address) || !filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return $invalid;
        }
        [$row, $id, $api] = $context;
        $current = $this->interfaceInventory($api, $id)['primary'] ?? [];
        if (!isset($current[$address]) || (string) $current[$address] !== ($post['ip_id'] ?? null)
            || array_key_first($current) !== ($post['previous_main'] ?? null)
            || array_key_first($current) === $address) {
            return $invalid;
        }
        $ordered = [$address => $current[$address]] + $current;
        $request = $api->orderPrimaryIpv4($id, array_values($ordered));
        $ok = $this->apiRequestSucceeded($request, [200]);
        $this->log($row->meta->hostname . '| primary IPv4', $this->httpSummary($request)
            . '; server=' . $id . '; address_id=' . $current[$address], 'output', $ok);
        if (!$ok) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.order_failed', true);
        }
        $after = $this->interfaceInventory($api, $id)['primary'] ?? null;
        if ($after !== $ordered) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.order_unconfirmed', true);
        }
        return $this->savePrimaryAddresses($service, $after);
    }

    private function savePrimaryAddresses($service, array $addresses)
    {
        Loader::loadModels($this, ['Services']);
        foreach ($this->primaryAddressFields(array_keys($addresses)) as $key => $value) {
            $this->Services->editField($service->id, ['key' => $key, 'value' => $value, 'encrypted' => false]);
            if ($this->Services->errors()) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.update_failed', true);
            }
        }
        return '';
    }

    private function saveIpv6Cidr($service, $cidr)
    {
        Loader::loadModels($this, ['Services']);
        $this->Services->editField($service->id, [
            'key' => 'virtfusion_ipv6_cidr',
            'value' => (string) $cidr,
            'encrypted' => false
        ]);
        return $this->Services->errors()
            ? Language::_('VirtfusionDirectProvisioningMod.ipAddresses.update_failed', true) : '';
    }

    private function enableIpv6($package, $service)
    {
        $context = $this->toolsContext($package, $service);
        if (!$context) {
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_unavailable', true);
        }
        [$row, $id, $api] = $context;
        $lock = null;
        try {
            $lock = $this->acquireOperationLock('ipv6', $row->id, $id);
            if (!$lock) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_busy', true);
            }
            $server = $this->toolsData($api->get($id));
            if ((int) ($server->id ?? 0) !== $id) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_unavailable', true);
            }
            $network = $this->serverNetwork($server->network ?? null);
            if (!empty($network->ipv6_blocks)) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_already_enabled', true);
            }
            $host_available = !empty($network->ipv6_available_blocks) || $this->hostHasIpv6($api, $server);
            if (!$host_available) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_unavailable', true);
            }
            $reply = $api->attachIpv6($id, 'primary');
            $success = $this->apiRequestSucceeded($reply, [201]);
            $this->log($row->meta->hostname . '| enable ipv6', $this->httpSummary($reply)
                . '; server=' . $id, 'output', $success);
            if (!$success) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_enable_failed', true);
            }

            $after_response = $api->get($id);
            $after = $this->apiRequestSucceeded($after_response, [200])
                ? (json_decode((string) ($after_response['response'] ?? ''))->data ?? null) : null;
            if (!is_object($after) || (int) ($after->id ?? 0) !== $id) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_refresh_failed', true);
            }
            $after_network = $this->serverNetwork($after->network ?? null);
            if (empty($after_network->ipv6_available_blocks)) {
                return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_refresh_failed', true);
            }
            $cidr = $after_network->ipv6_addresses[0]
                ?? ($after_network->ipv6_blocks[0] ?? ($after_network->ipv6_available_blocks[0] ?? ''));
            return $this->saveIpv6Cidr($service, $cidr);
        } catch (\Throwable $e) {
            $this->setModuleActionException($row, 'ipv6 action', $e);
            return Language::_('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_refresh_failed', true);
        } finally {
            if ($lock) {
                $this->releaseOperationLock($lock);
            }
        }
    }

    private function adjustIpAddresses($module_row, $service_fields, $vars, $package, $service)
    {
        $result = ['service_fields' => $service_fields, 'errors' => ['err_msg' => '']];
        $options = $vars['configoptions'] ?? [];
        $old = [];
        foreach (['ipv4', self::ADDITIONAL_IPV4_OPTION] as $name) {
            $old[$name] = $this->getServiceConfigOptionValue($service, $name);
        }
        // Blesta can submit unchanged options on an unrelated edit.
        if (!isset($options['ipv4']) && !isset($options[self::ADDITIONAL_IPV4_OPTION])) {
            return $result;
        }
        $previous = $this->getIpv4Quantity($package, $old);
        $target = $this->getIpv4Quantity($package, $options + $old);
        if ($previous === $target) {
            return $result;
        }
        if ($target < (int) $package->meta->default_ipv4) {
            $result['errors']['err_msg'] = Language::_('VirtfusionDirectProvisioningMod.!error.configoption.ipv4.package_minimum', true);
            return $result;
        }

        $id = (int) ($service_fields->virtfusion_server_id ?? 0);
        $api = $this->getServerApiFromRow($module_row);
        $inventory = $id > 0 ? $this->interfaceInventory($api, $id) : null;
        $error = Language::_('VirtfusionDirectProvisioningMod.!error.ipv4.reconcile', true);
        if ($inventory === null) {
            $result['errors']['err_msg'] = $error;
            return $result;
        }
        $current = count($inventory['primary']);
        if ($current !== $target) {
            // Refuse an ambiguous automatic adjustment after an out-of-band change.
            if ($current !== $previous) {
                $result['errors']['err_msg'] = $error;
                return $result;
            }
            $add = $target > $current;
            $request = $add
                ? $api->attachIpv4($id, $target - $current)
                : $api->detachIpv4($id, 'primary', array_slice(array_values($inventory['primary']), $target));
            $ok = $this->apiRequestSucceeded($request, [$add ? 201 : 204]);
            $this->log($module_row->meta->hostname . '| IPv4 quantity', $this->httpSummary($request), 'output', $ok);
            $inventory = $ok ? $this->interfaceInventory($api, $id) : null;
            if ($inventory === null || count($inventory['primary']) !== $target) {
                $result['errors']['err_msg'] = $error;
                return $result;
            }
        }
        foreach ($this->primaryAddressFields(array_keys($inventory['primary'])) as $key => $value) {
            $service_fields->{$key} = $value;
        }
        return $result;
    }
}
