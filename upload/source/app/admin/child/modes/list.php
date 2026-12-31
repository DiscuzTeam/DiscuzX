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

$state = mode_state_status();
$items = mode_registry_all();
$activeMode = !empty($state['active_mode']['mode']) ? $state['active_mode']['mode'] : '';
$activeName = $activeMode !== '' && isset($items[$activeMode]['manifest']['name']) ? $items[$activeMode]['manifest']['name'] : $activeMode;

showsubmenu('menu_setting_modes', [
	['modes_list', 'modes', 1],
	!empty($state['baseline']) ? ['modes_restore', 'modes&operation=restore', 0] : ['modes_adopt', 'modes&operation=adopt', 0],
	['modes_import', 'modes&operation=import', 0],
]);

modes_ui::styles();

$restoreUrl = ADMINSCRIPT.'?action=modes&operation='.(!empty($state['baseline']) ? 'restore' : 'adopt').'&formhash='.FORMHASH;
$revertUrl = ADMINSCRIPT.'?action=modes&operation=revert&formhash='.FORMHASH;

echo '<div class="mode-ui">';
echo '<div class="mode-ui-hero">';
echo '<div class="mode-ui-hero-main">';
echo '<h2>'.cplang('menu_setting_modes').'</h2>';
echo '<p>'.cplang('modes_tips').'</p>';
echo '</div>';
echo '<div class="mode-ui-hero-actions">';
if(!empty($state['journal_count'])) {
	echo modes_ui::button(cplang('modes_revert'), $revertUrl, 'secondary');
}
echo modes_ui::button(cplang(!empty($state['baseline']) ? 'modes_restore' : 'modes_adopt'), $restoreUrl, !empty($state['baseline']) ? 'danger' : 'primary');
echo '</div>';
echo '</div>';

echo '<div class="mode-ui-stats">';
echo modes_ui::stat(cplang('modes_current'), $activeName !== '' ? $activeName : cplang('modes_none'), $activeMode !== '' ? '#'.$activeMode : '');
echo modes_ui::stat(cplang('modes_journal'), (string)(int)$state['journal_count'], cplang('modes_journal_hint'));
echo modes_ui::stat(cplang('modes_baseline'), !empty($state['baseline']) ? cplang('modes_yes') : cplang('modes_no'), !empty($state['baseline']) ? cplang('modes_baseline_hint') : cplang('modes_baseline_missing_hint'));
echo modes_ui::stat(cplang('modes_lock'), !empty($state['locked']) ? cplang('modes_locked') : cplang('modes_unlocked'), cplang('modes_lock_hint'));
echo '</div>';

echo '<div class="mode-ui-panel">';
echo '<div class="mode-ui-panel-head"><span>'.cplang('modes_list').'</span><span>'.count($items).' '.cplang('modes_items').'</span></div>';
echo '<div class="mode-ui-panel-body">';
if(empty($items)) {
	echo '<div class="mode-ui-empty">'.cplang('modes_empty').'</div>';
} else {
	echo '<div class="mode-ui-cards">';
}

