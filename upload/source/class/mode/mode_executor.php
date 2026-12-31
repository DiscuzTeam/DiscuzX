<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_report')) {
	require_once __DIR__.'/mode_report.php';
}
if(!class_exists('mode_store')) {
	require_once __DIR__.'/mode_store.php';
}
if(!class_exists('mode_resource')) {
	require_once __DIR__.'/mode_resource.php';
}
if(!class_exists('mode_resource_setting')) {
	require_once __DIR__.'/mode_resource_setting.php';
}
if(!class_exists('mode_resource_module')) {
	require_once __DIR__.'/mode_resource_module.php';
}
if(!class_exists('mode_resource_front')) {
	require_once __DIR__.'/mode_resource_front.php';
}
if(!class_exists('mode_resource_nav')) {
	require_once __DIR__.'/mode_resource_nav.php';
}
if(!class_exists('mode_resource_skin')) {
	require_once __DIR__.'/mode_resource_skin.php';
}
if(!class_exists('mode_placeholder')) {
	require_once __DIR__.'/mode_placeholder.php';
}
if(!class_exists('mode_data_registry')) {
	require_once __DIR__.'/mode_data_registry.php';
}
if(!class_exists('mode_resource_data')) {
	require_once __DIR__.'/mode_resource_data.php';
}
if(!class_exists('mode_hook')) {
	require_once __DIR__.'/mode_hook.php';
}
if(!class_exists('mode_registry')) {
	require_once __DIR__.'/mode_registry.php';
}

/**
 * 资源执行器
 *
 * plan/build → capture → apply → verify，失败时按已应用资源逆序回退。
 * 生成的 journal 为纯数组，可由 E5 持久化并用于后续回退。
 */
class mode_executor {

	protected $store;
	protected $mode;
	protected $options = [];
	protected $dataRegistry;

	public function __construct(mode_store $store, $mode = '', $options = []) {
		$this->store = $store;
		$this->mode = $mode;
		$this->options = is_array($options) ? $options : [];
		$this->dataRegistry = isset($this->options['data_registry']) && $this->options['data_registry'] instanceof mode_data_registry
			? $this->options['data_registry']
			: new mode_data_registry();
	}

	/**
	 * 根据清单构建资源列表（只读，不写库）
	 *
	 * @return array{resources: array, report: mode_report}
	 */
	public function build(array $manifest) {
		$report = new mode_report();
		$map = [];
		$mode = $this->mode;

		$add = function($resource) use (&$map, $report) {
			if(isset($map[$resource->key])) {
				$existing = $map[$resource->key];
				if($existing instanceof mode_resource_nav && $resource instanceof mode_resource_nav) {
					$existing->merge($resource);
					return;
				}
				$report->warning('executor_duplicate_resource', 'Duplicate resource declaration was ignored', ['key' => $resource->key]);
				return;
			}
			$map[$resource->key] = $resource;
		};

		$replaceSettings = isset($manifest['replaceSettings']) && is_array($manifest['replaceSettings']) ? $manifest['replaceSettings'] : [];
		foreach((array)($manifest['settings'] ?? []) as $key => $value) {
			if($key === 'defaultindex') {
				$report->notice('executor_defaultindex_ignored', 'settings.defaultindex is ignored; front.target is authoritative', ['mode' => $mode]);
				continue;
			}
			$add(new mode_resource_setting($key, $value, $mode, in_array($key, $replaceSettings, true)));
		}

		foreach((array)($manifest['modules'] ?? []) as $module => $status) {
			$add(new mode_resource_module($module, $status, $mode));
		}

		$nav = isset($manifest['nav']) && is_array($manifest['nav']) ? $manifest['nav'] : [];
		foreach((array)($nav['enable'] ?? []) as $selector) {
			$this->add_selector_resources($add, $report, $selector, ['available' => 1]);
		}
		foreach((array)($nav['disable'] ?? []) as $selector) {
			$this->add_selector_resources($add, $report, $selector, ['available' => 0]);
		}
		foreach((array)($nav['upsert'] ?? []) as $data) {
			$key = isset($data['key']) ? $data['key'] : '';
			if($key === '') {
				$report->error('nav_upsert_key_missing', 'Nav upsert requires a stable key');
				continue;
			}
			$selector = !empty($data['identifier']) ? ['identifier' => (string)$data['identifier']] : ['key' => $key];
			if(isset($data['type'])) {
				$selector['type'] = (int)$data['type'];
			}
			$add(new mode_resource_nav($selector, [], $mode, $data, 'nav:key:'.$key));
		}
		foreach((array)($nav['order'] ?? []) as $id => $order) {
			$add(new mode_resource_nav(['id' => (int)$id], ['displayorder' => (int)$order], $mode));
		}
		foreach((array)($nav['rename'] ?? []) as $entry) {
			$selector = $this->selector_from_entry($entry);
			$this->add_selector_resources($add, $report, $selector, ['name' => $entry['name'] ?? '']);
		}
		foreach((array)($nav['parent'] ?? []) as $entry) {
			$selector = $this->selector_from_entry($entry);
			$this->add_selector_resources($add, $report, $selector, ['parentid' => (int)($entry['parentid'] ?? 0)]);
		}

		$front = $manifest['front'] ?? null;
		if(!empty($front['target'])) {
			$add(new mode_resource_front($front['target'], $mode));
		} else {
			$report->notice('executor_front_skipped', 'Mode does not change the front page', ['mode' => $mode]);
		}

		$skin = $manifest['skin'] ?? null;
		if(is_array($skin) && !empty($skin['dir'])) {
			$skinOptions = isset($this->options['skin']) && is_array($this->options['skin']) ? $this->options['skin'] : [];
			$add(new mode_resource_skin($skin, $mode, $skinOptions));
		} elseif($skin === 'current') {
			$report->notice('executor_skin_current', 'Mode keeps the current skin', ['mode' => $mode]);
		} else {
			$report->notice('executor_skin_none', 'Mode does not use a skin', ['mode' => $mode]);
		}
		return ['resources' => array_values($map), 'report' => $report];
	}

