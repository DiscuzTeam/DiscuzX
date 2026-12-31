<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_resource')) {
	require_once __DIR__.'/mode_resource.php';
}

/**
 * 设置资源
 *
 * 默认对数组做深层合并（array_replace_recursive）；声明在 replaceSettings 中的键整体替换。
 */
class mode_resource_setting extends mode_resource {

	protected $skey;
	protected $replace;

	public function __construct($skey, $value, $mode = '', $replace = false) {
		parent::__construct('setting:'.$skey, 'setting', $value, $mode);
		$this->skey = $skey;
		$this->replace = (bool)$replace;
		$this->meta = ['skey' => $skey, 'replace' => $this->replace];
	}

	public function capture(mode_store $store) {
		$current = $store->get_setting($this->skey);
		$this->exists = $current !== null;
		$this->before = ['exists' => $this->exists, 'value' => $current];
		return $this->report();
	}

	public function apply(mode_store $store) {
		$current = $store->get_setting($this->skey);
		if($this->value === null) {
			$store->delete_setting($this->skey);
			$this->after = null;
		} else {
			$after = $this->value;
			if(!$this->replace && is_array($after) && is_array($current)) {
				$after = array_replace_recursive($current, $after);
			}
			$store->set_setting($this->skey, $after);
			$this->after = $after;
		}
		$this->applied = true;
		return $this->report();
	}

	public function revert(mode_store $store) {
		if(empty($this->before) || empty($this->before['exists'])) {
			$store->delete_setting($this->skey);
		} elseif($this->before['value'] === null) {
			$store->delete_setting($this->skey);
		} else {
			$store->set_setting($this->skey, $this->before['value']);
		}
		$this->applied = false;
		return $this->report();
	}

	public function verify(mode_store $store) {
		$actual = $store->get_setting($this->skey);
		if($this->after === null) {
			if($actual !== null) {
				return $this->fail_verify('verify_setting_mismatch', 'Setting should be removed but still exists', ['key' => $this->skey]);
			}
			return $this->pass_verify('Setting removed');
		}
		if(!$this->values_equal($this->after, $actual)) {
			return $this->fail_verify('verify_setting_mismatch', 'Setting value does not match the applied value', ['key' => $this->skey]);
		}
		return $this->pass_verify('Setting verified');
	}
}