foreach($items as $id => $item) {
	$manifest = is_array($item['manifest']) ? $item['manifest'] : [];
	$name = $manifest['name'] ?? $id;
	$description = $manifest['description'] ?? '';
	$skin = $manifest['skin'] ?? null;
	if(is_array($skin) && !empty($skin['dir'])) {
		$skinInstalled = mode_resource_skin::lookup_style($skin['dir']) > 0;
		$skinBadge = modes_ui::badge($skinInstalled ? cplang('modes_installed') : cplang('modes_not_installed'), $skinInstalled ? 'green' : 'amber');
		$skinText = '<span class="mode-ui-code">'.dhtmlspecialchars($skin['dir']).'</span> '.$skinBadge;
	} elseif($skin === 'current') {
		$skinText = modes_ui::badge(cplang('modes_skin_current'), 'blue');
	} else {
		$skinText = modes_ui::badge(cplang('modes_skin_none'), 'gray');
	}
	$front = $manifest['front']['target'] ?? '';

	$status = [];
	if($activeMode === $id) {
		$status[] = modes_ui::badge(cplang('modes_status_current'), 'blue');
	}
	if(empty($item['valid'])) {
		$status[] = modes_ui::badge(cplang('modes_status_invalid'), 'red');
	} else {
		$dependencyError = '';
		$appInstallUrl = '';
		$pluginInstallUrl = '';
		$precheck = mode_precheck::from_environment()->check($manifest, $item['path']);
		if(!$precheck->ok() && !empty($precheck->errors)) {
			$dependencyError = modes_ui::message($precheck->errors[0]);
			$status[] = '<span title="'.dhtmlspecialchars($dependencyError).'">'.modes_ui::badge(cplang('modes_status_dependency'), 'red').'</span>';
			foreach($precheck->errors as $dependencyIssue) {
				if(($dependencyIssue['code'] ?? '') === 'precheck_plugin_missing') {
					$pluginInstallUrl = 'admin.php?action=plugins';
					continue;
				}
				if(($dependencyIssue['code'] ?? '') !== 'precheck_app_not_installed') {
					continue;
				}
				$appId = $dependencyIssue['context']['app'] ?? '';
				$install = $dependencyIssue['context']['install'] ?? '';
				if($install === '') {
					foreach((array)($manifest['requires']['apps'] ?? []) as $appRequirement) {
						if(($appRequirement['id'] ?? '') === $appId) {
							$install = $appRequirement['install'] ?? '';
							break;
						}
					}
				}
				if($install === '') {
					$install = 'admin.php?app=admin&platform=system&action=mitframe';
				}
				if($install !== '') {
					$appInstallUrl = $install;
				}
				break;
			}
		} else {
			$status[] = modes_ui::badge(cplang('modes_status_ready'), 'green');
		}
	}

	$previewUrl = ADMINSCRIPT.'?action=modes&operation=preview&id='.rawurlencode($id).'&formhash='.FORMHASH;
	$exportUrl = ADMINSCRIPT.'?action=modes&operation=export&id='.rawurlencode($id).'&formhash='.FORMHASH;
	$actions = modes_ui::button(cplang('modes_preview_apply'), $previewUrl, 'primary');
	if($activeMode === $id) {
		$actions .= modes_ui::button(cplang('modes_revert'), $revertUrl, 'secondary');
	}
	$actions .= modes_ui::button(cplang('modes_export'), $exportUrl, 'secondary');
	if(!empty($appInstallUrl)) {
		$actions .= modes_ui::button(cplang('modes_install_app'), $appInstallUrl, 'primary');
	}
	if(!empty($pluginInstallUrl)) {
		$actions .= modes_ui::button(cplang('modes_install_plugin'), $pluginInstallUrl, 'primary');
	}

	$isCurrent = $activeMode === $id;
	echo '<div class="mode-ui-card'.($isCurrent ? ' mode-ui-card-current' : '').'">';
	echo '<div class="mode-ui-card-head">';
	echo '<h3 class="mode-ui-card-title">'.dhtmlspecialchars($name).'</h3>';
	if($isCurrent) {
		echo modes_ui::badge(cplang('modes_status_current'), 'blue');
	}
	echo '</div>';
	if($description !== '') {
		echo '<p class="mode-ui-card-desc">'.dhtmlspecialchars($description).'</p>';
	}
	echo '<div class="mode-ui-card-meta">';
	echo '<span class="mode-ui-code">'.dhtmlspecialchars($id).'</span>';
	if(!empty($manifest['version'])) {
		echo '<span class="mode-ui-sub" style="margin:0">v'.dhtmlspecialchars($manifest['version']).'</span>';
	}
	echo $skinText;
	echo '</div>';
	if($status) {
		echo '<div class="mode-ui-card-meta">'.implode(' ', $status).'</div>';
	}
	if($front !== '') {
		echo '<div class="mode-ui-card-meta"><span class="mode-ui-sub" style="margin:0">'.cplang('modes_front').':</span>'.modes_ui::code($front).'</div>';
	}
	echo '<div class="mode-ui-card-foot">'.$actions.'</div>';
	echo '</div>';
}
if(!empty($items)) {
	echo '</div>';
}
echo '</div>';
echo '</div>';
echo '</div>';
