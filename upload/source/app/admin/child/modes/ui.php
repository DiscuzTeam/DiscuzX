<?php

/**
 * [Discuz!] (C)2001-2099 Discuz! Team
 * This is NOT a freeware, use is subject to license terms
 * https://license.discuz.vip
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

/**
 * 站点模式后台 UI 组件
 */
class modes_ui {

	public static function styles() {
		echo <<<'CSS'
<style>
.mode-ui{--mode-accent:var(--root-base,#2563eb);--mode-accent-soft:rgba(37,99,235,.08);--mode-accent-soft:color-mix(in srgb,var(--root-base) 10%,transparent);--mode-border:var(--dz-BOR-ed,#e5e7eb);--mode-bg:var(--dz-BG-5,#f8fafc);--mode-text:var(--dz-FC-333,#1f2328);--mode-muted:var(--dz-FC-999,#6b7280);color:var(--mode-text);font-size:13px}
.mode-ui *{box-sizing:border-box}
.mode-ui a{text-decoration:none}
.mode-ui-hero{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;padding:22px 24px;margin:0 0 16px;border:1px solid var(--mode-border);border-radius:14px;background:linear-gradient(135deg,var(--mode-accent-soft),transparent 64%),var(--mode-bg)}
.mode-ui-hero-main{min-width:0}
.mode-ui-hero h2{margin:0 0 6px;font-size:20px;line-height:1.35;color:var(--mode-text)}
.mode-ui-hero p{margin:0;max-width:760px;color:var(--mode-muted);font-size:13px;line-height:1.7}
.mode-ui-hero-actions{display:flex;flex-wrap:wrap;gap:8px;justify-content:flex-end;flex:0 0 auto}
.mode-ui-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:0 0 18px}
.mode-ui-stat{padding:14px 16px;border:1px solid var(--mode-border);border-radius:12px;background:var(--mode-bg)}
.mode-ui-stat-label{color:var(--mode-muted);font-size:12px;line-height:1.5}
.mode-ui-stat-value{margin-top:6px;font-size:18px;font-weight:600;line-height:1.35;color:var(--mode-text);word-break:break-all}
.mode-ui-stat-hint{margin-top:4px;color:var(--mode-muted);font-size:11px;line-height:1.5}
.mode-ui-panel{margin:0 0 16px;border:1px solid var(--mode-border);border-radius:12px;background:var(--mode-bg);overflow:auto}
.mode-ui-panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 16px;border-bottom:1px solid var(--mode-border);font-size:13px;font-weight:600;color:var(--mode-text)}
.mode-ui-panel-head span{font-weight:400;color:var(--mode-muted);font-size:12px}
.mode-ui-panel-body{padding:16px}
.mode-ui-table{width:100%;border-collapse:collapse}
.mode-ui-table th{padding:10px 14px;border-bottom:1px solid var(--mode-border);background:rgba(127,127,127,.04);color:var(--mode-muted);font-size:12px;font-weight:500;text-align:left;white-space:nowrap}
.mode-ui-table td{padding:12px 14px;border-bottom:1px solid var(--mode-border);vertical-align:top;line-height:1.6}
.mode-ui-table tr:last-child td{border-bottom:0}
.mode-ui-table tbody tr:hover td{background:var(--mode-accent-soft)}
.mode-ui-name{font-size:14px;font-weight:600;color:var(--mode-text);line-height:1.5}
.mode-ui-sub{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:5px;color:var(--mode-muted);font-size:12px}
.mode-ui-desc{max-width:460px;margin-top:6px;color:var(--mode-muted);font-size:12px;line-height:1.6}
.mode-ui-code{display:inline-block;max-width:360px;padding:2px 7px;border-radius:6px;background:rgba(127,127,127,.08);color:var(--mode-text);font-family:Consolas,Monaco,'Courier New',monospace;font-size:12px;line-height:1.6;word-break:break-all}
.mode-ui-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border:1px solid transparent;border-radius:999px;font-size:11px;line-height:1.7;white-space:nowrap}
.mode-ui-badge-blue{color:var(--root-base,#1d4ed8);background:rgba(37,99,235,.1);background:color-mix(in srgb,var(--root-base) 12%,transparent);border-color:rgba(37,99,235,.18);border-color:color-mix(in srgb,var(--root-base) 22%,transparent)}
.mode-ui-badge-green{color:#15803d;background:rgba(22,163,74,.1);border-color:rgba(22,163,74,.18)}
.mode-ui-badge-red{color:#b91c1c;background:rgba(220,38,38,.1);border-color:rgba(220,38,38,.18)}
.mode-ui-badge-amber{color:#b45309;background:rgba(245,158,11,.12);border-color:rgba(245,158,11,.2)}
.mode-ui-badge-gray{color:var(--mode-muted);background:rgba(127,127,127,.08);border-color:rgba(127,127,127,.14)}
.mode-ui-btn,.mode-ui-btn:link,.mode-ui-btn:visited{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:7px 13px;border:1px solid var(--mode-border);border-radius:8px;background:transparent;color:var(--mode-text) !important;font-size:12px;line-height:1.5;cursor:pointer;transition:background .15s ease,border-color .15s ease,color .15s ease}
.mode-ui-btn:hover{border-color:var(--mode-accent);background:var(--mode-accent-soft);color:var(--mode-accent) !important}
.mode-ui-btn-primary,.mode-ui-btn-primary:link,.mode-ui-btn-primary:visited{border-color:var(--mode-accent);background:var(--mode-accent);color:#fff !important}
.mode-ui-btn-primary:hover{border-color:var(--mode-accent);background:var(--mode-accent);color:#fff !important;filter:brightness(.92)}
.mode-ui-btn-primary:active{filter:brightness(.86)}
.mode-ui-btn-danger,.mode-ui-btn-danger:link,.mode-ui-btn-danger:visited{border-color:rgba(220,38,38,.35);color:#b91c1c !important}
.mode-ui-btn-danger:hover{border-color:#dc2626;background:rgba(220,38,38,.06);color:#b91c1c !important}
.mode-ui-btn-sm{padding:5px 10px;font-size:12px;border-radius:7px}
.mode-ui-actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center}
.mode-ui-note{padding:11px 14px;border-radius:10px;border:1px solid var(--mode-border);background:var(--mode-bg);color:var(--mode-muted);font-size:12px;line-height:1.7}
.mode-ui-note-error{border-color:rgba(220,38,38,.25);background:rgba(220,38,38,.05);color:#b91c1c}
.mode-ui-note-warn{border-color:rgba(245,158,11,.28);background:rgba(245,158,11,.07);color:#b45309}
.mode-ui-note-ok{border-color:rgba(22,163,74,.25);background:rgba(22,163,74,.06);color:#15803d}
.mode-ui-report{list-style:none;margin:0;padding:0}
.mode-ui-report li{display:flex;gap:10px;padding:10px 0;border-bottom:1px dashed var(--mode-border);line-height:1.65}
.mode-ui-report li:last-child{border-bottom:0}
.mode-ui-report .mode-ui-report-code{flex:0 0 auto;color:var(--mode-muted);font-family:Consolas,Monaco,monospace;font-size:11px;padding-top:1px}
.mode-ui-report .mode-ui-report-text{min-width:0;color:var(--mode-text);font-size:12px;word-break:break-word}
.mode-ui-report .mode-ui-report-context{margin-top:3px;color:var(--mode-muted);font-size:11px;font-family:Consolas,Monaco,monospace;word-break:break-all}
.mode-ui-meta{display:grid;grid-template-columns:120px minmax(0,1fr);gap:0;margin:0}
.mode-ui-meta dt{padding:9px 0;color:var(--mode-muted);font-size:12px;border-bottom:1px dashed var(--mode-border)}
.mode-ui-meta dd{margin:0;padding:9px 0;color:var(--mode-text);font-size:12px;border-bottom:1px dashed var(--mode-border);word-break:break-word}
.mode-ui-meta dt:last-of-type,.mode-ui-meta dd:last-of-type{border-bottom:0}
.mode-ui-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px}
.mode-ui-form{display:flex;flex-wrap:wrap;align-items:center;gap:10px}
.mode-ui-form label{display:inline-flex;align-items:center;gap:6px;color:var(--mode-text);font-size:12px}
.mode-ui-input{padding:7px 10px;border:1px solid var(--mode-border);border-radius:8px;background:transparent;color:var(--mode-text);font-size:12px;line-height:1.5}
.mode-ui-empty{padding:34px 16px;text-align:center;color:var(--mode-muted);font-size:13px}
.mode-ui-diff-old{color:var(--mode-muted)}
.mode-ui-diff-new{color:#15803d}
.mode-ui-input:focus,.mode-ui-btn:focus-visible{border-color:var(--mode-accent);outline:2px solid var(--mode-accent-soft);outline-offset:1px}
body.st-d .mode-ui{--mode-border:rgba(255,255,255,.14);--mode-bg:rgba(255,255,255,.04);--mode-text:#e6e8eb;--mode-muted:#9aa0a6}
body.st-d .mode-ui-code{background:rgba(255,255,255,.08)}
body.st-d .mode-ui-table th{background:rgba(255,255,255,.04)}
.mode-ui-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(330px,1fr));gap:14px}
.mode-ui-card{display:flex;flex-direction:column;gap:10px;padding:16px 18px;border:1px solid var(--mode-border);border-radius:12px;background:var(--mode-bg);transition:border-color .15s ease,box-shadow .15s ease}
.mode-ui-card:hover{border-color:var(--mode-accent);box-shadow:0 6px 20px -16px rgba(0,0,0,.45)}
.mode-ui-card-current{border-color:var(--mode-accent);box-shadow:inset 0 0 0 1px var(--mode-accent)}
.mode-ui-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}
.mode-ui-card-title{margin:0;font-size:15px;font-weight:600;line-height:1.45;color:var(--mode-text)}
.mode-ui-card-desc{margin:0;color:var(--mode-muted);font-size:12px;line-height:1.75}
.mode-ui-card-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.mode-ui-card-foot{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:auto;padding-top:2px}
.mode-ui-chips{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0 0}
.mode-ui-chip{display:inline-flex;align-items:baseline;gap:6px;padding:6px 12px;border:1px solid var(--mode-border);border-radius:999px;background:var(--mode-bg);color:var(--mode-text);font-size:12px;line-height:1.6}
.mode-ui-chip b{color:var(--root-base,#2563eb);font-size:14px;font-weight:600}
.mode-ui-lead{margin:0;color:var(--mode-text);font-size:13px;line-height:1.85}
.mode-ui-lead strong{color:var(--root-base,#2563eb);font-weight:600}
.mode-ui-details{margin-top:14px;padding-top:12px;border-top:1px dashed var(--mode-border)}
.mode-ui-details>summary{cursor:pointer;color:var(--mode-muted);font-size:12px;line-height:1.7;list-style:none}
.mode-ui-details>summary::-webkit-details-marker{display:none}
.mode-ui-details>summary::before{content:'▸';display:inline-block;margin-right:6px}
.mode-ui-details[open]>summary::before{content:'▾'}
.mode-ui-details>summary:hover{color:var(--root-base,#2563eb)}
.mode-ui-details>table{margin-top:10px}
.mode-ui-stat-value-red{color:#b91c1c!important}
.mode-ui-stat-value-amber{color:#b45309!important}
.mode-ui-stat-value-green{color:#15803d!important}
body.st-d .mode-ui-stat-value-red{color:#f87171!important}
body.st-d .mode-ui-stat-value-amber{color:#fbbf24!important}
body.st-d .mode-ui-stat-value-green{color:#4ade80!important}
@media (max-width:1100px){.mode-ui-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.mode-ui-grid{grid-template-columns:1fr}}
@media (max-width:760px){.mode-ui-hero{flex-direction:column}.mode-ui-hero-actions{justify-content:flex-start}.mode-ui-stats{grid-template-columns:1fr}}
</style>
CSS;
	}

	public static function badge($text, $tone = 'gray') {
		return '<span class="mode-ui-badge mode-ui-badge-'.self::tone($tone).'">'.dhtmlspecialchars($text).'</span>';
	}

	public static function button($text, $url = '', $tone = 'secondary', $attrs = '') {
		$class = 'mode-ui-btn mode-ui-btn-sm'.($tone === 'primary' ? ' mode-ui-btn-primary' : '').($tone === 'danger' ? ' mode-ui-btn-danger' : '');
		if($url === '') {
			return '<button type="submit" class="'.$class.'" '.$attrs.'>'.dhtmlspecialchars($text).'</button>';
		}
		return '<a class="'.$class.'" href="'.dhtmlspecialchars($url).'" '.$attrs.'>'.dhtmlspecialchars($text).'</a>';
	}

	public static function stat($label, $value, $hint = '', $tone = '') {
		$html = '<div class="mode-ui-stat">';
		$html .= '<div class="mode-ui-stat-label">'.dhtmlspecialchars($label).'</div>';
		$html .= '<div class="mode-ui-stat-value'.($tone !== '' ? ' mode-ui-stat-value-'.self::tone($tone) : '').'">'.dhtmlspecialchars($value).'</div>';
		if($hint !== '') {
			$html .= '<div class="mode-ui-stat-hint">'.dhtmlspecialchars($hint).'</div>';
		}
		return $html.'</div>';
	}

	public static function code($value) {
		if($value === null || $value === '') {
			return '<span class="mode-ui-diff-old">-</span>';
		}
		if(is_array($value)) {
			$value = json_encode($value, JSON_UNESCAPED_UNICODE);
		}
		return '<code class="mode-ui-code" title="'.dhtmlspecialchars((string)$value).'">'.dhtmlspecialchars((string)$value).'</code>';
	}

	public static function change_type_label($type) {
		$type = strtolower(trim((string)$type));
		$aliases = [
			'settings' => 'setting',
			'config' => 'setting',
			'navigation' => 'nav',
			'modules' => 'module',
			'blocks' => 'block',
			'skin' => 'style',
			'plugins' => 'plugin',
		];
		if(isset($aliases[$type])) {
			$type = $aliases[$type];
		}
		$known = ['setting', 'nav', 'module', 'diy', 'block', 'style', 'template', 'plugin', 'forum', 'usergroup', 'portal'];
		if(!in_array($type, $known, true)) {
			$type = 'other';
		}
		return cplang('modes_change_type_'.$type);
	}

	public static function message($row) {
		if(!is_array($row)) {
			return (string)$row;
		}
		$code = isset($row['code']) ? (string)$row['code'] : '';
		$message = isset($row['message']) ? (string)$row['message'] : '';
		if($code !== '') {
			$translated = cplang('modes_code_'.$code, false);
			if($translated !== '') {
				if(strpos($translated, '{detail}') !== false) {
					$translated = cplang('modes_code_'.$code, ['detail' => $message], false);
				}
				return $translated;
			}
		}
		return $message !== '' ? $message : $code;
	}

	public static function report($rows, $tone = 'red') {
		if(empty($rows)) {
			return '';
		}
		$html = '<ul class="mode-ui-report">';
		foreach((array)$rows as $row) {
			$code = is_array($row) ? ($row['code'] ?? '') : '';
			$text = is_array($row) ? self::message($row) : (string)$row;
			$context = is_array($row) && !empty($row['context']) ? json_encode($row['context'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
			$html .= '<li>';
			if($code !== '') {
				$html .= '<span class="mode-ui-report-code">'.dhtmlspecialchars($code).'</span>';
			}
			$html .= '<div class="mode-ui-report-text">'.dhtmlspecialchars($text);
			if($context !== '') {
				$html .= '<div class="mode-ui-report-context">'.dhtmlspecialchars($context).'</div>';
			}
			$html .= '</div></li>';
		}
		return $html.'</ul>';
	}

	public static function back_link($url, $text = '') {
		if($text === '') {
			$text = cplang('modes_back_list');
		}
		return '<a class="mode-ui-btn mode-ui-btn-sm" href="'.dhtmlspecialchars($url).'">&larr; '.dhtmlspecialchars($text).'</a>';
	}

	protected static function tone($tone) {
		return in_array($tone, ['blue', 'green', 'red', 'amber', 'gray'], true) ? $tone : 'gray';
	}
}
