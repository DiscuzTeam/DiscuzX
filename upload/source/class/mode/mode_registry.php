<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_report')) {
	require_once __DIR__.'/mode_report.php';
}
if(!class_exists('mode_manifest')) {
	require_once __DIR__.'/mode_manifest.php';
}

/**
 * 模式注册表
 *
 * 扫描 mode/<id>/mode.json，解析并汇总结果；按目录签名缓存，减少重复解析。
 * 不依赖 Discuz 运行时，可在 CLI 自检脚本中独立使用。
 */
class mode_registry {

	protected static $items = [];
	protected static $signature = [];

	public static function root($root = null) {
		if($root !== null && $root !== '') {
			return rtrim(str_replace('\\', '/', $root), '/').'/';
		}
		$base = defined('DISCUZ_ROOT') ? DISCUZ_ROOT : dirname(__FILE__, 4).'/';
		return rtrim(str_replace('\\', '/', $base), '/').'/mode/';
	}

	/**
	 * 扫描模式目录，返回按 id 排序的列表
	 *
	 * 每项结构：
	 * id, dir, path, file, mtime, manifest, errors, warnings, valid
	 */
	public static function scan($root = null) {
		$root = self::root($root);
		$items = [];
		$handle = @opendir($root);
		if(!$handle) {
			return $items;
		}
		while(($entry = readdir($handle)) !== false) {
			if($entry === '' || $entry[0] === '.' || $entry[0] === '_') {
				continue;
			}
			$path = $root.$entry;
			if(!is_dir($path)) {
				continue;
			}
			$file = $path.'/mode.json';
			$item = [
				'id' => $entry,
				'dir' => $entry,
				'path' => $path,
				'file' => $file,
				'mtime' => 0,
				'manifest' => null,
				'errors' => [],
				'warnings' => [],
				'valid' => false,
			];
			if(!is_file($file)) {
				$item['errors'][] = [
					'code' => 'manifest_not_found',
					'message' => 'mode.json is missing in mode directory',
					'context' => ['file' => $file],
				];
			} else {
				$item['mtime'] = (int)filemtime($file);
				$report = mode_manifest::parse_file($file, $entry);
				$item['manifest'] = $report->data;
				$item['errors'] = $report->errors;
				$item['warnings'] = $report->warnings;
				$item['valid'] = $report->ok();
			}
			$items[$entry] = $item;
		}
		closedir($handle);
		ksort($items);
		return $items;
	}

	/**
	 * 读取注册表
	 *
	 * @param string|null $root 模式根目录
	 * @param bool $useCache 是否使用 data/sysdata 缓存
	 * @return array
	 */
	public static function load($root = null, $useCache = true) {
		$root = self::root($root);
		$signature = self::signature($root);
		if(isset(self::$items[$root]) && isset(self::$signature[$root]) && self::$signature[$root] === $signature) {
			return self::$items[$root];
		}
		if($useCache) {
			$cache = self::read_cache($root, $signature);
			if($cache !== null) {
				self::$items[$root] = $cache;
				self::$signature[$root] = $signature;
				return $cache;
			}
		}
		$items = self::scan($root);
		if($useCache) {
			self::write_cache($root, $signature, $items);
		}
		self::$items[$root] = $items;
		self::$signature[$root] = $signature;
		return $items;
	}

	public static function get($id, $root = null) {
		$items = self::all($root);
		return isset($items[$id]) ? $items[$id] : null;
	}

	public static function exists($id, $root = null) {
		return self::get($id, $root) !== null;
	}

	public static function all($root = null, $force = false) {
		$root = self::root($root);
		if($force) {
			unset(self::$items[$root], self::$signature[$root]);
		}
		return self::load($root, true);
	}

	public static function clear($root = null) {
		if($root === null) {
			self::$items = [];
			self::$signature = [];
			return;
		}
		$root = self::root($root);
		unset(self::$items[$root], self::$signature[$root]);
	}

	/**
	 * 目录签名：新增/删除/修改 mode.json 时变化
	 */
	public static function signature($root = null) {
		$root = self::root($root);
		$parts = [$root];
		$dirs = [];
		$handle = @opendir($root);
		if($handle) {
			while(($entry = readdir($handle)) !== false) {
				if($entry === '' || $entry[0] === '.' || $entry[0] === '_') {
					continue;
				}
				if(is_dir($root.$entry)) {
					$dirs[] = $entry;
				}
			}
			closedir($handle);
		}
		sort($dirs, SORT_STRING);
		foreach($dirs as $entry) {
			$file = $root.$entry.'/mode.json';
			if(is_file($file)) {
				$parts[] = $entry.'|'.(int)filemtime($file).'|'.(int)filesize($file);
			} else {
				$parts[] = $entry.'|-';
			}
		}
		return md5(implode("\n", $parts));
	}

	public static function cache_file($root = null) {
		$root = self::root($root);
		$base = dirname(rtrim($root, '/'));
		return $base.'/data/sysdata/cache_mode_registry.php';
	}

	protected static function read_cache($root, $signature) {
		$file = self::cache_file($root);
		if(!is_file($file)) {
			return null;
		}
		$cache = @include $file;
		if(!is_array($cache) || empty($cache['signature']) || $cache['signature'] !== $signature || !isset($cache['items']) || !is_array($cache['items'])) {
			return null;
		}
		return $cache['items'];
	}

	protected static function write_cache($root, $signature, $items) {
		$file = self::cache_file($root);
		$dir = dirname($file);
		if(!is_dir($dir) || !is_writable($dir)) {
			return false;
		}
		$content = "<?php\n\n// mode registry cache, generated at ".date('Y-m-d H:i:s')."\n\nreturn ".var_export([
			'signature' => $signature,
			'dateline' => time(),
			'items' => $items,
		], true).";\n";
		return @file_put_contents($file, $content, LOCK_EX) !== false;
	}

	public static function flush_cache($root = null) {
		$file = self::cache_file($root);
		return is_file($file) ? @unlink($file) : true;
	}
}
