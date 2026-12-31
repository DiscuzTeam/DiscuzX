<?php exit('Access Denied');?>
<!--{if $_GET['mycenter'] && !$_G['uid']}-->
	<!--{eval dheader('Location:member.php?mod=logging&action=login');exit;}-->
<!--{elseif $_GET['mycenter'] && $_G['uid'] != $space['uid']}-->
	<!--{eval dheader('Location:home.php?mod=space&uid='.$_G['uid'].'&do=profile&mycenter=1');exit;}-->
<!--{/if}-->

<!--{template common/header}-->

<div class="header cl">
	<div class="mz"><a href="javascript:history.back();" aria-label="{lang lc_226}"><i class="dm-c-left"></i></a></div>
	<h2><!--{if $_G['uid'] == $space['uid']}-->{lang myprofile}<!--{else}-->$space['username']<!--{/if}--></h2>
	<div class="my">
		<!--{if $_G['uid'] == $space['uid']}-->
		<a href="home.php?mod=spacecp" aria-label="{lang setup}"><i class="dm-settings"></i></a>
		<!--{else}-->
		<a href="home.php?mod=space&do=notice" aria-label="{lang remind}"><i class="dm-notice"></i></a>
		<!--{/if}-->
	</div>
</div>

<div class="lc-mprof">
	<section class="lc-mprof-hero">
		<div class="lc-mprof-avatar">
			<!--{avatar($space['uid'], 'big')}-->
			<div class="lc-mprof-id">
				<h1 class="lc-mprof-name">$space[username]</h1>
				<div class="lc-mprof-sub">
					<span style="color:{$space['group']['color']}">{$space['group']['grouptitle']}</span>
					<span class="lc-dot"></span>
					<span>UID {$space['uid']}</span>
					<!--{if $_G['ols'][$space['uid']]}-->
					<span class="lc-dot"></span>
					<span>{lang online}</span>
					<!--{/if}-->
				</div>
			</div>
		</div>

		<div class="lc-mprof-stats">
			<div class="lc-mprof-stat"><strong>{$space['credits']}</strong><span>{lang credits}</span></div>
			<!--{if helper_access::check_module('friend')}-->
			<div class="lc-mprof-stat"><strong>{$space['friends']}</strong><span>{lang friends_num}</span></div>
			<!--{/if}-->
			<!--{if helper_access::check_module('doing')}-->
			<div class="lc-mprof-stat"><strong>{$space['doings']}</strong><span>{lang doings_num}</span></div>
			<!--{/if}-->
		</div>
	</section>

	<nav class="lc-mprof-actions" aria-label="{lang lc_241}">
		<!--{if helper_access::check_module('forum')}-->
		<a class="lc-mprof-action" href="home.php?mod=space&uid={$space['uid']}&do=thread<!--{if $_G['uid'] == $space['uid']}-->&view=me<!--{/if}-->"><i class="dm-chat-s-fill"></i><span><!--{if $_G['uid'] == $space['uid']}-->{lang mythread}<!--{else}-->{lang mobta}{lang mobthread}<!--{/if}--></span></a>
		<!--{/if}-->
		<!--{if helper_access::check_module('blog')}-->
		<a class="lc-mprof-action" href="home.php?mod=space&uid={$space['uid']}&do=blog<!--{if $_G['uid'] == $space['uid']}-->&view=me<!--{/if}-->"><i class="dm-edit"></i><span><!--{if $_G['uid'] == $space['uid']}-->{lang my}{lang blog}<!--{else}-->{lang mobta}{lang blog}<!--{/if}--></span></a>
		<!--{/if}-->
		<!--{if helper_access::check_module('doing')}-->
		<a class="lc-mprof-action" href="home.php?mod=space&uid={$space['uid']}&do=doing&view=me&from=space"><i class="dm-community"></i><span>{lang doing}</span></a>
		<!--{/if}-->
		<!--{if helper_access::check_module('album')}-->
		<a class="lc-mprof-action" href="home.php?mod=space&uid={$space['uid']}&do=album<!--{if $_G['uid'] == $space['uid']}-->&view=me<!--{/if}-->"><i class="dm-image"></i><span>{lang album}</span></a>
		<!--{/if}-->
		<!--{if $_G['uid'] == $space['uid']}-->
		<a class="lc-mprof-action" href="home.php?mod=space&do=pm"><i class="dm-chat-t-fill"></i><span>{lang pm_center}<!--{if $_G['member']['newpm'] || $_G['member']['newprompt']}--><em>NEW</em><!--{/if}--></span></a>
		<a class="lc-mprof-action" href="home.php?mod=space&uid={$space['uid']}&do=favorite&view=me&type=thread"><i class="dm-star-fill"></i><span>{lang myfavorite}</span></a>
		<a class="lc-mprof-action" href="home.php?mod=space&do=friend"><i class="dm-person-fill"></i><span>{lang my_friends}</span></a>
		<a class="lc-mprof-action" href="home.php?mod=spacecp&ac=profile"><i class="dm-settings"></i><span>{lang setup}</span></a>
		<!--{else}-->
		<!--{if helper_access::check_module('follower')}-->
			<!--{if !ckfollow($space['uid'])}-->
			<a class="lc-mprof-action dialog" id="followmod" href="home.php?mod=spacecp&ac=follow&op=add&hash={FORMHASH}&fuid=$space[uid]&handlekey=followmod"><i class="dm-add"></i><span>{lang follow_add}TA</span></a>
			<!--{else}-->
			<a class="lc-mprof-action dialog" id="followmod" href="home.php?mod=spacecp&ac=follow&op=del&hash={FORMHASH}&fuid=$space[uid]&handlekey=followmod"><i class="dm-heart-fill"></i><span>{lang follow_del}</span></a>
			<!--{/if}-->
		<!--{/if}-->
		<!--{if helper_access::check_module('friend')}-->
			<!--{eval require_once libfile('function/friend');$isfriend=friend_check($space['uid']);}-->
			<!--{if !$isfriend}-->
			<a class="lc-mprof-action dialog" href="home.php?mod=spacecp&ac=friend&op=add&uid=$space[uid]&handlekey=addfriendhk_{$space['uid']}" id="a_friend_li_{$space['uid']}"><i class="dm-person-fill"></i><span>{lang add_friend}</span></a>
			<!--{else}-->
			<a class="lc-mprof-action dialog" href="home.php?mod=spacecp&ac=friend&op=ignore&uid=$space[uid]&handlekey=ignorefriendhk_{$space['uid']}" id="a_ignore_{$space['uid']}"><i class="dm-person"></i><span>{lang ignore_friend}</span></a>
			<!--{/if}-->
		<!--{/if}-->
		<a class="lc-mprof-action" href="home.php?mod=space&do=pm&subop=view&touid={$space['uid']}"><i class="dm-chat-t-fill"></i><span>{lang mobfa}{lang pm}</span></a>
		<!--{/if}-->
	</nav>

	<!--{hook/space_profile_top_mobile}-->

	<!--{if $space['group']['maxsigsize'] && $space['sightml']}-->
	<section class="lc-mcard">
		<div class="lc-mcard-head"><strong>{lang personal_signature}</strong></div>
		<div class="lc-mnotice-body">$space['sightml']</div>
	</section>
	<!--{/if}-->

	<section class="lc-mcard">
		<div class="lc-mcard-head">
			<strong>{lang memcp_profile}</strong>
			<!--{if $_G['uid'] == $space['uid']}--><a href="home.php?mod=spacecp&ac=profile">{lang setup}</a><!--{/if}-->
		</div>
		<div class="lc-mrows">
			<!--{hook/space_profile_baseinfo_top_mobile}-->
			<div class="lc-mrow"><span>UID</span><em>{$space['uid']}</em></div>
			<div class="lc-mrow"><span>{lang usergroup}</span><em style="color:{$space['group']['color']}">{$space['group']['grouptitle']}<!--{if !empty($space['groupexpiry'])}--> · {lang group_useful_life}<!--{date($space['groupexpiry'], 'Y-m-d')}--><!--{/if}--></em></div>
			<!--{if $space['adminid']}--><div class="lc-mrow"><span>{lang management_team}</span><em style="color:{$space['admingroup']['color']}">{$space['admingroup']['grouptitle']}</em></div><!--{/if}-->
			<!--{if $space['extgroupids']}--><div class="lc-mrow"><span>{lang group_expiry_type_ext}</span><em>$space['extgroupids']</em></div><!--{/if}-->
			<!--{loop $profiles $value}-->
			<div class="lc-mrow"><span>$value['title']</span><em>$value['value']</em></div>
			<!--{/loop}-->
			<!--{if in_array($_G['adminid'], array(1, 2))}--><div class="lc-mrow"><span>Email</span><em>$space['email']</em></div><!--{/if}-->
			<!--{if $space['spacenote']}--><div class="lc-mrow"><span>{lang spacenote}</span><em>$space['spacenote']</em></div><!--{/if}-->
			<!--{if $space['customstatus']}--><div class="lc-mrow"><span>{lang permission_basic_status}</span><em>$space['customstatus']</em></div><!--{/if}-->
			<!--{if $space['oltime'] && !$_G['setting']['sessionclose']}--><div class="lc-mrow"><span>{lang online_time}</span><em>$space['oltime'] {lang hours}</em></div><!--{/if}-->
			<div class="lc-mrow"><span>{lang regdate}</span><em>$space['regdate']</em></div>
			<div class="lc-mrow"><span>{lang last_visit}</span><em>$space['lastvisit']</em></div>
			<!--{hook/space_profile_baseinfo_bottom_mobile}-->
		</div>
	</section>

	<!--{hook/space_profile_extrainfo_mobile}-->

	<!--{if $_G['uid'] && getstatus($_G['member']['allowadmincp'], 1)}-->
	<div class="lc-mprof-btns"><a href="?app=admin" class="is-primary">{lang admincp_mobile}</a></div>
	<!--{/if}-->
	<!--{if $space['uid'] == $_G['uid']}-->
	<div class="lc-mprof-btns">
		<a href="home.php?mod=spacecp">{lang setup}</a>
		<a href="member.php?mod=logging&action=logout&formhash={FORMHASH}">{lang logout_mobile}</a>
	</div>
	<!--{/if}-->
</div>

<!--{if !$_GET['mycenter']}--><!--{eval $nofooter = true;}--><!--{/if}-->
<!--{template common/footer}-->
