<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_report')) {
	require_once __DIR__.'/mode_report.php';
}

/**
 * 模式清单解析与校验
 *
 * 清单文件：mode/<id>/mode.json
 * 解析结果：mode_report->data 为归一化后的清单数组
 *
 * 字段与取值约定见 docs/模式包规范.md，引擎实现见 docs/站点模式实现方案.md
 */
class mode_manifest {

	const SCOPES = ['site', 'section'];
	const FRONT_TYPES = ['app', 'custom', 'plugin', 'witframe', 'url'];
	const MOBILE_STRATEGIES = ['touch', 'desktop', 'redirect', 'error'];
	const TEARDOWN_DATA = ['keep', 'keep-hidden', 'delete'];
	const TEARDOWN_NAV = ['restore', 'keep', 'delete'];
	const TEARDOWN_SKIN = ['keep', 'delete'];

	/**
	 * 可用模块开关，对应 setting.<module>status
	 * 与 helper_access::check_module() 的白名单保持一致，不含 homestatus（该开关目前不参与访问控制）
	 */
	const MODULES = [
		'portal', 'forum', 'friend', 'follower', 'group', 'follow', 'collection', 'guide',
		'feed', 'blog', 'doing', 'album', 'share', 'wall', 'homepage', 'ranklist',
		'medal', 'task', 'magic', 'favorite', 'pm',
	];

	const DATA_TYPES = ['portalcategory', 'forum', 'usergroup', 'nav', 'setting'];

	/**
	 * 引擎自身状态键，禁止由模式清单写入
	 */
	const RESERVED_SETTINGS = [
		'site_baseline', 'mode_registry', 'mode_owned', 'mode_journal', 'mode_lock',
		'active_mode', 'authkey', 'siteuniqueid',
	];

	/**
	 * 禁止作为首页的入口
	 */
	const FORBIDDEN_FRONT_PATHS = ['admin.php', 'login.php', 'api.php'];

	const KNOWN_FIELDS = [
		'id', 'name', 'description', 'version', 'compat', 'scope', 'front', 'skin',
		'modules', 'nav', 'settings', 'replaceSettings', 'data', 'requires',
		'teardown', 'setup', 'mobile', 'assets',
	];

	const KNOWN_SKIN_FIELDS = ['dir', 'assign', 'mobile', 'optional'];
	const KNOWN_FRONT_FIELDS = ['type', 'target', 'title'];
	const KNOWN_NAV_FIELDS = ['enable', 'disable', 'upsert', 'order', 'rename', 'parent'];
	const KNOWN_SELECTOR_FIELDS = ['id', 'identifier', 'url', 'channel', 'plugin'];
	const KNOWN_UPSERT_FIELDS = [
		'key', 'name', 'title', 'url', 'navtype', 'type', 'available', 'displayorder',
		'identifier', 'parentid', 'target', 'highlight', 'icon', 'subtype', 'subcols',
		'subname', 'suburl',
	];
	const KNOWN_REQUIRES_FIELDS = ['modules', 'plugins', 'tables', 'php', 'apps'];
	const KNOWN_MOBILE_FIELDS = ['strategy'];
	const KNOWN_ASSETS_FIELDS = ['preview'];

	public static function parse_file($file, $expectedId = '') {
		$report = new mode_report();
		if(!is_file($file) || !is_readable($file)) {
			return $report->error('manifest_not_found', 'Manifest file is missing or unreadable', ['file' => $file]);
		}
		$content = file_get_contents($file);
		if($content === false) {
			return $report->error('manifest_unreadable', 'Manifest file could not be read', ['file' => $file]);
		}
		return self::parse_string($content, $expectedId);
	}

	public static function parse_string($json, $expectedId = '') {
		$report = new mode_report();
		if(!is_string($json) || trim($json) === '') {
			return $report->error('manifest_empty', 'Manifest content is empty');
		}
		$raw = json_decode($json, true);
		if(!is_array($raw)) {
			return $report->error('manifest_invalid_json', 'Invalid JSON: '.json_last_error_msg());
		}
		$report->data = self::normalize($raw, $expectedId, $report);
		return $report;
	}

