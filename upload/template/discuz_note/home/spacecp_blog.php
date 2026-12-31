<?php exit('Access Denied');?>
<!--{template common/header}-->

<!--{if $_GET[op] == 'delete'}-->
<h3 class="flb">
	<em>{lang delete_blog}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');return false;" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
</h3>
<form method="post" autocomplete="off" action="home.php?mod=spacecp&ac=blog&op=delete&blogid=$blogid">
	<input type="hidden" name="referer" value="{echo dreferer()}" />
	<input type="hidden" name="deletesubmit" value="true" />
	<input type="hidden" name="formhash" value="{FORMHASH}" />
	<div class="c">{lang sure_delete_blog}?</div>
	<p class="o pns">
		<button type="submit" name="btnsubmit" value="true" class="pn pnc"><strong>{lang determine}</strong></button>
	</p>
</form>
<!--{elseif $_GET[op] == 'stick'}-->
<h3 class="flb">
	<em><!--{if $stickflag}-->{lang stick_blog}<!--{else}-->{lang cancel_stick_blog}<!--{/if}--></em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');return false;" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
</h3>
<form method="post" autocomplete="off" action="home.php?mod=spacecp&ac=blog&op=stick&blogid=$blogid">
	<input type="hidden" name="referer" value="{echo dreferer()}" />
	<input type="hidden" name="sticksubmit" value="true" />
	<input type="hidden" name="stickflag" value="$stickflag" />
	<input type="hidden" name="formhash" value="{FORMHASH}" />
	<div class="c"><!--{if $stickflag}-->{lang sure_stick_blog}<!--{else}-->{lang sure_cancel_stick_blog}<!--{/if}-->?</div>
	<p class="o pns">
		<button type="submit" name="btnsubmit" value="true" class="pn pnc"><strong>{lang determine}</strong></button>
	</p>
</form>

<!--{elseif $_GET[op] == 'addoption'}-->
	<h3 class="flb">
		<em>{lang create_category}</em>
		<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="blogCancelAddOption('$_GET[oid]');hideWindow('$_GET[handlekey]');return false;" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
	</h3>
	<div class="c">
		<p class="mtm mbm"><label for="newsort">{lang name}: <input type="text" name="newsort" id="newsort" class="px" size="30" /></label></p>
	</div>
	<p class="o pns">
		<button type="button" name="btnsubmit" value="true" class="pn pnc" onclick="if(blogAddOption('newsort', '$_GET[oid]'))hideWindow('$_GET[handlekey]');"><strong>{lang create}</strong></button>
	</p>
	<script type="text/javascript">
		$('newsort').focus();
	</script>

<!--{elseif $_GET[op] == 'edithot'}-->
<h3 class="flb">
	<em>{lang adjust_hot}</em>
	<!--{if $_G[inajax]}--><span><a href="javascript:;" onclick="hideWindow('$_GET[handlekey]');return false;" class="flbc" title="{lang close}">{lang close}</a></span><!--{/if}-->
</h3>
<form method="post" autocomplete="off" action="home.php?mod=spacecp&ac=blog&op=edithot&blogid=$blogid">
	<input type="hidden" name="referer" value="{echo dreferer()}" />
	<input type="hidden" name="hotsubmit" value="true" />
	<input type="hidden" name="formhash" value="{FORMHASH}" />
	<div class="c">
		{lang new_hot}:<input type="text" name="hot" value="$blog[hot]" size="10" class="px" />
	</div>
	<p class="o pns">
		<button type="submit" name="btnsubmit" value="true" class="pn pnc"><strong>{lang determine}</strong></button>
	</p>
</form>
<!--{else}-->
<!--{eval}
	$nb_editing = !empty($blog['blogid']);
	foreach(array('blogid', 'uid', 'subject', 'classid', 'password', 'target_names', 'hot', 'noreply', 'tag', 'catid') as $nb_k) {
		if(!isset($blog[$nb_k])) {
			$blog[$nb_k] = '';
		}
	}
	$nb_owner = !empty($space['username']) ? $space['username'] : $_G['username'];
	$nb_view_home = 'home.php?mod=space&uid=' . ($nb_editing ? $blog['uid'] : $_G['uid']);
{/eval}-->