	/**
	 * 执行清单
	 *
	 * @param array $manifest 归一化后的清单
	 * @param bool $dryRun 只做 capture，不写库
	 * @return array
	 */
	public function apply(array $manifest, $dryRun = false) {
		$report = new mode_report();
		$dataResources = [];
		$dataJournal = [];
		$appliedData = [];
		$vars = [];

		foreach((array)($manifest['data'] ?? []) as $index => $operation) {
			if(!is_array($operation)) {
				$report->error('data_operation_invalid', 'Data operation must be an object', ['index' => $index]);
				$this->revert_resources($appliedData);
				return $this->apply_result($report, [], $dataResources, false, true);
			}
			$missing = [];
			$resolved = mode_placeholder::replace($operation, $vars, $missing);
			if($missing) {
				$report->error('placeholder_unresolved', 'Data operation contains unresolved placeholders', ['index' => $index, 'missing' => array_values($missing)]);
				$this->revert_resources($appliedData);
				return $this->apply_result($report, [], $dataResources, false, true);
			}
			$type = $resolved['type'] ?? '';
			$handler = $this->dataRegistry->handler($type);
			if(!$handler) {
				$report->error('data_handler_missing', 'No data handler registered for type', ['type' => $type]);
				$this->revert_resources($appliedData);
				return $this->apply_result($report, [], $dataResources, false, true);
			}
			$resource = new mode_resource_data($handler, $resolved, $this->mode);
			$resource->capture($this->store);
			$dataResources[] = $resource;
			if(!$resource->report()->ok()) {
				$report->merge($resource->report());
				$this->revert_resources($appliedData);
				return $this->apply_result($report, [], $dataResources, false, true);
			}
			if($dryRun) {
				$vars = array_merge($vars, $resource->vars());
				if(!$resource->exists) {
					$report->notice('data_would_create', 'Data does not exist and would be created', ['key' => $resource->key]);
				}
			} else {
				$resource->apply($this->store);
				if(!$resource->report()->ok()) {
					$report->merge($resource->report());
					$this->revert_resources($appliedData);
					return $this->apply_result($report, [], $dataResources, false, true);
				}
				$appliedData[] = $resource;
				$dataJournal[] = $resource->journal();
				$vars = array_merge($vars, $resource->vars());
			}
		}

		if(!empty($manifest['setup'])) {
			if($dryRun) {
				$report->notice('hook_skipped_dry_run', 'Setup hook is skipped in dry run', ['hook' => $manifest['setup']]);
			} else {
				$modeDir = $this->mode_dir();
				if($modeDir === '') {
					$report->error('hook_path_missing', 'Mode directory is required to run the setup hook', ['hook' => $manifest['setup']]);
					$this->revert_resources($appliedData);
					return $this->apply_result($report, [], $dataResources, false, true);
				}
				$hook = new mode_hook($modeDir, $this->mode, $this->store, $this->dataRegistry);
				$hook->set_vars($vars);
				$hookResult = $hook->run($manifest['setup']);
				$report->merge($hookResult['report']);
				if(!$hookResult['report']->ok()) {
					$this->revert_resources($hookResult['resources']);
					$this->revert_resources($appliedData);
					return $this->apply_result($report, [], array_merge($dataResources, $hookResult['resources']), false, true);
				}
				if($hookResult['resources']) {
					$appliedData = array_merge($appliedData, $hookResult['resources']);
				}
				$dataJournal = array_merge($dataJournal, $hookResult['journal']);
				$vars = $hookResult['vars'];
			}
		}

		$toResolve = $manifest;
		unset($toResolve['data'], $toResolve['setup']);
		$missing = [];
		$resolvedManifest = mode_placeholder::replace($toResolve, $vars, $missing);
		if($missing) {
			if($dryRun) {
				$report->warning('placeholder_unresolved_preview', 'Some placeholders cannot be resolved before data is created', ['missing' => array_values($missing)]);
			} else {
				$report->error('placeholder_unresolved', 'Manifest contains unresolved placeholders', ['missing' => array_values($missing)]);
				$this->revert_resources($appliedData);
				return $this->apply_result($report, [], $dataResources, false, true);
			}
		}

		$build = $this->build($resolvedManifest);
		$report->merge($build['report']);
		$resources = $build['resources'];
		if(!$report->ok()) {
			$this->revert_resources($appliedData);
			return $this->apply_result($report, [], array_merge($dataResources, $resources), false, true);
		}

		foreach($resources as $resource) {
			$resource->capture($this->store);
			if(!$resource->report()->ok()) {
				$report->merge($resource->report());
				$this->revert_resources($appliedData);
				return $this->apply_result($report, [], array_merge($dataResources, $resources), false, true);
			}
		}

		$allResources = array_merge($dataResources, $resources);

		if($dryRun) {
			foreach($allResources as $resource) {
				$report->merge($resource->report());
			}
			return [
				'report' => $report,
				'journal' => [],
				'resources' => $allResources,
				'changes' => $this->changes($allResources),
				'dry_run' => true,
				'applied' => false,
			];
		}

		$journal = ['mode' => $this->mode, 'resources' => $dataJournal, 'vars' => $vars];
		$applied = [];
		$currentKey = '';
		try {
			foreach($resources as $resource) {
				$currentKey = $resource->key;
				$resource->apply($this->store);
				if(!$resource->report()->ok()) {
					throw new RuntimeException('Resource apply failed: '.$resource->key);
				}
				$applied[] = $resource;
				$journal['resources'][] = $resource->journal();
			}
		} catch(Throwable $e) {
			$this->revert_resources($applied);
			$this->revert_resources($appliedData);
			foreach($allResources as $resource) {
				$report->merge($resource->report());
			}
			$report->error('executor_apply_failed', $e->getMessage(), ['resource' => $currentKey]);
			return $this->apply_result($report, [], $allResources, false, true);
		}

		if(!empty($this->options['verify'])) {
			foreach($allResources as $resource) {
				$resource->verify($this->store);
			}
		}
		foreach($allResources as $resource) {
			$report->merge($resource->report());
		}

		if($report->ok() && !empty($this->options['after_apply']) && is_callable($this->options['after_apply'])) {
			try {
				call_user_func($this->options['after_apply'], $journal);
			} catch(Throwable $e) {
				$report->warning('executor_after_apply_failed', $e->getMessage());
			}
		}

		return [
			'report' => $report,
			'journal' => $journal,
			'resources' => $allResources,
			'changes' => $this->changes($allResources),
			'applied' => true,
		];
	}

