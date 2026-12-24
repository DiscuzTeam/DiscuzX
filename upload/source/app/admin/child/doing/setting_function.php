<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

/**
 * 记录设置的分组定义
 *
 * 分组顺序即后台「设置」下拉菜单的显示顺序。
 * 新增功能（如辩论、问答等）时，只需在此登记一个 operation 与语言键，
 * 然后在 child/doing/ 下新建同名页面文件，无需改动表单保存逻辑与菜单代码。
 */
function doing_setting_groups() {
	return [
		'base' => 'setting_home_base',
		'media' => 'setting_doing_media',
		'poll' => 'setting_doing_poll',
		'debate' => 'setting_doing_debate',
		'article' => 'setting_doing_article',
	];
}

/**
 * 输出记录管理的二级菜单：设置（分组下拉） / 最新列表 / 搜索
 *
 * @param string $current 当前所处的分组或页面：分组名（base/media/poll...）、list、search
 */
function doing_setting_submenu($current) {
	$groups = doing_setting_groups();
	$submenu = [];
	foreach($groups as $operation => $langkey) {
		$submenu[] = [$langkey, 'doing&operation='.$operation, $current === $operation, ''];
	}
	showsubmenu('nav_doing', [
		[['menu' => 'setting_doing_group', 'submenu' => $submenu], isset($groups[$current])],
		['newlist', 'doing&operation=list', $current === 'list'],
		['doing_paylog', 'doing&operation=paylog', $current === 'paylog'],
		['search', 'doing&operation=list&search=true', $current === 'search'],
	]);
}

/**
 * 保存当前分组的设置项
 *
 * 各分组页面共用同一套保存与缓存刷新逻辑，只提交本页字段，
 * 因此新增分组不会让设置页变长，也不会影响既有字段的保存行为。
 *
 * @param array  $setting   当前站点设置
 * @param string $operation 当前分组，用于保存后回跳到本页
 * @return bool 是否完成保存（保存后会输出提示页并终止）
 */
function doing_setting_save($setting, $operation) {
	if(!submitcheck('settingsubmit')) {
		return false;
	}

	$settingnew = $_GET['settingnew'];
	$settings = [];
	$updatecache = false;
	foreach($settingnew as $key => $val) {
		if(in_array($key, ['siteuniqueid', 'my_sitekey', 'my_siteid'], true)) {
			continue;
		}
		if(!isset($setting[$key]) || $setting[$key] != $val) {
			$updatecache = true;
			if(in_array($key, ['defaultforumid', 'pollforumid', 'tradeforumid', 'rewardforumid', 'activityforumid', 'debateforumid',
				'doingimgmaxnum', 'doingimgmaxsize', 'doingvideoallow', 'doingvideomaxsize', 'doingpollmaxopts', 'doingpolldefaultdays',
				'doingdebatemaxdays', 'doingdebatedefaultdays', 'doingarticlemaxlength', 'doingarticleminprice', 'doingarticlemaxprice'], true)) {
				$val = (float)$val;
			}
			$settings[$key] = $val;
		}
	}

	if($settings) {
		table_common_setting::t()->update_batch($settings);
	}
	if($updatecache) {
		updatecache('setting');
	}
	cpmsg('setting_update_succeed', 'action=doing&operation='.$operation, 'succeed');
}