	public static function normalize($raw, $expectedId, mode_report $report) {
		if(!is_array($raw) || self::is_list($raw)) {
			$report->error('manifest_invalid_root', 'Manifest root must be a JSON object');
			return [];
		}

		foreach(array_keys($raw) as $field) {
			if(!in_array($field, self::KNOWN_FIELDS, true)) {
				$report->warning('manifest_unknown_field', 'Unknown manifest field was ignored', ['field' => $field]);
			}
		}

		$data = [];

		$id = isset($raw['id']) && is_string($raw['id']) ? trim($raw['id']) : '';
		if($id === '') {
			$report->error('manifest_id_missing', 'Field "id" is required');
		} elseif(!preg_match('/^[a-z][a-z0-9_]{1,31}$/', $id)) {
			$report->error('manifest_id_invalid', 'Field "id" must match ^[a-z][a-z0-9_]{1,31}$', ['id' => $id]);
		}
		if($id !== '' && $expectedId !== '' && $id !== $expectedId) {
			$report->error('manifest_id_mismatch', 'Manifest id does not match its directory name', ['id' => $id, 'dir' => $expectedId]);
		}
		$data['id'] = $id;

		$name = isset($raw['name']) && is_string($raw['name']) ? trim($raw['name']) : '';
		if($name === '') {
			$report->error('manifest_name_missing', 'Field "name" is required');
		} elseif(self::strlen($name) > 80) {
			$report->error('manifest_name_too_long', 'Field "name" must not exceed 80 characters');
		}
		$data['name'] = $name;

		$description = isset($raw['description']) && is_string($raw['description']) ? trim($raw['description']) : '';
		if(self::strlen($description) > 1000) {
			$report->warning('manifest_description_too_long', 'Field "description" is too long and will be truncated', ['length' => self::strlen($description)]);
			$description = self::substr($description, 1000);
		}
		$data['description'] = $description;

		$version = isset($raw['version']) && is_string($raw['version']) ? trim($raw['version']) : '1.0.0';
		if(!preg_match('/^\d+\.\d+\.\d+([\-\+][0-9A-Za-z\.\-]+)?$/', $version)) {
			$report->error('manifest_version_invalid', 'Field "version" must be a semantic version such as 1.0.0', ['version' => $version]);
		}
		$data['version'] = $version;

		$data['compat'] = self::normalize_compat($raw['compat'] ?? null, $report);

		$scope = isset($raw['scope']) && is_string($raw['scope']) ? strtolower(trim($raw['scope'])) : 'site';
		if(!in_array($scope, self::SCOPES, true)) {
			$report->error('manifest_scope_invalid', 'Field "scope" must be one of: '.implode(', ', self::SCOPES), ['scope' => $scope]);
			$scope = 'site';
		}
		$data['scope'] = $scope;

		$data['front'] = self::normalize_front($raw['front'] ?? null, $report);
		$data['skin'] = self::normalize_skin($raw['skin'] ?? null, $report);
		$data['modules'] = self::normalize_modules($raw['modules'] ?? [], $report);
		$data['nav'] = self::normalize_nav($raw['nav'] ?? [], $report);
		$data['settings'] = self::normalize_settings($raw['settings'] ?? [], $report);
		$data['replaceSettings'] = self::normalize_replace_settings($raw['replaceSettings'] ?? [], $data['settings'], $report);
		$data['data'] = self::normalize_data($raw['data'] ?? [], $report);
		$data['requires'] = self::normalize_requires($raw['requires'] ?? [], $report);
		$data['teardown'] = self::normalize_teardown($raw['teardown'] ?? [], $report);
		$data['setup'] = self::normalize_setup($raw['setup'] ?? null, $report);
		$data['mobile'] = self::normalize_mobile($raw['mobile'] ?? [], $data['skin'], $report);
		$data['assets'] = self::normalize_assets($raw['assets'] ?? [], $report);

		return $data;
	}

	protected static function normalize_compat($value, mode_report $report) {
		if($value === null || $value === '') {
			return [];
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_compat_invalid', 'Field "compat" must be an object');
			return [];
		}
		$data = [];
		foreach($value as $key => $item) {
			if(!in_array($key, ['discuz', 'php'], true)) {
				$report->warning('manifest_compat_unknown', 'Unknown compat entry was ignored', ['key' => $key]);
				continue;
			}
			if(!is_string($item) || trim($item) === '') {
				$report->error('manifest_compat_invalid', 'Compat entry must be a non-empty string', ['key' => $key]);
				continue;
			}
			$data[$key] = trim($item);
		}
		return $data;
	}

