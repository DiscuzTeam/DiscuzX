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
 * 皮肤资源（可选）
 *
 * 只负责安装风格与切换 styleid/styleid2；不写 defaultindex、forumportal、布局设置，
 * 这些语义由模式资源各自拥有。
 */
class mode_resource_skin extends mode_resource {

	protected $skin = [];
	protected $dir = '';
	protected $assign = false;
	protected $mobile = false;
	protected $optional = false;
	protected $install = true;
	protected $installer;
	protected $lookup;
	protected $styleid = 0;

	public function __construct($skin, $mode = '', $options = []) {
		parent::__construct('skin:default', 'skin', $skin, $mode);
		$this->skin = is_array($skin) ? $skin : [];
		$this->dir = $this->skin['dir'] ?? '';
		$this->assign = !empty($this->skin['assign']);
		$this->mobile = !empty($this->skin['mobile']);
		$this->optional = !empty($this->skin['optional']);
		$this->install = !array_key_exists('install', $options) || !empty($options['install']);
		$this->installer = $options['installer'] ?? null;
		$this->lookup = $options['style_lookup'] ?? null;
		$this->meta = [
			'dir' => $this->dir,
			'assign' => $this->assign,
			'mobile' => $this->mobile,
			'optional' => $this->optional,
			'install' => $this->install,
		];
	}

	public function capture(mode_store $store) {
		$styleid = $store->get_setting('styleid');
		$styleid2 = $store->get_setting('styleid2');
		$existing = $this->resolve_existing();
		$this->before = [
			'styleid' => ['exists' => $styleid !== null, 'value' => $styleid],
			'styleid2' => ['exists' => $styleid2 !== null, 'value' => $styleid2],
			'style_exists' => $existing > 0,
			'styleid_resolved' => $existing,
		];
		return $this->report();
	}

	public function apply(mode_store $store) {
		$resolved = 0;
		if($this->install) {
			$resolved = $this->install_skin();
			if($resolved <= 0) {
				return $this->report()->error('skin_install_failed', 'Skin installation failed', ['dir' => $this->dir]);
			}
		} else {
			$resolved = $this->resolve_existing();
			if($resolved <= 0) {
				if($this->optional) {
					$this->report()->notice('skin_skipped', 'Optional skin is not installed; keeping the current skin', ['dir' => $this->dir]);
					$this->after = [];
					$this->applied = true;
					return $this->report();
				}
				return $this->report()->error('skin_not_installed', 'Skin is not installed and installation was disabled', ['dir' => $this->dir]);
			}
		}

		$this->styleid = (int)$resolved;
		$this->after = [];
		if($this->assign) {
			$store->set_setting('styleid', $this->styleid);
			$this->after['styleid'] = $this->styleid;
		}
		if($this->mobile) {
			$store->set_setting('styleid2', $this->styleid);
			$this->after['styleid2'] = $this->styleid;
		}
		$this->meta['styleid'] = $this->styleid;
		$this->applied = true;
		return $this->report();
	}

	public function revert(mode_store $store) {
		foreach((array)$this->after as $key => $value) {
			if(!isset($this->before[$key])) {
				continue;
			}
			if(empty($this->before[$key]['exists'])) {
				$store->delete_setting($key);
			} else {
				$store->set_setting($key, $this->before[$key]['value']);
			}
		}
		$this->applied = false;
		return $this->report();
	}

	public function verify(mode_store $store) {
		if(empty($this->after) && !$this->install) {
			return $this->pass_verify('Skin was skipped');
		}
		$existing = $this->resolve_existing();
		if($existing <= 0) {
			return $this->fail_verify('verify_skin_missing', 'Skin is not installed', ['dir' => $this->dir]);
		}
		if(isset($this->after['styleid'])) {
			$actual = $store->get_setting('styleid');
			if(!$this->values_equal($this->after['styleid'], $actual)) {
				return $this->fail_verify('verify_skin_styleid_mismatch', 'Default style id does not match the applied skin', [
					'expected' => $this->after['styleid'],
					'actual' => $actual,
				]);
			}
		}
		if(isset($this->after['styleid2'])) {
			$actual = $store->get_setting('styleid2');
			if(!$this->values_equal($this->after['styleid2'], $actual)) {
				return $this->fail_verify('verify_skin_styleid2_mismatch', 'Mobile style id does not match the applied skin', [
					'expected' => $this->after['styleid2'],
					'actual' => $actual,
				]);
			}
		}
		return $this->pass_verify('Skin verified');
	}

	protected function install_skin() {
		if(is_callable($this->installer)) {
			return (int)call_user_func($this->installer, $this->dir);
		}
		return self::install_style($this->dir);
	}

	protected function resolve_existing() {
		if(is_callable($this->lookup)) {
			return (int)call_user_func($this->lookup, $this->dir);
		}
		return self::lookup_style($this->dir);
	}

	/**
	 * 安装风格（仅风格本身），返回 styleid
	 */
	public static function install_style($dir) {
		if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
			return 0;
		}
		if(!function_exists('import_styles')) {
			require_once libfile('function/importdata');
		}
		if(!function_exists('import_styles')) {
			return 0;
		}
		import_styles(0, $dir, 0, 0, 0, 0, 0, 1);
		return self::lookup_style($dir);
	}

	/**
	 * 按目录查找已安装的 styleid
	 */
	public static function lookup_style($dir) {
		if(!class_exists('DB') || $dir === '') {
			return 0;
		}
		$templateid = DB::result_first('SELECT templateid FROM '.DB::table('common_template').' WHERE directory=%s', ['./template/'.$dir]);
		if(!$templateid) {
			return 0;
		}
		$styleid = DB::result_first('SELECT styleid FROM '.DB::table('common_style').' WHERE templateid=%d ORDER BY styleid ASC LIMIT 1', [(int)$templateid]);
		return (int)$styleid;
	}
}
