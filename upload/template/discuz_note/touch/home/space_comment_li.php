<?php exit('Access Denied');?>
<a name="comment_anchor_$value[cid]"></a>
<div class="nb-comment" id="comment_$value[cid]_li">
	<!--{if $value[author]}-->
	<a class="nb-avatar" href="home.php?mod=space&uid=$value[authorid]" c="1"><!--{avatar($value['authorid'], 'small')}--></a>
	<!--{else}-->
	<span class="nb-avatar"><img src="{STATICURL}image/magic/hidden.gif" alt="hidden" /></span>
	<!--{/if}-->

	<div class="nb-comment__main">
		<div class="nb-comment__head">
			<div class="nb-comment__who">
				<!--{if $value[author]}-->
				<a class="nb-comment__name" href="home.php?mod=space&uid=$value[authorid]" id="author_$value[cid]">{$value[author]}</a>
				<!--{else}-->
				<span class="nb-comment__name">$_G[setting][anonymoustext]</span>
				<!--{/if}-->
				<span class="nb-comment__time"><!--{date($value['dateline'])}--></span>
				<!--{if $value[status] == 1}--><span class="nb-comment__pending">({lang moderate_need})</span><!--{/if}-->
			</div>

			<div class="nb-comment__ops">
				<!--{if $value[authorid]!=$_G['uid'] && ($value['idtype'] != 'uid' || $space[self]) && $value[author]}-->
				<a href="home.php?mod=spacecp&ac=comment&op=reply&cid=$value[cid]&feedid=$feedid&handlekey=replycommenthk_{$value[cid]}" id="c_$value[cid]_reply" class="dialog">{lang reply}</a>
				<!--{/if}-->
				<!--{if $_G['uid']}-->
					<!--{if $value[authorid]==$_G['uid']}-->
					<a href="home.php?mod=spacecp&ac=comment&op=edit&cid=$value[cid]&handlekey=editcommenthk_{$value[cid]}" id="c_$value[cid]_edit" class="dialog">{lang edit}</a>
					<!--{/if}-->
					<!--{if $value[authorid]==$_G['uid'] || $value[uid]==$_G['uid'] || checkperm('managecomment')}-->
					<a href="home.php?mod=spacecp&ac=comment&op=delete&cid=$value[cid]&handlekey=delcommenthk_{$value[cid]}" id="c_$value[cid]_delete" class="dialog">{lang delete}</a>
					<!--{/if}-->
				<!--{/if}-->
				<!--{hook/global_space_comment_op_mobile $k}-->
			</div>
		</div>

		<div class="nb-comment__body{if $value[magicflicker]} magicflicker{/if}" id="comment_$value[cid]"><!--{if $value[status] == 0 || $value[authorid] == $_G['uid'] || $_G[adminid] == 1}-->$value[message]<!--{else}-->{lang moderate_not_validate}<!--{/if}--></div>

		<!--{if $_G['setting']['magicstatus'] && $do != 'share'}-->
		<div class="nb-comment__ops">
			<!--{if $value[authorid] != $_G['uid'] && $value[author] == "" && $_G[magic][reveal]}-->
			<a id="a_magic_reveal_{$value[cid]}" href="home.php?mod=magic&mid=reveal&idtype=cid&id=$value[cid]" class="dialog"><img src="{STATICURL}image/magic/reveal.small.gif" alt="reveal" />{$_G[magic][reveal]}</a>
			<!--{/if}-->
			<!--{if $value[authorid] == $_G['uid'] && !empty($_G['setting']['magics']['flicker'])}-->
				<!--{if $value[magicflicker]}-->
				<a id="a_magic_flicker_{$value[cid]}" href="home.php?mod=spacecp&ac=magic&op=cancelflicker&idtype=cid&id=$value[cid]&handlekey=cfhk_{$value[cid]}" class="dialog">{lang cancel}{$_G['setting']['magics']['flicker']}</a>
				<!--{else}-->
				<a id="a_magic_flicker_{$value[cid]}" href="home.php?mod=magic&mid=flicker&idtype=cid&id=$value[cid]" class="dialog">{$_G['setting']['magics']['flicker']}</a>
				<!--{/if}-->
			<!--{/if}-->
		</div>
		<!--{/if}-->
		<!--{hook/global_comment_bottom_mobile}-->
	</div>
</div>
