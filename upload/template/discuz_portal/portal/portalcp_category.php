<?php exit('Access Denied');?>
<!--{template common/header}-->

<div class="pt-cms">
	<div class="pt-cms__layout">
		<aside class="pt-cms__side">
			<!--{subtemplate portal/portalcp_nav}-->
		</aside>

		<main class="pt-cms__main">
			<div class="pt-cms__head">
				<div>
					<h1 class="pt-cms__title">{lang article_manage}<!--{if $cate[catname]}--> · $cate[catname]<!--{/if}--></h1>
					<p class="pt-cms__sub">管理已发布的文章，支持搜索、筛选与批量操作</p>
				</div>
				<div class="pt-cms__actions">
					<!--{if empty($cate['disallowpublish'])}-->
					<a class="pt-btn" href="portal.php?mod=portalcp&ac=article&catid=$cate[catid]" target="_blank">{lang article_new}</a>
					<!--{/if}-->
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="portal.php" target="_blank">{lang portal}</a>
				</div>
			</div>

			<div class="pt-cms__card">
				<form method="get" action="portal.php" class="pt-cms__filter">
					<input type="hidden" name="mod" value="portalcp" />
					<input type="hidden" name="ac" value="category" />
					<input type="hidden" name="type" value="$_GET[type]" />
					<input type="hidden" value="$cate[catid]" name="catid" />
					<input type="hidden" value="{FORMHASH}" name="formhash" />
					<input type="text" name="searchkey" class="px" value="$_GET[searchkey]" placeholder="{lang search}" />
					<select name="perpage" class="ps">
						<!--{loop $perpagearr $value}-->
						<option value="$value" {if $value == $perpage} selected="selected"{/if}>{lang portalcp_perpage} $value {lang unit}</option>
						<!--{/loop}-->
					</select>
					<button type="submit" value="true" class="pt-btn pt-btn--sm"><em>{lang search}</em></button>
				</form>

				<div class="pt-cms__tabs">
					<!--{if $allowmanage || $admincp2}--><a href="portal.php?mod=portalcp&ac=category&catid=$cate[catid]&type=all" class="{if $_GET['type'] != 'me'}on{/if}">{lang all}</a><!--{/if}-->
					<a href="portal.php?mod=portalcp&ac=category&catid=$cate[catid]&type=me" class="{if $_GET['type'] == 'me'}on{/if}">{lang me}</a>
				</div>

				<form name="articlelist" id="articlelist" action="portal.php?mod=portalcp&ac=article&op=batch" method="post" onsubmit="return checkPushSubmit(this);">
					<input type="hidden" value="true" name="batchsubmit"/>
					<input type="hidden" value="{FORMHASH}" name="formhash"/>
					<input type="hidden" value="$cate[catid]" name="catid"/>

					<!--{if $list}-->
					<table class="pt-cms__table">
						<thead>
						<tr>
							<th width="24">&nbsp;</th>
							<th>{lang article_subject}</th>
							<th width="90">{lang category}</th>
							<th width="110">{lang author}</th>
							<th width="130">{lang article_operation}</th>
						</tr>
						</thead>
						<tbody>
						<!--{eval $line = '&minus;';}-->
						<!--{eval $showflag = false;}-->
						<!--{loop $list $key $value}-->
						<tr>
							<td><!--{if $allowmanage || !empty($permission[$value['catid']]['allowmanage'])}-->
								<!--{eval $showflag = true;}-->
									<input type="checkbox" value="$value[aid]" name="aids[]" class="pc" />
								<!--{else}-->
								$line
								<!--{/if}-->
							</td>
							<td>
								<a href="{echo fetch_article_url($value);}" title="$value[title]" target="_blank" $value['highlight']><!--{if $value['shorttitle']}-->$value['shorttitle']<!--{else}-->$value['title']<!--{/if}--></a>
								<!--{if $value[taghtml]}--><em>$value[taghtml]</em><!--{/if}-->
								<!--{if $value[status] == 1}--><b>({lang moderate_need})</b><!--{/if}-->
								<!--{if $value[status] == 2}--><b>({lang ignored})</b><!--{/if}-->
							</td>
							<td><a href="portal.php?mod=portalcp&ac=category&catid=$value[catid]">$category[$value[catid]][catname]</a></td>
							<td>
								<a href="home.php?mod=space&uid=$value[uid]" title="{lang view_space}" target="_blank">$value[username]</a>
								<div class="pt-cms__time">$value[dateline]</div>
							</td>
							<td>
								<div class="pt-cms__ops">
									<!--{if $value['allowmanage'] || ($value['allowpublish'] && $value['uid'] == $_G['uid'])}-->
									<a href="portal.php?mod=portalcp&ac=article&op=edit&aid=$value[aid]" target="_blank">{lang edit}</a>
									<!--{/if}-->
									<!--{if $value['allowmanage']}-->
										<!--{if $value[status]>0}-->
									<a href="portal.php?mod=portalcp&ac=article&op=verify&aid=$value[aid]" onclick="showWindow('articleverify', this.href, 'get', 0);" id="article_verify_$value[aid]">{lang moderate}</a>
										<!--{else}-->
									<a href="portal.php?mod=portalcp&ac=article&op=delete&aid=$value[aid]" onclick="showWindow('articledelete', this.href, 'get', 0);" id="article_delete_$value[aid]">{lang delete}</a>
										<!--{/if}-->
									<!--{/if}-->
									<!--{if $_G['group']['allowdiy'] || $admincp4 || $admincp5 || $admincp6}-->
									<a href="portal.php?mod=portalcp&ac=portalblock&op=recommend&idtype=aid&id=$value[aid]" onclick="showWindow('recommend', this.href, 'get', 0)">{lang blockdata_recommend}</a>
									<!--{/if}-->
								</div>
							</td>
						</tr>
						<!--{/loop}-->
						</tbody>
					</table>
					<!--{else}-->
					<div class="pt-cms__empty">当前筛选条件下还没有文章</div>
					<!--{/if}-->

					<!--{if $showflag}-->
					<div class="pt-cms__batch">
						<label for="chkall" onclick="checkall(this.form, 'aids')"><input type="checkbox" name="chkall" id="chkall" class="pc" />{lang select_all}</label>
						<label for="op_trash"><input type="radio" id="op_trash" class="pr" value="trash" name="optype">{lang article_delete_recyclebin}</label>
						<label for="op_delete"><input type="radio" id="op_delete" class="pr" value="delete" name="optype">{lang article_delete_direct}</label>
						<label for="op_move"><input type="radio" id="op_move" class="pr" value="move" name="optype">{lang article_category_move}</label>
						$categoryselect
						<button type="submit" value="true" class="pt-btn pt-btn--sm"><em>{lang submit}</em></button>
					</div>
					<!--{/if}-->
				</form>

				<!--{if $multi}--><div class="pgs cl" style="padding:16px 18px">$multi</div><!--{/if}-->
			</div>
		</main>
	</div>
</div>

<script type="text/javascript">
function checkPushSubmit(form) {
	var arr = [];
	var checkbox = form.getElementsByTagName('input');
	for(var i = 0; i < checkbox.length; i++) {
		if (checkbox[i].name == 'aids[]' && checkbox[i].checked) arr.push(checkbox[i].value);
	}
	if (arr.length == 0) {
		alert('{lang article_not_choose}');
		return false;
	}
	if (!$('op_trash').checked && !$('op_delete').checked && !$('op_move').checked) {
		alert('{lang action_invalid}');
		return false;
	}
	return true;
}
</script>

<!--{template common/footer}-->
