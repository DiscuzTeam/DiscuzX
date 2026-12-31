<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class table_common_member_profile_history extends discuz_table {
	public static function t() {
		static $_instance;
		if(!isset($_instance)) {
			$_instance = new self();
		}
		return $_instance;
	}

	public function __construct() {

		$this->_table = 'common_member_profile_history';
		$this->_pk = 'hid';

		parent::__construct();
	}

	public function fetch_all_by_uid($uid) {
		return DB::fetch_all('SELECT * FROM %t WHERE uid=%d ORDER BY dateline', [$this->_table, $uid], $this->_pk);
	}

	public function insert($data, $return_insert_id = false, $replace = false, $silent = false) {
		if(is_array($data) && !array_key_exists('fields', $data)) {
			$data['fields'] = '{}';
		}
		return parent::insert($data, $return_insert_id, $replace, $silent);
	}
}