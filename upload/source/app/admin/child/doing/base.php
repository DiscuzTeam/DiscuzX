<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

require_once childfile('doing/setting_function');

$setting = table_common_setting::t()->fetch_all_setting(null);
doing_setting_save($setting, 'base');

shownav('topic', 'nav_doing');
doing_setting_submenu('base');

showformheader('doing&operation=base&edit=yes', 'enctype');
showhiddenfields(['operation' => $operation]);

require_once libfile('function/forumlist');

/*search={"setting_doing":"action=doing&operation=base","setting_doing_base":"action=doing&operation=base"}*/
showtableheader('setting_doing_base_common', 'nobottom', 'id="base"');
showsetting('setting_home_base_default_doing', 'settingnew[defaultdoing]', $setting['defaultdoing'] ?? '', 'textarea');
showsetting('setting_doing_dynamic_fname', 'settingnew[doing_dynamic_fname]', $setting['doing_dynamic_fname'] ?? '', 'radio');
showtablefooter();

showtableheader('setting_doing_base_forum', 'nobottom', 'id="baseforum"');
loadcache('forums');
$threadtype = ['0' => 'default', '1' => 'poll', '2' => 'trade', '3' => 'reward', '4' => 'activity', '5' => 'debate'];
$oldforums = $_G['cache']['forums'];
foreach($threadtype as $special => $key) {
	if($special == 0) {
		$fields = table_forum_forumfield::t()->fetch_all_by_fid(array_keys($_G['cache']['forums']));
		foreach($fields as $fid => $field) {
			if(!empty($field['threadsorts'])) {
				unset($_G['cache']['forums'][$fid]);
			}
		}
	} else {
		$_G['cache']['forums'] = $oldforums;
	}
	$forumid = isset($setting[$key.'forumid']) ? intval($setting[$key.'forumid']) : 0;
	$forumselect = "<select name=\"%s\">\n<option value=\"\">&nbsp;&nbsp;> ".cplang('select').'</option>'.str_replace('%', '%%', forumselect(FALSE, 0, $forumid, TRUE, FALSE, $special)).'</select>';
	showsetting('setting_home_base_default_'.$key.'_forum', "settingnew[{$key}forumid]", $forumid, sprintf($forumselect, "settingnew[{$key}forumid]"));
}
showtablefooter();
/*search*/

showtableheader();
showsubmit('settingsubmit', 'submit', '', isset($extbutton) ? $extbutton : '');
showtablefooter();
showformfooter();
