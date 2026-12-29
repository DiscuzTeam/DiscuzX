<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

$_GET['diy'] = 'yes';

// Loaded in an iframe: only a path on this site is allowed, never javascript: or another host
$url = is_string($_GET['url'] ?? null) ? $_GET['url'] : '';
if(!preg_match('#^/(?![/\\\\])[^\s\x00-\x1f\\\\]*$#D', $url)) {
	showmessage('undefined_action');
}
$url = dhtmlspecialchars($url);

if(empty($_G['group']['allowdiy'])) {
	showmessage('group_nopermission', NULL, ['grouptitle' => $_G['group']['grouptitle']], ['login' => 1]);
}

include template('diy:portal/mobile_diy');
