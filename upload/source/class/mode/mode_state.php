<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}
foreach(['mode_report', 'mode_store', 'mode_baseline', 'mode_journal', 'mode_ownership', 'mode_cache', 'mode_precheck', 'mode_executor'] as $modeClass) {
	$file = __DIR__.'/'.$modeClass.'.php';
	if(!class_exists($modeClass) && is_file($file)) {
		require_once $file;
	}
}
unset($modeClass, $file);

/**
 * 站点模式状态机
 *
 * 负责基线、事务栈、资源所有权、锁、缓存与回退编排。
 * 资源级应用/回滚由 mode_executor 完成，本类只做持久化与一致性控制。
 */
class mode_state {

	protected $store;
	protected $options = [];
	protected $lockToken = '';

	public function __construct(mode_store $store, $options = []) {
		$this->store = $store;
		$this->options = is_array($options) ? $options : [];
	}

	public function status() {
		return [
			'active_mode' => $this->store->get_setting('active_mode'),
			'journal_count' => mode_journal::count($this->store),
			'owned_count' => count(mode_ownership::load($this->store)),
			'baseline' => mode_baseline::exists($this->store),
			'locked' => $this->is_locked(),
		];
	}

	public function ensure_baseline() {
		if(mode_baseline::exists($this->store)) {
			return true;
		}
		$snapshot = mode_baseline::capture($this->store, $this->baseline_options());
		if(!empty($this->options['root'])) {
			$snapshot['root'] = $this->options['root'];
		}
		return (bool)mode_baseline::save($this->store, $snapshot);
	}

	public function baseline() {
		return mode_baseline::load($this->store);
	}

	public function apply($manifest, $options = []) {
		$report = new mode_report();
		$mode = $manifest['id'] ?? '';
		$scope = $manifest['scope'] ?? 'site';
		if($mode === '') {
			return $this->apply_result($report->error('mode_id_missing', 'Mode id is required'), [], false);
		}
		if(!$this->acquire_lock()) {
			return $this->apply_result($report->error('mode_lock_busy', 'Another mode operation is running'), [], false);
		}
		try {
			if(!mode_baseline::exists($this->store)) {
				return $this->apply_result($report->error('baseline_missing', 'Installation baseline is missing; run adopt first'), [], false);
			}
			$precheck = mode_precheck::from_environment()->check($manifest, $this->mode_dir($mode));
			$report->merge($precheck);
			if(!$report->ok()) {
				return $this->apply_result($report, [], false);
			}
			$executor = new mode_executor($this->store, $mode, $this->executor_options($options));

			$build = $executor->build($manifest);
			$report->merge($build['report']);
			if(!$report->ok()) {
				return $this->apply_result($report, [], false);
			}
			$keys = [];
			foreach($build['resources'] as $resource) {
				$keys[] = $resource->key;
			}
			$conflicts = mode_ownership::conflicts_keys($this->store, $keys, $mode);
			if($conflicts) {
				$report->error('mode_resource_conflict', 'Resources are owned by another mode', ['conflicts' => $conflicts]);
				return $this->apply_result($report, [], false);
			}

			$result = $executor->apply($manifest);
			$report->merge($result['report']);
			if(!$report->ok() || empty($result['journal']['resources'])) {
				return $this->apply_result($report, [], false);
			}

			$postConflicts = mode_ownership::conflicts($this->store, $result['journal'], $mode);
			if($postConflicts) {
				$executor->rollback($result['journal']);
				$report->error('mode_resource_conflict', 'Data resources are owned by another mode', ['conflicts' => $postConflicts]);
				return $this->apply_result($report, [], false);
			}

			$entry = mode_journal::push($this->store, $result['journal'], $scope);
			mode_ownership::claim($this->store, $entry);
			$this->set_active_mode($mode, $scope, $entry['tx']);
			$this->flush_cache();

			return $this->apply_result($report, $entry, true, $result);
		} finally {
			$this->release_lock();
		}
	}

	public function revert_last($options = []) {
		$report = new mode_report();
		if(!$this->acquire_lock()) {
			return $this->apply_result($report->error('mode_lock_busy', 'Another mode operation is running'), [], false);
		}
		try {
			$entry = mode_journal::last($this->store);
			if(empty($entry)) {
				return $this->apply_result($report->error('journal_empty', 'There is no mode transaction to revert'), [], false);
			}
			$executor = new mode_executor($this->store, $entry['mode'] ?? '', $this->executor_options($options));
			$report->merge($executor->rollback($entry));
			if(!$report->ok()) {
				return $this->apply_result($report, [], false);
			}
			mode_journal::pop($this->store);
			mode_ownership::release($this->store, $entry);
			$previous = mode_journal::last($this->store);
			if($previous) {
				$this->set_active_mode($previous['mode'] ?? '', $previous['scope'] ?? 'site', $previous['tx'] ?? '');
			} else {
				$this->store->delete_setting('active_mode');
			}
			$this->flush_cache();
			return $this->apply_result($report, $entry, true);
		} finally {
			$this->release_lock();
		}
	}

