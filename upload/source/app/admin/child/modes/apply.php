<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

if(!submitcheck('modesubmit')) {
	cpmsg('undefined_action');
}

$id = !empty($_GET['id']) ? preg_replace('/[^a-z0-9_]/i', '', $_GET['id']) : '';
$item = $id !== '' ? mode_registry_get($id) : null;
if(!$item || empty($item['valid'])) {
	cpmsg('modes_not_found', 'action=modes', 'error');
}
$manifest = $item['manifest'];
$skin = $manifest['skin'] ?? null;

$state = mode_state_instance();
$active = $state->status()['active_mode'];
if(!empty($active['mode']) && $active['mode'] !== $id) {
	$reverted = $state->revert_last();
	if(!$reverted['report']->ok()) {
		cpmsg('modes_switch_revert_failed', 'action=modes', 'error');
	}
}

$options = [
	'mode_dir' => $item['path'],
	'cache_flush' => true,
];
if(is_array($skin) && !empty($skin['optional'])) {
	$options['skin'] = ['install' => !empty($_POST['installskin'])];
}

$result = $state->apply($manifest, $options);
if(!$result['report']->ok()) {
	$reason = !empty($result['report']->errors[0]['code']) ? $result['report']->errors[0]['code'] : '';
	$translated = $reason !== '' ? cplang('modes_code_'.$reason, false) : '';
	if($translated !== '') {
		$reason = $translated;
	}
	cpmsg('modes_apply_failed', 'action=modes', 'error', ['reason' => $reason]);
}

cpmsg('modes_apply_succeed', 'action=modes', 'succeed');
