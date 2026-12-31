<?php exit('Access Denied');?>
<a name="comment_anchor_$comment[cid]"></a>
<article id="comment_{$comment[cid]}_li" class="pt-comment">
	<div class="pt-comment__avatar">
		<!--{if !empty($comment['uid'])}-->
		<a href="home.php?mod=space&uid=$comment[uid]"><!--{avatar($comment['uid'], 'small')}--></a>
		<!--{else}-->
		<span class="pt-comment__guest">{lang pt_125}</span>
		<!--{/if}-->
	</div>
	<div class="pt-comment__body">
		<div class="pt-comment__meta">
			<!--{if !empty($comment['uid'])}-->
			<a class="pt-comment__name" href="home.php?mod=space&uid=$comment[uid]">$comment[username]</a>
			<!--{else}-->
			<span class="pt-comment__name">{lang guest}</span>
			<!--{/if}-->
			<span class="pt-comment__time"><!--{date($comment['dateline'])}--></span>
			<!--{if $comment[status] == 1}--><span class="pt-badge">{lang moderate_need}</span><!--{/if}-->
			<span class="pt-comment__ops">
				<!--{if !isset($_G[makehtml])}--><a href="javascript:;" onclick="portal_comment_requote($comment[cid], '$article[aid]');">{lang quote}</a><!--{/if}-->
				<!--{if ($_G['group']['allowmanagearticle'] || $_G['uid'] == $comment['uid']) && $_G['groupid'] != 7 && !$article['idtype']}-->
				<a href="portal.php?mod=portalcp&ac=comment&op=edit&cid=$comment[cid]" id="c_$comment[cid]_edit" onclick="showWindow(this.id, this.href, 'get', 0);">{lang edit}</a>
				<a href="portal.php?mod=portalcp&ac=comment&op=delete&cid=$comment[cid]" id="c_$comment[cid]_delete" onclick="showWindow(this.id, this.href, 'get', 0);">{lang delete}</a>
				<!--{/if}-->
			</span>
		</div>
		<div class="pt-comment__content"><!--{if $_G[adminid] == 1 || $comment[uid] == $_G[uid] || $comment[status] != 1}-->$comment[message]<!--{else}--><span class="pt-comment__hidden">{lang moderate_not_validate}</span><!--{/if}--></div>
	</div>
</article>
