<?php exit('Access Denied');?>
<!--{template common/nb_cfg}-->
<!--{hook/global_footer_mobile}-->
<div id="mask" style="display:none;"></div>
<!--{if $_G['setting']['statcode']}--><div id="statcode" style="display:none;">{$_G['setting']['statcode']}</div><!--{/if}-->

<!--{if !$nofooter && $nb_cfg['m_footer']}-->
<div class="nb-mfoot-space"></div>
<nav class="nb-mfoot" aria-label="{lang nb_268}">
	<a class="nb-mfoot__item<!--{if $_G['basescript'] == 'home' && $_GET['do'] == 'blog'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=all">
		<i class="dm-community" aria-hidden="true"></i><span>{$nb_cfg['m_nav_home']}</span>
	</a>
	<a class="nb-mfoot__item<!--{if $_G['basescript'] == 'forum' || $_G['basescript'] == 'portal'}--> is-active<!--{/if}-->" href="<!--{if $_G['setting']['forumstatus']}-->forum.php<!--{elseif $_G['setting']['portalstatus']}-->portal.php<!--{else}-->home.php<!--{/if}-->">
		<i class="dm-hot" aria-hidden="true"></i><span>{$nb_cfg['m_nav_discover']}</span>
	</a>
	<!--{if $nb_cfg['m_fab']}-->
		<!--{if $_G['uid'] && helper_access::check_module('blog')}-->
		<a class="nb-mfoot__post" href="home.php?mod=spacecp&ac=blog" aria-label="{$nb_cfg['m_publish']}"><i class="dm-add" aria-hidden="true"></i></a>
		<!--{else}-->
		<a class="nb-mfoot__post" href="member.php?mod=logging&action=login" aria-label="{lang login}"><i class="dm-add" aria-hidden="true"></i></a>
		<!--{/if}-->
	<!--{/if}-->
	<a class="nb-mfoot__item<!--{if $_G['basescript'] == 'home' && $_GET['do'] == 'notice'}--> is-active<!--{/if}-->" href="<!--{if $_G['uid']}-->home.php?mod=space&do=notice<!--{else}-->member.php?mod=logging&action=login<!--{/if}-->">
		<i class="dm-notice" aria-hidden="true"></i><span>{$nb_cfg['m_nav_message']}</span>
		<!--{if $_G['uid'] && $_G['member']['newprompt']}--><em class="nb-mfoot__dot"></em><!--{/if}-->
	</a>
	<a class="nb-mfoot__item<!--{if $_G['basescript'] == 'home' && $_GET['do'] == 'spacecp'}--> is-active<!--{/if}-->" href="<!--{if $_G['uid']}-->home.php?mod=space&uid=$_G[uid]<!--{else}-->member.php?mod=logging&action=login<!--{/if}-->">
		<i class="dm-profile" aria-hidden="true"></i><span>{$nb_cfg['m_nav_me']}</span>
	</a>
</nav>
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
