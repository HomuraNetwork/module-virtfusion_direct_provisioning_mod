<?php
// Exercise Blesta's distinct client and staff entry points against the actual VF command wrapper.
class ToolsHttp extends VirtfusionApi
{
    public $writes = [];
    public $reads = [];
    public $server = [
        'id' => 42, 'firewallUser' => true, 'owner' => ['extRelationId' => 17],
        'hypervisor' => ['nfType' => 4], 'settings' => ['decryptedPassword' => 'never-print-this']
    ];
    public $nics = [
        ['id' => 21, 'tag' => '1111111111', 'enabled' => true, 'role' => 'primary', 'firewallEnabled' => true,
            'firewallPending' => true, 'name' => 'eth0'],
        ['id' => 22, 'tag' => '0123456789', 'enabled' => true, 'role' => 'secondary', 'firewallEnabled' => false,
            'firewallPending' => false, 'name' => 'eth1']
    ];
    public $rules = [
        ['id' => 7, 'enabled' => true, 'locked' => true, 'priority' => 600],
        ['id' => 8, 'enabled' => true, 'locked' => false, 'priority' => 900, 'protocol' => 'tcp', 'destinationPort' => '443']
    ];
    public $status = 200, $body = [], $readError = false;
    public $applyStatus = null, $applyBody = null;
    public function __construct() {}
    public function submit($command, $type = 'GET', array $args = [])
    {
        if ($type !== 'GET') {
            $this->writes[] = [$command, $type, $args];
            if (str_ends_with($command, '/apply') && $this->applyStatus !== null) {
                return ['info' => ['http_code' => $this->applyStatus], 'response' => json_encode($this->applyBody)];
            }
            return ['info' => ['http_code' => $this->status], 'response' => json_encode($this->body)];
        }
        $this->reads[] = $command;
        $data = match ($command) {
            'servers/42' => $this->server,
            'servers/42/interfaces' => $this->nics,
            'servers/42/firewall/1111111111/rules', 'servers/42/firewall/0123456789/rules' => $this->rules,
            'servers/42/queue?results=20' => [
                ['serverId' => 42, 'id' => 1, 'action' => 'build_server', 'state' => 'finished', 'progress' => 100],
                ['serverId' => 99, 'action' => 'another-server']
            ],
            'servers/42/actions?results=20' => [
                ['id' => 22, 'action' => 'Grow Disk', 'requires' => ['restart'], 'state' => 'pending',
                    'payload' => ['secret' => 'never-print-this'], 'output' => 'never-print-this']
            ],
            default => throw new RuntimeException('Unexpected request')
        };
        return ['info' => ['http_code' => $this->readError ? 403 : 200], 'response' => json_encode(['data' => $data])];
    }
}

class View
{
    public $base_uri, $Form, $Html;
    private $values = [];
    public function __construct(private $template, $type)
    {
        $this->Html = $this->Form = $this;
    }
    public function setDefaultView($path) {}
    public function set($key, $value) { $this->values[$key] = $value; }
    public function safe($value) { return htmlspecialchars((string) $value, ENT_QUOTES); }
    public function fieldHidden($key, $value) { echo $this->safe($key) . '=' . $this->safe($value) . ';'; }
    public function create(...$args) { echo '<form>'; }
    public function end() { echo '</form>'; }
    public function fetch()
    {
        extract($this->values);
        ob_start();
        include dirname(__DIR__) . '/views/default/' . $this->template . '.pdt';
        return ob_get_clean();
    }
}
class ServerToolsModule extends NativeModuleFixture
{
    public $base_uri = '/', $view;
}
defined('DS') || define('DS', DIRECTORY_SEPARATOR);
$tools = (new ReflectionClass(ServerToolsModule::class))->newInstanceWithoutConstructor();
$tools->rows[9] = (object) ['id' => 9, 'meta' => (object) ['hostname' => 'vf.example']];
$tools->serverApi = new VirtfusionServer($transport = new ToolsHttp());
$transport->applyStatus = 200;
$transport->applyBody = ['applied' => true];
$customer = (object) [
    'id' => 31, 'status' => 'active', 'module_row_id' => 9, 'client_id' => 17, 'package' => $plan,
    'fields' => [(object) ['key' => 'server_id', 'value' => 42]]
];
$send = static function ($op, $fields = [], $admin = false) use ($customer, $plan, $tools, $transport) {
    $transport->writes = [];
    $post = $fields + ['vf_op' => $op, 'vf_nic' => '1111111111', 'vf_interface_id' => '21'];
    return $tools->{$admin ? 'tabAdminFirewall' : 'tabFirewall'}($plan, $customer, [], $post);
};
$tcp = ['protocol' => 'tcp', 'ipType' => '4', 'direction' => 'in', 'priority' => '900',
    'rule_action' => 'allow', 'destinationPort' => '443', 'sourceAddress' => '192.0.2.0/24'];
