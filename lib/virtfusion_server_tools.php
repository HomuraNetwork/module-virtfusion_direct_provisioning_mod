<?php

trait VirtfusionModServerTools
{
    private function toolsContext($package, $service)
    {
        if ($this->isTrafficBlockPackage($package)) {
            return null;
        }
        $fields = $this->normalizeLegacyServiceFields($this->serviceFieldsToObject($service->fields ?? []));
        $id = filter_var($fields->virtfusion_server_id ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $row = $this->serviceRow($service, $package);
        return $id && $row ? [$row, $id, $this->getServerApiFromRow($row)] : null;
    }

    private function toolsView($name, array $values, string $portal = '')
    {
        $this->view = new View($name, 'default');
        $this->view->base_uri = $this->base_uri;
        $this->view->setDefaultView('components' . DS . 'modules' . DS . 'virtfusion_direct_provisioning_mod' . DS);
        // Blesta 6.1 CORE-5879 for plugins: when the active template ships its own
        // view directory (e.g. Meridian), prefer a matching file in
        // views/<template>/ and keep falling back to views/default/ otherwise.
        $theme_dir = $this->moduleThemeDir($portal);
        if ($theme_dir !== null
            && file_exists(
                (defined('ROOTWEBDIR') ? ROOTWEBDIR : '')
                . 'components' . DS . 'modules' . DS . 'virtfusion_direct_provisioning_mod' . DS
                . 'views' . DS . $theme_dir . DS . $name . '.pdt'
            )) {
            $this->view->setView($name, $theme_dir);
        }
        // Static assets always come from views/default/, even when a template
        // specific view directory overrides the template itself.
        $values += [
            'fw_asset_dir' => (defined('WEBDIR') ? WEBDIR : '/')
                . 'components/modules/virtfusion_direct_provisioning_mod/views/default/'
        ];
        Loader::loadHelpers($this, ['Form', 'Html']);
        foreach ($values as $key => $value) {
            $this->view->set($key, $value);
        }
        return $this->view->fetch();
    }

    private function moduleThemeDir(string $portal)
    {
        if ($portal === '' || !class_exists('\\Blesta\\Core\\Util\\Common\\Classes\\Controller')) {
            return null;
        }
        $dir = null;
        try {
            $dir = \Blesta\Core\Util\Common\Classes\Controller::getThemeDir($portal);
        } catch (Throwable $e) {
            $dir = null;
        }
        return is_string($dir) && preg_match('/^[a-z][a-z0-9_]*$/i', $dir) && $dir !== 'default'
            ? $dir : null;
    }

    private function toolsData($reply)
    {
        return $this->apiRequestSucceeded($reply, [200])
            ? (json_decode((string) ($reply['response'] ?? ''))->data ?? null) : null;
    }

    public function tabAdminServerTasks($package, $service, $get = null, $post = null, $files = null)
    {
        $lists = ['queue' => null, 'actions' => null];
        if ($context = $this->toolsContext($package, $service)) {
            [, $id, $api] = $context;
            foreach (['queue' => 'getServerQueue', 'actions' => 'getServerActions'] as $key => $method) {
                try {
                    $items = $this->toolsData($api->{$method}($id));
                    if (!is_array($items)) {
                        continue;
                    }
                    $lists[$key] = [];
                    foreach ($items as $item) {
                        if (!is_object($item) || (int) ($item->serverId ?? ($key === 'queue' ? 0 : $id)) !== $id) {
                            continue;
                        }
                        // Omit the raw output, payload and job metadata.
                        $lists[$key][] = array_intersect_key((array) $item, array_flip([
                            'id', 'action', 'state', 'progress', 'runStage', 'requires', 'updated'
                        ]));
                    }
                } catch (Throwable $e) {
                    // One missing endpoint should not hide the other list.
                }
            }
        }
        return $this->toolsView('server_tasks', ['lists' => $lists]);
    }

    private function ownerMayManageFirewall($service, $server)
    {
        return ($service->status ?? '') === 'active'
            && ($server->firewallUser ?? null) === true
            && (int) ($service->client_id ?? 0) > 0
            && (string) ($server->owner->extRelationId ?? '') === (string) $service->client_id
            && empty($server->suspended) && empty($server->owner->suspended);
    }

    public function getClientServiceTabs($service)
    {
        $tabs = parent::getClientServiceTabs($service);
        // Manage JSON responses never render a tab bar. Avoid a second server read on every poll.
        if (!isset($tabs['tabManage']) || ($service->status ?? '') !== 'active'
            || $this->manageJsonResponseType($_GET, $_POST) !== null) {
            return $tabs;
        }

        try {
            $context = $this->toolsContext($service->package ?? null, $service);
            if ($context) {
                [, $id, $api] = $context;
                $server = $this->toolsData($api->get($id));
                if ((int) ($server->id ?? 0) === $id && $this->ownerMayManageFirewall($service, $server)) {
                    $tabs['tabFirewall'] = Language::_('VirtfusionDirectProvisioningMod.firewall.title', true);
                }
            }
        } catch (Throwable $e) {
            // A failed permission lookup must not take down the other service tabs.
        }
        return $tabs;
    }

    public function tabAdminFirewall($package, $service, $get = null, $post = null, $files = null)
    {
        return $this->toolsView('admin_firewall', $this->firewallPage($package, $service, (array) $post, true), 'admin');
    }

    public function tabFirewall($package, $service, $get = null, $post = null, $files = null)
    {
        return $this->toolsView('firewall', $this->firewallPage($package, $service, (array) $post, false), 'client');
    }

    private function firewallPage($package, $service, array $post, bool $admin)
    {
        $unavailable = ['notice' => 'unavailable', 'level' => 'warning'];
        $denied = ['notice' => 'denied', 'level' => 'warning'];
        $lock = null;
        $result = [];
        $writing = false;
        try {
            $context = $this->toolsContext($package, $service);
            if (!$context) {
                return $unavailable;
            }
            [$row, $id, $api] = $context;
            $op = $post['vf_op'] ?? 'view';
            if (!is_string($op) || !in_array($op, [
                'view', 'add', 'delete', 'apply',
                'enable', 'disable', 'grant', 'revoke', 'attach'
            ], true) || (!$admin && in_array($op, ['grant', 'revoke', 'attach'], true))) {
                return $denied;
            }
            $mutate = !in_array($op, ['view'], true);
            if ($mutate) {
                $lock = $this->acquireOperationLock('firewall', $row->id, $id);
                if (!$lock) {
                    return ['notice' => 'busy', 'level' => 'warning'];
                }
            }
            $server = $this->toolsData($api->get($id));
            if ((int) ($server->id ?? 0) !== $id) {
                return $unavailable;
            }
            $owner = $server->firewallUser ?? null;
            // Recheck live permissions after acquiring the write lock, independent of tab visibility.
            if (!$admin && !$this->ownerMayManageFirewall($service, $server)) {
                return $denied;
            }
            // The owner grant belongs to the server. Staff can revoke it even without a readable NIC.
            if ($admin && in_array($op, ['grant', 'revoke'], true)) {
                if (!is_bool($owner)) {
                    return $unavailable;
                }
                $writing = true;
                $reply = $api->setFirewallOwner($id, $op === 'grant');
                $result = $this->firewallResult($op, $reply);
                $this->log($row->meta->hostname . '| firewall ' . $op, $this->httpSummary($reply)
                    . ' server=' . $id . ' actor=staff', 'output', $result['level'] === 'success');
                $this->releaseOperationLock($lock);
                $lock = null;
                $fresh = $this->firewallPage($package, $service, [], true);
                if (!isset($fresh['nic'])) {
                    $result['refresh_failed'] = true;
                }
                return $result + $fresh;
            }
            if ($admin) {
                $unavailable += compact('admin', 'owner');
            }
            $engine = $server->hypervisor->nfType ?? null;
            $native = in_array($engine, [2, 3, 4, 5], true);
            $interfaces = $this->toolsData($api->getInterfaces($id));
            if (!is_array($interfaces)) {
                return $unavailable;
            }
            $nics = [];
            $roles = [];
            foreach ($interfaces as $item) {
                $role = $item->role ?? '';
                $tag = $item->tag ?? '';
                if (!in_array($role, ['primary', 'secondary'], true) || !is_string($tag)
                    || !preg_match('/^[0-9]{10}$/D', $tag) || isset($nics[$tag])) {
                    return $unavailable;
                }
                $roles[$role] = ($roles[$role] ?? 0) + 1;
                if (!$admin && ($engine === 0 || empty($item->enabled)
                    || preg_match('/macvtap|ovs|openvswitch/i', $item->hypervisorNetwork->type ?? ''))) {
                    continue;
                }
                $nics[$tag] = (object) [
                    'tag' => $tag, 'role' => $role, 'name' => $item->name ?? '',
                    'id' => (int) ($item->id ?? 0), 'enabled' => $item->firewallEnabled ?? null,
                    'pending' => $item->firewallPending ?? null
                ];
            }
            $tag = $post['vf_nic'] ?? ($mutate ? null : (string) array_key_first($nics));
            if (!is_string($tag) || !isset($nics[$tag])) {
                return $unavailable;
            }
            $nic = $nics[$tag];
            $rules = $this->toolsData($api->getFirewallRules($id, $tag));
            if (!is_array($rules)) {
                return $unavailable;
            }
            $locked = false;
            $byId = [];
            foreach ($rules as $rule) {
                $ruleId = (int) ($rule->id ?? 0);
                if ($ruleId < 1 || isset($byId[$ruleId])) {
                    return $unavailable;
                }
                $byId[$ruleId] = $rule;
                // Some list responses omit locked. Protect that rule without hiding unrelated rules.
                if (($rule->locked ?? null) !== false || isset($rule->rulesetId)) {
                    $locked = true;
                }
            }
            $switchable = $roles[$nic->role] === 1 && is_bool($nic->enabled) && ($admin || !$locked || !$nic->enabled);
            if ($mutate) {
                if (!$admin && $op === 'apply' && $nic->pending !== true) {
                    return $denied;
                }
                if ($nic->id < 1 || ($post['vf_interface_id'] ?? '') !== (string) $nic->id) {
                    return $denied;
                }
                $ruleId = $post['rule_id'] ?? '';
                $rule = is_string($ruleId) ? ($byId[$ruleId] ?? null) : null;
                if ($op === 'delete' && (!$rule
                    || (!$admin && (($rule->locked ?? null) !== false || isset($rule->rulesetId))))) {
                    return $denied;
                }
                if (($op === 'enable' || $op === 'disable') && (!$switchable
                    || ($op === 'disable' && !$admin && $locked))) {
                    return $denied;
                }
                $payload = $op === 'add' ? $this->firewallRuleInput($post, $admin, $native) : null;
                $set = filter_var($post['ruleset_id'] ?? '', FILTER_VALIDATE_INT);
                if (($op === 'add' && !$payload) || ($op === 'attach' && $set < 1)) {
                    $result = ['notice' => 'invalid', 'level' => 'danger'];
                } else {
                    $writing = true;
                    $reply = match ($op) {
                        'enable', 'disable' => $api->setFirewallEnabled($id, $nic->role, $op === 'enable'),
                        'add' => $api->addFirewallRule($id, $tag, $payload),
                        'delete' => $api->deleteFirewallRule($id, $tag, (int) $ruleId),
                        'attach' => $api->attachFirewallRuleset($id, $tag, $set),
                        'apply' => $api->applyFirewall($id, $tag)
                    };
                    $result = $this->firewallResult($op, $reply);
                    $this->log($row->meta->hostname . '| firewall ' . $op, $this->httpSummary($reply)
                        . ' server=' . $id . ' interface=' . $nic->id . ' actor=' . ($admin ? 'staff' : 'owner'),
                        'output', $result['level'] === 'success');
                    // Saving a rule change applies it right away; some rules may still
                    // require a restart from the VirtFusion control panel.
                    if ($result['level'] === 'success'
                        && in_array($op, ['enable', 'disable', 'add', 'delete', 'attach'], true)) {
                        $apply_reply = $api->applyFirewall($id, $tag);
                        $apply_result = $this->firewallResult('apply', $apply_reply);
                        $this->log($row->meta->hostname . '| firewall apply', $this->httpSummary($apply_reply)
                            . ' server=' . $id . ' interface=' . $nic->id . ' actor=' . ($admin ? 'staff' : 'owner'),
                            'output', $apply_result['level'] === 'success');
                        $result = $apply_result['level'] === 'success'
                            ? ['level' => 'success', 'notice' => 'saved_applied']
                            : ['level' => 'warning', 'notice' => 'saved'];
                    }
                    $this->releaseOperationLock($lock);
                    $lock = null;
                    $fresh = $this->firewallPage($package, $service, ['vf_nic' => $tag], $admin);
                    if (!isset($fresh['nic'])) {
                        $result['refresh_failed'] = true;
                    }
                    return $result + $fresh;
                }
            }
            $draft = $op === 'add' ? array_filter($post, 'is_string') : [];
            return $result + compact('draft', 'admin', 'nics', 'nic', 'rules', 'owner', 'native', 'switchable');
        } catch (Throwable $e) {
            return $writing ? ['level' => 'warning', 'notice' => 'unknown'] : $unavailable;
        } finally {
            if ($lock) {
                $this->releaseOperationLock($lock);
            }
        }
    }

    private function firewallResult($op, $reply)
    {
        $http = (int) ($reply['info']['http_code'] ?? 0);
        $body = json_decode((string) ($reply['response'] ?? ''));
        if ($op === 'apply' && ($body->applied ?? null) === false) {
            return ['level' => 'danger', 'notice' => 'not_applied'];
        }
        if ($http === 0 || $http >= 500 || ($op === 'apply' && $http === 200 && ($body->applied ?? null) !== true)) {
            return ['level' => 'warning', 'notice' => 'unknown'];
        }
        $expected = match ($op) {
            'delete' => [200, 204], 'add' => [200, 201], default => [200]
        };
        if (!in_array($http, $expected, true)) {
            return ['level' => 'danger', 'notice' => 'refused', 'http' => $http];
        }
        if (in_array($op, ['grant', 'revoke'], true)
            && ($body->data->firewallUser ?? null) !== ($op === 'grant')) {
            return ['level' => 'warning', 'notice' => 'unknown'];
        }
        $notice = match ($op) {
            'apply' => 'applied',
            'grant', 'revoke' => 'owner_saved',
            'add' => !empty($body->promoted) ? 'promoted' : ($http === 200 ? 'duplicate' : 'saved'),
            default => 'saved'
        };
        return ['level' => 'success', 'notice' => $notice];
    }

    // Build a single rule from allowed fields only. Never pass a browser-supplied API body through.
    private function firewallRuleInput(array $post, bool $admin, bool $native)
    {
        foreach ($post as $value) {
            if (!is_scalar($value)) {
                return null;
            }
        }
        $protocol = $post['protocol'] ?? '';
        $action = $post['rule_action'] ?? '';
        $direction = $post['direction'] ?? '';
        $priority = filter_var($post['priority'] ?? '', FILTER_VALIDATE_INT);
        // Owners choose a simple 1-10 position; it maps onto the 901-910 tail of the user range.
        if (!$admin && $priority === false && ($post['priority_rank'] ?? '') !== '') {
            $rank = filter_var($post['priority_rank'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
            $priority = $rank === false ? null : 900 + $rank;
        }
        $version = $post['ipType'] ?? '';
        $min_priority = $admin ? 500 : 900;
        $protocols = $admin
            ? ['tcp', 'udp', 'sctp', 'icmp', 'all', 'gre', 'esp', 'ah', 'ipip', 'l2tp']
            : ['tcp', 'udp', 'icmp'];
        $actions = $admin ? ['allow', 'deny', 'reject'] : ['allow', 'deny'];
        if (!in_array($protocol, $protocols, true)
            || (!$native && in_array($protocol, ['gre', 'esp', 'ah', 'ipip', 'l2tp'], true))
            || !in_array($direction, ['in', 'out', 'both'], true)
            || !in_array($action, $actions, true)
            || ($action === 'reject' && (!$native || $direction !== 'out'))
            || !in_array($version, ['4', '6'], true) || $priority < $min_priority || $priority > 1000) {
            return null;
        }
        if (!$admin && (($post['rate'] ?? '') !== '' || ($post['burst'] ?? '') !== ''
            || isset($post['perSource']) || ($post['icmp_type'] ?? '') !== '' || ($post['icmp_code'] ?? '') !== '')) {
            return null;
        }
        $rule = compact('protocol', 'action', 'direction', 'priority') + [
            'ipType' => (int) $version, 'enabled' => true,
            'locked' => $admin
        ];
        foreach (['source', 'destination'] as $side) {
            $address = trim($post[$side . 'Address'] ?? '');
            if ($address !== '') {
                $parts = explode('/', $address, 2);
                if (!filter_var($parts[0], FILTER_VALIDATE_IP, $version === '4' ? FILTER_FLAG_IPV4 : FILTER_FLAG_IPV6)
                    || (isset($parts[1]) && (!ctype_digit($parts[1]) || (int) $parts[1] > ($version === '4' ? 32 : 128)))) {
                    return null;
                }
                $rule[$side . 'Address'] = $address;
            }
            $port = trim($post[$side . 'Port'] ?? '');
            if ($port !== '') {
                if (!in_array($protocol, ['tcp', 'udp', 'sctp'], true)
                    || !preg_match('/^([1-9][0-9]{0,4})(?:-([1-9][0-9]{0,4}))?$/D', $port, $match)
                    || (int) $match[1] > 65535
                    || (isset($match[2]) && ((int) $match[2] > 65535 || (int) $match[2] < (int) $match[1]))) {
                    return null;
                }
                $rule[$side . 'Port'] = $port;
            }
        }
        foreach (['type', 'code'] as $key) {
            $val = $post['icmp_' . $key] ?? '';
            if ($val !== '') {
                if (!$native || $protocol !== 'icmp' || !ctype_digit((string) $val) || (int) $val > 255
                    || ($key === 'code' && !isset($rule['icmp']['type']))) {
                    return null;
                }
                $rule['icmp'][$key] = (int) $val;
            }
        }
        if (($post['rate'] ?? '') !== '' || ($post['burst'] ?? '') !== '' || isset($post['perSource'])) {
            $per = $post['per'] ?? '';
            $rate = filter_var($post['rate'] ?? '', FILTER_VALIDATE_INT);
            if (!$native || $action !== 'allow' || $direction === 'both' || $rate < 1 || $rate > 100000
                || !in_array($per, ['second', 'minute'], true) || (isset($post['perSource']) && $direction !== 'in')) {
                return null;
            }
            $rule['rateLimit'] = ['rate' => $rate, 'per' => $per, 'perSource' => isset($post['perSource'])];
            if (($post['burst'] ?? '') !== '') {
                $burst = filter_var($post['burst'], FILTER_VALIDATE_INT);
                if ($burst < 1 || $burst > 100000) {
                    return null;
                }
                $rule['rateLimit']['burst'] = $burst;
            }
        }
        return $rule;
    }
}