	protected static function normalize_front($value, mode_report $report) {
		if($value === null) {
			return null;
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_front_invalid', 'Field "front" must be an object or null');
			return null;
		}
		foreach(array_keys($value) as $field) {
			if(!in_array($field, self::KNOWN_FRONT_FIELDS, true)) {
				$report->warning('manifest_front_unknown_field', 'Unknown front field was ignored', ['field' => $field]);
			}
		}
		$type = isset($value['type']) && is_string($value['type']) ? strtolower(trim($value['type'])) : '';
		if(!in_array($type, self::FRONT_TYPES, true)) {
			$report->error('manifest_front_type_invalid', 'Field "front.type" must be one of: '.implode(', ', self::FRONT_TYPES), ['type' => $type]);
			return null;
		}
		$target = isset($value['target']) && is_string($value['target']) ? trim($value['target']) : '';
		if($target === '') {
			$report->error('manifest_front_target_missing', 'Field "front.target" is required');
			return null;
		}
		if(preg_match('/[\s\x00-\x1f]/', $target)) {
			$report->error('manifest_front_target_invalid', 'Field "front.target" must not contain whitespace or control characters', ['target' => $target]);
			return null;
		}
		if(!self::validate_front_target($type, $target, $report)) {
			return null;
		}
		$title = isset($value['title']) && is_string($value['title']) ? trim($value['title']) : '';
		return ['type' => $type, 'target' => $target, 'title' => $title];
	}

	protected static function validate_front_target($type, $target, mode_report $report) {
		$path = parse_url($target, PHP_URL_PATH);
		$path = is_string($path) ? strtolower(ltrim($path, '/')) : '';
		if($path !== '' && (in_array($path, self::FORBIDDEN_FRONT_PATHS, true) || str_starts_with($path, 'install/'))) {
			$report->error('manifest_front_forbidden', 'Front target must not point to an admin, login, api or install entry', ['target' => $target]);
			return false;
		}
		switch($type) {
			case 'app':
				if(!preg_match('/^[\w\-]+\.php(\?.*)?$/', $target)) {
					$report->error('manifest_front_target_invalid', 'App front target must look like forum.php?mod=...', ['target' => $target]);
					return false;
				}
				break;
			case 'custom':
				if(!preg_match('/^[a-z][a-z0-9_]*\.php(\?.*)?$/i', $target)) {
					$report->error('manifest_front_target_invalid', 'Custom app front target must look like myapp.php', ['target' => $target]);
					return false;
				}
				break;
			case 'plugin':
				if(!preg_match('/^plugin\.php\?id=[a-z0-9_]+(:[a-z0-9_\-]+)?$/i', $target)) {
					$report->error('manifest_front_target_invalid', 'Plugin front target must look like plugin.php?id=identifier:module', ['target' => $target]);
					return false;
				}
				break;
			case 'witframe':
				if(!preg_match('/^witframe\.php\?path=[^&\s]+$/i', $target)) {
					$report->error('manifest_front_target_invalid', 'WitFrame front target must look like witframe.php?path=...', ['target' => $target]);
					return false;
				}
				break;
			case 'url':
				if(!preg_match('#^(https?://|\.{0,2}/)#i', $target) || preg_match('/^(javascript|data|vbscript):/i', $target)) {
					$report->error('manifest_front_target_invalid', 'URL front target must be http(s) or a relative path', ['target' => $target]);
					return false;
				}
				break;
		}
		return true;
	}

	protected static function normalize_skin($value, mode_report $report) {
		if($value === null) {
			return null;
		}
		if($value === 'current') {
			return 'current';
		}
		if(is_string($value)) {
			$report->error('manifest_skin_invalid', 'Field "skin" must be null, "current" or an object', ['skin' => $value]);
			return null;
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_skin_invalid', 'Field "skin" must be null, "current" or an object');
			return null;
		}
		foreach(array_keys($value) as $field) {
			if(!in_array($field, self::KNOWN_SKIN_FIELDS, true)) {
				$report->warning('manifest_skin_unknown_field', 'Unknown skin field was ignored', ['field' => $field]);
			}
		}
		$dir = isset($value['dir']) && is_string($value['dir']) ? trim($value['dir']) : '';
		if(!preg_match('/^[A-Za-z][A-Za-z0-9_]{1,31}$/', $dir)) {
			$report->error('manifest_skin_dir_invalid', 'Field "skin.dir" must be a valid template directory name', ['dir' => $dir]);
			return null;
		}
		return [
			'dir' => $dir,
			'assign' => self::bool_value($value['assign'] ?? true, $report, 'skin.assign'),
			'mobile' => self::bool_value($value['mobile'] ?? false, $report, 'skin.mobile'),
			'optional' => self::bool_value($value['optional'] ?? false, $report, 'skin.optional'),
		];
	}

