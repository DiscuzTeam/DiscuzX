<?php exit('Access Denied');?>
<!--{eval $_G['home_tpl_titles'] = array('{lang remind}');}-->
<!--{template common/header}-->

<div class="nb-msub">
	<a class="nb-msub__back" href="javascript:history.back();" aria-label="返回"><i class="dm-c-left" aria-hidden="true"></i></a>
	<div class="nb-msub__t">
		<strong>{lang remind}</strong>
		<span>回复、提到与系统消息</span>
	</div>
	<a class="nb-msub__act" href="home.php?mod=space&uid=$_G[uid]&do=profile&mycenter=1" aria-label="{lang memcp_profile}"><i class="dm-profile" aria-hidden="true"></i></a>
</div>

<nav class="nb-mtabs" aria-label="消息分类">
	<!--{if !empty($_G['setting']['pmstatus'])}-->
	<a class="nb-mtabs__item" href="home.php?mod=space&do=pm">{lang mypm}<!--{if $newpmcount}--> <em>($newpmcount)</em><!--{/if}--></a>
	<!--{/if}-->
	<a class="nb-mtabs__item is-active" href="home.php?mod=space&do=notice">{lang my}{lang remind}<!--{if $_G['member']['newprompt']}--> <em>($_G['member']['newprompt'])</em><!--{/if}--></a>
	<a class="nb-mtabs__item nb-mtabs__more" href="home.php?mod=space&do=notice&isread=1">历史提醒</a>
</nav>

<!--{if empty($list)}-->
<div class="nb-mempty">
	<h4><!--{if $new == 1}-->{lang no_new_notice}<!--{else}-->{lang no_notice}<!--{/if}--></h4>
	<!--{if $new == 1}-->
	<p>所有新提醒都读完了。</p>
	<a class="nb-btn nb-btn--ghost nb-btn--sm" href="home.php?mod=space&do=notice&isread=1">{lang view_old_notice}</a>
	<!--{else}-->
	<p>等有人回复、提到你的时候，提醒会出现在这里。</p>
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

<div class="nb-mnotice" id="notice_ul">
	<!--{loop $list $key $value}-->
	<article class="nb-mnotice__item" $value[rowid] notice="$value[id]" id="notice_$value[id]">
		<div class="nb-mnotice__avatar">
			<!--{if $value[authorid]}-->
			<a href="home.php?mod=space&uid=$value[authorid]"><!--{avatar($value['authorid'], 'small')}--></a>
			<!--{else}-->
			<img src="{IMGDIR}/systempm.png" alt="systempm" />
			<!--{/if}-->
		</div>
		<div class="nb-mnotice__main">
			<div class="nb-mnotice__body" style="$value[style]">$value[note]</div>
			<!--{if $value[from_num]}-->
			<p class="nb-mnotice__hint">{lang ignore_same_notice_message}</p>
			<!--{/if}-->
			<div class="nb-mnotice__meta">
				<span><!--{date($value['dateline'], 'u')}--></span>
				<a class="dialog nb-mnotice__shield" href="home.php?mod=spacecp&ac=common&op=ignore&authorid=$value[authorid]&type=$value[type]&handlekey=noticeignore" id="a_note_$value[id]">{lang shield}</a>
			</div>
		</div>
	</article>
	<!--{/loop}-->
</div>

<!--{if $view!='userapp' && $space['notifications']}-->
<a class="nb-mnotice__more" href="home.php?mod=space&do=notice&ignore=all">{lang ignore_same_notice_message} <em>›</em></a>
<!--{/if}-->

<!--{if $multi}--><div class="nb-mpager">$multi</div><!--{/if}-->
<!--{/if}-->

<!--{template common/footer}-->
