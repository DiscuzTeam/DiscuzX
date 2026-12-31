<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 *
 * 模式清单自检工具（仅命令行）
 *
 * 用法：
 *   php mode/check.php               校验 mode/ 下全部清单
 *   php mode/check.php --json        输出 JSON
 *   php mode/check.php --self-test   运行内置测试用例
 *   php mode/check.php --no-precheck 只校验清单结构，不检查皮肤/入口/依赖
 */

if(PHP_SAPI !== 'cli') {
	header('HTTP/1.1 403 Forbidden');
	exit('CLI only');
}

define('MODE_STANDALONE', true);

$base = dirname(__DIR__);
require_once $base.'/source/class/mode/mode_report.php';
require_once $base.'/source/class/mode/mode_manifest.php';
require_once $base.'/source/class/mode/mode_registry.php';
require_once $base.'/source/class/mode/mode_precheck.php';
require_once $base.'/source/class/mode/mode_store.php';
require_once $base.'/source/class/mode/mode_resource.php';
require_once $base.'/source/class/mode/mode_resource_setting.php';
require_once $base.'/source/class/mode/mode_resource_module.php';
require_once $base.'/source/class/mode/mode_resource_front.php';
require_once $base.'/source/class/mode/mode_resource_nav.php';
require_once $base.'/source/class/mode/mode_resource_skin.php';
require_once $base.'/source/class/mode/mode_placeholder.php';
require_once $base.'/source/class/mode/mode_data_handler.php';
require_once $base.'/source/class/mode/mode_data_registry.php';
require_once $base.'/source/class/mode/mode_resource_data.php';
require_once $base.'/source/class/mode/mode_hook.php';
require_once $base.'/source/class/mode/mode_baseline.php';
require_once $base.'/source/class/mode/mode_journal.php';
require_once $base.'/source/class/mode/mode_ownership.php';
require_once $base.'/source/class/mode/mode_cache.php';
require_once $base.'/source/class/mode/mode_state.php';
require_once $base.'/source/class/mode/mode_executor.php';

$options = [
	'json' => in_array('--json', $argv, true),
	'self_test' => in_array('--self-test', $argv, true),
	'skin_audit' => in_array('--skin-audit', $argv, true),
	'compare_blog' => in_array('--compare-blog', $argv, true),
	'adopt_drill' => in_array('--adopt-drill', $argv, true),
	'no_skin_drill' => in_array('--no-skin-drill', $argv, true),
	'portal_drill' => in_array('--portal-drill', $argv, true),
	'house_drill' => in_array('--house-drill', $argv, true),
	'plugin_drill' => in_array('--plugin-drill', $argv, true),
	'appshot_drill' => in_array('--appshot-drill', $argv, true),
	'precheck' => !in_array('--no-precheck', $argv, true),
	'root' => $base.'/mode/',
];
foreach($argv as $arg) {
	if(str_starts_with($arg, '--root=')) {
		$options['root'] = rtrim(str_replace('\\', '/', substr($arg, 7)), '/').'/';
	}
}

function mode_check_run($options) {
	$root = $options['root'];
	$items = mode_registry::scan($root);
	$checker = new mode_precheck([]);
	$summary = ['modes' => count($items), 'valid' => 0, 'invalid' => 0, 'errors' => 0, 'warnings' => 0];
	$result = ['root' => $root, 'items' => [], 'summary' => &$summary];

	foreach($items as $id => $item) {
		$row = [
			'id' => $id,
			'name' => $item['manifest']['name'] ?? '',
			'valid' => $item['valid'],
			'errors' => $item['errors'],
			'warnings' => $item['warnings'],
			'checks' => [],
		];
		if($options['precheck'] && !empty($item['manifest'])) {
			$report = $checker->check($item['manifest'], $item['path']);
			$row['checks'] = $report->to_array();
			$row['errors'] = array_merge($row['errors'], $report->errors);
			$row['warnings'] = array_merge($row['warnings'], $report->warnings);
		}
		$summary[$item['valid'] ? 'valid' : 'invalid']++;
		$summary['errors'] += count($row['errors']);
		$summary['warnings'] += count($row['warnings']);
		$result['items'][$id] = $row;
	}

	if($options['json']) {
		echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
	} else {
		echo "Mode manifest check\n";
		echo "Root: {$root}\n\n";
		foreach($result['items'] as $id => $row) {
			$status = $row['errors'] ? 'FAIL' : ($row['warnings'] ? 'WARN' : 'OK');
			echo "[{$status}] {$id}";
			if($row['name'] !== '') {
				echo ' - '.$row['name'];
			}
			echo "\n";
			foreach($row['errors'] as $error) {
				echo "    error: {$error['code']} {$error['message']}\n";
			}
			foreach($row['warnings'] as $warning) {
				echo "    warn : {$warning['code']} {$warning['message']}\n";
			}
		}
		if(!$items) {
			echo "(no mode found)\n";
		}
		echo "\nSummary: {$summary['modes']} mode(s), {$summary['valid']} valid, {$summary['invalid']} invalid, {$summary['errors']} error(s), {$summary['warnings']} warning(s)\n";
	}

	return $summary['errors'] > 0 ? 1 : 0;
}