	protected static function normalize_modules($value, mode_report $report) {
		if($value === null || $value === []) {
			return [];
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_modules_invalid', 'Field "modules" must be an object');
			return [];
		}
		$data = [];
		foreach($value as $module => $status) {
			if(!in_array($module, self::MODULES, true)) {
				$report->error('manifest_module_unknown', 'Unknown module name', ['module' => $module]);
				continue;
			}
			if(!is_bool($status) && !is_int($status) && !is_string($status)) {
				$report->error('manifest_module_status_invalid', 'Module status must be a boolean or 0/1', ['module' => $module]);
				continue;
			}
			$normalized = is_string($status) ? (int)trim($status) : (int)$status;
			if(!in_array($normalized, [0, 1], true)) {
				$report->error('manifest_module_status_invalid', 'Module status must be 0 or 1', ['module' => $module, 'status' => $status]);
				continue;
			}
			$data[$module] = $normalized;
		}
		return $data;
	}

	protected static function normalize_nav($value, mode_report $report) {
		$empty = ['enable' => [], 'disable' => [], 'upsert' => [], 'order' => [], 'rename' => [], 'parent' => []];
		if($value === null || $value === []) {
			return $empty;
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_nav_invalid', 'Field "nav" must be an object');
			return $empty;
		}
		foreach(array_keys($value) as $field) {
			if(!in_array($field, self::KNOWN_NAV_FIELDS, true)) {
				$report->warning('manifest_nav_unknown_field', 'Unknown nav field was ignored', ['field' => $field]);
			}
		}
		$data = $empty;
		foreach(['enable', 'disable'] as $action) {
			if(empty($value[$action])) {
				continue;
			}
			if(!is_array($value[$action]) || !self::is_list($value[$action])) {
				$report->error('manifest_nav_action_invalid', 'Nav action must be a list', ['action' => $action]);
				continue;
			}
			foreach($value[$action] as $index => $selector) {
				$normalized = self::normalize_selector($selector, $report, 'nav.'.$action.'['.$index.']');
				if($normalized !== null) {
					$data[$action][] = $normalized;
				}
			}
		}
		if(!empty($value['upsert'])) {
			if(!is_array($value['upsert']) || !self::is_list($value['upsert'])) {
				$report->error('manifest_nav_upsert_invalid', 'Field "nav.upsert" must be a list');
			} else {
				$keys = [];
				foreach($value['upsert'] as $index => $row) {
					$normalized = self::normalize_nav_upsert($row, $report, 'nav.upsert['.$index.']');
					if($normalized === null) {
						continue;
					}
					if(isset($keys[$normalized['key']])) {
						$report->error('manifest_nav_upsert_duplicate', 'Duplicate nav upsert key', ['key' => $normalized['key']]);
						continue;
					}
					$keys[$normalized['key']] = 1;
					$data['upsert'][] = $normalized;
				}
			}
		}
		if(!empty($value['order'])) {
			if(!is_array($value['order']) || self::is_list($value['order'])) {
				$report->error('manifest_nav_order_invalid', 'Field "nav.order" must be an object');
			} else {
				foreach($value['order'] as $key => $order) {
					if(!preg_match('/^\d+$/', (string)$key) || !is_numeric($order)) {
						$report->error('manifest_nav_order_invalid', 'Nav order must map numeric ids to integers', ['key' => $key]);
						continue;
					}
					$data['order'][(int)$key] = (int)$order;
				}
			}
		}
		foreach(['rename', 'parent'] as $action) {
			if(empty($value[$action])) {
				continue;
			}
			if(!is_array($value[$action]) || !self::is_list($value[$action])) {
				$report->error('manifest_nav_action_invalid', 'Nav action must be a list', ['action' => $action]);
				continue;
			}
			foreach($value[$action] as $index => $row) {
				$selector = is_array($row) ? $row : [];
				$normalized = self::normalize_selector($selector, $report, 'nav.'.$action.'['.$index.']');
				if($normalized === null) {
					continue;
				}
				if($action == 'rename') {
					$name = isset($row['name']) && is_string($row['name']) ? trim($row['name']) : '';
					if($name === '') {
						$report->error('manifest_nav_rename_invalid', 'Nav rename requires a non-empty name', ['index' => $index]);
						continue;
					}
					$normalized['name'] = $name;
				} else {
					if(!isset($row['parentid']) || !is_numeric($row['parentid'])) {
						$report->error('manifest_nav_parent_invalid', 'Nav parent requires a numeric parentid', ['index' => $index]);
						continue;
					}
					$normalized['parentid'] = (int)$row['parentid'];
				}
				$data[$action][] = $normalized;
			}
		}
		return $data;
	}

