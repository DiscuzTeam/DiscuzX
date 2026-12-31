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

/**
 * 资源适配器基类
 *
 * 生命周期：capture（读取快照）→ apply（写入）→ verify（回读）→ revert（回退）
 * 每个实例只负责一个资源 key，保证所有权与事务记录可以精确到具体配置项。
 */
abstract class mode_resource {

	public $key;
	public $type;
	public $mode;
	public $value;

	public $before = null;
	public $exists = false;
	public $applied = false;
	public $after = null;
	public $meta = [];

	protected $report;

	public function __construct($key, $type, $value, $mode = '') {
		$this->key = $key;
		$this->type = $type;
		$this->value = $value;
		$this->mode = $mode;
	}

	public function report() {
		if(!$this->report) {
			$this->report = new mode_report();
		}
		return $this->report;
	}

	public function journal() {
		return [
			'key' => $this->key,
			'type' => $this->type,
			'mode' => $this->mode,
			'value' => $this->value,
			'before' => $this->before,
			'after' => $this->after,
			'meta' => $this->meta,
		];
	}

	abstract public function capture(mode_store $store);

	abstract public function apply(mode_store $store);

	abstract public function revert(mode_store $store);

	abstract public function verify(mode_store $store);

	protected function values_equal($expected, $actual) {
		return mode_store::values_equal($expected, $actual);
	}

	protected function fail_verify($code, $message, $context = []) {
		$this->report()->error($code, $message, $context);
		$this->report()->fail($this->key, $message, $context);
		return $this->report();
	}

	protected function pass_verify($message = '') {
		$this->report()->pass($this->key, $message);
		return $this->report();
	}
}
