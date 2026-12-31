<?php exit('Access Denied');?>
<div class="nb-cp__side">
	<div class="nb-panel">
		<div class="nb-panel__head">
			<h2 class="nb-panel__title"><span class="nb-cn">{lang setup}</span></h2>
		</div>
		<ul class="nb-cp__menu">
			<!--{if $_G['group']['allowavatarupload']}--><li$actives[avatar]><a href="home.php?mod=spacecp&ac=avatar">{lang memcp_avatar}</a></li><!--{/if}-->
			<li$actives[profile]><a href="home.php?mod=spacecp&ac=profile">{lang memcp_profile}</a></li>
			<!--{if $_G['setting']['verify']['enabled'] && allowverify()}-->
				<li$actives[verify]><a href="home.php?mod=spacecp&ac=profile&op=verify">{lang memcp_verify}</a></li>
			<!--{/if}-->
			<li$actives[credit]><a href="home.php?mod=spacecp&ac=credit">{lang memcp_credit}</a></li>
			<!--{if $_G['setting']['ec_ratio']}--><li$actives[payment]><a href="home.php?mod=spacecp&ac=payment">{lang memcp_payment}</a></li><!--{/if}-->
			<li$actives[usergroup]><a href="home.php?mod=spacecp&ac=usergroup">{lang memcp_usergroup}</a></li>
			<li$actives[privacy]><a href="home.php?mod=spacecp&ac=privacy">{lang memcp_privacy}</a></li>
			<!--{if $_G['setting']['sendmailday']}--><li$actives[sendmail]><a href="home.php?mod=spacecp&ac=sendmail">{lang memcp_sendmail}</a></li><!--{/if}-->
			<!--{if $_G['setting']['creditspolicy']['promotion_visit'] || $_G['setting']['creditspolicy']['promotion_register']}-->
				<li$actives[promotion]><a href="home.php?mod=spacecp&ac=promotion">{lang memcp_promotion}</a></li>
			<!--{/if}-->
			<li$actives[account]><a href="home.php?mod=spacecp&ac=account">{lang memcp_account}</a></li>
			<!--{if !empty($_G['setting']['plugins']['spacecp'])}-->
				<!--{loop $_G['setting']['plugins']['spacecp'] $id $module}-->
					<!--{if in_array($module['adminid'], array(0, -1)) || ($module['adminid'] && $_G['adminid'] > 0 && $module['adminid'] >= $_G['adminid'])}--><li{if $_GET[id] == $id} class="a"{/if}><a href="home.php?mod=spacecp&ac=plugin&id=$id">$module[name]</a></li><!--{/if}-->
				<!--{/loop}-->
			<!--{/if}-->
		</ul>
	</div>

	<div class="nb-panel">
		<div class="nb-panel__head">
			<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_213}</span></h2>
		</div>
		<ul class="nb-cp__menu">
			<li><a href="home.php?mod=space&uid=$_G[uid]">{lang nb_014}</a></li>
			<li><a href="home.php?mod=space&do=blog&view=me">{lang nb_004}</a></li>
			<li><a href="home.php?mod=space&do=notice">{lang remind}</a></li>
			<li><a href="home.php?mod=spacecp&ac=blog">{$nb_cfg['m_publish']}</a></li>
		</ul>
	</div>
</div>