	protected static function normalize_selector($selector, mode_report $report, $field) {
		if(!is_array($selector) || self::is_list($selector)) {
			$report->error('manifest_nav_selector_invalid', 'Nav selector must be an object', ['field' => $field]);
			return null;
		}
		foreach(array_keys($selector) as $key) {
			if(!in_array($key, self::KNOWN_SELECTOR_FIELDS, true) && !in_array($key, ['name', 'parentid'], true)) {
				$report->warning('manifest_nav_selector_unknown_field', 'Unknown selector field was ignored', ['field' => $field, 'key' => $key]);
			}
		}
		$used = [];
		foreach(self::KNOWN_SELECTOR_FIELDS as $key) {
			if(isset($selector[$key])) {
				$used[] = $key;
			}
		}
		if(count($used) !== 1) {
			$report->error('manifest_nav_selector_invalid', 'Nav selector must contain exactly one of id/identifier/url/channel/plugin', ['field' => $field]);
			return null;
		}
		$key = $used[0];
		$data = [];
		switch($key) {
			case 'id':
			case 'channel':
				$value = (int)$selector[$key];
				if($value <= 0) {
					$report->error('manifest_nav_selector_invalid', 'Nav selector value must be a positive integer', ['field' => $field, 'key' => $key]);
					return null;
				}
				$data[$key] = $value;
				break;
			case 'plugin':
				$value = is_string($selector[$key]) ? trim($selector[$key]) : '';
				if(!preg_match('/^[a-z0-9_]+$/i', $value)) {
					$report->error('manifest_nav_selector_invalid', 'Plugin selector must be a plugin identifier', ['field' => $field]);
					return null;
				}
				$data[$key] = $value;
				break;
			default:
				$value = is_scalar($selector[$key]) ? trim((string)$selector[$key]) : '';
				if($value === '') {
					$report->error('manifest_nav_selector_invalid', 'Nav selector value must not be empty', ['field' => $field, 'key' => $key]);
					return null;
				}
				$data[$key] = $value;
				break;
		}
		return $data;
	}

	protected static function normalize_nav_upsert($row, mode_report $report, $field) {
		if(!is_array($row) || self::is_list($row)) {
			$report->error('manifest_nav_upsert_invalid', 'Nav upsert row must be an object', ['field' => $field]);
			return null;
		}
		foreach(array_keys($row) as $key) {
			if(!in_array($key, self::KNOWN_UPSERT_FIELDS, true)) {
				$report->warning('manifest_nav_upsert_unknown_field', 'Unknown upsert field was ignored', ['field' => $field, 'key' => $key]);
			}
		}
		$key = isset($row['key']) && is_string($row['key']) ? trim($row['key']) : '';
		if(!preg_match('/^[a-z][a-z0-9_\-]{1,31}$/', $key)) {
			$report->error('manifest_nav_upsert_key_invalid', 'Nav upsert requires a stable key matching ^[a-z][a-z0-9_\-]{1,31}$', ['field' => $field]);
			return null;
		}
		$name = isset($row['name']) && is_string($row['name']) ? trim($row['name']) : '';
		if($name === '') {
			$report->error('manifest_nav_upsert_name_missing', 'Nav upsert requires a non-empty name', ['field' => $field]);
			return null;
		}
		$url = isset($row['url']) && is_string($row['url']) ? trim($row['url']) : '';
		if($url === '') {
			$report->error('manifest_nav_upsert_url_missing', 'Nav upsert requires a non-empty url', ['field' => $field]);
			return null;
		}
		$data = ['key' => $key, 'name' => $name, 'url' => $url];
		foreach(['title', 'identifier', 'highlight', 'icon', 'subname', 'suburl'] as $textField) {
			if(isset($row[$textField])) {
				$data[$textField] = is_scalar($row[$textField]) ? (string)$row[$textField] : '';
			}
		}
		foreach(['navtype', 'type', 'available', 'displayorder', 'parentid', 'target', 'subtype', 'subcols'] as $intField) {
			if(isset($row[$intField])) {
				if(!is_numeric($row[$intField])) {
					$report->error('manifest_nav_upsert_field_invalid', 'Nav upsert field must be numeric', ['field' => $field, 'key' => $intField]);
					continue;
				}
				$data[$intField] = (int)$row[$intField];
			}
		}
		if(isset($data['navtype']) && ($data['navtype'] < 0 || $data['navtype'] > 6)) {
			$report->error('manifest_nav_upsert_field_invalid', 'navtype must be between 0 and 6', ['field' => $field]);
		}
		if(isset($data['type']) && ($data['type'] < 0 || $data['type'] > 5)) {
			$report->error('manifest_nav_upsert_field_invalid', 'type must be between 0 and 5', ['field' => $field]);
		}
		if(isset($data['available']) && !in_array($data['available'], [-1, 0, 1], true)) {
			$report->error('manifest_nav_upsert_field_invalid', 'available must be -1, 0 or 1', ['field' => $field]);
		}
		return $data;
	}

