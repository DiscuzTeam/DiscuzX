<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_report')) {
	require_once __DIR__.'/mode_report.php';
}

/**
 * 资源存储抽象
 *
 * 资源适配器只依赖本接口，便于在 CLI / 单元测试中使用内存实现。
 */
abstract class mode_store {

	abstract public function get_setting($key);

	abstract public function set_setting($key, $value);

	abstract public function delete_setting($key);

	abstract public function get_nav($id);

	/**
	 * @param array $selector 支持 id / key / identifier(+type) / url / channel / plugin
	 * @return array 以 id 为键的导航行
	 */
	abstract public function find_navs($selector);

	abstract public function insert_nav($data);

	abstract public function insert_nav_with_id($id, $data);

	abstract public function update_nav($id, $data);

	abstract public function delete_nav($id);

	/**
	 * @return array 以 id 为键的导航全量快照
	 */
	abstract public function all_navs();

	public function nav_key_identifier($key) {
		return 'mode_'.$key;
	}

	public static function decode($raw) {
		if($raw === null) {
			return null;
		}
		if(is_array($raw)) {
			return $raw;
		}
		if(!is_string($raw) || $raw === '') {
			return $raw;
		}
		$value = @unserialize($raw, ['allowed_classes' => false]);
		if($value === false && $raw !== 'b:0;') {
			return $raw;
		}
		return $value;
	}

	public static function values_equal($expected, $actual) {
		if(is_array($expected) || is_array($actual)) {
			if(!is_array($expected) || !is_array($actual)) {
				return false;
			}
			if(count($expected) !== count($actual)) {
				return false;
			}
			foreach($expected as $key => $value) {
				if(!array_key_exists($key, $actual)) {
					return false;
				}
				if(!self::values_equal($value, $actual[$key])) {
					return false;
				}
			}
			return true;
		}
		if($expected === null || $actual === null) {
			return $expected === $actual;
		}
		return (string)$expected === (string)$actual;
	}
}

/**
 * 基于 Discuz 数据表的存储实现
 */
class mode_store_db extends mode_store {

	public function get_setting($key) {
		$row = DB::fetch_first('SELECT svalue FROM '.DB::table('common_setting').' WHERE skey=%s', [$key]);
		if(!$row || !array_key_exists('svalue', $row)) {
			return null;
		}
		return self::decode($row['svalue']);
	}

	public function set_setting($key, $value) {
		return table_common_setting::t()->update_setting($key, $value);
	}

	public function delete_setting($key) {
		return DB::delete('common_setting', ['skey' => $key]);
	}

	public function get_nav($id) {
		$id = (int)$id;
		if($id <= 0) {
			return [];
		}
		$row = table_common_nav::t()->fetch($id);
		return is_array($row) ? $row : [];
	}

	public function find_navs($selector) {
		if(!is_array($selector)) {
			return [];
		}
		$where = [];
		$args = [];
		if(isset($selector['id'])) {
			$row = $this->get_nav($selector['id']);
			return $row ? [$row['id'] => $row] : [];
		} elseif(isset($selector['key'])) {
			$where[] = 'identifier=%s';
			$args[] = $this->nav_key_identifier($selector['key']);
		} elseif(isset($selector['channel'])) {
			$where[] = 'type=%d';
			$args[] = 4;
			$where[] = 'identifier=%s';
			$args[] = (string)$selector['channel'];
		} elseif(isset($selector['plugin'])) {
			$where[] = 'type=%d';
			$args[] = 3;
			$where[] = 'identifier=%s';
			$args[] = (string)$selector['plugin'];
		} elseif(isset($selector['identifier'])) {
			$where[] = 'identifier=%s';
			$args[] = (string)$selector['identifier'];
			if(isset($selector['type'])) {
				$where[] = 'type=%d';
				$args[] = (int)$selector['type'];
			}
		} elseif(isset($selector['url'])) {
			$where[] = 'url=%s';
			$args[] = (string)$selector['url'];
		} else {
			return [];
		}
		$sql = 'SELECT * FROM '.DB::table('common_nav').' WHERE '.implode(' AND ', $where).' ORDER BY id';
		$rows = DB::fetch_all($sql, $args);
		$data = [];
		foreach((array)$rows as $row) {
			$data[(int)$row['id']] = $row;
		}
		return $data;
	}

	public function insert_nav($data) {
		$data = $this->normalize_nav_row($data);
		return table_common_nav::t()->insert($data, true);
	}

	public function insert_nav_with_id($id, $data) {
		$id = (int)$id;
		if($id <= 0) {
			return false;
		}
		$data = $this->normalize_nav_row($data, true);
		$data['id'] = $id;
		return table_common_nav::t()->insert($data, true);
	}

	public function update_nav($id, $data) {
		$id = (int)$id;
		if($id <= 0) {
			return false;
		}
		$data = $this->normalize_nav_row($data, false);
		if(empty($data)) {
			return true;
		}
		return table_common_nav::t()->update($id, $data);
	}

	public function all_navs() {
		$rows = DB::fetch_all('SELECT * FROM '.DB::table('common_nav').' ORDER BY id');
		$data = [];
		foreach((array)$rows as $row) {
			$data[(int)$row['id']] = $row;
		}
		return $data;
	}

	public function delete_nav($id) {
		$id = (int)$id;
		if($id <= 0) {
			return false;
		}
		return table_common_nav::t()->delete($id);
	}

	protected function normalize_nav_row($data, $withDefaults = true) {
		$allow = [
			'parentid', 'name', 'title', 'url', 'identifier', 'target', 'type', 'available',
			'displayorder', 'highlight', 'level', 'subtype', 'subcols', 'icon', 'subname',
			'suburl', 'navtype', 'logo',
		];
		$row = [];
		foreach($allow as $field) {
			if(array_key_exists($field, $data)) {
				$row[$field] = $data[$field];
			}
		}
		if($withDefaults) {
			$defaults = [
				'parentid' => 0, 'name' => '', 'title' => '', 'url' => '', 'identifier' => '',
				'target' => 0, 'type' => 1, 'available' => 1, 'displayorder' => 0,
				'highlight' => 0, 'level' => 0, 'subtype' => 0, 'subcols' => 0,
				'icon' => '', 'subname' => '', 'suburl' => '', 'navtype' => 0, 'logo' => '',
			];
			$row += $defaults;
		}
		return $row;
	}
}
