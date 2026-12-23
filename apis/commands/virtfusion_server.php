<?php

class VirtfusionServer
{
    private $api;

    public function __construct(VirtfusionApi $api)
    {
        $this->api = $api;
    }

    public function suspend($serverId, array $vars)
    {
        return $this->api->submit('servers/' . $serverId . '/suspend', 'POST', $vars);
    }

    public function unsuspend($serverId, array $vars)
    {
        return $this->api->submit('servers/' . $serverId . '/unsuspend', 'POST', $vars);
    }

    public function cancel($serverId, array $vars)
    {
        return $this->api->submit('servers/' . $serverId, 'DELETE', $vars);
    }

    public function create(array $vars)
    {
        return $this->api->submit('servers', 'POST', $vars);
    }

    public function build($serverId, array $vars)
    {
        return $this->api->submit('servers/' . $serverId . '/build', 'POST', $vars);
    }

    public function getTemplates($serverId)
    {
        return $this->api->submit('servers/' . $serverId . '/templates', 'GET');
    }

    public function getUserSshKeys($userId)
    {
        return $this->api->submit('ssh_keys/user/' . (int) $userId, 'GET');
    }

    public function createSshKey(array $vars)
    {
        return $this->api->submit('ssh_keys', 'POST', $vars);
    }

    public function get($serverId, $remoteState = false)
    {
        $path = 'servers/' . $serverId;
        if ($remoteState) {
            $path .= '?remoteState=true';
        }

        return $this->api->submit($path, 'GET');
    }

    public function getPkg($pkgId){

        return $this->api->submit('packages/' . $pkgId, 'GET');
    }

    public function changePkg($serverId, $pkgId, array $vars = [])
    {
        return $this->api->submit('servers/' . $serverId . '/package/' . $pkgId, 'PUT', $vars);
    }

    public function powerAction($serverId, $action)
    {
        return $this->api->submit('servers/' . $serverId . '/power/' . $action, 'POST');
    }

    public function resetPassword($serverId, array $vars)
    {
        return $this->api->submit('servers/' . $serverId . '/resetPassword', 'POST', $vars);
    }

