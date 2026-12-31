<?php exit('Access Denied');?>
<!--{eval $_G['home_tpl_titles'] = array('{lang remind}');}-->
<!--{template common/header}-->

<div class="header cl">
	<div class="mz"><a href="javascript:history.back();" aria-label="{lang lc_226}"><i class="dm-c-left"></i></a></div>
	<h2>{lang remind}</h2>
	<div class="my"><a href="home.php?mod=space&uid=$_G[uid]&do=profile&mycenter=1" aria-label="{lang memcp_profile}"><i class="dm-profile"></i></a></div>
</div>

<nav class="lc-msetnav" aria-label="{lang lc_239}">
	<!--{if !empty($_G['setting']['pmstatus'])}-->
	<a class="lc-msetnav-item" href="home.php?mod=space&do=pm">{lang mypm}<!--{if $newpmcount}--> <em>($newpmcount)</em><!--{/if}--></a>
	<!--{/if}-->
	<a class="lc-msetnav-item is-active" href="home.php?mod=space&do=notice">{lang remind}<!--{if $_G['member']['newprompt']}--> <em>($_G['member']['newprompt'])</em><!--{/if}--></a>
	<a class="lc-msetnav-item" href="home.php?mod=space&do=notice&isread=1">{lang lc_240}</a>
</nav>

<div class="lc-mnotice-page">
	<!--{if empty($list)}-->
	<div class="lc-mempty">
		<div class="lc-mempty-mark"><i class="dm-notice" aria-hidden="true"></i></div>
		<h3><!--{if $new == 1}-->{lang no_new_notice}<!--{else}-->{lang no_notice}<!--{/if}--></h3>
		<!--{if $new == 1}-->
		<p>{lang lc_224}</p>
		<a href="home.php?mod=space&do=notice&isread=1">{lang view_old_notice}</a>
		<!--{else}-->
		<p>{lang lc_225}</p>
		<!--{/if}-->
	</div>
	<!--{/if}-->

	<!--{if $list}-->
	<script type="text/javascript">
	function succeedhandle_noticeignore(url, msg, values) {
		var el = null;
		if(values && values.type == 'poke') {
			el = document.getElementById('pokeQuery_' + values.uid);
		} else if(values && values.type == 'friend') {
			el = document.getElementById('pendingFriend_' + values.uid);
		} else if(values && values.id) {
			el = document.getElementById('notice_' + values.id);
		}
		if(el && el.parentNode) {
			el.parentNode.removeChild(el);
		}
	}
	function errorhandle_pokeignore(msg, values) {
		succeedhandle_noticeignore(null, msg, {type: 'poke', uid: values['uid']});
	}
	</script>

	<div class="lc-mnotice-list" id="notice_ul">
		<!--{loop $list $key $value}-->
		<article class="lc-mnotice-item" $value[rowid] notice="$value[id]" id="notice_$value[id]">
			<div class="lc-mnotice-avatar">
				<!--{if $value[authorid]}-->
				<a href="home.php?mod=space&uid=$value[authorid]"><!--{avatar($value['authorid'], 'small')}--></a>
				<!--{else}-->
				<img src="{IMGDIR}/systempm.png" alt="systempm" />
				<!--{/if}-->
			</div>
			<div class="lc-mnotice-main">
				<div class="lc-mnotice-body" style="$value[style]">$value[note]</div>
				<!--{if $value[from_num]}-->
				<p class="lc-mnotice-hint">{lang ignore_same_notice_message}</p>
				<!--{/if}-->
				<div class="lc-mnotice-meta">
					<span><!--{date($value['dateline'], 'u')}--></span>
					<a class="dialog" href="home.php?mod=spacecp&ac=common&op=ignore&authorid=$value[authorid]&type=$value[type]&handlekey=noticeignore" id="a_note_$value[id]">{lang shield}</a>
				</div>
			</div>
		</article>
		<!--{/loop}-->
	</div>

	<!--{if $view!='userapp' && $space['notifications']}-->
	<a class="lc-mnotice-more" href="home.php?mod=space&do=notice&ignore=all">{lang ignore_same_notice_message}</a>
	<!--{/if}-->

	<!--{if $multi}--><div class="lc-pager">$multi</div><!--{/if}-->
	<!--{/if}-->
</div>

<!--{template common/footer}-->