	protected static function normalize_settings($value, mode_report $report) {
		if($value === null || $value === []) {
			return [];
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_settings_invalid', 'Field "settings" must be an object');
			return [];
		}
		$data = [];
		foreach($value as $key => $item) {
			if(!is_string($key) || !preg_match('/^[a-z][a-z0-9_]*$/', $key)) {
				$report->error('manifest_setting_key_invalid', 'Setting key must match ^[a-z][a-z0-9_]*$', ['key' => $key]);
				continue;
			}
			if(in_array($key, self::RESERVED_SETTINGS, true)) {
				$report->error('manifest_setting_reserved', 'Setting key is reserved by the mode engine', ['key' => $key]);
				continue;
			}
			if(preg_match('/^styleid\d*$/', $key)) {
				$report->error('manifest_setting_styleid', 'Style ids must be managed by the skin resource, not settings', ['key' => $key]);
				continue;
			}
			if($key == 'defaultindex') {
				$report->warning('manifest_setting_defaultindex', 'front.target is authoritative; settings.defaultindex will be ignored');
			}
			if(!self::valid_setting_value($item, 0)) {
				$report->error('manifest_setting_value_invalid', 'Setting value must be scalar, null or an array with at most 5 levels', ['key' => $key]);
				continue;
			}
			$data[$key] = $item;
		}
		return $data;
	}

	protected static function normalize_replace_settings($value, $settings, mode_report $report) {
		if($value === null || $value === []) {
			return [];
		}
		if(!is_array($value) || !self::is_list($value)) {
			$report->error('manifest_replace_settings_invalid', 'Field "replaceSettings" must be a list of setting keys');
			return [];
		}
		$data = [];
		foreach($value as $key) {
			if(!is_string($key) || !isset($settings[$key])) {
				$report->error('manifest_replace_settings_invalid', 'replaceSettings entries must reference an existing setting key', ['key' => $key]);
				continue;
			}
			$data[] = $key;
		}
		return $data;
	}

	protected static function normalize_data($value, mode_report $report) {
		if($value === null || $value === []) {
			return [];
		}
		if(!is_array($value) || !self::is_list($value)) {
			$report->error('manifest_data_invalid', 'Field "data" must be a list of operations');
			return [];
		}
		if(count($value) > 50) {
			$report->error('manifest_data_too_many', 'Field "data" must not contain more than 50 operations');
			return [];
		}
		$data = [];
		foreach($value as $index => $row) {
			if(!is_array($row) || self::is_list($row)) {
				$report->error('manifest_data_invalid', 'Data operation must be an object', ['index' => $index]);
				continue;
			}
			$type = isset($row['type']) && is_string($row['type']) ? trim($row['type']) : '';
			if(!in_array($type, self::DATA_TYPES, true)) {
				$report->error('manifest_data_type_invalid', 'Data operation type must be one of: '.implode(', ', self::DATA_TYPES), ['index' => $index, 'type' => $type]);
				continue;
			}
			$match = $row['match'] ?? [];
			if(!is_array($match) || empty($match) || self::is_list($match)) {
				$report->error('manifest_data_match_invalid', 'Data operation requires a non-empty match object', ['index' => $index]);
				continue;
			}
			foreach($match as $matchKey => $matchValue) {
				if(!is_string($matchKey) || !is_scalar($matchValue)) {
					$report->error('manifest_data_match_invalid', 'Data match must be a key/value map of scalars', ['index' => $index]);
					continue 2;
				}
			}
			$attrs = $row['attrs'] ?? [];
			if(!is_array($attrs) || self::is_list($attrs)) {
				$report->error('manifest_data_attrs_invalid', 'Data operation attrs must be an object', ['index' => $index]);
				continue;
			}
			$field = array_key_exists('field', $row) ? $row['field'] : [];
			if(!is_array($field) || ($field !== [] && self::is_list($field))) {
				$report->error('manifest_data_field_invalid', 'Data operation field must be an object', ['index' => $index]);
				continue;
			}
			foreach($field as $fieldKey => $fieldValue) {
				if(!is_string($fieldKey) || !self::valid_setting_value($fieldValue, 0)) {
					$report->error('manifest_data_field_invalid', 'Data field values must be scalar or array', ['index' => $index]);
					continue 2;
				}
			}
			$data[] = ['type' => $type, 'match' => $match, 'attrs' => $attrs, 'field' => $field];
		}
		return $data;
	}

