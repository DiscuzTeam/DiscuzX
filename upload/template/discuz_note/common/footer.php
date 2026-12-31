<?php exit('Access Denied');?>
<!--{template common/nb_cfg}-->
	</div>
<!--{if empty($topic) || ($topic[usefooter])}-->
	{cells common/footer/focus}

	<!--{ad/footerbanner/wp a_f/1}--><!--{ad/footerbanner/wp a_f/2}--><!--{ad/footerbanner/wp a_f/3}-->
	<!--{ad/float/a_fl/1}--><!--{ad/float/a_fr/2}-->
	<!--{ad/couplebanner/a_fl a_cb/1}--><!--{ad/couplebanner/a_fr a_cb/2}-->
	<!--{ad/cornerbanner/a_cn}-->

	<!--{hook/global_footer}-->

	<!--{if $nb_cfg['footer_show']}-->
	<footer class="nb-footer<!--{if !$nb_cfg['footer_dark']}--> nb-footer--light<!--{/if}-->" id="ft">
		<div class="nb-footer__inner nb-shell">
			<div class="nb-footer__brand">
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
				<!--{if $nb_cfg['footer_desc']}--><p class="nb-footer__desc">{$nb_cfg['footer_desc']}</p><!--{/if}-->
				<!--{if $nb_cfg['footer_quote']}--><p class="nb-footer__quote">“ {$nb_cfg['footer_quote']} ”</p><!--{/if}-->
			</div>

			<!--{if $nb_cfg['footer_cols']}-->
			<div class="nb-footer__cols">
				<div class="nb-footer__col">
					<!--{if $nb_cfg['footer_col1']}--><h4>{$nb_cfg['footer_col1']}</h4><!--{/if}-->
					<a href="home.php?mod=space&do=blog&view=all">{lang nb_001}</a>
					<a href="home.php?mod=space&do=blog&view=all&order=hot">{lang nb_002}</a>
					<!--{if helper_access::check_module('friend')}--><a href="home.php?mod=space&do=blog&view=we">{lang nb_003}</a><!--{/if}-->
				</div>
				<div class="nb-footer__col">
					<!--{if $nb_cfg['footer_col2']}--><h4>{$nb_cfg['footer_col2']}</h4><!--{/if}-->
					<!--{if $_G['uid']}-->
						<!--{if helper_access::check_module('blog')}--><a href="home.php?mod=spacecp&ac=blog">{$nb_cfg['publish_text']}</a><!--{/if}-->
						<a href="home.php?mod=space&do=blog&view=me">{lang nb_004}</a>
						<a href="home.php?mod=space&uid=$_G[uid]">{lang nb_005}</a>
						<a href="home.php?mod=space&do=notice">{lang remind}</a>
					<!--{else}-->
						<a href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
						<!--{if !empty($_G['setting']['regstatus'])}--><a href="member.php?mod=register">{lang nb_006}</a><!--{/if}-->
						<a href="home.php?mod=space&do=blog&view=all">{lang nb_007}</a>
					<!--{/if}-->
				</div>
				<div class="nb-footer__col">
					<!--{if $nb_cfg['footer_col3']}--><h4>{$nb_cfg['footer_col3']}</h4><!--{/if}-->
					<!--{loop $_G['setting']['footernavs'] $nav}--><!--{if is_array($nav) && $nav['available'] && ($nav['type'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1)) ||
							!$nav['type'] && ($nav['id'] == 'stat' && $_G['group']['allowstatdata'] || $nav['id'] == 'report' && $_G['uid'] || $nav['id'] == 'archiver' || $nav['id'] == 'mobile' || $nav['id'] == 'darkroom'))}-->$nav[code]<!--{/if}--><!--{/loop}-->
					<!--{hook/global_footerlink}-->
				</div>
			</div>
			<!--{/if}-->
		</div>

		<div class="nb-footer__bottom nb-shell">
			<div class="nb-footer__legal">
				<!--{if $nb_cfg['footer_copy']}-->
				<p>{$nb_cfg['footer_copy']}</p>
				<!--{else}-->
				<p>&copy; <!--{echo date('Y')}--> $nb_bbname<span class="nb-dot">·</span>{cells common/footer/copyright}</p>
				<!--{/if}-->
				<!--{if $_G['setting']['icp'] || !empty($_G['setting']['mps'])}-->
				<p>
					<!--{if $_G['setting']['icp']}--><a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">$_G['setting']['icp']</a><!--{/if}-->
					<!--{if !empty($_G['setting']['mps'])}--><!--{if $_G['setting']['icp']}--><span class="nb-dot">·</span><!--{/if}--><a href="https://beian.mps.gov.cn/#/query/webSearch?code=$_G['setting']['mpsid']" target="_blank" rel="nofollow">$_G['setting']['mps']</a><!--{/if}-->
				</p>
				<!--{/if}-->
			</div>
			<div class="nb-footer__meta">
				<span>{lang time_now}</span>
				<!--{if $nb_cfg['footer_debug']}--><span id="debuginfo"><!--{if debuginfo()}-->Processed in $_G[debuginfo][time] s / $_G[debuginfo][queries] queries<!--{/if}--></span><!--{/if}-->
				<!--{if $_G['setting']['statcode']}--><span class="nb-footer__statcode">$_G['setting']['statcode']</span><!--{/if}-->
			</div>
		</div>
	</footer>
	<!--{/if}-->
<!--{/if}-->

<div id="scrolltop">
	<!--{if $_G[fid] && $_G['mod'] == 'viewthread'}-->
	<span><a href="forum.php?mod=forumdisplay&fid=$_G[fid]" title="{lang return_list}" class="returnlist"><b>{lang return_list}</b></a></span>
	<!--{/if}-->
	<span><a href="javascript:;" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" title="{lang scrolltop}" class="scrolltopa"><b>{lang scrolltop}</b></a></span>
</div>

{cells common/footer/js}

<!--{eval updatesession();}-->
<!--{eval output();}-->
</body>
</html>
