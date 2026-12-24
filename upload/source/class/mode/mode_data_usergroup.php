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
 * 用户组字段更新
 *
 * 只更新 common_usergroup_field，不创建/删除用户组。
 */
class mode_data_usergroup extends mode_data_handler {

	const MATCH = ['groupid'];

	const FIELDS = [
		'allowblog', 'allowdoing', 'allowshare', 'allowalbum', 'allowupload', 'allowcss',
		'maxspacesize', 'maxfriendnum', 'allowpoke', 'allowfeed', 'allowcomment',
		'allowpostarticle', 'allowpostarticlemod', 'allowdownlocalimg',
		'allowdownremoteimg', 'allowspacediyhtml', 'allowspacediybbcode',
	];

	public function type() {
		return 'usergroup';
	}

	public function primary_key() {
		return 'groupid';
	}

	public function find($operation) {
		if(!class_exists('DB')) {
			return [];
		}
		$where = $this->match_where($operation['match'] ?? [], self::MATCH, $args);
		if(!$where) {
			return [];
		}
		$row = DB::fetch_first('SELECT * FROM '.DB::table('usergroup_field').' WHERE '.implode(' AND ', $where).' LIMIT 1', $args);
		return is_array($row) ? $row : [];
	}

	public function fetch($id) {
		$row = class_exists('DB') ? DB::fetch_first('SELECT * FROM '.DB::table('usergroup_field').' WHERE groupid=%d', [(int)$id]) : [];
		return is_array($row) ? $row : [];
	}

	public function create($operation, $vars = []) {
		return [];
	}

	public function update($id, $operation, $vars = []) {
		$data = $this->filter_attrs($operation['attrs'] ?? [], self::FIELDS);
		if(empty($data)) {
			return true;
		}
		return (bool)table_common_usergroup_field::t()->update((int)$id, $data);
	}

	public function restore($id, $row) {
		$data = $this->filter_attrs($row, self::FIELDS);
		if(empty($data)) {
			return true;
		}
		return (bool)table_common_usergroup_field::t()->update((int)$id, $data);
	}

	public function delete($id) {
		return false;
	}

	public function var_map($row, $operation) {
		$groupid = $this->id($row);
		return $groupid > 0 ? ['groupid:'.$groupid => $groupid] : [];
	}
}
