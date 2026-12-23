<?php
/**
 * Shared helpers for the client and admin firewall views.
 *
 * Expects, before the include:
 *  $admin (bool), $nic, $nics, $rules, $owner, $notice, $level, $http, $refresh_failed,
 *  $native, $draft, $switchable
 *
 * Provides: $fw_icon, $fw_esc, $fw_t, $fw_start, $fw_button, $fw_icon_button,
 * $fw_state_chip, $fw_user_rules, $fw_managed_rules, $fw_render_rules
 */

$fw_paths = [
    'shield' => '<path d="M12 3l7.5 3v5.1c0 4.4-3.1 7.6-7.5 9.4-4.4-1.8-7.5-5-7.5-9.4V6z"/>',
    'check' => '<path d="M5 12.5l4.5 4.5L19 7"/>',
    'ban' => '<circle cx="12" cy="12" r="8.6"/><path d="M6 6l12 12"/>',
    'dir-in' => '<path d="M12 4.5v13"/><path d="M6.5 12L12 17.5 17.5 12"/>',
    'dir-out' => '<path d="M12 19.5v-13"/><path d="M6.5 12L12 6.5 17.5 12"/>',
    'dir-both' => '<path d="M8 19V7.8"/><path d="M4.8 10.8 8 7.6l3.2 3.2"/><path d="M16 5v11.2"/><path d="M12.8 13.2 16 16.4l3.2-3.2"/>',
    'arrow' => '<path d="M4.5 12h14"/><path d="M13 6.5l5.5 5.5-5.5 5.5"/>',
    'trash' => '<path d="M4 6.5h16"/><path d="M8.5 6.5V5a1.5 1.5 0 0 1 1.5-1.5h4A1.5 1.5 0 0 1 15.5 5v1.5"/><path d="M6 6.5l1 13.5h10l1-13.5"/><path d="M10 10.5v6M14 10.5v6"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'lock' => '<rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
    'sync' => '<path d="M20 12a8 8 0 1 1-2.34-5.66"/><path d="M20 3.5V8h-4.5"/>',
    'power' => '<path d="M12 3v8"/><path d="M6.3 6.6a8 8 0 1 0 11.4 0"/>',
    'user' => '<circle cx="12" cy="8.2" r="3.7"/><path d="M4.5 20.5c.6-4 3.6-5.8 7.5-5.8s6.9 1.8 7.5 5.8"/>',
    'user-shield' => '<circle cx="10" cy="8.2" r="3.5"/><path d="M3 20.5c.5-3.7 3.4-5.4 7-5.4 1 0 2 .14 2.85.4"/><path d="M16.5 11l4.5 1.7v3c0 2.7-1.9 4.6-4.5 5.8-2.6-1.2-4.5-3.1-4.5-5.8v-3z"/>',
    'clip' => '<path d="M21.4 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
    'inbox' => '<path d="M22 12h-5.5l-2 3h-5l-2-3H2"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
    'network' => '<rect x="9" y="3" width="6" height="6" rx="1.2"/><rect x="3" y="15" width="6" height="6" rx="1.2"/><rect x="15" y="15" width="6" height="6" rx="1.2"/><path d="M12 9v3M6 15v-1.5h12V15"/>',
    'list' => '<path d="M8 6h13M8 12h13M8 18h13"/><path d="M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
    'clock' => '<circle cx="12" cy="12" r="8.6"/><path d="M12 7.5V12l3 2.5"/>',
    'info' => '<circle cx="12" cy="12" r="8.6"/><path d="M12 11v5"/><path d="M12 7.6h.01"/>',
    'warn' => '<path d="M10.3 3.8L2.6 17.4a1.8 1.8 0 0 0 1.6 2.8h15.6a1.8 1.8 0 0 0 1.6-2.8L13.7 3.8a1.8 1.8 0 0 0-3.4 0z"/><path d="M12 8.5v4.6"/><path d="M12 16.4h.01"/>',
];
// Inline stroke icons keep these views independent from icon fonts: the admin
// theme loads Bootstrap Icons only, Meridian loads Bootstrap Icons, and the
// classic client theme loads FontAwesome, so no icon font covers every context.
$fw_icon = function ($name) use ($fw_paths) {
    return '<svg class="vf-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($fw_paths[$name] ?? $fw_paths['info']) . '</svg>';
};
$fw_esc = fn($value) => $this->Html->safe((string) $value);
$fw_t = fn($key) => $fw_esc(Language::_('VirtfusionDirectProvisioningMod.firewall.' . $key, true));

