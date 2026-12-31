<?php exit('Access Denied');?>
<!--{if $_GET['mycenter'] && !$_G['uid']}-->
	<!--{eval dheader('Location:member.php?mod=logging&action=login');exit;}-->
<!--{elseif $_GET['mycenter'] && $_G['uid'] != $space['uid']}-->
	<!--{eval dheader('Location:home.php?mod=space&uid='.$_G['uid'].'&do=profile&mycenter=1');exit;}-->
<!--{/if}-->

<!--{template common/header}-->

<div class="pt-mhead">
	<a class="pt-mhead__back" href="javascript:history.back();"><i class="pt-mhead__caret pt-mhead__caret--left"></i></a>
	<h2 class="pt-mhead__title"><!--{if $_G['uid'] == $space['uid']}-->{lang myprofile}<!--{else}-->$space['username']{lang otherprofile}<!--{/if}--></h2>
	<a class="pt-mhead__home" href="index.php">{lang homepage}</a>
</div>

<div class="pt-prof">
	<section class="pt-prof__hero{if $ptc['spacecover']} pt-prof__hero--cover{/if}">
		<div class="pt-prof__bg" style="background-image:url(<!--{avatar($space['uid'], 'big', true)}-->)" aria-hidden="true"></div>
		<div class="pt-prof__mask" aria-hidden="true"></div>

		<div class="pt-prof__head">
			<a class="pt-prof__avatar" href="<!--{if $_G['uid'] == $space['uid']}-->home.php?mod=spacecp&ac=avatar<!--{else}-->home.php?mod=space&uid=$space[uid]&do=profile<!--{/if}-->">
				<!--{avatar($space['uid'], 'big')}-->
			</a>
			<div class="pt-prof__intro">
				<h1 class="pt-prof__name">$space['username']</h1>
				<div class="pt-prof__meta">
					<!--{if $space['group']['grouptitle']}--><span class="pt-prof__group" style="color:{$space['group']['color']}">{$space['group']['grouptitle']}</span><!--{/if}-->
					<!--{if $_G['ols'][$space['uid']]}--><span class="pt-prof__online">{lang online}</span><!--{/if}-->
				</div>
			</div>
		</div>

		<div class="pt-prof__acts">
			<!--{if $_G['uid'] == $space['uid']}-->
			<a class="pt-mbtn pt-mbtn--sm" href="home.php?mod=spacecp">{lang setup}</a>
			<a class="pt-mbtn pt-mbtn--sm pt-mbtn--ghost" href="home.php?mod=space&do=notice">{lang remind}<!--{if $_G['member']['newprompt']}--><em class="pt-prof__dot"></em><!--{/if}--></a>
			<!--{else}-->
			<!--{if helper_access::check_module('friend')}-->
			<!--{eval require_once libfile('function/friend');$isfriend=friend_check($space['uid']);}-->
			<!--{if !$isfriend}-->
			<a class="pt-mbtn pt-mbtn--sm dialog" href="home.php?mod=spacecp&ac=friend&op=add&uid=$space['uid']&handlekey=addfriendhk_{$space['uid']}" id="a_friend_li_{$space['uid']}">{lang add_friend}</a>
			<!--{else}-->
			<a class="pt-mbtn pt-mbtn--sm pt-mbtn--ghost dialog" href="home.php?mod=spacecp&ac=friend&op=ignore&uid=$space['uid']&handlekey=ignorefriendhk_{$space['uid']}" id="a_ignore_{$space['uid']}">{lang ignore_friend}</a>
			<!--{/if}-->
			<!--{/if}-->
			<!--{if !empty($_G['setting']['pmstatus'])}-->
			<a class="pt-mbtn pt-mbtn--sm pt-mbtn--ghost" href="home.php?mod=space&do=pm&subop=view&touid={$space['uid']}">{lang mobfa}{lang pm}</a>
			<!--{/if}-->
			<!--{/if}-->
		</div>
	</section>

	<div class="pt-prof__stats">
		<div class="pt-prof__stat">
			<strong>$space['credits']</strong>
			<span>{lang credits}</span>
		</div>
		<!--{loop $_G['setting']['extcredits'] $key $value}-->
		<!--{if $value['title']}-->
		<div class="pt-prof__stat">
			<strong>{$space["extcredits$key"]}</strong>
			<span>$value['title']</span>
		</div>
		<!--{/if}-->
		<!--{/loop}-->
	</div>

	<!--{if $_G['setting']['magicstatus'] && $_G['setting']['magics']['gift']}-->
	<!--{eval $magicgiftinfo = !empty($space['magicgift']) ? dunserialize($space['magicgift']) : array();}-->
	<!--{if $magicgiftinfo['left'] && !in_array($_G['uid'], (array)$magicgiftinfo['receiver']) && $_G['uid'] != $space['uid']}-->
	<!--{eval $percredit = min($magicgiftinfo['percredit'], $magicgiftinfo['left']);}-->
	<!--{eval $extcredits = str_replace('extcredits', '', $magicgiftinfo['credittype']);}-->
	<!--{eval $credittype = $_G['setting']['extcredits'][$extcredits]['title'];}-->
	<div class="pt-mbox mt10">
		<a href="home.php?mod=spacecp&ac=magic&op=receivegift&uid={$space['uid']}" class="dialog">
			<div class="pt-mbox__row">
				<img src="{STATICURL}image/magic/gift.small.gif" class="vm" /><!--{eval echo lang('magic/gift', 'gift_receive_gift', array('percredit'=>$percredit,'credittype'=>$credittype))}-->
			</div>
		</a>
	</div>
	<!--{/if}-->
	<!--{/if}-->

	<!--{hook/space_profile_top_mobile}-->

	<nav class="pt-prof__grid">
		<!--{if $_G['uid'] == $space['uid'] && !empty($_G['setting']['portalstatus']) && ($_G['group']['allowpostarticle'] || $_G['group']['allowmanagearticle'])}-->
		<a href="portal.php?mod=portalcp&ac=article"><span>{lang pt_005}</span></a>
		<!--{/if}-->
		<!--{if $_G['uid'] == $space['uid'] && !empty($_G['setting']['portalstatus']) && ($_G['group']['allowpostarticle'] || $_G['group']['allowmanagearticle'])}-->
		<a href="portal.php?mod=portalcp&ac=category"><span>{lang pt_177}</span></a>
		<!--{/if}-->
		<!--{if helper_access::check_module('forum')}-->
		<a href="home.php?mod=space&uid={$space['uid']}&do=thread<!--{if $_G['uid'] == $space['uid']}-->&view=me<!--{/if}-->"><span><!--{if $_G['uid'] == $space['uid']}-->{lang mythread}<!--{else}-->{lang mobta}{lang mobthread}<!--{/if}--></span></a>
		<!--{/if}-->
		<!--{if helper_access::check_module('blog')}-->
		<a href="home.php?mod=space&uid={$space['uid']}&do=blog<!--{if $_G['uid'] == $space['uid']}-->&view=me<!--{/if}-->"><span><!--{if $_G['uid'] == $space['uid']}-->{lang my}{lang blog}<!--{else}-->{lang mobta}{lang blog}<!--{/if}--></span></a>
		<!--{/if}-->
		<!--{if helper_access::check_module('favorite') && $_G['uid'] == $space['uid']}-->
		<a href="home.php?mod=space&uid={$space['uid']}&do=favorite&view=me&type=thread"><span>{lang myfavorite}</span></a>
		<!--{/if}-->
		<!--{if $_G['uid'] == $space['uid']}-->
			<!--{if !empty($_G['setting']['pmstatus'])}-->
			<a href="home.php?mod=space&do=pm"><span>{lang pm_center}</span><!--{if $_G['member']['newpm'] || $_G['member']['newprompt']}--><em>NEW</em><!--{/if}--></a>
			<!--{else}-->
			<a href="home.php?mod=space&do=notice"><span>{lang remind}</span><!--{if $_G['member']['newprompt']}--><em>NEW</em><!--{/if}--></a>
			<!--{/if}-->
		<!--{else}-->
			<!--{if !empty($_G['setting']['pmstatus'])}-->
			<a href="home.php?mod=space&do=pm&subop=view&touid={$space['uid']}"><span>{lang mobfa}{lang pm}</span></a>
			<!--{/if}-->
		<!--{/if}-->
		<!--{if helper_access::check_module('friend') && $_G['uid'] == $space['uid']}-->
		<a href="home.php?mod=space&do=friend"><span>{lang my_friends}</span></a>
		<!--{/if}-->
		<!--{if ($_G['setting']['ec_ratio'] || $_G['setting']['card']['open']) && $_G['uid'] == $space['uid']}-->
		<a href="home.php?mod=spacecp&ac=credit&op=buy"><span>{lang credit_recharge}</span></a>
		<!--{/if}-->
		<!--{hook/space_profile_nav_extra_mobile}-->
		{cells common/header/i18n_switch}
	</nav>

	<!--{if $space['group']['maxsigsize'] && $space['sightml']}-->
	<div class="pt-mbox mt10">
		<h3 class="pt-mbox__title">{lang personal_signature}</h3>
		<div class="pt-mbox__html">$space['sightml']</div>
	</div>
	<!--{/if}-->

	<div class="pt-mbox mt10">
		<h3 class="pt-mbox__title">{lang pt_178}</h3>
		<ul class="pt-minfo">
			<!--{hook/space_profile_baseinfo_top_mobile}-->
			<li><em>UID</em><span>{$space['uid']}</span></li>
			<!--{if !empty($space['groupexpiry'])}--><li><em>{lang group_useful_life}</em><span><!--{date($space['groupexpiry'], 'Y-m-d')}--></span></li><!--{/if}-->
			<!--{if $space['adminid']}--><li><em>{lang management_team}</em><span style="color:{$space['admingroup']['color']}">{$space['admingroup']['grouptitle']}</span></li><!--{/if}-->
			<!--{if $space['extgroupids']}--><li><em>{lang group_expiry_type_ext}</em><span>$space['extgroupids']</span></li><!--{/if}-->
			<!--{loop $profiles $value}-->
			<li><em>$value['title']</em><span>$value['value']</span></li>
			<!--{/loop}-->
			<!--{if in_array($_G['adminid'], array(1, 2))}--><li><em>Email</em><span>$space['email']</span></li><!--{/if}-->
			<!--{if $space['spacenote']}--><li><em>{lang spacenote}</em><span>$space['spacenote']</span></li><!--{/if}-->
			<!--{if $space['customstatus']}--><li><em>{lang permission_basic_status}</em><span>$space['customstatus']</span></li><!--{/if}-->
			<!--{if $space['oltime'] && !$_G['setting']['sessionclose']}--><li><em>{lang online_time}</em><span>$space['oltime'] {lang hours}</span></li><!--{/if}-->
			<li><em>{lang regdate}</em><span>$space['regdate']</span></li>
			<li><em>{lang last_visit}</em><span>$space['lastvisit']</span></li>
			<!--{hook/space_profile_baseinfo_bottom_mobile}-->
		</ul>
	</div>

	<!--{hook/space_profile_extrainfo_mobile}-->

	<!--{if $_G['uid'] && getstatus($_G['member']['allowadmincp'], 1)}-->
	<div class="pt-mact"><a href="?app=admin" class="pt-mbtn pt-mbtn--block">{lang admincp_mobile}</a></div>
	<!--{/if}-->
	<!--{if $space['uid'] == $_G['uid']}-->
	<div class="pt-mact"><a href="member.php?mod=logging&action=logout&formhash={FORMHASH}" class="pt-mbtn pt-mbtn--ghost pt-mbtn--block">{lang logout_mobile}</a></div>
	<!--{/if}-->
</div>

<!--{if !$_GET['mycenter']}--><!--{eval $nofooter = true;}--><!--{/if}-->
<!--{template common/footer}-->
