<?php exit('Access Denied');?>
<a name="comment_anchor_$comment['cid']"></a>
<li id="comment_{$comment['cid']}_li" class="pt-mcmt">
	<!--{if $comment['uid']}-->
	<a class="pt-mcmt__avatar" href="home.php?mod=space&uid=$comment['uid']&do=profile">
		<!--{avatar($comment['uid'], 'small')}-->
	</a>
	<!--{else}-->
	<span class="pt-mcmt__avatar">
		<img src="{STATICURL}image/magic/hidden.gif" alt="hidden" />
	</span>
	<!--{/if}-->

	<div class="pt-mcmt__body">
		<div class="pt-mcmt__head">
			<!--{if $comment['uid']}-->
			<a href="home.php?mod=space&uid=$comment['uid']" id="author_$comment['cid']" class="pt-mcmt__name">{$comment['username']}</a>
			<!--{else}-->
			<span class="pt-mcmt__name">{lang guest}</span>
			<!--{/if}-->
			<span class="pt-mcmt__time"><!--{date($comment['dateline'])}--></span>
			<!--{if $comment['status'] == 1}--><em class="pt-mcmt__flag">{lang moderate_need}</em><!--{/if}-->
		</div>

		<div id="comment_$comment['cid']" class="pt-mcmt__text{if $comment['magicflicker']} magicflicker{/if}">
		<!--{if $_G['adminid'] == 1 || $comment['uid'] == $_G['uid'] || $comment['status'] != 1}-->$comment['message']<!--{else}-->{lang moderate_not_validate}<!--{/if}-->
		</div>

		<!--{if ($_G['group']['allowmanagearticle'] || $_G['uid'] == $comment['uid']) && $_G['groupid'] != 7 && !$article['idtype']}-->
		<div class="pt-mcmt__ops">
			<a href="portal.php?mod=portalcp&ac=comment&op=edit&cid=$comment['cid']" id="c_$comment['cid']_edit" class="dialog">{lang edit}</a>
			<a href="portal.php?mod=portalcp&ac=comment&op=delete&cid=$comment['cid']" id="c_$comment['cid']_delete" class="dialog">{lang delete}</a>
		</div>
		<!--{/if}-->
	</div>
</li>
