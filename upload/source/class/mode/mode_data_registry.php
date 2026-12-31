<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}
if(!class_exists('mode_data_handler')) {
	require_once __DIR__.'/mode_data_handler.php';
}

/**
 * 数据初始化处理器注册表
 */
class mode_data_registry {

	protected $handlers = [];

	public function __construct($handlers = null) {
		if($handlers === null) {
			$this->register_defaults();
		} elseif(is_array($handlers)) {
			foreach($handlers as $type => $handler) {
				$this->register($type, $handler);
			}
		}
	}

	public function register($type, $handler) {
		if(!$handler instanceof mode_data_handler) {
			return false;
		}
		if($type === '') {
			$type = $handler->type();
		}
		$this->handlers[$type] = $handler;
		return true;
	}

	public function handler($type) {
		return isset($this->handlers[$type]) ? $this->handlers[$type] : null;
	}

	public function types() {
		return array_keys($this->handlers);
	}

	protected function register_defaults() {
		foreach(['portalcategory', 'forum', 'usergroup'] as $type) {
			$class = 'mode_data_'.$type;
			$file = __DIR__.'/mode_data_'.$type.'.php';
			if(!class_exists($class) && is_file($file)) {
				require_once $file;
			}
			if(class_exists($class)) {
				$this->register($type, new $class());
			}
		}
	}
}
