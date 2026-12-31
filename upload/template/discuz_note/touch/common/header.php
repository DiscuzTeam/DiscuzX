<?php exit('Access Denied');?>
<!--{template common/nb_cfg}-->
<!--{subtemplate common/header_common}-->
{cells common/header/css}
{cells common/header/js}
<style>
:root {
	--nb-accent: {$nb_cfg[accent]};
	--nb-accent-deep: {$nb_cfg[accent_deep]};
	--nb-accent-soft: {$nb_cfg[accent_soft]};
	--nb-paper: {$nb_cfg[paper]};
	--nb-paper-deep: {$nb_cfg[paper_deep]};
	--nb-surface: {$nb_cfg[surface]};
	--nb-surface-2: {$nb_cfg[surface_2]};
	--nb-ink: {$nb_cfg[ink]};
	--nb-ink-2: {$nb_cfg[ink_2]};
	--nb-muted: {$nb_cfg[muted]};
	--nb-line: {$nb_cfg[line]};
	--nb-line-soft: {$nb_cfg[line_soft]};
	--nb-footer-bg: {$nb_cfg[footer_bg]};
	--nb-footer-text: {$nb_cfg[footer_text]};
	--nb-serif: {$nb_cfg[font_display]};
	--nb-sans: {$nb_cfg[font_body]};
	--nb-width: {$nb_cfg[width]}px;
	--nb-measure: {$nb_cfg[measure]}px;
	--nb-radius: {$nb_cfg[radius]}px;
	--nb-prose-size: {$nb_cfg[prose_size]}px;
	--nb-prose-lh: {$nb_cfg[prose_lh]};
}
body {
	--dz-BG-body: {$nb_cfg[paper]};
	--dz-BG-color: {$nb_cfg[accent]};
	--dz-BG-0: {$nb_cfg[surface]};
	--dz-BG-1: {$nb_cfg[ink]};
	--dz-BG-2: #b4573d;
	--dz-BG-3: #a8641d;
	--dz-BG-4: #8f9b78;
	--dz-BG-5: {$nb_cfg[surface_2]};
	--dz-BG-6: {$nb_cfg[line]};
	--dz-BG-n: {$nb_cfg[accent_soft]};
	--dz-FC-color: {$nb_cfg[accent]};
	--dz-FC-fff: #ffffff;
	--dz-FC-333: {$nb_cfg[ink_2]};
	--dz-FC-666: #5f584f;
	--dz-FC-777: #6f675d;
	--dz-FC-888: {$nb_cfg[muted]};
	--dz-FC-999: #938a80;
	--dz-FC-aaa: #a89f95;
	--dz-FC-bbb: #bdb4a9;
	--dz-FC-ccc: #cfc7bb;
	--dz-FC-ddd: {$nb_cfg[line_soft]};
	--dz-FC-nnn: #b08b74;
	--dz-FC-light: #a8641d;
	--dz-FC-a: #b4573d;
	--dz-FC-v: #7b8f5f;
	--dz-FC-t: transparent;
	--dz-BOR-ed: {$nb_cfg[line]};
}
<!--{if $_GET['diy'] != 'yes' && $_GET['mobilediy'] != 'yes'}-->.discuz_diy .area {background:none;min-height:0}<!--{/if}-->
<!--{if !empty($_G['style']['touch_style_addcss'])}-->$_G['style']['touch_style_addcss']<!--{/if}-->
</style>
<script type="text/javascript" src="template/discuz_note/static/js/note.js?v=20261124v" defer></script>
</head>

<body id="{$_G['basescript']}" class="nb-body nb-m-body pg_{CURMODULE} discuz_diy">
<!--{hook/global_header_mobile}-->
<div id="append_parent"></div>
<div id="ajaxwaitid"></div>

<header class="nb-mhead" id="nb-header">
	<div class="nb-mhead__inner">
		<!--{if $nb_cfg['m_nav']}-->
		<button type="button" class="nb-mhead__burger" data-nb-burger aria-label="{lang nb_015}" aria-expanded="false"><span></span><span></span><span></span></button>
		<!--{else}-->
		<a class="nb-mhead__burger" href="home.php?mod=space&do=blog&view=all" aria-label="{lang nb_269}"><span></span><span></span><span></span></a>
		<!--{/if}-->

		<a class="nb-mhead__brand" href="{if $_G['setting']['domain']['app']['default']}{$_G['scheme']}://{$_G['setting']['domain']['app']['default']}/{else}./{/if}">
			<!--{if $nb_cfg['logo']}--><img class="nb-mhead__logo" src="{$nb_cfg['logo']}" alt="$nb_bbname" /><!--{/if}-->
			<strong>$nb_bbname</strong>
			<!--{if $nb_cfg['site_sub']}--><em>{$nb_cfg['site_sub']}</em><!--{/if}-->
		</a>

		<div class="nb-mhead__tools">
			<!--{if $nb_cfg['m_search']}-->
			<button type="button" class="nb-mhead__icon" data-nb-msearch aria-label="{lang nb_010}"><i class="dm-search" aria-hidden="true"></i></button>
			<!--{/if}-->
			<!--{if $_G['uid']}-->
			<a class="nb-mhead__avatar" href="home.php?mod=space&uid=$_G[uid]"><!--{avatar($_G['uid'], 'small')}--></a>
			<!--{else}-->
			<a class="nb-mhead__icon" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;" aria-label="{lang login}"><i class="dm-profile" aria-hidden="true"></i></a>
			<!--{/if}-->
		</div>
	</div>

	<!--{if $nb_cfg['m_search']}-->
	<form class="nb-msearch" role="search" action="home.php" method="get">
		<input type="hidden" name="mod" value="space" />
		<input type="hidden" name="do" value="blog" />
		<input type="hidden" name="view" value="all" />
		<input type="text" name="searchkey" value="<!--{if !empty($searchkey)}-->$searchkey<!--{/if}-->" placeholder="{$nb_cfg['search_ph']}" autocomplete="off" />
		<button type="submit" class="nb-btn nb-btn--sm">{lang nb_010}</button>
	</form>
	<!--{/if}-->

