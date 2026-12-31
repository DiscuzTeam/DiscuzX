<?php exit('Access Denied');?>
<!--{template common/lc_cfg}-->
<!--{eval}
$lc_footer_desc = str_replace('{bbname}', $_G['setting']['bbname'], $lc_cfg['footer_desc']);
{/eval}-->
	</div>
<!--{if empty($topic) || ($topic[usefooter])}-->
	{cells common/footer/focus}

	<!--{ad/footerbanner/wp a_f/1}--><!--{ad/footerbanner/wp a_f/2}--><!--{ad/footerbanner/wp a_f/3}-->
	<!--{ad/float/a_fl/1}--><!--{ad/float/a_fr/2}-->
	<!--{ad/couplebanner/a_fl a_cb/1}--><!--{ad/couplebanner/a_fr a_cb/2}-->
	<!--{ad/cornerbanner/a_cn}-->

	<!--{hook/global_footer}-->

	<!--{if $lc_cfg['footer_show']}-->
	<footer class="lc-footer<!--{if !$lc_cfg['footer_dark']}--> lc-footer--light<!--{/if}-->" id="ft">
		<div class="lc-footer-inner<!--{if !$lc_cfg['footer_cols']}--> lc-footer-inner--single<!--{/if}-->">
			<div class="lc-footer-brand">
				<a class="lc-brand lc-brand--footer" href="{if $_G['setting']['domain']['app']['default']}{$_G['scheme']}://{$_G['setting']['domain']['app']['default']}/{else}./{/if}">
					<span class="lc-brand-mark" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none"><path d="M4.8 16.9c3.5 0 6.1-2.6 6.1-6.1S8.3 4.7 4.8 4.7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><circle cx="16.6" cy="8.1" r="3.4" fill="currentColor"/><circle cx="15.8" cy="16.9" r="2.1" fill="currentColor" opacity=".55"/></svg>
					</span>
					<span class="lc-brand-text"><strong>$_G[setting][bbname]</strong><!--{if $lc_cfg['site_sub']}--><em>{$lc_cfg['site_sub']}</em><!--{/if}--></span>
				</a>
				<p>{$lc_footer_desc}</p>
				<!--{if $lc_cfg['footer_quote']}--><div class="lc-footer-quote">{$lc_cfg['footer_quote']}</div><!--{/if}-->
			</div>

			<!--{if $lc_cfg['footer_cols']}-->
			<div class="lc-footer-cols">
				<div class="lc-footer-col">
					<h4>{lang lc_002}</h4>
					<a href="home.php?mod=space&do=doing&view=all">{lang lc_003}</a>
					<a href="home.php?mod=space&do=doing&view=me">{lang lc_004}</a>
					<!--{if helper_access::check_module('follower')}--><a href="home.php?mod=follow&do=following">{lang lc_005}</a><!--{/if}-->
					<!--{if helper_access::check_module('friend')}--><a href="home.php?mod=space&do=doing&view=we">{lang lc_006}</a><!--{/if}-->
				</div>
				<div class="lc-footer-col">
					<h4>{lang lc_007}</h4>
					<!--{if $_G['uid']}-->
					<a href="home.php?mod=spacecp&ac=doing" onclick="return window.lcPublish ? lcPublish(event) : true;">{lang lc_008}</a>
					<a href="home.php?mod=space&uid=$_G[uid]">{lang lc_009}</a>
					<a href="home.php?mod=space&do=notice">{lang lc_010}</a>
					<a href="home.php?mod=spacecp">{lang setup}</a>
					<!--{else}-->
					<a href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
					<!--{if !empty($_G['setting']['regstatus'])}--><a href="member.php?mod=register">{lang lc_011}</a><!--{/if}-->
					<!--{/if}-->
				</div>
				<div class="lc-footer-col">
					<h4>{lang lc_012}</h4>
					<!--{loop $_G['setting']['footernavs'] $nav}--><!--{if is_array($nav) && $nav['available'] && ($nav['type'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1)) ||
							!$nav['type'] && ($nav['id'] == 'stat' && $_G['group']['allowstatdata'] || $nav['id'] == 'report' && $_G['uid'] || $nav['id'] == 'archiver' || $nav['id'] == 'mobile' || $nav['id'] == 'darkroom'))}-->$nav[code]<!--{/if}--><!--{/loop}-->
					<!--{hook/global_footerlink}-->
				</div>
			</div>
			<!--{/if}-->
		</div>

		<div class="lc-footer-bottom">
			<!--{if $lc_cfg['footer_legal']}-->
			<div class="lc-footer-legal">
				<p>&copy; <!--{echo date('Y')}--> $_G[setting][bbname] <span class="lc-pipe">·</span> {cells common/footer/copyright} {lang copyright}</p>
				<!--{if $_G['setting']['icp'] || !empty($_G['setting']['mps'])}-->
				<p>
					<!--{if $_G['setting']['icp']}--><a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">$_G['setting']['icp']</a><!--{/if}-->
					<!--{if !empty($_G['setting']['mps'])}--><!--{if $_G['setting']['icp']}--><span class="lc-pipe">·</span><!--{/if}--><a href="https://beian.mps.gov.cn/#/query/webSearch?code=$_G['setting']['mpsid']" target="_blank" rel="nofollow">$_G['setting']['mps']</a><!--{/if}-->
				</p>
				<!--{/if}-->
			</div>
			<!--{/if}-->
			<div class="lc-footer-meta">
				<span>{lang time_now}</span>
				<!--{if $lc_cfg['footer_debug']}--><span id="debuginfo"><!--{if debuginfo()}-->Processed in $_G[debuginfo][time] s / $_G[debuginfo][queries] queries<!--{/if}--></span><!--{/if}-->
				<!--{if $_G['setting']['statcode']}--><span class="lc-statcode">$_G['setting']['statcode']</span><!--{/if}-->
			</div>
		</div>
	</footer>
	<!--{/if}-->
<!--{/if}-->

<div id="scrolltop">
	<span><a href="javascript:;" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" title="{lang scrolltop}" class="scrolltopa"><b>{lang scrolltop}</b></a></span>
</div>

{cells common/footer/js}

<!--{eval updatesession();}-->
<!--{eval output();}-->
</body>
</html>
