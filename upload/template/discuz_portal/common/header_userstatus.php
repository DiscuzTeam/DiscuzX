<?php exit('Access Denied');?>
<div class="pt-tools">
	<!--{if $ptc['search']}-->
	<div class="pt-search-wrap">
		<a href="javascript:;" class="pt-search-toggle" id="pt_search_toggle" title="{lang search}"><i class="pt-ico pt-ico-search"></i></a>
		<div class="pt-search-panel" id="pt_search_panel" style="display:none;">
			<!--{subtemplate common/pubsearchform}-->
		</div>
	</div>
	<!--{/if}-->

	<!--{if $ptc['publish']}-->
	<a class="pt-btn pt-btn--publish" href="portal.php?mod=portalcp&ac=article" rel="nofollow">$ptc[publishtext]</a>
	<!--{/if}-->

	<!--{if $_G['uid']}-->
	<div class="pt-bell" id="myprompt">
		<a href="home.php?mod=space&do=notice" class="pt-bell__ctrl" title="{lang remind}">
			<i class="pt-ico pt-ico-bell"></i>
			<!--{eval $ptc['newtotal'] = intval($_G['member']['newprompt']) + intval($_G['member']['newpm']);}-->
			<!--{if $ptc['newtotal']}--><em class="pt-bell__dot">$ptc[newtotal]</em><!--{/if}-->
		</a>
		<div class="pt-user__drop pt-bell__drop">
			<div class="pt-drop__head">
				<span>{lang remind}</span>
				<a href="home.php?mod=space&do=notice&view=all">{lang pt_004}</a>
			</div>
			<ul class="pt-drop__list">
				<!--{if !empty($_G['setting']['pmstatus'])}-->
				<li><a href="home.php?mod=space&do=pm" id="pm_ntc"><span>{lang pm_center}</span><!--{if $_G['member']['newpm']}--><em>$_G[member][newpm]</em><!--{/if}--></a></li>
				<!--{/if}-->
				<li><a href="home.php?mod=space&do=notice"><span>{lang remind}</span><!--{if $_G['member']['newprompt']}--><em>$_G[member][newprompt]</em><!--{/if}--></a></li>
				<!--{if $_G['member']['newprompt']}-->
					<!--{loop $_G['member']['category_num'] $key $val}-->
					<li><a href="home.php?mod=space&do=notice&view=$key"><span><!--{echo lang('template', 'notice_'.$key)}--></span><em>$val</em></a></li>
					<!--{/loop}-->
				<!--{/if}-->
			</ul>
			<div class="pt-drop__foot"><a href="home.php?mod=space&do=notice">{lang visit_my_space}</a></div>
		</div>
	</div>

	<div class="pt-user">
		<a class="pt-user__ctrl" href="home.php?mod=space&uid=$_G[uid]">
			<span class="pt-user__avatar"><!--{avatar($_G['uid'], 'small')}--></span>
			<span class="pt-user__name">{$_G['member'][username]}</span>
			<i class="pt-user__caret"></i>
		</a>
		<div class="pt-user__drop">
			<div class="pt-drop__head pt-user__card">
				<span class="pt-user__avatar pt-user__avatar--lg"><!--{avatar($_G['uid'], 'middle')}--></span>
				<div>
					<strong>{$_G['member'][username]}</strong>
					<p>{lang credits}: $_G['member'][credits]</p>
				</div>
			</div>
			<ul class="pt-drop__grid">
				<li><a href="home.php?mod=space&uid=$_G[uid]">{lang my_space}</a></li>
				<li><a href="home.php?mod=spacecp">{lang setup}</a></li>
				<li><a href="home.php?mod=space&do=thread&view=me">{lang mypost}</a></li>
				<li><a href="home.php?mod=space&do=favorite&view=me">{lang favorite}</a></li>
				<!--{if $_G['setting']['friendstatus']}--><li><a href="home.php?mod=space&do=friend">{lang friends}</a></li><!--{/if}-->
				<li><a href="home.php?mod=spacecp&ac=usergroup" id="g_upmine">$_G[group][grouptitle]</a></li>
				<!--{if ($_G['group']['allowmanagearticle'] || $_G['group']['allowpostarticle'] || $_G['group']['allowdiy'] || getstatus($_G['member']['allowadmincp'], 4))}-->
				<li><a href="portal.php?mod=portalcp&ac=article">{lang pt_005}</a></li>
				<li><a href="portal.php?mod=portalcp">{lang portal_manage}</a></li>
				<!--{/if}-->
				<!--{if getstatus($_G['member']['allowadmincp'], 1)}-->
				<li><a href="?app=admin" target="_blank">{lang admincp}</a></li>
				<!--{/if}-->
				<!--{hook/global_usernav_extra1}-->
				<!--{hook/global_usernav_extra2}-->
				<!--{hook/global_usernav_extra3}-->
			</ul>
			<!--{if $_G['group']['allowinvisible']}-->
			<div class="pt-drop__row"><span id="loginstatus"><a id="loginstatusid" href="member.php?mod=switchstatus" title="{lang login_switch_invisible_mode}" onclick="ajaxget(this.href, 'loginstatus');return false;"></a></span></div>
			<!--{/if}-->
			<div class="pt-drop__foot"><a class="pt-drop__logout" href="member.php?mod=logging&action=logout&formhash={FORMHASH}">{lang logout}</a></div>
		</div>
	</div>
	<!--{else}-->
	<div class="pt-guest">
		<a class="pt-link" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a>
		<!--{if !$_G['setting']['bbclosed']}-->
		<a class="pt-btn pt-btn--ghost" href="member.php?mod={$_G[setting][regname]}">$_G['setting']['reglinkname']</a>
		<!--{/if}-->
	</div>
	<!--{/if}-->
</div>
<script type="text/javascript">
(function() {
	var toggle = $('pt_search_toggle'), panel = $('pt_search_panel');
	if(toggle && panel) {
		toggle.onclick = function() {
			panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
			var input = $('scbar_txt');
			if(panel.style.display === 'block' && input) {
				try { input.focus(); } catch(e) {}
			}
			return false;
		};
	}
})();
</script>
