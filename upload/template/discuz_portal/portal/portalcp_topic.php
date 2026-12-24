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
					<h1 class="pt-cms__title"><!--{if $topic}-->{lang topic_edit}<!--{else}-->{lang topic_add}<!--{/if}--></h1>
					<p class="pt-cms__sub">专题用于聚合一组内容，可使用专题模板搭建独立页面</p>
				</div>
				<div class="pt-cms__actions">
					<!--{if !empty($topic['topicid'])}-->
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="portal.php?mod=topic&topicid=$topic[topicid]" target="_blank">{lang view_article}</a>
					<!--{/if}-->
					<a class="pt-btn pt-btn--ghost pt-btn--sm" href="portal.php">{lang portal}</a>
				</div>
			</div>

			<!--{if $op == 'add' || $op == 'edit'}-->
			<form id="topicform" name="topicform" method="post" autocomplete="off" enctype="multipart/form-data" action="portal.php?mod=portalcp&ac=topic&op=$op&topicid={$topic[topicid] or ''}">
				<div class="pt-editor">
					<div class="pt-editor__main">
						<div class="pt-editor__block">
							<div class="pt-field">
								<span class="pt-field__label"><i>*</i>{lang topic_submit}</span>
								<input type="text" name="title" value="{$topic[title] or ''}" class="px" placeholder="{lang topic_submit}" />
							</div>
							<div class="pt-field">
								<span class="pt-field__label"><i>*</i>{lang topic_static_name}</span>
								<input type="text" name="name" value="{$topic[name] or ''}" class="px" />
								<p class="pt-field__hint">{lang topic_static_name_comment}</p>
							</div>
							<div class="pt-field">
								<span class="pt-field__label">{lang topic_domain}</span>
								<!--{if !empty($_G['setting']['domain']['root']['topic'])}-->
								<div class="pt-field__row" style="align-items:center">
									<span style="flex:0 0 auto;color:#9aa4b1;font-size:12px">http://</span>
									<input type="text" name="domain" value="{$topic[domain] or ''}" class="px" />
									<span style="flex:0 0 auto;color:#9aa4b1;font-size:12px">.$_G['setting']['domain']['root']['topic']</span>
								</div>
								<!--{else}-->
								<input type="text" name="domain" value="" disabled="disabled" class="px" />
								<!--{/if}-->
								<p class="pt-field__hint">{lang topic_domain_comment}</p>
							</div>
						</div>

						<div class="pt-editor__block">
							<div class="pt-field">
								<span class="pt-field__label">{lang topic_description}</span>
								<textarea name="summary" rows="4" class="pt px" style="width:100%">{$topic[summary] or ''}</textarea>
								<p class="pt-field__hint">{lang topic_description_comment}</p>
							</div>
							<div class="pt-field">
								<span class="pt-field__label">{lang topic_keyword}</span>
								<textarea name="keyword" rows="3" class="pt px" style="width:100%">{$topic[keyword] or ''}</textarea>
								<p class="pt-field__hint">{lang topic_keyword_comment}</p>
							</div>
						</div>

						<div class="pt-editor__block">
							<div class="pt-field">
								<span class="pt-field__label">{lang topic_cover}</span>
								<p class="pt-field__hint" style="margin:0 0 8px">
									<label class="lb" style="display:inline-flex;margin-right:14px"><input type="radio" name="cover_tg" class="pr" checked="checked" onclick="document.getElementById('cover_tg_1').style.display='block';document.getElementById('cover_tg_2').style.display='none';" />{lang link_to_internet}</label>
									<label class="lb" style="display:inline-flex"><input type="radio" name="cover_tg" class="pr" onclick="document.getElementById('cover_tg_1').style.display='none';document.getElementById('cover_tg_2').style.display='block'" />{lang upload_from_local}</label>
								</p>
								<p id="cover_tg_1" style="margin:0 0 8px"><input type="text" name="cover" value="$coverpath" class="px" style="width:100%" placeholder="https://" /></p>
								<p id="cover_tg_2" style="display: none;margin:0 0 8px"><input type="file" name="cover" /></p>
								<!--{if !empty($topic[cover])}-->
								<p class="pt-field__hint" style="margin-top:10px">
									{lang topic_cover_current}:
									<a href="$topic[cover]" target="_blank"><img src="$topic[cover]" alt="{$topic[title] or ''}" style="width:120px;height:120px;object-fit:cover;border-radius:8px;display:block;margin:6px 0" /></a>
									<label style="display:inline-flex;align-items:center;gap:6px"><input type="checkbox" value="yes" name="deletecover" class="pc" />{lang delete}</label>
								</p>
								<!--{/if}-->
							</div>
						</div>
					</div>

					<aside class="pt-editor__side">
						<div class="pt-cms__card">
							<div class="pt-cms__card-h"><h3>{lang topic_allowcomment}</h3></div>
							<div class="pt-cms__card-b">
								<div class="pt-field">
									<label class="lb"><input type="radio" name="allowcomment" value="1" class="pr"{if !empty($topic[allowcomment])} checked="checked"{/if} />{lang yes}</label>
									<label class="lb"><input type="radio" name="allowcomment" value="0" class="pr"{if empty($topic[allowcomment])} checked="checked"{/if} />{lang no}</label>
								</div>
								<div class="pt-field">
									<span class="pt-field__label">{lang topic_opened}</span>
									<label class="lb"><input type="radio" name="closed" value="1" class="pr"{if empty($topic)}disabled="disabled"{elseif !$topic[closed]} checked="checked"{/if} />{lang yes}</label>
									<label class="lb"><input type="radio" name="closed" value="0" class="pr"{if empty($topic)}checked="checked" disabled="disabled"{elseif $topic[closed]} checked="checked" {/if} />{lang no}</label>
									<!--{if empty($topic)}--><p class="pt-field__hint">{lang topic_create_closed}</p><!--{/if}-->
								</div>
								<div class="pt-field">
									<span class="pt-field__label">{lang topic_additional}</span>
									<label for="useheader" class="lb"><input type="checkbox" id="useheader" name="useheader" class="pc"{if !empty($topic[useheader])} checked="checked"{/if} />{lang topic_navs}</label>
									<label for="usefooter" class="lb"><input type="checkbox" id="usefooter" name="usefooter" class="pc"{if !empty($topic[usefooter])} checked="checked"{/if} />{lang topic_page_bottom}</label>
								</div>
								<div class="pt-publish" style="margin-top:14px">
									<input type="hidden" name="editsubmit" value="true" />
									<input type="hidden" name="formhash" value="{FORMHASH}" />
									<button type="submit" name="editsubmit_btn" id="editsubmit_btn" value="true" class="pt-btn"><strong>{lang submit}</strong></button>
								</div>
							</div>
						</div>

						<div class="pt-cms__card">
							<div class="pt-cms__card-h"><h3>{lang tplname}</h3></div>
							<div class="pt-cms__card-b">
								<!--{eval $pritplhide = empty($topic['primaltplname']) ? '' : ' style="display:none;"';}-->
								<!--{eval $pritplshow = empty($topic['primaltplname']) ? ' style="display:none;"' : '';}-->
								<span id="pritplselect"$pritplhide><select name="primaltplname" style="width:100%">
									<!--{loop $tpls $k $v}-->
									<!--{eval $selected = isset($topic['primaltplname']) && $topic['primaltplname'] == $k ? ' selected' : '';}-->
									<option value="$k"$selected>$v</option>
									<!--{/loop}-->
								</select>
								<!--{loop $tpls $k $v}-->
								<input type="hidden" name="signs[{echo dsign($k)}]" value="1"/>
								<!--{/loop}-->
								<!--{eval $pritplophide = !empty($topic['primaltplname']) ? '' : ' style="display:none;"';}-->
								 <a href="javascript:;"$pritplophide onclick="$('pritplselect').style.display='none';$('pritplvalue').style.display='';" class="xi2" style="font-size:12px">{lang cancel}</a></span>
								<!--{eval $html = '<span id="pritplvalue"'.$pritplshow.'>'.getprimaltplname((isset($topic['primaltplname']) ? $topic['primaltplname'] : '').'.htm').' <a href="javascript:;" onclick="$(\'pritplselect\').style.display=\'\';$(\'pritplvalue\').style.display=\'none\';" class="xi2">{lang modify}</a></span>'}-->
								$html
								<p class="pt-field__hint">{lang topic_tplname_comment}</p>
							</div>
						</div>
					</aside>
				</div>
			</form>
			<!--{elseif $op == 'diy'}-->

			<div class="pt-cms__card">
				<div class="pt-cms__card-b">{lang topic_custom_start}</div>
			</div>

			<!--{/if}-->
		</main>
	</div>
</div>

<!--{template common/footer}-->
