<?php

// Loaded by review_regressions.php after the shared Blesta fixtures.
class NativeModuleFixture extends TestableVirtfusionModule
{
    public $rows = [];
    public $Packages;

    public function getModuleRow($id = null)
    {
        return $this->rows[$id ?? 1] ?? false;
    }
}

class NativeServerFixture
{
    public $status = 204;
    public $message = '';
    public $suspended = false;
    public $calls = [];
    public $interfaces = [];
    public $failRefresh = false;

    public function __call($action, $args)
    {
        $this->calls[] = [$action, $args];
        return [
            'info' => ['http_code' => $this->status],
            'response' => json_encode(['msg' => $this->message, 'decryptedPassword' => 'do-not-log'])
        ];
    }

    public function get($id)
    {
        $this->calls[] = ['get', $id];
        return [
            'info' => ['http_code' => 200],
            'response' => json_encode(['data' => ['id' => $id, 'suspended' => $this->suspended]])
        ];
    }

    public function getInterfaces($id)
    {
        $this->calls[] = ['getInterfaces', $id];
        return [
            'info' => ['http_code' => $this->failRefresh && count($this->calls) > 1 ? 503 : 200],
            'response' => json_encode(['data' => $this->interfaces])
        ];
    }

    public $acceptOrder = true;
    public function orderPrimaryIpv4($id, $ids)
    {
        $this->calls[] = ['order', $id, $ids];
        if ($this->acceptOrder) {
            foreach ($this->interfaces[0]['ipv4'] as &$address) {
                $address['order'] = 1 + array_search($address['id'], $ids, true);
            }
        }
        return ['info' => ['http_code' => 200], 'response' => '{}'];
    }

    public function detachIpv4($id, $ref, $ids)
    {
        $this->calls[] = ['detach', $id, $ref, $ids];
        foreach ($this->interfaces as &$nic) {
            if ($ref === ($nic['role'] === 'primary' ? 'primary' : $nic['tag'])) {
                $nic['ipv4'] = array_values(array_filter($nic['ipv4'],
                    static fn($ip) => !in_array($ip['id'], $ids, true)));
            }
        }
        return ['info' => ['http_code' => 204]];
    }

    public function attachIpv4($id, $quantity)
    {
        $this->calls[] = ['attach', $id, $quantity];
        $this->interfaces[0]['ipv4'][] = ['id' => 80, 'address' => '192.0.2.80', 'order' => 3];
        return ['info' => ['http_code' => 201]];
    }
}

$native = (new ReflectionClass(NativeModuleFixture::class))->newInstanceWithoutConstructor();
$native->rows = [9 => $row, 1 => (object) ['id' => 1]];
$native->Input = new class {
    public $errors = [];
    public function setErrors($errors) { $this->errors = $errors; }
    public function setRules($rules) {}
    public function validates($vars) { return true; }
};
$native->Services = new class {
    public $writes = [];
    public function errors() { return []; }
    public function editField($id, $field) { $this->writes[$field['key']] = $field['value']; }
};
$native->serverApi = $vf = new NativeServerFixture();
$plan = (object) ['module_row' => 1, 'meta' => (object) [
    'default_ipv4' => 2, 'package_id' => 18, 'virtfusion-default_os_template' => 9, 'ipv6' => '0'
]];
$existing = (object) [
    'id' => 22, 'module_row_id' => 9,
    'options' => [(object) ['option_name' => 'additional_num_ips', 'option_type' => 'quantity', 'qty' => 1]],
    'fields' => [
        (object) ['key' => 'server_id', 'value' => '42'],
        (object) ['key' => 'virtfusion_ipv6_available', 'value' => '0'],
        (object) ['key' => 'virtfusion_password', 'value' => 'test-password', 'encrypted' => 1],
        (object) ['key' => 'vf_resource_change_operation', 'value' => '{"status":"partial_failure"}'],
        (object) ['key' => 'custom', 'value' => ['x' => 1]]
    ]
];
assertSameValue(9, callPrivate($native, 'serviceRow', [$existing, $plan])->id, 'Prefer the service row.');
assertSameValue(1, callPrivate($native, 'serviceRow', [(object) [], $plan])->id, 'Fall back to package row.');
$broken = clone $existing;
$broken->module_row_id = 888;
assertSameValue(null, $native->cancelService($plan, $broken), 'Missing binding fails closed.');
assertSameValue(true, !empty($native->Input->errors), 'Blesta needs an error on missing row.');
assertSameValue([], $vf->calls, 'No delete on another panel.');
$block = (object) ['meta' => (object) ['virtfusion-service_type' => 'traffic_block']];
assertSameValue(true, $native->cancelService($block, $existing), 'Block cancellation is local.');
assertSameValue([], $vf->calls, 'Child cancellation never touches the parent.');
foreach ([
    ['suspend', 204, '', false, true],
    ['suspend', 409, 'server already suspended', true, true],
    ['suspend', 409, 'server already suspended', false, false],
    ['unsuspend', 409, 'server not suspended', false, true],
    ['unsuspend', 409, 'suspend action is currently scheduled or failed', false, false],
    ['unsuspend', 423, '', true, false],
    ['cancel', 204, '', false, true],
    ['cancel', 404, '', false, false],
    ['cancel', 0, '', false, false],
    ['cancel', 503, '', false, false]
] as [$action, $vf->status, $vf->message, $vf->suspended, $ok]) {
    $native->Input->errors = [];
    $result = $native->{$action . 'Service'}($plan, $existing);
    assertSameValue($ok, $result === true, $action . ' result ' . $vf->status);
    assertSameValue($ok, empty($native->Input->errors), $action . ' errors ' . $vf->status);
}
assertSameValue(false, str_contains(json_encode($native->logs), 'do-not-log'), 'Response must stay out of logs.');
assertSameValue('Validation fields: ipv6', callPrivate($native, 'validationSummary', [
    '{"errors":{"ipv6":["token=abc"],"secret":["abc"]},"decryptedPassword":"secret"}'
]), 'Only recognized field names may be logged.');

