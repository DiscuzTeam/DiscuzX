<?php exit('Access Denied');?>
<!--{if $_G['group']['allowavatarupload']}-->
<a class="nb-msetnav__item<!--{if $actives[avatar]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=avatar">{lang memcp_avatar}</a>
<!--{/if}-->
<a class="nb-msetnav__item<!--{if $actives[profile]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=profile">{lang memcp_profile}</a>
<!--{if $_G['setting']['verify']['enabled'] && allowverify()}-->
<a class="nb-msetnav__item<!--{if $actives[verify]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=profile&op=verify">{lang memcp_verify}</a>
<!--{/if}-->
<a class="nb-msetnav__item<!--{if $actives[credit]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=credit">{lang memcp_credit}</a>
<!--{if $_G['setting']['ec_ratio']}-->
<a class="nb-msetnav__item<!--{if $actives[payment]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=payment">{lang memcp_payment}</a>
<!--{/if}-->
<a class="nb-msetnav__item<!--{if $actives[usergroup]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=usergroup">{lang memcp_usergroup}</a>
<a class="nb-msetnav__item<!--{if $actives[privacy]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=privacy">{lang memcp_privacy}</a>
<!--{if $_G['setting']['sendmailday']}-->
<a class="nb-msetnav__item<!--{if $actives[sendmail]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=sendmail">{lang memcp_sendmail}</a>
<!--{/if}-->
<!--{if $_G['setting']['creditspolicy']['promotion_visit'] || $_G['setting']['creditspolicy']['promotion_register']}-->
<a class="nb-msetnav__item<!--{if $actives[promotion]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=promotion">{lang memcp_promotion}</a>
<!--{/if}-->
<a class="nb-msetnav__item<!--{if $actives[account]}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=account">{lang memcp_account}</a>
<!--{if !empty($_G['setting']['plugins']['spacecp'])}-->
	<!--{loop $_G['setting']['plugins']['spacecp'] $id $module}-->
		<!--{if in_array($module['adminid'], array(0, -1)) || ($module['adminid'] && $_G['adminid'] > 0 && $module['adminid'] >= $_G['adminid'])}--><a class="nb-msetnav__item<!--{if $_GET[id] == $id}--> is-active<!--{/if}-->" href="home.php?mod=spacecp&ac=plugin&id=$id">$module[name]</a><!--{/if}-->
	<!--{/loop}-->
<!--{/if}-->
