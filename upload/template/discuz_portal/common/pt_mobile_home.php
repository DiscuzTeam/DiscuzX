<?php

/**
 * 移动端门户首页数据准备（纯 PHP，无任何输出）
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

$catelist = array();
$cates = table_portal_category::t()->range_category(0, 999);
if($cates) {
	foreach($cates as $cate) {
		if(!$cate['closed'] && !$cate['upid']) {
			$catelist[] = $cate;
		}
	}
}