$hasFirewall = static fn() => isset($tools->getClientServiceTabs($customer)['tabFirewall']);
assertSameValue(true, $hasFirewall(), 'The VF service grants access without a local setting.');
foreach ([false, null, 'false', 'true', 1] as $value) {
    $transport->server['firewallUser'] = $value;
    assertSameValue(false, $hasFirewall(), 'Only an explicit VF boolean grants the tab.');
    $send('add', $tcp);
    assertSameValue([], $transport->writes, 'Direct actions must recheck the remote grant.');
}
unset($transport->server['firewallUser']);
assertSameValue(false, $hasFirewall(), 'No grant if the field is absent.');
$transport->server['firewallUser'] = true;
assertSameValue(true, $hasFirewall(), 'A remote grant immediately restores the tab.');
$transport->server['firewallUser'] = false;
$send('add', $tcp);
assertSameValue([], $transport->writes, 'Revoke between page render and submission takes effect.');
assertSameValue(true, str_contains($send('view', [], true), 'vf_op=grant;'), 'Staff remain independent.');
$transport->server['firewallUser'] = true;
$reads = $transport->reads;
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
$_GET['vf_response'] = 'state';
assertSameValue(true, isset($tools->getClientServiceTabs($customer)['tabManage']), 'Manage polling stays available.');
assertSameValue($reads, $transport->reads, 'Polling must not add a new permissions request.');
unset($_GET['vf_response'], $_SERVER['HTTP_X_REQUESTED_WITH']);
assertSameValue(false, isset($tools->getClientServiceTabs($customer)['tabAdminFirewall']), 'Admin entry is separate.');
assertSameValue(false, isset($tools->getAdminTabs($block)['tabAdminFirewall']), 'No firewall on a traffic child.');
$html = $send('view');
foreach (['never-print-this', '<script>', 'vf_op=grant;', 'vf_op=revoke;', 'vf_op=attach;', 'vf_op=disable;',
    'rule_id=7;', 'name="locked"'] as $forbidden) {
    assertSameValue(false, str_contains($html, $forbidden), 'Client rendering must omit ' . $forbidden);
}
assertSameValue(true, str_contains($html, 'rule_id=8;') && str_contains($html, 'name="priority_rank"'),
    'Show owner rule tools with the simplified rule order choice instead of raw priorities.');
