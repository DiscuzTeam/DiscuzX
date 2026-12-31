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
 * 首页入口资源：front:defaultindex
 */
class mode_resource_front extends mode_resource_setting {

	public function __construct($target, $mode = '') {
		parent::__construct('defaultindex', (string)$target, $mode, true);
		$this->key = 'front:defaultindex';
		$this->type = 'front';
		$this->meta = ['skey' => 'defaultindex'];
	}

	public function verify(mode_store $store) {
		$actual = $store->get_setting($this->skey);
		if(!$this->values_equal($this->after, $actual)) {
			return $this->fail_verify('verify_front_mismatch', 'Default index does not match the applied value', [
				'expected' => $this->after,
				'actual' => $actual,
			]);
		}
		return $this->pass_verify('Front page verified');
	}
}
