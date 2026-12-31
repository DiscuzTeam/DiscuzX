<?php exit('Access Denied');?>
<!--{template common/nb_cfg}-->
<!--{subtemplate common/header_common}-->
{cells common/header/css}
{cells common/header/js}
<style type="text/css">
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
</style>
<script type="text/javascript" src="template/discuz_note/static/js/note.js?v=20261124v" defer></script>
</head>

<body id="nv_{$_G[basescript]}" class="nb-body pg_{CURMODULE}<!--{if $_G['basescript'] == 'home' && CURMODULE == 'space'}--> nb-body--space<!--{/if}-->" onkeydown="if(event.keyCode==27) return false;">
	<div id="append_parent"></div><div id="ajaxwaitid"></div>
	<!--{if $_GET['diy'] == 'yes' && check_diy_perm($topic)}-->
		<!--{template common/header_diy}-->
	<!--{/if}-->
	<!--{if check_diy_perm($topic)}-->
		<!--{template common/header_diynav}-->
	<!--{/if}-->
	<!--{if CURMODULE == 'topic' && $topic && empty($topic['useheader']) && check_diy_perm($topic)}-->
		$diynav
	<!--{/if}-->
	<!--{if empty($topic) || $topic['useheader']}-->
		<!--{if $nb_cfg['mobile_tip'] && $_G['setting']['mobile']['allowmobile'] && (!$_G['setting']['cacheindexlife'] && !$_G['setting']['cachethreadon'] || $_G['uid']) && ($_GET['diy'] != 'yes' || !$_GET['inajax']) && ($_G['mobile'] != '' && $_G['cookie']['mobile'] == '' && $_GET['mobile'] != 'no')}-->
			<div class="nb-mobile-tip">{lang your_mobile_browser}<a href="{$_G['siteurl']}forum.php?mobile=yes">{lang go_to_mobile}</a><span class="nb-dot"></span><a href="$_G['setting']['mobile']['nomobileurl']">{lang to_be_continue}</a></div>
		<!--{/if}-->
		<!--{if !empty($_G['setting']['shortcut']) && $_G['member'][credits] >= $_G['setting']['shortcut']}-->
			<div id="shortcut">
				<span><a href="javascript:;" id="shortcutcloseid" title="{lang close}">{lang close}</a></span>
				{lang shortcut_notice}
				<a href="javascript:;" id="shortcuttip">{lang shortcut_add}</a>
			</div>
			<script type="text/javascript">setTimeout(setShortcut, 2000);</script>
		<!--{/if}-->

		<!--{hook/global_cpnav_top}-->

		<!--{eval $nb_mnid = getcurrentnav(); $nb_has_blog_nav = 0; $nb_nav_count = 0;}-->
		<!--{loop $_G['setting']['navs'] $nav}-->
			<!--{if is_array($nav) && !empty($nav['filename']) && strpos($nav['filename'], 'do=blog') !== false}--><!--{eval $nb_has_blog_nav = 1;}--><!--{/if}-->
		<!--{/loop}-->

		<header class="nb-header<!--{if $nb_cfg['header_sticky']}--> is-sticky<!--{/if}-->" id="nb-header">
			<div class="nb-header__inner nb-shell">
				<a class="nb-brand" href="{if $_G['setting']['domain']['app']['default']}{$_G['scheme']}://{$_G['setting']['domain']['app']['default']}/{else}./{/if}" title="$_G[setting][bbname]">
					<!--{if $nb_cfg['logo']}-->
					<img class="nb-brand__img" src="{$nb_cfg['logo']}" alt="$nb_bbname" />
					<!--{else}-->
					<span class="nb-brand__mark" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M5.2 18.6c3.5-.5 5.6-2.6 6.2-6.1.6-3.5 2.7-5.6 6.2-6.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="17.9" cy="5.8" r="2.1" fill="currentColor"/><path d="M5.2 12.9c2.2 0 3.7-.6 4.6-1.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" opacity=".5"/></svg>
					</span>
					<!--{/if}-->
					<span class="nb-brand__text">
						<strong>$nb_bbname</strong>
						<!--{if $nb_cfg['site_sub']}--><em>{$nb_cfg['site_sub']}</em><!--{/if}-->
					</span>
				</a>

				<!--{if $nb_cfg['nav_show']}-->
				<nav class="nb-nav" aria-label="{lang nb_008}">
					<ul class="nb-nav__list">
						<!--{if !$nb_has_blog_nav}-->
						<li class="nb-nav__item<!--{if $_G['basescript'] == 'home' && $_GET['do'] == 'blog'}--> is-active<!--{/if}-->">
							<a class="nb-nav__link" href="home.php?mod=space&do=blog&view=all">{lang nb_009}</a>
						</li>
						<!--{/if}-->
						<!--{loop $_G['setting']['navs'] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1) || ($nav['level'] == 4 && !empty($nav['data']['perm']) && forumperm($nav['data']['perm']))) && $nb_nav_count < $nb_cfg['nav_limit']}-->
								<!--{eval $nb_nav_count++;}-->
								<li class="nb-nav__item<!--{if $nb_mnid == $nav[navid] || substr($_SERVER['REQUEST_URI'], 1) == str_replace('./', '', $nav[filename])}--> is-active<!--{/if}-->">
									<a class="nb-nav__link" href="$nav[filename]">$nav[navname]</a>
								</li>
							<!--{/if}-->
						<!--{/loop}-->
					</ul>
					<!--{hook/global_nav_extra}-->
				</nav>
				<!--{/if}-->

				<div class="nb-tools">
					<!--{if $nb_cfg['search_show']}-->
					<form class="nb-search" role="search" action="home.php" method="get">
						<input type="hidden" name="mod" value="space" />
						<input type="hidden" name="do" value="blog" />
						<input type="hidden" name="view" value="all" />
						<div class="nb-search__field">
							<button type="submit" class="nb-search__go" aria-label="{lang nb_010}">
								<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="5.8" stroke="currentColor" stroke-width="1.7"/><path d="m15.4 15.4 4.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
							</button>
							<input type="text" name="searchkey" value="<!--{if !empty($searchkey)}-->$searchkey<!--{/if}-->" placeholder="{$nb_cfg['search_ph']}" aria-label="{lang nb_011}" autocomplete="off" />
						</div>
					</form>
					<!--{/if}-->

					<!--{if $nb_cfg['publish_show'] && helper_access::check_module('blog')}-->
						<!--{if $_G['uid']}-->
						<a class="nb-btn nb-btn--sm nb-publish" href="home.php?mod=spacecp&ac=blog">
							<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 18.2h3.1l8-8a2.2 2.2 0 0 0-3.1-3.1l-8 8v3.1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m12.4 8.7 2.9 2.9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
							<span>{$nb_cfg['publish_text']}</span>
						</a>
						<!--{else}-->
						<a class="nb-btn nb-btn--sm nb-publish" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{$nb_cfg['publish_text']}</a>
						<!--{/if}-->
					<!--{/if}-->

					<!--{if $_G['uid']}-->
						<!--{if $nb_cfg['user_menu']}-->
						<div class="nb-user" data-nb-user>
							<button type="button" class="nb-user__btn" aria-haspopup="true" aria-expanded="false" aria-label="{lang nb_012}">
								<span class="nb-avatar"><!--{avatar($_G['uid'], 'small')}--></span>
								<span class="nb-user__name">$_G[member][username]</span>
							</button>
							<div class="nb-user__drop" role="menu">
								<div class="nb-user__head">
									<strong>$_G[member][username]</strong>
									<span>$_G[group][grouptitle]<!--{if $_G['member']['newprompt']}--> {lang nb_013}<!--{/if}--></span>
								</div>
								<a role="menuitem" href="home.php?mod=space&uid=$_G[uid]">{lang nb_014}</a>
								<a role="menuitem" href="home.php?mod=space&do=blog&view=me">{lang nb_004}</a>
								<!--{if helper_access::check_module('favorite')}--><a role="menuitem" href="home.php?mod=space&do=favorite&view=me">{lang favorite}</a><!--{/if}-->
								<!--{if !empty($_G['setting']['pmstatus'])}--><a role="menuitem" href="home.php?mod=space&do=pm">{lang pm_center}<!--{if $_G['member']['newpm']}--> <em class="nb-user__dot"></em><!--{/if}--></a><!--{/if}-->
								<a role="menuitem" href="home.php?mod=space&do=notice">{lang remind}<!--{if $_G['member']['newprompt']}--> <em class="nb-user__dot"></em><!--{/if}--></a>
								<a role="menuitem" href="home.php?mod=spacecp">{lang setup}</a>
								<!--{hook/global_usernav_extra1}--><!--{hook/global_usernav_extra2}--><!--{hook/global_usernav_extra3}-->
								<span class="nb-user__line"></span>
								<a role="menuitem" class="nb-user__quit" href="member.php?mod=logging&action=logout&formhash={FORMHASH}">{lang logout}</a>
							</div>
						</div>
						<!--{else}-->
						<a class="nb-user__btn" href="home.php?mod=space&uid=$_G[uid]" title="{lang nb_014}"><span class="nb-avatar nb-avatar--sm"><!--{avatar($_G['uid'], 'small')}--></span></a>
						<!--{/if}-->
					<!--{else}-->
						<a class="nb-btn nb-btn--sm nb-btn--ghost nb-login" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
					<!--{/if}-->

					<!--{if $nb_cfg['nav_show']}-->
					<button type="button" class="nb-burger" data-nb-burger aria-label="{lang nb_015}" aria-expanded="false"><span></span><span></span></button>
					<!--{/if}-->
				</div>
			</div>

			<!--{if $nb_cfg['nav_show']}-->
			<div class="nb-drawer" id="nb-drawer">
				<div class="nb-shell">
					<!--{if $nb_cfg['search_show']}-->
					<form class="nb-drawer__search" role="search" action="home.php" method="get">
						<input type="hidden" name="mod" value="space" />
						<input type="hidden" name="do" value="blog" />
						<input type="hidden" name="view" value="all" />
						<input type="text" name="searchkey" placeholder="{$nb_cfg['search_ph']}" autocomplete="off" />
						<button type="submit" class="nb-btn nb-btn--sm nb-btn--ink">{lang nb_010}</button>
					</form>
					<!--{/if}-->
					<ul class="nb-drawer__list">
						<li><a href="home.php?mod=space&do=blog&view=all">{lang nb_001}<span>→</span></a></li>
						<li><a href="home.php?mod=space&do=blog&view=me"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->{lang nb_016}<span>→</span></a></li>
						<!--{if helper_access::check_module('friend')}-->
						<li><a href="home.php?mod=space&do=blog&view=we"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->{lang nb_017}<span>→</span></a></li>
						<!--{/if}-->
						<!--{loop $_G['setting']['navs'] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1) || ($nav['level'] == 4 && !empty($nav['data']['perm']) && forumperm($nav['data']['perm']))) && strpos($nav['filename'], 'do=blog') === false}-->
								<li><a href="$nav[filename]">$nav[navname]<span>→</span></a></li>
							<!--{/if}-->
						<!--{/loop}-->
					</ul>
					<div class="nb-drawer__foot">
						<!--{if $_G['uid']}-->
						<a class="nb-btn nb-btn--sm nb-btn--block" href="home.php?mod=spacecp&ac=blog">{$nb_cfg['publish_text']}</a>
						<!--{else}-->
						<a class="nb-btn nb-btn--sm nb-btn--block" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
						<!--{/if}-->
					</div>
				</div>
			</div>
			<!--{/if}-->
		</header>

		<!--{if $nb_cfg['show_progress']}-->
		<div class="nb-progress" id="nb-progress" aria-hidden="true"><span></span></div>
		<!--{/if}-->

		<!--{hook/global_header}-->
	<!--{/if}-->

	<div id="wp" class="wp nb-wp">