assertSameValue(false, str_contains($html, 'firewall.advanced'), 'Hide native filter options from clients.');
assertSameValue(false, str_contains($html, 'counters'), 'Drop the counters feature from the interface.');
assertSameValue(true, str_contains($html, 'firewall.managed_rules') && !str_contains($html, '#7') && !str_contains($html, '600'), 'Managed rules omit IDs and priority.');
foreach (['attach', 'grant', 'revoke', 'disable', 'rule_on', 'rule_off', 'delete', 'unsupported'] as $action) {
    $send($action, ['rule_id' => '7', 'admin' => '1', 'ruleset_id' => '5']);
    assertSameValue([], $transport->writes, 'Deny restricted client operation ' . $action);
}
foreach (['firewallUser' => false, 'owner' => ['extRelationId' => 99], 'suspended' => true, 'id' => 999] as $key => $value) {
    $saved = $transport->server;
    $transport->server[$key] = $value;
    assertSameValue(false, $hasFirewall(), 'Hide the tab for a rejected binding or status.');
    $send('add', $tcp);
    assertSameValue([], $transport->writes, 'Recheck server binding and ' . $key);
    $transport->server = $saved;
}
foreach ([['vf_nic' => '0000000000'], ['vf_interface_id' => '99'], ['ipType' => '6'], ['priority' => '499'], ['priority' => '500'],
    ['protocol' => 'icmp'], ['direction' => 'both', 'rate' => '5'], ['destinationPort' => '80-70'],
    ['rule_action' => 'reject'], ['sourceAddress' => '192.0.2.0/33'], ['rulesets' => [1]],
    ['protocol' => 'all'], ['protocol' => 'sctp'], ['rate' => '5', 'per' => 'second'], ['icmp_type' => '8']] as $invalid) {
    $send('add', $invalid + $tcp);
    assertSameValue([], $transport->writes, 'Invalid input or stale interface.');
}
$transport->status = 201;
$html = $send('add', $tcp + ['locked' => '1', 'server_id' => '555', 'apply' => 'true', 'rulesets' => '123']);
assertSameValue([['servers/42/firewall/1111111111/rules', 'POST', [
    'protocol' => 'tcp', 'action' => 'allow', 'direction' => 'in', 'priority' => 900,
    'ipType' => 4, 'enabled' => true, 'locked' => false, 'sourceAddress' => '192.0.2.0/24',
    'destinationPort' => '443'
]], ['servers/42/firewall/1111111111/apply', 'POST', []]], $transport->writes,
    'Client creates only an unlocked single rule with the panel API, then applies it.');
$transport->writes = [];
$send('add', ['priority' => '', 'priority_rank' => '7'] + $tcp);
assertSameValue(900 + 7, $transport->writes[0][2]['priority'] ?? null,
    'The owner rule order choice maps to the priority tail of the user range.');
$transport->writes = [];
$send('add', ['priority' => '', 'priority_rank' => '11'] + $tcp);
assertSameValue([], $transport->writes, 'An out of range order is rejected with the direct priority.');
assertSameValue(true, str_contains($html, 'firewall.saved'), 'A 201 is saved and auto-applied.');
$transport->status = 200;
$send('add', ['vf_nic' => '0123456789', 'vf_interface_id' => '22', 'ipType' => '6',
    'sourceAddress' => '2001:db8::/64', 'rate' => '10', 'per' => 'minute', 'perSource' => '1'] + $tcp, true);
assertSameValue('servers/42/firewall/0123456789/rules', $transport->writes[0][0], 'Preserve leading zeros.');
assertSameValue(true, $transport->writes[0][2]['locked'], 'Staff rules default to locked.');
assertSameValue(true, $transport->writes[0][2]['rateLimit']['perSource'], 'Native inbound rate limit.');
for ($rid = 100; $rid < 201; ++$rid) {
    $transport->rules[] = ['id' => $rid, 'enabled' => true, 'locked' => false];
}
$transport->status = 201;
$send('add', $tcp);
assertSameValue('servers/42/firewall/1111111111/rules', $transport->writes[0][0] ?? null,
    'Local rule count does not override the VF service permission.');
$transport->rules = array_slice($transport->rules, 0, 2);
$transport->status = 200;
$send('rule_off', ['rule_id' => '8']);
assertSameValue([['servers/42/firewall/1111111111/rules/8', 'PUT', ['enabled' => false]],
    ['servers/42/firewall/1111111111/apply', 'POST', []]],
    $transport->writes, 'Owner may disable an unlocked rule and it is applied immediately.');
$transport->status = 204;
$send('delete', ['rule_id' => '8']);
assertSameValue([['servers/42/firewall/1111111111/rules/8', 'DELETE', []],
    ['servers/42/firewall/1111111111/apply', 'POST', []]], $transport->writes, 'Single delete, applied immediately.');