<div class="nb-page nb-page--write">
	<div class="nb-shell">
		<form id="ttHtmlEditor" class="nb-write" method="post" autocomplete="off" action="home.php?mod=spacecp&ac=blog&blogid=$blog[blogid]{if $_GET[modblogkey]}&modblogkey=$_GET[modblogkey]{/if}" onsubmit="return validate(this);" enctype="multipart/form-data">
			<script type="text/javascript" src="{STATICURL}image/editor/editor_function.js?{VERHASH}"></script>

			<div class="nb-write__bar">
				<div class="nb-write__id">
					<a class="nb-write__back" href="$nb_view_home&do=blog&view=me" title="{lang nb_189}">
						<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.5 5.5 8 12l6.5 6.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</a>
					<div class="nb-write__idtext">
						<p class="nb-eyebrow">WRITING DESK</p>
						<h1 class="nb-write__title"><!--{if $nb_editing}-->{lang edit_blog}<!--{else}-->{lang memcp_blog}<!--{/if}--></h1>
					</div>
				</div>

				<div class="nb-write__act">
					<span class="nb-write__state" id="nb-write-state">{lang nb_190}</span>
					<a class="nb-write__link" href="$nb_view_home&do=blog&view=me">{lang nb_191}</a>
					<button type="submit" id="issuance" class="nb-btn">
						<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12.6 10 17.5 19 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<span>{lang save_publish}</span>
					</button>
				</div>
			</div>

			<!--{hook/spacecp_blog_top}-->

			<div class="nb-write__grid">
				<div class="nb-write__main">
					<div class="nb-titlefield">
						<input type="text" id="subject" name="subject" class="nb-titlefield__input" value="$blog[subject]" size="60" placeholder="{lang nb_192}" autocomplete="off" maxlength="80" />
						<span class="nb-titlefield__count"><em id="nb-subject-len">0</em>/80</span>
					</div>

					<div class="nb-write__byline">
						<span class="nb-avatar nb-avatar--xs"><!--{avatar($_G['uid'], 'small')}--></span>
						<span>$nb_owner</span>
						<span class="nb-meta-sep"></span>
						<span id="nb-write-words">{lang nb_193}</span>
						<span class="nb-meta-sep"></span>
						<span class="nb-write__hintline">{lang nb_194}</span>
					</div>

					<div class="nb-editor-wrap">
						<!--{if !empty($_G['setting']['pluginhooks']['spacecp_blog_editor_body'])}-->
							<!--{hook/spacecp_blog_editor_body}-->
						<!--{else}-->
							<!--{subtemplate home/spacecp_blog_editor_body}-->
						<!--{/if}-->
					</div>

					<!--{hook/spacecp_blog_middle}-->

					<div class="nb-write__foot">
						<span class="nb-write__foottip">{lang nb_195}</span>
						<a class="nb-link-more" href="$nb_view_home&do=blog&view=me">{lang nb_196}</a>
					</div>
				</div>

				<aside class="nb-write__side">
					<section class="nb-panel">
						<div class="nb-panel__head">
							<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_197}</span></h2>
							<span class="nb-write__state nb-write__state--mini" id="nb-side-state">{lang nb_198}</span>
						</div>
						<button type="submit" class="nb-btn nb-btn--block">
							<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12.6 10 17.5 19 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
							<span>{lang save_publish}</span>
						</button>
						<p class="nb-write__note"><!--{if $nb_editing}-->{lang nb_199}<!--{else}-->{lang nb_200}<!--{/if}--></p>
					</section>

					<section class="nb-panel">
						<div class="nb-panel__head">
							<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_201}</span></h2>
						</div>

						<!--{if $_G['setting']['blogcategorystat'] && $categoryselect}-->
						<div class="nb-field">
							<label class="nb-field__label" for="catid">{lang site_categories}</label>
							<div class="nb-field__ctrl">$categoryselect</div>
							<p class="nb-field__hint">{lang select_site_blog_categories}</p>
						</div>
						<!--{/if}-->

						<div class="nb-field">
							<label class="nb-field__label" for="classid">{lang personal_category}</label>
							<div class="nb-field__ctrl">
								<select name="classid" id="classid" onchange="addSort(this)">
									<option value="0">{lang nb_202}</option>
									<!--{loop $classarr $value}-->
									<!--{if $value['classid'] == $blog['classid']}-->
									<option value="$value[classid]" selected>$value[classname]</option>
									<!--{else}-->
									<option value="$value[classid]">$value[classname]</option>
									<!--{/if}-->
									<!--{/loop}-->
									<!--{if !$blog['uid'] || $blog['uid']==$_G['uid']}--><option value="addoption">+ {lang create_new_categories}</option><!--{/if}-->
								</select>
							</div>
						</div>

						<div class="nb-field">
							<label class="nb-field__label" for="tags">{lang label}</label>
							<div class="nb-field__ctrl nb-field__ctrl--row">
								<input type="text" id="tags" name="tags" value="{$blog[tag] or ''}" placeholder="{lang nb_203}" />
								<a href="javascript:;" id="choosetag" class="nb-field__btn" onclick="showWindow(this.id, 'misc.php?mod=tag&op=add', 'get', 0)">{lang choosetag}</a>
							</div>
						</div>
					</section>

					<section class="nb-panel">
						<div class="nb-panel__head">
							<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_204}</span></h2>
						</div>

						<div class="nb-field">
							<label class="nb-field__label" for="nb-friend">{lang privacy_settings}</label>
							<div class="nb-field__ctrl">
								<select name="friend" id="nb-friend" onchange="passwordShow(this.value);">
									<option value="0"$friendarr[0]>{lang friendname_0}</option>
									<option value="1"$friendarr[1]>{lang friendname_1}</option>
									<option value="2"$friendarr[2]>{lang friendname_2}</option>
									<option value="3"$friendarr[3]>{lang friendname_3}</option>
									<option value="4"$friendarr[4]>{lang friendname_4}</option>
								</select>
							</div>
						</div>

						<div class="nb-field nb-field--check">
							<label class="nb-check"><input type="checkbox" name="noreply" value="1" class="pc"{if $blog[noreply]} checked="checked"{/if}> <span>{lang comments_not_allowed}</span></label>
						</div>

						<div class="nb-field" id="span_password" style="$passwordstyle">
							<label class="nb-field__label" for="nb-password">{lang password}</label>
							<div class="nb-field__ctrl">
								<input type="text" id="nb-password" name="password" value="$blog[password]" size="10" onkeyup="value=value.replace(/[^\w\.\/]/ig,'')" placeholder="{lang nb_205}" autocomplete="off" />
							</div>
							<p class="nb-field__hint">{lang nb_206}</p>
						</div>

						<div id="tb_selectgroup" style="$selectgroupstyle">
							<div class="nb-field">
								<label class="nb-field__label" for="nb-selectgroup">{lang specified_friends}</label>
								<div class="nb-field__ctrl">
									<select name="selectgroup" id="nb-selectgroup" onchange="getgroup(this.value);">
										<option value="">{lang from_friends_group}</option>
										<!--{loop $groups $key $value}-->
										<option value="$key">$value</option>
										<!--{/loop}-->
									</select>
								</div>
								<p class="nb-field__hint">{lang choices_following_friends_list}</p>
							</div>
							<div class="nb-field">
								<label class="nb-field__label" for="target_names">{lang nb_207}</label>
								<div class="nb-field__ctrl">
									<textarea name="target_names" id="target_names" rows="3" placeholder="{lang friend_name_space}">$blog[target_names]</textarea>
								</div>
								<p class="nb-field__hint">{lang friend_name_space}</p>
							</div>
						</div>
					</section>

					<!--{if checkperm('manageblog') || helper_access::check_module('feed')}-->
					<section class="nb-panel">
						<div class="nb-panel__head">
							<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_208}</span></h2>
						</div>

						<!--{if checkperm('manageblog')}-->
						<div class="nb-field">
							<label class="nb-field__label" for="hot">{lang hot}</label>
							<div class="nb-field__ctrl">
								<input type="text" id="hot" name="hot" value="$blog[hot]" size="5" />
							</div>
							<p class="nb-field__hint">{lang nb_209}</p>
						</div>
						<!--{/if}-->

						<!--{if helper_access::check_module('feed')}-->
						<div class="nb-field nb-field--check">
							<label class="nb-check" for="makefeed"><input type="checkbox" name="makefeed" id="makefeed" value="1" class="pc"{if ckprivacy('blog', 'feed')} checked="checked"{/if}> <span>{lang make_feed}</span></label>
							<p class="nb-field__hint"><a href="home.php?mod=spacecp&ac=privacy&op=feed" target="_blank">{lang change_default_settings}</a></p>
						</div>
						<!--{/if}-->
					</section>
					<!--{/if}-->

					<!--{if $secqaacheck || $seccodecheck}-->
					<section class="nb-panel">
						<div class="nb-panel__head">
							<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_210}</span></h2>
						</div>
						<!--{eval $sectpl = '<div class="nb-sec"><div class="nb-sec__q"><sec></div><div class="nb-sec__c"><sec><span class="nb-field__hint"><sec></span></div></div>';}-->
						<!--{subtemplate common/seccheck}-->
					</section>
					<!--{/if}-->
				</aside>
			</div>

			<input type="hidden" name="blogsubmit" value="true" />
			<input type="hidden" name="formhash" value="{FORMHASH}" />
		</form>

		<!--{hook/spacecp_blog_bottom}-->
	</div>
