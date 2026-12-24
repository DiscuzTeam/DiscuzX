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
 * 版块 / 分区初始化
 *
 * attrs 写 forum 表，field 写 forum_forumfield 表。
 */
class mode_data_forum extends mode_data_handler {

	const MATCH = ['fid', 'name', 'fup', 'type'];

	const FORUM_FIELDS = [
		'fup', 'type', 'name', 'status', 'displayorder', 'styleid', 'allowsmilies',
		'allowhtml', 'allowbbcode', 'allowimgcode', 'allowmediacode', 'allowanonymous',
		'allowpostspecial', 'allowspecialonly', 'allowappend', 'alloweditrules',
		'allowfeed', 'allowside', 'recyclebin', 'modnewposts', 'jammer',
		'disablewatermark', 'disablethumb', 'allowglobalstick', 'inheritedmod',
		'autoclose', 'forumcolumns', 'catforumcolumns', 'threadcaches', 'alloweditpost',
		'simple', 'editormode',
	];

	const FIELD_FIELDS = [
		'description', 'rules', 'password', 'icon', 'redirect', 'attachextensions',
		'creditspolicy', 'viewperm', 'postperm', 'replyperm', 'getattachperm',
		'postattachperm', 'postimageperm', 'threadtypes', 'keywords',
	];

	public function type() {
		return 'forum';
	}

	public function primary_key() {
		return 'fid';
	}

	public function find($operation) {
		if(!class_exists('DB')) {
			return [];
		}
		$where = $this->match_where($operation['match'] ?? [], self::MATCH, $args);
		if(!$where) {
			return [];
		}
		$row = DB::fetch_first('SELECT * FROM '.DB::table('forum_forum').' WHERE '.implode(' AND ', $where).' ORDER BY fid ASC LIMIT 1', $args);
		if(!is_array($row) || empty($row['fid'])) {
			return [];
		}
		$field = DB::fetch_first('SELECT * FROM '.DB::table('forum_forumfield').' WHERE fid=%d', [(int)$row['fid']]);
		if(is_array($field)) {
			$row['_field'] = $field;
		}
		return $row;
	}

	public function fetch($id) {
		if(!class_exists('DB')) {
			return [];
		}
		$row = DB::fetch_first('SELECT * FROM '.DB::table('forum_forum').' WHERE fid=%d', [(int)$id]);
		if(!is_array($row) || empty($row['fid'])) {
			return [];
		}
		$field = DB::fetch_first('SELECT * FROM '.DB::table('forum_forumfield').' WHERE fid=%d', [(int)$id]);
		if(is_array($field)) {
			$row['_field'] = $field;
		}
		return $row;
	}

	public function create($operation, $vars = []) {
		$defaults = [
			'fup' => 0,
			'type' => 'forum',
			'name' => '',
			'status' => 1,
			'displayorder' => 0,
			'allowsmilies' => 1,
			'allowbbcode' => 1,
			'allowimgcode' => 1,
			'allowmediacode' => 1,
			'allowanonymous' => 0,
			'allowfeed' => 1,
			'allowside' => 0,
			'recyclebin' => 0,
			'modnewposts' => 0,
			'jammer' => 0,
			'inheritedmod' => 0,
			'autoclose' => 0,
			'forumcolumns' => 0,
			'catforumcolumns' => 0,
			'threadcaches' => 0,
			'alloweditpost' => 1,
			'simple' => 0,
			'styleid' => 0,
		];
		$data = array_merge($defaults, $this->filter_attrs($operation['attrs'] ?? [], self::FORUM_FIELDS));
		$fid = table_forum_forum::t()->insert($data, true);
		if(!$fid) {
			return [];
		}
		$field = ['fid' => $fid] + $this->filter_attrs($operation['field'] ?? [], self::FIELD_FIELDS);
		table_forum_forumfield::t()->insert($field);
		return $this->fetch($fid);
	}

	public function update($id, $operation, $vars = []) {
		$id = (int)$id;
		$data = $this->filter_attrs($operation['attrs'] ?? [], self::FORUM_FIELDS);
		if(!empty($data)) {
			table_forum_forum::t()->update($id, $data);
		}
		$field = $this->filter_attrs($operation['field'] ?? [], self::FIELD_FIELDS);
		if(!empty($field)) {
			$exists = table_forum_forumfield::t()->fetch($id);
			if($exists) {
				table_forum_forumfield::t()->update($id, $field);
			} else {
				table_forum_forumfield::t()->insert(['fid' => $id] + $field);
			}
		}
		return true;
	}

	public function restore($id, $row) {
		$id = (int)$id;
		$data = $this->filter_attrs($row, self::FORUM_FIELDS);
		if(!empty($data)) {
			table_forum_forum::t()->update($id, $data);
		}
		if(!empty($row['_field']) && is_array($row['_field'])) {
			$field = $this->filter_attrs($row['_field'], self::FIELD_FIELDS);
			if(!empty($field)) {
				table_forum_forumfield::t()->update($id, $field);
			}
		}
		return true;
	}

	public function deactivate($id) {
		return (bool)table_forum_forum::t()->update((int)$id, ['status' => 0, 'displayorder' => 0]);
	}

	public function delete($id) {
		$id = (int)$id;
		table_forum_forumfield::t()->delete($id);
		return (bool)table_forum_forum::t()->delete($id);
	}

	public function var_map($row, $operation) {
		$fid = $this->id($row);
		$name = $row['name'] ?? ($operation['match']['name'] ?? '');
		return $fid > 0 && $name !== '' ? ['fid:'.$name => $fid] : [];
	}
}