$mapped = callPrivate($native, 'serverOptions', [[
    'additional_num_ips' => '1', 'additional_bandwidth' => '500', 'dynamic_hypervisor_group_id' => '4'
]]);
assertSameValue('4', $mapped['hypervisorId'], 'Official hypervisor mapping.');
assertSameValue(3, callPrivate($native, 'getIpv4Quantity', [$plan, $mapped]), 'Official IPv4 option.');
assertSameValue('500', $mapped['additionalTraffic'], 'Official bandwidth is additive.');
assertSameValue(0, callPrivate($native, 'serverOptions', [['additionalIpv4' => 0] + $mapped])['additionalIpv4'],
    'Explicit zero takes priority.');
$meta = array_column($native->editPackage($plan, ['meta' => ['package_id' => 22, 'ipv6' => 1]]), 'value', 'key');
assertSameValue('0', $meta['ipv6'], 'Preserve the historical flag only for rollback.');
assertSameValue(9, $meta['virtfusion-default_os_template'], 'Preserve official template metadata.');
$fields = callPrivate($native, 'canonicalServiceMeta', [$existing]);
$converted = clone $existing;
$converted->fields = array_map(static fn($field) => (object) $field, $fields);
assertSameValue(null, callPrivate($native, 'canonicalServiceMeta', [$converted]), 'Repeated conversion is a no-op.');
$fields = array_column($fields, null, 'key');
assertSameValue('42', $fields['virtfusion_server_id']['value'], 'Legacy server ID remains reachable.');
assertSameValue(1, $fields['virtfusion_password']['encrypted'], 'Password encryption is retained.');
assertSameValue(['x' => 1], $fields['custom']['value'], 'Preserve extension fields.');
$vf->calls = [];
$local = $native->editService($plan, $existing, ['use_module' => 'false', 'configoptions' => $mapped]);
assertSameValue([], $vf->calls, 'Local edits issue no requests.');
assertSameValue('{"status":"partial_failure"}', array_column($local, 'value', 'key')['vf_resource_change_operation'],
    'Local edits must preserve incomplete resource operations.');
assertSameValue('0', array_column($local, 'value', 'key')['virtfusion_ipv6_available'], 'Do not rewrite legacy flags.');

