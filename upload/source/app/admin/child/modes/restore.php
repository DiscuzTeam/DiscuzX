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
	['modes_restore', 'modes&operation=restore', 1],
]);

if(!submitcheck('modesubmit')) {
	if(!mode_baseline::exists(new mode_store_db())) {
		cpmsg('modes_baseline_missing', 'action=modes', 'error');
	}
	modes_ui::styles();

	echo '<div class="mode-ui">';
	echo '<div class="mode-ui-hero">';
	echo '<div class="mode-ui-hero-main">';
	echo '<div class="mode-ui-sub">'.modes_ui::back_link(ADMINSCRIPT.'?action=modes').'</div>';
	echo '<h2>'.cplang('modes_restore').'</h2>';
	echo '<p>'.cplang('modes_restore_confirm').'</p>';
	echo '</div></div>';

	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_restore').'</div>';
	echo '<div class="mode-ui-panel-body">';
	echo '<div class="mode-ui-note mode-ui-note-warn">'.cplang('modes_restore_warning').'</div>';
	showformheader('modes&operation=restore');
	echo '<div class="mode-ui-form" style="margin-top:14px;flex-direction:column;align-items:flex-start;gap:12px;">';
	echo '<label>'.cplang('modes_restore_confirm_text').' <input class="mode-ui-input" type="text" name="confirmtext" size="24" autocomplete="off" /></label>';
	echo modes_ui::button(cplang('modes_restore'), '', 'danger', 'name="modesubmit" value="1"');
	echo '</div>';
	showformfooter();
	echo '</div></div>';
	echo '</div>';
} else {
	if(trim($_POST['confirmtext'] ?? '') !== 'RESTORE') {
		cpmsg('modes_restore_confirm_invalid', 'action=modes&operation=restore', 'error');
	}
	$result = mode_state_restore_baseline(null, []);
	if(!$result->ok()) {
		cpmsg('modes_restore_failed', 'action=modes', 'error');
	}
	cpmsg('modes_restore_succeed', 'action=modes', 'succeed');
}
