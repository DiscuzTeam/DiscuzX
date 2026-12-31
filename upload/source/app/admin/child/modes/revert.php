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
	['modes_revert', 'modes&operation=revert', 1],
]);

if(!submitcheck('modesubmit')) {
	$state = mode_state_status();
	if(empty($state['journal_count'])) {
		cpmsg('modes_revert_empty', 'action=modes', 'error');
	}
	modes_ui::styles();

	echo '<div class="mode-ui">';
	echo '<div class="mode-ui-hero">';
	echo '<div class="mode-ui-hero-main">';
	echo '<div class="mode-ui-sub">'.modes_ui::back_link(ADMINSCRIPT.'?action=modes').'</div>';
	echo '<h2>'.cplang('modes_revert').'</h2>';
	echo '<p>'.cplang('modes_revert_tips').'</p>';
	echo '</div></div>';

	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_revert').'</div>';
	echo '<div class="mode-ui-panel-body">';
	echo '<div class="mode-ui-note mode-ui-note-warn">'.cplang('modes_revert_confirm').'</div>';
	showformheader('modes&operation=revert');
	echo '<div class="mode-ui-form" style="margin-top:12px;">'.modes_ui::button(cplang('modes_revert'), '', 'danger', 'name="modesubmit" value="1"').'</div>';
	showformfooter();
	echo '</div></div>';
	echo '</div>';
} else {
	$result = mode_state_revert_last();
	if(!$result['report']->ok()) {
		cpmsg('modes_revert_failed', 'action=modes', 'error');
	}
	cpmsg('modes_revert_succeed', 'action=modes', 'succeed');
}