$initial = [
    ['role' => 'primary', 'tag' => '1111111111', 'ipv4' => [
        ['address' => '192.0.2.11', 'id' => 11, 'order' => 2],
        ['address' => '192.0.2.50', 'id' => 50, 'order' => 1]
    ]],
    ['role' => 'secondary', 'tag' => '0123456789', 'ipv4' => [
        ['address' => '192.0.2.7', 'id' => 7, 'order' => 1]
    ]]
];
$vf->interfaces = $initial;
$remove = static fn($ip, $client = false) => callPrivate($native, 'removeIPAddress',
    [$plan, $existing, ['ip_address' => $ip], $client]);
assertSameValue(true, $remove('192.0.2.7', true) !== '', 'Client deletion is forbidden.');
assertSameValue([], $vf->calls, 'Reject client before a network call.');
assertSameValue('', $remove('192.0.2.7'), 'Remove from a secondary NIC.');
assertSameValue(['detach', 42, '0123456789', [7]], $vf->calls[1], 'Use the secondary tag and address ID.');
assertSameValue('192.0.2.50', $native->Services->writes['virtfusion_primary_ipv4'], 'VF order wins.');
assertSameValue('', $remove('192.0.2.50'), 'Admin may remove a primary below the package default.');
assertSameValue('192.0.2.11', $native->Services->writes['virtfusion_primary_ipv4'], 'Read promoted address from VF.');
assertSameValue(1, $existing->options[0]->qty, 'No implicit billing change.');
$vf->calls = [];
$adjust = static fn($extra) => callPrivate($native, 'adjustIpAddresses', [
    $row, (object) ['virtfusion_server_id' => 42], ['configoptions' => ['additionalIpv4' => $extra]], $plan, $existing
]);
assertSameValue('', $adjust(1)['errors']['err_msg'], 'Unchanged commercial quantity.');
assertSameValue([], $vf->calls, 'Never replenish an admin deletion during an unrelated edit.');
assertSameValue(true, $adjust(0)['errors']['err_msg'] !== '', 'Ambiguous downgrade needs review.');
assertSameValue(1, count($vf->calls), 'No destructive write on drift.');
$vf->interfaces = $initial;
$vf->calls = [];
$existing->options[0]->qty = 0;
assertSameValue('', $adjust(1)['errors']['err_msg'], 'Paid increase.');
assertSameValue(['attach', 42, 1], $vf->calls[1], 'Request only the difference.');
$vf->calls = [];
assertSameValue('', $adjust(1)['errors']['err_msg'], 'Repeated increase.');
assertSameValue(1, count($vf->calls), 'Already reached the target.');
$existing->options[0]->qty = 1;
$vf->calls = [];
assertSameValue('', $adjust(0)['errors']['err_msg'], 'Paid decrease.');
assertSameValue(['detach', 42, 'primary', [80]], $vf->calls[1], 'Only detach the last extra in VF order.');
$vf->calls = [];
$vf->failRefresh = true;
assertSameValue('VirtfusionDirectProvisioningMod.ipAddresses.update_failed', $remove('192.0.2.50'),
    'A failed readback must not be reported as a synchronized change.');

$tz = date_default_timezone_get();
date_default_timezone_set('Asia/Seoul');
$now = strtotime('2026-09-01T00:00:00Z');
$past = (object) ['start' => '2026-08-01 00:00:00', 'end' => '2026-08-31 23:59:59'];
$current = (object) ['start' => '2026-09-01 00:00:00', 'end' => '2026-09-30 23:59:59'];
assertSameValue($current, callPrivate($native, 'selectCurrentTrafficMonth', [[$past, $current], $past->end, $now]),
    'UTC rollover ignores a stale currentPeriod.end.');
assertSameValue(null, callPrivate($native, 'selectCurrentTrafficMonth', [[$past], null, $now]), 'No stale fallback.');
date_default_timezone_set($tz);
assertSameValue(null, callPrivate($native, 'formatTrafficBytes', [1847110337, null]), 'Unknown unit stays unknown.');
assertSameValue(0, callPrivate($native, 'trafficAllowance', [0, 100]), 'Unlimited plus extras stays unlimited.');
assertSameValue(null, callPrivate($native, 'trafficAllowance', [null, 100]), 'Missing quota cannot become unlimited.');
assertSameValue(2500, callPrivate($native, 'trafficAllowance', [2000, 500]), 'Use the new base and purchased delta.');
$tasks = json_decode('{"actions":{"pending":[{"complete":true},{"failed":true}]}}');
assertSameValue([0], array_keys(callPrivate($native, 'pendingServerActions', [$tasks])), 'Pending keys are dense.');
$unknown = callPrivate($native, 'serverNetwork', [json_decode('{"interfaces":[{"enabled":true,"ipv6":[
    {"subnet":"2001:db8::","cidr":64,"enabled":null},{"subnet":"2001:db8:1::","cidr":64.5,"enabled":true}
]}]}')]);
assertSameValue(false, $unknown->ipv6_manageable, 'Unknown flags do not authorize IPv6.');
assertSameValue(['2001:db8::/64'], $unknown->ipv6_available_blocks, 'Reject fractional prefixes.');

