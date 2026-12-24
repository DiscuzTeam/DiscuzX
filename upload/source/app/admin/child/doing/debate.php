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
doing_setting_save($setting, 'debate');

// 记录内原生辩论设置，未保存过设置时显示默认值
$setting['doingdebateallow'] = isset($setting['doingdebateallow']) ? $setting['doingdebateallow'] : 0;
$setting['doingdebatedefaultdays'] = isset($setting['doingdebatedefaultdays']) ? $setting['doingdebatedefaultdays'] : 0;
$setting['doingdebatemaxdays'] = isset($setting['doingdebatemaxdays']) ? $setting['doingdebatemaxdays'] : 90;
$setting['doingdebateshowscore'] = isset($setting['doingdebateshowscore']) ? $setting['doingdebateshowscore'] : 1;

shownav('topic', 'nav_doing');
doing_setting_submenu('debate');

showformheader('doing&operation=debate&edit=yes', 'enctype');
showhiddenfields(['operation' => $operation]);

/*search={"setting_doing_debate":"action=doing&operation=debate"}*/
showtableheader('setting_doing_debate_basic', 'nobottom', 'id="debatebasic"');
showsetting('setting_doing_debateallow', 'settingnew[doingdebateallow]', $setting['doingdebateallow'], 'radio');
showsetting('setting_doing_debatemaxdays', 'settingnew[doingdebatemaxdays]', $setting['doingdebatemaxdays'], 'text');
showtablefooter();

showtableheader('setting_doing_debate_display', 'nobottom', 'id="debatedisplay"');
showsetting('setting_doing_debatedefaultdays', 'settingnew[doingdebatedefaultdays]', $setting['doingdebatedefaultdays'], 'text');
showsetting('setting_doing_debateshowscore', 'settingnew[doingdebateshowscore]', $setting['doingdebateshowscore'], 'radio');
showtablefooter();
/*search*/

showtableheader();
showsubmit('settingsubmit', 'submit', '', isset($extbutton) ? $extbutton : '');
showtablefooter();
showformfooter();
