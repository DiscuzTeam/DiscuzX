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
 * 资源所有权
 *
 * record: resourceKey => ['mode','tx','type','base','scope','dateline']
 */
class mode_ownership {

	public static function load(mode_store $store) {
		$owned = $store->get_setting('mode_owned');
		return is_array($owned) ? $owned : [];
	}

	public static function save(mode_store $store, $owned) {
		if(empty($owned)) {
			return $store->delete_setting('mode_owned');
		}
		return $store->set_setting('mode_owned', $owned);
	}

	public static function clear(mode_store $store) {
		return $store->delete_setting('mode_owned');
	}

	public static function claim(mode_store $store, $journal) {
		$owned = self::load($store);
		foreach((array)($journal['resources'] ?? []) as $entry) {
			$key = $entry['key'] ?? '';
			if($key === '') {
				continue;
			}
			$owned[$key] = [
				'mode' => $journal['mode'] ?? ($entry['mode'] ?? ''),
				'tx' => $journal['tx'] ?? '',
				'type' => $entry['type'] ?? '',
				'base' => $entry['before'] ?? null,
				'scope' => $journal['scope'] ?? 'site',
				'dateline' => time(),
			];
		}
		self::save($store, $owned);
		return $owned;
	}

	public static function release(mode_store $store, $journal) {
		$owned = self::load($store);
		foreach((array)($journal['resources'] ?? []) as $entry) {
			$key = $entry['key'] ?? '';
			if($key === '') {
				continue;
			}
			if(empty($owned[$key]) || (isset($owned[$key]['tx']) && $owned[$key]['tx'] === ($journal['tx'] ?? ''))) {
				unset($owned[$key]);
			}
		}
		self::save($store, $owned);
		return $owned;
	}

	public static function conflicts(mode_store $store, $journal, $mode = '') {
		return self::conflicts_keys($store, self::keys($journal), $mode);
	}

	public static function conflicts_keys(mode_store $store, $keys, $mode = '') {
		$owned = self::load($store);
		$conflicts = [];
		foreach((array)$keys as $key) {
			if($key === '' || empty($owned[$key])) {
				continue;
			}
			$owner = $owned[$key]['mode'] ?? '';
			if($mode !== '' && $owner === $mode) {
				continue;
			}
			$conflicts[] = ['key' => $key, 'owner' => $owner, 'mode' => $mode];
		}
		return $conflicts;
	}

	public static function keys($journal) {
		$keys = [];
		foreach((array)($journal['resources'] ?? []) as $entry) {
			if(!empty($entry['key'])) {
				$keys[] = $entry['key'];
			}
		}
		return $keys;
	}
}
