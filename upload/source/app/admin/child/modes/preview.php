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

$id = !empty($_GET['id']) ? preg_replace('/[^a-z0-9_]/i', '', $_GET['id']) : '';
$item = $id !== '' ? mode_registry_get($id) : null;
if(!$item) {
	cpmsg('modes_not_found', 'action=modes', 'error');
}
$manifest = is_array($item['manifest']) ? $item['manifest'] : [];
if(empty($item['valid'])) {
	cpmsg('modes_invalid_manifest', 'action=modes', 'error');
}

$precheck = mode_precheck::from_environment()->check($manifest, $item['path']);
$executor = new mode_executor(new mode_store_db(), $id, ['mode_dir' => $item['path'], 'verify' => false]);
$dry = $executor->apply($manifest, true);

$conflicts = [];
$keys = [];
foreach((array)($dry['resources'] ?? []) as $resource) {
	$keys[] = $resource->key;
}
if($keys) {
	$activeMode = mode_state_status()['active_mode']['mode'] ?? '';
	foreach(mode_ownership::conflicts_keys(new mode_store_db(), $keys, $id) as $conflict) {
		if($activeMode === '' || ($conflict['owner'] ?? '') !== $activeMode) {
			$conflicts[] = $conflict;
		}
	}
}

$warnings = array_merge((array)$precheck->warnings, (array)$dry['report']->warnings);
$blocked = !$precheck->ok() || !$dry['report']->ok() || !empty($conflicts);

$pluginDependencies = [];
foreach((array)($precheck->errors ?? []) as $error) {
	if(in_array($error['code'] ?? '', ['precheck_plugin_missing', 'precheck_plugin_permission'], true)) {
		$pluginDependencies[] = [
			'id' => $error['context']['plugin'] ?? '',
			'module' => $error['context']['module'] ?? '',
			'name' => $error['context']['name'] ?? '',
			'code' => $error['code'],
		];
	}
}

$appDependencies = [];
foreach((array)($precheck->errors ?? []) as $error) {
	$code = $error['code'] ?? '';
	if(!in_array($code, ['precheck_app_missing', 'precheck_app_not_installed'], true)) {
		continue;
	}
	$appId = $error['context']['app'] ?? '';
	if($appId === '' || isset($appDependencies[$appId])) {
		continue;
	}
	$appName = $error['context']['name'] ?? '';
	$install = $error['context']['install'] ?? '';
	foreach((array)($manifest['requires']['apps'] ?? []) as $appRequirement) {
		if(($appRequirement['id'] ?? '') === $appId) {
			$appName = $appName !== '' ? $appName : ($appRequirement['name'] ?? '');
			$install = $install !== '' ? $install : ($appRequirement['install'] ?? '');
			break;
		}
	}
	if($install === '') {
		$install = 'admin.php?app=admin&platform=system&action=mitframe';
	}
	$appDependencies[$appId] = [
		'id' => $appId,
		'name' => $appName,
		'install' => $install,
		'code' => $code,
	];
}

$skin = $manifest['skin'] ?? null;
if(is_array($skin) && !empty($skin['dir'])) {
	$skinText = '<span class="mode-ui-code">'.dhtmlspecialchars($skin['dir']).'</span> '.(mode_resource_skin::lookup_style($skin['dir']) > 0 ? modes_ui::badge(cplang('modes_installed'), 'green') : modes_ui::badge(cplang('modes_not_installed'), 'amber'));
} elseif($skin === 'current') {
	$skinText = modes_ui::badge(cplang('modes_skin_current'), 'blue');
} else {
	$skinText = modes_ui::badge(cplang('modes_skin_none'), 'gray');
}
$mobileStrategy = $manifest['mobile']['strategy'] ?? 'desktop';

showsubmenu('menu_setting_modes', [
	['modes_list', 'modes', 0],
	['modes_preview_apply', 'modes&operation=preview&id='.rawurlencode($id), 1],
]);

modes_ui::styles();

echo '<div class="mode-ui">';
echo '<div class="mode-ui-hero">';
echo '<div class="mode-ui-hero-main">';
echo '<h2>'.dhtmlspecialchars($manifest['name'] ?? $id).'</h2>';
echo '<p>'.dhtmlspecialchars($manifest['description'] ?? '').'</p>';
echo '<div class="mode-ui-sub">';
echo modes_ui::badge($id, 'gray');
if(!empty($manifest['version'])) {
	echo modes_ui::badge('v'.dhtmlspecialchars($manifest['version']), 'gray');
}
echo modes_ui::badge(($manifest['scope'] ?? 'site') === 'site' ? cplang('modes_scope_site') : cplang('modes_scope_section'), 'blue');
echo modes_ui::badge(cplang('modes_mobile').': '.dhtmlspecialchars($mobileStrategy), 'gray');
echo '</div>';
echo '</div>';
echo '<div class="mode-ui-hero-actions">';
echo modes_ui::button(cplang('modes_back_list'), ADMINSCRIPT.'?action=modes', 'secondary');
echo '</div>';
echo '</div>';

