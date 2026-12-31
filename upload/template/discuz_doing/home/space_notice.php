<?php exit('Access Denied');?>
<!--{eval $_G['home_tpl_titles'] = array('{lang remind}');}-->
<!--{template common/header}-->

<div class="lc-page">
	<div class="lc-shell">
		<nav class="lc-crumb" aria-label="{lang lc_184}">
			<a href="./">$_G[setting][bbname]</a>
			<span class="lc-crumb-sep">/</span>
			<a href="home.php?mod=space&do=notice">{lang remind}</a>
		</nav>

		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<div class="lc-notice-layout">
			<main class="lc-space-main">
				<section class="lc-board">
					<header class="lc-board-head">
						<div>
							<span class="lc-eyebrow">NOTIFICATIONS</span>
							<h1>{lang remind}</h1>
						</div>
						<a class="lc-link-more" href="home.php?mod=spacecp&ac=privacy&op=filter">{lang filter_settings}</a>
					</header>

					<!--{if $view != 'all'}-->
					<nav class="lc-board-tabs" aria-label="{lang lc_223}">
						<!--{if $_G['notice_structure'][$view] && ($view == 'mypost' || $view == 'interactive')}-->
							<!--{loop $_G['notice_structure'][$view] $subtype}-->
							<a $readtag[$subtype] href="home.php?mod=space&do=notice&view=$view&type=$subtype"><!--{eval echo lang('template', 'notice_'.$view.'_'.$subtype)}--><!--{if $_G['member']['newprompt_num'][$subtype]}--> ($_G['member']['newprompt_num'][$subtype])<!--{/if}--></a>
							<!--{/loop}-->
						<!--{else}-->
							<a class="is-active" href="home.php?mod=space&do=notice&view=$view"><!--{eval echo lang('template', 'notice_'.$view)}--></a>
						<!--{/if}-->
					</nav>
					<!--{/if}-->

					<div class="lc-board-body">
						<!--{if empty($list)}-->
						<div class="lc-space-empty">
							<h2><!--{if $new == 1}-->{lang no_new_notice}<!--{else}-->{lang no_notice}<!--{/if}--></h2>
							<p>
								<!--{if $new == 1}-->{lang lc_224}<a class="lc-link-more" href="home.php?mod=space&do=notice&isread=1">{lang view_old_notice}</a>
								<!--{else}-->{lang lc_225}<!--{/if}-->
							</p>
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
						<div class="lc-notices">
							<!--{loop $list $key $value}-->
							<article class="lc-notice-item" $value[rowid] notice="$value[id]" id="notice_$value[id]">
								<div class="lc-notice-avatar">
									<!--{if $value[authorid]}-->
									<a href="home.php?mod=space&uid=$value[authorid]"><!--{avatar($value['authorid'], 'small')}--></a>
									<!--{else}-->
									<img src="{IMGDIR}/systempm.png" alt="systempm" />
									<!--{/if}-->
								</div>
								<div class="lc-notice-main">
									<div class="lc-notice-body" style="$value[style]">$value[note]</div>
									<!--{if $value[from_num]}-->
									<p class="lc-notice-hint">{lang ignore_same_notice_message}</p>
									<!--{/if}-->
									<div class="lc-notice-meta">
										<span><!--{date($value['dateline'], 'u')}--></span>
										<a href="home.php?mod=spacecp&ac=common&op=ignore&authorid=$value[authorid]&type=$value[type]&handlekey=noticeignore" id="a_note_$value[id]" onclick="showWindow('noticeignore', this.href, 'get', 0);" title="{lang shield}">{lang shield}</a>
									</div>
								</div>
							</article>
							<!--{/loop}-->
						</div>

						<!--{if $space[notifications]}-->
						<p class="lc-notice-more"><a href="home.php?mod=space&do=notice&ignore=all">{lang ignore_same_notice_message}</a></p>
						<!--{/if}-->

						<!--{if $multi}--><div class="lc-pager">$multi</div><!--{/if}-->
						<!--{/if}-->
					</div>
				</section>
			</main>

			<aside class="lc-space-side">
				<!--[diy=diy2]--><div id="diy2" class="area"></div><!--[/diy]-->
				<!--{subtemplate home/space_prompt_nav}-->
			</aside>
		</div>

		<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
	</div>
</div>

<!--{template common/footer}-->