	protected static function normalize_requires($value, mode_report $report) {
		$empty = ['modules' => [], 'plugins' => [], 'tables' => [], 'php' => [], 'apps' => []];
		if($value === null || $value === []) {
			return $empty;
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_requires_invalid', 'Field "requires" must be an object');
			return $empty;
		}
		foreach(array_keys($value) as $field) {
			if(!in_array($field, self::KNOWN_REQUIRES_FIELDS, true)) {
				$report->warning('manifest_requires_unknown_field', 'Unknown requires field was ignored', ['field' => $field]);
			}
		}
		$data = $empty;
		foreach(['modules', 'plugins', 'tables', 'php', 'apps'] as $field) {
			if(empty($value[$field])) {
				continue;
			}
			if(!is_array($value[$field]) || !self::is_list($value[$field])) {
				$report->error('manifest_requires_invalid', 'Requires entry must be a list', ['field' => $field]);
				continue;
			}
			foreach($value[$field] as $item) {
				if($field == 'modules') {
					if(!is_string($item) || !in_array($item, self::MODULES, true)) {
						$report->error('manifest_requires_module_invalid', 'Unknown required module', ['module' => $item]);
						continue;
					}
					$data['modules'][] = $item;
				} elseif($field == 'plugins') {
					if(is_string($item)) {
						$parts = explode(':', $item, 2);
						$item = ['id' => $parts[0], 'module' => $parts[1] ?? ''];
					}
					if(!is_array($item) || self::is_list($item)) {
						$report->error('manifest_requires_plugin_invalid', 'Plugin requirement must be an id or an object', ['plugin' => $item]);
						continue;
					}
					$identifier = isset($item['id']) && is_string($item['id']) ? trim($item['id']) : '';
					$module = isset($item['module']) && is_string($item['module']) ? trim($item['module']) : '';
					$name = isset($item['name']) && is_string($item['name']) ? trim($item['name']) : '';
					if(!preg_match('/^[a-z0-9_]+$/i', $identifier)) {
						$report->error('manifest_requires_plugin_invalid', 'Plugin requirement id is invalid', ['plugin' => $item]);
						continue;
					}
					if($module !== '' && !preg_match('/^[a-z0-9_\-]+$/i', $module)) {
						$report->error('manifest_requires_plugin_invalid', 'Plugin requirement module is invalid', ['plugin' => $identifier, 'module' => $module]);
						continue;
					}
					$data['plugins'][] = ['id' => $identifier, 'module' => $module, 'name' => $name];
				} elseif($field == 'tables') {
					if(!is_string($item) || !preg_match('/^[a-z0-9_]+$/', $item)) {
						$report->error('manifest_requires_table_invalid', 'Table requirement must be a table name without prefix', ['table' => $item]);
						continue;
					}
					$data['tables'][] = $item;
				} elseif($field == 'apps') {
					if(is_string($item)) {
						$item = ['id' => $item];
					}
					if(!is_array($item) || self::is_list($item)) {
						$report->error('manifest_requires_app_invalid', 'App requirement must be an id or an object', ['app' => $item]);
						continue;
					}
					$app = isset($item['id']) && is_string($item['id']) ? trim($item['id']) : '';
					if(!preg_match('/^[a-z][a-z0-9_]*$/i', $app)) {
						$report->error('manifest_requires_app_invalid', 'App requirement id is invalid', ['app' => $item]);
						continue;
					}
					$tables = [];
					foreach((array)($item['tables'] ?? []) as $table) {
						if(!is_string($table) || !preg_match('/^[a-z0-9_]+$/', $table)) {
							$report->error('manifest_requires_app_table_invalid', 'App install table is invalid', ['app' => $app, 'table' => $table]);
							continue;
						}
						$tables[] = $table;
					}
					$name = isset($item['name']) && is_string($item['name']) ? trim($item['name']) : '';
					$install = isset($item['install']) && is_string($item['install']) ? trim($item['install']) : '';
					if($install !== '' && !preg_match('#^[a-z0-9_./?=&%\-]+$#i', $install)) {
						$report->error('manifest_requires_app_install_invalid', 'App install URL is invalid', ['app' => $app, 'install' => $install]);
						$install = '';
					}
					$data['apps'][] = ['id' => $app, 'name' => $name, 'install' => $install, 'tables' => $tables];
				} else {
					if(!is_string($item) || !preg_match('/^[a-z0-9_]+$/', $item)) {
						$report->error('manifest_requires_php_invalid', 'PHP requirement must be an extension name', ['extension' => $item]);
						continue;
					}
					$data['php'][] = $item;
				}
			}
		}
		return $data;
	}

