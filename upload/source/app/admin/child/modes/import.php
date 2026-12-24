<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

require_once childfile('modes/ui');

shownav('style', 'menu_setting_modes');
showsubmenu('menu_setting_modes', [
	['modes_list', 'modes', 0],
	['modes_import', 'modes&operation=import', 1],
]);

if(!submitcheck('importsubmit')) {
	modes_ui::styles();

	echo '<div class="mode-ui">';
	echo '<div class="mode-ui-hero">';
	echo '<div class="mode-ui-hero-main">';
	echo '<div class="mode-ui-sub">'.modes_ui::back_link(ADMINSCRIPT.'?action=modes').'</div>';
	echo '<h2>'.cplang('modes_import').'</h2>';
	echo '<p>'.cplang('modes_import_tips').'</p>';
	echo '</div></div>';

	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_import').'</div>';
	echo '<div class="mode-ui-panel-body">';
	showformheader('modes&operation=import', 'enctype');
	echo '<div class="mode-ui-form" style="flex-direction:column;align-items:flex-start;gap:12px;">';
	echo '<input type="file" name="modefile" size="30" />';
	echo '<label><input class="checkbox" type="checkbox" name="overwrite" value="1" /> '.cplang('modes_import_overwrite').'</label>';
	echo modes_ui::button(cplang('modes_import'), '', 'primary', 'name="importsubmit" value="1"');
	echo '</div>';
	showformfooter();
	echo '</div></div>';
	echo '</div>';
} else {
	if(empty($_FILES['modefile']['tmp_name']) || !is_uploaded_file($_FILES['modefile']['tmp_name'])) {
		cpmsg('modes_import_nofile', 'action=modes&operation=import', 'error');
	}
	if(!class_exists('ZipArchive')) {
		cpmsg('modes_import_nozip', 'action=modes&operation=import', 'error');
	}
	$zip = new ZipArchive();
	if($zip->open($_FILES['modefile']['tmp_name']) !== true) {
		cpmsg('modes_import_badzip', 'action=modes&operation=import', 'error');
	}
	$root = DISCUZ_ROOT.'./mode/';
	$entries = [];
	for($i = 0; $i < $zip->numFiles; $i++) {
		$name = $zip->getNameIndex($i);
		if($name === false || $name === '' || str_contains($name, '..') || str_starts_with($name, '/') || str_contains($name, '\\')) {
			cpmsg('modes_import_badentry', 'action=modes&operation=import', 'error');
		}
		$entries[] = $name;
	}
	$manifestEntry = '';
	foreach($entries as $name) {
		if(substr($name, -9) === 'mode.json') {
			$manifestEntry = $name;
			break;
		}
	}
	if($manifestEntry === '') {
		cpmsg('modes_import_nomanifest', 'action=modes&operation=import', 'error');
	}
	$json = $zip->getFromName($manifestEntry);
	$report = mode_manifest::parse_string((string)$json);
	if(!$report->ok() || empty($report->data['id'])) {
		cpmsg('modes_import_invalid', 'action=modes&operation=import', 'error');
	}
	$id = $report->data['id'];
	$modeDir = $root.$id;
	if(is_dir($modeDir)) {
		if(empty($_POST['overwrite'])) {
			cpmsg('modes_import_exists', 'action=modes&operation=import', 'error');
		}
		mode_admin_remove_dir($modeDir);
	}
	@mkdir($modeDir, 0777, true);
	$prefix = rtrim(str_replace('/mode.json', '', $manifestEntry), '/');
	for($i = 0; $i < $zip->numFiles; $i++) {
		$name = $zip->getNameIndex($i);
		if($name === false || substr($name, -1) === '/') {
			continue;
		}
		$relative = $prefix !== '' && str_starts_with($name, $prefix.'/') ? substr($name, strlen($prefix) + 1) : $name;
		if($relative === '' || str_contains($relative, '..')) {
			continue;
		}
		$target = $modeDir.'/'.$relative;
		$dir = dirname($target);
		if(!is_dir($dir)) {
			@mkdir($dir, 0777, true);
		}
		file_put_contents($target, $zip->getFromIndex($i));
	}
	$zip->close();
	mode_registry_flush();
	cpmsg('modes_import_succeed', 'action=modes', 'succeed');
}

function mode_admin_remove_dir($dir) {
	if(!is_dir($dir)) {
		return;
	}
	$handle = @opendir($dir);
	if($handle) {
		while(($entry = readdir($handle)) !== false) {
			if($entry === '.' || $entry === '..') {
				continue;
			}
			$path = $dir.'/'.$entry;
			if(is_dir($path)) {
				mode_admin_remove_dir($path);
			} else {
				@unlink($path);
			}
		}
		closedir($handle);
	}
	@rmdir($dir);
}
