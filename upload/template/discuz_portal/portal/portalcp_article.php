<?php exit('Access Denied');?>
<!--{template common/header}-->

<!--{if $op == 'delete'}-->

<h3 class="flb">
	<em>{lang article_delete}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
</h3>

<form method="post" autocomplete="off" action="portal.php?mod=portalcp&ac=article&op=delete&aid=$_GET[aid]">
	<div class="c">
		<!--{if $_G['group']['allowpostarticlemod'] && $article['status'] == 1}-->
		{lang article_delete_sure}
		<input type="hidden" name="optype" value="0" class="pc" />
		<!--{else}-->
		<label class="lb"><input type="radio" name="optype" value="0" class="pc" />{lang article_delete_direct}</label>
		<label class="lb"><input type="radio" name="optype" value="1" class="pc" checked="checked" />{lang article_delete_recyclebin}</label>
		<!--{/if}-->
	</div>
	<p class="o pns">
		<button type="submit" name="btnsubmit" value="true" class="pn pnc"><strong>{lang confirms}</strong></button>
	</p>
	<input type="hidden" name="aid" value="$_GET[aid]" />
	<input type="hidden" name="referer" value="{echo dreferer()}" />
	<input type="hidden" name="deletesubmit" value="true" />
	<input type="hidden" name="formhash" value="{FORMHASH}" />
</form>
<!--{elseif $op == 'verify'}-->
<h3 class="flb">
	<em id="return_$_GET[handlekey]">{lang moderate_article}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
</h3>

<form method="post" autocomplete="off" id="aritcle_verify_$aid" action="portal.php?mod=portalcp&ac=article&op=verify&aid=$aid">
	<div class="c">
		<label for="status_0" class="lb"><input type="radio" class="pr" name="status" value="0" id="status_0"{if $article[status]=='1'} checked="checked"{/if} />{lang passed}</label>
		<label for="status_x" class="lb"><input type="radio" class="pr" name="status" value="-1" id="status_x" />{lang delete}</label>
		<label for="status_2" class="lb"><input type="radio" class="pr" name="status" value="2" id="status_2"{if $article[status]=='2'} checked="checked"{/if} />{lang ignore}</label>
	</div>
	<p class="o pns">
		<button type="submit" name="btnsubmit" value="true" class="pn pnc"><strong>{lang confirms}</strong></button>
	</p>
	<input type="hidden" name="aid" value="$aid" />
	<input type="hidden" name="referer" value="{echo dreferer()}" />
	<input type="hidden" name="handlekey" value="$_GET['handlekey']" />
	<input type="hidden" name="verifysubmit" value="true" />
	<input type="hidden" name="formhash" value="{FORMHASH}" />
</form>
<!--{elseif $op == 'related'}-->

	<!--{if $ra}-->
	<li id="raid_li_$ra[aid]"><input type="hidden" name="raids[]" value="$ra[aid]" size="5">[ $ra[aid] ] <a href="{echo fetch_article_url($ra);}" target="_blank">$ra[title]</a> <a href="javascript:;" onclick="raid_delete($ra[aid]);">{lang delete}</a></li>
	<!--{/if}-->

<!--{elseif $op == 'pushplus'}-->
<h3 class="flb">
	<em>{lang article_pushplus}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
</h3>
<form method="post" target="_blank" action="portal.php?mod=portalcp&ac=article&tid=$tid&aid=$aid">
	<div class="c">
		<b>$pushcount</b> {lang portalcp_article_message1}<a href="$article_url" target="_blank" class="xi2">({lang view_article})</a>
		<!--{if $pushedcount}--><br />{lang portalcp_article_message2}<!--{/if}-->
		<div id="pushplus_list">
		<!--{loop $pids $pid}-->
		<input type="hidden" name="pushpluspids[]" value="$pid" />
		<!--{/loop}-->
		</div>
	</div>
	<p class="o pns">
		<input type="hidden" name="formhash" value="{FORMHASH}" />
		<input type="hidden" name="pushplussubmit" value="1" />
		<input type="hidden" name="toedit" value="1" />
		<button type="submit" class="pn pnc vm"><span>{lang submit}</span></button>
	</p>
