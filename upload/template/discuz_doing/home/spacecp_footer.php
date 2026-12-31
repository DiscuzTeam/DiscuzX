<?php exit('Access Denied');?>
<div class="lc-cp-side">
	<div class="lc-card">
		<span class="lc-eyebrow">{lang lc_181}</span>
		<ul class="lc-cp-menu">
			<!--{if $_G['group']['allowavatarupload']}--><li<!--{if !empty($actives['avatar'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=avatar">{lang memcp_avatar}</a></li><!--{/if}-->
			<li<!--{if !empty($actives['profile'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=profile">{lang memcp_profile}</a></li>
			<!--{if $_G['setting']['verify']['enabled'] && allowverify()}-->
				<li<!--{if !empty($actives['verify'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=profile&op=verify">{lang memcp_verify}</a></li>
			<!--{/if}-->
			<li<!--{if !empty($actives['credit'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=credit">{lang memcp_credit}</a></li>
			<!--{if $_G['setting']['ec_ratio']}--><li<!--{if !empty($actives['payment'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=payment">{lang memcp_payment}</a></li><!--{/if}-->
			<li<!--{if !empty($actives['usergroup'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=usergroup">{lang memcp_usergroup}</a></li>
			<li<!--{if !empty($actives['privacy'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=privacy">{lang memcp_privacy}</a></li>
			<!--{if $_G['setting']['sendmailday']}--><li<!--{if !empty($actives['sendmail'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=sendmail">{lang memcp_sendmail}</a></li><!--{/if}-->
			<!--{if $_G['setting']['creditspolicy']['promotion_visit'] || $_G['setting']['creditspolicy']['promotion_register']}-->
				<li<!--{if !empty($actives['promotion'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=promotion">{lang memcp_promotion}</a></li>
			<!--{/if}-->
			<li<!--{if !empty($actives['account'])}--> class="a"<!--{/if}-->><a href="home.php?mod=spacecp&ac=account">{lang memcp_account}</a></li>
			<!--{if !empty($_G['setting']['plugins']['spacecp'])}-->
				<!--{loop $_G['setting']['plugins']['spacecp'] $id $module}-->
					<!--{if in_array($module['adminid'], array(0, -1)) || ($module['adminid'] && $_G['adminid'] > 0 && $module['adminid'] >= $_G['adminid'])}--><li{if $_GET[id] == $id} class="a"{/if}><a href="home.php?mod=spacecp&ac=plugin&id=$id">$module[name]</a></li><!--{/if}-->
				<!--{/loop}-->
			<!--{/if}-->
		</ul>
	</div>

	<div class="lc-card">
		<span class="lc-eyebrow">{lang lc_182}</span>
		<ul class="lc-cp-menu">
			<li><a href="home.php?mod=space&uid=$_G[uid]">{lang lc_013}</a></li>
			<!--{if helper_access::check_module('doing')}-->
			<li><a href="home.php?mod=space&do=doing&view=me">{lang lc_004}</a></li>
			<!--{/if}-->
			<!--{if helper_access::check_module('blog')}-->
			<li><a href="home.php?mod=space&do=blog&view=me">{lang lc_183}</a></li>
			<!--{/if}-->
			<li><a href="home.php?mod=space&do=notice">{lang remind}</a></li>
			<li><a href="home.php?mod=space&uid=$_G[uid]&do=profile&mycenter=1">{lang memcp_profile}</a></li>
		</ul>
	</div>
</div>
