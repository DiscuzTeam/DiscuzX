<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

if(!isfounder()) cpmsg('noaccess_isfounder', '', 'error');

require_once libfile('function/mode');

$operation = !empty($operation) ? $operation : 'list';

if($operation === 'export' && !empty($_GET['id'])) {
	$file = childfile('modes/export');
	if(file_exists($file)) {
		require_once $file;
		exit;
	}
}

cpheader();

shownav('style', 'menu_setting_modes');

$file = childfile('modes/'.$operation);
if(!file_exists($file)) {
	cpmsg('undefined_action');
}
require_once $file;
