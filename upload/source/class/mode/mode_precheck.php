<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!class_exists('mode_report')) {
	require_once __DIR__.'/mode_report.php';
}
if(!class_exists('mode_manifest')) {
	require_once __DIR__.'/mode_manifest.php';
}

/**
 * 模式预检
 *
 * 只做只读检查，不写任何数据。
 * modules / plugins / tables 三项依赖需要外部解析器，未提供时标记为跳过。
 */
class mode_precheck {

	protected $resolvers = [];

	public function __construct($resolvers = []) {
		$this->resolvers = is_array($resolvers) ? $resolvers : [];
	}

	/**
	 * 基于 Discuz 运行时构造解析器；在 CLI 或未初始化环境下返回空解析器
	 */
	public static function from_environment() {
		$resolvers = [];
		if(function_exists('getglobal')) {
			$resolvers['module_status'] = function($module) {
				return (int)getglobal('setting/'.$module.'status');
			};
			$resolvers['plugin_available'] = function($identifier) {
				$available = getglobal('setting/plugins/available');
				return is_array($available) && in_array($identifier, $available);
			};
			$resolvers['plugin_module'] = function($identifier, $module) {
				$info = getglobal('setting/plugins/script/'.$identifier.'/'.$module);
				return is_array($info) ? $info : null;
			};
		}
		if(class_exists('DB')) {
			$resolvers['table_exists'] = function($table) {
				try {
					$real = DB::table($table);
					return (bool)DB::result_first("SHOW TABLES LIKE '".addslashes($real)."'");
				} catch(Throwable $e) {
					return null;
				}
			};
		}
		return new self($resolvers);
	}

	public function check(array $manifest, $modeDir = '') {
		$report = new mode_report();

		$id = isset($manifest['id']) ? $manifest['id'] : '';
		$scope = isset($manifest['scope']) ? $manifest['scope'] : 'site';

		if($scope == 'section') {
			if(!empty($manifest['front'])) {
				$report->error('precheck_section_front_forbidden', 'Section scope must not change the site front page', ['mode' => $id]);
			}
			if(!empty($manifest['skin'])) {
				$report->error('precheck_section_skin_forbidden', 'Section scope must not change the site skin', ['mode' => $id]);
			}
			if(!empty($manifest['modules'])) {
				$report->warning('precheck_section_modules', 'Section scope should not toggle global module switches', ['mode' => $id]);
			}
		}

		$this->check_front($manifest, $report);
		$this->check_skin($manifest, $report);
		$this->check_setup($manifest, $report, $modeDir);
		$this->check_requires($manifest, $report);

		return $report;
	}

	public function check_item(array $item) {
		$manifest = isset($item['manifest']) && is_array($item['manifest']) ? $item['manifest'] : [];
		$dir = isset($item['path']) ? $item['path'] : '';
		$report = $this->check($manifest, $dir);
		foreach((array)($item['errors'] ?? []) as $error) {
			$report->errors[] = $error;
		}
		foreach((array)($item['warnings'] ?? []) as $warning) {
			$report->warnings[] = $warning;
		}
		return $report;
	}

