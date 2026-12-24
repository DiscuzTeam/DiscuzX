<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}
if(!class_exists('mode_report')) {
	require_once __DIR__.'/mode_report.php';
}
if(!class_exists('mode_store')) {
	require_once __DIR__.'/mode_store.php';
}

/**
 * 安装基线快照
 *
 * 记录安装完成时的设置、导航、风格与频道状态，用于“恢复安装后状态”。
 * 旧站没有基线时可用 defaults() 生成内置默认值（导航不完整，恢复时跳过导航全量对齐）。
 */
class mode_baseline {

	const SETTING_KEYS = [
		'defaultindex', 'styleid', 'styleid1', 'styleid2', 'styleid3',
		'close_leftinfo', 'close_leftinfo_userctrl', 'forumallowside',
		'allowwidthauto', 'switchwidthauto', 'blogstatus', 'doingstatus',
		'feedstatus', 'groupstatus', 'portalstatus', 'homestatus',
		'forumportal', 'mobile',
	];

	public static function capture(mode_store $store, $options = []) {
		$snapshot = [
			'version' => 1,
			'dateline' => time(),
			'settings' => [],
			'navs' => [],
			'navs_complete' => true,
			'styles' => [],
			'styles_complete' => false,
			'portalcategories' => [],
			'portalcategories_complete' => false,
		];
		foreach(self::SETTING_KEYS as $key) {
			$value = $store->get_setting($key);
			$snapshot['settings'][$key] = ['exists' => $value !== null, 'value' => $value];
		}
		$snapshot['navs'] = $store->all_navs();
		if(!empty($options['style_dump']) && is_callable($options['style_dump'])) {
			$snapshot['styles'] = call_user_func($options['style_dump']);
			$snapshot['styles_complete'] = true;
		}
		if(!empty($options['portalcategory_dump']) && is_callable($options['portalcategory_dump'])) {
			$snapshot['portalcategories'] = call_user_func($options['portalcategory_dump']);
			$snapshot['portalcategories_complete'] = true;
		}
		return $snapshot;
	}

	public static function defaults() {
		$values = [
			'defaultindex' => 'forum.php',
			'styleid' => '1',
			'styleid1' => '1',
			'styleid2' => '1',
			'styleid3' => '1',
			'close_leftinfo' => '0',
			'close_leftinfo_userctrl' => '0',
			'forumallowside' => '0',
			'allowwidthauto' => '0',
			'switchwidthauto' => '1',
			'blogstatus' => '0',
			'doingstatus' => '0',
			'feedstatus' => '0',
			'groupstatus' => '0',
			'portalstatus' => '1',
			'homestatus' => '0',
		];
		$snapshot = [
			'version' => 1,
			'dateline' => time(),
			'settings' => [],
			'navs' => [],
			'navs_complete' => false,
			'styles' => [],
			'styles_complete' => false,
			'portalcategories' => [],
			'portalcategories_complete' => false,
			'builtin_defaults' => true,
		];
		foreach(self::SETTING_KEYS as $key) {
			$snapshot['settings'][$key] = array_key_exists($key, $values)
				? ['exists' => true, 'value' => $values[$key]]
				: ['exists' => false, 'value' => null];
		}
		return $snapshot;
	}

	public static function save(mode_store $store, $snapshot) {
		return $store->set_setting('site_baseline', $snapshot);
	}

	public static function load(mode_store $store) {
		$snapshot = $store->get_setting('site_baseline');
		return is_array($snapshot) && !empty($snapshot['settings']) ? $snapshot : null;
	}

	public static function exists(mode_store $store) {
		return self::load($store) !== null;
	}

	/**
	 * 对比快照与当前状态
	 */
	public static function diff(mode_store $store, $snapshot) {
		$changes = [];
		foreach((array)($snapshot['settings'] ?? []) as $key => $before) {
			$current = $store->get_setting($key);
			$expectedExists = !empty($before['exists']);
			if($expectedExists !== ($current !== null) || ($expectedExists && !mode_store::values_equal($before['value'], $current))) {
				$changes[] = ['type' => 'setting', 'key' => $key, 'before' => $before['value'], 'current' => $current];
			}
		}
		if(!empty($snapshot['navs_complete'])) {
			$currentNavs = $store->all_navs();
			foreach((array)($snapshot['navs'] ?? []) as $id => $row) {
				if(!isset($currentNavs[$id])) {
					$changes[] = ['type' => 'nav', 'key' => $id, 'before' => 'exists', 'current' => 'missing'];
				} elseif(!self::nav_equal($row, $currentNavs[$id])) {
					$changes[] = ['type' => 'nav', 'key' => $id, 'before' => $row, 'current' => $currentNavs[$id]];
				}
			}
			foreach($currentNavs as $id => $row) {
				if(!isset($snapshot['navs'][$id])) {
					$changes[] = ['type' => 'nav', 'key' => $id, 'before' => 'missing', 'current' => $row];
				}
			}
		}
		return $changes;
	}

	/**
	 * 恢复快照
	 *
	 * @param array $options keep_extra_navs / category_close(callable)
	 */
	public static function restore(mode_store $store, $snapshot, $options = []) {
		$report = new mode_report();
		$snapshot = is_array($snapshot) ? $snapshot : self::defaults();

		foreach((array)($snapshot['settings'] ?? []) as $key => $before) {
			if(!empty($before['exists'])) {
				$store->set_setting($key, $before['value']);
			} else {
				$store->delete_setting($key);
			}
		}
		$report->pass('baseline.settings', 'Baseline settings restored');

		if(!empty($snapshot['navs_complete'])) {
			$current = $store->all_navs();
			foreach((array)($snapshot['navs'] ?? []) as $id => $row) {
				if(isset($current[$id])) {
					$update = $row;
					unset($update['id']);
					$store->update_nav($id, $update);
				} else {
					$store->insert_nav_with_id($id, $row);
				}
			}
			if(empty($options['keep_extra_navs'])) {
				foreach($current as $id => $row) {
					if(!isset($snapshot['navs'][$id])) {
						$store->delete_nav($id);
					}
				}
			}
			$report->pass('baseline.navs', 'Baseline navigation restored');
		} else {
			$report->skip('baseline.navs', 'Baseline has no complete navigation snapshot');
		}

		if(!empty($snapshot['portalcategories_complete'])) {
			$baselineIds = [];
			foreach((array)$snapshot['portalcategories'] as $row) {
				if(isset($row['catid'])) {
					$baselineIds[(int)$row['catid']] = true;
				}
			}
			if(!empty($options['category_close']) && is_callable($options['category_close'])) {
				call_user_func($options['category_close'], $baselineIds);
				$report->pass('baseline.portalcategories', 'Extra portal categories were hidden');
			}
		}

		return $report;
	}

	protected static function nav_equal($a, $b) {
		foreach(['name', 'title', 'url', 'identifier', 'type', 'available', 'displayorder', 'navtype', 'parentid'] as $field) {
			$left = array_key_exists($field, (array)$a) ? $a[$field] : null;
			$right = array_key_exists($field, (array)$b) ? $b[$field] : null;
			if(!mode_store::values_equal($left, $right)) {
				return false;
			}
		}
		return true;
	}
}
