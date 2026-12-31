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

<div class="nb-page nb-page--tight">
	<div class="nb-shell">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<div class="nb-layout<!--{if !$nb_cfg['rail_show']}--> nb-layout--full<!--{/if}-->">
			<main class="nb-main">
				<nav class="nb-crumb" aria-label="{lang nb_214}">
					<a href="home.php?mod=space&do=blog&view=all">{lang blog}</a>
					<span class="nb-crumb__sep">/</span>
					<!--{if $nb_cat_name}-->
					<a href="home.php?mod=space&do=blog&view=all&catid=$blog[catid]">$nb_cat_name</a>
					<span class="nb-crumb__sep">/</span>
					<!--{elseif $nb_class_name}-->
					<a href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$blog[classid]&view=me">$nb_class_name</a>
					<span class="nb-crumb__sep">/</span>
					<!--{/if}-->
					<span class="nb-muted">{lang nb_234}</span>
				</nav>

				<article class="nb-article" data-nb-article>
					<header class="nb-article__head">
						<!--{if $nb_cat_name || $nb_class_name || $blog['status'] == 1}-->
						<div class="nb-article__chips">
							<!--{if $nb_cat_name}--><a class="nb-chip" href="home.php?mod=space&do=blog&view=all&catid=$blog[catid]">$nb_cat_name</a><!--{/if}-->
							<!--{if $nb_class_name}--><a class="nb-chip" href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$blog[classid]&view=me">$nb_class_name</a><!--{/if}-->
							<!--{if $blog['status'] == 1}--><span class="nb-flag nb-flag--muted">{lang pending}</span><!--{/if}-->
						</div>
						<!--{/if}-->

						<h1 class="nb-article__title">$blog[subject]</h1>

						<div class="nb-article__meta">
							<a class="nb-article__author" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">
								<span class="nb-avatar"><!--{avatar($space['uid'], 'small')}--></span>
								<span class="nb-article__author-name">$space[username]</span>
							</a>
							<span class="nb-meta-sep"></span>
							<span class="nb-article__meta-item"><!--{date($blog['dateline'])}--></span>
							<!--{if $blog[viewnum]}-->
							<span class="nb-article__meta-item">
								<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.6 12S6 5.9 12 5.9 21.4 12 21.4 12 18 18.1 12 18.1 2.6 12 2.6 12Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="12" cy="12" r="2.8" stroke="currentColor" stroke-width="1.6"/></svg>
								<span>$blog[viewnum]</span>
							</span>
							<!--{/if}-->
							<span class="nb-article__meta-item">
								<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.4 12.4c0 3.9-3.7 7-8.4 7-1 0-2-.1-2.9-.4L4.4 20.5l1.4-3.7a6.6 6.6 0 0 1-1.8-4.4c0-3.9 3.7-7 8.4-7s8 3.1 8 7Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
								<span>$blog[replynum]</span>
							</span>
							<!--{if $blog[friend]}-->
							<span class="nb-meta-sep"></span>
							<span>{$friendsname[$blog[friend]]}</span>
							<!--{/if}-->
							<!--{if $blog[hot]}-->
							<span class="nb-meta-sep"></span>
							<span>{lang hot}</span>
							<!--{/if}-->
						</div>
					</header>

					<!--{hook/space_blog_title}-->

					<div id="blog_article" class="nb-prose<!--{if $nb_cfg['show_dropcap']}--> nb-prose--dropcap<!--{/if}-->">
						<!--{ad/blog/a_b}-->
						$blog[message]
					</div>

					<!--{if $nb_cfg['show_clicks'] && $blog[friend] != 3 && !$blog[noreply]}-->
					<div id="click_div" class="nb-clicks">
						<!--{template home/space_click}-->
					</div>
					<!--{/if}-->

					<footer class="nb-article__foot">
						<!--{if $blog[tag] && $nb_cfg['show_tags']}-->
						<div class="nb-tags">
							<span class="nb-tags__label">Tags</span>
							<!--{loop $blog[tag] $var}-->
							<a class="nb-chip" href="misc.php?mod=tag&id=$var[0]" target="_blank">$var[1]</a>
							<!--{/loop}-->
						</div>
						<!--{/if}-->

						<!--{if $nb_cfg['show_actions']}-->
						<div class="nb-actions">
							<!--{if helper_access::check_module('favorite')}-->
							<a class="nb-action" href="home.php?mod=spacecp&ac=favorite&type=blog&id=$blog[blogid]&spaceuid=$blog[uid]&handlekey=favoritebloghk_{$blog[blogid]}" id="a_favorite" onclick="showWindow(this.id, this.href, 'get', 0);">
								<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 4.6 2.3 4.7 5.2.7-3.8 3.6.9 5.1-4.6-2.5-4.6 2.5.9-5.1-3.8-3.6 5.2-.7L12 4.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
								{lang favorite}
							</a>
							<!--{/if}-->
							<!--{if helper_access::check_module('doing')}-->
							<a class="nb-action" href="home.php?mod=spacecp&ac=doing&type=blog&id=$blog[blogid]&handlekey=sharebloghk_{$blog[blogid]}" id="a_share" onclick="showWindow(this.id, this.href, 'get', 0);">
								<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.6 5.4 19 9.8l-4.4 4.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 9.8H9.9A4.9 4.9 0 0 0 5 14.7v3.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
								{lang share}
							</a>
							<!--{/if}-->
							<!--{if helper_access::check_module('friend')}-->
							<a class="nb-action" href="misc.php?mod=invite&action=blog&id=$blog[blogid]" id="a_invite" onclick="showWindow('invite', this.href, 'get', 0);">{lang invite}</a>
							<!--{/if}-->
							<!--{if $_G[uid] == $blog[uid] || checkperm('manageblog')}-->
							<a class="nb-action" href="home.php?mod=spacecp&ac=blog&blogid=$blog[blogid]&op=edit">{lang edit}</a>
							<a class="nb-action" href="home.php?mod=spacecp&ac=blog&blogid=$blog[blogid]&op=delete&handlekey=delbloghk_{$blog[blogid]}" id="blog_delete_$blog[blogid]" onclick="showWindow(this.id, this.href, 'get', 0);">{lang delete}</a>
							<!--{/if}-->
							<!--{if $_G['uid'] != $blog['uid']}-->
							<a class="nb-action nb-action--quiet" href="javascript:;" onclick="showWindow('miscreport$blog[blogid]', 'misc.php?mod=report&rtype=blog&uid=$blog[uid]&rid=$blog[blogid]', 'get', -1);return false;">{lang report}</a>
							<!--{/if}-->
							<!--{hook/space_blog_op_extra}-->
						</div>
						<!--{/if}-->
					</footer>
				</article>

				<!--{if $nb_cfg['show_author_card']}-->
				<section class="nb-author-card">
					<a class="nb-avatar" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me"><!--{avatar($space['uid'], 'middle')}--></a>
					<div class="nb-author-card__main">
						<p class="nb-author-card__role">About the author</p>
						<h2 class="nb-author-card__name"><a href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">$nb_author_name</a></h2>
						<p class="nb-author-card__bio"><!--{if $nb_author_bio}-->$nb_author_bio<!--{else}-->{lang nb_235}<!--{/if}--></p>
					</div>
					<div class="nb-author-card__side">
						<span class="nb-author-card__stat"><strong>$space[blogs]</strong> {lang nb_220}</span>
						<span class="nb-author-card__stat"><strong>$space[views]</strong> {lang nb_222}</span>
						<a class="nb-link-more" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">{lang nb_001}</a>
					</div>
				</section>
				<!--{/if}-->

				<!--{if $nb_cfg['show_comments']}-->
				<section class="nb-comments" id="comment">
					<div class="nb-comments__head">
						<h2 class="nb-comments__title">{lang blog_comment} <span class="nb-comments__count"><span id="comment_replynum">$blog[replynum]</span> {lang nb_236}</span></h2>
						<a class="nb-link-more" href="#comment">{lang nb_237}</a>
					</div>

					<!--{if $list}-->
					<div id="comment_ul" class="nb-comment-list">
						<!--{loop $list $k $value}-->
							<!--{template home/space_comment_li}-->
						<!--{/loop}-->
					</div>
					<!--{else}-->
					<div id="comment_ul" class="nb-comment-list">
						<p class="nb-muted" style="padding:24px 0;font-size:13px;">{lang nb_238}</p>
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
									<button type="submit" name="commentsubmit_btn" value="true" id="commentsubmit_btn" class="nb-btn">{lang comment}</button>
								</div>
								<span id="return_qcblog_{$id}"></span>
							</div>
						</div>
						<!--{else}-->
						<div class="nb-comment-form__login">{lang login_to_comment} <a href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang login}</a></div>
						<!--{/if}-->
						<input type="hidden" name="formhash" value="{FORMHASH}" />
						<input type="hidden" name="referer" value="home.php?mod=space&uid=$blog[uid]&do=$do&id=$id" />
						<input type="hidden" name="id" value="$id" />
						<input type="hidden" name="idtype" value="blogid" />
						<input type="hidden" name="handlekey" value="qcblog_{$id}" />
						<input type="hidden" name="commentsubmit" value="true" />
						<input type="hidden" name="quickcomment" value="true" />
					</form>
					<!--{/if}-->
				</section>
				<!--{/if}-->
			</main>

			<!--{if $nb_cfg['rail_show']}-->
			<aside class="nb-rail">
				<!--{if $nb_cfg['show_toc']}-->
				<div class="nb-panel nb-toc-box">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_240}</span></h2>
					</div>
					<ul class="nb-toc" id="nb-toc"></ul>
				</div>
				<!--{/if}-->

				<!--{if $otherlist && $nb_cfg['show_related']}-->
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{$nb_cfg['related_title']}</span></h2>
					</div>
					<ul class="nb-rail__list">
						<!--{eval $nb_oi = 0;}-->
						<!--{loop $otherlist $value}-->
						<!--{eval $nb_oi++;}-->
						<li><a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]"><i><!--{eval echo str_pad($nb_oi, 2, '0', STR_PAD_LEFT);}--></i><span>$value[subject]</span></a></li>
						<!--{/loop}-->
					</ul>
				</div>
				<!--{/if}-->

				<!--{if $newlist && $nb_cfg['show_related']}-->
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{$nb_cfg['hot_title']}</span></h2>
					</div>
					<ul class="nb-rail__list">
						<!--{eval $nb_ni = 0;}-->
						<!--{loop $newlist $value}-->
						<!--{eval $nb_ni++;}-->
						<li><a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]"><i><!--{eval echo str_pad($nb_ni, 2, '0', STR_PAD_LEFT);}--></i><span>$value[subject]</span></a></li>
						<!--{/loop}-->
					</ul>
				</div>
				<!--{/if}-->

				<!--{if $nb_cfg['rail_read_show']}-->
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_241}</span></h2>
					</div>
					<ul class="nb-rail__list">
						<li><a href="home.php?mod=space&do=blog&view=all">{lang nb_001}</a></li>
						<li><a href="home.php?mod=space&do=blog&view=all&order=hot">{lang nb_002}</a></li>
						<li><a href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">$space[username] {lang nb_219}</a></li>
					</ul>
				</div>
				<!--{/if}-->
			</aside>
			<!--{/if}-->
		</div>

		<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
	</div>
</div>

<script type="text/javascript">
	resizeImg('blog_article', '640');
</script>

<!--{template common/footer}-->
