<?php exit('Access Denied');?>
<!--{template common/nb_cfg}-->
<!--{eval}
	$space_uid = $space['uid'];
	$_G['home_tpl_spacemenus'][] = "<a href=\"home.php?mod=space&uid=$space_uid&do=blog&view=me\">{lang they_blog}</a>";
	$friendsname = array(1 => '{lang friendname_1}', 2 => '{lang friendname_2}', 3 => '{lang friendname_3}', 4 => '{lang friendname_4}');
	if(!empty($space['uid'])) {
		space_merge($space, 'field_home');
		space_merge($space, 'count');
	}
	$nb_view = isset($_GET['view']) && in_array($_GET['view'], array('all', 'me', 'we')) ? $_GET['view'] : 'all';
	$nb_personal = $nb_view == 'me' && !empty($space['uid']);
	$nb_owner = $nb_personal ? (!empty($space['spacename']) ? $space['spacename'] : $space['username']) : '';
	$nb_bio = $nb_personal && !empty($space['spacedescription']) ? $space['spacedescription'] : '';
	$nb_lead = array();
	if(!empty($list) && $nb_cfg['lead_show'] && count($list) > 1) {
		$nb_lead = array_shift($list);
	}
	$nb_cat_total = !empty($category) ? count($category) : 0;
	$nb_title = $nb_cfg['hero_title'];
	$nb_desc = $nb_cfg['hero_desc'];
	$nb_eyebrow = $nb_cfg['hero_eyebrow'];
	if($nb_personal) {
		$nb_eyebrow = $nb_cfg['personal_eyebrow'];
		$nb_title = $nb_owner;
		$nb_desc = $nb_bio ? $nb_bio : '{lang nb_215}' . $nb_owner . "{lang nb_216}";
	} elseif($nb_view == 'we') {
		$nb_eyebrow = '{lang nb_217}';
		$nb_title = "{lang nb_003}";
		$nb_desc = '{lang nb_218}';
	}
	$nb_class_name = '';
	if(!empty($_GET['catid']) && !empty($category[$_GET['catid']]['catname'])) {
		$nb_class_name = $category[$_GET['catid']]['catname'];
	} elseif(!empty($_GET['classid']) && !empty($classarr[$_GET['classid']])) {
		$nb_class_name = $classarr[$_GET['classid']];
	}
{/eval}-->

<!--{template common/header}-->

