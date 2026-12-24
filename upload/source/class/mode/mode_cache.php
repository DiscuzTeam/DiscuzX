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
 * 模式应用/回退后的缓存收尾
 */
class mode_cache {

	public static function flush($options = []) {
		$root = !empty($options['root']) ? rtrim(str_replace('\\', '/', $options['root']), '/').'/' : (defined('DISCUZ_ROOT') ? rtrim(str_replace('\\', '/', DISCUZ_ROOT), '/').'/' : '');
		$removed = [];
		$errors = [];

		if($root !== '') {
			$files = [];
			$files[] = $root.'data/sysdata/cache_domain.php';
			foreach((array)glob($root.'data/template/*.php') as $file) {
				$files[] = $file;
			}
			foreach((array)glob($root.'data/cache/style_*') as $file) {
				$files[] = $file;
			}
			foreach($files as $file) {
				if(is_file($file)) {
					if(@unlink($file)) {
						$removed[] = $file;
					} else {
						$errors[] = $file;
					}
				}
			}
		}

		$updated = false;
		if(!array_key_exists('updatecache', $options) || $options['updatecache'] !== false) {
			if(function_exists('updatecache')) {
				updatecache(['setting', 'styles', 'diytemplatename', 'portalcategory', 'usergroups']);
				$updated = true;
			}
		}

		return [
			'removed' => $removed,
			'errors' => $errors,
			'updated' => $updated,
			'root' => $root,
		];
	}
}
