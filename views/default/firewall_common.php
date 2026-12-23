<?php
/**
 * Shared helpers for the client and admin firewall views.
 *
 * Expects, before the include:
 *  $admin (bool), $nic, $nics, $rules, $owner, $notice, $level, $http, $refresh_failed,
 *  $native, $counters, $draft, $switchable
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
    'gauge' => '<path d="M22 12.5h-4l-2.5 7.5-4-15-3 7.5H2"/>',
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
    $this->Form->create(null, ['class' => 'vf-form-inline']);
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
    'enable' => 'power', 'disable' => 'power', 'apply' => 'sync', 'counters' => 'gauge',
    'grant' => 'user', 'revoke' => 'ban', 'attach' => 'clip',
    'rule_on' => 'power', 'rule_off' => 'power', 'delete' => 'trash'
];
$fw_button = function ($op, $ruleId = null, $confirm = false, $style = 'primary')
use ($fw_start, $fw_t, $fw_esc, $fw_icon, $fw_op_icons) {
    $fw_start($op, $ruleId); ?>
    <button type="submit" class="btn vf-btn btn-outline-<?php echo $fw_esc($style); ?>"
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
    <span class="vf-chip <?php echo $value === true ? 'vf-chip--on' : ($value === false ? 'vf-chip--off' : 'vf-chip--warn'); ?>">
        <span class="vf-dot <?php echo $value === true ? 'vf-dot--on' : ($value === false ? 'vf-dot--off' : 'vf-dot--unknown'); ?>"></span>
        <?php echo is_bool($value) ? $fw_t($value ? $onKey : $offKey) : ' — '; ?>
    </span>
<?php };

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
$fw_render_rules = function (array $fw_ruleList, $fw_emptyKey)
use ($admin, $native, $counters, $fw_t, $fw_esc, $fw_icon, $fw_icon_button, $fw_state_chip, $fw_dir_icons, $fw_act_icons) {
    ob_start();
    ?>
    <?php if (!$fw_ruleList) { ?>
        <div class="vf-empty">
            <?php echo $fw_icon('inbox'); ?>
            <div><?php echo $fw_t($fw_emptyKey); ?></div>
        </div>
    <?php } else { ?>
        <?php foreach ($fw_ruleList as $fw_rule) {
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
            $fw_hit = $counters !== null ? ($counters[$fw_rid]->matched ?? null) : null;
            $fw_ipv = $fw_rule->ipType ?? null;
            ?>
            <div class="vf-rule">
                <div class="vf-rule-act">
                    <?php if ($fw_action !== '') { ?>
                        <span class="vf-act vf-act--<?php echo $fw_esc($fw_action === 'allow' || $fw_action === 'deny' || $fw_action === 'reject' ? $fw_action : 'none'); ?>">
                            <?php echo $fw_icon($fw_act_icons[$fw_action] ?? 'shield'); ?>
                            <?php echo $fw_esc($fw_action); ?>
                        </span>
                    <?php } else { ?>
                        <span class="vf-act vf-act--none"><?php echo $fw_icon('shield'); ?></span>
                    <?php } ?>
                </div>
                <div class="vf-rule-main">
                    <div class="vf-meta">
                        <?php if ($fw_protocol !== '') { ?>
                            <span class="vf-chip vf-chip--soft vf-proto"><?php echo $fw_esc($fw_protocol); ?></span>
                        <?php } ?>
                        <?php if ($fw_direction !== '') { ?>
                            <span class="vf-dir">
                                <?php echo $fw_icon($fw_dir_icons[$fw_direction] ?? 'arrow'); ?>
                                <?php echo $fw_esc($fw_direction); ?>
                            </span>
                        <?php } ?>
                        <?php if ($fw_ipv === '4' || $fw_ipv === '6' || $fw_ipv === 4 || $fw_ipv === 6) { ?>
                            <span class="vf-chip vf-chip--off">IPv<?php echo $fw_esc($fw_ipv); ?></span>
                        <?php } ?>
                        <?php if ($fw_managed) { ?>
                            <span class="vf-chip vf-chip--off"><?php echo $fw_icon('lock'); ?><?php echo $fw_t('managed'); ?></span>
                        <?php } elseif (isset($fw_rule->priority)) { ?>
                            <span class="vf-pri" title="<?php echo $fw_t('priority'); ?>">
                                <?php echo $fw_icon('gauge'); ?>
                                <?php echo (int) $fw_rule->priority; ?>
                            </span>
                        <?php } ?>
                    </div>
                    <div class="vf-flows">
                        <span class="vf-flow">
                            <span class="vf-flow-label"><?php echo $fw_t('source'); ?></span>
                            <?php if ($fw_source === '*' || $fw_source === '') { ?>
                                <span class="vf-any"><?php echo $fw_t('any'); ?></span>
                            <?php } else { ?>
                                <span class="vf-addr"><?php echo $fw_esc($fw_source); ?></span>
                            <?php } ?>
                            <?php if ($fw_source_port !== null && $fw_source_port !== '') { ?>
                                <span class="vf-port"><?php echo $fw_esc($fw_source_port); ?></span>
                            <?php } ?>
                        </span>
                        <span class="vf-arrow"><?php echo $fw_icon('arrow'); ?></span>
                        <span class="vf-flow">
                            <span class="vf-flow-label"><?php echo $fw_t('destination'); ?></span>
                            <?php if ($fw_destination === '*' || $fw_destination === '') { ?>
                                <span class="vf-any"><?php echo $fw_t('any'); ?></span>
                            <?php } else { ?>
                                <span class="vf-addr"><?php echo $fw_esc($fw_destination); ?></span>
                            <?php } ?>
                            <?php if ($fw_destination_port !== null && $fw_destination_port !== '') { ?>
                                <span class="vf-port"><?php echo $fw_esc($fw_destination_port); ?></span>
                            <?php } ?>
                        </span>
                    </div>
                    <?php if (isset($fw_rule->icmp->type) || isset($fw_rule->rateLimit->rate)) { ?>
                        <div class="vf-extra">
                            <?php if (isset($fw_rule->icmp->type)) { ?>
                                <span>ICMP <code><?php echo (int) $fw_rule->icmp->type . '/' . $fw_esc($fw_rule->icmp->code ?? '*'); ?></code></span>
                            <?php } ?>
                            <?php if (isset($fw_rule->rateLimit->rate)) { ?>
                                <span><?php echo $fw_t('rate'); ?>: <code><?php echo (int) $fw_rule->rateLimit->rate . '/' . $fw_esc($fw_rule->rateLimit->per ?? ''); ?></code></span>
                                <?php if (!empty($fw_rule->rateLimit->perSource)) { ?><span><?php echo $fw_t('per_source'); ?></span><?php } ?>
                                <?php if (isset($fw_rule->rateLimit->burst)) { ?><span><?php echo $fw_t('burst'); ?> <code><?php echo (int) $fw_rule->rateLimit->burst; ?></code></span><?php } ?>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!$native && ($fw_rule->engine ?? '') === 'native') { ?>
                        <div class="vf-native-warn"><?php echo $fw_icon('warn'); ?><?php echo $fw_t('native_only'); ?></div>
                    <?php } ?>
                </div>
                <div class="vf-rule-side">
                    <?php $fw_state_chip($fw_rule_enabled, 'on', 'off'); ?>
                    <div class="vf-rule-tools">
                        <?php if ($admin || !$fw_managed) {
                            if (is_bool($fw_rule_enabled)) {
                                $fw_icon_button($fw_rule_enabled ? 'rule_off' : 'rule_on', $fw_rid, 'primary');
                            }
                            $fw_icon_button('delete', $fw_rid, 'danger', true);
                        } ?>
                    </div>
                    <?php if ($counters !== null) { ?>
                        <div class="vf-counters" title="<?php echo $fw_t('matched'); ?>">
                            <?php echo $fw_hit ? (int) $fw_hit->packets . ' / ' . (int) $fw_hit->bytes : ' — '; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
    <?php
    return ob_get_clean();
};
?>
<style>
.vf-fw {
    /* Meridian first, Paradigm second, plain fallbacks for the classic client theme. */
    --fw-card: var(--card-bg, var(--bg-card, #fff));
    --fw-soft: var(--body-bg, var(--bg-secondary, #f6f8fb));
    --fw-head: rgba(15, 23, 42, .025);
    --fw-line: var(--border-color, #e2e8f0);
    --fw-ink: var(--text-primary, #0f172a);
    --fw-muted: var(--text-muted, var(--text-secondary, #64748b));
    --fw-blue: var(--primary, var(--accent-color, #2563eb));
    --fw-blue-ink: var(--primary-hover, var(--link-color, #1d4ed8));
    --fw-green: var(--success, var(--success-color, #059669));
    --fw-green-ink: #047857;
    --fw-red: var(--danger, var(--danger-color, #dc2626));
    --fw-red-ink: #b91c1c;
    --fw-amber: var(--warning, var(--warning-color, #d97706));
    --fw-amber-ink: #b45309;
    --fw-radius: 10px;
    --fw-mono: var(--font-mono, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace);
    color: var(--fw-ink);
    font-size: .93rem;
    line-height: 1.55;
}
html[data-theme="dark"] .vf-fw,
html[data-bs-theme="dark"] .vf-fw {
    --fw-head: rgba(255, 255, 255, .04);
    --fw-green-ink: #34d399;
    --fw-red-ink: #f87171;
    --fw-amber-ink: #fbbf24;
    --fw-blue-ink: #93c5fd;
}
.vf-fw * { box-sizing: border-box; }
.vf-fw code { font-family: var(--fw-mono); word-break: break-all; }
.vf-fw .vf-ic { width: 1em; height: 1em; flex: 0 0 auto; }
.vf-fw .vf-panel {
    background: var(--fw-card);
    border: 1px solid var(--fw-line);
    border-radius: var(--fw-radius);
    margin-bottom: 1.1rem;
    overflow: hidden;
}
.vf-fw .vf-panel-h {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .6rem 1rem;
    padding: .8rem 1.25rem;
    border-bottom: 1px solid var(--fw-line);
}
.vf-fw .vf-panel-b { padding: 1.05rem 1.25rem; }
.vf-fw .vf-panel-b--flush { padding: 0; }
.vf-fw .vf-panel-title { display: inline-flex; align-items: center; gap: .5rem; font-size: .95rem; font-weight: 700; }
.vf-fw .vf-panel-title .vf-ic { color: var(--fw-blue); font-size: 1.05em; }
.vf-fw details.vf-panel > summary .vf-panel-title .vf-ic { color: var(--fw-muted); }
.vf-fw .vf-panel-hint { color: var(--fw-muted); font-size: .82rem; margin-top: .2rem; max-width: 44rem; }
.vf-fw .vf-head-side { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .45rem; }
.vf-fw .vf-chip {
    display: inline-flex; align-items: center; gap: .35rem; white-space: nowrap;
    border: 1px solid transparent; border-radius: 999px;
    padding: .12rem .6rem; font-size: .72rem; font-weight: 650; letter-spacing: .02em;
}
.vf-fw .vf-chip--on { background: rgba(5, 150, 105, .12); color: var(--fw-green-ink); border-color: rgba(5, 150, 105, .3); }
.vf-fw .vf-chip--off { background: var(--fw-soft); color: var(--fw-muted); border-color: var(--fw-line); }
.vf-fw .vf-chip--warn { background: rgba(217, 119, 6, .12); color: var(--fw-amber-ink); border-color: rgba(217, 119, 6, .32); }
.vf-fw .vf-chip--soft { background: rgba(37, 99, 235, .1); color: var(--fw-blue-ink); border-color: rgba(37, 99, 235, .22); }
.vf-fw .vf-chip--count { background: transparent; color: var(--fw-muted); border-color: var(--fw-line); font-weight: 650; }
.vf-fw .vf-dot { width: .58rem; height: .58rem; border-radius: 50%; flex: 0 0 auto; }
.vf-fw .vf-dot--on { background: var(--fw-green); box-shadow: 0 0 0 3px rgba(5, 150, 105, .16); }
.vf-fw .vf-dot--off { background: var(--fw-muted); opacity: .55; }
.vf-fw .vf-dot--unknown { background: var(--fw-amber); }
.vf-fw .vf-note {
    display: flex; align-items: center; gap: .6rem; flex-wrap: wrap;
    padding: .7rem 1rem; margin-bottom: 1rem;
    border: 1px solid var(--fw-line); border-radius: 10px; font-weight: 550;
}
.vf-fw .vf-note--success { background: rgba(5, 150, 105, .09); color: var(--fw-green-ink); border-color: rgba(5, 150, 105, .3); }
.vf-fw .vf-note--danger { background: rgba(220, 38, 38, .09); color: var(--fw-red-ink); border-color: rgba(220, 38, 38, .3); }
.vf-fw .vf-note--warning { background: rgba(217, 119, 6, .09); color: var(--fw-amber-ink); border-color: rgba(217, 119, 6, .3); }
.vf-fw .vf-note--info { background: rgba(37, 99, 235, .09); color: var(--fw-blue-ink); border-color: rgba(37, 99, 235, .25); }
.vf-fw .vf-http { margin-left: auto; font-size: .75rem; border-radius: 6px; padding: 0 .4rem; opacity: .8; }
.vf-fw .vf-btn { display: inline-flex; align-items: center; gap: .45rem; border-radius: 9px; font-weight: 650; font-size: .82rem; }
.vf-fw .vf-icon-btn { width: 2.05rem; height: 2.05rem; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; font-size: .85rem; }
.vf-fw .vf-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .55rem; }
.vf-fw .vf-toolbar .form-control { width: auto; min-width: 14rem; border-radius: 8px; }
.vf-fw .vf-form-inline { display: inline-flex; gap: .55rem; align-items: flex-end; margin: 0; }
.vf-fw .vf-switch-label { display: block; font-size: .68rem; font-weight: 650; letter-spacing: .08em; text-transform: uppercase; color: var(--fw-muted); margin-bottom: .3rem; }
.vf-fw .vf-if-tag { font-family: var(--fw-mono); font-size: .72rem; color: var(--fw-muted); background: var(--fw-soft); border: 1px solid var(--fw-line); border-radius: 6px; padding: .06rem .45rem; }
.vf-fw .vf-rule { display: flex; gap: 1rem; padding: .85rem 1.25rem; border-top: 1px solid var(--fw-line); align-items: center; }
.vf-fw .vf-rule:first-child { border-top: 0; }
.vf-fw .vf-rule:hover { background: var(--fw-head); }
.vf-fw .vf-rule-act { flex: 0 0 auto; }
.vf-fw .vf-rule-main { flex: 1 1 auto; min-width: 0; }
.vf-fw .vf-rule-side { flex: 0 0 auto; display: flex; flex-direction: column; align-items: flex-end; gap: .5rem; min-width: 9rem; }
.vf-fw .vf-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; }
.vf-fw .vf-act {
    display: inline-flex; align-items: center; gap: .4rem; min-width: 5rem; justify-content: center;
    padding: .26rem .6rem; border-radius: 8px; font-size: .72rem; font-weight: 750; letter-spacing: .07em; text-transform: uppercase;
}
.vf-fw .vf-act--allow { background: rgba(5, 150, 105, .12); color: var(--fw-green-ink); }
.vf-fw .vf-act--deny { background: rgba(220, 38, 38, .11); color: var(--fw-red-ink); }
.vf-fw .vf-act--reject { background: rgba(217, 119, 6, .12); color: var(--fw-amber-ink); }
.vf-fw .vf-act--none { background: var(--fw-soft); color: var(--fw-muted); }
.vf-fw .vf-proto { font-family: var(--fw-mono); font-weight: 650; font-size: .74rem; }
.vf-fw .vf-dir { display: inline-flex; align-items: center; gap: .3rem; padding: .08rem .5rem; border-radius: 6px; background: var(--fw-soft); color: var(--fw-muted); font-size: .7rem; font-weight: 650; }
.vf-fw .vf-pri { font-family: var(--fw-mono); font-size: .72rem; color: var(--fw-muted); border: 1px dashed var(--fw-line); border-radius: 6px; padding: .04rem .45rem; }
.vf-fw .vf-flows { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .7rem; margin-top: .42rem; }
.vf-fw .vf-flow { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; min-width: 0; }
.vf-fw .vf-flow-label { font-size: .65rem; font-weight: 650; letter-spacing: .08em; text-transform: uppercase; color: var(--fw-muted); }
.vf-fw .vf-addr { font-family: var(--fw-mono); font-size: .8rem; background: var(--fw-soft); border: 1px solid var(--fw-line); border-radius: 6px; padding: .05rem .45rem; word-break: break-all; }
.vf-fw .vf-any { color: var(--fw-muted); font-size: .8rem; }
.vf-fw .vf-port { font-family: var(--fw-mono); font-size: .75rem; color: var(--fw-blue-ink); border: 1px solid rgba(37, 99, 235, .35); border-bottom-width: 2px; border-radius: 6px; padding: .01rem .4rem; }
.vf-fw .vf-arrow { color: var(--fw-muted); opacity: .7; }
.vf-fw .vf-extra { display: flex; flex-wrap: wrap; gap: .25rem 1rem; margin-top: .4rem; font-size: .78rem; color: var(--fw-muted); }
.vf-fw .vf-extra code { color: inherit; font-size: .77rem; }
.vf-fw .vf-native-warn { display: flex; align-items: center; gap: .35rem; margin-top: .35rem; font-size: .78rem; color: var(--fw-amber-ink); }
.vf-fw .vf-state { display: inline-flex; align-items: center; gap: .4rem; font-size: .78rem; font-weight: 650; color: var(--fw-muted); white-space: nowrap; }
.vf-fw .vf-counters { font-family: var(--fw-mono); font-size: .75rem; color: var(--fw-muted); text-align: right; white-space: nowrap; }
.vf-fw .vf-rule-tools { display: flex; gap: .35rem; }
.vf-fw .vf-empty { display: flex; flex-direction: column; align-items: center; gap: .55rem; text-align: center; color: var(--fw-muted); padding: 2.1rem 1rem; }
.vf-fw .vf-empty .vf-ic { font-size: 1.5rem; opacity: .5; }
.vf-fw details > summary { list-style: none; cursor: pointer; }
.vf-fw details > summary::-webkit-details-marker { display: none; }
.vf-fw .vf-caret { transition: transform .15s ease; color: var(--fw-muted); font-size: .75rem; display: inline-flex; }
.vf-fw details[open] .vf-caret { transform: rotate(90deg); }
.vf-fw .vf-fold { border: 1px solid var(--fw-line); border-radius: 8px; padding: .6rem .85rem; background: var(--fw-soft); margin-top: 1rem; }
.vf-fw .vf-fold > summary { display: flex; align-items: center; gap: .45rem; font-size: .8rem; font-weight: 650; color: var(--fw-muted); }
.vf-fw .vf-builder .form-label { color: var(--fw-muted); font-size: .73rem; font-weight: 650; text-transform: uppercase; letter-spacing: .05em; margin-bottom: .28rem; }
.vf-fw .vf-builder .form-control { border-radius: 8px; border-color: var(--fw-line); font-size: .88rem; background: transparent; color: inherit; }
.vf-fw .vf-builder .form-control:focus { border-color: var(--fw-blue); box-shadow: 0 0 0 3px rgba(37, 99, 235, .14); }
.vf-fw .vf-builder-mono { font-family: var(--fw-mono); }
.vf-fw .vf-builder-foot {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .8rem;
    margin-top: 1.05rem; padding-top: .95rem; border-top: 1px dashed var(--fw-line);
}
.vf-fw .vf-builder-foot .vf-submit { padding: .42rem 1.15rem; font-size: .88rem; }
@media (max-width: 760px) {
    .vf-fw .vf-rule { flex-direction: column; align-items: stretch; }
    .vf-fw .vf-rule-side { flex-direction: row; justify-content: space-between; align-items: center; width: 100%; min-width: 0; }
    .vf-fw .vf-arrow { display: none; }
    .vf-fw .vf-toolbar .form-control { min-width: 0; flex: 1 1 auto; }
}
</style>
