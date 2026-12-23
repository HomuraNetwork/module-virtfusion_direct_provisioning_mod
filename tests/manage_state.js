const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');

// Stub the server-rendered literals and parse each independent script.
for (const name of ['manage_ajax', 'network_addresses', 'action_result']) {
    const text = fs.readFileSync(__dirname + '/../views/default/' + name + '.pdt', 'utf8');
    for (const [, script] of text.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/g)) {
        new vm.Script(script.replace(/<\?php[^]*?\?>/g, '1'), {filename: name});
    }
}

const source = fs.readFileSync(__dirname + '/../views/default/manage_ajax.pdt', 'utf8');
const syncBuildProgress = vm.runInNewContext('(' + source.slice(
    source.indexOf('function syncBuildProgress('),
    source.indexOf('function updateResponseMessage(')
) + ')');
for (const [delta, expected] of [
    [{}, null],
    [{buildJob: 'running'}, null],
    [{buildJob: 'pending'}, null],
    [{builtAt: 'new'}, 'alert-success'],
    [{buildJob: 'finished'}, 'alert-success'],
    [{buildFailed: true}, 'alert-danger'],
    [{previousFailed: true, buildFailed: true}, null],
    [{previousFailed: true, buildFailed: true, buildJob: 'failed'}, 'alert-danger'],
    [{previousFailed: true, buildFailed: true, buildJob: 'running'}, null],
    [{buildJob: 'failed'}, 'alert-danger'],
    [{tasksKnown: false, builtAt: 'new'}, null],
    [{tasksLocked: true, builtAt: 'new'}, null]
]) {
    const attrs = {'data-vf-previous-built': 'old', 'data-vf-previous-failed': String(!!delta.previousFailed)};
    let alert = null;
    const progress = {
        getAttribute: key => attrs[key],
        setAttribute: (key, value) => { attrs[key] = value; },
        querySelectorAll: () => [],
        querySelector: () => null,
        classList: {remove() {}, add(value) { alert = value; }}
    };
    const root = {...progress, querySelector: key => key === '[data-vf-build-progress]' ? progress : null};
    syncBuildProgress(root, {tasksKnown: true, built: true, builtAt: 'old', ...delta});
    assert.equal(alert, expected);
}
console.log('Manage state: ok');

const updateAddressList = vm.runInNewContext('(' + source.slice(
    source.indexOf('function updateAddressList('), source.indexOf('function updateState(')
) + ')');
const fields = {};
const item = {setAttribute() {}, querySelector: key => fields[key] ||= {setAttribute() {}}};
const list = {children: [], replaceChildren() {}, appendChild(el) { this.children.push(el); }, setAttribute() {}};
const template = {content: {firstElementChild: {cloneNode: () => item}}, getAttribute: () => ''};
const current = {querySelector: selector => selector.includes('template') ? template : list};
updateAddressList(current, 'ipv4', ['192.0.2.50'], '192.0.2.50', {'192.0.2.50': 50});
assert.equal(fields['input[name="ip_id"]'].value, '50');
assert.equal(fields['input[name="ip_main"]'].value, '1');
updateAddressList(current, 'ipv4', ['192.0.2.50'], '192.0.2.55', {'192.0.2.50': 101});
assert.equal(fields['input[name="ip_id"]'].value, '101');
assert.equal(fields['input[name="ip_main"]'].value, '0');
console.log('Manage address snapshot: ok');

assert.equal(fields['[data-vf-set-primary]'].hidden, true);
updateAddressList(current, 'ipv4', ['192.0.2.11'], '192.0.2.50', {'192.0.2.11': 11}, ['192.0.2.11']);
assert.equal(fields['[data-vf-set-primary]'].hidden, false);
assert.equal(fields['input[name="previous_main"]'].value, '192.0.2.50');
updateAddressList(current, 'ipv4', ['192.0.2.11'], '192.0.2.11', {'192.0.2.11': 11}, []);
assert.equal(fields['[data-vf-set-primary]'].hidden, true);
console.log('Admin primary selection: ok');

const ipv6Refresh = vm.runInNewContext('(function (current, state) {' + source.slice(
    source.indexOf('var ipv6Available ='), source.indexOf('if (ipv6Action) {')
) + '})');
const toggle = {checked: false, defaultChecked: true, disabled: false};
const marker = {};
const help = {textContent: '', getAttribute: key => key === 'data-vf-help-enabled' ? 'enabled-helper' : 'enable-helper'};
const option = {querySelector: key => key.includes('toggle') ? toggle : (key.includes('help') ? help : marker)};
const unavailable = {hidden: false};
const poll = (ipv6Enabled, ipv6Available) => ipv6Refresh({
    querySelectorAll: selector => selector.includes('unavailable') ? [unavailable] : [option]
}, {network: {ipv6Enabled, ipv6Available}});
poll(true, true);
assert.equal(toggle.checked, true);
assert.equal(toggle.disabled, true, 'Enabled IPv6 cannot be turned off for users.');
assert.equal(marker.disabled, true);
assert.equal(unavailable.hidden, true);
poll(false, false);
assert.equal(toggle.disabled, true);
assert.equal(marker.disabled, true);
assert.equal(unavailable.hidden, false);
poll(false, true);
assert.equal(toggle.checked, false);
assert.equal(toggle.disabled, false);
assert.equal(marker.disabled, false);
assert.equal(unavailable.hidden, true);
console.log('IPv6 selection during polling: ok');
