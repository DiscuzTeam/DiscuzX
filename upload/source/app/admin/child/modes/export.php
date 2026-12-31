<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

if(empty($_GET['formhash']) || $_GET['formhash'] !== FORMHASH) {
	exit('Access Denied');
}

$id = !empty($_GET['id']) ? preg_replace('/[^a-z0-9_]/i', '', $_GET['id']) : '';
$item = $id !== '' ? mode_registry_get($id) : null;
if(!$item || empty($item['path'])) {
	cpmsg('modes_not_found', 'action=modes', 'error');
}
if(!class_exists('ZipArchive')) {
	cpmsg('modes_import_nozip', 'action=modes', 'error');
}

$file = tempnam(sys_get_temp_dir(), 'mode');
$zip = new ZipArchive();
if($zip->open($file, ZipArchive::OVERWRITE) !== true) {
	cpmsg('modes_export_failed', 'action=modes', 'error');
}
$base = rtrim(str_replace('\\', '/', $item['path']), '/');
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
foreach($iterator as $entry) {
	if($entry->isDir()) {
		continue;
	}
	$path = str_replace('\\', '/', $entry->getPathname());
	$relative = ltrim(substr($path, strlen($base)), '/');
	$zip->addFile($path, $id.'/'.$relative);
}
$zip->close();

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="'.$id.'.mode.zip"');
header('Content-Length: '.filesize($file));
readfile($file);
@unlink($file);
exit;