    public function getServerQueue($serverId)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/queue?results=20', 'GET');
    }

    public function getServerActions($serverId)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/actions?results=20', 'GET');
    }

    public function getFirewallRules($serverId, $tag)
    {
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/rules', 'GET');
    }

    public function getFirewallCounters($serverId, $tag)
    {
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/counters', 'GET');
    }

    public function setFirewallOwner($serverId, bool $enabled)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/firewall/user', 'PUT', ['enabled' => $enabled]);
    }

    public function setFirewallEnabled($serverId, $role, bool $enabled)
    {
        // The switch endpoint accepts a role, unlike the VF 8 rule endpoints.
        if (!in_array($role, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException('Invalid interface role');
        }
        return $this->api->submit('servers/' . (int) $serverId . '/firewall/' . $role
            . ($enabled ? '/enable' : '/disable') . '?sync=false', 'POST');
    }

    public function addFirewallRule($serverId, $tag, array $rule)
    {
        // Never send the legacy replace-all body. Rule changes and applying the filter are separate.
        if (array_key_exists('rulesets', $rule) || array_key_exists('apply', $rule)) {
            throw new InvalidArgumentException('Expected one firewall rule');
        }
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/rules', 'POST', $rule);
    }

    public function setFirewallRuleEnabled($serverId, $tag, int $ruleId, bool $enabled)
    {
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/rules/' . $ruleId,
            'PUT', ['enabled' => $enabled]);
    }

    public function deleteFirewallRule($serverId, $tag, int $ruleId)
    {
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/rules/' . $ruleId, 'DELETE');
    }

    public function attachFirewallRuleset($serverId, $tag, int $rulesetId)
    {
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/rulesets',
            'POST', ['rulesetId' => $rulesetId]);
    }

    public function applyFirewall($serverId, $tag)
    {
        return $this->api->submit($this->firewallPath($serverId, $tag) . '/apply', 'POST');
    }

    private function firewallPath($serverId, $tag)
    {
        if (!is_string($tag) || !preg_match('/^[0-9]{10}$/D', $tag)) {
            throw new InvalidArgumentException('Invalid interface tag');
        }
        return 'servers/' . (int) $serverId . '/firewall/' . $tag;
    }

    public function getQueue($queueId)
    {
        return $this->api->submit('queue/' . (int) $queueId, 'GET');
    }

    public function setVnc($serverId, $action)
    {
        return $this->api->submit('servers/' . $serverId . '/vnc', 'POST', ['action' => $action]);
    }

    public function setBackupPlan($serverId, $planId)
    {
        return $this->api->submit('servers/' . $serverId . '/backups/plan/' . (int) $planId, 'PUT');
    }

    public function modifyCpuThrottle($serverId, array $vars)
    {
        return $this->api->submit('servers/' . $serverId . '/modify/cpuThrottle', 'PUT', $vars);
    }

    public function modifyMemory($serverId, $memory)
    {
        return $this->api->submit(
            'servers/' . $serverId . '/modify/memory',
            'PUT',
            ['memory' => (int) $memory]
        );
    }

    public function modifyCpuCores($serverId, $cores)
    {
        return $this->api->submit(
            'servers/' . $serverId . '/modify/cpuCores',
            'PUT',
            ['cores' => (int) $cores]
        );
    }

    public function fetchToken($serverId, $clientId, array $vars)
    {
        return $this->api->submit('users/' . $clientId . '/serverAuthenticationTokens/' . $serverId, 'POST', $vars);
    }
    
    public function modifyPrimaryTraffic($serverId, array $vars) {
        return $this->api->submit('servers/' . $serverId . '/modify/traffic', 'PUT', $vars);
    }
    
    public function getTraffic($serverId) {
        return $this->api->submit('servers/' . $serverId . '/traffic', 'GET');
    }

    public function getTrafficBlocks($serverId)
    {
        return $this->api->submit('servers/' . $serverId . '/traffic/blocks', 'GET');
    }

    public function addTrafficBlock($serverId, $month, $amount)
    {
        return $this->api->submit(
            'servers/' . $serverId . '/traffic/blocks',
            'POST',
            ['month' => (int) $month, 'amount' => (int) $amount]
        );
    }

    public function getPrimaryDisk($serverId)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/disks/a', 'GET');
    }

    public function growPrimaryDisk($serverId, int $size)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/disks/a', 'PUT', ['sizeGb' => $size]);
    }

    public function orderPrimaryIpv4($serverId, array $ids)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/interfaces/primary/ipv4/order',
            'PUT', ['order' => array_values(array_map('intval', $ids))]);
    }

    public function getInterfaces($serverId)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/interfaces', 'GET');
    }

    public function getHypervisorIpBlocks($hypervisorId)
    {
        return $this->api->submit('compute/hypervisors/' . (int) $hypervisorId . '/ipblocks', 'GET');
    }

    public function attachIpv4($serverId, $quantity)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/interfaces/primary/ipv4', 'POST',
            ['quantity' => (int) $quantity]);
    }

    public function detachIpv4($serverId, $interface, array $ids)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/interfaces/' . rawurlencode($interface) . '/ipv4',
            'DELETE', ['ids' => array_values(array_map('intval', $ids))]);
    }

    public function attachIpv6($serverId, $interface = 'primary')
    {
        return $this->api->submit('servers/' . (int) $serverId . '/interfaces/' . rawurlencode($interface) . '/ipv6',
            'POST', []);
    }

    public function detachIpv6($serverId, $interface, array $ids)
    {
        return $this->api->submit('servers/' . (int) $serverId . '/interfaces/' . rawurlencode($interface) . '/ipv6',
            'DELETE', ['ids' => array_values(array_map('intval', $ids))]);
    }

    public function addIpv4Qty($serverId, $qty, $interface = 'primary')
    {
        $vars = [
            'interface' => $interface,
            'quantity' => (int) $qty
        ];

        return $this->api->submit('servers/' . $serverId . '/ipv4Qty', 'POST', $vars);
    }

    public function removeIpv4($serverId, array $ips)
    {
        $vars = [
            'ip' => $ips
        ];

        return $this->api->submit('servers/' . $serverId . '/ipv4', 'DELETE', $vars);
    }
}