$jobs = new class {
    public function getServerQueue($id)
    {
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [
            ['id' => 107, 'serverId' => 42, 'action' => 'restart_server', 'state' => 'finished'],
            ['id' => 106, 'serverId' => 10, 'action' => 'build_server', 'state' => 'finished'],
            ['id' => 105, 'serverId' => 42, 'action' => 'build_server', 'state' => 'failed']
        ]])];
    }
};
assertSameValue(107, callPrivate($native, 'serverBuildQueue', [$jobs, 42]), 'Read the queue before submission.');
assertSameValue(null, callPrivate($native, 'serverBuildQueue', [$jobs, 42, 105]), 'Skip older jobs and other servers.');
assertSameValue('failed', callPrivate($native, 'serverBuildQueue', [$jobs, 42, 104]), 'Use the matching build result.');
$blocksApi = new class {
    public $limit = 200;
    public $unit = 1073741824;
    public function getTraffic($id)
    {
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [
            'trafficBytesPerGb' => $this->unit,
            'monthly' => [['month' => 1, 'limit' => 0], ['month' => 2, 'limit' => $this->limit]]
        ]])];
    }
    public function get($id)
    {
        return ['info' => ['http_code' => 200], 'response' => '{"data":{"traffic":{"bytesPerGb":1000000000}}}'];
    }
};
$terms = static fn() => callPrivate($native, 'blockUnit', [$blocksApi, 42, ['month' => 2]]);
assertSameValue(1073741824, $terms(), 'Use the unit of this traffic period.');
$blocksApi->unit = null;
assertSameValue(1000000000, $terms(), 'Fall back to the server definition.');
$blocksApi->limit = 0;
assertSameValue(null, $terms(), 'Unlimited allowances cannot accept blocks.');
$child = (object) ['fields' => [
    (object) ['key' => 'virtfusion_traffic_block_unit', 'value' => '1073741824'],
    (object) ['key' => 'virtfusion_traffic_block_gb', 'value' => '1024']
]];
assertSameValue('1024 GiB Traffic Block', $native->getServiceName($child), 'Keep the purchased unit on the child.');
$live = new FakeLiveServerApi();
$live->direction = 2;
$live_module->serverApi = $live;
$inbound = callPrivate($live_module, 'getRemoteServerInfo', [$row, 42, false]);
assertSameValue($inbound->traffic_in_display, $inbound->traffic_used_display, 'Count inbound traffic only.');
$live->bytesPerGb = $live->serverBytesPerGb = null;
$unscaled = callPrivate($live_module, 'getRemoteServerInfo', [$row, 42, false]);
$display = callPrivate($live_module, 'trafficDisplay', [$unscaled]);
assertSameValue('—', $display['used'], 'Never print large raw byte counts for an unknown unit.');
assertSameValue(null, $display['percent'], 'Never invent a denominator.');

require_once dirname(__DIR__) . '/apis/virtfusion_api.php';
require_once dirname(__DIR__) . '/apis/commands/virtfusion_server.php';
$http = new class extends VirtfusionApi {
    public function __construct() {}
    public function submit($command, $type = 'GET', array $args = [])
    {
        return [$command, $type, $args];
    }
};
$commands = new VirtfusionServer($http);
assertSameValue(['servers', 'POST', ['packageId' => 10]], $commands->create(['packageId' => 10]),
    'Use the documented server creation route without a trailing slash.');
assertSameValue(['servers/42/interfaces/0123456789/ipv4', 'DELETE', ['ids' => [8]]],
    $commands->detachIpv4(42, '0123456789', [2 => '8']), 'VF 8 expects a dense array of numeric IDs.');
