<?php exit('Access Denied');?>
<a name="comment_anchor_$value[cid]"></a>
<!--{if empty($ajax_edit)}--><div class="nb-comment" id="comment_$value[cid]_li"><!--{/if}-->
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
				<!--{if $_G['setting']['magicstatus'] && $do != 'share'}-->
					<!--{if $value['authorid'] != $_G['uid'] && $value['author'] == "" && $_G[magic][reveal]}-->
					<a id="a_magic_reveal_{$value[cid]}" href="home.php?mod=magic&mid=reveal&idtype=cid&id=$value[cid]" onclick="ajaxmenu(event,this.id,1)"><img src="{STATICURL}image/magic/reveal.small.gif" alt="reveal" />{$_G[magic][reveal]}</a>
					<!--{/if}-->
					<!--{if $value[authorid]==$_G[uid] && !empty($_G['setting']['magics']['flicker'])}-->
						<!--{if $value[magicflicker]}-->
						<a id="a_magic_flicker_{$value[cid]}" href="home.php?mod=spacecp&ac=magic&op=cancelflicker&idtype=cid&id=$value[cid]&handlekey=cfhk_{$value[cid]}" onclick="showWindow(this.id, this.href, 'get', 0)">{lang cancel}{$_G['setting']['magics']['flicker']}</a>
						<!--{else}-->
						<a id="a_magic_flicker_{$value[cid]}" href="home.php?mod=magic&mid=flicker&idtype=cid&id=$value[cid]" onclick="showWindow(this.id, this.href, 'get', 0)">{$_G['setting']['magics']['flicker']}</a>
						<!--{/if}-->
					<!--{/if}-->
					<!--{if $value[authorid]==$_G[uid] && !empty($_G['setting']['magics']['anonymouspost']) && $value[author]}-->
					<a id="a_magic_anonymouspost_{$value[cid]}" href="home.php?mod=magic&mid=anonymouspost&idtype=cid&id=$value[cid]" onclick="showWindow(this.id, this.href, 'get', 0)">{$_G['setting']['magics']['anonymouspost']}</a>
					<!--{/if}-->
					<!--{if !empty($_G['setting']['magics']['namepost']) && !$value[author]}-->
					<a id="a_magic_namepost_{$value[cid]}" href="home.php?mod=magic&mid=namepost&idtype=cid&id=$value[cid]" onclick="showWindow(this.id, this.href,'get', 0)">{$_G['setting']['magics']['namepost']}</a>
					<!--{/if}-->
				<!--{/if}-->
				<!--{hook/global_space_comment_op $k}-->
				<!--{if $_G[uid]}-->
					<!--{if $value[authorid]==$_G[uid]}-->
					<a href="home.php?mod=spacecp&ac=comment&op=edit&cid=$value[cid]&handlekey=editcommenthk_{$value[cid]}" id="c_$value[cid]_edit" onclick="showWindow(this.id, this.href, 'get', 0);">{lang edit}</a>
					<!--{/if}-->
					<!--{if $value[authorid]==$_G[uid] || $value[uid]==$_G[uid] || checkperm('managecomment')}-->
					<a href="home.php?mod=spacecp&ac=comment&op=delete&cid=$value[cid]&handlekey=delcommenthk_{$value[cid]}" id="c_$value[cid]_delete" onclick="showWindow(this.id, this.href, 'get', 0);">{lang delete}</a>
					<!--{/if}-->
				<!--{/if}-->
				<!--{if $value[authorid]!=$_G[uid] && ($value['idtype'] != 'uid' || $space[self]) && $value[author]}-->
				<a href="home.php?mod=spacecp&ac=comment&op=reply&cid=$value[cid]&feedid=$feedid&handlekey=replycommenthk_{$value[cid]}" id="c_$value[cid]_reply" onclick="showWindow(this.id, this.href, 'get', 0);">{lang reply}</a>
				<!--{/if}-->
				<!--{if checkperm('managecomment')}-->
					<!--{eval $value['ip'] = ip::to_display($value['ip']);}-->
					<span class="nb-comment__ip">IP: $value[ip]:$value[port]</span>
				<!--{/if}-->
			</div>
		</div>

		<div class="nb-comment__body{if $value[magicflicker]} magicflicker{/if}" id="comment_$value[cid]"><!--{if $value[status] == 0 || $value[authorid] == $_G['uid'] || $_G[adminid] == 1}-->$value[message]<!--{else}-->{lang moderate_not_validate}<!--{/if}--></div>
		<!--{hook/global_comment_bottom}-->
	</div>
<!--{if empty($ajax_edit)}--></div><!--{/if}-->
