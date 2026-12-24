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
 * 门户频道初始化
 */
class mode_data_portalcategory extends mode_data_handler {

	const FIELDS = [
		'upid', 'catname', 'allowcomment', 'displayorder', 'notinheritedarticle',
		'notinheritedblock', 'domain', 'url', 'uid', 'username', 'closed', 'shownav',
		'description', 'seotitle', 'keyword', 'primaltplname', 'articleprimaltplname',
		'disallowpublish', 'foldername', 'notshowarticlesummay', 'perpage', 'maxpages',
		'noantitheft', 'lastpublish',
	];

	const MATCH = ['catid', 'catname', 'upid'];

	public function type() {
		return 'portalcategory';
	}

	public function primary_key() {
		return 'catid';
	}

	public function find($operation) {
		if(!class_exists('DB')) {
			return [];
		}
		$where = $this->match_where($operation['match'] ?? [], self::MATCH, $args);
		if(!$where) {
			return [];
		}
		$row = DB::fetch_first('SELECT * FROM '.DB::table('portal_category').' WHERE '.implode(' AND ', $where).' ORDER BY catid ASC LIMIT 1', $args);
		return is_array($row) ? $row : [];
	}

	public function fetch($id) {
		$row = class_exists('DB') ? DB::fetch_first('SELECT * FROM '.DB::table('portal_category').' WHERE catid=%d', [(int)$id]) : [];
		return is_array($row) ? $row : [];
	}

	public function create($operation, $vars = []) {
		$defaults = [
			'upid' => 0,
			'catname' => '',
			'articles' => 0,
			'allowcomment' => 1,
			'displayorder' => 0,
			'notinheritedarticle' => 0,
			'notinheritedblock' => 0,
			'domain' => '',
			'url' => '',
			'uid' => $this->current_uid(),
			'username' => $this->current_username(),
			'dateline' => $this->now(),
			'closed' => 0,
			'shownav' => 0,
			'description' => '',
			'seotitle' => '',
			'keyword' => '',
			'primaltplname' => '',
			'articleprimaltplname' => '',
			'disallowpublish' => 0,
			'foldername' => '',
			'notshowarticlesummay' => '',
			'perpage' => 0,
			'maxpages' => 0,
			'noantitheft' => 0,
			'lastpublish' => 0,
		];
		$data = array_merge($defaults, $this->filter_attrs($operation['attrs'] ?? [], self::FIELDS));
		$catid = table_portal_category::t()->insert($data, true);
		if(!$catid) {
			return [];
		}
		return $this->fetch($catid);
	}

	public function update($id, $operation, $vars = []) {
		$data = $this->filter_attrs($operation['attrs'] ?? [], self::FIELDS);
		if(empty($data)) {
			return true;
		}
		return (bool)table_portal_category::t()->update((int)$id, $data);
	}

	public function restore($id, $row) {
		$data = $this->filter_attrs($row, self::FIELDS);
		if(empty($data)) {
			return true;
		}
		return (bool)table_portal_category::t()->update((int)$id, $data);
	}

	public function deactivate($id) {
		return (bool)table_portal_category::t()->update((int)$id, ['closed' => 1, 'shownav' => 0]);
	}

	public function delete($id) {
		return (bool)table_portal_category::t()->delete((int)$id);
	}

	public function var_map($row, $operation) {
		$catid = $this->id($row);
		$catname = $row['catname'] ?? ($operation['match']['catname'] ?? '');
		return $catid > 0 && $catname !== '' ? ['catid:'.$catname => $catid] : [];
	}
}