$fw_start = function ($op, $ruleId = null) use ($nic) {
    $this->Form->create(null);
    $this->Form->fieldHidden('vf_op', $op);
    if ($nic && !in_array($op, ['grant', 'revoke'], true)) {
        $this->Form->fieldHidden('vf_nic', $nic->tag);
        $this->Form->fieldHidden('vf_interface_id', (string) $nic->id);
    }
    if ($ruleId !== null) {
        $this->Form->fieldHidden('rule_id', (string) $ruleId);
    }
};
$fw_op_icons = [
    'enable' => 'power', 'disable' => 'power', 'apply' => 'sync',
    'grant' => 'user', 'revoke' => 'ban', 'attach' => 'clip',
    'rule_on' => 'power', 'rule_off' => 'power', 'delete' => 'trash'
];
$fw_button = function ($op, $ruleId = null, $confirm = false, $style = 'primary')
use ($fw_start, $fw_t, $fw_esc, $fw_icon, $fw_op_icons) {
    $fw_start($op, $ruleId); ?>
    <button type="submit" class="btn btn-sm btn-outline-<?php echo $fw_esc($style); ?> vf-btn"
        <?php if ($confirm) { ?>data-message="<?php echo $fw_t('confirm_' . $op); ?>" onclick="return confirm(this.dataset.message)"<?php } ?>>
        <?php echo $fw_icon($fw_op_icons[$op] ?? 'shield'); ?>
        <span><?php echo $fw_t($op); ?></span>
    </button>
    <?php $this->Form->end();
};
$fw_icon_button = function ($op, $ruleId, $style, $confirm = false)
use ($fw_start, $fw_t, $fw_esc, $fw_icon, $fw_op_icons) { ?>
    <?php $fw_start($op, $ruleId); ?>
    <button type="submit" class="btn vf-icon-btn btn-outline-<?php echo $fw_esc($style); ?>"
        aria-label="<?php echo $fw_t($op); ?>" title="<?php echo $fw_t($op); ?>"
        <?php if ($confirm) { ?>data-message="<?php echo $fw_t('confirm_' . $op); ?>" onclick="return confirm(this.dataset.message)"<?php } ?>>
        <?php echo $fw_icon($fw_op_icons[$op] ?? 'shield'); ?>
    </button>
    <?php $this->Form->end();
};
$fw_state_chip = function ($value, $onKey = 'enabled', $offKey = 'disabled') use ($fw_t) { ?>
    <span class="badge vf-chip <?php echo $value === true ? 'vf-chip--on'
        : ($value === false ? 'vf-chip--off' : 'vf-chip--warn'); ?>">
        <span class="vf-dot <?php echo $value === true ? 'vf-dot--on' : ($value === false ? 'vf-dot--off' : 'vf-dot--unknown'); ?>"></span>
        <?php echo is_bool($value) ? $fw_t($value ? $onKey : $offKey) : ' — '; ?>
    </span>
<?php };
// Segmented radio group (plain CSS on radio inputs, no Bootstrap JS/classes).
$fw_segment = function ($name, array $choices, $current) use ($fw_esc, $fw_t) { ?>
    <div class="vf-seg" role="radiogroup" aria-label="<?php echo $fw_t($name); ?>">
        <?php foreach ($choices as $value => $label) { ?>
            <input type="radio" id="vf-r-<?php echo $fw_esc($name . '-' . $value); ?>"
                name="<?php echo $fw_esc($name); ?>" value="<?php echo $fw_esc($value); ?>"
                <?php echo (string) $current === (string) $value ? 'checked' : ''; ?>>
            <label for="vf-r-<?php echo $fw_esc($name . '-' . $value); ?>"><?php echo $fw_esc($label); ?></label>
        <?php } ?>
    </div>
<?php };
$fw_defaults = ['direction' => 'both', 'rule_action' => 'allow', 'protocol' => 'tcp', 'ipType' => '4'];