assertSameValue(['servers/42/interfaces/primary/ipv4', 'POST', ['quantity' => 2]],
    $commands->attachIpv4(42, 2), 'VF 8 attach payload.');
assertSameValue(['servers/42/interfaces', 'GET', []], $commands->getInterfaces(42), 'VF 8 inventory endpoint.');
assertSameValue(['servers/42/interfaces/primary/ipv6', 'POST', []], $commands->attachIpv6(42),
    'VF 8 attach IPv6 subnet endpoint.');
assertSameValue(['servers/42/interfaces/primary/ipv6', 'DELETE', ['ids' => [300]]],
    $commands->detachIpv6(42, 'primary', [300]), 'VF 8 detach IPv6 subnet endpoint.');

$vf->failRefresh = false;
$vf->calls = [];
$vf->interfaces = $initial;
foreach ([['ip_id' => '15'], ['ip_id' => '50', 'ip_main' => '0']] as $snapshot) {
    assertSameValue('VirtfusionDirectProvisioningMod.ipAddresses.remove_changed',
        callPrivate($native, 'removeIPAddress', [$plan, $existing, ['ip_address' => '192.0.2.50'] + $snapshot]),
        'An old form must not delete a reassigned or newly promoted address.');
}
assertSameValue(['getInterfaces', 'getInterfaces'], array_column($vf->calls, 0), 'Stale forms cause reads only.');
$vf->interfaces[0]['ipv4'][1]['order'] = 2;
assertSameValue(null, callPrivate($native, 'interfaceInventory', [$vf, 42]), 'Duplicate order is ambiguous.');
$vf->interfaces = $initial;
$vf->interfaces[0]['ipv4'][0]['id'] = 50;
assertSameValue(null, callPrivate($native, 'interfaceInventory', [$vf, 42]), 'Reject duplicate IDs on the same NIC.');
$vf->interfaces = $initial;
assertSameValue('', callPrivate($native, 'removeIPAddress', [$plan, $existing, [
    'ip_address' => '192.0.2.50', 'ip_id' => '50', 'ip_main' => '1'
]]), 'Confirmed main IP removal remains available.');
$partialPrimary = callPrivate($native, 'serverNetwork', [json_decode('{"interfaces":[{"enabled":true,"ipv4":[{"address":"192.0.2.1","id":1,"order":1,"enabled":false},{"address":"192.0.2.2","id":2,"order":2,"enabled":true},{"address":"192.0.2.3","id":3,"order":3,"enabled":true}]}]}')]);
assertSameValue('192.0.2.2', $partialPrimary->main_ipv4, 'Skip disabled addresses when choosing the primary IPv4.');
assertSameValue(['192.0.2.3'], $partialPrimary->primary_candidates, 'Keep the remaining enabled addresses selectable.');
$ipv6Api = new class {
    public $calls = [];
    public $subnets = [];
    public $hostV6 = true;
    public function get($id)
    {
        $this->calls[] = ['get', $id];
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [
            'id' => $id,
            'hypervisorId' => 6,
            'network' => ['interfaces' => [[
                'enabled' => true,
                'hypervisorNetwork' => 6,
                'ipv6' => $this->subnets
            ]]]
        ]])];
    }
    public function getHypervisorIpBlocks($id)
    {
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => $this->hostV6 ? [[
            'type' => 6, 'enabled' => true, 'network' => ['id' => 6, 'primary' => true]
        ]] : []])];
    }
    public function attachIpv6($id, $interface = 'primary')
    {
        $this->calls[] = ['attach', $id, $interface];
        $this->subnets = [['id' => 300, 'subnet' => '2001:db8::', 'cidr' => 64, 'enabled' => true]];
        return ['info' => ['http_code' => 201], 'response' => json_encode(['data' => []])];
    }
    public function detachIpv6($id, $interface, array $ids)
    {
        $this->calls[] = ['detach', $id, $interface, $ids];
        $this->subnets = [];
        return ['info' => ['http_code' => 204], 'response' => ''];
    }
};
$savedNativeApi = $native->serverApi;
$native->serverApi = $ipv6Api;
$ipv6Service = (object) ['id' => 22, 'module_row_id' => 9, 'fields' => [
    (object) ['key' => 'server_id', 'value' => '42']
]];
assertSameValue('', callPrivate($native, 'setIpv6Enabled', [$plan, $ipv6Service, true]),
    'Enable IPv6 attaches a subnet through the new interface API.');
