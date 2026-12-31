<?php exit('Access Denied');?>
<!--{template common/header}-->

<!--{if $_GET[op] == 'delete'}-->
<div class="tip">
	<dt>{lang delete_blog}</dt>
	<dt>{lang sure_delete_blog}?</dt>
	<form method="post" autocomplete="off" action="home.php?mod=spacecp&ac=blog&op=delete&blogid=$blogid">
		<input type="hidden" name="referer" value="{echo dreferer()}" />
		<input type="hidden" name="deletesubmit" value="true" />
		<input type="hidden" name="formhash" value="{FORMHASH}" />
		<dd>
			<button type="submit" name="btnsubmit" value="true" class="formdialog button z"><strong>{lang determine}</strong></button>
			<a href="javascript:;" onclick="popup.close();return false;" class="button y" title="{lang close}">{lang close}</a>
		</dd>
	</form>
</div>
<!--{elseif $_GET[op] == 'stick'}-->
<div class="tip">
	<dt><!--{if $stickflag}-->{lang stick_blog}<!--{else}-->{lang cancel_stick_blog}<!--{/if}--></dt>
	<dt><!--{if $stickflag}-->{lang sure_stick_blog}<!--{else}-->{lang sure_cancel_stick_blog}<!--{/if}-->?</dt>
	<form method="post" autocomplete="off" action="home.php?mod=spacecp&ac=blog&op=stick&blogid=$blogid">
		<input type="hidden" name="referer" value="{echo dreferer()}" />
		<input type="hidden" name="sticksubmit" value="true" />
		<input type="hidden" name="stickflag" value="$stickflag" />
		<input type="hidden" name="formhash" value="{FORMHASH}" />
		<dd>
			<button type="submit" name="btnsubmit" value="true" class="formdialog button z"><strong>{lang determine}</strong></button>
			<a href="javascript:;" onclick="popup.close();return false;" class="button y" title="{lang close}">{lang close}</a>
		</dd>
	</form>
</div>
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
	$nb_view_home = 'home.php?mod=space&uid=' . ($nb_editing ? $blog['uid'] : $_G['uid']);
{/eval}-->