	protected function check_front(array $manifest, mode_report $report) {
		$front = $manifest['front'] ?? null;
		if(empty($front)) {
			$report->skip('front', 'No front page is declared');
			return;
		}
		$type = $front['type'] ?? '';
		$target = $front['target'] ?? '';
		$path = parse_url($target, PHP_URL_PATH);
		$path = is_string($path) ? strtolower(ltrim($path, '/')) : '';

		if($path !== '' && (in_array($path, mode_manifest::FORBIDDEN_FRONT_PATHS, true) || str_starts_with($path, 'install/'))) {
			$report->error('precheck_front_forbidden', 'Front target points to a forbidden entry', ['target' => $target]);
			return;
		}

		switch($type) {
			case 'app':
				if(!preg_match('/^[\w\-]+\.php(\?.*)?$/', $target)) {
					$report->error('precheck_front_invalid', 'Invalid app front target', ['target' => $target]);
					return;
				}
				if($path === 'index.php' && preg_match('/[?&]app=([a-z][a-z0-9_]*)/i', $target, $matches)) {
					$file = $this->root().'source/app/'.$matches[1].'/'.$matches[1].'.php';
					if(!is_file($file)) {
						$report->error('precheck_app_missing', 'Application directory does not exist under source/app', ['app' => $matches[1], 'file' => $file]);
					} else {
						$report->pass('front.app', 'Application entry found', ['app' => $matches[1]]);
					}
				}
				$report->pass('front', 'App front target accepted', ['target' => $target]);
				break;
			case 'custom':
				if(!preg_match('/^([a-z][a-z0-9_]*)\.php(\?.*)?$/i', $target, $matches)) {
					$report->error('precheck_front_invalid', 'Invalid custom app front target', ['target' => $target]);
					return;
				}
				$file = $this->root().'source/app/'.$matches[1].'/'.$matches[1].'.php';
				if(!is_file($file)) {
					$report->error('precheck_custom_app_missing', 'Custom app entry file does not exist', ['target' => $target, 'file' => $file]);
					return;
				}
				$report->pass('front', 'Custom app entry found', ['target' => $target]);
				break;
			case 'plugin':
				if(!preg_match('/^plugin\.php\?id=([a-z0-9_]+)(?::([a-z0-9_\-]+))?$/i', $target, $matches)) {
					$report->error('precheck_front_invalid', 'Invalid plugin front target', ['target' => $target]);
					return;
				}
				$identifier = $matches[1];
				if(!isset($this->resolvers['plugin_available'])) {
					$report->skip('front.plugin', 'Plugin availability resolver is not configured', ['plugin' => $identifier]);
				} else {
					$available = call_user_func($this->resolvers['plugin_available'], $identifier);
					if($available === null) {
						$report->skip('front.plugin', 'Plugin availability is unknown in current environment', ['plugin' => $identifier]);
					} elseif(!$available) {
						$report->error('precheck_plugin_missing', 'Required plugin is not available', ['plugin' => $identifier]);
						break;
					} else {
						$report->pass('front.plugin', 'Plugin is available', ['plugin' => $identifier]);
					}
				}
				$module = !empty($matches[2]) ? $matches[2] : $identifier;
				if(isset($this->resolvers['plugin_module'])) {
					$info = call_user_func($this->resolvers['plugin_module'], $identifier, $module);
					if(is_array($info) && !empty($info['adminid'])) {
						$report->error('precheck_plugin_permission', 'Plugin module requires administrator access and cannot be used as the site front page', [
							'plugin' => $identifier,
							'module' => $module,
							'adminid' => (int)$info['adminid'],
						]);
					} elseif(is_array($info)) {
						$report->pass('front.plugin.permission', 'Plugin module allows guest access', ['plugin' => $identifier, 'module' => $module]);
					} else {
						$report->warning('precheck_plugin_module_unknown', 'Plugin module information is unavailable', ['plugin' => $identifier, 'module' => $module]);
					}
				}
				break;
			case 'witframe':
				if(!preg_match('/^witframe\.php\?path=[^&\s]+$/i', $target)) {
					$report->error('precheck_front_invalid', 'Invalid WitFrame front target', ['target' => $target]);
					return;
				}
				$report->pass('front', 'WitFrame front target accepted', ['target' => $target]);
				break;
			case 'url':
				if(!preg_match('#^(https?://|\.{0,2}/)#i', $target) || preg_match('/^(javascript|data|vbscript):/i', $target)) {
					$report->error('precheck_front_invalid', 'Invalid URL front target', ['target' => $target]);
					return;
				}
				$report->notice('front_url_reachability', 'URL front reachability is not checked in E1', ['target' => $target]);
				$report->pass('front', 'URL front target accepted', ['target' => $target]);
				break;
			default:
				$report->error('precheck_front_type_invalid', 'Unknown front type', ['type' => $type]);
		}

		$strategy = $manifest['mobile']['strategy'] ?? 'desktop';
		if($strategy == 'touch' && !(is_array($manifest['skin'] ?? null) && !empty($manifest['skin']['mobile']))) {
			$report->warning('precheck_mobile_touch_requires_skin', 'Mobile strategy "touch" requires a mode skin with mobile templates', ['mode' => $manifest['id'] ?? '']);
		}
	}

	protected function check_skin(array $manifest, mode_report $report) {
		$skin = $manifest['skin'] ?? null;
		if($skin === null || $skin === 'current') {
			$report->skip('skin', $skin === null ? 'Mode does not use a skin' : 'Mode keeps the current skin');
			return;
		}
		$dir = is_array($skin) ? ($skin['dir'] ?? '') : '';
		if($dir === '') {
			$report->error('precheck_skin_invalid', 'Skin declaration is invalid');
			return;
		}
		$path = $this->root().'template/'.$dir;
		if(!is_dir($path)) {
			$report->error('precheck_skin_missing', 'Skin directory does not exist', ['skin' => $dir, 'path' => $path]);
			return;
		}
		$styles = glob($path.'/discuz_style_*.json');
		if(!$styles) {
			$report->warning('precheck_skin_style_missing', 'Skin directory has no discuz_style_*.json', ['skin' => $dir]);
		}
		if(!empty($skin['mobile']) && !is_dir($path.'/touch')) {
			$report->warning('precheck_skin_touch_missing', 'skin.mobile is true but the skin has no touch directory', ['skin' => $dir]);
		}
		$report->pass('skin', 'Skin package found', ['skin' => $dir]);
	}

	protected function check_setup(array $manifest, mode_report $report, $modeDir) {
		$setup = $manifest['setup'] ?? null;
		if($setup === null) {
			$report->skip('setup', 'Mode has no setup hook');
			return;
		}
		if($modeDir === '') {
			$report->skip('setup', 'Mode directory is unknown; setup hook is not checked');
			return;
		}
		$file = rtrim(str_replace('\\', '/', $modeDir), '/').'/'.$setup;
		if(!is_file($file)) {
			$report->error('precheck_setup_missing', 'Setup hook file does not exist', ['setup' => $setup, 'file' => $file]);
			return;
		}
		$report->pass('setup', 'Setup hook found', ['setup' => $setup]);
	}