</form>
<!--{elseif $op == 'add_success'}-->
<div class="pt-cms">
	<div class="pt-page pt-page--narrow">
		<div class="pt-msg">
			<div class="pt-msg__box">
				<div class="pt-alert alert_right">
					<p class="pt-alert__text">{lang article_send_succeed}</p>
					<p class="pt-alert__act">
						<a class="pt-btn" href="{$article_add_url}&op=edit&aid=$aid">{lang article_edit}</a>
						<a class="pt-btn pt-btn--ghost" href="$article_add_url">{lang article_send_continue}</a>
						<a class="pt-btn pt-btn--ghost" href="portal.php?mod=view&aid=$aid" target="_blank">{lang view_article}</a>
						<a class="pt-btn pt-btn--ghost" href="portal.php?mod=portalcp&ac=category">{lang article_manage}</a>
					</p>
					<!--{if $htmlstatus}--><p class="pt-alert__act"><span id='makehtml_' mktitle="{lang article}"></span></p><!--{/if}-->
				</div>
			</div>
		</div>
	</div>
</div>
<script src="{STATICURL}js/makehtml.js" type="text/javascript"></script>
<script type="text/javascript">
<!--{if !empty($_G['cookie']['clearUserdata']) && $_G['cookie']['clearUserdata'] == 'home'}-->
	saveUserdata('home', '')
<!--{/if}-->
make_html('portal.php?mod=view&aid={$aid}', $('makehtml_'));
</script>
<!--{else}-->