<form method="post" id="postform" class="nb-mwrite" autocomplete="off" action="home.php?mod=spacecp&ac=blog&blogid=$blog[blogid]{if $_GET[modblogkey]}&modblogkey=$_GET[modblogkey]{/if}" onsubmit="return nbValidate(this);" enctype="multipart/form-data" data-nb-write>
	<input type="hidden" name="formhash" id="formhash" value="{FORMHASH}" />
	<input type="hidden" name="plaintext" value="true" />
	<input type="hidden" name="blogsubmit" value="true" />

	<div class="nb-mwrite__bar">
		<a class="nb-mwrite__back" href="$nb_view_home&do=blog&view=me" aria-label="{lang nb_273}">
			<i class="dm-c-left" aria-hidden="true"></i>
		</a>
		<div class="nb-mwrite__idtext">
			<strong><!--{if $nb_editing}-->{lang edit_blog}<!--{else}-->{lang memcp_blog}<!--{/if}--></strong>
			<span id="nb-write-state">{lang nb_190}</span>
		</div>
		<button type="submit" class="nb-mwrite__pub">{lang save_publish}</button>
	</div>

	<!--{hook/spacecp_blog_top_mobile}-->

	<div class="nb-mwrite__body">
		<input type="text" class="nb-mwrite__title" id="subject" name="subject" value="$blog[subject]" placeholder="{lang nb_274}" autocomplete="off" maxlength="80" />
		<textarea class="nb-mwrite__text" id="message" name="message" placeholder="{lang nb_247}" autocomplete="off">$blog['message']</textarea>
		<div class="nb-mwrite__meta">
			<span id="nb-write-words">{lang nb_193}</span>
			<span>·</span>
			<span>{lang nb_275}</span>
		</div>
	</div>

	<!--{hook/spacecp_blog_middle_mobile}-->

	<div class="nb-mwrite__panel">
		<!--{if $_G['setting']['blogcategorystat'] && $categoryselect}-->
		<div class="nb-mwrite__field">
			<label class="nb-mwrite__label" for="catid">{lang site_categories}</label>
			<div class="nb-mwrite__ctrl">$categoryselect</div>
		</div>
		<!--{/if}-->

		<div class="nb-mwrite__field">
			<label class="nb-mwrite__label" for="classid">{lang personal_category}</label>
			<div class="nb-mwrite__ctrl">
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

		<div class="nb-mwrite__field">
			<label class="nb-mwrite__label" for="tags">{lang label}</label>
			<div class="nb-mwrite__ctrl">
				<input type="text" id="tags" name="tags" value="{$blog[tag] or ''}" placeholder="{lang nb_276}" />
			</div>
		</div>

		<!--{if !$blog['uid'] || $blog['uid'] == $_G['uid']}-->
		<div class="nb-mwrite__field">
			<label class="nb-mwrite__label" for="nb-friend">{lang privacy_settings}</label>
			<div class="nb-mwrite__ctrl">
				<select name="friend" id="nb-friend" onchange="nbPrivacy(this.value)">
					<option value="0"$friendarr[0]>{lang friendname_0}</option>
					<option value="1"$friendarr[1]>{lang friendname_1}</option>
					<option value="2"$friendarr[2]>{lang friendname_2}</option>
					<option value="3"$friendarr[3]>{lang friendname_3}</option>
					<option value="4"$friendarr[4]>{lang friendname_4}</option>
				</select>
			</div>
		</div>

		<div class="nb-mwrite__field" id="span_password" style="$passwordstyle">
			<label class="nb-mwrite__label" for="nb-password">{lang password}</label>
			<div class="nb-mwrite__ctrl">
				<input type="text" id="nb-password" name="password" value="$blog[password]" placeholder="{lang nb_205}" onkeyup="value=value.replace(/[^\w\.\/]/ig,'')" />
			</div>
		</div>

		<div id="tb_selectgroup" style="$selectgroupstyle">
			<div class="nb-mwrite__field">
				<label class="nb-mwrite__label" for="nb-selectgroup">{lang specified_friends}</label>
				<div class="nb-mwrite__ctrl">
					<select name="selectgroup" id="nb-selectgroup" onchange="nbGetGroup(this.value)">
						<option value="">{lang from_friends_group}</option>
						<!--{loop $groups $key $value}-->
						<option value="$key">$value</option>
						<!--{/loop}-->
					</select>
				</div>
			</div>
			<div class="nb-mwrite__field">
				<label class="nb-mwrite__label" for="target_names">{lang nb_207}</label>
				<div class="nb-mwrite__ctrl">
					<textarea id="target_names" name="target_names" rows="3" placeholder="{lang friend_name_space}">{$blog['target_names']}</textarea>
				</div>
			</div>
		</div>

		<div class="nb-mwrite__field nb-mwrite__field--check">
			<label class="nb-mcheck"><input type="checkbox" id="noreply" name="noreply" value="1"{if $blog[noreply]} checked="checked"{/if}> <span>{lang comments_not_allowed}</span></label>
		</div>
		<!--{/if}-->

		<!--{if checkperm('manageblog')}-->
		<div class="nb-mwrite__field">
			<label class="nb-mwrite__label" for="hot">{lang hot}</label>
			<div class="nb-mwrite__ctrl"><input type="text" id="hot" name="hot" value="$blog[hot]" /></div>
		</div>
		<!--{/if}-->

		<!--{if helper_access::check_module('feed')}-->
		<div class="nb-mwrite__field nb-mwrite__field--check">
			<label class="nb-mcheck"><input type="checkbox" id="makefeed" name="makefeed" value="1"{if ckprivacy('blog', 'feed')} checked="checked"{/if}> <span>{lang make_feed}</span></label>
		</div>
		<!--{/if}-->

		<!--{if $secqaacheck || $seccodecheck}-->
		<div class="nb-mwrite__field">
			<div class="nb-mwrite__label">{lang nb_210}</div>
			<!--{eval $sectpl = '<div class="nb-sec"><div class="nb-sec__q"><sec></div><div class="nb-sec__c"><sec><span class="nb-field__hint"><sec></span></div></div>';}-->
			<!--{template common/seccheck}-->
		</div>
		<!--{/if}-->
	</div>

	<div class="nb-mwrite__foot">
		<button type="submit" class="nb-btn nb-btn--block">{lang save_publish}</button>
		<p class="nb-mwrite__tip"><!--{if $nb_editing}-->{lang nb_277}<!--{else}-->{lang nb_200}<!--{/if}--></p>
	</div>
</form>

<div class="nb-mprompt" id="nb-class-prompt" aria-hidden="true">
	<div class="nb-mprompt__mask" data-nb-class-cancel></div>
	<div class="nb-mprompt__panel" role="dialog" aria-modal="true" aria-label="{lang nb_278}">
		<h3 class="nb-mprompt__title">{lang nb_278}</h3>
		<input type="text" class="nb-mprompt__input" id="newsort" maxlength="40" placeholder="{lang nb_279}" autocomplete="off" />
		<div class="nb-mprompt__act">
			<button type="button" class="nb-btn nb-btn--ghost nb-btn--sm" data-nb-class-cancel>{lang nb_191}</button>
			<button type="button" class="nb-btn nb-btn--sm" id="nb-class-ok">{lang nb_280}</button>
		</div>
	</div>
</div>

