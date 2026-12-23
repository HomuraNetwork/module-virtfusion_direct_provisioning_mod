<?php
// Run via review_regressions.php. Exercise the real persistence and activation paths with in-memory Blesta models.
class ActivationFixture extends VirtfusionDirectProvisioningMod
{
    public $ModuleManager, $Services, $Input, $Record, $api, $row, $onLock;
    public function __construct() {}
    public function getModuleRow($id = null) { return !$id || $id == $this->row->id ? $this->row : false; }
    protected function getServerApiFromRow($row) { return $this->api; }
    protected function acquireOperationLock($scope, $row, $id)
    {
        if ($this->onLock) {
            ($this->onLock)();
        }
        return 'lock';
    }
    protected function releaseOperationLock($name) {}
}
$activation = new ActivationFixture();
$activation->row = (object) ['id' => 9, 'meta' => (object) ['hostname' => 'panel.example']];
$activation->Input = new class {
    public $messages = [];
    public function setRules($rules) {}
    public function validates($vars) { return true; }
    public function setErrors($errors) { $this->messages = $errors; }
    public function errors() { return $this->messages; }
};
$activation->ModuleManager = new class {
    public function getByClass($name, $company)
    {
        assertSameValue('virtfusion_direct_provisioning_mod', $name, 'Resume needs no official module.');
        return $company == 5 ? [(object) ['id' => 8]] : [];
    }
    public function getRows($module) { return [(object) ['id' => 9]]; }
};
$activation->Services = $records = new class {
    public $items = [], $writes = [], $fail = 12, $error = false, $saved;
    public function getAll($order, $children, $filters, $where)
    {
        assertSameValue(['status' => 'all', 'module_id' => 8], $filters, 'Include suspended and pending services.');
        assertSameValue(9, $where['services']['module_row_id'], 'Only this module row.');
        return $this->items;
    }
    public function setFields($id, $fields)
    {
        $this->writes[] = $id;
        $this->error = $id === $this->fail;
        if (!$this->error) {
            $this->items[$id]->fields = array_map(static fn($f) => (object) $f, $fields);
        }
    }
    public function get($id)
    {
        return (object) ['fields' => $this->saved === null ? [] : [
            (object) ['key' => 'vf_traffic_block_operation', 'value' => $this->saved]
        ]];
    }
    public function editField($id, $field) { $this->saved = $field['value']; }
    public function errors() { return $this->error; }
};
foreach ([11, 12, 13, 14, 15] as $id) {
    $records->items[$id] = (object) [
        'id' => $id, 'module_row_id' => $id === 14 ? 99 : 9,
        'package' => (object) ['module_id' => $id === 15 ? 22 : 8],
        'fields' => [
            (object) ['key' => 'virtfusion_ip', 'value' => '192.0.2.1'],
            (object) ['key' => 'server_id', 'value' => '42'],
            (object) ['key' => 'virtfusion_password', 'encrypted' => 1, 'value' => 'example']
        ]
    ];
}
$resume = static fn($company) => callPrivate($activation, 'syncModuleOwnership', [
    (object) ['company_id' => $company, 'id' => 8], 'resume_fields'
])['success'];
assertSameValue(false, $resume(6), 'Reject an unrelated company.');
assertSameValue(false, $resume(5), 'Report conversion failure.');
assertSameValue([11, 12], $records->writes, 'Stop on failed replacement.');
$records->fail = null;
assertSameValue(true, $resume(5), 'Resume the incomplete pass.');
assertSameValue(true, $resume(5), 'A further pass is safe.');
assertSameValue([11, 12, 12, 13], $records->writes, 'Skip converted services and mismatched bindings.');
assertSameValue(1, array_column($records->items[12]->fields, 'encrypted', 'key')['virtfusion_password'],
    'Preserve encrypted flags across a retry.');

$activation->Record = new class {
    public $expiry;
    public function where($key, $op, $id) { assertSameValue(77, $id, 'Update the child only.'); return $this; }
    public function update($table, $data, $keys) { $this->expiry = $data['date_canceled']; }
};
$activation->api = $blocks = new class {
    public $calls = [], $status = 201, $assigned = [], $unit = 1073741824;
    public $period = ['month' => 2, 'start' => '2026-12-01 00:00:00', 'end' => '2026-12-31 23:59:59'];
    public function getTrafficBlocks($id)
    {
        $this->calls[] = 'list';
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [
            'available' => ['current' => $this->period], 'assigned' => $this->assigned
        ]])];
    }
    public function getTraffic($id)
    {
        $this->calls[] = 'traffic';
        return ['info' => ['http_code' => 200], 'response' => json_encode(['data' => [
            'trafficBytesPerGb' => $this->unit, 'monthly' => [['month' => 2, 'limit' => 1000]]
        ]])];
    }
    public function addTrafficBlock($server, $month, $amount)
    {
        assertSameValue([42, 2, 100], [(int) $server, $month, $amount], 'Submit the purchased capacity.');
        $this->calls[] = 'post';
        if (!$this->status) {
            throw new RuntimeException('timeout');
        }
        return ['info' => ['http_code' => $this->status], 'response' => ''];
    }
};
$product = (object) ['meta' => (object) ['virtfusion-service_type' => 'traffic_block', 'traffic_block_gb' => '100'],
    'pricing' => [(object) ['id' => 7, 'period' => 'onetime']]];
