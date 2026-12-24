<?php exit('Access Denied');?>
<!--{eval $_G['home_tpl_titles'] = array('{lang remind}');}-->
<!--{template common/header}-->

<div class="pt-notice{if $ptc['noticestyle'] == 2} pt-notice--compact{/if}">
	<div class="wp">
		<nav class="pt-crumb">
			<a href="./">{lang homepage}</a><em>/</em>
			<a href="home.php?mod=space&uid=$_G[uid]&do=profile">{$_G['member'][username]}</a><em>/</em>
			<span>{lang remind}</span>
		</nav>

		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<div class="pt-notice__layout">
			<main class="pt-notice__main">
				<div class="pt-notice__head">
					<h1 class="pt-notice__title">{lang remind}</h1>
					<div class="pt-notice__actions">
						<a href="home.php?mod=space&do=pm" class="pt-btn pt-btn--ghost pt-btn--sm">{lang pm_center}<!--{if $newpmcount}--><em>($newpmcount)</em><!--{/if}--></a>
						<a href="home.php?mod=spacecp&ac=privacy&op=filter" target="_blank" class="pt-btn pt-btn--ghost pt-btn--sm">{lang filter_settings}</a>
					</div>
				</div>

				<!--{if $view != 'all'}-->
				<nav class="pt-notice__tabs">
					<!--{if $_G['notice_structure'][$view] && ($view == 'mypost' || $view == 'interactive')}-->
						<!--{loop $_G['notice_structure'][$view] $subtype}-->
						<a href="home.php?mod=space&do=notice&view=$view&type=$subtype"{if $readtag[$subtype]} class="on"{/if}><!--{eval echo lang('template', 'notice_'.$view.'_'.$subtype)}--><!--{if $_G['member']['newprompt_num'][$subtype]}--><em>$_G['member']['newprompt_num'][$subtype]</em><!--{/if}--></a>
						<!--{/loop}-->
					<!--{else}-->
						<a href="home.php?mod=space&do=notice&view=$view" class="on"><!--{eval echo lang('template', 'notice_'.$view)}--></a>
					<!--{/if}-->
				</nav>
				<!--{/if}-->

				<!--{if empty($list)}-->
				<div class="pt-empty">
					<h3><!--{if $new == 1}-->{lang no_new_notice}<!--{else}-->{lang no_notice}<!--{/if}--></h3>
					<!--{if $new == 1}--><p><a class="pt-btn pt-btn--ghost" href="home.php?mod=space&do=notice&isread=1">{lang view_old_notice}</a></p><!--{/if}-->
				</div>
				<!--{/if}-->

				<script type="text/javascript">
					function deleteQueryNotice(uid, type) {
						var dlObj = $(type + '_' + uid);
						if(dlObj != null) {
							var id = dlObj.getAttribute('notice');
							var x = new Ajax();
							x.get('home.php?mod=misc&ac=ajax&op=delnotice&inajax=1&id='+id, function(s){
								dlObj.parentNode.removeChild(dlObj);
							});
						}
					}
					function errorhandle_pokeignore(msg, values) {
						deleteQueryNotice(values['uid'], 'pokeQuery');
					}
					function succeedhandle_noticeignore(url,msg, values) {
						if(values['type'] == "poke") {
							deleteQueryNotice(values['uid'], 'pokeQuery');
						} else if(values['type'] == "friend" ) {
							deleteQueryNotice(values['uid'], 'pendingFriend');
						} else {
							deleteQueryNotice(values['id'], 'notice');
						}
					}
				</script>

				<!--{if $list}-->
				<div class="pt-notice__list">
					<!--{loop $list $key $value}-->
					<article class="pt-notice__item" $value[rowid] notice="$value[id]" id="notice_$value[id]">
						<div class="pt-notice__avatar">
							<!--{if $value[authorid]}-->
							<a href="home.php?mod=space&uid=$value[authorid]"><!--{avatar($value['authorid'], 'small')}--></a>
							<!--{else}-->
							<span class="pt-notice__system"><img src="{IMGDIR}/systempm.png" alt="systempm" /></span>
							<!--{/if}-->
						</div>
						<div class="pt-notice__body">
							<div class="pt-notice__meta">
								<span class="pt-notice__time"><!--{date($value['dateline'], 'u')}--></span>
								<a class="pt-notice__shield" href="home.php?mod=spacecp&ac=common&op=ignore&authorid=$value[authorid]&type=$value[type]&handlekey=noticeignore" id="a_note_$value[id]" onclick="showWindow('noticeignore', this.href, 'get', 0);" title="{lang shield}">{lang shield}</a>
							</div>
							<div class="pt-notice__text" style="$value[style]">$value[note]</div>
							<!--{if $value[from_num]}--><div class="pt-notice__extra">{lang ignore_same_notice_message}</div><!--{/if}-->
						</div>
					</article>
					<!--{/loop}-->
				</div>

				<!--{if $space[notifications]}-->
				<div class="pt-notice__ignoreall"><a href="home.php?mod=space&do=notice&ignore=all">{lang ignore_same_notice_message} <em>&rsaquo;</em></a></div>
				<!--{/if}-->

				<!--{if $multi}--><div class="pt-pager pgs cl">$multi</div><!--{/if}-->
				<!--{/if}-->
			</main>

			<aside class="pt-notice__side">
				<!--{subtemplate home/space_prompt_nav}-->
				<div class="drag">
					<!--[diy=diy2]--><div id="diy2" class="area"></div><!--[/diy]-->
				</div>
			</aside>
		</div>
	</div>

	<div class="wp mtn">
		<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
	</div>
</div>

<!--{template common/footer}-->
