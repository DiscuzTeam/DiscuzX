<?php exit('Access Denied');?>
<!--{template common/header}-->
<style id="diy_style" type="text/css"></style>

<div class="pt-cms">
	<div class="pt-cms__layout pt-cms__layout--wide">
		<main class="pt-cms__main">
			<nav class="pt-crumb">
				<a href="./">{lang homepage}</a><em>/</em>
				<a href="portal.php">{lang portal}</a><em>/</em>
				<span>{lang comment_view}</span>
			</nav>

			<div class="pt-cms__head">
				<div>
					<h1 class="pt-cms__title">{lang comment_view}</h1>
					<p class="pt-cms__sub"><a href="$url">$csubject[title]</a> {lang pt_120}</p>
				</div>
				<div class="pt-cms__actions">
					<!--{if $csubject['allowcomment'] == 1}-->
					<a class="pt-btn pt-btn--sm" href="javascript:;" onclick="location.href=location.href.replace(/(\#.*)/, '')+'#cform';$('message').focus();return false;">{lang pt_121}</a>
					<!--{/if}-->
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="$url">{lang pt_122}</a>
				</div>
			</div>

			<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

			<section class="pt-comments">
				<div class="pt-comments__list" id="comment_ul">
					<!--{if !$commentlist}-->
					<p class="pt-comments__empty">{lang pt_123}</p>
					<!--{/if}-->
					<!--{loop $commentlist $comment}-->
					<!--{template portal/comment_li}-->
					<!--{/loop}-->
					<!--{if !empty($pricount)}-->
					<p class="pt-comments__note">{lang hide_portal_comment}</p>
					<!--{/if}-->
				</div>

				<!--{if $multi}-->
				<div class="pt-pager pgs cl">$multi</div>
				<!--{/if}-->

				<!--{if $csubject['allowcomment'] == 1}-->
				<form id="cform" name="cform" action="portal.php?mod=portalcp&ac=comment" method="post" autocomplete="off" class="pt-comments__form">
					<div class="pt-comments__editor">
						<textarea name="message" cols="60" rows="3" class="pt" id="message" placeholder="{lang comment}"></textarea>
					</div>

					<!--{if $secqaacheck || $seccodecheck}-->
					<sec> <span id="sec<hash>" onclick="showMenu(this.id);"><sec></span><div id="sec<hash>_menu" class="p_pop p_opt" style="display:none"><sec></div>
					<div class="pt-comments__sec"><!--{subtemplate common/seccheck}--></div>
					<!--{/if}-->

					<!--{if $idtype == 'topicid'}-->
					<input type="hidden" name="topicid" value="$id">
					<!--{else}-->
					<input type="hidden" name="aid" value="$id">
					<!--{/if}-->
					<input type="hidden" name="formhash" value="{FORMHASH}">

					<div class="pt-comments__submit">
						<span class="pt-comments__hint">{lang pt_124}</span>
						<button type="submit" name="commentsubmit" value="true" class="pt-btn"><strong>{lang comment}</strong></button>
					</div>
				</form>
				<!--{/if}-->
			</section>

			<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
		</main>
	</div>
</div>

<!--{template common/footer}-->
