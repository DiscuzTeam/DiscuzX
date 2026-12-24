<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') && !defined('MODE_STANDALONE')) {
	exit('Access Denied');
}

/**
 * 数据初始化处理器
 *
 * 每个 handler 对应一种 data.type，负责按自然键查找、创建、更新、还原与删除。
 * find/update/restore 返回的行必须包含 primary_key()。
 */
abstract class mode_data_handler {

	abstract public function type();

	abstract public function primary_key();

	/**
	 * @param array $operation ['type','match','attrs','field']
	 * @return array 行数据或空数组
	 */
	abstract public function find($operation);

	/**
	 * @return array 创建后的行数据（含主键）
	 */
	abstract public function create($operation, $vars = []);

	/**
	 * @return bool
	 */
	abstract public function update($id, $operation, $vars = []);

	/**
	 * 回退已存在的行到快照状态
	 */
	abstract public function restore($id, $row);

	/**
	 * 停用/隐藏模式创建的数据
	 *
	 * 回退时默认调用此方法，不删除数据，避免丢失用户内容。
	 */
	public function deactivate($id) {
		return false;
	}

	/**
	 * 删除模式创建的数据
	 *
	 * 仅供显式的“彻底移除”流程使用，回退流程不会调用。
	 */
	abstract public function delete($id);

	/**
	 * @return array 行数据或空数组
	 */
	abstract public function fetch($id);

	/**
	 * 生成占位符变量：catid:资讯 => 5
	 */
	public function var_map($row, $operation) {
		return [];
	}

	public function id($row) {
		$key = $this->primary_key();
		return is_array($row) && isset($row[$key]) ? (int)$row[$key] : 0;
	}

	protected function filter_attrs($attrs, $allow) {
		$data = [];
		foreach($allow as $field) {
			if(is_array($attrs) && array_key_exists($field, $attrs)) {
				$data[$field] = $attrs[$field];
			}
		}
		return $data;
	}

	protected function match_where($match, $allow, &$args) {
		$where = [];
		$args = [];
		foreach($allow as $field) {
			if(is_array($match) && array_key_exists($field, $match)) {
				$where[] = $field.'=%s';
				$args[] = $match[$field];
			}
		}
		return $where;
	}

	protected function now() {
		return defined('TIMESTAMP') ? TIMESTAMP : time();
	}

	protected function current_uid() {
		return function_exists('getglobal') ? (int)getglobal('uid') : 0;
	}

	protected function current_username() {
		return function_exists('getglobal') ? (string)getglobal('username') : '';
	}
}
