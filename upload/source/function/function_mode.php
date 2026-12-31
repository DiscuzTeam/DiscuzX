<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}

$modeBase = defined('DISCUZ_ROOT') ? rtrim(DISCUZ_ROOT, '/\\').'/' : dirname(__FILE__, 3).'/';

if(!class_exists('mode_report')) {
	require_once $modeBase.'source/class/mode/mode_report.php';
}
if(!class_exists('mode_manifest')) {
	require_once $modeBase.'source/class/mode/mode_manifest.php';
}
if(!class_exists('mode_registry')) {
	require_once $modeBase.'source/class/mode/mode_registry.php';
}
if(!class_exists('mode_precheck')) {
	require_once $modeBase.'source/class/mode/mode_precheck.php';
}
if(!class_exists('mode_store')) {
	require_once $modeBase.'source/class/mode/mode_store.php';
}
if(!class_exists('mode_executor')) {
	require_once $modeBase.'source/class/mode/mode_executor.php';
}
if(!class_exists('mode_state')) {
	require_once $modeBase.'source/class/mode/mode_state.php';
}
unset($modeBase);

function mode_root($root = null) {
	return mode_registry::root($root);
}

function mode_registry_all($root = null, $force = false) {
	return mode_registry::all($root, $force);
}

function mode_registry_get($id, $root = null) {
	return mode_registry::get($id, $root);
}

function mode_registry_flush($root = null) {
	mode_registry::clear($root);
	return mode_registry::flush_cache($root);
}

function mode_manifest_parse($file, $expectedId = '') {
	return mode_manifest::parse_file($file, $expectedId);
}

function mode_manifest_get($id, $root = null) {
	$item = mode_registry::get($id, $root);
	return $item && !empty($item['valid']) ? $item['manifest'] : null;
}

/**
 * 预检单个模式
 *
 * @param array $manifest 归一化后的清单
 * @param string $modeDir 模式目录绝对路径
 * @param array $resolvers 自定义解析器，传 null 时使用当前环境
 * @return mode_report
 */
function mode_precheck_run($manifest, $modeDir = '', $resolvers = null) {
	$checker = $resolvers === null ? mode_precheck::from_environment() : new mode_precheck($resolvers);
	return $checker->check($manifest, $modeDir);
}

/**
 * 校验全部模式（清单 + 预检）
 *
 * @return mode_report
 */
function mode_check_all($root = null) {
	$root = mode_registry::root($root);
	$report = new mode_report();
	$checker = mode_precheck::from_environment();
	foreach(mode_registry::scan($root) as $id => $item) {
		$itemReport = $checker->check_item($item);
		foreach($itemReport->errors as $error) {
			$error['context']['mode'] = $id;
			$report->errors[] = $error;
		}
		foreach($itemReport->warnings as $warning) {
			$warning['context']['mode'] = $id;
			$report->warnings[] = $warning;
		}
		foreach($itemReport->notices as $notice) {
			$notice['context']['mode'] = $id;
			$report->notices[] = $notice;
		}
		$report->item($id, $itemReport->status(), $item['valid'] ? 'manifest parsed' : 'manifest invalid');
	}
	return $report;
}

/**
 * 可用模式（清单有效）
 */
function mode_available($root = null) {
	$list = [];
	foreach(mode_registry_all($root) as $id => $item) {
		if(!empty($item['valid'])) {
			$list[$id] = $item;
		}
	}
	return $list;
}

/**
 * 构建资源列表（只读，不写库）
 */
function mode_executor_build($manifest, $store = null, $mode = '', $options = []) {
	$store = $store ?: new mode_store_db();
	$executor = new mode_executor($store, $mode ?: ($manifest['id'] ?? ''), $options);
	return $executor->build($manifest);
}

/**
 * 应用模式清单
 *
 * @param array $manifest 归一化后的清单
 * @param mode_store|null $store 存储实现，默认使用数据库
 * @param string $mode 模式 id
 * @param array $options dry_run / verify / after_apply
 * @return array
 */
function mode_executor_apply($manifest, $store = null, $mode = '', $options = []) {
	$store = $store ?: new mode_store_db();
	if(empty($options['mode_dir']) && !empty($manifest['id'])) {
		$item = mode_registry_get($manifest['id']);
		if($item && !empty($item['path'])) {
			$options['mode_dir'] = $item['path'];
		}
	}
	if(!array_key_exists('after_apply', $options) && defined('IN_DISCUZ')) {
		$options['after_apply'] = 'mode_flush_cache';
	}
	$executor = new mode_executor($store, $mode ?: ($manifest['id'] ?? ''), $options);
	return $executor->apply($manifest, !empty($options['dry_run']));
}

/**
 * 模式应用后的缓存刷新（Discuz 环境）
 */
function mode_flush_cache() {
	if(!function_exists('updatecache')) {
		$file = defined('DISCUZ_ROOT') ? DISCUZ_ROOT.'./source/function/function_cache.php' : '';
		if($file && is_file($file)) {
			require_once $file;
		}
	}
	if(!function_exists('updatecache')) {
		return false;
	}
	updatecache(['setting', 'styles', 'diytemplatename', 'portalcategory', 'usergroups']);
	return true;
}

/**
 * 按事务日志回退
 */
function mode_executor_rollback($journal, $store = null, $mode = '') {
	$store = $store ?: new mode_store_db();
	$executor = new mode_executor($store, $mode, []);
	return $executor->rollback($journal);
}

function mode_state_instance($store = null, $options = []) {
	return new mode_state($store ?: new mode_store_db(), $options);
}

function mode_state_status($store = null, $options = []) {
	return mode_state_instance($store, $options)->status();
}

function mode_state_ensure_baseline($store = null, $options = []) {
	return mode_state_instance($store, $options)->ensure_baseline();
}

function mode_state_apply($manifest, $store = null, $options = []) {
	$store = $store ?: new mode_store_db();
	if(empty($options['mode_dir']) && !empty($manifest['id'])) {
		$item = mode_registry_get($manifest['id']);
		if($item && !empty($item['path'])) {
			$options['mode_dir'] = $item['path'];
		}
	}
	return mode_state_instance($store, $options)->apply($manifest, $options);
}

function mode_state_revert_last($store = null, $options = []) {
	return mode_state_instance($store, $options)->revert_last($options);
}

function mode_state_restore_baseline($store = null, $options = []) {
	return mode_state_instance($store, $options)->restore_baseline($options);
}

function mode_state_adopt_preview($store = null, $options = []) {
	return mode_state_instance($store, $options)->adopt_preview();
}

function mode_state_adopt_commit($preview, $store = null, $options = []) {
	return mode_state_instance($store, $options)->adopt_commit($preview, $options);
}
