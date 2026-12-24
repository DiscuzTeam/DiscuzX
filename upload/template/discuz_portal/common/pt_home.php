<?php

/**
 * 门户首页数据准备（纯 PHP，无任何输出）
 * 仅在 portal/index.php 中被 require。
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

if(empty($_G['cache']['portalcategory'])) {
	loadcache('portalcategory');
}

$pt_cats = array();
foreach((array)$_G['cache']['portalcategory'] as $pt_row) {
	if(empty($pt_row['upid']) && empty($pt_row['closed'])) {
		$pt_cats[] = $pt_row;
	}
}

$pt_latest = portal_get_list(1, 16, 'at.aid > 0');
$pt_list = (array)$pt_latest['list'];
$pt_lead = $pt_list ? array_shift($pt_list) : array();

if(empty($ptc['hero']) && $pt_lead) {
	array_unshift($pt_list, $pt_lead);
	$pt_lead = array();
}

$pt_side = array();
if($pt_list) {
	$pt_side = array_splice($pt_list, 0, 3);
}
$pt_grid = array_values($pt_list);

$pt_sections = array();
if(!empty($ptc['sections']) && $pt_cats) {
	$pt_index = 0;
	foreach($pt_cats as $pt_row) {
		if($pt_index >= $ptc['sections']) {
			break;
		}
		$pt_ids = array(intval($pt_row['catid']));
		foreach((array)$_G['cache']['portalcategory'] as $pt_child) {
			if(intval($pt_child['upid']) == intval($pt_row['catid']) && empty($pt_child['closed'])) {
				$pt_ids[] = intval($pt_child['catid']);
			}
		}
		$pt_rows = portal_get_list(1, $ptc['sectionnum'], 'at.catid IN ('.dimplode(array_unique($pt_ids)).') AND at.aid > 0');
		if(empty($pt_rows['list'])) {
			continue;
		}
		$pt_sections[] = array('cat' => $pt_row, 'list' => $pt_rows['list']);
		$pt_index++;
	}
}

$pt_herostyle = in_array($ptc['herostyle'], array(1, 2, 3)) ? $ptc['herostyle'] : 2;
