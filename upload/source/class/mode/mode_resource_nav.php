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
 * 导航资源
 *
 * 支持两种定位方式：
 * - 已有导航：selector 为 id
 * - 模式创建/更新：selector 为稳定 key，落库时 identifier = mode_<key>
 */
class mode_resource_nav extends mode_resource {

	const FIELDS = [
		'parentid', 'name', 'title', 'url', 'identifier', 'target', 'type', 'available',
		'displayorder', 'highlight', 'level', 'subtype', 'subcols', 'icon', 'subname',
		'suburl', 'navtype', 'logo',
	];

	public $selector = [];
	public $changes = [];
	public $data = [];
	public $navId = 0;
	public $created = false;
	public $row = [];
	protected $appliedFields = [];

	public function __construct($selector, $changes = [], $mode = '', $data = [], $resourceKey = '') {
		$key = $resourceKey !== '' ? $resourceKey : (isset($selector['key']) ? 'nav:key:'.$selector['key'] : 'nav:'.(int)($selector['id'] ?? 0));
		parent::__construct($key, 'nav', null, $mode);
		$this->selector = is_array($selector) ? $selector : [];
		$this->changes = is_array($changes) ? $changes : [];
		$this->data = is_array($data) ? $data : [];
		$this->sync_meta();
	}

	public function merge(mode_resource_nav $other) {
		$this->changes = array_merge($this->changes, $other->changes);
		$this->data = array_merge($this->data, $other->data);
		$this->sync_meta();
		return $this;
	}

	public function capture(mode_store $store) {
		$hasSelector = false;
		foreach(['id', 'key', 'identifier', 'url', 'channel', 'plugin'] as $field) {
			if(isset($this->selector[$field])) {
				$hasSelector = true;
				break;
			}
		}
		if(!$hasSelector) {
			return $this->report()->error('nav_selector_invalid', 'Nav resource requires a selector');
		}
		$rows = $store->find_navs($this->selector);
		if(count($rows) > 1) {
			$this->report()->warning('nav_multiple_matches', 'Nav selector matched multiple rows; the first one is used', ['key' => $this->key, 'count' => count($rows)]);
		}
		$row = $rows ? reset($rows) : [];
		$this->row = is_array($row) ? $row : [];
		$this->exists = !empty($this->row);
		$this->before = $this->exists ? $this->row : null;
		$this->navId = $this->exists ? (int)$this->row['id'] : 0;
		$this->sync_meta();
		return $this->report();
	}

	public function apply(mode_store $store) {
		$fields = $this->fields($store);
		if($this->exists) {
			if(!empty($fields)) {
				$store->update_nav($this->navId, $fields);
			}
			$this->after = array_merge($this->row, $fields);
		} else {
			if(empty($this->data)) {
				return $this->report()->error('nav_not_found', 'Nav target does not exist and no upsert data was provided', ['key' => $this->key]);
			}
			$this->navId = (int)$store->insert_nav($fields);
			if($this->navId <= 0) {
				return $this->report()->error('nav_insert_failed', 'Failed to create navigation entry', ['key' => $this->key]);
			}
			$this->created = true;
			$this->after = array_merge($fields, ['id' => $this->navId]);
		}
		$this->appliedFields = $fields;
		$this->applied = true;
		$this->sync_meta();
		return $this->report();
	}

	public function revert(mode_store $store) {
		if($this->created && $this->navId > 0) {
			$store->delete_nav($this->navId);
		} elseif($this->before && !empty($this->before['id'])) {
			$restore = $this->before;
			unset($restore['id']);
			$store->update_nav($this->navId, $restore);
		}
		$this->applied = false;
		return $this->report();
	}

	public function verify(mode_store $store) {
		if($this->navId <= 0) {
			return $this->fail_verify('verify_nav_missing', 'Navigation entry was not created', ['key' => $this->key]);
		}
		$row = $store->get_nav($this->navId);
		if(empty($row)) {
			return $this->fail_verify('verify_nav_missing', 'Navigation entry no longer exists', ['key' => $this->key, 'nav_id' => $this->navId]);
		}
		foreach($this->appliedFields as $field => $expected) {
			if(!array_key_exists($field, $row) || !$this->values_equal($expected, $row[$field])) {
				return $this->fail_verify('verify_nav_mismatch', 'Navigation field does not match the applied value', [
					'key' => $this->key,
					'field' => $field,
					'expected' => $expected,
					'actual' => $row[$field] ?? null,
				]);
			}
		}
		return $this->pass_verify('Navigation verified');
	}

	protected function fields(mode_store $store) {
		$fields = array_merge($this->data, $this->changes);
		unset($fields['key']);
		if(isset($this->selector['key']) && empty($fields['identifier'])) {
			$fields['identifier'] = $store->nav_key_identifier($this->selector['key']);
		}
		$result = [];
		foreach(self::FIELDS as $field) {
			if(array_key_exists($field, $fields)) {
				$result[$field] = $fields[$field];
			}
		}
		return $result;
	}

	protected function sync_meta() {
		$this->meta = [
			'selector' => $this->selector,
			'changes' => $this->changes,
			'data' => $this->data,
			'nav_id' => $this->navId,
			'created' => $this->created,
		];
	}
}