	protected function apply_result(mode_report $report, $journal, $resources, $applied, $rolledBack = false) {
		$result = [
			'report' => $report,
			'journal' => $journal,
			'resources' => $resources,
			'applied' => $applied,
		];
		if($rolledBack) {
			$result['rolled_back'] = true;
		}
		return $result;
	}

	protected function revert_resources($resources) {
		foreach(array_reverse((array)$resources) as $resource) {
			$resource->revert($this->store);
		}
	}

	protected function mode_dir() {
		if(!empty($this->options['mode_dir'])) {
			return rtrim(str_replace('\\', '/', $this->options['mode_dir']), '/');
		}
		if($this->mode !== '' && class_exists('mode_registry')) {
			$item = mode_registry::get($this->mode);
			if($item && !empty($item['path'])) {
				return rtrim(str_replace('\\', '/', $item['path']), '/');
			}
		}
		return '';
	}

	/**
	 * 按 journal 逆序回退
	 */
	public function rollback(array $journal) {
		$report = new mode_report();
		$entries = isset($journal['resources']) && is_array($journal['resources']) ? array_reverse($journal['resources']) : [];
		foreach($entries as $entry) {
			$resource = $this->resource_from_journal($entry);
			if(!$resource) {
				$report->error('rollback_resource_unknown', 'Unknown resource type in journal', ['key' => $entry['key'] ?? '']);
				continue;
			}
			$resource->revert($this->store);
			$report->merge($resource->report());
		}
		return $report;
	}