	protected static function normalize_teardown($value, mode_report $report) {
		$data = ['data' => 'keep', 'nav' => 'restore', 'skin' => 'keep'];
		if($value === null || $value === []) {
			return $data;
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_teardown_invalid', 'Field "teardown" must be an object');
			return $data;
		}
		$map = [
			'data' => self::TEARDOWN_DATA,
			'nav' => self::TEARDOWN_NAV,
			'skin' => self::TEARDOWN_SKIN,
		];
		foreach($value as $key => $item) {
			if(!isset($map[$key])) {
				$report->warning('manifest_teardown_unknown_field', 'Unknown teardown field was ignored', ['field' => $key]);
				continue;
			}
			$item = is_string($item) ? strtolower(trim($item)) : '';
			if(!in_array($item, $map[$key], true)) {
				$report->error('manifest_teardown_value_invalid', 'Invalid teardown value', ['field' => $key, 'value' => $item]);
				continue;
			}
			$data[$key] = $item;
		}
		return $data;
	}

	protected static function normalize_setup($value, mode_report $report) {
		if($value === null || $value === '') {
			return null;
		}
		if(!is_string($value) || !preg_match('/^[a-z][a-z0-9_]*\.php$/', $value)) {
			$report->error('manifest_setup_invalid', 'Field "setup" must be a PHP filename inside the mode directory', ['setup' => $value]);
			return null;
		}
		return $value;
	}

	protected static function normalize_mobile($value, $skin, mode_report $report) {
		$default = is_array($skin) && !empty($skin['mobile']) ? 'touch' : 'desktop';
		$data = ['strategy' => $default];
		if($value === null || $value === []) {
			return $data;
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_mobile_invalid', 'Field "mobile" must be an object');
			return $data;
		}
		foreach(array_keys($value) as $field) {
			if(!in_array($field, self::KNOWN_MOBILE_FIELDS, true)) {
				$report->warning('manifest_mobile_unknown_field', 'Unknown mobile field was ignored', ['field' => $field]);
			}
		}
		$strategy = isset($value['strategy']) && is_string($value['strategy']) ? strtolower(trim($value['strategy'])) : $default;
		if(!in_array($strategy, self::MOBILE_STRATEGIES, true)) {
			$report->error('manifest_mobile_strategy_invalid', 'Mobile strategy must be one of: '.implode(', ', self::MOBILE_STRATEGIES), ['strategy' => $strategy]);
			$strategy = $default;
		}
		if($strategy == 'touch' && !(is_array($skin) && !empty($skin['mobile']))) {
			$report->warning('manifest_mobile_touch_without_skin', 'Mobile strategy "touch" requires skin.mobile=true; falling back to "desktop"');
			$strategy = 'desktop';
		}
		$data['strategy'] = $strategy;
		return $data;
	}

	protected static function normalize_assets($value, mode_report $report) {
		if($value === null || $value === []) {
			return [];
		}
		if(!is_array($value) || self::is_list($value)) {
			$report->error('manifest_assets_invalid', 'Field "assets" must be an object');
			return [];
		}
		$data = [];
		foreach($value as $key => $item) {
			if(!in_array($key, self::KNOWN_ASSETS_FIELDS, true)) {
				$report->warning('manifest_assets_unknown_field', 'Unknown assets field was ignored', ['field' => $key]);
				continue;
			}
			if(!is_string($item) || $item === '' || str_contains($item, '..')) {
				$report->error('manifest_assets_path_invalid', 'Asset path must be a relative path without ".."', ['field' => $key]);
				continue;
			}
			$data[$key] = $item;
		}
		return $data;
	}

	protected static function bool_value($value, mode_report $report, $field) {
		if(is_bool($value)) {
			return $value;
		}
		if(is_int($value) && in_array($value, [0, 1], true)) {
			return (bool)$value;
		}
		if(is_string($value) && in_array(strtolower(trim($value)), ['0', '1', 'true', 'false'], true)) {
			return in_array(strtolower(trim($value)), ['1', 'true'], true);
		}
		$report->warning('manifest_boolean_invalid', 'Boolean field received a non-boolean value; treated as false', ['field' => $field]);
		return false;
	}

	protected static function valid_setting_value($value, $depth) {
		if($depth > 5) {
			return false;
		}
		if($value === null || is_scalar($value)) {
			return true;
		}
		if(!is_array($value)) {
			return false;
		}
		foreach($value as $item) {
			if(!self::valid_setting_value($item, $depth + 1)) {
				return false;
			}
		}
		return true;
	}

	public static function is_list($array) {
		if(!is_array($array)) {
			return false;
		}
		$i = 0;
		foreach($array as $key => $value) {
			if($key !== $i++) {
				return false;
			}
		}
		return true;
	}

	protected static function strlen($value) {
		return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
	}

	protected static function substr($value, $length) {
		return function_exists('mb_substr') ? mb_substr($value, 0, $length, 'UTF-8') : substr($value, 0, $length);
	}
}
