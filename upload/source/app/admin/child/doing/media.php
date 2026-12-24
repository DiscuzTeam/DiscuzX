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
doing_setting_save($setting, 'media');

// 记录图片/视频上传限制设置，未保存过设置时显示默认值
$setting['doingimgmaxnum'] = isset($setting['doingimgmaxnum']) ? $setting['doingimgmaxnum'] : 9;
$setting['doingimgmaxsize'] = isset($setting['doingimgmaxsize']) ? $setting['doingimgmaxsize'] : 2048;
$setting['doingvideoallow'] = isset($setting['doingvideoallow']) ? $setting['doingvideoallow'] : 1;
$setting['doingvideomaxsize'] = isset($setting['doingvideomaxsize']) ? $setting['doingvideomaxsize'] : 50;
$setting['doingvideoext'] = isset($setting['doingvideoext']) && $setting['doingvideoext'] !== '' ? $setting['doingvideoext'] : 'mp4,webm,mov';

shownav('topic', 'nav_doing');
doing_setting_submenu('media');

showformheader('doing&operation=media&edit=yes', 'enctype');
showhiddenfields(['operation' => $operation]);

/*search={"setting_doing_media":"action=doing&operation=media"}*/
showtableheader('setting_doing_media_image', 'nobottom', 'id="mediaimage"');
showsetting('setting_doing_imgmaxnum', 'settingnew[doingimgmaxnum]', $setting['doingimgmaxnum'], 'text');
showsetting('setting_doing_imgmaxsize', 'settingnew[doingimgmaxsize]', $setting['doingimgmaxsize'], 'text');
showtablefooter();

showtableheader('setting_doing_media_video', 'nobottom', 'id="mediavideo"');
showsetting('setting_doing_videoallow', 'settingnew[doingvideoallow]', $setting['doingvideoallow'], 'radio');
showsetting('setting_doing_videomaxsize', 'settingnew[doingvideomaxsize]', $setting['doingvideomaxsize'], 'text');
showsetting('setting_doing_videoext', 'settingnew[doingvideoext]', $setting['doingvideoext'], 'text');
showtablefooter();
/*search*/

showtableheader();
showsubmit('settingsubmit', 'submit', '', isset($extbutton) ? $extbutton : '');
showtablefooter();
showformfooter();