<div class="pt-cms pt-cms--editor">
	<div class="pt-cms__layout" id="pt_cms_layout">
		<aside class="pt-cms__side">
			<!--{subtemplate portal/portalcp_nav}-->
		</aside>

		<main class="pt-cms__main">
			<div class="pt-cms__head">
				<div>
					<h1 class="pt-cms__title"><!--{if !empty($aid)}-->{lang article_edit}<!--{else}-->{lang article_publish}<!--{/if}--></h1>
					<p class="pt-cms__sub">
						<!--{if !empty($aid)}-->
							{lang article_id}: $aid<!--{if $article['dateline']}--> · $article[dateline]<!--{/if}-->
						<!--{else}-->
							{lang pt_134}
						<!--{/if}-->
					</p>
				</div>
				<div class="pt-cms__actions">
					<!--{if !empty($aid)}-->
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="portal.php?mod=view&aid=$aid" target="_blank">{lang view_article}</a>
					<!--{/if}-->
					<!--{if $admincp2 || $admincp3 || $_G['group']['allowmanagearticle'] || $_G['group']['allowpostarticle']}-->
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="portal.php?mod=portalcp&ac=category">{lang article_manage}</a>
					<!--{/if}-->
					<button type="button" class="pt-btn pt-btn--sm" id="pt_focus_toggle">{lang pt_135}</button>
				</div>
			</div>

			<script type="text/javascript" src="{$_G[setting][jspath]}calendar.js?{VERHASH}"></script>

			<form method="post" autocomplete="off" id="articleform" action="portal.php?mod=portalcp&ac=article{if $_GET[modarticlekey]}&modarticlekey=$_GET[modarticlekey]{/if}" enctype="multipart/form-data">
				<!--{hook/portalcp_top}-->

				<div class="pt-editor" id="pt_editor">
					<div class="pt-editor__main">
						<div class="pt-editor__head">
							<input type="text" name="title" id="title" class="pt-editor__title" placeholder="{lang article_title}…" value="{$article[title] or ''}" />
						</div>

						<div class="pt-editor__toolbar">
							<input type="button" id="color_style" class="pt-editor__tool" title="{lang select_color}" fwin="eleStyle" onclick="change_title_color(this.id);" style="background-color:{$stylecheck[0] or '#000'};color:transparent;font-size:0" />
							<input type="hidden" id="highlight_style_0" name="highlight_style[0]" value="{$stylecheck[0] or ''}" />
							<input type="hidden" id="highlight_style_1" name="highlight_style[1]" value="{$stylecheck[1] or ''}" />
							<input type="hidden" id="highlight_style_2" name="highlight_style[2]" value="{$stylecheck[2] or ''}" />
							<input type="hidden" id="highlight_style_3" name="highlight_style[3]" value="{$stylecheck[3] or ''}" />
							<a href="javascript:;" id="highlight_op_1" onclick="switchhl(this, 1)" class="pt-editor__tool{if !empty($stylecheck[1])} cnt{/if}" style="font-weight:700" title="{lang e_bold}">B</a>
							<a href="javascript:;" id="highlight_op_2" onclick="switchhl(this, 2)" class="pt-editor__tool{if !empty($stylecheck[2])} cnt{/if}" style="font-style:italic" title="{lang e_italic}">I</a>
							<a href="javascript:;" id="highlight_op_3" onclick="switchhl(this, 3)" class="pt-editor__tool{if !empty($stylecheck[3])} cnt{/if}" style="text-decoration:underline" title="{lang e_underline}">U</a>
							<span class="pt-editor__sep"></span>
							<span class="pt-editor__toolbar-label"><span id="pt_wordcount">0</span> {lang pt_136}</span>
						</div>

						<div class="pt-editor__meta">
							<div class="pt-field">
								<span class="pt-field__label"><i>*</i>{lang article_category}</span>
								<!--{if $_G['cache']['portalcategory'] && $categoryselect}-->
								<div class="ftid">$categoryselect</div>
								<script type="text/javascript">simulateSelect('catid', 158);</script>
								<!--{/if}-->
							</div>
							<div class="pt-field">
								<span class="pt-field__label">{lang article_author}</span>
								<input type="text" name="author" class="px" value="{$article[author] or ''}" />
							</div>
							<div class="pt-field">
								<span class="pt-field__label">{lang article_dateline}</span>
								<input type="text" name="dateline" class="px" value="{$article[dateline] or ''}" onclick="showcalendar(event, this, true)" />
							</div>
							<!--{if !empty($category[$catid]['allowcomment'])}-->
							<div class="pt-field">
								<span class="pt-field__label">{lang article_comment_setup}</span>
								<label class="lb" for="ck_allowcomment"><input type="checkbox" name="forbidcomment" id="ck_allowcomment" class="pc" value="1"{if isset($article['allowcomment']) && empty($article['allowcomment'])}checked="checked"{/if} />{lang article_forbidcomment_description}</label>
							</div>
							<!--{/if}-->
						</div>

						<div id="htmlname_" class="pt-editor__block"{if !$htmlstatus} style="display: none"{/if}>
							<div class="pt-field" style="margin:0">
								<span class="pt-field__label">HTML{lang filename}</span>
								<div class="pt-field__row">
									<input type="text" name="htmlname" id="htmlname" class="px" value="{$article[htmlname] or ''}" onblur="check_htmlname_exists(this)" />
									<span style="flex:0 0 auto;line-height:34px;color:#78828f;font-size:12px">.{$_G['setting']['makehtml']['extendname']}</span>
								</div>
								<strong id="checkhtmlnamemsg"></strong>
								<input type="hidden" name="oldhtmlname" id="oldhtmlname" value="{$article[htmlname] or ''}" />
							</div>
						</div>

						<div id="pagetitle_" class="pt-editor__block"{if empty($article['contents']) || $article['contents'] < 2} style="display: none"{/if}>
							<div class="pt-field" style="margin:0">
								<span class="pt-field__label">{lang page_title}</span>
								<input type="text" name="pagetitle" id="pagetitle" class="px" value="{$article_content[title] or ''}" />
							</div>
						</div>

						<div class="pt-editor__canvas">
							<!--{if !empty($_G['setting']['pluginhooks']['portalcp_article_editor_body'])}-->
								<!--{hook/portalcp_article_editor_body}-->
							<!--{else}-->
								<!--{subtemplate portal/portalcp_article_editor_body}-->
							<!--{/if}-->
						</div>

						<!--{hook/portalcp_middle}-->

						<div class="pt-editor__block">
							<div class="pt-editor__block-h">
								<span>{lang pt_137}</span>
								<span class="pt-editor__block-hint"><span id="pt_summary_count">0</span> {lang pt_138}</span>
							</div>
							<textarea name="summary" id="pt_summary" cols="80" class="pt px pt-editor__textarea" style="width:100%;height:82px">{$article[summary] or ''}</textarea>
						</div>

						<!--{if $_G['group']['allowposttag']}-->
						<div class="pt-editor__block">
							<div class="pt-editor__block-h">
								<span>{lang pt_139}</span>
								<a href="javascript:;" id="choosetag" class="pt-editor__block-link" onclick="showWindow(this.id, 'misc.php?mod=tag&op=add', 'get', 0)">{lang pt_140}</a>
							</div>
							<input type="text" class="px" style="width:100%" id="tags" name="tags" value="{$article[tags] or ''}" onblur="extraCheck(4)" placeholder="{lang pt_141}" />
							<p class="pt-field__hint">{lang posttag_comment}</p>
							<!--{eval $recent_use_tag = recent_use_tag('articleid');}-->
							<!--{if $recent_use_tag}-->
							<div class="pt-tagchips">
								<span class="pt-tagchips__label">{lang pt_142}</span>
								<!--{loop $recent_use_tag $var}-->
								<a href="javascript:;" class="pt-tagchip" onclick="$('tags').value == '' ? $('tags').value += '$var' : $('tags').value += ',$var';extraCheck(4);doane();">$var</a>
								<!--{/loop}-->
							</div>
							<!--{/if}-->
						</div>
						<!--{/if}-->

						<!--{if empty($article['aid'])}-->
						<div class="pt-editor__block">
							<div class="pt-editor__block-h">
								<span>{lang pt_143}</span>
								<span class="pt-editor__block-hint">{lang pt_144}</span>
							</div>
							<div class="pt-editor__grab">
								<div class="ftid">
									<select name="from_idtype" id="from_idtype" class="ps" change="$('ele_getauthorall').style.display=($('from_idtype').value=='tid' ? '' : 'none');">
										<option value="tid"$idtypes[tid]>{lang pt_145}</option>
										<option value="blogid"$idtypes[blogid]>{lang pt_146}</option>
									</select>
								</div>
								<input type="text" name="from_id" id="from_id" value="$_GET[from_id]" class="px" placeholder="{lang pt_147}" />
								<button type="button" name="from_button" class="pt-btn pt-btn--sm" onclick="return from_get();">{lang pt_148}</button>
							</div>
							<script type="text/javascript">simulateSelect('from_idtype', 118);</script>
							<!--{if $_GET['from_idtype'] == 'tid'}-->
							<span id="ele_getauthorall">
								<label for="getauthorall" class="pt-check"><input type="checkbox" name="getauthorall" id="getauthorall" value="1" class="pc" {if $_GET['getauthorall']}checked="checked"{/if}/>{lang article_getauthorall}</label>
							</span>
							<!--{/if}-->
							<input type="hidden" name="id" value="$_GET[from_id]" />
							<input type="hidden" name="idtype" value="$_GET[from_idtype]" />
						</div>
						<!--{/if}-->

						<div class="pt-editor__block">
							<div class="pt-editor__block-h">
								<span>{lang pt_149}</span>
								<a id="related_article" href="portal.php?mod=portalcp&ac=related&aid=$aid" class="pt-editor__block-link" onclick="showWindow(this.id, this.href+'&catid='+$('catid').value, 'get', 0);return false;">{lang pt_150}</a>
							</div>
							<ul id="raid_div" class="pt-picked-list" style="margin:0;padding:0;list-style:none">
								<!--{if $article[related]}-->
									<!--{loop $article[related] $raid $rtitle}-->
										<li id="raid_li_$raid"><input type="hidden" name="raids[]" value="$raid" size="5">[ $raid ] <a href="portal.php?mod=view&aid=$raid" target="_blank">$rtitle</a> <a href="javascript:;" onclick="raid_delete($raid);">{lang delete}</a></li>
									<!--{/loop}-->
								<!--{/if}-->
							</ul>
							<p class="pt-picked-empty" id="pt_raid_empty">{lang pt_151}</p>
						</div>

						<!--{hook/portalcp_bottom}-->

						<!--{if $secqaacheck || $seccodecheck}-->
							<!--{block sectpl}--><sec> <span id="sec<hash>" onclick="showMenu(this.id)"><sec></span><div id="sec<hash>_menu" class="p_pop p_opt" style="display:none"><sec></div><!--{/block}-->
							<div class="pt-editor__block"><!--{subtemplate common/seccheck}--></div>
						<!--{/if}-->

						<div class="pt-editor__block pt-editor__block--subtle">
							<div class="pt-editor__block-h">
								<span>{lang pt_152}</span>
								<span class="pt-editor__block-hint">{lang pt_153}</span>
							</div>
							<div class="pt-editor__grid">
								<div class="pt-field">
									<span class="pt-field__label">{lang pt_154}</span>
									<div class="pt-field__row">
										<input type="text" id="from" name="from" class="px" value="{$article[from] or ''}" placeholder="{lang pt_155}" />
										<!--{if $from_cookie}-->
										<select name="from_cookie" id="from_cookie" class="ps" onchange="$('from').value=this.value;">
											<option value="" selected>{lang choose_please}</option>
											<!--{loop $from_cookie $var}-->
											<option value="$var">$var</option>
											<!--{/loop}-->
										</select>
										<!--{/if}-->
									</div>
								</div>
								<div class="pt-field">
									<span class="pt-field__label">{lang pt_156}</span>
									<input type="text" name="fromurl" class="px" value="{$article[fromurl] or ''}" placeholder="https://" />
								</div>
								<div class="pt-field">
									<span class="pt-field__label">{lang pt_157}</span>
									<input type="text" class="px" name="url" value="{$article[url] or ''}" placeholder="https://" />
								</div>
								<input type="hidden" id="conver" name="conver" value="" />
							</div>
						</div>

						<!--{hook/portalcp_extend}-->
					</div>

					<div class="pt-editor__foot">
							<label id="innernavele"{if empty($article['contents']) || $article['contents'] < 2} style="display: none"{/if} for="ck_showinnernav" class="lb pt-publish__check"><input type="checkbox" name="showinnernav" id="ck_showinnernav" class="pc" value="1"{if !empty($article['showinnernav'])}checked="checked"{/if} />{lang article_show_inner_navigation}</label>
							<button type="button" id="issuance" class="pt-btn" name="articlebutton" onclick="validate(this);"><strong><!--{if !empty($aid)}-->{lang pt_158}<!--{else}-->{lang pt_159}<!--{/if}--></strong></button>
						</div>
					</div>

				<input type="hidden" id="aid" name="aid" value="{$article[aid] or ''}" />
				<input type="hidden" name="cid" value="{$article_content[cid] or ''}" />
				<input type="hidden" id="attach_ids" name="attach_ids" value="0" />
				<input type="hidden" name="articlesubmit" value="true" />
				<input type="hidden" name="formhash" value="{FORMHASH}" />
			</form>
		</main>
	</div>