function mode_check_selftest() {
	$tests = [];
	$add = function($name, $condition, $detail = '') use (&$tests) {
		$tests[] = ['name' => $name, 'pass' => (bool)$condition, 'detail' => $detail];
	};

	$valid = [
		'id' => 'demo',
		'name' => '演示模式',
		'version' => '1.0.0',
		'scope' => 'site',
		'front' => ['type' => 'app', 'target' => 'forum.php?mod=guide&view=hot'],
		'skin' => null,
		'modules' => ['forum' => 1],
		'nav' => [
			'enable' => [['id' => 2]],
			'upsert' => [[
				'key' => 'demo-nav', 'name' => '演示', 'url' => 'forum.php?mod=guide&view=hot',
				'navtype' => 0, 'type' => 1, 'available' => 1, 'displayorder' => 3,
			]],
		],
		'settings' => ['demo_switch' => '1'],
		'data' => [],
		'requires' => ['modules' => ['forum'], 'php' => ['json']],
	];

	$parse = function($raw, $expected = '') {
		return mode_manifest::parse_string(json_encode($raw, JSON_UNESCAPED_UNICODE), $expected);
	};

	$report = $parse($valid, 'demo');
	$add('valid manifest parses', $report->ok(), implode(',', $report->codes()));

	$report = mode_manifest::parse_string('{');
	$add('invalid json is rejected', in_array('manifest_invalid_json', $report->codes(), true));

	$raw = $valid;
	$raw['id'] = 'Bad-ID';
	$add('invalid id is rejected', in_array('manifest_id_invalid', $parse($raw)->codes(), true));

	$add('id mismatch is rejected', in_array('manifest_id_mismatch', $parse($valid, 'other')->codes(), true));

	$raw = $valid;
	$raw['modules'] = ['nope' => 1];
	$add('unknown module is rejected', in_array('manifest_module_unknown', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['settings'] = ['site_baseline' => 'x'];
	$add('reserved setting is rejected', in_array('manifest_setting_reserved', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['settings'] = ['styleid' => '2'];
	$add('styleid in settings is rejected', in_array('manifest_setting_styleid', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['skin'] = ['dir' => '../evil'];
	$add('invalid skin dir is rejected', in_array('manifest_skin_dir_invalid', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['front'] = ['type' => 'app', 'target' => 'admin.php?action=index'];
	$add('forbidden front is rejected', in_array('manifest_front_forbidden', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['nav']['enable'] = [['id' => 2, 'identifier' => '2']];
	$add('nav selector with two keys is rejected', in_array('manifest_nav_selector_invalid', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['nav']['upsert'] = [
		['key' => 'same', 'name' => 'A', 'url' => 'forum.php'],
		['key' => 'same', 'name' => 'B', 'url' => 'forum.php'],
	];
	$add('duplicate upsert key is rejected', in_array('manifest_nav_upsert_duplicate', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['teardown'] = ['data' => 'drop'];
	$add('invalid teardown value is rejected', in_array('manifest_teardown_value_invalid', $parse($raw)->codes(), true));

	$raw = $valid;
	$raw['unknown_field'] = 1;
	$add('unknown field produces warning', in_array('manifest_unknown_field', $parse($raw)->codes('warning'), true));

	$raw = $valid;
	$raw['scope'] = 'section';
	$checker = new mode_precheck([]);
	$add('section with front is rejected', in_array('precheck_section_front_forbidden', $checker->check($raw)->codes(), true));

	$report = $checker->check($valid);
	$add('static precheck passes', $report->ok(), implode(',', $report->codes()));

	$raw = $valid;
	$raw['skin'] = ['dir' => 'no_such_skin'];
	$add('missing skin dir is rejected', in_array('precheck_skin_missing', $checker->check($raw)->codes(), true));

	$raw = $valid;
	$raw['requires']['php'] = ['definitely_missing_extension'];
	$add('missing php extension is rejected', in_array('precheck_php_missing', $checker->check($raw)->codes(), true));

	$raw = $valid;
	$raw['front'] = ['type' => 'custom', 'target' => 'no_such_app.php'];
	$add('missing custom app is rejected', in_array('precheck_custom_app_missing', $checker->check($raw)->codes(), true));

	$checker = new mode_precheck([
		'module_status' => function($module) {
			return 0;
		},
	]);
	$raw = $valid;
	$raw['requires']['modules'] = ['portal'];
	$add('disabled external module is rejected', in_array('precheck_module_disabled', $checker->check($raw)->codes(), true));
	$add('module enabled by mode passes requires', !in_array('precheck_module_disabled', $checker->check($valid)->codes(), true));

	$checker = new mode_precheck([
		'table_exists' => function($table) {
			return false;
		},
	]);
	$raw = $valid;
	$raw['requires']['tables'] = ['forum_forum'];
	$add('missing table is rejected', in_array('precheck_table_missing', $checker->check($raw)->codes(), true));

	$checker = new mode_precheck([
		'plugin_module' => function($identifier, $module) {
			return ['adminid' => 1];
		},
	]);
	$raw = $valid;
	$raw['front'] = ['type' => 'plugin', 'target' => 'plugin.php?id=demo:index'];
	$add('plugin module requiring admin is rejected', in_array('precheck_plugin_permission', $checker->check($raw)->codes(), true));

	// E2 资源适配器
	$add('values_equal ignores array key order', mode_store::values_equal(['a' => 1, 'b' => 2], ['b' => 2, 'a' => 1]));

	$store = new mode_store_array();
	$store->settings['mobile'] = ['portal' => ['catnav' => 0], 'other' => 1];
	$resource = new mode_resource_setting('mobile', ['portal' => ['wzlist' => 1]], 'demo');
	$resource->capture($store);
	$resource->apply($store);
	$add('setting deep merge keeps siblings', $resource->verify($store)->ok() && (int)$store->settings['mobile']['other'] === 1);
	$resource->revert($store);
	$add('setting revert restores snapshot', mode_store::values_equal(['portal' => ['catnav' => 0], 'other' => 1], $store->settings['mobile']));

	$store = new mode_store_array();
	$store->settings['arr'] = ['a' => 1, 'b' => 2];
	$resource = new mode_resource_setting('arr', ['c' => 3], 'demo', true);
	$resource->capture($store);
	$resource->apply($store);
	$add('setting replace discards old keys', mode_store::values_equal(['c' => 3], $store->settings['arr']));
	$resource->revert($store);
	$add('setting replace reverts', mode_store::values_equal(['a' => 1, 'b' => 2], $store->settings['arr']));

	$store = new mode_store_array();
	$store->settings['forumstatus'] = '1';
	$resource = new mode_resource_module('forum', 0, 'demo');
	$resource->capture($store);
	$resource->apply($store);
	$add('module switch applies and verifies', $resource->verify($store)->ok() && (int)$store->settings['forumstatus'] === 0);
	$resource->revert($store);
	$add('module switch reverts', (string)$store->settings['forumstatus'] === '1');

	$store = new mode_store_array();
	$store->settings['defaultindex'] = 'forum.php';
	$resource = new mode_resource_front('portal.php', 'demo');
	$resource->capture($store);
	$resource->apply($store);
	$add('front page applies and verifies', $resource->verify($store)->ok() && $store->settings['defaultindex'] === 'portal.php');
	$resource->revert($store);
	$add('front page reverts', $store->settings['defaultindex'] === 'forum.php');

	$store = new mode_store_array();
	$resource = new mode_resource_nav(['key' => 'home'], [], 'demo', ['key' => 'home', 'name' => '首页', 'url' => 'forum.php', 'type' => 1, 'available' => 1]);
	$resource->capture($store);
	$resource->apply($store);
	$createdId = $resource->navId;
	$add('nav upsert creates entry with stable identifier', $createdId > 0 && $store->navs[$createdId]['identifier'] === 'mode_home' && $resource->verify($store)->ok());
	$resource->revert($store);
	$add('nav upsert creation reverts', empty($store->navs));

	$store = new mode_store_array();
	$store->navs[5] = ['id' => 5, 'name' => '旧名', 'url' => 'forum.php', 'identifier' => 'mode_home', 'type' => 1, 'available' => 1, 'displayorder' => 0];
	$resource = new mode_resource_nav(['key' => 'home'], ['name' => '新名'], 'demo', ['key' => 'home', 'name' => '新名', 'url' => 'forum.php', 'type' => 1, 'available' => 1]);
	$resource->capture($store);
	$resource->apply($store);
	$add('nav upsert updates existing entry', $resource->navId === 5 && $store->navs[5]['name'] === '新名' && $resource->verify($store)->ok());
	$resource->revert($store);
	$add('nav upsert update reverts', $store->navs[5]['name'] === '旧名');

	$store = new mode_store_array();
	$store->navs[4] = ['id' => 4, 'name' => '资讯', 'url' => 'portal.php?mod=list&catid=1', 'identifier' => '1', 'type' => 4, 'available' => 1];
	$resource = new mode_resource_nav(['identifier' => '1', 'type' => 4], [], 'demo', [
		'key' => 'channel-news', 'name' => '资讯', 'url' => 'portal.php?mod=list&catid=1', 'identifier' => '1', 'type' => 4,
	], 'nav:key:channel-news');
	$resource->capture($store);
	$resource->apply($store);
	$add('channel nav upsert keeps stable resource key', $resource->key === 'nav:key:channel-news' && $resource->navId === 4 && $resource->verify($store)->ok());

	$store = new mode_store_array();
	$store->navs[7] = ['id' => 7, 'name' => '门户', 'available' => 0, 'displayorder' => 1];
	$resource = new mode_resource_nav(['id' => 7], ['available' => 1], 'demo');
	$resource->capture($store);
	$resource->apply($store);
	$add('nav enable applies and verifies', $resource->verify($store)->ok() && (int)$store->navs[7]['available'] === 1);
	$resource->revert($store);
	$add('nav enable reverts', (int)$store->navs[7]['available'] === 0);

	$store = new mode_store_array();
	$store->navs[9] = ['id' => 9, 'name' => '列表', 'displayorder' => 5];
	$resource = new mode_resource_nav(['id' => 9], ['displayorder' => 2], 'demo');
	$resource->capture($store);
	$resource->apply($store);
	$add('nav order applies and verifies', $resource->verify($store)->ok() && (int)$store->navs[9]['displayorder'] === 2);
	$resource->revert($store);
	$add('nav order reverts', (int)$store->navs[9]['displayorder'] === 5);

	$store = new mode_store_array();
	$executor = new mode_executor($store, 'demo', []);
	$build = $executor->build(['settings' => [], 'modules' => [], 'nav' => ['enable' => [['id' => 999]]], 'front' => null]);
	$add('nav selector with no match is rejected', in_array('nav_selector_matched_none', $build['report']->codes(), true));

	// E3 皮肤适配器
	$skinInstaller = function($dir) {
		return $dir === 'discuz_demo' ? 5 : 0;
	};
	$skinLookup = function($dir) {
		return $dir === 'discuz_demo' ? 5 : 0;
	};

	$store = new mode_store_array();
	$store->settings = ['styleid' => '1', 'styleid2' => '1'];
	$resource = new mode_resource_skin(['dir' => 'discuz_demo', 'assign' => true, 'mobile' => true, 'optional' => false], 'demo', [
		'installer' => $skinInstaller,
		'style_lookup' => $skinLookup,
	]);
	$resource->capture($store);
	$resource->apply($store);
	$add('skin assigns desktop and mobile style ids', $resource->verify($store)->ok() && (int)$store->settings['styleid'] === 5 && (int)$store->settings['styleid2'] === 5);
	$resource->revert($store);
	$add('skin assignment reverts', (string)$store->settings['styleid'] === '1' && (string)$store->settings['styleid2'] === '1');

	$store = new mode_store_array();
	$store->settings = ['styleid' => '1'];
	$resource = new mode_resource_skin(['dir' => 'missing_skin', 'assign' => true, 'optional' => true], 'demo', [
		'install' => false,
		'style_lookup' => function($dir) {
			return 0;
		},
	]);
	$resource->capture($store);
	$resource->apply($store);
	$add('optional skin can be skipped', $resource->verify($store)->ok() && in_array('skin_skipped', $resource->report()->codes('notice'), true) && (string)$store->settings['styleid'] === '1');

	$store = new mode_store_array();
	$store->settings = ['styleid' => '1'];
	$resource = new mode_resource_skin(['dir' => 'missing_skin', 'assign' => true], 'demo', [
		'install' => false,
		'style_lookup' => function($dir) {
			return 0;
		},
	]);
	$resource->capture($store);
	$resource->apply($store);
	$add('required skin missing is rejected', in_array('skin_not_installed', $resource->report()->codes(), true));

	$store = new mode_store_array();
	$store->settings = ['styleid' => '1'];
	$resource = new mode_resource_skin(['dir' => 'discuz_demo', 'assign' => false, 'mobile' => false], 'demo', [
		'installer' => $skinInstaller,
		'style_lookup' => $skinLookup,
	]);
	$resource->capture($store);
	$resource->apply($store);
	$add('skin install without assignment keeps style id', $resource->verify($store)->ok() && (string)$store->settings['styleid'] === '1');

	$store = new mode_store_array();
	$store->settings = ['styleid' => '1', 'styleid2' => '1'];
	$executor = new mode_executor($store, 'skinmode', ['skin' => ['installer' => $skinInstaller, 'style_lookup' => $skinLookup]]);
	$result = $executor->apply([
		'id' => 'skinmode',
		'settings' => [],
		'modules' => [],
		'nav' => [],
		'skin' => ['dir' => 'discuz_demo', 'assign' => true, 'mobile' => true, 'optional' => false],
		'front' => null,
	]);
	$add('executor applies skin resource', $result['report']->ok() && (int)$store->settings['styleid'] === 5 && (int)$store->settings['styleid2'] === 5);
	$executor->rollback($result['journal']);
	$add('executor rollback restores skin ids', (string)$store->settings['styleid'] === '1' && (string)$store->settings['styleid2'] === '1');

	// E4 数据初始化
	$add('placeholder replaces known variable', mode_placeholder::replace('portal.php?mod=list&catid={catid:资讯}', ['catid:资讯' => 5]) === 'portal.php?mod=list&catid=5');

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'data', ['data_registry' => $registry]);
	$dataManifest = [
		'id' => 'data',
		'data' => [['type' => 'portalcategory', 'match' => ['catname' => '资讯'], 'attrs' => ['catname' => '资讯', 'shownav' => 1, 'closed' => 0]]],
		'settings' => [],
		'modules' => [],
		'nav' => [],
		'front' => null,
	];
	$result = $executor->apply($dataManifest);
	$add('data resource creates portal category', $result['report']->ok() && count($portalHandler->rows) === 1 && ($result['journal']['vars']['catid:资讯'] ?? 0) === 1);
	$executor->rollback($result['journal']);
	$hiddenCategory = $portalHandler->fetch(1);
	$add('data rollback hides created category instead of deleting', !empty($hiddenCategory) && (int)$hiddenCategory['closed'] === 1);

	$result = $executor->apply($dataManifest);
	$repeated = $executor->apply($dataManifest);
	$add('data initialization is idempotent', $repeated['report']->ok() && count($portalHandler->rows) === 1 && !empty($repeated['journal']['resources'][0]['before']));
	$executor->rollback($repeated['journal']);
	$add('idempotent apply keeps existing row on rollback', count($portalHandler->rows) === 1);

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$portalHandler->rows = [['catid' => 9, 'catname' => '资讯', 'shownav' => 0]];
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'data', ['data_registry' => $registry]);
	$updateManifest = $dataManifest;
	$updateManifest['data'][0]['attrs']['shownav'] = 1;
	$updated = $executor->apply($updateManifest);
	$updatedRow = $portalHandler->fetch(9);
	$add('data resource updates existing category', $updated['report']->ok() && (int)$updatedRow['shownav'] === 1);
	$executor->rollback($updated['journal']);
	$restoredRow = $portalHandler->fetch(9);
	$add('data rollback restores existing category', (int)$restoredRow['shownav'] === 0);

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'portal', ['data_registry' => $registry]);
	$portalManifest = [
		'id' => 'portal',
		'data' => [['type' => 'portalcategory', 'match' => ['catname' => '资讯'], 'attrs' => ['catname' => '资讯']]],
		'settings' => [],
		'modules' => [],
		'nav' => ['upsert' => [[
			'key' => 'channel-news', 'name' => '资讯',
			'url' => 'portal.php?mod=list&catid={catid:资讯}',
			'type' => 4, 'available' => 1, 'identifier' => '1',
		]]],
		'front' => ['type' => 'app', 'target' => 'portal.php?mod=list&catid={catid:资讯}'],
	];
	$result = $executor->apply($portalManifest);
	$navRow = reset($store->navs);
	$add('data vars resolve nav and front placeholders', $result['report']->ok() && $store->settings['defaultindex'] === 'portal.php?mod=list&catid=1' && $navRow['url'] === 'portal.php?mod=list&catid=1');
	$executor->rollback($result['journal']);
	$hiddenPortalCategory = $portalHandler->fetch(1);
	$add('placeholder rollback hides data and removes nav/front', !empty($hiddenPortalCategory) && (int)$hiddenPortalCategory['closed'] === 1 && empty($store->navs) && !array_key_exists('defaultindex', $store->settings));

	$forumHandler = new mode_data_test_handler('forum', 'fid', 'fid', 'name');
	$registry = new mode_data_registry(['forum' => $forumHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'qa', ['data_registry' => $registry]);
	$result = $executor->apply([
		'id' => 'qa',
		'data' => [[
			'type' => 'forum', 'match' => ['name' => '问答'],
			'attrs' => ['name' => '问答', 'type' => 'forum', 'status' => 1],
			'field' => ['description' => '提问与解答'],
		]],
		'settings' => [], 'modules' => [], 'nav' => [], 'front' => null,
	]);
	$createdForum = $forumHandler->fetch(1);
	$add('forum data writes forum and field', $result['report']->ok() && $createdForum['name'] === '问答' && $createdForum['_field']['description'] === '提问与解答');

	$groupHandler = new mode_data_test_handler('usergroup', 'groupid', 'groupid', '', false);
	$groupHandler->rows = [['groupid' => 2, 'allowblog' => 0]];
	$registry = new mode_data_registry(['usergroup' => $groupHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'group', ['data_registry' => $registry]);
	$groupManifest = [
		'id' => 'group',
		'data' => [['type' => 'usergroup', 'match' => ['groupid' => 2], 'attrs' => ['allowblog' => 1]]],
		'settings' => [], 'modules' => [], 'nav' => [], 'front' => null,
	];
	$result = $executor->apply($groupManifest);
	$add('usergroup data updates field', $result['report']->ok() && (int)$groupHandler->fetch(2)['allowblog'] === 1);
	$executor->rollback($result['journal']);
	$add('usergroup data reverts field', (int)$groupHandler->fetch(2)['allowblog'] === 0);

	$groupHandler->rows = [];
	$failed = $executor->apply($groupManifest);
	$add('usergroup creation is rejected', in_array('data_create_failed', $failed['report']->codes(), true));

	$registry = new mode_data_registry([]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'missing', ['data_registry' => $registry]);
	$missing = $executor->apply(['id' => 'missing', 'data' => [['type' => 'portalcategory', 'match' => ['catname' => 'x'], 'attrs' => []]], 'settings' => [], 'modules' => [], 'nav' => [], 'front' => null]);
	$add('missing data handler is rejected', in_array('data_handler_missing', $missing['report']->codes(), true));

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'unresolved', ['data_registry' => $registry]);
	$unresolved = $executor->apply([
		'id' => 'unresolved',
		'data' => [['type' => 'portalcategory', 'match' => ['catname' => '资讯'], 'attrs' => ['catname' => '资讯']]],
		'settings' => [], 'modules' => [],
		'nav' => ['upsert' => [['key' => 'x', 'name' => 'x', 'url' => 'portal.php?mod=list&catid={catid:不存在}', 'type' => 4, 'available' => 1]]],
		'front' => null,
	]);
	$hiddenUnresolvedCategory = $portalHandler->fetch(1);
	$add('unresolved placeholder hides data instead of deleting', in_array('placeholder_unresolved', $unresolved['report']->codes(), true) && !empty($hiddenUnresolvedCategory) && (int)$hiddenUnresolvedCategory['closed'] === 1);

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'preview', ['data_registry' => $registry]);
	$preview = $executor->apply($portalManifest, true);
	$add('data dry run does not write', !empty($preview['dry_run']) && empty($portalHandler->rows) && empty($store->navs));
	$add('data dry run reports unresolved placeholders', in_array('placeholder_unresolved_preview', $preview['report']->codes('warning'), true));

	// E4-06 钩子 API
	$hookDir = mode_check_tempdir();
	file_put_contents($hookDir.'/install.php', <<<'PHP'
<?php
$mode->setting('hook_flag', '1');
$fid = $mode->data([
	'type' => 'forum',
	'match' => ['name' => '钩子版块'],
	'attrs' => ['name' => '钩子版块', 'type' => 'forum', 'status' => 1],
]);
$mode->add_var('fid:钩子版块', $fid);
PHP
	);
	$forumHandler = new mode_data_test_handler('forum', 'fid', 'fid', 'name');
	$registry = new mode_data_registry(['forum' => $forumHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'hook', ['data_registry' => $registry, 'mode_dir' => $hookDir]);
	$hookManifest = [
		'id' => 'hook',
		'setup' => 'install.php',
		'data' => [],
		'settings' => [],
		'modules' => [],
		'nav' => ['upsert' => [[
			'key' => 'hook-forum', 'name' => '问答',
			'url' => 'forum.php?mod=forumdisplay&fid={fid:钩子版块}',
			'type' => 1, 'available' => 1,
		]]],
		'front' => null,
	];
	$hookResult = $executor->apply($hookManifest);
	$hookNav = reset($store->navs);
	$add('hook api writes setting and data', $hookResult['report']->ok() && (string)$store->settings['hook_flag'] === '1' && count($forumHandler->rows) === 1);
	$add('hook vars resolve placeholders', $hookNav['url'] === 'forum.php?mod=forumdisplay&fid=1');
	$executor->rollback($hookResult['journal']);
	$hiddenHookForum = $forumHandler->fetch(1);
	$add('hook rollback hides data and removes setting/nav', !array_key_exists('hook_flag', $store->settings) && !empty($hiddenHookForum) && (int)$hiddenHookForum['status'] === 0 && empty($store->navs));

	file_put_contents($hookDir.'/install.php', <<<'PHP'
<?php
$mode->setting('hook_a', '1');
throw new Exception('boom');
PHP
	);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'hook', ['data_registry' => $registry, 'mode_dir' => $hookDir]);
	$failedHook = $executor->apply($hookManifest);
	$add('hook failure is reported and rolled back', in_array('hook_failed', $failedHook['report']->codes(), true) && !array_key_exists('hook_a', $store->settings));

	$store = new mode_store_array();
	$executor = new mode_executor($store, 'hook', ['data_registry' => $registry, 'mode_dir' => $hookDir]);
	$missingHook = $executor->apply(['id' => 'hook', 'setup' => 'missing.php', 'settings' => [], 'modules' => [], 'nav' => [], 'front' => null]);
	$add('missing hook file is rejected', in_array('hook_not_found', $missingHook['report']->codes(), true));

	$forumHandler = new mode_data_test_handler('forum', 'fid', 'fid', 'name');
	$registry = new mode_data_registry(['forum' => $forumHandler]);
	$store = new mode_store_array();
	$executor = new mode_executor($store, 'hook', ['data_registry' => $registry, 'mode_dir' => $hookDir]);
	$previewHook = $executor->apply($hookManifest, true);
	$add('hook is skipped in dry run', in_array('hook_skipped_dry_run', $previewHook['report']->codes('notice'), true) && empty($forumHandler->rows));
	mode_check_rmdir($hookDir);

	// E5 基线 / 事务 / 回退
	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '1', 'blogstatus' => '0'];
	$store->navs[2] = ['id' => 2, 'name' => '论坛', 'url' => 'forum.php', 'type' => 0, 'available' => 1, 'displayorder' => 2];
	$snapshot = mode_baseline::capture($store);
	$add('baseline captures settings and navs', $snapshot['settings']['defaultindex']['value'] === 'forum.php' && !empty($snapshot['navs'][2]) && !empty($snapshot['navs_complete']));
	mode_baseline::save($store, $snapshot);
	$add('baseline persists', mode_baseline::exists($store));

	$store->settings['defaultindex'] = 'portal.php';
	$store->settings['styleid'] = '3';
	unset($store->navs[2]);
	$store->navs[9] = ['id' => 9, 'name' => '首页', 'url' => 'portal.php', 'type' => 1, 'available' => 1];
	$restoreReport = mode_baseline::restore($store, mode_baseline::load($store));
	$add('baseline restore resets settings', $restoreReport->ok() && $store->settings['defaultindex'] === 'forum.php' && (string)$store->settings['styleid'] === '1');
	$add('baseline restore repairs and removes navs', !empty($store->navs[2]) && !isset($store->navs[9]));

	$categoryClosed = false;
	$categorySnapshot = $snapshot;
	$categorySnapshot['portalcategories_complete'] = true;
	$categorySnapshot['portalcategories'] = [];
	mode_baseline::restore($store, $categorySnapshot, [
		'category_close' => function($ids) use (&$categoryClosed) {
			$categoryClosed = true;
		},
	]);
	$add('baseline restore hides extra portal categories', $categoryClosed);

	$defaults = mode_baseline::defaults();
	$add('baseline defaults match install values', $defaults['settings']['defaultindex']['value'] === 'forum.php' && empty($defaults['navs_complete']));

	$store = new mode_store_array();
	$journalEntry = mode_journal::push($store, ['mode' => 'demo', 'resources' => []]);
	$add('journal push assigns tx', !empty($journalEntry['tx']) && mode_journal::count($store) === 1);
	$add('journal last returns entry', (mode_journal::last($store)['tx'] ?? '') === $journalEntry['tx']);
	mode_journal::pop($store);
	$add('journal pop clears stack', mode_journal::count($store) === 0);

	$store = new mode_store_array();
	$ownershipJournal = ['tx' => 't1', 'mode' => 'a', 'resources' => [['key' => 'setting:x', 'type' => 'setting', 'before' => '0']]];
	mode_ownership::claim($store, $ownershipJournal);
	$add('ownership records base value', (mode_ownership::load($store)['setting:x']['base'] ?? null) === '0');
	$add('ownership detects conflict', count(mode_ownership::conflicts_keys($store, ['setting:x'], 'b')) === 1);
	mode_ownership::release($store, $ownershipJournal);
	$add('ownership release clears key', empty(mode_ownership::load($store)));

	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '1', 'blogstatus' => '0', 'close_leftinfo' => '0'];
	$store->navs[2] = ['id' => 2, 'name' => '论坛', 'url' => 'forum.php', 'type' => 0, 'available' => 1, 'displayorder' => 2];
	$store->nextNavId = 3;
	$state = new mode_state($store, ['cache_flush' => false]);
	$state->ensure_baseline();
	$stateManifest = [
		'id' => 'demo',
		'scope' => 'site',
		'settings' => ['close_leftinfo' => '1'],
		'modules' => [],
		'nav' => ['upsert' => [['key' => 'home', 'name' => '首页', 'url' => 'portal.php', 'type' => 1, 'available' => 1]]],
		'front' => ['type' => 'app', 'target' => 'portal.php'],
	];
	$stateApplied = $state->apply($stateManifest);
	$add('state apply succeeds and records journal', $stateApplied['report']->ok() && mode_journal::count($store) === 1 && ($store->settings['active_mode']['mode'] ?? '') === 'demo');
	$owned = mode_ownership::load($store);
	$add('state apply claims resource ownership', isset($owned['setting:close_leftinfo']) && isset($owned['front:defaultindex']) && !empty($owned['nav:key:home']));

	$stateReverted = $state->revert_last();
	$add('state revert restores values', $stateReverted['report']->ok() && (string)$store->settings['close_leftinfo'] === '0' && $store->settings['defaultindex'] === 'forum.php');
	$add('state revert clears journal ownership and active mode', mode_journal::count($store) === 0 && empty(mode_ownership::load($store)) && !isset($store->settings['active_mode']) && !isset($store->navs[3]));

	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '1'];
	$state = new mode_state($store, ['cache_flush' => false]);
	$state->ensure_baseline();
	$modeA = ['id' => 'a', 'scope' => 'site', 'settings' => ['demo_x' => '1'], 'modules' => [], 'nav' => [], 'front' => null];
	$modeB = ['id' => 'b', 'scope' => 'site', 'settings' => ['demo_x' => '2'], 'modules' => [], 'nav' => [], 'front' => null];
	$appliedA = $state->apply($modeA);
	$appliedB = $state->apply($modeB);
	$add('state detects ownership conflict before write', !$appliedB['report']->ok() && in_array('mode_resource_conflict', $appliedB['report']->codes(), true) && $store->settings['demo_x'] === '1' && mode_journal::count($store) === 1);

	$stateRestored = $state->restore_baseline();
	$add('restore baseline clears mode state', $stateRestored->ok() && !isset($store->settings['demo_x']) && mode_journal::count($store) === 0 && empty(mode_ownership::load($store)) && !isset($store->settings['active_mode']));

	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '1'];
	$forumHandler = new mode_data_test_handler('forum', 'fid', 'fid', 'name');
	$registry = new mode_data_registry(['forum' => $forumHandler]);
	$state = new mode_state($store, ['cache_flush' => false, 'data_registry' => $registry]);
	$state->ensure_baseline();
	$state->apply([
		'id' => 'qa',
		'settings' => [], 'modules' => [], 'nav' => [], 'front' => null,
		'data' => [['type' => 'forum', 'match' => ['name' => '问答'], 'attrs' => ['name' => '问答', 'type' => 'forum', 'status' => 1]]],
	]);
	$restoredWithData = $state->restore_baseline();
	$restoredForum = $forumHandler->fetch(1);
	$add('restore baseline hides data instead of deleting', $restoredWithData->ok() && !empty($restoredForum) && (int)$restoredForum['status'] === 0 && mode_journal::count($store) === 0);

	$store = new mode_store_array();
	$store->settings = [];
	$state = new mode_state($store, ['cache_flush' => false]);
	$store->set_setting('mode_lock', ['pid' => 999999, 'time' => time(), 'token' => 'x']);
	$add('lock blocks other process', !$state->acquire_lock());
	$store->delete_setting('mode_lock');
	$add('lock can be acquired when free', $state->acquire_lock() && $state->is_locked());
	$state->release_lock();
	$add('lock release clears state', !$state->is_locked());

	$store = new mode_store_array();
	$store->settings = [
		'defaultindex' => 'forum.php?mod=forumdisplay&fid=0',
		'styleid' => '3',
		'close_leftinfo' => '1',
		'blogstatus' => '0',
		'portalstatus' => '1',
		'forumportal' => ['navList' => [['from' => 'discuz_blog']]],
	];
	$store->navs[50] = ['id' => 50, 'name' => '首页', 'url' => 'forum.php?mod=forumdisplay&fid=0', 'type' => 1, 'identifier' => '', 'available' => 1];
	$state = new mode_state($store, ['cache_flush' => false]);
	$preview = $state->adopt_preview();
	$add('adopt detects blog mode', ($preview['mode'] ?? '') === 'blog' && !empty($preview['changes']));
	$committed = $state->adopt_commit($preview);
	$add('adopt writes baseline and journal', $committed['report']->ok() && mode_baseline::exists($store) && mode_journal::count($store) === 1 && ($store->settings['active_mode']['mode'] ?? '') === 'blog');
	$adoptRevert = $state->revert_last();
	$add('adopt rollback restores install defaults', $adoptRevert['report']->ok() && $store->settings['defaultindex'] === 'forum.php' && (string)$store->settings['styleid'] === '1' && !array_key_exists('forumportal', $store->settings) && !isset($store->navs[50]));

	$cacheRoot = mode_check_tempdir();
	@mkdir($cacheRoot.'/data/sysdata', 0777, true);
	@mkdir($cacheRoot.'/data/template', 0777, true);
	@mkdir($cacheRoot.'/data/cache', 0777, true);
	file_put_contents($cacheRoot.'/data/sysdata/cache_domain.php', '<?php return [];');
	file_put_contents($cacheRoot.'/data/template/1_demo.php', 'x');
	file_put_contents($cacheRoot.'/data/cache/style_1_common.css', 'x');
	$cacheResult = mode_cache::flush(['root' => $cacheRoot, 'updatecache' => false]);
	$add('cache flush removes domain and template files', !is_file($cacheRoot.'/data/sysdata/cache_domain.php') && !is_file($cacheRoot.'/data/template/1_demo.php') && !is_file($cacheRoot.'/data/cache/style_1_common.css') && count($cacheResult['removed']) >= 3);
	mode_check_rmdir($cacheRoot);

	$initialSettings = ['forumstatus' => '1', 'defaultindex' => 'forum.php', 'close_leftinfo' => '0'];
	$store = new mode_store_array();
	$store->settings = $initialSettings;
	$store->nextNavId = 3;
	$store->navs[2] = ['id' => 2, 'name' => '论坛', 'url' => 'forum.php', 'identifier' => '2', 'type' => 0, 'available' => 1, 'displayorder' => 0];
	$manifest = [
		'id' => 'demo',
		'settings' => ['close_leftinfo' => '1', 'forumportal' => ['navList' => [['from' => 'demo']]]],
		'replaceSettings' => ['forumportal'],
		'modules' => ['forum' => 1],
		'nav' => [
			'enable' => [['id' => 2]],
			'upsert' => [['key' => 'home', 'name' => '首页', 'url' => 'forum.php?mod=forumdisplay&fid=0', 'type' => 1, 'available' => 1]],
		],
		'front' => ['type' => 'app', 'target' => 'forum.php?mod=forumdisplay&fid=0'],
	];
	$executor = new mode_executor($store, 'demo', []);
	$result = $executor->apply($manifest);
	$add('executor applies manifest', $result['report']->ok() && !empty($result['journal']['resources']));
	$add('executor journal covers all resources', count($result['journal']['resources']) === 6, 'count='.count($result['journal']['resources'] ?? []));
	$add('executor writes settings and front', $store->settings['close_leftinfo'] === '1' && $store->settings['defaultindex'] === 'forum.php?mod=forumdisplay&fid=0');
	$add('executor creates nav entry', count($store->navs) === 2 && $store->navs[3]['identifier'] === 'mode_home');

	$rollback = $executor->rollback($result['journal']);
	$add('executor rollback reports ok', $rollback->ok());
	$add('executor rollback restores settings', mode_store::values_equal($initialSettings, $store->settings));
	$add('executor rollback removes created nav', array_keys($store->navs) === [2]);

	$store = new mode_store_array();
	$store->settings = ['a' => '0', 'b' => '0'];
	$store->failOn = ['set:b'];
	$executor = new mode_executor($store, 'fail', []);
	$result = $executor->apply(['id' => 'fail', 'settings' => ['a' => '1', 'b' => '1'], 'modules' => [], 'nav' => [], 'front' => null]);
	$add('executor rolls back on failure', !$result['report']->ok() && !empty($result['rolled_back']) && $store->settings['a'] === '0' && $store->settings['b'] === '0');

	$store = new mode_store_array();
	$store->settings = ['a' => '0'];
	$executor = new mode_executor($store, 'dry', []);
	$result = $executor->apply(['id' => 'dry', 'settings' => ['a' => '1'], 'modules' => [], 'nav' => [], 'front' => null], true);
	$add('executor dry run does not write', !empty($result['dry_run']) && $store->settings['a'] === '0');

	$store = new mode_store_array();
	$store->settings = ['a' => '0'];
	$executor = new mode_executor($store, 'verify', []);
	$result = $executor->apply(['id' => 'verify', 'settings' => ['a' => '1'], 'modules' => [], 'nav' => [], 'front' => null]);
	$store->settings['a'] = '9';
	$verify = $executor->verify($result['resources']);
	$add('executor detects verification mismatch', in_array('verify_setting_mismatch', $verify->codes(), true));

	$temp = mode_check_tempdir();
	$tempRoot = $temp.'/upload/mode/';
	@mkdir($tempRoot.'demo', 0777, true);
	@mkdir($tempRoot.'broken', 0777, true);
	@mkdir($temp.'/upload/data/sysdata', 0777, true);
	file_put_contents($tempRoot.'demo/mode.json', json_encode($valid, JSON_UNESCAPED_UNICODE));
	file_put_contents($tempRoot.'broken/mode.json', '{');
	$items = mode_registry::scan($tempRoot);
	$add('registry scan returns all directories', count($items) === 2, 'count='.count($items));
	$add('registry marks valid manifest', !empty($items['demo']['valid']));
	$add('registry marks invalid manifest', empty($items['broken']['valid']) && !empty($items['broken']['errors']));

	$loaded = mode_registry::load($tempRoot, true);
	$cacheFile = mode_registry::cache_file($tempRoot);
	$add('registry cache is written', is_file($cacheFile), $cacheFile);
	$loadedAgain = mode_registry::load($tempRoot, true);
	$add('registry cache is reused', count($loadedAgain) === count($loaded));
	$add('registry get returns item', !empty(mode_registry::get('demo', $tempRoot)));

	mode_registry::clear($tempRoot);
	mode_check_rmdir($temp);

	$failed = 0;
	echo "Mode self-test\n\n";
	foreach($tests as $test) {
		if($test['pass']) {
			echo "[PASS] {$test['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$test['name']}";
			if($test['detail'] !== '') {
				echo " ({$test['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($tests) - $failed).'/'.count($tests)." passed\n";
	return $failed > 0 ? 1 : 0;
}

function mode_check_tempdir() {
	$dir = sys_get_temp_dir().'/dxmode_'.bin2hex(random_bytes(4));
	@mkdir($dir, 0777, true);
	return rtrim(str_replace('\\', '/', $dir), '/');
}

function mode_check_rmdir($dir) {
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
				mode_check_rmdir($path);
			} else {
				@unlink($path);
			}
		}
		closedir($handle);
	}
	@rmdir($dir);
}

/**
 * 皮肤包审计：检查风格 JSON 是否混入模式语义字段
 *
 * 皮肤只负责外观；defaultindex / forumportal / setting 等应由 mode.json 声明。
 */
function mode_check_skin_audit($base, $json = false) {
	$root = rtrim(str_replace('\\', '/', $base), '/').'/template/';
	$modeFields = [
		'defaultindex', 'forumportal', 'setting', 'settings', 'replaceSettings',
		'mode', 'modules', 'nav', 'front', 'data', 'teardown', 'requires',
	];
	$items = [];
	$warnings = 0;
	$errors = 0;
	foreach((array)glob($root.'*', GLOB_ONLYDIR) as $dir) {
		foreach((array)glob($dir.'/discuz_style_*.json') as $file) {
			$rel = ltrim(str_replace('\\', '/', substr($file, strlen($base))), '/');
			$raw = json_decode((string)file_get_contents($file), true);
			if(!is_array($raw)) {
				$errors++;
				$items[] = ['file' => $rel, 'error' => 'invalid json'];
				continue;
			}
			$data = isset($raw['Data']) && is_array($raw['Data']) ? $raw['Data'] : $raw;
			$found = [];
			foreach($modeFields as $field) {
				if(array_key_exists($field, $data)) {
					$found[] = $field;
				}
			}
			if($found) {
				$warnings++;
			}
			$items[] = [
				'file' => $rel,
				'name' => $data['name'] ?? '',
				'mode_fields' => $found,
			];
		}
	}

	if($json) {
		echo json_encode(['items' => $items, 'summary' => ['skins' => count($items), 'with_mode_fields' => $warnings, 'errors' => $errors]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
	} else {
		echo "Skin package audit\n";
		echo "Root: {$root}\n\n";
		foreach($items as $item) {
			if(!empty($item['error'])) {
				echo "[FAIL] {$item['file']}: {$item['error']}\n";
				continue;
			}
			$status = $item['mode_fields'] ? 'WARN' : 'OK';
			echo "[{$status}] {$item['file']}";
			if($item['name'] !== '') {
				echo ' ('.$item['name'].')';
			}
			echo "\n";
			if($item['mode_fields']) {
				echo '    mode fields: '.implode(', ', $item['mode_fields'])."\n";
			}
		}
		if(!$items) {
			echo "(no skin package found)\n";
		}
		echo "\nSummary: ".count($items)." skin(s), {$warnings} with mode fields, {$errors} error(s)\n";
	}
	return $errors > 0 ? 1 : 0;
}

/**
 * E7-03：blog 模式与旧风格包等效性对比
 */
function mode_check_compare_blog($base, $json = false) {
	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$manifestReport = mode_manifest::parse_file($base.'/mode/blog/mode.json', 'blog');
	$manifest = is_array($manifestReport->data) ? $manifestReport->data : [];
	$add('blog manifest is valid', $manifestReport->ok());

	$skinRaw = json_decode((string)file_get_contents($base.'/template/discuz_blog/discuz_style_discuz_blog.json'), true);
	$skinData = is_array($skinRaw) && isset($skinRaw['Data']) && is_array($skinRaw['Data']) ? $skinRaw['Data'] : [];

	$add('front target equals old defaultindex', ($manifest['front']['target'] ?? '') === 'forum.php?mod=forumdisplay&fid=0');
	$add('skin points to discuz_blog with assign', ($manifest['skin']['dir'] ?? '') === 'discuz_blog' && !empty($manifest['skin']['assign']));
	$add('forum module is enabled', (int)($manifest['modules']['forum'] ?? 0) === 1);

	$expectedSettings = [
		'close_leftinfo' => '1',
		'close_leftinfo_userctrl' => '0',
		'forumallowside' => '0',
		'allowwidthauto' => '1',
		'switchwidthauto' => '0',
	];
	$settingsOk = true;
	foreach($expectedSettings as $key => $value) {
		if(!array_key_exists($key, (array)($manifest['settings'] ?? [])) || (string)$manifest['settings'][$key] !== $value) {
			$settingsOk = false;
		}
	}
	$add('layout settings match old setting block', $settingsOk);

	$portal = $manifest['settings']['forumportal']['navList']['discuz_blog'] ?? [];
	$add('forumportal entry is preserved', ($portal['from'] ?? '') === 'discuz_blog' && ($portal['name'] ?? '') === 'Discuz! 博客' && (string)($portal['allow'] ?? '') === '1');

	$nav = $manifest['nav']['upsert'][0] ?? [];
	$add('home nav points to blog front', ($nav['key'] ?? '') === 'home' && ($nav['url'] ?? '') === 'forum.php?mod=forumdisplay&fid=0');

	$add('skin json no longer carries mode fields', !array_key_exists('defaultindex', $skinData) && !array_key_exists('forumportal', $skinData) && !array_key_exists('setting', $skinData));

	$diyNames = [];
	foreach((array)($skinData['diy'] ?? []) as $diy) {
		$diyNames[] = $diy['tplname'] ?? '';
	}
	sort($diyNames);
	$expectedDiy = ['forum/forumdisplay', 'forum/index_portal', 'forum/viewthread'];
	sort($expectedDiy);
	$add('DIY templates are preserved', $diyNames === $expectedDiy, implode(',', $diyNames));

	$store = new mode_store_array();
	$store->navs[2] = ['id' => 2, 'name' => '论坛', 'url' => 'forum.php', 'type' => 0, 'available' => 1, 'displayorder' => 2];
	$executor = new mode_executor($store, 'blog', [
		'data_registry' => new mode_data_registry([]),
		'skin' => ['install' => false, 'style_lookup' => function($dir) {
			return 1;
		}],
		'mode_dir' => $base.'/mode/blog',
	]);
	$dry = $executor->apply($manifest, true);
	$types = [];
	foreach((array)($dry['resources'] ?? []) as $resource) {
		$types[$resource->type] = ($types[$resource->type] ?? 0) + 1;
	}
	$add('executor dry run has no errors', $dry['report']->ok(), implode(',', $dry['report']->codes()));
	$add('resource mix matches old flow', ($types['setting'] ?? 0) === 6 && ($types['module'] ?? 0) === 1 && ($types['nav'] ?? 0) === 2 && ($types['skin'] ?? 0) === 1 && ($types['front'] ?? 0) === 1, json_encode($types));

	$failed = 0;
	if($json) {
		echo json_encode(['checks' => $checks], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
	} else {
		echo "Blog mode comparison\n\n";
		foreach($checks as $check) {
			if($check['pass']) {
				echo "[PASS] {$check['name']}\n";
			} else {
				$failed++;
				echo "[FAIL] {$check['name']}";
				if($check['detail'] !== '') {
					echo " ({$check['detail']})";
				}
				echo "\n";
			}
		}
		echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	}
	return $failed > 0 ? 1 : 0;
}

/**
 * E7-04：旧站接管演练（内存模拟博客模式站点）
 */
function mode_check_adopt_drill() {
	$store = new mode_store_array();
	$store->settings = [
		'defaultindex' => 'forum.php?mod=forumdisplay&fid=0',
		'styleid' => '3',
		'close_leftinfo' => '1',
		'blogstatus' => '0',
		'portalstatus' => '1',
		'forumportal' => ['navList' => ['discuz_blog' => ['from' => 'discuz_blog', 'name' => 'Discuz! 博客']]],
	];
	$store->navs[50] = ['id' => 50, 'name' => '首页', 'url' => 'forum.php?mod=forumdisplay&fid=0', 'type' => 1, 'identifier' => '', 'available' => 1];

	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$state = new mode_state($store, ['cache_flush' => false]);
	$preview = $state->adopt_preview();
	$add('detect blog mode', ($preview['mode'] ?? '') === 'blog');
	$add('diff is not empty', !empty($preview['changes']));

	$committed = $state->adopt_commit($preview);
	$add('adopt commits baseline', $committed['report']->ok() && mode_baseline::exists($store));
	$add('adopt creates one journal entry', mode_journal::count($store) === 1);
	$add('active mode becomes blog', ($store->settings['active_mode']['mode'] ?? '') === 'blog');

	$reverted = $state->revert_last();
	$add('revert succeeds', $reverted['report']->ok());
	$add('default index restored', ($store->settings['defaultindex'] ?? '') === 'forum.php', (string)($store->settings['defaultindex'] ?? ''));
	$add('style id restored', (string)($store->settings['styleid'] ?? '') === '1', (string)($store->settings['styleid'] ?? ''));
	$add('forumportal removed', !array_key_exists('forumportal', $store->settings));
	$add('mode nav removed', !isset($store->navs[50]));
	$add('journal cleared', mode_journal::count($store) === 0);

	$failed = 0;
	echo "Adopt drill\n\n";
	foreach($checks as $check) {
		if($check['pass']) {
			echo "[PASS] {$check['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$check['name']}";
			if($check['detail'] !== '') {
				echo " ({$check['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	return $failed > 0 ? 1 : 0;
}

/**
 * E9-03：无皮肤模式专项验证（qa / knowledge）
 */
function mode_check_no_skin_drill($base) {
	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$qaReport = mode_manifest::parse_file($base.'/mode/qa/mode.json', 'qa');
	$qa = $qaReport->data;
	$add('qa manifest is valid', $qaReport->ok());

	$forumHandler = new mode_data_test_handler('forum', 'fid', 'fid', 'name');
	$registry = new mode_data_registry(['forum' => $forumHandler]);
	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '4', 'styleid2' => '4'];
	$store->nextNavId = 10;
	$store->navs[2] = ['id' => 2, 'name' => '论坛', 'url' => 'forum.php', 'type' => 0, 'available' => 1];
	$store->navs[9] = ['id' => 9, 'name' => '导读', 'url' => 'forum.php?mod=guide', 'type' => 0, 'available' => 0];
	$executor = new mode_executor($store, 'qa', ['data_registry' => $registry]);
	$qaResult = $executor->apply($qa);
	$qaNav = null;
	foreach($store->navs as $row) {
		if(($row['identifier'] ?? '') === 'mode_qa') {
			$qaNav = $row;
		}
	}
	$hasSkinResource = false;
	foreach((array)($qaResult['resources'] ?? []) as $resource) {
		if($resource->type === 'skin') {
			$hasSkinResource = true;
		}
	}
	$add('qa applies without skin resource', $qaResult['report']->ok() && !$hasSkinResource);
	$add('qa creates forum and resolves front', $qaResult['report']->ok() && $store->settings['defaultindex'] === 'forum.php?mod=forumdisplay&fid=1' && count($forumHandler->rows) === 1);
	$add('qa nav uses resolved fid', $qaNav && $qaNav['url'] === 'forum.php?mod=forumdisplay&fid=1');
	$add('qa keeps style ids untouched', (string)$store->settings['styleid'] === '4' && (string)$store->settings['styleid2'] === '4');

	$qaRollback = $executor->rollback($qaResult['journal']);
	$qaNavLeft = false;
	foreach($store->navs as $row) {
		if(($row['identifier'] ?? '') === 'mode_qa') {
			$qaNavLeft = true;
		}
	}
	$qaHidden = $forumHandler->fetch(1);
	$add('qa rollback hides board without touching style', $qaRollback->ok() && $store->settings['defaultindex'] === 'forum.php' && !empty($qaHidden) && (int)$qaHidden['status'] === 0 && !$qaNavLeft && (string)$store->settings['styleid'] === '4');
	$qaReapplied = $executor->apply($qa);
	$qaReactivated = $forumHandler->fetch(1);
	$add('qa reapply reactivates existing board', $qaReapplied['report']->ok() && count($forumHandler->rows) === 1 && (int)$qaReactivated['status'] === 1 && $store->settings['defaultindex'] === 'forum.php?mod=forumdisplay&fid=1');

	$knowledgeReport = mode_manifest::parse_file($base.'/mode/knowledge/mode.json', 'knowledge');
	$knowledge = $knowledgeReport->data;
	$add('knowledge manifest is valid', $knowledgeReport->ok());

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '4', 'styleid2' => '4'];
	$store->nextNavId = 3;
	$store->navs[1] = ['id' => 1, 'name' => '门户', 'url' => 'portal.php', 'type' => 0, 'available' => 0];
	$executor = new mode_executor($store, 'knowledge', ['data_registry' => $registry]);
	$knowledgeResult = $executor->apply($knowledge);
	$channelNav = null;
	foreach($store->navs as $row) {
		if((int)($row['type'] ?? 0) === 4) {
			$channelNav = $row;
		}
	}
	$knowledgeHasSkin = false;
	foreach((array)($knowledgeResult['resources'] ?? []) as $resource) {
		if($resource->type === 'skin') {
			$knowledgeHasSkin = true;
		}
	}
	$add('knowledge applies without skin resource', $knowledgeResult['report']->ok() && !$knowledgeHasSkin);
	$add('knowledge creates channel and resolves front', $knowledgeResult['report']->ok() && $store->settings['defaultindex'] === 'portal.php?mod=list&catid=1' && count($portalHandler->rows) === 1);
	$add('knowledge channel nav uses catid placeholder', $channelNav && (string)$channelNav['identifier'] === '1' && $channelNav['url'] === 'portal.php?mod=list&catid=1');
	$add('knowledge keeps style ids untouched', (string)$store->settings['styleid'] === '4' && (string)$store->settings['styleid2'] === '4');

	$knowledgeRollback = $executor->rollback($knowledgeResult['journal']);
	$channelLeft = false;
	foreach($store->navs as $row) {
		if((int)($row['type'] ?? 0) === 4) {
			$channelLeft = true;
		}
	}
	$knowledgeHidden = $portalHandler->fetch(1);
	$add('knowledge rollback hides channel without touching style', $knowledgeRollback->ok() && $store->settings['defaultindex'] === 'forum.php' && !empty($knowledgeHidden) && (int)$knowledgeHidden['closed'] === 1 && !$channelLeft && (string)$store->settings['styleid'] === '4');
	$knowledgeReapplied = $executor->apply($knowledge);
	$knowledgeReactivated = $portalHandler->fetch(1);
	$add('knowledge reapply reactivates existing channel', $knowledgeReapplied['report']->ok() && count($portalHandler->rows) === 1 && (int)$knowledgeReactivated['closed'] === 0 && $store->settings['defaultindex'] === 'portal.php?mod=list&catid=1');

	$failed = 0;
	echo "No-skin mode drill\n\n";
	foreach($checks as $check) {
		if($check['pass']) {
			echo "[PASS] {$check['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$check['name']}";
			if($check['detail'] !== '') {
				echo " ({$check['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	return $failed > 0 ? 1 : 0;
}

/**
 * E8 门户专项验证：频道 + 导航 + 皮肤 + 首页 + 回退
 */
function mode_check_portal_drill($base) {
	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$report = mode_manifest::parse_file($base.'/mode/portal/mode.json', 'portal');
	$manifest = $report->data;
	$add('portal manifest is valid', $report->ok());

	$portalHandler = new mode_data_test_handler('portalcategory', 'catid', 'catid', 'catname');
	$registry = new mode_data_registry(['portalcategory' => $portalHandler]);
	$store = new mode_store_array();
	$store->settings = [
		'defaultindex' => 'forum.php',
		'styleid' => '2',
		'styleid2' => '2',
		'mobile' => ['portal' => ['catnav' => 0, 'wzpicture' => 0, 'wzlist' => 0, 'other' => 1], 'register' => 1],
	];
	$store->nextNavId = 3;
	$store->navs[1] = ['id' => 1, 'name' => '门户', 'url' => 'portal.php', 'type' => 0, 'available' => 0];
	$store->navs[2] = ['id' => 2, 'name' => '论坛', 'url' => 'forum.php', 'type' => 0, 'available' => 1];

	$executor = new mode_executor($store, 'portal', [
		'data_registry' => $registry,
		'skin' => [
			'installer' => function($dir) {
				return $dir === 'discuz_portal' ? 7 : 0;
			},
			'style_lookup' => function($dir) {
				return $dir === 'discuz_portal' ? 7 : 0;
			},
		],
	]);
	$result = $executor->apply($manifest);
	$channelNav = null;
	foreach($store->navs as $row) {
		if((int)($row['type'] ?? 0) === 4) {
			$channelNav = $row;
		}
	}
	$add('portal applies channel, front and skin', $result['report']->ok() && $store->settings['defaultindex'] === 'portal.php' && count($portalHandler->rows) === 1 && (string)$store->settings['styleid'] === '7' && (string)$store->settings['styleid2'] === '7');
	$add('portal channel nav resolves catid', $channelNav && (string)$channelNav['identifier'] === '1' && $channelNav['url'] === 'portal.php?mod=list&catid=1');
	$add('portal mobile settings merge', (int)$store->settings['mobile']['portal']['catnav'] === 1 && (int)$store->settings['mobile']['portal']['wzlist'] === 1 && (int)$store->settings['mobile']['portal']['other'] === 1 && (int)$store->settings['mobile']['register'] === 1);

	$rollback = $executor->rollback($result['journal']);
	$channelLeft = false;
	foreach($store->navs as $row) {
		if((int)($row['type'] ?? 0) === 4) {
			$channelLeft = true;
		}
	}
	$portalHidden = $portalHandler->fetch(1);
	$add('portal rollback hides channel and restores state', $rollback->ok() && $store->settings['defaultindex'] === 'forum.php' && !empty($portalHidden) && (int)$portalHidden['closed'] === 1 && !$channelLeft && (string)$store->settings['styleid'] === '2' && (string)$store->settings['styleid2'] === '2');
	$add('portal rollback restores mobile settings', (int)$store->settings['mobile']['portal']['catnav'] === 0 && (int)$store->settings['mobile']['portal']['other'] === 1 && (int)$store->settings['mobile']['register'] === 1);
	$portalReapplied = $executor->apply($manifest);
	$portalReactivated = $portalHandler->fetch(1);
	$add('portal reapply reactivates existing channel', $portalReapplied['report']->ok() && count($portalHandler->rows) === 1 && (int)$portalReactivated['closed'] === 0 && $store->settings['defaultindex'] === 'portal.php');

	$failed = 0;
	echo "Portal mode drill\n\n";
	foreach($checks as $check) {
		if($check['pass']) {
			echo "[PASS] {$check['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$check['name']}";
			if($check['detail'] !== '') {
				echo " ({$check['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	return $failed > 0 ? 1 : 0;
}

/**
 * house 应用模式验证：安装状态、导航、首页与回退
 */
function mode_check_house_drill($base) {
	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$report = mode_manifest::parse_file($base.'/mode/house/mode.json', 'house');
	$manifest = $report->data;
	$add('house manifest is valid', $report->ok());

	$raw = json_decode((string)file_get_contents($base.'/mode/house/mode.json'), true);
	$raw['id'] = 'house_app';
	$raw['requires']['apps'] = ['house'];
	$parsed = mode_manifest::parse_string(json_encode($raw), 'house_app');
	$add('app requirement accepts id shorthand', $parsed->ok() && ($parsed->data['requires']['apps'][0]['id'] ?? '') === 'house');
	$add('app requirement keeps name and install url', ($manifest['requires']['apps'][0]['name'] ?? '') === '房产' && ($manifest['requires']['apps'][0]['install'] ?? '') === 'admin.php?app=admin&platform=system&action=mitframe');

	$notInstalled = new mode_precheck(['table_exists' => function($table) {
		return false;
	}]);
	$add('house requires installed app', in_array('precheck_app_not_installed', $notInstalled->check($manifest)->codes(), true));

	$installed = new mode_precheck(['table_exists' => function($table) {
		return $table === 'house_setting';
	}]);
	$add('house passes when app is installed', $installed->check($manifest)->ok());

	$missingApp = $manifest;
	$missingApp['front']['target'] = 'index.php?app=missing_app';
	$missingApp['requires']['apps'] = [['id' => 'missing_app']];
	$add('missing source/app directory is rejected', in_array('precheck_app_missing', $installed->check($missingApp)->codes(), true));

	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '4', 'styleid2' => '4'];
	$store->navs[8] = ['id' => 8, 'name' => '房产', 'title' => '房产', 'url' => 'index.php?app=house', 'identifier' => 'mitframe_house', 'type' => 0, 'navtype' => 0, 'available' => 1, 'displayorder' => 0];
	$executor = new mode_executor($store, 'house', ['data_registry' => new mode_data_registry([])]);
	$result = $executor->apply($manifest);
	$add('house sets app front and keeps style', $result['report']->ok() && $store->settings['defaultindex'] === 'index.php?app=house' && (string)$store->settings['styleid'] === '4' && (string)$store->settings['styleid2'] === '4');
	$add('house reuses installed navigation', isset($store->navs[8]) && (int)$store->navs[8]['displayorder'] === 2 && $store->navs[8]['identifier'] === 'mitframe_house');

	$rollback = $executor->rollback($result['journal']);
	$add('house rollback restores front and nav', $rollback->ok() && $store->settings['defaultindex'] === 'forum.php' && (int)$store->navs[8]['displayorder'] === 0);

	$failed = 0;
	echo "House app drill\n\n";
	foreach($checks as $check) {
		if($check['pass']) {
			echo "[PASS] {$check['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$check['name']}";
			if($check['detail'] !== '') {
				echo " ({$check['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	return $failed > 0 ? 1 : 0;
}

/**
 * 插件作为站点首页的模式验证：依赖、前端、导航与回退
 */
function mode_check_plugin_drill($base) {
	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$raw = [
		'id' => 'plugindemo',
		'name' => '插件模式',
		'version' => '1.0.0',
		'scope' => 'site',
		'front' => ['type' => 'plugin', 'target' => 'plugin.php?id=demo:index'],
		'skin' => null,
		'modules' => [],
		'nav' => ['upsert' => [[
			'key' => 'plugin-demo',
			'name' => '演示',
			'url' => 'plugin.php?id=demo:index',
			'identifier' => 'demo',
			'type' => 3,
			'navtype' => 0,
			'available' => 1,
		]]],
		'requires' => ['plugins' => [['id' => 'demo', 'module' => 'index', 'name' => '演示插件']]],
	];
	$parsed = mode_manifest::parse_string(json_encode($raw), 'plugindemo');
	$manifest = $parsed->data;
	$add('plugin mode manifest is valid', $parsed->ok());
	$add('plugin requirement keeps name and module', ($manifest['requires']['plugins'][0]['name'] ?? '') === '演示插件' && ($manifest['requires']['plugins'][0]['module'] ?? '') === 'index');

	$notInstalled = new mode_precheck(['plugin_available' => function($identifier) {
		return false;
	}]);
	$pluginReport = $notInstalled->check($manifest);
	$add('missing plugin is rejected', in_array('precheck_plugin_missing', $pluginReport->codes(), true));
	$pluginNameFound = false;
	foreach((array)$pluginReport->errors as $error) {
		if(($error['context']['name'] ?? '') === '演示插件') {
			$pluginNameFound = true;
		}
	}
	$add('missing plugin error carries display name', $pluginNameFound);

	$installed = new mode_precheck([
		'plugin_available' => function($identifier) {
			return $identifier === 'demo';
		},
		'plugin_module' => function($identifier, $module) {
			return ['adminid' => 0];
		},
	]);
	$add('installed plugin passes precheck', $installed->check($manifest)->ok());

	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '3'];
	$executor = new mode_executor($store, 'plugindemo', ['data_registry' => new mode_data_registry([])]);
	$result = $executor->apply($manifest);
	$pluginNav = null;
	foreach($store->navs as $row) {
		if((int)($row['type'] ?? 0) === 3) {
			$pluginNav = $row;
		}
	}
	$add('plugin mode sets front and creates nav', $result['report']->ok() && $store->settings['defaultindex'] === 'plugin.php?id=demo:index' && $pluginNav && (string)$pluginNav['identifier'] === 'demo');
	$rollback = $executor->rollback($result['journal']);
	$add('plugin mode rollback restores front and nav', $rollback->ok() && $store->settings['defaultindex'] === 'forum.php' && empty($store->navs));

	$failed = 0;
	echo "Plugin app drill\n\n";
	foreach($checks as $check) {
		if($check['pass']) {
			echo "[PASS] {$check['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$check['name']}";
			if($check['detail'] !== '') {
				echo " ({$check['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	return $failed > 0 ? 1 : 0;
}

/**
 * appshot 插件模式验证：插件依赖、插件首页、导航与回退
 */
function mode_check_appshot_drill($base) {
	$checks = [];
	$add = function($name, $ok, $detail = '') use (&$checks) {
		$checks[] = ['name' => $name, 'pass' => (bool)$ok, 'detail' => $detail];
	};

	$report = mode_manifest::parse_file($base.'/mode/appshot/mode.json', 'appshot');
	$manifest = $report->data;
	$add('appshot manifest is valid', $report->ok());
	$add('appshot requires plugin and module', ($manifest['requires']['plugins'][0]['id'] ?? '') === 'appshot' && ($manifest['requires']['plugins'][0]['module'] ?? '') === 'appshot');

	$notInstalled = new mode_precheck(['plugin_available' => function($identifier) {
		return false;
	}]);
	$pluginReport = $notInstalled->check($manifest);
	$add('appshot missing plugin is rejected', in_array('precheck_plugin_missing', $pluginReport->codes(), true));

	$installed = new mode_precheck([
		'plugin_available' => function($identifier) {
			return $identifier === 'appshot';
		},
		'plugin_module' => function($identifier, $module) {
			return ['adminid' => 0];
		},
	]);
	$add('appshot installed plugin passes precheck', $installed->check($manifest)->ok());

	$store = new mode_store_array();
	$store->settings = ['defaultindex' => 'forum.php', 'styleid' => '2'];
	$executor = new mode_executor($store, 'appshot', ['data_registry' => new mode_data_registry([])]);
	$result = $executor->apply($manifest);
	$appshotNav = null;
	foreach($store->navs as $row) {
		if((int)($row['type'] ?? 0) === 3) {
			$appshotNav = $row;
		}
	}
	$add('appshot sets plugin front and nav', $result['report']->ok() && $store->settings['defaultindex'] === 'plugin.php?id=appshot:appshot' && $appshotNav && (string)$appshotNav['identifier'] === 'appshot');

	$rollback = $executor->rollback($result['journal']);
	$add('appshot rollback restores front and nav', $rollback->ok() && $store->settings['defaultindex'] === 'forum.php' && empty($store->navs));

	$failed = 0;
	echo "Appshot plugin mode drill\n\n";
	foreach($checks as $check) {
		if($check['pass']) {
			echo "[PASS] {$check['name']}\n";
		} else {
			$failed++;
			echo "[FAIL] {$check['name']}";
			if($check['detail'] !== '') {
				echo " ({$check['detail']})";
			}
			echo "\n";
		}
	}
	echo "\n".(count($checks) - $failed).'/'.count($checks)." passed\n";
	return $failed > 0 ? 1 : 0;
}

/**
 * 内存存储实现，仅用于自检与单元测试
 */
class mode_store_array extends mode_store {

	public $settings = [];
	public $navs = [];
	public $nextNavId = 1;
	public $failOn = [];

	public function get_setting($key) {
		return array_key_exists($key, $this->settings) ? $this->settings[$key] : null;
	}

	public function set_setting($key, $value) {
		if(in_array('set:'.$key, $this->failOn, true)) {
			throw new RuntimeException('forced failure on '.$key);
		}
		$this->settings[$key] = $value;
		return true;
	}

	public function delete_setting($key) {
		unset($this->settings[$key]);
		return true;
	}

	public function get_nav($id) {
		$id = (int)$id;
		return isset($this->navs[$id]) ? $this->navs[$id] : [];
	}

	public function find_navs($selector) {
		$rows = [];
		foreach($this->navs as $row) {
			if(isset($selector['id']) && (int)$row['id'] !== (int)$selector['id']) {
				continue;
			}
			if(isset($selector['key']) && (string)($row['identifier'] ?? '') !== $this->nav_key_identifier($selector['key'])) {
				continue;
			}
			if(isset($selector['identifier']) && (string)($row['identifier'] ?? '') !== (string)$selector['identifier']) {
				continue;
			}
			if(isset($selector['type']) && (int)($row['type'] ?? 0) !== (int)$selector['type']) {
				continue;
			}
			if(isset($selector['url']) && (string)($row['url'] ?? '') !== (string)$selector['url']) {
				continue;
			}
			if(isset($selector['channel']) && ((int)($row['type'] ?? 0) !== 4 || (string)($row['identifier'] ?? '') !== (string)$selector['channel'])) {
				continue;
			}
			if(isset($selector['plugin']) && ((int)($row['type'] ?? 0) !== 3 || (string)($row['identifier'] ?? '') !== (string)$selector['plugin'])) {
				continue;
			}
			$rows[(int)$row['id']] = $row;
		}
		return $rows;
	}

	public function insert_nav($data) {
		$id = $this->nextNavId++;
		$data['id'] = $id;
		$this->navs[$id] = $data;
		return $id;
	}

	public function insert_nav_with_id($id, $data) {
		$id = (int)$id;
		$data['id'] = $id;
		$this->navs[$id] = $data;
		return $id;
	}

	public function all_navs() {
		$navs = $this->navs;
		ksort($navs);
		return $navs;
	}

	public function update_nav($id, $data) {
		$id = (int)$id;
		unset($data['id']);
		$this->navs[$id] = array_merge($this->navs[$id] ?? [], $data);
		return true;
	}

	public function delete_nav($id) {
		unset($this->navs[(int)$id]);
		return true;
	}
}

/**
 * 内存数据处理器，仅用于自检
 */
class mode_data_test_handler extends mode_data_handler {

	public $typeName;
	public $pk;
	public $varPrefix;
	public $nameKey;
	public $allowCreate;
	public $rows = [];
	public $nextId = 1;

	public function __construct($type, $pk, $varPrefix, $nameKey = '', $allowCreate = true) {
		$this->typeName = $type;
		$this->pk = $pk;
		$this->varPrefix = $varPrefix;
		$this->nameKey = $nameKey;
		$this->allowCreate = $allowCreate;
	}

	public function type() {
		return $this->typeName;
	}

	public function primary_key() {
		return $this->pk;
	}

	public function find($operation) {
		$match = $operation['match'] ?? [];
		foreach($this->rows as $row) {
			$ok = true;
			foreach($match as $key => $value) {
				if(!array_key_exists($key, $row) || (string)$row[$key] !== (string)$value) {
					$ok = false;
					break;
				}
			}
			if($ok) {
				return $row;
			}
		}
		return [];
	}

	public function fetch($id) {
		foreach($this->rows as $row) {
			if((int)$row[$this->pk] === (int)$id) {
				return $row;
			}
		}
		return [];
	}

	public function create($operation, $vars = []) {
		if(!$this->allowCreate) {
			return [];
		}
		$row = $operation['attrs'] ?? [];
		$row[$this->pk] = $this->nextId++;
		if(!empty($operation['field'])) {
			$row['_field'] = $operation['field'];
		}
		$this->rows[] = $row;
		return $row;
	}

	public function update($id, $operation, $vars = []) {
		foreach($this->rows as $index => $row) {
			if((int)$row[$this->pk] === (int)$id) {
				$row = array_merge($row, $operation['attrs'] ?? []);
				if(!empty($operation['field'])) {
					$row['_field'] = array_merge($row['_field'] ?? [], $operation['field']);
				}
				$this->rows[$index] = $row;
				return true;
			}
		}
		return false;
	}

	public function restore($id, $snapshot) {
		foreach($this->rows as $index => $row) {
			if((int)$row[$this->pk] === (int)$id) {
				$this->rows[$index] = $snapshot;
				return true;
			}
		}
		return false;
	}

	public function deactivate($id) {
		foreach($this->rows as $index => $row) {
			if((int)$row[$this->pk] === (int)$id) {
				if($this->typeName === 'portalcategory') {
					$row['closed'] = 1;
				} else {
					$row['status'] = 0;
				}
				$this->rows[$index] = $row;
				return true;
			}
		}
		return false;
	}

	public function delete($id) {
		foreach($this->rows as $index => $row) {
			if((int)$row[$this->pk] === (int)$id) {
				unset($this->rows[$index]);
				$this->rows = array_values($this->rows);
				return true;
			}
		}
		return false;
	}

	public function var_map($row, $operation) {
		$id = $this->id($row);
		$name = $this->nameKey !== '' ? (string)($row[$this->nameKey] ?? '') : (string)$id;
		return $id > 0 && $name !== '' ? [$this->varPrefix.':'.$name => $id] : [];
	}
}

if($options['self_test']) {
	exit(mode_check_selftest());
}

if($options['skin_audit']) {
	exit(mode_check_skin_audit($base, $options['json']));
}

if(!empty($options['compare_blog'])) {
	exit(mode_check_compare_blog($base, $options['json']));
}

if(!empty($options['adopt_drill'])) {
	exit(mode_check_adopt_drill());
}

if(!empty($options['no_skin_drill'])) {
	exit(mode_check_no_skin_drill($base));
}

if(!empty($options['portal_drill'])) {
	exit(mode_check_portal_drill($base));
}

if(!empty($options['house_drill'])) {
	exit(mode_check_house_drill($base));
}

if(!empty($options['plugin_drill'])) {
	exit(mode_check_plugin_drill($base));
}

if(!empty($options['appshot_drill'])) {
	exit(mode_check_appshot_drill($base));
}

exit(mode_check_run($options));
