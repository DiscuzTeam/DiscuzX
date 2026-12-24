<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}
if(!class_exists('mode_resource')) {
	require_once __DIR__.'/mode_resource.php';
}
if(!class_exists('mode_data_handler')) {
	require_once __DIR__.'/mode_data_handler.php';
}

/**
 * 数据初始化资源
 *
 * 一个 resource 对应一条 data 操作，按自然键幂等创建/更新。
 */
class mode_resource_data extends mode_resource {

	protected $handler;
	protected $operation;
	public $dataId = 0;
	public $created = false;
	public $row = [];

	public function __construct($handler, $operation, $mode = '') {
		$this->handler = $handler;
		$this->operation = is_array($operation) ? $operation : [];
		$type = $this->operation['type'] ?? 'unknown';
		$key = 'data:'.$type.':'.self::natural_key($this->operation['match'] ?? []);
		parent::__construct($key, 'data', null, $mode);
		$this->meta = [
			'type' => $type,
			'operation' => $this->operation,
			'data_id' => 0,
			'created' => false,
		];
	}

	public function capture(mode_store $store) {
		if(!$this->handler) {
			return $this->report()->error('data_handler_missing', 'No data handler is registered', ['key' => $this->key]);
		}
		$this->row = $this->handler->find($this->operation);
		$this->exists = !empty($this->row);
		$this->dataId = $this->exists ? $this->handler->id($this->row) : 0;
		$this->before = $this->exists ? $this->row : null;
		$this->sync_meta();
		return $this->report();
	}

	public function apply(mode_store $store) {
		if($this->exists) {
			$result = $this->handler->update($this->dataId, $this->operation);
			if($result === false) {
				return $this->report()->error('data_update_failed', 'Failed to update existing data', ['key' => $this->key]);
			}
			$row = $this->handler->fetch($this->dataId);
			$this->row = $row ?: $this->row;
		} else {
			$row = $this->handler->create($this->operation);
			if(empty($row) || $this->handler->id($row) <= 0) {
				return $this->report()->error('data_create_failed', 'Failed to create data', ['key' => $this->key]);
			}
			$this->row = $row;
			$this->dataId = $this->handler->id($row);
			$this->created = true;
		}
		$this->after = $this->row;
		$this->applied = true;
		$this->sync_meta();
		return $this->report();
	}

	public function revert(mode_store $store) {
		if($this->created && $this->dataId > 0) {
			// 回退不删除模式创建的数据：停用/隐藏，保留其下已有内容
			$deactivated = $this->handler->deactivate($this->dataId);
			if($deactivated === false) {
				$this->report()->warning('data_deactivate_unsupported', 'Created data was kept intact because the handler cannot deactivate it', [
					'key' => $this->key,
					'id' => $this->dataId,
				]);
			}
		} elseif($this->before && $this->dataId > 0) {
			$this->handler->restore($this->dataId, $this->before);
		}
		$this->applied = false;
		return $this->report();
	}

	public function verify(mode_store $store) {
		if($this->dataId <= 0) {
			return $this->fail_verify('verify_data_missing', 'Data was not created', ['key' => $this->key]);
		}
		$row = $this->handler->fetch($this->dataId);
		if(empty($row)) {
			return $this->fail_verify('verify_data_missing', 'Data no longer exists', ['key' => $this->key, 'id' => $this->dataId]);
		}
		foreach((array)($this->operation['attrs'] ?? []) as $field => $expected) {
			if(array_key_exists($field, $row) && !$this->values_equal($expected, $row[$field])) {
				return $this->fail_verify('verify_data_mismatch', 'Data field does not match the applied value', [
					'key' => $this->key,
					'field' => $field,
					'expected' => $expected,
					'actual' => $row[$field],
				]);
			}
		}
		foreach((array)($this->operation['field'] ?? []) as $field => $expected) {
			if(isset($row['_field'][$field]) && !$this->values_equal($expected, $row['_field'][$field])) {
				return $this->fail_verify('verify_data_mismatch', 'Data field does not match the applied value', [
					'key' => $this->key,
					'field' => '_field.'.$field,
					'expected' => $expected,
					'actual' => $row['_field'][$field],
				]);
			}
		}
		return $this->pass_verify('Data verified');
	}

	public function vars() {
		$row = $this->row ?: $this->after;
		return $row ? $this->handler->var_map($row, $this->operation) : [];
	}

	protected function sync_meta() {
		$this->meta['type'] = $this->operation['type'] ?? 'unknown';
		$this->meta['operation'] = $this->operation;
		$this->meta['data_id'] = $this->dataId;
		$this->meta['created'] = $this->created;
	}

	protected static function natural_key($match) {
		if(!is_array($match)) {
			return '';
		}
		ksort($match);
		$parts = [];
		foreach($match as $key => $value) {
			$parts[] = $key.'='.(is_scalar($value) ? $value : '');
		}
		return implode('&', $parts);
	}
}
