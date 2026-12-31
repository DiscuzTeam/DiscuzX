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
 * 占位符替换
 *
 * 支持 {catid:资讯}、{fid:问答}、{groupid:2} 等，变量由 data 操作输出。
 */
class mode_placeholder {

	const PATTERN = '/\{([a-z][a-z0-9_]*):([^{}\s]+)\}/i';

	public static function replace($value, $vars, &$missing = []) {
		if(is_array($value)) {
			$result = [];
			foreach($value as $key => $item) {
				$result[$key] = self::replace($item, $vars, $missing);
			}
			return $result;
		}
		if(!is_string($value) || $value === '') {
			return $value;
		}
		return preg_replace_callback(self::PATTERN, function($matches) use ($vars, &$missing) {
			$key = strtolower($matches[1]).':'.$matches[2];
			if(is_array($vars) && array_key_exists($key, $vars)) {
				return (string)$vars[$key];
			}
			if(is_array($missing)) {
				$missing[$key] = $key;
			}
			return $matches[0];
		}, $value);
	}

	public static function contains($value) {
		if(is_array($value)) {
			foreach($value as $item) {
				if(self::contains($item)) {
					return true;
				}
			}
			return false;
		}
		return is_string($value) && preg_match(self::PATTERN, $value) === 1;
	}
}
