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
doing_setting_save($setting, 'article');

// 记录长文与付费阅读设置，未保存过时显示默认值
$setting['doingarticleallow'] = isset($setting['doingarticleallow']) ? $setting['doingarticleallow'] : 0;
$setting['doingarticlemaxlength'] = isset($setting['doingarticlemaxlength']) ? $setting['doingarticlemaxlength'] : 10000;
$setting['doingarticlepayallow'] = isset($setting['doingarticlepayallow']) ? $setting['doingarticlepayallow'] : 0;
$setting['doingarticlefansallow'] = isset($setting['doingarticlefansallow']) ? $setting['doingarticlefansallow'] : 0;
$setting['doingarticleminprice'] = isset($setting['doingarticleminprice']) ? $setting['doingarticleminprice'] : 1;
$setting['doingarticlemaxprice'] = isset($setting['doingarticlemaxprice']) ? $setting['doingarticlemaxprice'] : 1000;
$setting['doingarticlerefundonremove'] = isset($setting['doingarticlerefundonremove']) ? $setting['doingarticlerefundonremove'] : 1;

shownav('topic', 'nav_doing');
doing_setting_submenu('article');

showformheader('doing&operation=article&edit=yes', 'enctype');
showhiddenfields(['operation' => $operation]);

/*search={"setting_doing_article":"action=doing&operation=article"}*/
showtableheader('setting_doing_article_basic', 'nobottom', 'id="articlebasic"');
showsetting('setting_doing_articleallow', 'settingnew[doingarticleallow]', $setting['doingarticleallow'], 'radio');
showsetting('setting_doing_articlemaxlength', 'settingnew[doingarticlemaxlength]', $setting['doingarticlemaxlength'], 'text');
showtablefooter();

showtableheader('setting_doing_article_pay', 'nobottom', 'id="articlepay"');
showsetting('setting_doing_articlepayallow', 'settingnew[doingarticlepayallow]', $setting['doingarticlepayallow'], 'radio');
showsetting('setting_doing_articleminprice', 'settingnew[doingarticleminprice]', $setting['doingarticleminprice'], 'text');
showsetting('setting_doing_articlemaxprice', 'settingnew[doingarticlemaxprice]', $setting['doingarticlemaxprice'], 'text');
showsetting('setting_doing_articlerefundonremove', 'settingnew[doingarticlerefundonremove]', $setting['doingarticlerefundonremove'], 'radio');
showtablefooter();

// 仅粉丝可阅：依赖站点「关注」功能，关闭时选项不生效，直接在说明里提示管理员
$fanscomment = cplang('setting_doing_articlefansallow_comment');
if(empty($_G['setting']['followerstatus'])) {
	$fanscomment .= '<br /><span style="color:#f00">'.cplang('setting_doing_articlefans_followoff').'</span>';
}
showtableheader('setting_doing_article_fans', 'nobottom', 'id="articlefans"');
showsetting('setting_doing_articlefansallow', 'settingnew[doingarticlefansallow]', $setting['doingarticlefansallow'], 'radio', 0, 0, $fanscomment);
showtablefooter();
/*search*/

showtableheader();
showsubmit('settingsubmit', 'submit', '', isset($extbutton) ? $extbutton : '');
showtablefooter();
showformfooter();