	public function verify(array $resources) {
		$report = new mode_report();
		foreach($resources as $resource) {
			$resource->verify($this->store);
			$report->merge($resource->report());
		}
		return $report;
	}

	public function changes(array $resources) {
		$changes = [];
		foreach($resources as $resource) {
			$changes[] = [
				'key' => $resource->key,
				'type' => $resource->type,
				'before' => $resource->before,
				'value' => $resource->value,
				'after' => $resource->after,
			];
		}
		return $changes;
	}

	protected function add_selector_resources($add, mode_report $report, $selector, $changes) {
		if(!is_array($selector) || empty($selector)) {
			$report->error('nav_selector_invalid', 'Nav action requires a selector');
			return;
		}
		$rows = $this->store->find_navs($selector);
		if(empty($rows)) {
			$report->error('nav_selector_matched_none', 'Nav selector did not match any navigation entry', ['selector' => $selector]);
			return;
		}
		foreach($rows as $row) {
			$add(new mode_resource_nav(['id' => (int)$row['id']], $changes, $this->mode));
		}
	}

	protected function selector_from_entry($entry) {
		foreach(['id', 'identifier', 'url', 'channel', 'plugin'] as $key) {
			if(isset($entry[$key])) {
				$selector = [$key => $entry[$key]];
				if($key == 'identifier' && isset($entry['type'])) {
					$selector['type'] = $entry['type'];
				}
				return $selector;
			}
		}
		return [];
	}

	protected function resource_from_journal($entry) {
		$type = $entry['type'] ?? '';
		$mode = $entry['mode'] ?? $this->mode;
		$meta = isset($entry['meta']) && is_array($entry['meta']) ? $entry['meta'] : [];
		switch($type) {
			case 'setting':
				$resource = new mode_resource_setting($meta['skey'] ?? '', $entry['value'] ?? null, $mode, !empty($meta['replace']));
				break;
			case 'module':
				$resource = new mode_resource_module($meta['module'] ?? '', (int)($entry['value'] ?? 0), $mode);
				break;
			case 'front':
				$resource = new mode_resource_front($entry['value'] ?? '', $mode);
				break;
			case 'nav':
				$resource = new mode_resource_nav($meta['selector'] ?? [], $meta['changes'] ?? [], $mode, $meta['data'] ?? [], $entry['key'] ?? '');
				$resource->navId = (int)($meta['nav_id'] ?? 0);
				$resource->created = !empty($meta['created']);
				break;
			case 'skin':
				$resource = new mode_resource_skin($entry['value'] ?? [], $mode, ['install' => false]);
				break;
			case 'data':
				$handler = $this->dataRegistry->handler($meta['type'] ?? '');
				if(!$handler) {
					return null;
				}
				$resource = new mode_resource_data($handler, $meta['operation'] ?? [], $mode);
				$resource->dataId = (int)($meta['data_id'] ?? 0);
				$resource->created = !empty($meta['created']);
				$resource->row = is_array($entry['before']) ? $entry['before'] : [];
				break;
			default:
				return null;
		}
		$resource->before = $entry['before'] ?? null;
		$resource->exists = !empty($entry['before']);
		$resource->after = $entry['after'] ?? null;
		$resource->applied = true;
		if($resource instanceof mode_resource_nav) {
			$resource->row = is_array($entry['before']) ? $entry['before'] : [];
		}
		return $resource;
	}
}