$parent = (object) ['status' => 'active', 'module_row_id' => 9,
    'fields' => [(object) ['key' => 'server_id', 'value' => '42']]];
$activate = static function ($use = 'true') use ($activation, $parent, $product) {
    $activation->Input->messages = [];
    return $activation->addService($product, ['pricing_id' => 7, 'service_id' => 77, 'use_module' => $use],
        null, $parent, 'active');
};
$check = static fn($post) => callPrivate($activation, 'reconcileTrafficBlock', [
    (object) ['id' => 77, 'module_row_id' => 9], $post
]);
$state = static fn() => json_decode($records->saved, true)['status'];
$activate('false');
assertSameValue([], $blocks->calls, 'Pending order does not contact VF.');
$issued = $activate();
assertSameValue('completed', $state(), '201 alone is authoritative.');
assertSameValue(1073741824, array_column($issued, 'value', 'key')['virtfusion_traffic_block_unit'], 'Retain GiB.');
assertSameValue('2026-12-31 23:59:59', $activation->Record->expiry, 'Blesta expiry is UTC.');
$completed = $records->saved;
$blocks->calls = [];
assertSameValue(true, is_array($activate()), 'Repeat local activation offline.');
$records->saved = '{';
assertSameValue(null, $activate(), 'Unreadable state must not trigger a purchase.');
$records->saved = str_replace('"service_id":77', '"service_id":78', $completed);
assertSameValue(null, $activate(), 'Reject another child operation.');
assertSameValue([], $blocks->calls, 'No VF reads or writes for completed or mismatched operations.');
$records->saved = null;
$blocks->status = 422;
assertSameValue(null, $activate(), 'Rejected purchase does not succeed.');
assertSameValue('rejected', $state(), 'Distinguish rejection from unknown.');
$blocks->calls = [];
$blocks->period['end'] = '2027-12-31 23:59:59';
assertSameValue(null, $activate(), 'No retry across periods even when month number repeats.');
$blocks->period['end'] = '2026-12-31 23:59:59';
$blocks->unit = 1000000000;
assertSameValue(null, $activate(), 'No retry after a panel unit change.');
assertSameValue(false, in_array('post', $blocks->calls, true), 'Drift cannot grant traffic.');
$blocks->unit = 1073741824;
$blocks->status = 0;
assertSameValue(null, $activate(), 'Retry after explicit rejection may time out.');
assertSameValue('provisioning_unknown', $state(), 'Ambiguous outcome persists.');
$unknown = $records->saved;
$blocks->calls = [];
$blocks->assigned = [['id' => 8, 'traffic' => 100] + $blocks->period];
assertSameValue(null, $activate(), 'Do not infer ownership from amount.');
assertSameValue([], $blocks->calls, 'Automatic retry is inert.');
assertSameValue(null, $check(['confirm_absent' => 1]), 'Cannot confirm absence with a matching block.');
assertSameValue(null, $check(['link_block' => 1, 'block_id' => 9]), 'Reject wrong assignment ID.');
$check(['link_block' => 1, 'block_id' => 8]);
assertSameValue('completed', $state(), 'Staff link a verified block.');
assertSameValue(8, array_column($activate(), 'value', 'key')['virtfusion_traffic_block_id'], 'Retain verified ID.');
$records->saved = $unknown;
$blocks->assigned = null;
assertSameValue(null, $check(['confirm_absent' => 1]), 'An omitted assignment list does not prove absence.');
$blocks->assigned = [];
$check(['confirm_absent' => 1]);
assertSameValue('retry_confirmed', $state(), 'Check absence in the exact period.');
$blocks->assigned = [['id' => 10, 'traffic' => 100] + $blocks->period];
assertSameValue(null, $activate(), 'Check again immediately before posting.');
assertSameValue('provisioning_unknown', $state(), 'A delayed grant requires rechecking.');
assertSameValue(false, in_array('post', $blocks->calls, true), 'No duplicate purchase.');
$activation->onLock = static function () use ($records, $completed) { $records->saved = $completed; };
$check(['confirm_absent' => 1]);
assertSameValue('completed', $state(), 'A stale reconciliation must not reopen a completed activation.');
