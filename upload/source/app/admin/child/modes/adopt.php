<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

require_once childfile('modes/ui');

shownav('style', 'menu_setting_modes');
showsubmenu('menu_setting_modes', [
	['modes_list', 'modes', 0],
	['modes_adopt', 'modes&operation=adopt', 1],
]);

$state = mode_state_instance();
if(!submitcheck('modesubmit')) {
	if(mode_baseline::exists(new mode_store_db())) {
		cpmsg('modes_baseline_exists', 'action=modes', 'error');
	}
	$preview = $state->adopt_preview();
	modes_ui::styles();

	echo '<div class="mode-ui">';
	echo '<div class="mode-ui-hero">';
	echo '<div class="mode-ui-hero-main">';
	echo '<div class="mode-ui-sub">'.modes_ui::back_link(ADMINSCRIPT.'?action=modes').'</div>';
	echo '<h2>'.cplang('modes_adopt').'</h2>';
	echo '<p>'.cplang('modes_adopt_tips').'</p>';
	echo '</div></div>';

	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_detected_mode').'</div>';
	echo '<div class="mode-ui-panel-body">';
	echo '<div class="mode-ui-sub">'.modes_ui::badge($preview['mode'] ?? 'legacy', 'blue').'</div>';
	echo '</div></div>';

	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head"><span>'.cplang('modes_changes').'</span><span>'.count((array)($preview['changes'] ?? [])).'</span></div>';
	if(empty($preview['changes'])) {
		echo '<div class="mode-ui-empty">'.cplang('modes_no_changes').'</div>';
	} else {
		echo '<table class="mode-ui-table"><thead><tr><th>'.cplang('modes_resource').'</th><th>'.cplang('modes_before').'</th><th>'.cplang('modes_after').'</th></tr></thead><tbody>';
		foreach((array)$preview['changes'] as $change) {
			echo '<tr>';
			echo '<td><div class="mode-ui-sub">'.modes_ui::badge(modes_ui::change_type_label($change['type'] ?? ''), 'gray').'</div><span class="mode-ui-code">'.dhtmlspecialchars($change['key'] ?? '').'</span></td>';
			echo '<td>'.modes_ui::code($change['before'] ?? null).'</td>';
			echo '<td>'.modes_ui::code($change['current'] ?? null).'</td>';
			echo '</tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div>';

	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_adopt_confirm').'</div>';
	echo '<div class="mode-ui-panel-body">';
	echo '<div class="mode-ui-note mode-ui-note-warn">'.cplang('modes_adopt_warning').'</div>';
	showformheader('modes&operation=adopt');
	echo '<div class="mode-ui-form" style="margin-top:12px;">'.modes_ui::button(cplang('modes_adopt'), '', 'primary', 'name="modesubmit" value="1"').'</div>';
	showformfooter();
	echo '</div></div>';
	echo '</div>';
} else {
	$preview = $state->adopt_preview();
	$result = $state->adopt_commit($preview);
	if(!$result['report']->ok()) {
		cpmsg('modes_adopt_failed', 'action=modes', 'error');
	}
	cpmsg('modes_adopt_succeed', 'action=modes', 'succeed');
}
