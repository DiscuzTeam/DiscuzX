<?php exit('Access Denied');?>
<!--{template common/nb_cfg}-->
<!--{eval}
	$space_uid = $space['uid'];
	$blog_id = $blog['blogid'];
	$_G['home_tpl_titles'] = array($blog['subject'], '{lang blog}');
	$_G['home_tpl_spacemenus'][] = "<a href=\"home.php?mod=space&uid=$space_uid&do=$do&view=me\">{lang they_blog}</a>";
	$_G['home_tpl_spacemenus'][] = "<a href=\"home.php?mod=space&uid=$space_uid&do=blog&id=$blog_id\">{lang view_blog}</a>";
	$friendsname = array(1 => '{lang friendname_1}', 2 => '{lang friendname_2}', 3 => '{lang friendname_3}', 4 => '{lang friendname_4}');
	if(!empty($space['uid'])) {
		space_merge($space, 'field_home');
		space_merge($space, 'count');
	}
	$nb_author_name = !empty($space['spacename']) ? $space['spacename'] : $space['username'];
	$nb_author_bio = !empty($space['spacedescription']) ? $space['spacedescription'] : '';
	$nb_cat_name = !empty($blog['catname']) ? $blog['catname'] : '';
	$nb_class_name = !empty($classarr['classname']) ? $classarr['classname'] : '';
{/eval}-->

<!--{template common/header}-->

