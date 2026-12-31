<?php exit('Access Denied');?>
<section id="comment" class="pt-comments">
	<div class="pt-comments__head">
		<h2 class="pt-comments__title">{lang latest_comment}<!--{if $data[commentnum]}--><em>($data[commentnum])</em><!--{/if}--></h2>
		<!--{if !$data[htmlmade]}-->
			<!--{if $data[commentnum]}-->
			<a class="pt-comments__jump" href="javascript:;" onclick="location.href=location.href.replace(/(\#.*)/, '')+'#cform';$('message').focus();return false;">{lang post_comment}</a>
			<!--{/if}-->
		<!--{else}-->
			<a class="pt-comments__jump" href="$common_url#cform">{lang post_comment}</a>
		<!--{/if}-->
	</div>

	<div id="comment_ul" class="pt-comments__list">
		<!--{if !$commentlist}-->
		<p class="pt-comments__empty">{lang pt_123}</p>
		<!--{/if}-->
		<!--{loop $commentlist $comment}-->
		<!--{template portal/comment_li}-->
		<!--{if !empty($aimgs[$comment[cid]])}-->
		<script type="text/javascript" reload="1">aimgcount[{$comment[cid]}] = [<!--{echo implode(',', $aimgs[$comment[cid]]);}-->];attachimgshow($comment[cid]);</script>
		<!--{/if}-->
		<!--{/loop}-->
		<!--{if !empty($pricount)}-->
		<p class="pt-comments__note">{lang hide_portal_comment}</p>
		<!--{/if}-->
		<!--{if $data[commentnum]}-->
		<p class="pt-comments__all"><a href="$common_url">{lang view_all_comments}(<em id="_commentnum">$data[commentnum]</em>)</a></p>
		<!--{/if}-->
	</div>

	<!--{if !$data[htmlmade]}-->
	<form id="cform" name="cform" action="$form_url" method="post" autocomplete="off" class="pt-comments__form">
		<div class="pt-comments__editor">
			<textarea name="message" rows="4" id="message" onkeydown="ctrlEnter(event, 'commentsubmit_btn');" placeholder="{lang pt_170}"></textarea>
		</div>
		<!--{if $secqaacheck || $seccodecheck}-->
			<sec> <span id="sec<hash>" onclick="showMenu(this.id);"><sec></span><div id="sec<hash>_menu" class="p_pop p_opt" style="display:none"><sec></div>
			<div class="pt-comments__sec"><!--{subtemplate common/seccheck}--></div>
		<!--{/if}-->
		<!--{if !empty($topicid) }-->
			<input type="hidden" name="referer" value="$topicurl#comment" />
			<input type="hidden" name="topicid" value="$topicid">
		<!--{else}-->
			<input type="hidden" name="portal_referer" value="$viewurl#comment">
			<input type="hidden" name="referer" value="$viewurl#comment" />
			<input type="hidden" name="id" value="$data[id]" />
			<input type="hidden" name="idtype" value="$data[idtype]" />
			<input type="hidden" name="aid" value="$aid">
		<!--{/if}-->
		<input type="hidden" name="formhash" value="{FORMHASH}">
		<input type="hidden" name="replysubmit" value="true">
		<input type="hidden" name="commentsubmit" value="true" />
		<div class="pt-comments__submit">
			<button type="submit" name="commentsubmit_btn" id="commentsubmit_btn" value="true" class="pt-btn">{lang comment}</button>
		</div>
	</form>
	<!--{/if}-->
</section>