$transport->status = 200;
$send('disable', [], true);
assertSameValue('servers/42/firewall/primary/disable?sync=false', $transport->writes[0][0], 'Stage role change.');
$send('attach', ['ruleset_id' => '9'], true);
assertSameValue([['servers/42/firewall/1111111111/rulesets', 'POST', ['rulesetId' => 9]],
    ['servers/42/firewall/1111111111/apply', 'POST', []]],
    $transport->writes, 'Attach without replace-all, then apply.');
$transport->body = ['data' => ['firewallUser' => true]];
assertSameValue(true, str_contains($send('revoke', [], true), 'firewall.unknown'),
    'A 200 response with the wrong flag does not confirm an owner change.');
$transport->body = ['data' => ['firewallUser' => false]];
assertSameValue(true, str_contains($send('revoke', [], true), 'firewall.owner_saved'),
    'Confirm the disabled flag explicitly.');
assertSameValue([['servers/42/firewall/user', 'PUT', ['enabled' => false]]], $transport->writes, 'Owner control.');
$originalNics = $transport->nics;
$transport->nics = [];
assertSameValue(true, str_contains($send('view', [], true), 'vf_op=revoke;'), 'Staff can revoke without a NIC.');
$tools->tabAdminFirewall($plan, $customer, [], ['vf_op' => 'revoke']);
assertSameValue([['servers/42/firewall/user', 'PUT', ['enabled' => false]]], $transport->writes,
    'The owner grant is independent of rule and interface reads.');
$transport->nics = $originalNics;
$transport->applyStatus = null;
$transport->applyBody = null;
foreach ([[200, true, 'applied'], [502, false, 'not_applied'], [504, null, 'unknown'], [409, null, 'refused']] as [$status, $ok, $notice]) {
    $transport->status = $status;
    $transport->body = ['applied' => $ok, 'errors' => ['never-print-this']];
    $html = $send('apply');
    assertSameValue(true, str_contains($html, 'firewall.' . $notice), 'Apply result ' . $status);
    assertSameValue(1, count($transport->writes), 'No replay on an uncertain outcome.');
}
$transport->readError = true;
assertSameValue(false, $hasFirewall(), 'No client tab on failed server reads.');
assertSameValue(true, isset($tools->getClientServiceTabs($customer)['tabManage']), 'Keep ordinary management available.');
$send('delete', ['rule_id' => '8']);
assertSameValue([], $transport->writes, 'No writes when authorization cannot be refreshed.');
$transport->readError = false;
$html = $tools->tabAdminServerTasks($plan, $customer);
assertSameValue(true, str_contains($html, 'build_server') && str_contains($html, 'Grow Disk'), 'Show both lists.');
assertSameValue(false, str_contains($html, 'another-server'), 'Exclude unrelated jobs.');
assertSameValue(false, str_contains($html . json_encode($tools->logs), 'never-print-this'), 'Omit raw data.');
$transport->nics[0]['firewallPending'] = false;
$send('apply');
assertSameValue([], $transport->writes, 'Owner cannot force an apply when no changes are pending.');
$transport->nics[0]['firewallPending'] = true;
unset($transport->rules[1]['locked']);
$html = $send('view');
assertSameValue(true, str_contains($html, 'vf_op=add;') && !str_contains($html, 'rule_id=8;'),
    'Missing lock metadata protects the affected rule without disabling the whole page.');
$send('delete', ['rule_id' => '8']);
assertSameValue([], $transport->writes, 'Missing lock flags cannot authorize a client change.');
$transport->rules[1]['locked'] = false;
$customer->status = 'suspended';
$send('rule_on', ['rule_id' => '8']);
assertSameValue([], $transport->writes, 'Suspended Blesta services cannot use owner actions.');
$customer->status = 'active';
$transport->server['hypervisor']['nfType'] = 1;
$send('add', ['protocol' => 'gre', 'destinationPort' => ''] + $tcp);
assertSameValue([], $transport->writes, 'Skip unsupported native-only rules on a libvirt filter.');
$transport->nics[0]['hypervisorNetwork'] = ['type' => 'lvBridgeOVS'];
$send('add', $tcp);
assertSameValue([], $transport->writes, 'Do not offer an unfilterable bridge to customers.');
