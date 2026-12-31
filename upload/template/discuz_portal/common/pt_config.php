<?php

/**
 * 门户风格前台配置解析（纯 PHP，无任何输出）
 * 由 common/header_common.php 通过单行 eval 引入，双端共用。
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

$pt_get = function($key, $default = '') {
	$value = isset($_G['style'][$key]) ? $_G['style'][$key] : '';
	if(is_array($value)) {
		return $value;
	}
	$value = trim((string)$value);
	return $value === '' ? $default : $value;
};

$pt_on = function($key, $default = '1') {
	$value = isset($_G['style'][$key]) ? $_G['style'][$key] : '';
	if($value === '' || $value === null) {
		return $default === '1';
	}
	return (string)$value === '1';
};

$ptc = array();
$ptc['accent'] = $pt_get('pt_accent', '#b3401f');
$ptc['ink'] = $pt_get('pt_ink', '#1a2430');
$ptc['bg'] = $pt_get('pt_bg', '#f5f6f8');
$ptc['line'] = $pt_get('pt_line', '#e4e8ee');
$ptc['width'] = max(960, intval($pt_get('pt_width', '1200')));
$ptc['radius'] = max(0, intval($pt_get('pt_radius', '14')));
$ptc['serif'] = $pt_on('pt_serif');

$ptc['logo'] = dhtmlspecialchars($pt_get('pt_logo_text', ''));
$ptc['slogan'] = dhtmlspecialchars($pt_get('pt_slogan', ''));
$ptc['search'] = $pt_on('pt_header_search');
$ptc['sticky'] = $pt_on('pt_header_sticky');
$ptc['topbar'] = $pt_on('pt_header_topbar');
$ptc['navnum'] = max(1, intval($pt_get('pt_nav_num', '8')));
$ptc['publish'] = $pt_on('pt_publish');
$ptc['publishtext'] = dhtmlspecialchars($pt_get('pt_publish_text', $pt_lang['pt_006']));

$ptc['hero'] = $pt_on('pt_home_hero');
$ptc['herostyle'] = intval($pt_get('pt_home_hero_style', '2'));
$ptc['grid'] = max(1, intval($pt_get('pt_home_grid', '3')));
$ptc['sections'] = max(0, intval($pt_get('pt_home_sections', '3')));
$ptc['sectionnum'] = max(2, intval($pt_get('pt_home_section_num', '4')));
$ptc['homeside'] = $pt_on('pt_home_sidebar');
$ptc['pic'] = $pt_on('pt_home_pic');
$ptc['summary'] = $pt_on('pt_home_summary');
$ptc['moretext'] = dhtmlspecialchars($pt_get('pt_more_text', $pt_lang['pt_007']));

$ptc['liststyle'] = intval($pt_get('pt_list_style', '1'));
$ptc['thumb'] = $pt_on('pt_list_thumb');
$ptc['listside'] = $pt_on('pt_list_sidebar');
$ptc['listnum'] = max(3, intval($pt_get('pt_list_num', '8')));

$ptc['viewwidth'] = max(560, intval($pt_get('pt_view_width', '760')));
$ptc['viewmeta'] = $pt_on('pt_view_meta');
$ptc['author'] = $pt_on('pt_view_author');
$ptc['share'] = $pt_on('pt_view_share');
$ptc['prevnext'] = $pt_on('pt_view_prevnext');
$ptc['tags'] = $pt_on('pt_view_tags');
$ptc['related'] = $pt_on('pt_view_related');
$ptc['comment'] = $pt_on('pt_view_comment');
$ptc['viewside'] = $pt_on('pt_view_sidebar');

$ptc['footerabout'] = dhtmlspecialchars($pt_get('pt_footer_about', ''));
$ptc['footerqr'] = $pt_get('pt_footer_qr', '');
$ptc['footerqrtext'] = dhtmlspecialchars($pt_get('pt_footer_qrtext', $pt_lang['pt_008']));
$ptc['footercopyright'] = dhtmlspecialchars($pt_get('pt_footer_copyright', ''));
$ptc['footertop'] = $pt_on('pt_footer_top');

$ptc['links'] = array();
$pt_rawlinks = $pt_get('pt_footer_links', '');
if($pt_rawlinks) {
	foreach(preg_split("/[\r\n]+/", $pt_rawlinks) as $pt_line) {
		$pt_line = trim($pt_line);
		if($pt_line === '') {
			continue;
		}
		$pt_part = array_map('trim', explode('|', $pt_line, 2));
		if(count($pt_part) < 2 || $pt_part[1] === '') {
			continue;
		}
		$ptc['links'][] = array(dhtmlspecialchars($pt_part[0]), $pt_part[1]);
	}
}

$ptc['spacecover'] = $pt_on('pt_space_cover');
$ptc['spaceside'] = $pt_on('pt_space_side');
$ptc['noticestyle'] = intval($pt_get('pt_notice_style', '1'));
$ptc['customcss'] = isset($_G['style']['pt_custom_css']) ? trim($_G['style']['pt_custom_css']) : '';

if(defined('IN_MOBILE')) {
	$ptc['grid'] = min(3, $ptc['grid']);
}

$ptc['sans'] = "-apple-system,BlinkMacSystemFont,'Segoe UI','Microsoft Yahei',sans-serif";
$ptc['serifstack'] = $ptc['serif'] ? "Georgia,'Songti SC','Noto Serif SC','Source Han Serif SC',serif" : $ptc['sans'];
$ptc['rootvars'] = ':root{'
	.'--pt-accent:'.$ptc['accent'].';'
	.'--pt-ink:'.$ptc['ink'].';'
	.'--pt-bg:'.$ptc['bg'].';'
	.'--pt-line:'.$ptc['line'].';'
	.'--pt-width:'.$ptc['width'].'px;'
	.'--pt-radius:'.$ptc['radius'].'px;'
	.'--pt-radius-s:'.max(4, intval($ptc['radius'] / 2)).'px;'
	.'--pt-sans:'.$ptc['sans'].';'
	.'--pt-serif:'.$ptc['serifstack'].';'
	.'--pt-view:'.$ptc['viewwidth'].'px;'
	.'--pt-grid:'.$ptc['grid'].';'
	.'}';
