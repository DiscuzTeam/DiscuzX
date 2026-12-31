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
doing_setting_save($setting, 'poll');

// 记录内原生投票设置，未保存过设置时显示默认值
$setting['doingpollallow'] = isset($setting['doingpollallow']) ? $setting['doingpollallow'] : 0;
$setting['doingpollmaxopts'] = isset($setting['doingpollmaxopts']) ? $setting['doingpollmaxopts'] : 6;
$setting['doingpollmultiallow'] = isset($setting['doingpollmultiallow']) ? $setting['doingpollmultiallow'] : 1;
$setting['doingpolldefaultdays'] = isset($setting['doingpolldefaultdays']) ? $setting['doingpolldefaultdays'] : 0;
$setting['doingpollshowresult'] = isset($setting['doingpollshowresult']) ? $setting['doingpollshowresult'] : 1;

shownav('topic', 'nav_doing');
doing_setting_submenu('poll');

showformheader('doing&operation=poll&edit=yes', 'enctype');
showhiddenfields(['operation' => $operation]);

/*search={"setting_doing_poll":"action=doing&operation=poll"}*/
showtableheader('setting_doing_poll_basic', 'nobottom', 'id="pollbasic"');
showsetting('setting_doing_pollallow', 'settingnew[doingpollallow]', $setting['doingpollallow'], 'radio');
showsetting('setting_doing_pollmultiallow', 'settingnew[doingpollmultiallow]', $setting['doingpollmultiallow'], 'radio');
showsetting('setting_doing_pollmaxopts', 'settingnew[doingpollmaxopts]', $setting['doingpollmaxopts'], 'text');
showtablefooter();

showtableheader('setting_doing_poll_display', 'nobottom', 'id="polldisplay"');
showsetting('setting_doing_polldefaultdays', 'settingnew[doingpolldefaultdays]', $setting['doingpolldefaultdays'], 'text');
showsetting('setting_doing_pollshowresult', 'settingnew[doingpollshowresult]', $setting['doingpollshowresult'], 'radio');
showtablefooter();
/*search*/

showtableheader();
showsubmit('settingsubmit', 'submit', '', isset($extbutton) ? $extbutton : '');
showtablefooter();
showformfooter();