<div class="nb-page">
	<div class="nb-shell">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<section class="nb-masthead<!--{if $nb_cfg['hero_align'] == 'center'}--> nb-masthead--center<!--{/if}-->">
			<div class="nb-masthead__top">
				<div class="nb-masthead__main">
					<!--{if $nb_eyebrow}--><p class="nb-masthead__eyebrow"><span class="nb-eyebrow">$nb_eyebrow</span></p><!--{/if}-->
					<h1 class="nb-masthead__title">
						<!--{if $nb_personal}-->
							$nb_title<em>{lang nb_219}</em>
						<!--{else}-->
							$nb_title
						<!--{/if}-->
					</h1>
					<!--{if $nb_desc}--><p class="nb-masthead__desc">$nb_desc</p><!--{/if}-->
				</div>
				<div class="nb-masthead__side">
					<!--{if $nb_personal && $nb_cfg['hero_show_avatar']}-->
					<a class="nb-avatar nb-avatar--lg" href="home.php?mod=space&uid=$space[uid]" title="$space[username]"><!--{avatar($space['uid'], 'middle')}--></a>
					<!--{/if}-->
					<!--{if $_G['uid'] && helper_access::check_module('blog') && $nb_cfg['hero_cta']}-->
					<a class="nb-btn" href="home.php?mod=spacecp&ac=blog">
						<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 18.2h3.1l8-8a2.2 2.2 0 0 0-3.1-3.1l-8 8v3.1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m12.4 8.7 2.9 2.9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
						<span>{$nb_cfg['hero_cta']}</span>
					</a>
					<!--{/if}-->
				</div>
			</div>

			<!--{if $nb_cfg['hero_show_stats']}-->
			<ul class="nb-stats">
				<li>
					<strong><!--{if $nb_personal}-->$space[blogs]<!--{else}-->$count<!--{/if}--></strong>
					<span>{lang nb_220}</span>
				</li>
				<!--{if $nb_personal}-->
				<li><strong>$space[friends]</strong><span>{lang nb_221}</span></li>
				<li><strong>$space[views]</strong><span>{lang nb_222}</span></li>
				<!--{else}-->
				<li><strong>$nb_cat_total</strong><span>{lang nb_223}</span></li>
				<!--{/if}-->
			</ul>
			<!--{/if}-->
		</section>

		<div class="nb-layout<!--{if !$nb_cfg['rail_show']}--> nb-layout--full<!--{/if}-->">
			<main class="nb-main">
				<div class="nb-toolbar">
					<ul class="nb-tabs">
						<li class="<!--{if $nb_view == 'all'}-->is-active<!--{/if}-->"><a href="home.php?mod=space&do=blog&view=all">{lang view_all}</a></li>
						<li class="<!--{if $nb_view == 'me'}-->is-active<!--{/if}-->"><a href="home.php?mod=space&do=blog&view=me"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->>{lang my_blog}</a></li>
						<!--{if helper_access::check_module('friend')}-->
						<li class="<!--{if $nb_view == 'we'}-->is-active<!--{/if}-->"><a href="home.php?mod=space&do=blog&view=we"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->>{lang friend_blog}</a></li>
						<!--{/if}-->
					</ul>
					<div class="nb-toolbar__meta">
						<!--{if $nb_class_name}-->
						<span>{lang nb_224}<strong>$nb_class_name</strong></span>
						<!--{else}-->
						{lang nb_225} <strong>$count</strong> {lang nb_226}
						<!--{/if}-->
					</div>
				</div>

				<!--{if $searchkey}-->
				<p class="nb-toolbar__meta" style="margin:-8px 0 20px;">{lang nb_227}<strong>$searchkey</strong>{lang nb_228}</p>
				<!--{/if}-->

				<!--{if $nb_view == 'all'}-->
				<div class="nb-filters">
					<span class="nb-filters__label">Sort</span>
					<a class="nb-chip<!--{if $_GET['order'] != 'hot'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=all">{lang newest_blog}</a>
					<a class="nb-chip<!--{if $_GET['order'] == 'hot'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=all&order=hot">{lang recommend_blog}</a>
					<!--{if $category}-->
						<span class="nb-filters__label" style="margin-left:12px;">Categories</span>
						<!--{loop $category $value}-->
						<a class="nb-chip<!--{if $_GET['catid'] == $value[catid]}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&catid=$value[catid]&view=all&order=$_GET[order]">$value[catname]</a>
						<!--{/loop}-->
					<!--{/if}-->
				</div>
				<!--{/if}-->

				<!--{if $nb_view == 'me' && $classarr}-->
				<div class="nb-filters">
					<span class="nb-filters__label">Notebooks</span>
					<a class="nb-chip<!--{if !$_GET['classid']}--> is-active<!--{/if}-->" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">{lang nb_all}</a>
					<!--{loop $classarr $classid $classname}-->
					<a class="nb-chip<!--{if $_GET['classid'] == $classid}--> is-active<!--{/if}-->" href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$classid&view=me">$classname</a>
					<!--{/loop}-->
				</div>
				<!--{/if}-->

				<!--{if $nb_view == 'we' && $userlist}-->
				<div class="nb-filters">
					<span class="nb-filters__label">Friends</span>
					<select name="fuidsel" onchange="fuidgoto(this.value);" class="nb-input" style="width:auto;min-width:180px;height:34px;padding:0 10px;">
						<option value="">{lang all_friends}</option>
						<!--{loop $userlist $value}-->
						<option value="$value[fuid]"{$fuid_actives[$value[fuid]]}>$value[fusername]</option>
						<!--{/loop}-->
					</select>
				</div>
				<!--{/if}-->

				<div class="nb-list">
					<!--{if $count}-->
						<!--{if $nb_lead}-->
						<article class="nb-lead<!--{if empty($nb_lead[pic]) || !$nb_cfg['list_thumb']}--> nb-lead--nocover<!--{/if}-->">
							<div class="nb-lead__body">
								<div class="nb-lead__flag">
									<!--{if isset($nb_lead['stickflag'])}--><span>{lang stick}</span><span class="nb-dot">·</span><!--{/if}-->
									<span>Featured</span>
									<!--{if $nb_lead[catname]}--><span class="nb-dot">·</span><span>$nb_lead[catname]</span><!--{/if}-->
								</div>
								<h2 class="nb-lead__title">
									<a href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&id=$nb_lead[blogid]">$nb_lead[subject]</a>
									<!--{if $nb_lead[status] == 1}--><span class="nb-flag nb-flag--muted">{lang pending}</span><!--{/if}-->
								</h2>
								<p class="nb-lead__excerpt nb-clamp-3">$nb_lead[message]</p>
								<div class="nb-meta">
									<a class="nb-index__author" href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&view=me">
										<span class="nb-avatar nb-avatar--xs"><!--{avatar($nb_lead['uid'], 'small')}--></span>
										<span>$nb_lead[username]</span>
									</a>
									<span class="nb-meta-sep"></span>
									<span>$nb_lead[dateline]</span>
									<!--{if $nb_lead[viewnum]}--><span class="nb-meta-sep"></span><span>$nb_lead[viewnum] {lang blog_read}</span><!--{/if}-->
									<span class="nb-meta-sep"></span>
									<a href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&id=$nb_lead[blogid]#comment">$nb_lead[replynum] {lang blog_replay}</a>
								</div>
							</div>
							<!--{if $nb_lead[pic] && $nb_cfg['list_thumb']}-->
							<a class="nb-lead__cover" href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&id=$nb_lead[blogid]" aria-hidden="true" tabindex="-1">
								<img src="$nb_lead[pic]" alt="$nb_lead[subject]" loading="lazy" />
							</a>
							<!--{/if}-->
						</article>
						<!--{/if}-->

						<ol class="nb-index<!--{if $nb_cfg['index_style'] == 'card'}--> nb-index--card<!--{/if}-->">
							<!--{loop $list $k $value}-->
							<!--{eval $stickflag = isset($value['stickflag']) ? 0 : 1;}-->
							<li class="nb-index__item">
								<span class="nb-index__no"><!--{eval echo str_pad($k + 1, 2, '0', STR_PAD_LEFT);}--></span>
								<div class="nb-index__main">
									<!--{if !$stickflag || $value[status] == 1 || $value[friend]}-->
									<div class="nb-index__flags">
										<!--{if !$stickflag}--><span class="nb-flag">{lang stick}</span><!--{/if}-->
										<!--{if $value[status] == 1}--><span class="nb-flag nb-flag--muted">{lang pending}</span><!--{/if}-->
										<!--{if $value[catname] && $nb_cfg['list_meta_cat']}--><span class="nb-flag nb-flag--muted">$value[catname]</span><!--{/if}-->
										<!--{if $value[friend]}--><span class="nb-flag nb-flag--muted">{$friendsname[$value[friend]]}</span><!--{/if}-->
									</div>
									<!--{/if}-->
									<h2 class="nb-index__title">
										<a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]">$value[subject]</a>
									</h2>
									<!--{if $nb_cfg['list_excerpt']}--><p class="nb-index__excerpt nb-clamp-2">$value[message]</p><!--{/if}-->
									<div class="nb-index__meta">
										<a class="nb-index__author" href="home.php?mod=space&uid=$value[uid]&do=blog&view=me">
											<span class="nb-avatar"><!--{avatar($value['uid'], 'small')}--></span>
											<span>$value[username]</span>
										</a>
										<!--{if $nb_cfg['list_meta_date']}--><span class="nb-meta-sep"></span><span>$value[dateline]</span><!--{/if}-->
										<!--{if $classarr[$value[classid]] && $nb_cfg['list_meta_cat']}--><span class="nb-meta-sep"></span><a href="home.php?mod=space&uid=$value[uid]&do=blog&classid=$value[classid]&view=me">$classarr[$value[classid]]</a><!--{/if}-->
										<!--{if $value[viewnum] && $nb_cfg['list_meta_views']}--><span class="nb-meta-sep"></span><span>$value[viewnum] {lang blog_read}</span><!--{/if}-->
										<!--{if $nb_cfg['list_meta_replies']}-->
										<span class="nb-meta-sep"></span>
										<a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]#comment"><span id="replynum_$value[blogid]">$value[replynum]</span> {lang blog_replay}</a>
										<!--{/if}-->
										<!--{if $value[hot]}--><span class="nb-meta-sep"></span><span>{lang hot}</span><!--{/if}-->
										<!--{hook/space_blog_list_status $k}-->
										<!--{if $nb_view == 'me' && $space['self']}-->
										<span class="nb-index__ops">
											<a href="home.php?mod=spacecp&ac=blog&blogid=$value[blogid]&op=edit">{lang edit}</a>
											<a href="home.php?mod=spacecp&ac=blog&blogid=$value[blogid]&op=delete&handlekey=delbloghk_{$value[blogid]}" id="blog_delete_$value[blogid]" onclick="showWindow(this.id, this.href, 'get', 0);">{lang delete}</a>
											<!--{if empty($value['status'])}-->
											<a href="home.php?mod=spacecp&ac=blog&blogid=$value[blogid]&op=stick&stickflag=$stickflag&handlekey=stickbloghk_{$value[blogid]}" id="blog_stick_$value[blogid]" onclick="showWindow(this.id, this.href, 'get', 0);"><!--{if $stickflag}-->{lang stick}<!--{else}-->{lang cancel_stick}<!--{/if}--></a>
											<!--{/if}-->
										</span>
										<!--{/if}-->
									</div>
								</div>
								<!--{if $value[pic] && $nb_cfg['list_thumb']}-->
								<a class="nb-index__thumb" href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]" tabindex="-1" aria-hidden="true">
									<img src="$value[pic]" alt="$value[subject]" loading="lazy" />
								</a>
								<!--{/if}-->
							</li>
							<!--{/loop}-->
						</ol>

						<!--{if $pricount}--><p class="nb-list-foot">{lang hide_blog}</p><!--{/if}-->
						<!--{if $multi}--><div class="nb-pager">$multi</div><!--{/if}-->
					<!--{else}-->
						<div class="nb-empty">
							<h2 class="nb-empty__title">{$nb_cfg['empty_title']}</h2>
							<p class="nb-empty__desc">{$nb_cfg['empty_desc']}</p>
							<!--{if $_G['uid'] && helper_access::check_module('blog')}-->
							<a class="nb-btn" href="home.php?mod=spacecp&ac=blog">{lang post_new_blog}</a>
							<!--{else}-->
							<span class="nb-muted">{$nb_cfg['empty_guest']}</span>
							<!--{/if}-->
						</div>
					<!--{/if}-->
				</div>
			</main>

			<!--{if $nb_cfg['rail_show']}-->
			<aside class="nb-rail">
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{$nb_cfg['rail_about_title']}</span></h2>
					</div>
					<!--{if $nb_personal}-->
					<div class="nb-rail__profile">
						<a class="nb-avatar" href="home.php?mod=space&uid=$space[uid]"><!--{avatar($space['uid'], 'middle')}--></a>
						<div>
							<strong>$nb_owner</strong>
							<span>$space[blogs] {lang nb_293} $space[views] {lang nb_222}</span>
						</div>
					</div>
					<p class="nb-rail__about"><!--{if $nb_bio}-->$nb_bio<!--{else}-->{$nb_cfg['rail_about_desc']}<!--{/if}--></p>
					<div class="nb-rail__cta">
						<a class="nb-link-more" href="home.php?mod=space&uid=$space[uid]">{lang nb_229}</a>
					</div>
					<!--{else}-->
					<p class="nb-rail__about">{$nb_cfg['rail_about_desc']}</p>
					<div class="nb-rail__cta">
						<a class="nb-link-more" href="home.php?mod=space&do=blog&view=me"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->{lang nb_230}</a>
					</div>
					<!--{/if}-->
				</div>

				<!--{if $nb_view == 'all' && $category && $nb_cfg['rail_cat_show']}-->
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_231}</span></h2>
						<span class="nb-muted" style="font-size:11.5px;">$nb_cat_total</span>
					</div>
					<ul class="nb-rail__list">
						<!--{eval $nb_ci = 0;}-->
						<!--{loop $category $value}-->
						<!--{eval $nb_ci++;}-->
						<li><a href="home.php?mod=space&do=blog&catid=$value[catid]&view=all"><i><!--{eval echo str_pad($nb_ci, 2, '0', STR_PAD_LEFT);}--></i><span>$value[catname]</span></a></li>
						<!--{/loop}-->
					</ul>
				</div>
				<!--{/if}-->

				<!--{if $nb_view == 'me' && $classarr && $nb_cfg['rail_notebook_show']}-->
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_232}</span></h2>
					</div>
					<ul class="nb-rail__list">
						<!--{eval $nb_ci = 0;}-->
						<!--{loop $classarr $classid $classname}-->
						<!--{eval $nb_ci++;}-->
						<li><a href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$classid&view=me"><i><!--{eval echo str_pad($nb_ci, 2, '0', STR_PAD_LEFT);}--></i><span>$classname</span></a></li>
						<!--{/loop}-->
					</ul>
				</div>
				<!--{/if}-->

				<!--{if $nb_cfg['rail_read_show']}-->
				<div class="nb-panel">
					<div class="nb-panel__head">
						<h2 class="nb-panel__title"><span class="nb-cn">{lang nb_040}</span></h2>
					</div>
					<ul class="nb-rail__list">
						<li><a href="home.php?mod=space&do=blog&view=all">{lang nb_233}</a></li>
						<li><a href="home.php?mod=space&do=blog&view=all&order=hot">{lang nb_002}</a></li>
						<!--{if helper_access::check_module('friend')}-->
						<li><a href="home.php?mod=space&do=blog&view=we">{lang nb_003}</a></li>
						<!--{/if}-->
						<li><a href="home.php?mod=space&do=blog&view=me"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->{lang nb_016}</a></li>
					</ul>
					<!--{if $_G['uid'] && helper_access::check_module('blog')}-->
					<div class="nb-rail__cta">
						<a class="nb-btn nb-btn--ghost nb-btn--sm nb-btn--block" href="home.php?mod=spacecp&ac=blog">{$nb_cfg['publish_text']}</a>
					</div>
					<!--{/if}-->
					<!--{if $nb_cfg['rail_note']}--><p class="nb-rail__note">{$nb_cfg['rail_note']}</p><!--{/if}-->
				</div>
				<!--{/if}-->
			</aside>
			<!--{/if}-->
		</div>

		<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
	</div>
</div>

<script type="text/javascript">
	function fuidgoto(fuid) {
		var parameter = fuid != '' ? '&fuid=' + fuid : '';
		window.location.href = 'home.php?mod=space&do=blog&view=we' + parameter;
	}
</script>

<!--{template common/footer}-->