<div class="nb-m-page">
	<div class="nb-m-page__inner">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<div class="nb-m-crumb">
			<a class="nb-m-crumb__back" href="javascript:history.back();"><i class="dm-c-left" aria-hidden="true"></i>{lang nb_273}</a>
			<a href="home.php?mod=space&do=blog&view=all">{lang blog}</a>
			<!--{if $nb_cat_name}-->
			<span>/</span><a href="home.php?mod=space&do=blog&view=all&catid=$blog[catid]">$nb_cat_name</a>
			<!--{elseif $nb_class_name}-->
			<span>/</span><a href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$blog[classid]&view=me">$nb_class_name</a>
			<!--{/if}-->
		</div>

		<article class="nb-m-article" data-nb-article>
			<!--{if $nb_cat_name || $nb_class_name || $blog['status'] == 1}-->
			<div class="nb-m-article__chips">
				<!--{if $nb_cat_name}--><a class="nb-chip" href="home.php?mod=space&do=blog&view=all&catid=$blog[catid]">$nb_cat_name</a><!--{/if}-->
				<!--{if $nb_class_name}--><a class="nb-chip" href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$blog[classid]&view=me">$nb_class_name</a><!--{/if}-->
				<!--{if $blog['status'] == 1}--><span class="nb-flag nb-flag--muted">{lang pending}</span><!--{/if}-->
			</div>
			<!--{/if}-->

			<h1 class="nb-m-article__title">$blog[subject]</h1>

			<div class="nb-m-article__meta">
				<a class="nb-m-article__author" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">
					<span class="nb-avatar"><!--{avatar($space['uid'], 'small')}--></span>
					<span>$space[username]</span>
				</a>
				<span class="nb-dot">·</span>
				<span><!--{date($blog['dateline'])}--></span>
				<span class="nb-dot">·</span>
				<span><i class="dm-eye" aria-hidden="true"></i> $blog[viewnum]</span>
				<span class="nb-dot">·</span>
				<span><i class="dm-chat-s" aria-hidden="true"></i> <span id="comment_replynum">$blog[replynum]</span></span>
				<!--{if $blog[friend]}--><span class="nb-dot">·</span><span>{$friendsname[$blog[friend]]}</span><!--{/if}-->
			</div>

			<!--{hook/space_blog_title}-->

			<div id="blog_article" class="nb-prose<!--{if $nb_cfg['show_dropcap']}--> nb-prose--dropcap<!--{/if}-->">
				$blog[message]
			</div>

			<div class="nb-m-article__foot">
				<!--{if $blog[tag] && $nb_cfg['show_tags']}-->
				<div class="nb-tags">
					<!--{loop $blog[tag] $var}-->
					<a class="nb-chip" href="misc.php?mod=tag&id=$var[0]" target="_blank">$var[1]</a>
					<!--{/loop}-->
				</div>
				<!--{/if}-->

				<!--{if $nb_cfg['show_actions']}-->
				<div class="nb-m-actions">
					<!--{if helper_access::check_module('favorite')}-->
					<a class="nb-action dialog" href="home.php?mod=spacecp&ac=favorite&type=blog&id=$blog[blogid]&spaceuid=$blog[uid]&handlekey=favoritebloghk_{$blog[blogid]}" id="a_favorite">{lang favorite}</a>
					<!--{/if}-->
					<!--{if helper_access::check_module('doing')}-->
					<a class="nb-action dialog" href="home.php?mod=spacecp&ac=doing&type=blog&id=$blog[blogid]&handlekey=sharebloghk_{$blog[blogid]}" id="a_share">{lang share}</a>
					<!--{/if}-->
					<!--{if helper_access::check_module('friend')}-->
					<a class="nb-action dialog" href="misc.php?mod=invite&action=blog&id=$blog[blogid]" id="a_invite">{lang invite}</a>
					<!--{/if}-->
					<!--{if $_G[uid] == $blog[uid] || checkperm('manageblog')}-->
					<a class="nb-action" href="home.php?mod=spacecp&ac=blog&blogid=$blog[blogid]&op=edit">{lang edit}</a>
					<a class="nb-action dialog" href="home.php?mod=spacecp&ac=blog&blogid=$blog[blogid]&op=delete&handlekey=delbloghk_{$blog[blogid]}" id="blog_delete_$blog[blogid]">{lang delete}</a>
					<!--{/if}-->
					<a class="nb-action nb-action--quiet" href="javascript:;" onclick="showWindow('miscreport$blog[blogid]', 'misc.php?mod=report&rtype=blog&uid=$blog[uid]&rid=$blog[blogid]', 'get', -1);return false;">{lang report}</a>
				</div>
				<!--{/if}-->
			</div>
		</article>

		<!--{if $nb_cfg['show_author_card']}-->
		<section class="nb-m-author">
			<a class="nb-avatar" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me"><!--{avatar($space['uid'], 'middle')}--></a>
			<div>
				<h2 class="nb-m-author__name"><a href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">$nb_author_name</a></h2>
				<p class="nb-m-author__bio"><!--{if $nb_author_bio}-->$nb_author_bio<!--{else}-->{lang nb_235}<!--{/if}--></p>
				<span class="nb-m-author__stat"><strong>$space[blogs]</strong> {lang nb_293} <a href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">{lang nb_294}</a></span>
			</div>
		</section>
		<!--{/if}-->

		<!--{if $nb_cfg['show_comments']}-->
		<section class="nb-m-comments" id="comment">
			<div class="nb-m-comments__head">
				<h2>{lang blog_comment}</h2>
				<span>$blog[replynum] {lang nb_236}</span>
			</div>

			<!--{if $list}-->
			<div id="comment_ul" class="nb-comment-list">
				<!--{loop $list $k $value}-->
					<!--{template home/space_comment_li}-->
				<!--{/loop}-->
			</div>
			<!--{else}-->
			<div id="comment_ul" class="nb-comment-list">
				<p class="nb-m-section__body" style="padding:18px 0;">{lang nb_238}</p>
			</div>
			<!--{/if}-->

			<!--{if $multi}--><div class="nb-pager">$multi</div><!--{/if}-->

			<!--{if !$blog[noreply] && helper_access::check_module('blog')}-->
			<form class="nb-comment-form" id="quickcommentform_{$id}" action="home.php?mod=spacecp&ac=comment" method="post" autocomplete="off" onsubmit="ajaxpost('quickcommentform_{$id}', 'return_qcblog_$id');doane(event);">
				<!--{if $_G['uid'] || $_G['group']['allowcomment']}-->
				<div class="nb-comment-form__head">
					<span class="nb-avatar"><!--{if $_G['uid']}--><!--{avatar($_G['uid'], 'small')}--><!--{else}--><!--{avatar(0, 'small')}--><!--{/if}--></span>
					<div>
						<textarea id="comment_message" class="nb-input" onkeydown="ctrlEnter(event, 'commentsubmit_btn');" name="message" rows="4" placeholder="{lang content_area}"></textarea>
						<div class="nb-comment-form__foot">
							<span class="nb-comment-form__tip">{lang nb_239}</span>
							<button type="submit" name="commentsubmit_btn" value="true" id="commentsubmit_btn" class="nb-btn nb-btn--sm">{lang comment}</button>
						</div>
						<span id="return_qcblog_{$id}"></span>
					</div>
				</div>
				<!--{else}-->
				<div class="nb-comment-form__login">{lang login_to_comment} <a href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a></div>
				<!--{/if}-->
				<input type="hidden" name="formhash" value="{FORMHASH}" />
				<input type="hidden" name="referer" value="home.php?mod=space&uid=$blog['uid']&do=$do&id=$id" />
				<input type="hidden" name="id" value="$id" />
				<input type="hidden" name="idtype" value="blogid" />
				<input type="hidden" name="handlekey" value="qcblog_{$id}" />
				<input type="hidden" name="commentsubmit" value="true" />
				<input type="hidden" name="quickcomment" value="true" />
			</form>
			<!--{/if}-->
		</section>
		<!--{/if}-->

		<!--{if $otherlist && $nb_cfg['show_related']}-->
		<section class="nb-m-section">
			<div class="nb-m-section__head">
				<h2 class="nb-m-section__title">{$nb_cfg['related_title']}</h2>
				<a class="nb-m-section__body" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">{lang nb_295}</a>
			</div>
			<ul class="nb-rail__list">
				<!--{loop $otherlist $value}-->
				<li><a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]"><span>$value[subject]</span></a></li>
				<!--{/loop}-->
			</ul>
		</section>
		<!--{/if}-->

		<!--{if $newlist && $nb_cfg['show_related']}-->
		<section class="nb-m-section">
			<div class="nb-m-section__head">
				<h2 class="nb-m-section__title">{$nb_cfg['hot_title']}</h2>
				<a class="nb-m-section__body" href="home.php?mod=space&do=blog&view=all&order=hot">{lang nb_296}</a>
			</div>
			<ul class="nb-rail__list">
				<!--{loop $newlist $value}-->
				<li><a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]"><span>$value[subject]</span></a></li>
				<!--{/loop}-->
			</ul>
		</section>
		<!--{/if}-->

		<!--[diy=diy10]--><div id="diy10" class="area"></div><!--[/diy]-->
	</div>
</div>

<!--{template common/footer}-->
