<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}
if(!class_exists('mode_store')) {
	require_once __DIR__.'/mode_store.php';
}

/**
 * 模式事务日志（栈）
 *
 * 每个条目为一次模式应用的完整资源变更记录，用于精确回退。
 */
class mode_journal {

	const MAX = 20;

	public static function load(mode_store $store) {
		$journal = $store->get_setting('mode_journal');
		return is_array($journal) ? $journal : [];
	}

	public static function save(mode_store $store, $journal) {
		return $store->set_setting('mode_journal', array_values((array)$journal));
	}

	public static function push(mode_store $store, $journal, $scope = 'site') {
		$stack = self::load($store);
		$entry = is_array($journal) ? $journal : [];
		$entry['tx'] = self::new_tx($entry['mode'] ?? '');
		$entry['scope'] = $scope;
		$entry['dateline'] = time();
		$stack[] = $entry;
		if(count($stack) > self::MAX) {
			$stack = array_slice($stack, -self::MAX);
		}
		self::save($store, $stack);
		return $entry;
	}

	public static function pop(mode_store $store) {
		$stack = self::load($store);
		if(empty($stack)) {
			return null;
		}
		$entry = array_pop($stack);
		self::save($store, $stack);
		return $entry;
	}

	public static function last(mode_store $store) {
		$stack = self::load($store);
		return $stack ? end($stack) : null;
	}

	public static function count(mode_store $store) {
		return count(self::load($store));
	}

	public static function clear(mode_store $store) {
		return $store->delete_setting('mode_journal');
	}

	public static function new_tx($mode = '') {
		return ($mode !== '' ? $mode : 'mode').'-'.date('YmdHis').'-'.bin2hex(random_bytes(4));
	}
}