echo '<div class="mode-ui-stats">';
echo modes_ui::stat(cplang('modes_check_errors'), (string)count($precheck->errors), cplang('modes_check_errors_hint'), count($precheck->errors) ? 'red' : 'green');
echo modes_ui::stat(cplang('modes_check_warnings'), (string)count($warnings), cplang('modes_check_warnings_hint'), count($warnings) ? 'amber' : 'green');
echo modes_ui::stat(cplang('modes_conflicts'), (string)count($conflicts), cplang('modes_conflicts_hint'), count($conflicts) ? 'red' : 'green');
echo modes_ui::stat(cplang('modes_changes'), (string)count((array)($dry['changes'] ?? [])), cplang('modes_changes_hint'));
echo '</div>';

echo '<div class="mode-ui-grid">';
echo '<div class="mode-ui-panel">';
echo '<div class="mode-ui-panel-head">'.cplang('modes_basic_info').'</div>';
echo '<div class="mode-ui-panel-body"><dl class="mode-ui-meta">';
echo '<dt>'.cplang('modes_skin').'</dt><dd>'.$skinText.'</dd>';
echo '<dt>'.cplang('modes_front').'</dt><dd>'.(($manifest['front']['target'] ?? '') !== '' ? modes_ui::code($manifest['front']['target']) : '-').'</dd>';
echo '<dt>'.cplang('modes_modules').'</dt><dd>';
$moduleBadges = '';
foreach((array)($manifest['modules'] ?? []) as $module => $status) {
	$moduleBadges .= modes_ui::badge($module.': '.(!empty($status) ? cplang('modes_enabled') : cplang('modes_disabled')), !empty($status) ? 'green' : 'gray').' ';
}
echo $moduleBadges !== '' ? $moduleBadges : '-';
echo '</dd>';
echo '<dt>'.cplang('modes_mobile').'</dt><dd>'.dhtmlspecialchars($mobileStrategy).'</dd>';
echo '</dl></div>';
echo '</div>';

echo '<div class="mode-ui-panel">';
echo '<div class="mode-ui-panel-head">'.cplang('modes_check_result').'</div>';
echo '<div class="mode-ui-panel-body">';
if(empty($precheck->errors) && empty($warnings) && empty($conflicts)) {
	echo '<div class="mode-ui-note mode-ui-note-ok">'.cplang('modes_checks_passed').'</div>';
} else {
	if(!empty($precheck->errors)) {
		echo '<div class="mode-ui-sub">'.modes_ui::badge(cplang('modes_check_errors'), 'red').'</div>';
		echo modes_ui::report($precheck->errors, 'red');
	}
	if(!empty($warnings)) {
		echo '<div class="mode-ui-sub">'.modes_ui::badge(cplang('modes_check_warnings'), 'amber').'</div>';
		echo modes_ui::report($warnings, 'amber');
	}
	if(!empty($conflicts)) {
		echo '<div class="mode-ui-sub">'.modes_ui::badge(cplang('modes_conflicts'), 'red').'</div>';
		$conflictRows = [];
		foreach($conflicts as $conflict) {
			$conflictRows[] = [
				'code' => 'mode_resource_conflict',
				'message' => $conflict['key'].' → '.$conflict['owner'],
				'context' => $conflict,
			];
		}
		echo modes_ui::report($conflictRows, 'red');
	}
}
echo '</div></div>';
echo '</div>';

if(!empty($pluginDependencies)) {
	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_plugin_dependency').'</div>';
	echo '<div class="mode-ui-panel-body">';
	echo '<div class="mode-ui-note mode-ui-note-warn">'.cplang('modes_plugin_required').'</div>';
	echo '<ul class="mode-ui-report" style="margin-top:8px;">';
	foreach($pluginDependencies as $plugin) {
		$label = $plugin['name'] !== '' ? $plugin['name'] : $plugin['id'];
		$detail = $plugin['id'].($plugin['module'] !== '' ? ':'.$plugin['module'] : '');
		echo '<li><span class="mode-ui-report-code">'.modes_ui::badge($plugin['code'], 'red').'</span><div class="mode-ui-report-text">'.dhtmlspecialchars($label).' <span class="mode-ui-code">'.dhtmlspecialchars($detail).'</span></div></li>';
	}
	echo '</ul>';
	echo '<div class="mode-ui-actions" style="margin-top:12px;">';
	echo modes_ui::button(cplang('modes_install_plugin'), 'admin.php?action=plugins', 'primary');
	echo '</div>';
	echo '</div></div>';
}

