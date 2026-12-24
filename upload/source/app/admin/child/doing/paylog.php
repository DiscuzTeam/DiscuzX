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
require_once libfile('function/doing');

shownav('topic', 'nav_doing');
doing_setting_submenu('paylog');

$page = max(1, intval($_GET['page']));
$perpage = 20;
$start = ($page - 1) * $perpage;
// 仅统计设置了价格的长文记录；fields 为 JSON 列，用 JSON_EXTRACT 读取价格
$count = intval(DB::result_first('SELECT COUNT(*) FROM %t WHERE JSON_EXTRACT(fields, %s) > 0', ['home_doing', '$.article.price']));
$query = $count ? DB::fetch_all('SELECT doid,uid,username,fields,dateline,status FROM %t WHERE JSON_EXTRACT(fields, %s) > 0 ORDER BY doid DESC LIMIT %d, %d',
	['home_doing', '$.article.price', $start, $perpage]) : [];

$doids = $titles = [];
foreach($query as $row) {
	$fields = json_decode($row['fields'] ?? '', true) ?: [];
	$meta = doing_article_meta($fields);
	if(empty($meta) || $meta['price'] <= 0) {
		continue;
	}
	$doids[] = intval($row['doid']);
	$titles[intval($row['doid'])] = $meta['title'] !== '' ? $meta['title'] : cutstr(strip_tags($meta['body']), 40);
}
$payinfo = $doids ? doing_article_payinfo($doids, 0) : ['paycount' => []];

showtableheader('doing_paylog', 'fixpadding');
showsubtitle(['doing_paylog_title', 'doing_paylog_author', 'doing_paylog_price', 'doing_paylog_paycount', 'doing_paylog_income', 'doing_paylog_time', 'doing_paylog_view']);

if($doids) {
	foreach($query as $row) {
		$doid = intval($row['doid']);
		if(!isset($titles[$doid])) {
			continue;
		}
		$fields = json_decode($row['fields'] ?? '', true) ?: [];
		$meta = doing_article_meta($fields);
		$paycount = isset($payinfo['paycount'][$doid]) ? intval($payinfo['paycount'][$doid]) : 0;
		$income = doing_article_income($doid);
		showtablerow('', [], [
			dhtmlspecialchars($titles[$doid]).($row['status'] ? ' <span class="gray">('.cplang('moderate_need').')</span>' : ''),
			'<a href="home.php?mod=space&uid='.intval($row['uid']).'" target="_blank">'.dhtmlspecialchars($row['username']).'</a>',
			intval($meta['price']),
			$paycount,
			$income,
			dgmdate($row['dateline'], 'Y-m-d H:i'),
			'<a href="home.php?mod=space&do=doing&doid='.$doid.'" target="_blank">'.cplang('doing_paylog_view').'</a>',
		]);
	}
} else {
	showtablerow('', [' colspan="7"'], [cplang('doing_paylog_empty')]);
}
showtablefooter();

$multipage = multi($count, $perpage, $page, ADMINSCRIPT.'?action=doing&operation=paylog');
showsubmit('', '', '', '', $multipage);