</header>

<!--{if $nb_cfg['m_nav']}-->
<div class="nb-sheet" id="nb-sheet" aria-hidden="true">
	<div class="nb-sheet__mask" data-nb-drawer-close></div>
	<aside class="nb-sheet__panel" role="dialog" aria-modal="true" aria-label="{lang nb_270}">
		<div class="nb-sheet__head">
			<!--{if $_G['uid']}-->
			<a class="nb-sheet__me" href="home.php?mod=space&uid=$_G[uid]">
				<span class="nb-avatar nb-avatar--md"><!--{avatar($_G['uid'], 'middle')}--></span>
				<span class="nb-sheet__metext">
					<strong>$_G[member][username]</strong>
					<em>$_G[group][grouptitle]</em>
				</span>
			</a>
			<!--{else}-->
			<a class="nb-sheet__me" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">
				<span class="nb-avatar nb-avatar--md"><!--{avatar(0, 'middle')}--></span>
				<span class="nb-sheet__metext">
					<strong>{lang login}</strong>
					<em>{lang nb_271}</em>
				</span>
			</a>
			<!--{/if}-->
			<button type="button" class="nb-sheet__close" data-nb-drawer-close aria-label="{lang nb_272}">
				<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6.6 6.6 10.8 10.8M17.4 6.6 6.6 17.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
			</button>
		</div>

		<div class="nb-sheet__scroll">
			<p class="nb-sheet__label">{lang nb_009}</p>
			<a class="nb-sheet__item" href="home.php?mod=space&do=blog&view=all"><span>{lang nb_001}</span><i class="dm-c-right" aria-hidden="true"></i></a>
			<a class="nb-sheet__item" href="home.php?mod=space&do=blog&view=me"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->><span>{lang nb_004}</span><i class="dm-c-right" aria-hidden="true"></i></a>
			<!--{if helper_access::check_module('friend')}-->
			<a class="nb-sheet__item" href="home.php?mod=space&do=blog&view=we"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->><span>{lang nb_003}</span><i class="dm-c-right" aria-hidden="true"></i></a>
			<!--{/if}-->

			<!--{if $_G['setting']['navs']}-->
			<p class="nb-sheet__label">{lang nb_042}</p>
			<!--{loop $_G['setting']['navs'] $nav}-->
				<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1) || ($nav['level'] == 4 && !empty($nav['data']['perm']) && forumperm($nav['data']['perm']))) && strpos($nav['filename'], 'do=blog') === false}-->
				<a class="nb-sheet__item" href="$nav[filename]"><span>$nav[navname]</span><i class="dm-c-right" aria-hidden="true"></i></a>
				<!--{/if}-->
			<!--{/loop}-->
			<!--{/if}-->

			<!--{if $_G['uid']}-->
			<p class="nb-sheet__label">{lang nb_046}</p>
			<a class="nb-sheet__item" href="home.php?mod=space&do=notice"><span>{lang remind}</span><i class="dm-c-right" aria-hidden="true"></i></a>
			<a class="nb-sheet__item" href="home.php?mod=spacecp"><span>{lang setup}</span><i class="dm-c-right" aria-hidden="true"></i></a>
			<a class="nb-sheet__item" href="member.php?mod=logging&action=logout&formhash={FORMHASH}"><span>{lang logout}</span><i class="dm-c-right" aria-hidden="true"></i></a>
			<!--{/if}-->
		</div>

		<div class="nb-sheet__foot">
			<!--{if $_G['uid']}-->
			<a class="nb-btn nb-btn--ghost nb-btn--sm" href="home.php?mod=space&uid=$_G[uid]">{lang nb_014}</a>
			<!--{if helper_access::check_module('blog')}--><a class="nb-btn nb-btn--sm" href="home.php?mod=spacecp&ac=blog">{$nb_cfg['m_publish']}</a><!--{/if}-->
			<!--{else}-->
			<a class="nb-btn nb-btn--sm nb-btn--block" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
			<!--{/if}-->
		</div>
	</aside>
</div>
<!--{/if}-->

<!--{if $nb_cfg['show_progress']}-->
<div class="nb-progress" id="nb-progress" aria-hidden="true"><span></span></div>
<!--{/if}-->
