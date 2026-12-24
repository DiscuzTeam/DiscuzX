<?php exit('Access Denied');?>
<!--{eval}
/* 主题配置：所有配色、尺寸、开关与文案集中在此，后台「界面 › 风格 › 编辑」中的 nb_* 变量可覆盖。
   约定：
   - $nb_svar() 用于颜色等不允许为空的项，空值回落到内置默认；
   - $nb_txt()  用于文案，后台清空即隐藏对应元素（支持 {bbname} 占位）；
   - $nb_flag() 用于开关，只有显式设为「否」(0) 才关闭。
   移动端有一份镜像：touch/common/nb_cfg.php（Discuz 在 IN_MOBILE 下不会回退到 common/）。 */
$nb_style = isset($_G['style']) && is_array($_G['style']) ? $_G['style'] : array();
$nb_bbname = !empty($_G['setting']['bbname']) ? $_G['setting']['bbname'] : '日志';
$nb_svar = function($key, $default) use ($nb_style) {
	return isset($nb_style[$key]) && $nb_style[$key] !== '' ? $nb_style[$key] : $default;
};
$nb_txt = function($key, $default) use ($nb_style, $nb_bbname) {
	$v = array_key_exists($key, $nb_style) ? (string)$nb_style[$key] : $default;
	return str_replace('{bbname}', $nb_bbname, $v);
};
$nb_flag = function($key) use ($nb_style) {
	return !isset($nb_style[$key]) || $nb_style[$key] != '0';
};
$nb_clamp = function($key, $default, $min, $max) use ($nb_svar) {
	$v = (float)$nb_svar($key, $default);
	return $v < $min ? $min : ($v > $max ? $max : $v);
};
$nb_pick = function($key, $options, $default) use ($nb_svar) {
	$v = $nb_svar($key, $default);
	return in_array($v, $options, true) ? $v : $default;
};
$nb_cfg = array(
	/* 配色 */
	'accent' => $nb_svar('nb_accent', '#b4552d'),
	'accent_deep' => $nb_svar('nb_accent_deep', '#8c3f1f'),
	'accent_soft' => $nb_svar('nb_accent_soft', '#f6ece3'),
	'paper' => $nb_svar('nb_paper', '#f7f4ee'),
	'paper_deep' => $nb_svar('nb_paper_deep', '#efeae0'),
	'surface' => $nb_svar('nb_surface', '#fffdf9'),
	'surface_2' => $nb_svar('nb_surface_2', '#faf7f1'),
	'ink' => $nb_svar('nb_ink', '#1e1a16'),
	'ink_2' => $nb_svar('nb_ink_2', '#463f36'),
	'muted' => $nb_svar('nb_muted', '#8a8177'),
	'line' => $nb_svar('nb_line', '#e5ded1'),
	'line_soft' => $nb_svar('nb_line_soft', '#efe9de'),
	'footer_bg' => $nb_svar('nb_footer_bg', '#1b1815'),
	'footer_text' => $nb_svar('nb_footer_text', '#a9a096'),
	'font_display' => $nb_svar('nb_font_display', 'Georgia,"Songti SC","Noto Serif SC","Source Han Serif SC","STSong",serif'),
	'font_body' => $nb_svar('nb_font_body', '-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft Yahei",sans-serif'),

	/* 版式 */
	'width' => (int)$nb_clamp('nb_width', 1180, 980, 1560),
	'measure' => (int)$nb_clamp('nb_measure', 700, 560, 900),
	'radius' => (int)$nb_clamp('nb_radius', 3, 0, 16),
	'index_style' => $nb_pick('nb_index_style', array('list', 'card'), 'list'),
	'hero_align' => $nb_pick('nb_hero_align', array('left', 'center'), 'left'),
	'prose_size' => $nb_clamp('nb_prose_size', 16.5, 14, 24),
	'prose_lh' => $nb_clamp('nb_prose_lh', 1.95, 1.3, 2.6),

	/* 页头 */
	'header_sticky' => $nb_flag('nb_header_sticky'),
	'nav_show' => $nb_flag('nb_nav_show'),
	'nav_limit' => (int)$nb_clamp('nb_nav_limit', 6, 1, 12),
	'search_show' => $nb_flag('nb_search_show'),
	'publish_show' => $nb_flag('nb_publish_show'),
	'user_menu' => $nb_flag('nb_user_menu'),
	'mobile_tip' => $nb_flag('nb_show_mobile_tip'),
	'logo' => $nb_svar('nb_logo_img', ''),
	'site_sub' => $nb_txt('nb_site_sub', 'JOURNAL · 日志'),
	'search_ph' => $nb_txt('nb_search_ph', '搜索日志标题与正文'),
	'publish_text' => $nb_txt('nb_publish_text', '写日志'),

	/* 刊头 */
	'hero_eyebrow' => $nb_txt('nb_hero_eyebrow', '日志 · JOURNAL'),
	'hero_title' => $nb_txt('nb_hero_title', '写下值得记住的日常'),
	'hero_desc' => $nb_txt('nb_hero_desc', '长文、随笔、读书笔记与生活切片，都留在同一条时间线上。慢一点写，也慢一点读。'),
	'hero_cta' => $nb_txt('nb_hero_cta', '写一篇日志'),
	'personal_eyebrow' => $nb_txt('nb_personal_eyebrow', 'PERSONAL JOURNAL · 个人日志'),
	'hero_show_stats' => $nb_flag('nb_hero_show_stats'),
	'hero_show_avatar' => $nb_flag('nb_hero_show_avatar'),

	/* 列表 */
	'lead_show' => $nb_flag('nb_lead_show'),
	'list_excerpt' => $nb_flag('nb_list_excerpt'),
	'list_thumb' => $nb_flag('nb_list_thumb'),
	'list_meta_date' => $nb_flag('nb_list_meta_date'),
	'list_meta_views' => $nb_flag('nb_list_meta_views'),
	'list_meta_replies' => $nb_flag('nb_list_meta_replies'),
	'list_meta_cat' => $nb_flag('nb_list_meta_cat'),
	'empty_title' => $nb_txt('nb_empty_title', '这里还没有故事'),
	'empty_desc' => $nb_txt('nb_empty_desc', '第一篇文章，往往只差一个开头。'),
	'empty_guest' => $nb_txt('nb_empty_guest', '还没有人在这里留下日志。'),

	/* 详情 */
	'show_progress' => $nb_flag('nb_show_progress'),
	'show_toc' => $nb_flag('nb_show_toc'),
	'show_dropcap' => $nb_flag('nb_show_dropcap'),
	'show_tags' => $nb_flag('nb_show_tags'),
	'show_actions' => $nb_flag('nb_show_actions'),
	'show_clicks' => $nb_flag('nb_show_clicks'),
	'show_author_card' => $nb_flag('nb_show_author_card'),
	'show_comments' => $nb_flag('nb_show_comments'),
	'show_related' => $nb_flag('nb_show_related'),
	'related_title' => $nb_txt('nb_related_title', '作者其他日志'),
	'hot_title' => $nb_txt('nb_hot_title', '热门日志'),

	/* 侧栏 */
	'rail_show' => $nb_flag('nb_rail_show'),
	'rail_about_title' => $nb_txt('nb_rail_about_title', '关于这里'),
	'rail_about_desc' => $nb_txt('nb_rail_about_desc', '一个安静的写作角落。所有文字按时间排列，不做算法推荐，只留下作者当时真正想说的话。'),
	'rail_cat_show' => $nb_flag('nb_rail_cat_show'),
	'rail_notebook_show' => $nb_flag('nb_rail_notebook_show'),
	'rail_read_show' => $nb_flag('nb_rail_read_show'),
	'rail_note' => $nb_txt('nb_rail_note', '写作不必等待灵感。先写下第一句，剩下的会自己长出来。'),

	/* 页脚 */
	'footer_show' => $nb_flag('nb_footer_show'),
	'footer_dark' => $nb_flag('nb_footer_dark'),
	'footer_cols' => $nb_flag('nb_footer_cols'),
	'footer_debug' => $nb_flag('nb_footer_debug'),
	'footer_desc' => $nb_txt('nb_footer_desc', '这里是 {bbname} 的日志空间：把值得记住的事写下来，让它们慢慢长成自己的样子。'),
	'footer_quote' => $nb_txt('nb_footer_quote', '写作，是把日子过两遍。'),
	'footer_col1' => $nb_txt('nb_footer_col1', '阅读'),
	'footer_col2' => $nb_txt('nb_footer_col2', '参与'),
	'footer_col3' => $nb_txt('nb_footer_col3', '站点'),
	'footer_copy' => $nb_txt('nb_footer_copy', ''),

	/* 移动端 */
	'm_search' => $nb_flag('nb_m_search_show'),
	'm_nav' => $nb_flag('nb_m_nav_show'),
	'm_fab' => $nb_flag('nb_m_fab_show'),
	'm_footer' => $nb_flag('nb_m_footer_show'),
	'm_title' => $nb_txt('nb_m_title', '日志'),
	'm_title_sub' => $nb_txt('nb_m_title_sub', '慢一点写，慢一点读'),
	'm_publish' => $nb_txt('nb_m_publish', '写日志'),
	'm_nav_home' => $nb_txt('nb_m_nav_home', '日志'),
	'm_nav_discover' => $nb_txt('nb_m_nav_discover', '发现'),
	'm_nav_message' => $nb_txt('nb_m_nav_message', '消息'),
	'm_nav_me' => $nb_txt('nb_m_nav_me', '我的'),
);
$nb_is_blog = $_G['basescript'] == 'home' && in_array(CURMODULE, array('space', 'spacecp')) ? true : false;
{/eval}-->