if(!empty($appDependencies)) {
	echo '<div class="mode-ui-panel">';
	echo '<div class="mode-ui-panel-head">'.cplang('modes_app_dependency').'</div>';
	echo '<div class="mode-ui-panel-body">';
	echo '<div class="mode-ui-note mode-ui-note-warn">'.cplang('modes_app_install_tips').'</div>';
	echo '<ul class="mode-ui-report" style="margin-top:8px;">';
	foreach($appDependencies as $app) {
		$label = $app['name'] !== '' ? $app['name'] : $app['id'];
		$codeLabel = $app['code'] === 'precheck_app_missing' ? cplang('modes_app_missing') : cplang('modes_app_not_installed');
		echo '<li><span class="mode-ui-report-code">'.dhtmlspecialchars($codeLabel).'</span><div class="mode-ui-report-text">'.dhtmlspecialchars($label).' <span class="mode-ui-code">'.dhtmlspecialchars($app['id']).'</span></div></li>';
	}
	echo '</ul>';
	$installButtons = '';
	foreach($appDependencies as $app) {
		if($app['code'] === 'precheck_app_not_installed' && $app['install'] !== '') {
			$installButtons .= modes_ui::button(cplang('modes_install_app'), $app['install'], 'primary');
		}
	}
	if($installButtons !== '') {
		echo '<div class="mode-ui-actions" style="margin-top:12px;">'.$installButtons.'</div>';
	}
	echo '</div></div>';
}

$changeGroups = [];
foreach((array)($dry['changes'] ?? []) as $change) {
	$changeType = (string)($change['type'] ?? 'resource');
	$changeGroups[$changeType] = ($changeGroups[$changeType] ?? 0) + 1;
}
arsort($changeGroups);
$changeTotal = count((array)($dry['changes'] ?? []));
$typeLabels = [
	'setting' => '站点设置',
	'settings' => '站点设置',
	'config' => '站点设置',
	'nav' => '导航菜单',
	'navigation' => '导航菜单',
	'module' => '模块开关',
	'modules' => '模块开关',
	'diy' => 'DIY 页面',
	'block' => '区块数据',
	'blocks' => '区块数据',
	'style' => '风格皮肤',
	'skin' => '风格皮肤',
	'template' => '模板',
	'plugin' => '插件',
	'plugins' => '插件',
	'forum' => '版块设置',
	'usergroup' => '用户组',
	'portal' => '门户配置',
];

echo '<div class="mode-ui-panel">';
echo '<div class="mode-ui-panel-head"><span>应用后会有什么变化</span><span>共 '.$changeTotal.' 项</span></div>';
echo '<div class="mode-ui-panel-body">';
if($changeTotal === 0) {
	echo '<div class="mode-ui-note">'.cplang('modes_no_changes').'</div>';
} else {
	echo '<p class="mode-ui-lead">应用后，站点会整体切换为 <strong>'.dhtmlspecialchars($manifest['name'] ?? $id).'</strong> 的配置。下面按受影响的功能分类汇总，技术细节默认收起，需要核对时再展开。</p>';
	if($changeGroups) {
		echo '<div class="mode-ui-chips">';
		foreach($changeGroups as $changeType => $changeNum) {
			echo '<span class="mode-ui-chip"><b>'.$changeNum.'</b>'.($typeLabels[$changeType] ?? '其他配置').'</span>';
		}
		echo '</div>';
	}
	echo '<details class="mode-ui-details"><summary>查看逐项差异（技术信息）</summary>';
	echo '<table class="mode-ui-table"><thead><tr><th>'.cplang('modes_resource').'</th><th>'.cplang('modes_before').'</th><th>'.cplang('modes_after').'</th></tr></thead><tbody>';
	foreach($dry['changes'] as $change) {
		$changeLabel = $typeLabels[$change['type'] ?? ''] ?? '其他配置';
		echo '<tr>';
		echo '<td><div class="mode-ui-sub">'.modes_ui::badge($changeLabel, 'gray').'</div><div class="mode-ui-sub"><span class="mode-ui-code">'.dhtmlspecialchars($change['key'] ?? '').'</span></div></td>';
		echo '<td>'.modes_ui::code($change['before'] ?? null).'</td>';
		echo '<td>'.modes_ui::code($change['after'] ?? null).'</td>';
		echo '</tr>';
	}
	echo '</tbody></table>';
	echo '</details>';
}
echo '</div></div>';

echo '<div class="mode-ui-panel">';
echo '<div class="mode-ui-panel-head">'.cplang('modes_apply').'</div>';
echo '<div class="mode-ui-panel-body">';
if($blocked) {
	echo '<div class="mode-ui-note mode-ui-note-error">'.cplang('modes_blocked_tips').'</div>';
	echo '<div class="mode-ui-actions" style="margin-top:12px;">'.modes_ui::button(cplang('modes_back_list'), ADMINSCRIPT.'?action=modes', 'secondary').'</div>';
} else {
	echo '<p class="mode-ui-lead">确认无误后点击下方按钮完成切换。应用会自动记录变更日志，随时可以在列表中一键「回退」。</p>';
	echo '<div class="mode-ui-note">'.cplang('modes_apply_tips').'</div>';
	showformheader('modes&operation=apply&id='.urlencode($id));
	echo '<div class="mode-ui-form" style="margin-top:12px;">';
	if(is_array($skin) && !empty($skin['optional'])) {
		echo '<label><input class="checkbox" type="checkbox" name="installskin" value="1" checked="checked" /> '.cplang('modes_install_skin').'</label>';
	}
	echo modes_ui::button(cplang('modes_apply'), '', 'primary', 'name="modesubmit" value="1"');
	echo '</div>';
	showformfooter();
}
echo '</div></div>';
echo '</div>';
