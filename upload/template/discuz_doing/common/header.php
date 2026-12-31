<?php exit('Access Denied');?>
<!--{template common/lc_cfg}-->
<!--{subtemplate common/header_common}-->
{cells common/header/css}
{cells common/header/js}
<style type="text/css">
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
	--lc-content-width: {$lc_cfg[content_width]}px;
}
</style>
</head>

<body id="nv_{$_G[basescript]}" class="pg_{CURMODULE} lc-body<!--{if !$lc_cfg['header_fixed']}--> lc-header-static<!--{/if}-->" onkeydown="if(event.keyCode==27) return false;">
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
		<!--{if $_G['setting']['mobile']['allowmobile'] && (!$_G['setting']['cacheindexlife'] && !$_G['setting']['cachethreadon'] || $_G['uid']) && ($_GET['diy'] != 'yes' || !$_GET['inajax']) && ($_G['mobile'] != '' && $_G['cookie']['mobile'] == '' && $_GET['mobile'] != 'no')}-->
			<div class="lc-mobile-tip">{lang your_mobile_browser}<a href="{$_G['siteurl']}forum.php?mobile=yes">{lang go_to_mobile}</a><span class="lc-mobile-tip-sep">/</span><a href="$_G['setting']['mobile']['nomobileurl']">{lang to_be_continue}</a></div>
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

		<header class="lc-header<!--{if !$lc_cfg['header_fixed']}--> lc-header--static<!--{/if}-->" id="lc-header">
			<div class="lc-header-inner">
				<a class="lc-brand" href="{if $_G['setting']['domain']['app']['default']}{$_G['scheme']}://{$_G['setting']['domain']['app']['default']}/{else}./{/if}" title="$_G[setting][bbname]">
					<span class="lc-brand-mark" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M4.8 16.9c3.5 0 6.1-2.6 6.1-6.1S8.3 4.7 4.8 4.7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><circle cx="16.6" cy="8.1" r="3.4" fill="currentColor"/><circle cx="15.8" cy="16.9" r="2.1" fill="currentColor" opacity=".55"/></svg>
					</span>
					<span class="lc-brand-text">
						<strong>$_G[setting][bbname]</strong>
						<!--{if $lc_cfg['site_sub']}--><em>{$lc_cfg['site_sub']}</em><!--{/if}-->
					</span>
				</a>

				<!--{if $lc_cfg['nav_show']}-->
				<nav class="lc-nav" id="lc-nav" aria-label="{lang homepage}">
					<ul>
						<!--{eval $lc_has_doing_nav = false;}-->
						<!--{loop $_G['setting']['navs'] $nav}--><!--{if strpos($nav['filename'], 'do=doing') !== false}--><!--{eval $lc_has_doing_nav = true;}--><!--{/if}--><!--{/loop}-->
						<!--{if !$lc_has_doing_nav}-->
						<li class="lc-nav-item<!--{if CURMODULE == 'space' && $_GET['do'] == 'doing'}--> a<!--{/if}-->"><a class="lc-nav-link" href="home.php?mod=space&do=doing&view=all">{lang lc_002}</a></li>
						<!--{/if}-->
						<!--{eval $mnid = getcurrentnav();}-->
						<!--{loop $_G['setting']['navs'] $nav}-->
							<!--{if is_array($nav) && $nav['available'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1) || ($nav['level'] == 4 && !empty($nav['data']['perm']) && forumperm($nav['data']['perm']) ) )}-->
							<li class="lc-nav-item<!--{if $mnid == $nav[navid] || substr($_SERVER['REQUEST_URI'], 1) == str_replace('./', '', $nav[filename])}--> a<!--{/if}-->"><a class="lc-nav-link" href="$nav[filename]">$nav[navname]</a></li>
							<!--{/if}-->
						<!--{/loop}-->
					</ul>
					<!--{hook/global_nav_extra}-->
				</nav>
				<!--{/if}-->

				<div class="lc-actions">
					<!--{if $lc_cfg['search_show']}-->
					<form class="lc-search" role="search" action="home.php" method="get">
						<input type="hidden" name="mod" value="space" />
						<input type="hidden" name="do" value="doing" />
						<input type="hidden" name="view" value="all" />
						<label class="lc-search-field">
							<i class="fico-search" aria-hidden="true"></i>
							<input type="text" name="searchkey" value="<!--{if !empty($searchkey)}-->$searchkey<!--{/if}-->" placeholder="{$lc_cfg['search_ph']}" autocomplete="off" />
						</label>
					</form>
					<!--{/if}-->

					<!--{if $lc_cfg['publish_show'] && $_G['uid'] && helper_access::check_module('doing')}-->
					<a class="lc-btn lc-btn--primary lc-publish-btn" href="home.php?mod=spacecp&ac=doing" onclick="return lcPublish(event);"><i class="fico-edit" aria-hidden="true"></i><span>{$lc_cfg['publish_btn']}</span></a>
					<!--{/if}-->

					<!--{if $_G['uid']}-->
					<!--{if $lc_cfg['notice_show']}-->
					<a class="lc-iconbtn" href="home.php?mod=space&do=notice" title="{lang remind}">
						<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 9.9a5.4 5.4 0 0 1 10.8 0v3.3l1.8 3.1H4.8l1.8-3.1V9.9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9.8 19.1a2.2 2.2 0 0 0 4.4 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
						<!--{if $_G['member']['newprompt']}--><em class="lc-badge"><!--{if $_G['member']['newprompt'] > 99}-->99+<!--{else}-->$_G['member']['newprompt']<!--{/if}--></em><!--{/if}-->
					</a>
					<!--{/if}-->
					<!--{if $lc_cfg['user_menu']}-->
					<div class="lc-user" data-lc-user>
						<button type="button" class="lc-user-btn" aria-haspopup="true" aria-expanded="false" aria-label="{$_G['member']['username']}">
							<!--{avatar($_G['uid'], 'small')}-->
						</button>
						<div class="lc-drop" role="menu">
							<div class="lc-drop-head">
								<strong>$_G['member']['username']</strong>
								<span>$_G['group']['grouptitle']</span>
							</div>
							<a role="menuitem" href="home.php?mod=space&uid=$_G[uid]">{lang lc_013}</a>
							<a role="menuitem" href="home.php?mod=space&do=doing&view=me">{lang lc_004}</a>
							<!--{if helper_access::check_module('follower')}--><a role="menuitem" href="home.php?mod=follow&do=following">{lang lc_005}</a><!--{/if}-->
							<!--{if !empty($_G['setting']['pmstatus'])}--><a role="menuitem" href="home.php?mod=space&do=pm">{lang lc_014}<!--{if $_G['member']['newpm']}--> <em class="lc-drop-dot"></em><!--{/if}--></a><!--{/if}-->
							<a role="menuitem" href="home.php?mod=space&do=notice">{lang lc_015}</a>
							<a role="menuitem" href="home.php?mod=spacecp">{lang setup}</a>
							<!--{hook/global_usernav_extra1}--><!--{hook/global_usernav_extra2}--><!--{hook/global_usernav_extra3}--><!--{hook/global_usernav_extra4}-->
							<span class="lc-drop-line"></span>
							<a role="menuitem" class="lc-drop-quit" href="member.php?mod=logging&action=logout&formhash={FORMHASH}">{lang logout}</a>
						</div>
					</div>
					<!--{else}-->
					<a class="lc-iconbtn" href="home.php?mod=space&uid=$_G[uid]" title="{lang lc_013}"><!--{avatar($_G['uid'], 'small')}--></a>
					<!--{/if}-->
					<!--{else}-->
					<a class="lc-btn lc-btn--ghost lc-login-btn" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
					<!--{if !empty($_G['setting']['regstatus'])}--><a class="lc-btn lc-btn--primary lc-register-btn" href="member.php?mod=register">{lang lc_016}</a><!--{/if}-->
					<!--{/if}-->
				</div>

				<!--{if $lc_cfg['nav_show']}-->
				<button type="button" class="lc-menu-toggle" aria-label="{lang lc_017}" aria-expanded="false"><span></span><span></span></button>
				<!--{/if}-->
			</div>
		</header>

		<!--{hook/global_header}-->

		<script type="text/javascript">
		(function() {
			var lcHeader = document.getElementById('lc-header');
			if(!lcHeader) {
				return;
			}
			var lcToggle = lcHeader.querySelector('.lc-menu-toggle');
			if(lcToggle) {
				lcToggle.addEventListener('click', function() {
					lcHeader.classList.toggle('is-open');
					lcToggle.setAttribute('aria-expanded', lcHeader.classList.contains('is-open') ? 'true' : 'false');
				});
			}
			var lcUser = lcHeader.querySelector('[data-lc-user]');
			if(lcUser) {
				var lcUserBtn = lcUser.querySelector('.lc-user-btn');
				if(lcUserBtn) {
					lcUserBtn.addEventListener('click', function(e) {
						e.preventDefault();
						lcUser.classList.toggle('is-open');
						lcUserBtn.setAttribute('aria-expanded', lcUser.classList.contains('is-open') ? 'true' : 'false');
					});
				}
				document.addEventListener('click', function(e) {
					if(!lcUser.contains(e.target)) {
						lcUser.classList.remove('is-open');
					}
				});
			}

			/* 导航项较多时改为横向滚动，并用两端渐隐提示 */
			var lcNav = lcHeader.querySelector('.lc-nav');
			var lcNavList = lcNav ? lcNav.querySelector('ul') : null;
			if(lcNavList) {
				var lcSyncNav = function() {
					var max = lcNavList.scrollWidth - lcNavList.clientWidth;
					var overflow = max > 2;
					lcNavList.classList.toggle('is-overflow', overflow);
					lcNavList.classList.toggle('is-at-start', !overflow || lcNavList.scrollLeft <= 2);
					lcNavList.classList.toggle('is-at-end', !overflow || lcNavList.scrollLeft >= max - 2);
				};
				lcNavList.addEventListener('scroll', lcSyncNav, {passive: true});
				window.addEventListener('resize', lcSyncNav);
				lcNavList.addEventListener('wheel', function(e) {
					if(Math.abs(e.deltaX) >= Math.abs(e.deltaY)) {
						return;
					}
					var max = lcNavList.scrollWidth - lcNavList.clientWidth;
					if(max <= 2) {
						return;
					}
					if((e.deltaY < 0 && lcNavList.scrollLeft <= 0) || (e.deltaY > 0 && lcNavList.scrollLeft >= max)) {
						return;
					}
					e.preventDefault();
					lcNavList.scrollLeft = lcNavList.scrollLeft + e.deltaY;
				}, {passive: false});
				lcSyncNav();
				/* 字体加载完成后重新判断，并把当前导航项滚入可视区 */
				var lcRevealNav = function() {
					lcSyncNav();
					var active = lcNavList.querySelector('li.a a');
					if(!active || lcNavList.scrollWidth - lcNavList.clientWidth <= 2) {
						return;
					}
					var box = lcNavList.getBoundingClientRect();
					var item = active.getBoundingClientRect();
					if(item.left < box.left || item.right > box.right) {
						lcNavList.scrollLeft += (item.left - box.left) - 12;
					}
				};
				window.addEventListener('load', lcRevealNav);
				if(document.fonts && document.fonts.ready && document.fonts.ready.then) {
					document.fonts.ready.then(lcRevealNav);
				}
			}
		})();

		/* 统一发布入口：页面上已有发布框时聚焦它；否则按后台开关决定弹窗或独立页 */
		var lcPublishPopup = <!--{if $lc_cfg['publish_popup']}-->1<!--{else}-->0<!--{/if}-->;
		window.lcPublish = function(e) {
			if(e && e.preventDefault) {
				e.preventDefault();
			}
			var form = document.getElementById('moodfm');
			if(form) {
				var ta = document.getElementById('message');
				if(ta && ta.focus) {
					ta.focus();
				}
				var top = form.getBoundingClientRect().top + (window.pageYOffset || 0) - 90;
				if(window.scrollTo) {
					window.scrollTo({top: top, behavior: 'smooth'});
				}
				return false;
			}
			if(!lcPublishPopup) {
				window.location.href = 'home.php?mod=spacecp&ac=doing';
				return false;
			}
			try {
				showWindow('doing_new', 'home.php?mod=spacecp&ac=doing', 'get', -1);
			} catch(err) {
				window.location.href = 'home.php?mod=spacecp&ac=doing';
			}
			return false;
		};
		</script>
	<!--{/if}-->

	<div id="wp" class="wp lc-wp">
