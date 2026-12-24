<?php exit('Access Denied');?>
<!--{template common/header}-->

<style type="text/css">
.parentcat {}
.cat { margin-left: 20px; }
.lastchildcat, .childcat { margin-left: 40px; }
</style>

<!--{if $op == 'push'}-->
	<h3 class="flb">
	<em>{lang article_push}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
	</h3>

	<div class="c" style="width:260px; height: 300px; overflow: hidden; overflow-y: scroll;">
		<p>{lang category_push_select}</p>
		<!--{if $categorytree}-->
		<table class="mtw dt">
			$categorytree
		</table>
		<!--{else}-->
		<p>{lang portalcp_index_message}</p>
		<!--{/if}-->
	</div>
	<script language="javascript">
		function toggle_group(oid, obj, conf) {
			obj = obj ? obj : $('a_'+oid);
			if(!conf) {
				var conf = {'show':'[-]','hide':'[+]'};
			}
			var obody = $(oid);
			if(obody.style.display == 'none') {
				obody.style.display = '';
				obj.innerHTML = conf.show;
			} else {
				obody.style.display = 'none';
				obj.innerHTML = conf.hide;
			}
		}
	</script>

<!--{else}-->
<div class="pt-cms">
	<div class="pt-cms__layout">
		<aside class="pt-cms__side">
			<!--{subtemplate portal/portalcp_nav}-->
		</aside>

		<main class="pt-cms__main">
			<div class="pt-cms__head">
				<div>
					<h1 class="pt-cms__title">{lang category_management}</h1>
					<p class="pt-cms__sub">按频道查看内容规模，进入频道可管理文章或继续发布</p>
				</div>
				<div class="pt-cms__actions">
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="portal.php?mod=portalcp&ac=category">{lang article_manage}</a>
				</div>
			</div>

			<div class="pt-cms__card">
				<div class="pt-cms__card-h">
					<h3>{lang category_name}</h3>
					<span class="pt-cms__time" style="color:#9aa4b1;font-size:12px">{lang portal_manage}</span>
				</div>

				<!--{if $categorytree}-->
				<table class="pt-cms__table">
					<thead>
					<tr>
						<th>{lang category_name}</th>
						<th width="100">{lang article_numbers}</th>
						<th width="150">{lang article_operation}</th>
					</tr>
					</thead>
					<tbody>
						$categorytree
					</tbody>
				</table>
				<!--{elseif empty($_G['cache']['portalcategory'])}-->
				<div class="pt-cms__empty">{lang portalcp_has_no_category}</div>
				<!--{else}-->
				<div class="pt-cms__empty">{lang portalcp_index_message}</div>
				<!--{/if}-->
			</div>
		</main>
	</div>
</div>
<!--{/if}-->

<!--{template common/footer}-->