</div>

<script type="text/javascript">
	function nbWithSubject(form) {
		if(!form || !$('subject')) {
			return;
		}
		var base = form.getAttribute('action') || '';
		base = base.replace(/([&?])subject=[^&]*/g, '$1').replace(/[&?]$/, '');
		var subject = $('subject').value;
		form.setAttribute('action', base + (base.indexOf('?') > -1 ? '&' : '?') + 'subject=' + encodeURIComponent(subject));
	}

	function validate(obj) {
		<!--{if $_G['setting']['blogcategorystat'] && $_G['setting']['blogcategoryrequired']}-->
		var catObj = $('catid');
		if(catObj && catObj.value < 1) {
			alert("{lang select_system_cat}");
			catObj.focus();
			return false;
		}
		<!--{/if}-->
		var makefeed = $('makefeed');
		if(makefeed && makefeed.checked == false) {
			if(!confirm("{lang no_feed_notice}")) {
				return false;
			}
		}
		var subjectInput = $('subject');
		if(subjectInput && !subjectInput.value.replace(/\s/g, '')) {
			alert('{lang nb_211}');
			subjectInput.focus();
			return false;
		}
		try {
			edit_save();
		} catch (e) {}
		nbWithSubject(obj);
		if(typeof window.nbMarkSubmitting == 'function') {
			window.nbMarkSubmitting();
		}

		var codeInput = $('seccode');
		if(codeInput) {
			var code = codeInput.value;
			var x = new Ajax();
			x.get('home.php?mod=spacecp&ac=common&op=seccode&inajax=1&code=' + code, function(s){
				s = trim(s);
				if(s.indexOf('succeed') == -1) {
					alert(s);
					codeInput.focus();
				} else {
					obj.submit();
				}
			});
			return false;
		}
		return true;
	}

	if($('subject')) {
		$('subject').focus();
	}
</script>
<!--{/if}-->
<!--{template common/footer}-->
