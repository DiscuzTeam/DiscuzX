<?php exit('Access Denied');?>
<!--{template common/lc_cfg}-->
<!--{hook/global_footer_mobile}-->
<div id="mask" style="display:none;"></div>
<!--{if $_G['setting']['statcode']}--><div id="statcode" style="display:none;">{$_G['setting']['statcode']}</div><!--{/if}-->

<!--{if !$nofooter && $lc_cfg['m_nav']}-->
<div class="lc-mfoot-space"></div>
<nav class="lc-mfoot" aria-label="{lang lc_173}">
	<a class="lc-mfoot-item<!--{if CURMODULE == 'space' && $_GET['do'] == 'doing'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=doing&view=all">
		<i class="dm-community" aria-hidden="true"></i><span>{$lc_cfg['m_nav_home']}</span>
	</a>
	<a class="lc-mfoot-item<!--{if $_G['basescript'] == 'forum' || $_G['basescript'] == 'portal'}--> is-active<!--{/if}-->" href="<!--{if $_G['setting']['forumstatus']}-->forum.php<!--{elseif $_G['setting']['portalstatus']}-->portal.php<!--{else}-->home.php<!--{/if}-->">
		<i class="dm-hot" aria-hidden="true"></i><span>{$lc_cfg['m_nav_discover']}</span>
	</a>
	<!--{if $lc_cfg['m_fab']}-->
	<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
	<a class="lc-mfoot-post" href="home.php?mod=spacecp&ac=doing" aria-label="{$lc_cfg['publish_title']}"><i class="dm-add" aria-hidden="true"></i></a>
	<!--{else}-->
	<a class="lc-mfoot-post" href="member.php?mod=logging&action=login" aria-label="{lang login}"><i class="dm-add" aria-hidden="true"></i></a>
	<!--{/if}-->
	<!--{/if}-->
	<a class="lc-mfoot-item<!--{if $_G['basescript'] == 'home' && $_GET['do'] == 'notice'}--> is-active<!--{/if}-->" href="<!--{if $_G['uid']}-->home.php?mod=space&do=notice<!--{else}-->member.php?mod=logging&action=login<!--{/if}-->">
		<i class="dm-notice" aria-hidden="true"></i><span>{$lc_cfg['m_nav_message']}</span>
		<!--{if $_G['uid'] && $_G['member']['newprompt']}--><em class="lc-mfoot-dot"></em><!--{/if}-->
	</a>
	<a class="lc-mfoot-item<!--{if $_G['basescript'] == 'home' && ($_GET['do'] == 'spacecp' || (CURMODULE == 'space' && !empty($_GET['uid'])))}--> is-active<!--{/if}-->" href="<!--{if $_G['uid']}-->home.php?mod=space&uid=$_G[uid]<!--{else}-->member.php?mod=logging&action=login<!--{/if}-->">
		<i class="dm-profile" aria-hidden="true"></i><span>{$lc_cfg['m_nav_me']}</span>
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
