<?php exit('Access Denied');?>
<!--{eval $_G['home_tpl_titles'] = array('{lang remind}');}-->
<!--{template common/header}-->

<div class="pt-mhead">
	<a class="pt-mhead__back" href="javascript:history.back();"><i class="pt-mhead__caret pt-mhead__caret--left"></i></a>
	<h2 class="pt-mhead__title">{lang remind}</h2>
	<a class="pt-mhead__home" href="home.php?mod=space&uid=$_G['uid']&do=profile&mycenter=1">{lang myprofile}</a>
</div>

<div class="pt-mtabs">
	<a href="home.php?mod=space&do=pm">{lang mypm}<!--{if $newpmcount}--><strong>($newpmcount)</strong><!--{/if}--></a>
	<a href="home.php?mod=space&do=notice" class="on">{lang my}{lang remind}<!--{if $_G['member']['newprompt']}--><strong>($_G['member']['newprompt'])</strong><!--{/if}--></a>
</div>

<!--{if empty($list)}-->
<div class="pt-mempty">
	<h4><!--{if $new == 1}-->{lang no_new_notice}<!--{else}-->{lang no_notice}<!--{/if}--></h4>
	<!--{if $new == 1}--><a class="pt-mbtn pt-mbtn--ghost" href="home.php?mod=space&do=notice&isread=1">{lang view_old_notice}</a><!--{/if}-->
</div>
<!--{/if}-->

<!--{if $list}-->
<div id="notice_ul" class="pt-mnotice{if $ptc['noticestyle'] == 2} pt-mnotice--compact{/if}">
	<!--{loop $list $key $value}-->
	<div class="pt-mnotice__item" $value['rowid'] notice="$value['id']">
		<div class="pt-mnotice__avatar">
			<!--{if $value['authorid']}-->
			<a href="home.php?mod=space&uid=$value['authorid']"><!--{avatar($value['authorid'],'small')}--></a>
			<!--{else}-->
			<img src="{IMGDIR}/systempm.png" alt="systempm" />
			<!--{/if}-->
		</div>
		<div class="pt-mnotice__info">
			<div class="pt-mnotice__meta">
				<span class="pt-mnotice__time"><!--{date($value['dateline'], 'u')}--></span>
				<a href="home.php?mod=spacecp&ac=common&op=ignore&authorid=$value['authorid']&type=$value['type']&handlekey=addfriendhk_{$value['authorid']}" id="a_note_$value['id']" class="dialog pt-mnotice__shield">{lang shield}</a>
			</div>
			<div class="pt-mnotice__body" style="$value['style']">$value['note']</div>
			<!--{if $value['from_num']}--><div class="pt-mnotice__from">{lang ignore_same_notice_message}</div><!--{/if}-->
		</div>
	</div>
	<!--{/loop}-->
</div>
<!--{if $view!='userapp' && $space['notifications']}-->
	<div class="pt-mnotice__ignore"><a href="home.php?mod=space&do=notice&ignore=all">{lang ignore_same_notice_message} <em>&rsaquo;</em></a></div>
<!--{/if}-->
<!--{if $multi}--><div class="pgs cl">$multi</div><!--{/if}-->
<!--{/if}-->

<!--{template common/footer}-->
