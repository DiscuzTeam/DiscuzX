<?php exit('Access Denied');?>
<!--{template common/header}-->

<!--{if $op == 'push'}-->
	<h3 class="flb">
	<em>{lang article_push}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
	</h3>

	<div class="c" style="width:220px; height: 300px; overflow: hidden; overflow-y: scroll;">
		<p>{lang category_push_select}</p>
		<table class="mtw dt">
			$categorytree
		</table>
	</div>

<!--{else}-->
<div class="pt-cms">
	<div class="pt-gate">
		<nav class="pt-crumb">
			<a href="./">{lang homepage}</a><em>/</em>
			<!--{if $_G['setting']['portalstatus']}--><a href="portal.php">{lang portal}</a><em>/</em><!--{/if}-->
			<a href="portal.php?mod=portalcp"><!--{if $_G['setting']['portalstatus']}-->{lang portal_manage}<!--{else}-->{lang portal_block_manage}<!--{/if}--></a><em>/</em>
			<span>{lang login}</span>
		</nav>

		<div class="pt-gate__card">
			<div class="pt-gate__head">
				<span class="pt-gate__bar"></span>
				<h1 class="pt-gate__title">{lang panel_login}</h1>
				<p class="pt-gate__desc">{lang panel_notice_login}</p>
			</div>

			<form method="post" autocomplete="off" action="portal.php?mod=portalcp" class="pt-gate__form">
				<input type="hidden" name="formhash" value="{FORMHASH}">
				<input type="hidden" name="submit" value="yes">
				<input type="hidden" name="login_panel" value="yes">

				<div class="pt-field">
					<span class="pt-field__label">{lang panel_login_username}</span>
					<div class="pt-gate__user">$_G[member][username]</div>
				</div>

				<div class="pt-field">
					<span class="pt-field__label">{lang panel_login_password}</span>
					<input id="cppwd" type="password" name="cppwd" class="px" placeholder="{lang pt_164}" />
				</div>

				<button type="submit" class="pt-btn" name="submit" id="submit" value="true"><strong>{lang submit}</strong></button>
			</form>

			<p class="pt-gate__foot"><a href="portal.php">{lang homepage}</a></p>
		</div>
	</div>
</div>
<script type="text/javascript">
	$("cppwd").focus();
</script>
<!--{/if}-->

<!--{template common/footer}-->
