<?php exit('Access Denied');?>
	</div>

<!--{if empty($topic) || ($topic['usefooter'])}-->
	{cells common/footer/focus}

	<!--{ad/footerbanner/wp a_f/1}--><!--{ad/footerbanner/wp a_f/2}--><!--{ad/footerbanner/wp a_f/3}-->
	<!--{ad/float/a_fl/1}--><!--{ad/float/a_fr/2}-->
	<!--{ad/couplebanner/a_fl a_cb/1}--><!--{ad/couplebanner/a_fr a_cb/2}-->
	<!--{ad/cornerbanner/a_cn}-->

	<!--{hook/global_footer}-->

	<footer class="pt-footer" id="ft">
		<div class="pt-wrap">
			<div class="pt-footer__main">
				<div class="pt-footer__brand">
					<a class="pt-footer__logo" href="./" title="$_G['setting']['bbname']">
						<!--{if $ptc['logo']}-->
						<span class="pt-brand__text">$ptc[logo]</span>
						<!--{elseif !empty($_G['style']['boardlogo'])}-->
						{$_G['style']['boardlogo']}
						<!--{else}-->
						<span class="pt-brand__text">$_G[setting][bbname]</span>
						<!--{/if}-->
					</a>
					<!--{if $ptc['footerabout']}--><p class="pt-footer__about">$ptc[footerabout]</p><!--{/if}-->
					<div class="pt-footer__meta">
						<a href="$_G['setting']['siteurl']" rel="nofollow" target="_blank">$_G['setting']['sitename']</a>
						<!--{if $_G['setting']['icp']}--><span class="pipe">|</span><a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">$_G['setting']['icp']</a><!--{/if}-->
						<!--{if !empty($_G['setting']['mps'])}--><span class="pipe">|</span><a href="https://beian.mps.gov.cn/#/query/webSearch?code=$_G['setting']['mpsid']" target="_blank" rel="nofollow">$_G['setting']['mps']</a><!--{/if}-->
					</div>
				</div>

				<!--{if $ptc['links']}-->
				<div class="pt-footer__col">
					<h3 class="pt-footer__title">{lang pt_001}</h3>
					<ul class="pt-footer__links">
						<!--{loop $ptc['links'] $pt_link}-->
						<li><a href="{$pt_link[1]}" rel="nofollow">{$pt_link[0]}</a></li>
						<!--{/loop}-->
					</ul>
				</div>
				<!--{/if}-->

				<div class="pt-footer__col">
					<h3 class="pt-footer__title">{lang pt_002}</h3>
					<ul class="pt-footer__links">
						<!--{loop $_G['setting']['footernavs'] $nav}--><!--{if is_array($nav) && $nav['available'] && ($nav['type'] && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] > 0) || ($nav['level'] == 3 && $_G['adminid'] == 1)) ||
								!$nav['type'] && ($nav['id'] == 'stat' && $_G['group']['allowstatdata'] || $nav['id'] == 'report' && $_G['uid'] || $nav['id'] == 'archiver' || $nav['id'] == 'mobile' || $nav['id'] == 'darkroom'))}--><li>$nav[code]</li><!--{/if}--><!--{/loop}-->
						<!--{hook/global_footerlink}-->
					</ul>
				</div>

				<!--{if $ptc['footerqr']}-->
				<div class="pt-footer__col pt-footer__col--qr">
					<h3 class="pt-footer__title">$ptc[footerqrtext]</h3>
					<div class="pt-footer__qr"><img src="{$ptc['footerqr']}" alt="$ptc[footerqrtext]" /></div>
				</div>
				<!--{/if}-->
			</div>

			<div class="pt-footer__bottom">
				<p class="pt-footer__copy">
					<!--{if $ptc['footercopyright']}-->
					$ptc[footercopyright]
					<!--{else}-->
					{cells common/footer/copyright} {lang copyright}
					<!--{/if}-->
					<!--{if $_G['setting']['icp'] || !empty($_G['setting']['mps'])}-->
					<span class="pipe">|</span>
					<!--{if $_G['setting']['icp']}--><a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">$_G['setting']['icp']</a><!--{/if}-->
					<!--{if !empty($_G['setting']['mps'])}--><!--{if $_G['setting']['icp']}--><span class="pipe">|</span><!--{/if}--><a href="https://beian.mps.gov.cn/#/query/webSearch?code=$_G['setting']['mpsid']" target="_blank" rel="nofollow"><img width="14" height="14" src="{IMGDIR}/ico_mps.png" alt="" />$_G['setting']['mps']</a><!--{/if}-->
					<!--{/if}-->
				</p>
				<p class="pt-footer__stat">
					{lang time_now}
					<span id="debuginfo">
					<!--{if debuginfo()}-->, Processed in $_G[debuginfo][time] second(s), $_G[debuginfo][queries] queries
						<!--{if $_G['gzipcompress']}-->, Gzip On<!--{/if}--><!--{if C::memory()->type}-->, <!--{echo C::memory()->type}--> On<!--{/if}-->.
					<!--{/if}-->
					</span>
					<!--{if $_G['setting']['statcode']}-->$_G['setting']['statcode']<!--{/if}-->
				</p>
			</div>
		</div>
	</footer>

	<!--{if $ptc['footertop']}-->
	<a href="javascript:;" class="pt-backtop" id="pt_backtop" title="{lang scrolltop}"><i class="pt-ico pt-ico-up"></i></a>
	<script type="text/javascript">
	(function() {
		var btn = $('pt_backtop');
		if(!btn) return;
		var toggle = function() {
			var top = window.pageYOffset || document.documentElement.scrollTop || 0;
			btn.style.opacity = top > 400 ? '1' : '0';
			btn.style.visibility = top > 400 ? 'visible' : 'hidden';
		};
		btn.onclick = function() {
			window.scrollTo({top: 0, behavior: 'smooth'});
			return false;
		};
		_attachEvent(window, 'scroll', toggle);
		toggle();
	})();
	</script>
	<!--{/if}-->

	<div id="scrolltop" style="display:none;"></div>
<!--{/if}-->

<!--{eval updatesession();}-->

{cells common/footer/js}

<!--{eval output();}-->
</body>
</html>
