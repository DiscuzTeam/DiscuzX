<?php exit('Access Denied');?>
<!--{hook/global_footer_mobile}-->
<div id="mask" style="display:none;"></div>
<!--{if $_G['setting']['statcode']}--><div id="statcode" style="display:none;">{$_G['setting']['statcode']}</div><!--{/if}-->
<!--{if !$nofooter}-->
<div class="foot_height"></div>
<div id="mfoot" class="foot flex-box pt-mfoot">
	<!--{loop $_G['setting']['mnavs'] $nav}-->
		<!--{eval $pt_off = (empty($_G['setting']['forumstatus']) && !empty($_G['setting']['portalstatus'])) ? 1 : 0;}-->
		<!--{eval $pt_rawu = (is_array($nav) && isset($nav['url'])) ? $nav['url'] : ''; $pt_rawp = (is_array($nav) && !empty($nav['is_post'])) ? 1 : 0; $pt_rawn = (is_array($nav) && isset($nav['name'])) ? $nav['name'] : '';}-->
		<!--{eval $pt_isf = ($pt_off && $pt_rawu !== '' && strpos($pt_rawu, 'forum.php') !== false) ? 1 : 0;}-->
		<!--{eval $pt_url = ($pt_off && $pt_rawp) ? 'portal.php?mod=portalcp&ac=article' : ($pt_isf ? (!empty($_G['setting']['searchstatus']) ? 'search.php' : 'portal.php') : $pt_rawu);}-->
		<!--{eval $pt_name = ($pt_off && $pt_rawp) ? '{lang pt_174}' : (($pt_isf && !empty($_G['setting']['searchstatus'])) ? '{lang pt_175}' : $pt_rawn);}-->
		<!--{eval $pt_hide = ($pt_off && $pt_rawp && empty($_G['group']['allowpostarticle']) && empty($_G['group']['allowmanagearticle'])) ? 1 : 0;}-->
		<!--{if is_array($nav) && $nav['available'] && !$pt_hide && (!$nav['level'] || ($nav['level'] == 1 && $_G['uid']) || ($nav['level'] == 2 && $_G['adminid'] == 1) || ($nav['level'] == 3 && $_G['adminid'] == 2))}-->
			<!--{if $pt_rawp && !$pt_off}-->
				<!--{if !empty($post_url)}-->
					<a href="{$post_url}" class="flex foot-post">
				<!--{else}-->
					<a href="forum.php?mod=misc&action=nav" class="flex foot-post">
				<!--{/if}-->
			<!--{elseif $pt_rawp}-->
				<a href="{$pt_url}" class="flex foot-post">
			<!--{else}-->
				<a href="{$pt_url}" class="flex">
			<!--{/if}-->
			<span class="foot-ico">{$nav['icon']}</span><span class="foot-txt">$pt_name</span></a>
		<!--{/if}-->
	<!--{/loop}-->
</div>
<!--{/if}-->

<!--{if getgpc('mobilediy')}-->
	<script>mobileDiy.init('{$_G['style']['tpldirectory']}', 'touch/{$_G['style']['tplfile']}', '{echo dsign({$_G['style']['tpldirectory']}.'touch/'.{$_G['style']['tplfile']})}');</script>
<!--{/if}-->

{cells common/footer/js}

</body>
</html>
<!--{eval updatesession();}-->
<!--{if defined('IN_MOBILE')&&!defined('IN_PREVIEW')}-->
	<!--{eval output();}-->
<!--{else}-->
	<!--{eval output_preview();}-->
<!--{/if}-->
