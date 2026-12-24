<?php exit('Access Denied');?>
<!--{template common/lc_cfg}-->
<!--{subtemplate common/header_common}-->
{cells common/header/css}
{cells common/header/js}
<style>
	body {
		--dz-BG-body:#f4f2ec;
		--dz-BG-color:#2e6b56;
		--dz-BG-0:#fffefb;
		--dz-BG-1:#161a18;
		--dz-BG-2:#b06a3c;
		--dz-BG-3:#a8641d;
		--dz-BG-4:#7f9c74;
		--dz-BG-5:#f6f3ec;
		--dz-BG-6:#ddd8cb;
		--dz-BG-n:#c3d6cb;
		--dz-FC-color:#2e6b56;
		--dz-FC-fff:#ffffff;
		--dz-FC-333:#3d4742;
		--dz-FC-666:#5c6a62;
		--dz-FC-777:#6d7a72;
		--dz-FC-888:#79847d;
		--dz-FC-999:#87928b;
		--dz-FC-aaa:#a5aea8;
		--dz-FC-bbb:#bcc3be;
		--dz-FC-ccc:#cdd3ce;
		--dz-FC-ddd:#e2dfd6;
		--dz-FC-nnn:#7f9c8e;
		--dz-FC-light:#a8641d;
		--dz-FC-a:#b4573d;
		--dz-FC-v:#5c8a68;
		--dz-FC-t:transparent;
		--dz-BOR-ed:#e6e2d8;
	}
	<!--{if $_GET['diy'] != 'yes' && $_GET['mobilediy'] != 'yes'}-->.discuz_diy .area {background:none;min-height:0}<!--{/if}-->
	<!--{if $_G['style']['touch_style_addcss']}-->$_G['style']['touch_style_addcss']<!--{/if}-->
	:root {
		--lc-accent: {$lc_cfg[accent]};
		--lc-accent-strong: {$lc_cfg[accent_strong]};
		--lc-accent-soft: {$lc_cfg[accent_soft]};
		--lc-bg: {$lc_cfg[bg]};
		--lc-bg-deep: {$lc_cfg[bg_deep]};
		--lc-surface: {$lc_cfg[surface]};
		--lc-surface-2: {$lc_cfg[surface_2]};
		--lc-ink: {$lc_cfg[ink]};
		--lc-muted: {$lc_cfg[muted]};
		--lc-line: {$lc_cfg[line]};
		--lc-line-soft: {$lc_cfg[line_soft]};
		--lc-line-strong: {$lc_cfg[line_strong]};
		--lc-footer-bg: {$lc_cfg[footer_bg]};
		--lc-footer-text: {$lc_cfg[footer_text]};
		--lc-font-display: {$lc_cfg[font_display]};
		--lc-radius-lg: {$lc_cfg[radius]}px;
		--lc-radius: {$lc_cfg[radius_md]}px;
		--lc-radius-sm: {$lc_cfg[radius_sm]}px;
	}
</style>
</head>
<body id="{$_G['basescript']}" class="pg_{CURMODULE} discuz_diy lc-touch">
<!--{hook/global_header_mobile}-->
<div id="append_parent"></div>
<div id="ajaxwaitid"></div>