$fw_user_rules = [];
$fw_managed_rules = [];
foreach ((array) $rules as $fw_rule) {
    if (($fw_rule->locked ?? null) !== false || isset($fw_rule->rulesetId)) {
        $fw_managed_rules[] = $fw_rule;
    } else {
        $fw_user_rules[] = $fw_rule;
    }
}
unset($fw_rule);
$fw_dir_icons = ['in' => 'dir-in', 'out' => 'dir-out', 'both' => 'dir-both'];
$fw_act_icons = ['allow' => 'check', 'deny' => 'ban', 'reject' => 'arrow'];
$fw_render_rules = function (array $fw_ruleList, $fw_emptyKey, $fw_show_priority)
use ($admin, $native, $fw_t, $fw_esc, $fw_icon, $fw_icon_button, $fw_state_chip) {
    // Show rules in the order they execute. Keep the API objects untouched.
    $sorted = array_values($fw_ruleList);
    usort($sorted, static fn($left, $right)
        => ((int) ($left->priority ?? 100000)) <=> ((int) ($right->priority ?? 100000)));
    if (!$sorted) {
        ?>
        <div class="card-body text-center text-muted py-4"><?php echo $fw_t($fw_emptyKey); ?></div>
        <?php
        return;
    }
    $fw_act_icons = ['allow' => 'check', 'deny' => 'ban', 'reject' => 'arrow'];
    ?>
    <div class="table-responsive">
        <table class="table table-sm mb-0 vf-rules-table">
            <thead>
                <tr>
                    <th scope="col"><?php echo $fw_t('source'); ?></th>
                    <th scope="col"><?php echo $fw_t('destination'); ?></th>
                    <th scope="col"><?php echo $fw_t('protocol'); ?></th>
                    <th scope="col"><?php echo $fw_t('rule_action'); ?></th>
                    <th scope="col"><?php echo $fw_t('direction'); ?></th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sorted as $fw_rule) {
                    $fw_managed = ($fw_rule->locked ?? null) !== false || isset($fw_rule->rulesetId);
                    $fw_rid = (int) $fw_rule->id;
                    $fw_rule_enabled = $fw_rule->enabled ?? null;
                    $fw_action = strtolower((string) ($fw_rule->action ?? ''));
                    $fw_protocol = strtolower((string) ($fw_rule->protocol ?? ''));
                    $fw_direction = strtolower((string) ($fw_rule->direction ?? ''));
                    $fw_source = (string) ($fw_rule->sourceAddress ?? '*');
                    $fw_destination = (string) ($fw_rule->destinationAddress ?? '*');
                    $fw_source_port = $fw_rule->sourcePort ?? null;
                    $fw_destination_port = $fw_rule->destinationPort ?? null;
                    $fw_ipv = $fw_rule->ipType ?? null;
                    ?>
                    <tr class="vf-rule-row<?php echo $fw_managed ? ' vf-rule-row--locked' : ''; ?>">
                        <td>
                            <?php if ($fw_source === '*' || $fw_source === '') { ?>
                                <span class="text-muted"><?php echo $fw_t('any'); ?></span>
                            <?php } else { ?>
                                <code><?php echo $fw_esc($fw_source); ?></code>
                            <?php } ?>
                            <?php if ($fw_source_port !== null && $fw_source_port !== '') { ?>
                                <span class="text-muted">: <?php echo $fw_esc($fw_source_port); ?></span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($fw_destination === '*' || $fw_destination === '') { ?>
                                <span class="text-muted"><?php echo $fw_t('any'); ?></span>
                            <?php } else { ?>
                                <code><?php echo $fw_esc($fw_destination); ?></code>
                            <?php } ?>
                            <?php if ($fw_destination_port !== null && $fw_destination_port !== '') { ?>
                                <span class="text-muted">: <?php echo $fw_esc($fw_destination_port); ?></span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($fw_protocol !== '') { ?>
                                <span class="vf-proto"><?php echo $fw_esc(strtoupper($fw_protocol)); ?></span>
                            <?php } ?>
                            <?php if ($fw_ipv === '4' || $fw_ipv === '6' || $fw_ipv === 4 || $fw_ipv === 6) { ?>
                                <span class="text-muted small">IPv<?php echo $fw_esc($fw_ipv); ?></span>
                            <?php } ?>
                            <?php if (isset($fw_rule->icmp->type)) { ?>
                                <div class="small text-muted">ICMP <?php echo (int) $fw_rule->icmp->type . '/' . $fw_esc($fw_rule->icmp->code ?? '*'); ?></div>
                            <?php } ?>
                            <?php if (isset($fw_rule->rateLimit->rate)) { ?>
                                <div class="small text-muted">
                                    <?php echo $fw_t('rate'); ?>: <?php echo (int) $fw_rule->rateLimit->rate . '/' . $fw_esc($fw_rule->rateLimit->per ?? ''); ?>
                                    <?php if (!empty($fw_rule->rateLimit->perSource)) { echo ' · ' . $fw_t('per_source'); } ?>
                                    <?php if (isset($fw_rule->rateLimit->burst)) { echo ' · ' . $fw_t('burst') . ' ' . (int) $fw_rule->rateLimit->burst; } ?>
                                </div>
                            <?php } ?>
                            <?php if (!$native && ($fw_rule->engine ?? '') === 'native') { ?>
                                <div class="small vf-native-warn"><?php echo $fw_icon('warn'); ?><?php echo $fw_t('native_only'); ?></div>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($fw_action !== '') { ?>
                                <span class="badge vf-chip vf-act vf-act--<?php echo $fw_esc($fw_action === 'allow' || $fw_action === 'deny' || $fw_action === 'reject' ? $fw_action : 'none'); ?>">
                                    <?php echo $fw_icon($fw_act_icons[$fw_action] ?? 'shield'); ?>
                                    <?php echo $fw_esc($fw_action); ?>
                                </span>
                            <?php } ?>
                        </td>
                        <td class="text-muted small"><?php echo $fw_esc(strtoupper($fw_direction)); ?></td>
                        <td class="vf-right">
                            <div class="vf-rule-tools">
                                <?php if ($fw_managed) { ?>
                                    <?php $fw_state_chip($fw_rule_enabled, 'on', 'off'); ?>
                                    <span class="vf-locked" title="<?php echo $fw_t('locked'); ?>">
                                        <?php echo $fw_icon('lock'); ?><?php echo $fw_t('locked'); ?>
                                    </span>
                                <?php } else { ?>
                                    <?php if ($fw_rule_enabled === false) {
                                        $fw_state_chip(false, 'on', 'off');
                                    } ?>
                                    <?php if ($admin && $fw_show_priority && isset($fw_rule->priority)) { ?>
                                        <span class="vf-pri"><?php echo (int) $fw_rule->priority; ?></span>
                                    <?php } ?>
                                    <?php if (is_bool($fw_rule_enabled)) {
                                        $fw_icon_button($fw_rule_enabled ? 'rule_off' : 'rule_on', $fw_rid, 'primary');
                                    } ?>
                                    <?php $fw_icon_button('delete', $fw_rid, 'danger', true); ?>
                                <?php } ?>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php
};
?>
<style>
/* Firewall rules and controls. The structure leans on Bootstrap components
   (card, table, badge, btn, alert, form-control) that exist in both the
   BS4 client theme and BS5 Meridian/Paradigm, so each portal renders them with
   its own native look. Only the pieces Bootstrap lacks are defined here. */
.vf-fw {
    /* Meridian first, Paradigm second, plain fallbacks for the classic client theme. */
    --fw-line: var(--border-color, #dfe3ec);
    --fw-soft: var(--body-bg, rgba(15, 23, 42, .03));
    --fw-ink: var(--text-primary, inherit);
    --fw-muted: var(--text-muted, #6c757d);
    --fw-blue: var(--primary, var(--accent-color, #0d6efd));
    --fw-mono: var(--font-mono, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace);
    color: var(--fw-ink);
    font-size: .92rem;
}
.vf-fw * { box-sizing: border-box; }
.vf-fw hr { border-color: var(--fw-line); opacity: 1; }
.vf-fw code { font-family: var(--fw-mono); word-break: break-all; }
.vf-fw .vf-ic { width: 1em; height: 1em; flex: 0 0 auto; }
.vf-fw .vf-f-label { font-size: .74rem; font-weight: 650; letter-spacing: .04em; text-transform: uppercase; color: var(--fw-muted); margin-bottom: .28rem; display: block; }
.vf-fw .vf-title { display: inline-flex; align-items: center; gap: .5rem; font-weight: 650; }
.vf-fw .vf-title .vf-ic { color: var(--fw-blue); }
.vf-fw .vf-hint { font-size: .82rem; color: var(--fw-muted); }
.vf-fw .vf-http { color: var(--fw-muted); }
/* Semantic chips: rgba tints work over light and dark surfaces alike. */
.vf-fw .vf-chip { font-weight: 650; }
.vf-fw .vf-chip--on { background: rgba(25, 135, 84, .14); color: #14663f; border: 1px solid rgba(25, 135, 84, .3); }
.vf-fw .vf-chip--off { background: rgba(15, 23, 42, .06); color: var(--fw-muted); border: 1px solid rgba(15, 23, 42, .08); }
.vf-fw .vf-chip--warn { background: rgba(255, 193, 7, .22); color: #6a4b00; border: 1px solid rgba(255, 193, 7, .45); }
.vf-fw .vf-chip--soft { background: rgba(13, 110, 253, .1); color: var(--fw-blue); border: 1px solid rgba(13, 110, 253, .2); }
html[data-theme="dark"] .vf-fw .vf-chip--on,
html[data-bs-theme="dark"] .vf-fw .vf-chip--on { background: rgba(25, 135, 84, .28); color: #6ee7b7; }
html[data-theme="dark"] .vf-fw .vf-chip--off,
html[data-bs-theme="dark"] .vf-fw .vf-chip--off { background: rgba(255, 255, 255, .08); color: #cbd5e1; border-color: rgba(255, 255, 255, .12); }
html[data-theme="dark"] .vf-fw .vf-chip--warn,
html[data-bs-theme="dark"] .vf-fw .vf-chip--warn { background: rgba(255, 193, 7, .3); color: #fde68a; }
html[data-theme="dark"] .vf-fw .vf-chip--soft,
html[data-bs-theme="dark"] .vf-fw .vf-chip--soft { background: rgba(13, 110, 253, .3); color: #93c5fd; }
.vf-fw .vf-dot { width: .55rem; height: .55rem; border-radius: 50%; display: inline-block; }
.vf-fw .vf-dot--on { background: #198754; box-shadow: 0 0 0 3px rgba(25, 135, 84, .16); }
.vf-fw .vf-dot--off { background: #94a3b8; }
.vf-fw .vf-dot--unknown { background: #f0ad4e; }
.vf-fw .vf-if-tag { font-family: var(--fw-mono); font-size: .74rem; color: var(--fw-muted); }
/* Rule table */
.vf-fw .vf-rules-table { font-size: .86rem; }
.vf-fw .vf-rules-table th { font-size: .68rem; font-weight: 650; text-transform: uppercase; letter-spacing: .05em; color: var(--fw-muted); white-space: nowrap; }
.vf-fw .vf-rules-table td { vertical-align: middle; }
.vf-fw .vf-right { text-align: right; white-space: nowrap; }
.vf-fw .vf-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; }
.vf-fw .vf-act { letter-spacing: .06em; text-transform: uppercase; font-size: .7rem; }
.vf-fw .vf-act--allow { background: rgba(25, 135, 84, .14); color: #14663f; }
.vf-fw .vf-act--deny { background: rgba(220, 53, 69, .12); color: #a71d2a; }
.vf-fw .vf-act--reject { background: rgba(255, 193, 7, .22); color: #6a4b00; }
.vf-fw .vf-act--none { background: rgba(15, 23, 42, .06); color: var(--fw-muted); }
html[data-theme="dark"] .vf-fw .vf-act--allow,
html[data-bs-theme="dark"] .vf-fw .vf-act--allow { color: #6ee7b7; }
html[data-theme="dark"] .vf-fw .vf-act--deny,
html[data-bs-theme="dark"] .vf-fw .vf-act--deny { color: #fda4af; }
html[data-theme="dark"] .vf-fw .vf-act--reject,
html[data-bs-theme="dark"] .vf-fw .vf-act--reject { color: #fde68a; }
html[data-theme="dark"] .vf-fw .vf-act--none,
html[data-bs-theme="dark"] .vf-fw .vf-act--none { color: #cbd5e1; }
.vf-fw .vf-proto { font-family: var(--fw-mono); font-weight: 650; }
.vf-fw .vf-pri { font-family: var(--fw-mono); font-size: .74rem; color: var(--fw-muted); }
.vf-fw .vf-rule-tools { display: inline-flex; align-items: center; justify-content: flex-end; gap: .35rem; }
.vf-fw .vf-icon-btn { width: 2rem; height: 2rem; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; }
.vf-fw .vf-locked { display: inline-flex; align-items: center; gap: .3rem; font-size: .74rem; color: var(--fw-muted); }
.vf-fw .vf-native-warn { display: flex; align-items: center; gap: .35rem; color: #b45309; }
.vf-fw .vf-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; }
.vf-fw .vf-cluster { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
.vf-fw .vf-grow { flex: 1 1 auto; }
/* Segmented radio group */
.vf-fw .vf-seg { display: flex; border: 1px solid var(--fw-line); border-radius: 6px; overflow: hidden; background: transparent; }
.vf-fw .vf-seg input { position: absolute; opacity: 0; width: 0; height: 0; }
.vf-fw .vf-seg label { flex: 1 1 0; margin: 0; text-align: center; padding: .34rem .5rem; font-size: .76rem; font-weight: 650; letter-spacing: .03em; color: var(--fw-muted); cursor: pointer; user-select: none; border-left: 1px solid var(--fw-line); white-space: nowrap; }
.vf-fw .vf-seg label:first-of-type { border-left: 0; }
.vf-fw .vf-seg input:checked + label { background: var(--fw-blue); color: #fff; }
.vf-fw .vf-seg input:focus-visible + label { outline: 2px solid var(--fw-blue); outline-offset: -2px; }
.vf-fw .vf-pair { display: flex; align-items: stretch; }
.vf-fw .vf-pair input.form-control { border-radius: 6px 0 0 6px; }
.vf-fw .vf-pair input.vf-port-input { flex: 0 0 6.5rem; width: 6.5rem; border-left: 0; border-radius: 0 6px 6px 0; }
.vf-fw .vf-pair .vf-sep { display: flex; align-items: center; padding: 0 .45rem; color: var(--fw-muted); border-top: 1px solid var(--fw-line); border-bottom: 1px solid var(--fw-line); font-size: .8rem; }
/* Popout panes (details based, no JavaScript, identical in BS4 and BS5) */
.vf-fw .vf-add-toggle { white-space: nowrap; }
.vf-fw .vf-add-panel { border-top: 1px dashed var(--fw-line); margin-top: .8rem; padding-top: .8rem; }
.vf-fw details.vf-popout > summary { list-style: none; cursor: pointer; }
.vf-fw details.vf-popout > summary::-webkit-details-marker { display: none; }
.vf-fw details.vf-popout[open] > summary .vf-caret { transform: rotate(90deg); }
.vf-fw .vf-caret { display: inline-flex; transition: transform .15s ease; color: var(--fw-muted); font-size: .75rem; }
.vf-fw .vf-fold { border: 1px dashed var(--fw-line); border-radius: 6px; padding: .6rem .8rem; margin-top: .9rem; }
.vf-fw .vf-fold > summary { display: flex; align-items: center; gap: .4rem; font-size: .78rem; font-weight: 650; color: var(--fw-muted); cursor: pointer; list-style: none; }
.vf-fw .vf-fold > summary::-webkit-details-marker { display: none; }
.vf-fw .vf-builder-foot {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .7rem;
    margin-top: .95rem; padding-top: .8rem; border-top: 1px dashed var(--fw-line);
}
</style>