</div>

<iframe id="uploadframe" name="uploadframe" width="0" height="0" marginwidth="0" frameborder="0" src="about:blank"></iframe>
<script type="text/javascript">
function from_get() {
	var el = $('catid');
	var catid = el ? el.value : 0;
	window.location.href='portal.php?mod=portalcp&ac=article&from_idtype='+$('from_idtype').value+'&catid='+catid+'&from_id='+$('from_id').value+'&getauthorall='+($('getauthorall') ? ($('getauthorall').checked ? '1' : '') : '');
	return true;
}
function validate(obj) {
	var title = $('title');
	if(title) {
		var slen = dstrlen(title.value);
		if (slen < $_G['setting']['minsubjectsize'] || slen > $_G['setting']['maxsubjectsize']) {
			alert("{lang article_validate_title}");
			title.focus();
			return false;
		}
	}
	if(!check_catid()) {
		return false;
	}
	if(typeof edit_save != 'undefined') {
		edit_save();
	}
	window.onbeforeunload = null;
	obj.form.submit();
	return false;
}
function check_catid(){
	var catObj = $("catid");
	if(catObj) {
		if (catObj.value < 1) {
			alert("{lang article_validate_category}");
			catObj.focus();
			return false;
		}
	}
	return true;
}
function raid_add() {
	var raid = $('raid').value;
	if($('raid_li_'+raid)) {
		alert('{lang article_validate_has_added}');
		return false;
	}
	var url = 'portal.php?mod=portalcp&ac=article&op=related&inajax=1&aid={$article[aid]}&raid='+raid;
	var x = new Ajax();
	x.get(url, function(s){
		s = trim(s);
		if(s) {
			$('raid_div').innerHTML += s;
		} else {
			alert('{lang article_validate_noexist}');
			return false;
		}
	});
}
function raid_delete(aid) {
	var node = $('raid_li_'+aid);
	var p;
	if(p = node.parentNode) {
		p.removeChild(node);
	}
}
function switchhl(obj, v) {
	if(parseInt($('highlight_style_' + v).value)) {
		$('highlight_style_' + v).value = 0;
		obj.className = obj.className.replace(/ cnt/, '');
	} else {
		$('highlight_style_' + v).value = 1;
		obj.className += ' cnt';
	}
}
function change_title_color(hlid) {
	var showid = hlid;
	if(!$(showid + '_menu')) {
		var str = '';
		var coloroptions = {'0' : '#000', '1' : '#EE1B2E', '2' : '#EE5023', '3' : '#996600', '4' : '#3C9D40', '5' : '#2897C5', '6' : '#2B65B7', '7' : '#8F2A90', '8' : '#EC1282'};
		var menu = document.createElement('div');
		menu.id = showid + '_menu';
		menu.className = 'cmen';
		menu.style.display = 'none';
		for(var i in coloroptions) {
			str += '<a href="javascript:;" onclick="$(\'highlight_style_0\').value=\'' + coloroptions[i] + '\';$(\'' + showid + '\').style.backgroundColor=\'' + coloroptions[i] + '\';hideMenu(\'' + menu.id + '\')" style="background:' + coloroptions[i] + ';color:' + coloroptions[i] + ';">' + coloroptions[i] + '</a>';
		}
		menu.innerHTML = str;
		$('append_parent').appendChild(menu);
	}
	showMenu({'ctrlid':hlid + '_ctrl','evt':'click','showid':showid});
}
if($('title')) {
	$('title').focus();
}
function setConver(attach) {
	$('conver').value = attach;
}