assertSameValue(['attach', 42, 'primary'], $ipv6Api->calls[1], 'Use the documented interface IPv6 attach route.');
assertSameValue('2001:db8::/64', $native->Services->writes['virtfusion_ipv6_cidr'],
    'Save the attached IPv6 CIDR to the service snapshot.');
$ipv6Api->calls = [];
assertSameValue('', callPrivate($native, 'setIpv6Enabled', [$plan, $ipv6Service, false]),
    'Disable IPv6 detaches the server IPv6 subnets.');
assertSameValue(['detach', 42, 'primary', [300]], $ipv6Api->calls[1],
    'Use the documented interface IPv6 detach route and subnet ID.');
assertSameValue('', $native->Services->writes['virtfusion_ipv6_cidr'], 'Clear the IPv6 snapshot after detach.');
$ipv6Api->calls = [];
$ipv6Api->subnets = [['id' => 300, 'subnet' => '2001:db8::', 'cidr' => 64, 'enabled' => true]];
assertSameValue('VirtfusionDirectProvisioningMod.ipAddresses.ipv6_already_enabled',
    callPrivate($native, 'setIpv6Enabled', [$plan, $ipv6Service, true]),
    'Already enabled IPv6 services cannot be enabled again.');
assertSameValue(false, in_array('attach', array_column($ipv6Api->calls, 0), true),
    'Reject a repeated enable before calling the API.');
$native->serverApi = $savedNativeApi;

$hostV6 = new class {
    public function getHypervisorIpBlocks($id)
    {
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [[
            'id' => 1, 'type' => 6, 'enabled' => true, 'network' => ['id' => 6, 'primary' => true]
        ]]])];
    }
};
$hostV4 = new class {
    public function getHypervisorIpBlocks($id)
    {
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [[
            'id' => 2, 'type' => 4, 'enabled' => true, 'network' => ['id' => 6, 'primary' => true]
        ]]])];
    }
};
$hostServer = json_decode('{"hypervisorId":6,"network":{"interfaces":[{"hypervisorNetwork":6}]}}');
assertSameValue(true, callPrivate($native, 'hostHasIpv6', [$hostV6, $hostServer]),
    'A host with an IPv6 block on the server network can offer IPv6 enable.');
assertSameValue(false, callPrivate($native, 'hostHasIpv6', [$hostV4, $hostServer]),
    'A host without IPv6 blocks reports IPv6 unavailable.');
assertSameValue(['compute/hypervisors/6/ipblocks', 'GET', []],
    $commands->getHypervisorIpBlocks(6), 'Read hypervisor IPv6 capability through the documented endpoint.');
$snapshotNetwork = callPrivate($native, 'serverNetwork', [json_decode(json_encode([
    'interfaces' => [['enabled' => true] + $initial[0]]
]))]);
$light_live_info->network_addresses = $snapshotNetwork;
assertSameValue([], callPrivate($live_module, 'manageStatePayload', [$light_live_info])['network']['ipv4Ids'],
    'Keep deletion metadata out of client polling.');
assertSameValue(50, callPrivate($live_module, 'manageStatePayload',
    [$light_live_info, null, true])['network']['ipv4Ids']['192.0.2.50'], 'Admin polling retains the assignment ID.');
$offlineQueue = new class {
    public function getServerQueue($id) { throw new RuntimeException('unavailable'); }
};
assertSameValue(null, callPrivate($native, 'serverBuildQueue', [$offlineQueue, 42]),
    'An unavailable optional queue must not prevent submission.');

assertSameValue(['servers/42/disks/a', 'GET', []], $commands->getPrimaryDisk(42), 'Read the primary drive.');
assertSameValue(['servers/42/disks/a', 'PUT', ['sizeGb' => 150]], $commands->growPrimaryDisk(42, 150),
    'Submit an absolute disk size.');
assertSameValue(['servers/42/interfaces/primary/ipv4/order', 'PUT', ['order' => [11, 50]]],
    $commands->orderPrimaryIpv4(42, [2 => '11', 5 => '50']), 'Send a dense ordered list of IDs.');
