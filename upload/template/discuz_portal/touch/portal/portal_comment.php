<?php exit('Access Denied');?>
<section id="comment" class="pt-mcomment">
	<div class="pt-mcomment__head">
		<h3 class="pt-mcomment__title">{lang latest_comment}<!--{if $data['commentnum']}--><em>{$data['commentnum']}</em><!--{/if}--></h3>
		<!--{if !$data['htmlmade']}-->
			<!--{if $data['commentnum']}-->
			<a class="pt-mcomment__jump" href="javascript:;" onclick="location.href=location.href.replace(/(\#.*)/, '')+'#cform';$('message').focus();return false;">{lang post_comment}</a>
			<!--{/if}-->
		<!--{else}-->
			<a class="pt-mcomment__jump" href="$common_url#cform">{lang post_comment}</a>
		<!--{/if}-->
	</div>

	<div id="comment_ul" class="pt-mcomment__list">
		<!--{if !$commentlist}-->
		<p class="pt-mcomment__empty">{lang pt_123}</p>
		<!--{/if}-->
		<!--{loop $commentlist $comment}-->
		<!--{template portal/comment_li}-->
		<!--{/loop}-->
		<!--{if !empty($pricount)}-->
		<p class="pt-mcomment__note">{lang hide_portal_comment}</p>
		<!--{/if}-->
		<!--{if $data['commentnum']}-->
		<a class="pt-mcomment__all" href="$common_url">{lang view_all_comments}<em id="_commentnum">$data['commentnum']</em></a>
		<!--{/if}-->
	</div>

	<!--{if !$data['htmlmade']}-->
	<form id="cform" name="cform" action="$form_url" method="post" autocomplete="off" class="pt-mcomment__form">
		<!--{if !empty($topicid)}-->
		<input type="hidden" name="referer" value="$topicurl#comment" />
		<input type="hidden" name="topicid" value="$topicid" />
		<!--{else}-->
		<input type="hidden" name="portal_referer" value="$viewurl#comment" />
		<input type="hidden" name="referer" value="$viewurl#comment" />
		<input type="hidden" name="id" value="$data[id]" />
		<input type="hidden" name="idtype" value="$data[idtype]" />
		<input type="hidden" name="aid" value="$aid" />
		<!--{/if}-->
		<input type="hidden" name="formhash" value="{FORMHASH}" />
		<input type="hidden" name="replysubmit" value="true" />
		<input type="hidden" name="commentsubmit" value="true" />

		<textarea name="message" rows="3" class="pt" id="message" placeholder="{lang comment}"></textarea>

		<!--{if $secqaacheck || $seccodecheck}-->
			<sec> <span id="sec<hash>" onclick="showMenu(this.id);"><sec></span><div id="sec<hash>_menu" class="p_pop p_opt" style="display:none"><sec></div>
			<div class="pt-mcomment__sec"><!--{subtemplate common/seccheck}--></div>
		<!--{/if}-->

		<div class="pt-mcomment__bar">
			<span class="pt-mcomment__hint">{lang pt_124}</span>
			<button type="submit" name="commentsubmit_btn" id="commentsubmit_btn" value="true" class="pt-mbtn pt-mbtn--sm"><strong>{lang comment}</strong></button>
		</div>
	</form>
	<!--{/if}-->
</section>