function deleteAttach(attachid, url) {
	ajaxget(url);
	$('attach_list_' + attachid).style.display = 'none';
	if($('setconver' + attachid).checked) {
		$('conver').value = '';
	}
}
<!--{if !empty($article['conver'])}-->
setConver('$article[conver]');
<!--{/if}-->
function check_htmlname_exists(obj) {
	name = obj.value;
	var msg = $('checkhtmlnamemsg');
	if(name && $('oldhtmlname').value != name) {
		var catid = $('catid').value;
		var aid = $('aid').value;
		var x = new Ajax();
		x.getJSON('portal.php?mod=portalcp&ac=article&op=checkhtmlname&htmlname='+name+'&catid='+catid+'&aid='+aid, function(s){
			if(s['message'] == 'html_existed') {
				obj.focus();
				msg.style.color = 'red';
				msg.style.paddingLeft = '10px';
				msg.innerHTML = '{lang article_html_existed}';
				$('issuance').disabled = 'disabled';
			} else {
				msg.innerHTML = '';
				$('issuance').disabled = '';
			}
		});
	} else {
		msg.innerHTML = '';
		$('issuance').disabled = '';
	}
}
/* 发布页增强：设置面板折叠 + 编辑器样式注入 + 字数统计 */
(function() {
	var toggle = $('pt_focus_toggle'), layout = $('pt_cms_layout');
	if(toggle && layout) {
		toggle.onclick = function() {
			var on = layout.className.indexOf('pt-cms__layout--focus') === -1;
			layout.className = on ? 'pt-cms__layout pt-cms__layout--focus' : 'pt-cms__layout';
			toggle.innerHTML = on ? '{lang pt_160}' : '{lang pt_135}';
			return false;
		};
	}

	/* 摘要字数 */
	var sum = $('pt_summary'), sumCount = $('pt_summary_count');
	if(sum && sumCount) {
		var sumUpd = function() {
			sumCount.innerHTML = (sum.value || '').replace(/\s+/g, '').length;
		};
		sum.addEventListener('input', sumUpd);
		sum.addEventListener('keyup', sumUpd);
		sumUpd();
	}

	/* 相关文章空态 */
	var raidDiv = $('raid_div'), raidEmpty = $('pt_raid_empty');
	if(raidDiv && raidEmpty) {
		var raidSync = function() {
			raidEmpty.style.display = raidDiv.getElementsByTagName('li').length ? 'none' : '';
		};
		raidSync();
		if(window.MutationObserver) {
			new MutationObserver(raidSync).observe(raidDiv, {childList: true});
		}
	}

	var frame = $('uchome-ifrHtmlEditor'), count = $('pt_wordcount');
	if(!frame) return;

	/* 编辑器外壳：工具栏、下拉菜单、源码模式 */
	var shellCss = 'body{margin:0;background:#fff;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft Yahei",sans-serif}'
		+ '.edTb{background:#fff !important;border-bottom:1px solid #e4e8ee}'
		+ '.icons a{border:1px solid transparent !important;border-radius:5px;opacity:.82}'
		+ '.icons a:hover{background-color:#f2f4f7 !important;border-color:#e4e8ee !important;opacity:1}'
		+ '.sepline{opacity:.45}'
		+ '.eMenu{background:#fff;border:1px solid #e4e8ee;border-radius:10px;box-shadow:0 18px 40px -24px rgba(22,34,48,.6);padding:6px}'
		+ '.eMenu a{border-radius:6px}'
		+ '.eMenu a:hover{background:#f7f8fa}'
		+ '#divEditor{padding:0 !important;background:#fff}'
		+ '#sourceEditor{padding:14px 18px !important;border:0 !important;font-family:Consolas,Monaco,"Courier New",monospace !important;font-size:13px !important;line-height:1.8}';

	/* 正文排版：与前台文章保持一致 */
	var bodyCss = 'html,body{background:#fff}'
		+ 'body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Microsoft Yahei",sans-serif;font-size:16px;line-height:1.9;color:#2f3a47;padding:24px 34px !important;max-width:840px;margin:0 auto !important;word-break:break-word;-webkit-font-smoothing:antialiased}'
		+ 'p{margin:0 0 1.1em}'
		+ 'img{max-width:100%;height:auto;border-radius:8px}'
		+ 'a{color:#b3401f}'
		+ 'h1,h2,h3,h4{line-height:1.45;color:#1a2430;margin:1.5em 0 .6em;font-weight:600}'
		+ 'blockquote{margin:1.2em 0;padding:12px 16px;border-left:3px solid #b3401f;background:#fbf6f3;color:#5a4a41;border-radius:0 8px 8px 0}'
		+ 'pre{background:#1c2530;color:#e6edf5;padding:12px 14px;border-radius:8px;overflow:auto;font-size:13px;line-height:1.7}'
		+ 'table{width:100%;border-collapse:collapse}td,th{border:1px solid #e4e8ee;padding:7px 10px}th{background:#f7f8fa}'
		+ 'hr{border:0;border-top:1px solid #e4e8ee;margin:1.6em 0}'
		+ '@media (min-width:1400px){body{max-width:1080px;padding:32px 48px !important}}';

	var addStyle = function(doc, id, text) {
		if(!doc || !doc.body || doc.getElementById(id)) return;
		var s = doc.createElement('style');
		s.id = id;
		s.type = 'text/css';
		s.appendChild(doc.createTextNode(text));
		(doc.head || doc.getElementsByTagName('head')[0] || doc.body).appendChild(s);
	};

	var bindCount = function(doc) {
		if(!count || !doc || !doc.body || doc.body.getAttribute('data-ptcount')) return;
		doc.body.setAttribute('data-ptcount', '1');
		var upd = function() {
			var t = (doc.body.innerText || doc.body.textContent || '').replace(/\s+/g, '');
			count.innerHTML = t.length;
		};
		doc.body.addEventListener('input', upd);
		doc.body.addEventListener('keyup', upd);
		upd();
	};

	var inject = function() {
		try {
			var ed = frame.contentDocument || (frame.contentWindow && frame.contentWindow.document);
			if(!ed || !ed.body) return;
			addStyle(ed, 'pt_editor_shell', shellCss);
			var inner = ed.getElementById('HtmlEditor');
			if(inner) {
				var doc = inner.contentDocument || (inner.contentWindow && inner.contentWindow.document);
				if(doc && doc.body) {
					addStyle(doc, 'pt_editor_body', bodyCss);
					bindCount(doc);
				}
			}
		} catch(e) {}
	};

	var boot = function() {
		inject();
		setTimeout(inject, 200);
		setTimeout(inject, 700);
		setTimeout(inject, 1500);
	};
	if(frame.addEventListener) {
		frame.addEventListener('load', boot);
	}
	boot();
})();
</script>

<!--{/if}-->

<!--{template common/footer}-->
