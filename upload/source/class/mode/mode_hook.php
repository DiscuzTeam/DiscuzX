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
if(!class_exists('mode_resource_setting')) {
	require_once __DIR__.'/mode_resource_setting.php';
}
if(!class_exists('mode_resource_data')) {
	require_once __DIR__.'/mode_resource_data.php';
}
if(!class_exists('mode_data_registry')) {
	require_once __DIR__.'/mode_data_registry.php';
}
if(!class_exists('mode_placeholder')) {
	require_once __DIR__.'/mode_placeholder.php';
}

/**
 * 模式钩子执行器
 *
 * 模式目录下的 install.php / uninstall.php 会以受限 API 执行：
 * 只能通过 $mode 对象修改设置、初始化数据、写入变量，所有改动都会进入事务日志。
 */
class mode_hook {

	protected $dir;
	protected $modeId;
	protected $store;
	protected $dataRegistry;
	protected $vars = [];
	protected $resources = [];
	protected $report;

	public function __construct($dir, $modeId, mode_store $store, $dataRegistry = null) {
		$this->dir = rtrim(str_replace('\\', '/', $dir), '/');
		$this->modeId = $modeId;
		$this->store = $store;
		$this->dataRegistry = $dataRegistry instanceof mode_data_registry ? $dataRegistry : new mode_data_registry();
		$this->report = new mode_report();
	}

	public function run($file) {
		$file = (string)$file;
		if($file === '' || str_contains($file, '..') || !preg_match('/^[a-z][a-z0-9_]*\.php$/', $file)) {
			$this->report->error('hook_filename_invalid', 'Hook filename is invalid', ['file' => $file]);
			return $this->result();
		}
		$path = $this->dir.'/'.$file;
		if(!is_file($path)) {
			$this->report->error('hook_not_found', 'Hook file does not exist', ['file' => $path]);
			return $this->result();
		}
		$real = realpath($path);
		$base = realpath($this->dir);
		if($real === false || $base === false || !str_starts_with(str_replace('\\', '/', $real), str_replace('\\', '/', $base).'/')) {
			$this->report->error('hook_path_invalid', 'Hook file is outside the mode directory', ['file' => $path]);
			return $this->result();
		}

		$mode = new mode_hook_api($this);
		$vars = &$this->vars;
		try {
			include $path;
		} catch(Throwable $e) {
			$this->report->error('hook_failed', $e->getMessage(), ['file' => $file]);
		}
		return $this->result();
	}

	public function apply_resource($resource) {
		$resource->capture($this->store);
		if(!$resource->report()->ok()) {
			$this->report->merge($resource->report());
			throw new RuntimeException('Hook resource capture failed: '.$resource->key);
		}
		$resource->apply($this->store);
		if(!$resource->report()->ok()) {
			$resource->revert($this->store);
			$this->report->merge($resource->report());
			throw new RuntimeException('Hook resource apply failed: '.$resource->key);
		}
		$this->resources[] = $resource;
		if($resource instanceof mode_resource_data) {
			$this->vars = array_merge($this->vars, $resource->vars());
		}
		return $resource;
	}

	public function mode_id() {
		return $this->modeId;
	}

	public function store() {
		return $this->store;
	}

	public function data_registry() {
		return $this->dataRegistry;
	}

	public function add_var($key, $value) {
		$this->vars[(string)$key] = $value;
	}

	public function vars() {
		return $this->vars;
	}

	public function set_vars($vars) {
		$this->vars = is_array($vars) ? $vars : [];
		return $this;
	}

	public function journal() {
		$journal = [];
		foreach($this->resources as $resource) {
			$journal[] = $resource->journal();
		}
		return $journal;
	}

	protected function result() {
		return [
			'report' => $this->report,
			'resources' => $this->resources,
			'journal' => $this->journal(),
			'vars' => $this->vars,
		];
	}
}

/**
 * 钩子内可用的受限 API
 */
class mode_hook_api {

	protected $hook;

	public function __construct(mode_hook $hook) {
		$this->hook = $hook;
	}

	public function setting($key, $value = null, $replace = false) {
		if(!is_string($key) || !preg_match('/^[a-z][a-z0-9_]*$/', $key)) {
			throw new RuntimeException('Invalid setting key: '.$key);
		}
		if(class_exists('mode_manifest') && in_array($key, mode_manifest::RESERVED_SETTINGS, true)) {
			throw new RuntimeException('Reserved setting key: '.$key);
		}
		$missing = [];
		$value = mode_placeholder::replace($value, $this->hook->vars(), $missing);
		if($missing) {
			throw new RuntimeException('Unresolved placeholder in setting: '.implode(',', array_keys($missing)));
		}
		$resource = new mode_resource_setting($key, $value, $this->hook->mode_id(), (bool)$replace);
		$this->hook->apply_resource($resource);
		return true;
	}

	public function data($operation) {
		if(!is_array($operation) || empty($operation['type'])) {
			throw new RuntimeException('Invalid data operation');
		}
		$missing = [];
		$operation = mode_placeholder::replace($operation, $this->hook->vars(), $missing);
		if($missing) {
			throw new RuntimeException('Unresolved placeholder in data operation: '.implode(',', array_keys($missing)));
		}
		$handler = $this->hook->data_registry()->handler($operation['type']);
		if(!$handler) {
			throw new RuntimeException('No data handler for type: '.$operation['type']);
		}
		$resource = new mode_resource_data($handler, $operation, $this->hook->mode_id());
		$this->hook->apply_resource($resource);
		return $resource->dataId;
	}

	public function get_setting($key) {
		return $this->hook->store()->get_setting($key);
	}

	public function add_var($key, $value) {
		$this->hook->add_var($key, $value);
		return true;
	}

	public function vars() {
		return $this->hook->vars();
	}
}