	public function restore_baseline($options = []) {
		$report = new mode_report();
		if(!$this->acquire_lock()) {
			return $report->error('mode_lock_busy', 'Another mode operation is running');
		}
		try {
			$snapshot = mode_baseline::load($this->store);
			if(!$snapshot) {
				return $report->error('baseline_missing', 'Installation baseline is missing');
			}
			// 逆序回退事务：停用/隐藏模式创建的数据，不删除任何内容
			foreach(array_reverse(mode_journal::load($this->store)) as $entry) {
				$executor = new mode_executor($this->store, $entry['mode'] ?? '', $this->executor_options($options));
				$report->merge($executor->rollback($entry));
				if(!$report->ok()) {
					return $report;
				}
			}
			$options = $this->restore_options($options);
			$report->merge(mode_baseline::restore($this->store, $snapshot, $options));
			if(!$report->ok()) {
				return $report;
			}
			$baselineKeys = array_keys((array)($snapshot['settings'] ?? []));
			foreach(mode_ownership::load($this->store) as $key => $info) {
				if(str_starts_with((string)$key, 'setting:')) {
					$skey = substr($key, 8);
					if(!in_array($skey, $baselineKeys, true)) {
						$this->store->delete_setting($skey);
					}
				}
			}
			mode_journal::clear($this->store);
			mode_ownership::clear($this->store);
			$this->store->delete_setting('active_mode');
			$this->flush_cache();
			$report->pass('baseline.restored', 'Installation baseline restored');
			return $report;
		} finally {
			$this->release_lock();
		}
	}

	/**
	 * 旧站接管预览：与内置安装默认值做 diff，并生成可回退的合成事务
	 */
	public function adopt_preview() {
		$defaults = mode_baseline::defaults();
		$current = mode_baseline::capture($this->store, $this->baseline_options());
		$mode = $this->detect_mode();
		$resources = [];
		$changes = [];

		foreach($defaults['settings'] as $key => $before) {
			$after = $current['settings'][$key] ?? ['exists' => false, 'value' => null];
			if($before['exists'] !== $after['exists'] || ($before['exists'] && !mode_store::values_equal($before['value'], $after['value']))) {
				$resources[] = $this->setting_entry($key, $before, $after);
				$changes[] = ['type' => 'setting', 'key' => $key, 'before' => $before['value'], 'current' => $after['value']];
			}
		}

		$defaultindex = (string)($current['settings']['defaultindex']['value'] ?? '');
		foreach((array)$current['navs'] as $id => $row) {
			if(($row['type'] ?? 0) == 1 && ($row['identifier'] ?? '') === '' && $defaultindex !== '' && ($row['url'] ?? '') === $defaultindex) {
				$resources[] = [
					'key' => 'nav:'.$id,
					'type' => 'nav',
					'mode' => $mode,
					'value' => null,
					'before' => null,
					'after' => $row,
					'meta' => ['selector' => ['id' => (int)$id], 'changes' => [], 'data' => [], 'nav_id' => (int)$id, 'created' => true],
				];
				$changes[] = ['type' => 'nav', 'key' => $id, 'before' => 'missing', 'current' => $row];
			}
		}

		return [
			'mode' => $mode,
			'baseline' => $defaults,
			'journal' => ['mode' => $mode, 'resources' => $resources, 'vars' => []],
			'changes' => $changes,
			'current' => $current,
		];
	}

	public function adopt_commit($preview, $options = []) {
		$report = new mode_report();
		if(!$this->acquire_lock()) {
			return $this->apply_result($report->error('mode_lock_busy', 'Another mode operation is running'), [], false);
		}
		try {
			if(mode_baseline::exists($this->store) && empty($options['force'])) {
				return $this->apply_result($report->error('baseline_exists', 'Installation baseline already exists'), [], false);
			}
			$baseline = !empty($options['baseline']) && is_array($options['baseline']) ? $options['baseline'] : ($preview['baseline'] ?? mode_baseline::defaults());
			mode_baseline::save($this->store, $baseline);

			$journal = $preview['journal'] ?? [];
			$entry = mode_journal::push($this->store, $journal, 'site');
			mode_ownership::claim($this->store, $entry);
			$this->set_active_mode($preview['mode'] ?? 'legacy', 'site', $entry['tx']);
			$this->flush_cache();

			$report->pass('adopt.committed', 'Legacy site adopted', ['mode' => $preview['mode'] ?? 'legacy']);
			return $this->apply_result($report, $entry, true);
		} finally {
			$this->release_lock();
		}
	}

