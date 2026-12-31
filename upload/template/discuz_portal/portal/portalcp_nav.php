<?php exit('Access Denied');?>
<nav class="pt-cmsnav">
	<div class="pt-cmsnav__brand"><i>CMS</i><!--{if $_G['setting']['portalstatus']}-->{lang portal_manage}<!--{else}-->{lang portal_block_manage}<!--{/if}--></div>

	<!--{if $_G['setting']['portalstatus']}-->
	<div class="pt-cmsnav__group">{lang article_manage}</div>
	<ul>
		<!--{if $admincp2 || $_G['group']['allowmanagearticle'] || $_G['group']['allowpostarticle']}-->
		<li{if $ac == 'article'} class="a"{/if}><a href="portal.php?mod=portalcp&ac=article{if !empty($catid)}&catid=$catid{/if}">{lang article_publish}<em>&#8594;</em></a></li>
		<!--{/if}-->
		<!--{if $admincp2 || $admincp3 || $_G['group']['allowmanagearticle'] || $_G['group']['allowpostarticle']}-->
		<li{if $ac == 'category'} class="a"{/if}><a href="portal.php?mod=portalcp&ac=category">{lang article_manage}</a></li>
		<!--{/if}-->
		<!--{if $admincp2 || $_G['group']['allowmanagearticle']}-->
		<li{if $ac == 'index'} class="a"{/if}><a href="portal.php?mod=portalcp&ac=index">{lang category_management}</a></li>
		<!--{/if}-->
		<!--{if $_G['group']['allowaddtopic'] || $_G['group']['allowmanagetopic']}-->
		<li{if $ac == 'topic'} class="a"{/if}><a href="portal.php?mod=portalcp&ac=topic">{lang pt_165}</a></li>
		<!--{/if}-->
	</ul>
	<!--{/if}-->

	<!--{if $admincp4 || $admincp6 || $_G['group']['allowdiy']}-->
	<div class="pt-cmsnav__group">{lang block_management}</div>
	<ul>
		<li{if $ac == 'portalblock' || $ac == 'block'} class="a"{/if}><a href="portal.php?mod=portalcp&ac=portalblock">{lang block_management}</a></li>
	</ul>
	<!--{/if}-->

	<!--{if !$_G['inajax'] && !empty($_G['setting']['plugins']['portalcp'])}-->
	<div class="pt-cmsnav__group">{lang pt_166}</div>
	<ul>
		<!--{loop $_G['setting']['plugins']['portalcp'] $id $module}-->
			<!--{if in_array($module['adminid'], array(0, -1)) || ($module['adminid'] && $_G['adminid'] > 0 && $module['adminid'] >= $_G['adminid'])}-->
			<li{if $ac == 'plugin' && $_GET[id] == $id} class="a"{/if}><a href="portal.php?mod=portalcp&ac=plugin&id=$id">$module[name]</a></li>
			<!--{/if}-->
		<!--{/loop}-->
	</ul>
	<!--{/if}-->

	<div class="pt-cmsnav__group">{lang my_space}</div>
	<ul>
		<li><a href="home.php?mod=spacecp">{lang pt_167}</a></li>
		<!--{if $_G['uid']}--><li><a href="home.php?mod=space&uid=$_G[uid]&do=profile">{lang visit_my_space}</a></li><!--{/if}-->
		<li><a href="portal.php">{lang portal}</a></li>
	</ul>

	<div class="pt-cmsnav__foot">
		<!--{if !empty($modsession->islogin)}--><a href="portal.php?mod=portalcp&ac=logout">{lang logout}</a><!--{/if}-->
		<a href="./">{lang homepage}</a>
	</div>
</nav>