	protected function check_requires(array $manifest, mode_report $report) {
		$requires = $manifest['requires'] ?? [];
		foreach((array)($requires['php'] ?? []) as $extension) {
			if(extension_loaded($extension)) {
				$report->pass('requires.php.'.$extension, 'PHP extension is loaded');
			} else {
				$report->error('precheck_php_missing', 'Required PHP extension is not loaded', ['extension' => $extension]);
			}
		}

		foreach((array)($requires['modules'] ?? []) as $module) {
			if(!empty($manifest['modules'][$module])) {
				$report->pass('requires.module.'.$module, 'Module will be enabled by this mode');
				continue;
			}
			if(!isset($this->resolvers['module_status'])) {
				$report->skip('requires.module.'.$module, 'Module status resolver is not configured');
				continue;
			}
			$status = call_user_func($this->resolvers['module_status'], $module);
			if($status === null) {
				$report->skip('requires.module.'.$module, 'Module status is unknown in current environment');
			} elseif(!$status) {
				$report->error('precheck_module_disabled', 'Required module is disabled', ['module' => $module]);
			} else {
				$report->pass('requires.module.'.$module, 'Module is enabled');
			}
		}

		foreach((array)($requires['plugins'] ?? []) as $plugin) {
			if(is_array($plugin)) {
				$identifier = (string)($plugin['id'] ?? '');
				$module = (string)($plugin['module'] ?? '');
				$name = (string)($plugin['name'] ?? '');
			} else {
				$parts = explode(':', (string)$plugin, 2);
				$identifier = $parts[0];
				$module = $parts[1] ?? '';
				$name = '';
			}
			if($identifier === '') {
				continue;
			}
			if(!isset($this->resolvers['plugin_available'])) {
				$report->skip('requires.plugin.'.$identifier, 'Plugin availability resolver is not configured');
				continue;
			}
			$available = call_user_func($this->resolvers['plugin_available'], $identifier);
			if($available === null) {
				$report->skip('requires.plugin.'.$identifier, 'Plugin availability is unknown in current environment');
			} elseif(!$available) {
				$report->error('precheck_plugin_missing', 'Required plugin is not available', [
					'plugin' => $identifier,
					'module' => $module,
					'name' => $name,
				]);
			} else {
				$report->pass('requires.plugin.'.$identifier, 'Plugin is available', ['plugin' => $identifier]);
			}
		}

		foreach((array)($requires['apps'] ?? []) as $app) {
			$id = is_array($app) ? ($app['id'] ?? '') : (string)$app;
			if($id === '') {
				continue;
			}
			$file = $this->root().'source/app/'.$id.'/'.$id.'.php';
			if(is_file($file)) {
				$report->pass('requires.app.'.$id, 'Application entry found', ['app' => $id]);
			} else {
				$report->error('precheck_app_missing', 'Application directory does not exist under source/app', [
					'app' => $id,
					'name' => $app['name'] ?? '',
					'install' => $app['install'] ?? '',
					'file' => $file,
				]);
				continue;
			}
			foreach((array)($app['tables'] ?? []) as $table) {
				if(!isset($this->resolvers['table_exists'])) {
					$report->skip('requires.app.'.$id.'.table.'.$table, 'Install marker resolver is not configured');
					continue;
				}
				$exists = call_user_func($this->resolvers['table_exists'], $table);
				if($exists === null) {
					$report->skip('requires.app.'.$id.'.table.'.$table, 'Install state is unknown in current environment');
				} elseif(!$exists) {
					$report->error('precheck_app_not_installed', 'Application is not installed', [
						'app' => $id,
						'name' => $app['name'] ?? '',
						'install' => $app['install'] ?? '',
						'table' => $table,
					]);
				} else {
					$report->pass('requires.app.'.$id.'.table.'.$table, 'Application is installed');
				}
			}
		}

		foreach((array)($requires['tables'] ?? []) as $table) {
			if(!isset($this->resolvers['table_exists'])) {
				$report->skip('requires.table.'.$table, 'Table resolver is not configured');
				continue;
			}
			$exists = call_user_func($this->resolvers['table_exists'], $table);
			if($exists === null) {
				$report->skip('requires.table.'.$table, 'Table existence is unknown in current environment');
			} elseif(!$exists) {
				$report->error('precheck_table_missing', 'Required data table does not exist', ['table' => $table]);
			} else {
				$report->pass('requires.table.'.$table, 'Table exists');
			}
		}
	}

	protected function root() {
		$base = defined('DISCUZ_ROOT') ? DISCUZ_ROOT : dirname(__FILE__, 4).'/';
		return rtrim(str_replace('\\', '/', $base), '/').'/';
	}
}