	public function is_locked($ttl = 300) {
		$lock = $this->store->get_setting('mode_lock');
		return is_array($lock) && !empty($lock['time']) && (time() - (int)$lock['time']) < $ttl;
	}

	public function acquire_lock($ttl = 300) {
		$lock = $this->store->get_setting('mode_lock');
		if(is_array($lock) && !empty($lock['time']) && (time() - (int)$lock['time']) < $ttl) {
			if((int)($lock['pid'] ?? 0) !== getmypid()) {
				return false;
			}
		}
		$this->lockToken = bin2hex(random_bytes(4));
		$this->store->set_setting('mode_lock', [
			'pid' => getmypid(),
			'time' => time(),
			'token' => $this->lockToken,
		]);
		return true;
	}

	public function release_lock() {
		$lock = $this->store->get_setting('mode_lock');
		if(!is_array($lock)) {
			return true;
		}
		if($this->lockToken !== '' && ($lock['token'] ?? '') !== $this->lockToken) {
			return false;
		}
		$this->store->delete_setting('mode_lock');
		$this->lockToken = '';
		return true;
	}

	protected function mode_dir($mode = '') {
		if(!empty($this->options['mode_dir'])) {
			return rtrim(str_replace('\\', '/', $this->options['mode_dir']), '/');
		}
		if($mode !== '' && class_exists('mode_registry')) {
			$item = mode_registry::get($mode);
			if($item && !empty($item['path'])) {
				return rtrim(str_replace('\\', '/', $item['path']), '/');
			}
		}
		return '';
	}

	protected function set_active_mode($mode, $scope, $tx) {
		$this->store->set_setting('active_mode', [
			'mode' => $mode,
			'scope' => $scope,
			'tx' => $tx,
			'dateline' => time(),
		]);
	}

	protected function executor_options($options = []) {
		$merged = array_merge($this->options, $options);
		$result = ['verify' => true];
		foreach(['data_registry', 'skin', 'mode_dir'] as $key) {
			if(isset($merged[$key])) {
				$result[$key] = $merged[$key];
			}
		}
		return $result;
	}

	protected function restore_options($options = []) {
		$merged = array_merge($this->options, $options);
		if(!isset($merged['category_close']) && class_exists('DB')) {
			$merged['category_close'] = function($baselineIds) {
				$ids = array_map('intval', array_keys((array)$baselineIds));
				$where = $ids ? 'catid NOT IN ('.implode(',', $ids).')' : '1';
				DB::update('portal_category', ['closed' => 1, 'shownav' => 0], $where);
			};
		}
		return $merged;
	}

	protected function baseline_options() {
		$options = [];
		if(class_exists('DB')) {
			$options['portalcategory_dump'] = function() {
				return DB::fetch_all('SELECT * FROM '.DB::table('portal_category').' ORDER BY catid');
			};
		}
		return $options;
	}

	protected function detect_mode() {
		$defaultindex = (string)$this->store->get_setting('defaultindex');
		$forumportal = $this->store->get_setting('forumportal');
		if(str_contains($defaultindex, 'forumdisplay&fid=0') || (is_array($forumportal) && !empty($forumportal['navList']))) {
			return 'blog';
		}
		return 'legacy';
	}

	protected function setting_entry($key, $before, $after) {
		return [
			'key' => 'setting:'.$key,
			'type' => 'setting',
			'mode' => 'adopt',
			'value' => $after['value'],
			'before' => $before,
			'after' => $after,
			'meta' => ['skey' => $key, 'replace' => true],
		];
	}

	protected function flush_cache() {
		if(array_key_exists('cache_flush', $this->options) && $this->options['cache_flush'] === false) {
			return;
		}
		if(!empty($this->options['cache_flush']) && is_callable($this->options['cache_flush'])) {
			call_user_func($this->options['cache_flush']);
			return;
		}
		mode_cache::flush(['root' => $this->options['root'] ?? '']);
	}

	protected function apply_result(mode_report $report, $journal, $applied, $result = []) {
		$data = [
			'report' => $report,
			'journal' => $journal,
			'applied' => $applied,
		];
		if($result) {
			$data['executor'] = $result;
		}
		return $data;
	}
}