<script type="text/javascript">
	(function () {
		var form = document.getElementById('postform');
		var subject = document.getElementById('subject');
		var state = document.getElementById('nb-write-state');
		var words = document.getElementById('nb-write-words');
		var text = document.getElementById('message');
		var dirty = false;

		function setState(txt) {
			if (state) {
				state.textContent = txt;
			}
		}

		function markDirty() {
			if (!dirty) {
				dirty = true;
				setState('{lang nb_281}');
			}
		}

		function count() {
			if (!text) return;
			var v = text.value.replace(/\s/g, '');
			if (words) {
				words.textContent = v.length + '{lang nb_282}';
			}
		}

		if (subject) {
			subject.addEventListener('input', markDirty);
		}
		if (text) {
			text.addEventListener('input', function () {
				markDirty();
				count();
			});
			text.addEventListener('paste', function () {
				setTimeout(count, 30);
			});
			count();
		}

		window.nbMarkSubmitting = function () {
			dirty = false;
			setState('{lang nb_283}');
		};

		window.addEventListener('beforeunload', function (e) {
			if (dirty && (form && !form.dataset.submitting)) {
				e.preventDefault();
				e.returnValue = '';
			}
		});
		window.addEventListener('keydown', function (e) {
			if ((e.ctrlKey || e.metaKey) && e.key === 's' && form) {
				e.preventDefault();
				form.requestSubmit ? form.requestSubmit() : form.submit();
			}
		});

		/* 新建分类：移动端没有 showWindow，改为自绘弹层 */
		var classPrompt = document.getElementById('nb-class-prompt');
		var classInput = document.getElementById('newsort');
		var classSelect = document.getElementById('classid');

		function openClassPrompt() {
			if (!classPrompt) {
				return;
			}
			classPrompt.classList.add('is-open');
			classPrompt.setAttribute('aria-hidden', 'false');
			if (classInput) {
				classInput.value = '';
				setTimeout(function () {
					classInput.focus();
				}, 80);
			}
		}

		function closeClassPrompt(reset) {
			if (!classPrompt) {
				return;
			}
			classPrompt.classList.remove('is-open');
			classPrompt.setAttribute('aria-hidden', 'true');
			if (reset && classSelect) {
				classSelect.value = classSelect.options[0].value;
			}
		}

		window.addSort = function (obj) {
			if (obj && obj.value === 'addoption') {
				openClassPrompt();
			}
		};

		var classOk = document.getElementById('nb-class-ok');
		if (classOk) {
			classOk.addEventListener('click', function () {
				if (window.blogAddOption('newsort', 'classid')) {
					closeClassPrompt(false);
					markDirty();
				} else if (classInput) {
					classInput.focus();
				}
			});
		}

		if (classInput) {
			classInput.addEventListener('keydown', function (e) {
				if (e.key === 'Enter') {
					e.preventDefault();
					classOk && classOk.click();
				}
			});
		}

		var classCancels = document.querySelectorAll('[data-nb-class-cancel]');
		for (var cc = 0; cc < classCancels.length; cc++) {
			classCancels[cc].addEventListener('click', function () {
				closeClassPrompt(true);
			});
		}

		window.nbPrivacy = function (value) {
			var p = document.getElementById('span_password');
			var g = document.getElementById('tb_selectgroup');
			if (p) p.style.display = value == 4 ? '' : 'none';
			if (g) g.style.display = value == 2 ? '' : 'none';
		};

		window.nbGetGroup = function (gid) {
			if (!gid) return;
			var target = document.getElementById('target_names');
			if (!target) return;
			var xhr = new XMLHttpRequest();
			xhr.open('GET', 'home.php?mod=spacecp&ac=privacy&inajax=1&op=getgroup&gid=' + encodeURIComponent(gid), true);
			xhr.onreadystatechange = function () {
				if (xhr.readyState === 4 && xhr.status === 200 && xhr.responseText) {
					target.value = (target.value ? target.value.replace(/[,\s]+$/, '') + ',' : '') + xhr.responseText.replace(/[,\s]+$/, '');
					markDirty();
				}
			};
			xhr.send();
		};

		window.blogAddOption = function (sid, aid) {
			var src = document.getElementById(sid);
			var sel = document.getElementById(aid);
			var name = src ? src.value.replace(/^\s+|\s+$/g, '') : '';
			if (!name) {
				alert('{lang nb_284}');
				return false;
			}
			if (!sel) return false;
			var opt = document.createElement('option');
			opt.text = name;
			opt.value = 'new:' + name;
			sel.add(opt, sel.options[0]);
			sel.value = 'new:' + name;
			src.value = '';
			return true;
		};

		window.blogCancelAddOption = function (aid) {
			var sel = document.getElementById(aid);
			if (sel && sel.options.length) sel.value = sel.options[0].value;
		};

		window.nbValidate = function (obj) {
			var s = document.getElementById('subject');
			if (!s || !s.value.replace(/\s/g, '')) {
				alert('{lang nb_211}');
				s && s.focus();
				return false;
			}
			var t = document.getElementById('message');
			if (!t || !t.value.replace(/\s/g, '')) {
				alert('{lang nb_285}');
				t && t.focus();
				return false;
			}
			var makefeed = document.getElementById('makefeed');
			if (makefeed && !makefeed.checked) {
				if (!confirm('{lang no_feed_notice}')) return false;
			}
			var base = obj.getAttribute('action').replace(/([&?])subject=[^&]*/g, '$1').replace(/[&?]$/, '');
			obj.setAttribute('action', base + (base.indexOf('?') > -1 ? '&' : '?') + 'subject=' + encodeURIComponent(s.value));
			obj.dataset.submitting = '1';
			window.nbMarkSubmitting();
			return true;
		};
	})();
</script>
<!--{/if}-->

<!--{template common/footer}-->
