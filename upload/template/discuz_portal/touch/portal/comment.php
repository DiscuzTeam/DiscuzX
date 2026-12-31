<?php exit('Access Denied');?>
<!--{template common/header}-->

<div class="pt-mhead">
	<a class="pt-mhead__back" href="javascript:history.back();"><i class="pt-mhead__caret pt-mhead__caret--left"></i></a>
	<h2 class="pt-mhead__title">{lang comment_view}</h2>
	<a class="pt-mhead__home" href="index.php">{lang homepage}</a>
</div>

<section class="pt-mcomment pt-mcomment--page">
	<a class="pt-mcomment__src" href="$url">$csubject[title]</a>

	<div class="pt-mcomment__head">
		<h3 class="pt-mcomment__title">{lang latest_comment}<em>$csubject[commentnum]</em></h3>
		<!--{if $csubject['allowcomment'] == 1}-->
		<a class="pt-mcomment__jump" href="javascript:;" onclick="location.href=location.href.replace(/(\#.*)/, '')+'#cform';$('message').focus();return false;">{lang post_comment}</a>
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
	</div>

	<!--{if $multi}-->
	<div class="pgs cl mt10">$multi</div>
	<!--{/if}-->

	<!--{if $csubject['allowcomment'] == 1}-->
	<form id="cform" name="cform" action="portal.php?mod=portalcp&ac=comment" method="post" autocomplete="off" class="pt-mcomment__form">
		<textarea name="message" cols="60" rows="3" class="pt" id="message" placeholder="{lang comment}"></textarea>

		<!--{if $secqaacheck || $seccodecheck}-->
		<sec> <span id="sec<hash>" onclick="showMenu(this.id);"><sec></span><div id="sec<hash>_menu" class="p_pop p_opt" style="display:none"><sec></div>
		<div class="pt-mcomment__sec"><!--{subtemplate common/seccheck}--></div>
		<!--{/if}-->

		<!--{if $idtype == 'topicid'}-->
		<input type="hidden" name="topicid" value="$id">
		<!--{else}-->
		<input type="hidden" name="aid" value="$id">
		<!--{/if}-->
		<input type="hidden" name="formhash" value="{FORMHASH}">

		<div class="pt-mcomment__bar">
			<span class="pt-mcomment__hint">{lang pt_124}</span>
			<button type="submit" name="commentsubmit" value="true" class="pt-mbtn pt-mbtn--sm"><strong>{lang comment}</strong></button>
		</div>
	</form>
	<!--{/if}-->
</section>

<!--{template common/footer}-->
