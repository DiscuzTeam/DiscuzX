<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_resource_setting')) {
	require_once __DIR__.'/mode_resource_setting.php';
}

/**
 * 模块开关资源：module:<name> → setting.<name>status
 */
class mode_resource_module extends mode_resource_setting {

	protected $module;

	public function __construct($module, $status, $mode = '') {
		parent::__construct($module.'status', (int)$status, $mode, true);
		$this->key = 'module:'.$module;
		$this->type = 'module';
		$this->module = $module;
		$this->meta = ['module' => $module, 'skey' => $module.'status'];
	}

	public function verify(mode_store $store) {
		$actual = $store->get_setting($this->skey);
		if($actual === null) {
			return $this->fail_verify('verify_module_mismatch', 'Module switch is missing', ['module' => $this->module]);
		}
		if((int)$actual !== (int)$this->after) {
			return $this->fail_verify('verify_module_mismatch', 'Module switch does not match the applied value', [
				'module' => $this->module,
				'expected' => (int)$this->after,
				'actual' => (int)$actual,
			]);
		}
		return $this->pass_verify('Module switch verified');
	}
}