$vf->interfaces = $initial;
$vf->interfaces[0]['ipv4'][] = ['address' => '192.0.2.9', 'id' => 9, 'order' => 3];
$vf->calls = [];
$native->Services->writes = [];
$promote = static fn($ip, $id, $old) => callPrivate($native, 'setPrimaryIpv4', [$plan, $existing,
    ['ip_address' => $ip, 'ip_id' => $id, 'previous_main' => $old]]);
assertSameValue(true, $promote('192.0.2.7', '7', '192.0.2.50') !== '', 'Do not move secondary NIC addresses.');
assertSameValue(true, $promote('192.0.2.11', '12', '192.0.2.50') !== '', 'Reject a stale address ID.');
assertSameValue(true, $promote('192.0.2.11', '11', '192.0.2.7') !== '', 'Reject a stale primary.');
assertSameValue([], array_filter($vf->calls, fn($call) => $call[0] !== 'getInterfaces'), 'Rejected requests only read.');
$vf->acceptOrder = false;
assertSameValue(true, $promote('192.0.2.11', '11', '192.0.2.50') !== '', 'Verify the actual VF order.');
assertSameValue([], $native->Services->writes, 'An unconfirmed reorder cannot overwrite service fields.');
$vf->acceptOrder = true;
$vf->calls = [];
assertSameValue('', $promote('192.0.2.11', '11', '192.0.2.50'), 'Staff can change primary IPv4.');
assertSameValue(['order', 42, [11, 50, 9]], $vf->calls[1], 'Keep remaining addresses in VF order.');
assertSameValue('192.0.2.11', $native->Services->writes['virtfusion_primary_ipv4'], 'Record the new primary.');
assertSameValue('192.0.2.50,192.0.2.9', $native->Services->writes['virtfusion_secondary_ipv4'], 'Retain all other IPs.');

$pricing = clone $native;
$pricing->Packages = new class {
    public function getByPricingId($id) {
        return (object) ['meta' => (object) ['package_id' => $id === 4 ? 1 : $id]];
    }
};
$pricing->serverApi = new class {
    public $reads = [];
    public function getPkg($id) {
        $this->reads[] = $id;
        return ['info' => ['http_code' => 200], 'response' => json_encode([
            'data' => ['primaryStorage' => [1 => 80, 2 => 100, 3 => 60][$id]]
        ])];
    }
};
$subscription = clone $existing;
$subscription->pricing_id = 1;
assertSameValue(true, $pricing->validateServiceEdit($subscription, ['pricing_id' => 4]),
    'Billing cycle changes within one VF package need no disk comparison.');
assertSameValue([], $pricing->serverApi->reads, 'Do not query VF for a billing cycle change.');
assertSameValue(true, $pricing->validateServiceEdit($subscription, ['pricing_id' => 2]),
    'An upgrade compares the two packages independently of larger bonus capacity.');
assertSameValue([1, 2], $pricing->serverApi->reads, 'Compare VF packages only.');
assertSameValue(false, $pricing->validateServiceEdit($subscription, ['pricing_id' => 3]),
    'Keep the restriction on smaller purchased disks.');

$upgrade = clone $native;
$upgrade->state = null;
$upgrade->serverApi = clone $diskApi;
$upgrade->serverApi->calls = [];
$upgrade->serverApi->disk['pending'] = null;
$subscription->options = [(object) ['option_name' => 'storage', 'option_type' => 'quantity', 'qty' => 80]];
$subscription->fields = [
    (object) ['key' => 'virtfusion_server_id', 'value' => '42'],
    (object) ['key' => 'virtfusion_primary_ipv4', 'value' => '192.0.2.50']
];
assertSameValue(true, $upgrade->validateServiceEdit($subscription, ['configoptions' => ['storage' => '80']]),
    'Resubmitting the old option is valid even when a bonus exists.');
assertSameValue(true, is_array($upgrade->editService($plan, $subscription, ['configoptions' => ['storage' => '80']])),
    'An unchanged storage option should not affect other edits.');
assertSameValue(null, $upgrade->state, 'No journal or disk change for an unchanged option.');
assertSameValue(true, is_array($upgrade->editService($plan, $subscription, ['configoptions' => ['storage' => '170']])),
    'The public edit path queues the increase.');
assertSameValue([[42, 170]], $upgrade->serverApi->calls, 'Queue only the requested size on the bound server.');
