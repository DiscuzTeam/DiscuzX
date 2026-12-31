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
	$nb_title = $nb_cfg['m_title'];
	$nb_desc = $nb_cfg['m_title_sub'];
	$nb_eyebrow = $nb_cfg['hero_eyebrow'];
	if($nb_personal) {
		$nb_eyebrow = 'PERSONAL JOURNAL';
		$nb_title = $nb_owner;
		$nb_desc = $nb_bio ? $nb_bio : '{lang nb_288}';
	} elseif($nb_view == 'we') {
		$nb_eyebrow = 'FRIENDS';
		$nb_title = "{lang nb_003}";
		$nb_desc = '{lang nb_289}';
	}
	$nb_class_name = '';
	if(!empty($_GET['catid']) && !empty($category[$_GET['catid']]['catname'])) {
		$nb_class_name = $category[$_GET['catid']]['catname'];
	} elseif(!empty($_GET['classid']) && !empty($classarr[$_GET['classid']])) {
		$nb_class_name = $classarr[$_GET['classid']];
	}
{/eval}-->

<!--{template common/header}-->

<div class="nb-m-page">
	<div class="nb-m-page__inner">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->

		<section class="nb-m-mast">
			<p class="nb-m-eyebrow"><span class="nb-eyebrow">$nb_eyebrow</span></p>
			<h1 class="nb-m-title">
				<!--{if $nb_personal}-->$nb_title<em>{lang nb_219}</em><!--{else}-->$nb_title<!--{/if}-->
			</h1>
			<!--{if $nb_desc}--><p class="nb-m-desc">$nb_desc</p><!--{/if}-->
			<div class="nb-m-mast__foot">
				<!--{if $nb_cfg['hero_show_stats']}-->
				<div class="nb-m-stats">
					<span><strong><!--{if $nb_personal}-->$space[blogs]<!--{else}-->$count<!--{/if}--></strong> {lang nb_226}</span>
					<span class="nb-dot">·</span>
					<!--{if $nb_personal}-->
					<span><strong>$space[views]</strong> {lang nb_222}</span>
					<!--{else}-->
					<span><strong>$nb_cat_total</strong> {lang nb_223}</span>
					<!--{/if}-->
					<!--{if $nb_class_name}--><span class="nb-dot">·</span><span>$nb_class_name</span><!--{/if}-->
				</div>
				<!--{/if}-->
				<!--{if $_G['uid'] && helper_access::check_module('blog')}-->
				<a class="nb-btn nb-btn--sm" href="home.php?mod=spacecp&ac=blog">{$nb_cfg['m_publish']}</a>
				<!--{/if}-->
			</div>
		</section>

		<nav class="nb-m-tabs" aria-label="{lang nb_290}">
			<a class="<!--{if $nb_view == 'all'}-->is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=all">{lang view_all}</a>
			<a class="<!--{if $nb_view == 'me'}-->is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=me"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->>{lang my_blog}</a>
			<!--{if helper_access::check_module('friend')}-->
			<a class="<!--{if $nb_view == 'we'}-->is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=we"<!--{if !$_G['uid']}--> onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"<!--{/if}-->>{lang friend_blog}</a>
			<!--{/if}-->
		</nav>

		<!--{if $nb_view == 'all'}-->
		<div class="nb-m-filters">
			<a class="nb-chip<!--{if $_GET['order'] != 'hot'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=all">{lang newest_blog}</a>
			<a class="nb-chip<!--{if $_GET['order'] == 'hot'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&view=all&order=hot">{lang recommend_blog}</a>
			<!--{loop $category $value}-->
			<a class="nb-chip<!--{if $_GET['catid'] == $value[catid]}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&catid=$value[catid]&view=all&order=$_GET[order]">$value[catname]</a>
			<!--{/loop}-->
		</div>
		<!--{/if}-->

		<!--{if $nb_view == 'me' && $classarr}-->
		<div class="nb-m-filters">
			<a class="nb-chip<!--{if !$_GET['classid']}--> is-active<!--{/if}-->" href="home.php?mod=space&uid=$space[uid]&do=blog&view=me">{lang nb_all}</a>
			<!--{loop $classarr $classid $classname}-->
			<a class="nb-chip<!--{if $_GET['classid'] == $classid}--> is-active<!--{/if}-->" href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$classid&view=me">$classname</a>
			<!--{/loop}-->
		</div>
		<!--{/if}-->

		<!--{if $nb_view == 'we' && $userlist}-->
		<div class="nb-m-filters">
			<select name="fuidsel" onchange="fuidgoto(this.value);" class="nb-input">
				<option value="">{lang all_friends}</option>
				<!--{loop $userlist $value}-->
				<option value="$value[fuid]"{$fuid_actives[$value[fuid]]}>$value[fusername]</option>
				<!--{/loop}-->
			</select>
		</div>
		<!--{/if}-->

		<!--{if $searchkey}--><p class="nb-m-desc">{lang nb_227}<strong>$searchkey</strong>{lang nb_228}</p><!--{/if}-->

		<!--{if $count}-->
			<!--{if $nb_lead}-->
			<article class="nb-m-lead">
				<!--{if $nb_lead[pic] && $nb_cfg['list_thumb']}-->
				<a href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&id=$nb_lead[blogid]">
					<img class="nb-m-lead__cover" src="$nb_lead[pic]" alt="$nb_lead[subject]" loading="lazy" />
				</a>
				<!--{/if}-->
				<div class="nb-m-lead__body">
					<div class="nb-m-lead__flag">
						<!--{if isset($nb_lead['stickflag'])}--><span>{lang stick}</span><span>·</span><!--{/if}-->
						<span>Featured</span>
						<!--{if $nb_lead[catname]}--><span>·</span><span>$nb_lead[catname]</span><!--{/if}-->
					</div>
					<h2 class="nb-m-lead__title"><a href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&id=$nb_lead[blogid]">$nb_lead[subject]</a></h2>
					<p class="nb-m-lead__excerpt nb-clamp-2">$nb_lead[message]</p>
					<div class="nb-m-item__meta">
						<a href="home.php?mod=space&uid=$nb_lead[uid]&do=blog&view=me">$nb_lead[username]</a>
						<span class="nb-dot">·</span>
						<span>$nb_lead[dateline]</span>
						<span class="nb-dot">·</span>
						<span>$nb_lead[viewnum] {lang blog_read}</span>
					</div>
				</div>
			</article>
			<!--{/if}-->

			<ol class="nb-m-list">
				<!--{loop $list $k $value}-->
				<!--{eval $stickflag = isset($value['stickflag']) ? 0 : 1;}-->
				<li class="nb-m-item">
					<div class="nb-m-item__main">
						<!--{if !$stickflag || $value[status] == 1 || $value[catname]}-->
						<div class="nb-m-item__flags">
							<!--{if !$stickflag}--><span class="nb-flag">{lang stick}</span><!--{/if}-->
							<!--{if $value[status] == 1}--><span class="nb-flag nb-flag--muted">{lang pending}</span><!--{/if}-->
							<!--{if $value[catname]}--><span class="nb-flag nb-flag--muted">$value[catname]</span><!--{/if}-->
						</div>
						<!--{/if}-->
						<h2 class="nb-m-item__title"><a href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]">$value[subject]</a></h2>
						<!--{if $nb_cfg['list_excerpt']}--><p class="nb-m-item__excerpt nb-clamp-2">$value[message]</p><!--{/if}-->
						<div class="nb-m-item__meta">
							<a href="home.php?mod=space&uid=$value[uid]&do=blog&view=me">$value[username]</a>
							<!--{if $nb_cfg['list_meta_date']}--><span class="nb-dot">·</span><span>$value[dateline]</span><!--{/if}-->
							<!--{if $value[viewnum] && $nb_cfg['list_meta_views']}--><span class="nb-dot">·</span><span>$value[viewnum] {lang blog_read}</span><!--{/if}-->
							<!--{if $nb_cfg['list_meta_replies']}--><span class="nb-dot">·</span><span id="replynum_$value[blogid]">$value[replynum]</span> {lang blog_replay}<!--{/if}-->
							<!--{hook/space_blog_list_status $k}-->
						</div>
						<!--{if $nb_view == 'me' && $space['self']}-->
						<div class="nb-m-item__ops">
							<a href="home.php?mod=spacecp&ac=blog&blogid=$value[blogid]&op=edit">{lang edit}</a>
							<a href="home.php?mod=spacecp&ac=blog&blogid=$value[blogid]&op=delete&handlekey=delbloghk_{$value[blogid]}" id="blog_delete_$value[blogid]" class="dialog">{lang delete}</a>
							<!--{if empty($value['status'])}-->
							<a href="home.php?mod=spacecp&ac=blog&blogid=$value[blogid]&op=stick&stickflag=$stickflag&handlekey=stickbloghk_{$value[blogid]}" id="blog_stick_$value[blogid]" class="dialog"><!--{if $stickflag}-->{lang stick}<!--{else}-->{lang cancel_stick}<!--{/if}--></a>
							<!--{/if}-->
						</div>
						<!--{/if}-->
					</div>
					<!--{if $value[pic] && $nb_cfg['list_thumb']}-->
					<a class="nb-m-item__thumb" href="home.php?mod=space&uid=$value[uid]&do=blog&id=$value[blogid]" tabindex="-1" aria-hidden="true">
						<img src="$value[pic]" alt="$value[subject]" loading="lazy" />
					</a>
					<!--{/if}-->
				</li>
				<!--{/loop}-->
			</ol>

			<!--{if $pricount}--><p class="nb-m-desc" style="text-align:center;">{lang hide_blog}</p><!--{/if}-->
			<!--{if $multi}--><div class="nb-pager">$multi</div><!--{/if}-->
		<!--{else}-->
			<div class="nb-m-empty">
				<h2 class="nb-m-empty__title">{$nb_cfg['empty_title']}</h2>
				<p class="nb-m-empty__desc">{$nb_cfg['empty_desc']}</p>
				<!--{if $_G['uid'] && helper_access::check_module('blog')}-->
				<a class="nb-btn nb-btn--sm" href="home.php?mod=spacecp&ac=blog">{lang post_new_blog}</a>
				<!--{else}-->
				<span class="nb-m-desc">{$nb_cfg['empty_guest']}</span>
				<!--{/if}-->
			</div>
		<!--{/if}-->

		<!--{if $nb_view == 'all' && $category && $nb_cfg['rail_cat_show']}-->
		<section class="nb-m-section">
			<div class="nb-m-section__head">
				<h2 class="nb-m-section__title">{lang nb_231}</h2>
				<span class="nb-m-section__body">$nb_cat_total</span>
			</div>
			<div class="nb-m-chips">
				<!--{loop $category $value}-->
				<a class="nb-chip<!--{if $_GET['catid'] == $value[catid]}--> is-active<!--{/if}-->" href="home.php?mod=space&do=blog&catid=$value[catid]&view=all">$value[catname]</a>
				<!--{/loop}-->
			</div>
		</section>
		<!--{/if}-->

		<!--{if $nb_view == 'me' && $classarr && $nb_cfg['rail_notebook_show']}-->
		<section class="nb-m-section">
			<div class="nb-m-section__head">
				<h2 class="nb-m-section__title">{lang nb_232}</h2>
			</div>
			<div class="nb-m-chips">
				<!--{loop $classarr $classid $classname}-->
				<a class="nb-chip<!--{if $_GET['classid'] == $classid}--> is-active<!--{/if}-->" href="home.php?mod=space&uid=$space[uid]&do=blog&classid=$classid&view=me">$classname</a>
				<!--{/loop}-->
			</div>
		</section>
		<!--{/if}-->

		<section class="nb-m-section">
			<div class="nb-m-section__head">
				<h2 class="nb-m-section__title"><!--{if $nb_personal}-->{lang nb_291}<!--{else}-->{$nb_cfg['rail_about_title']}<!--{/if}--></h2>
				<!--{if $nb_personal}-->
				<a class="nb-m-section__body" href="home.php?mod=space&uid=$space[uid]">{lang nb_292}</a>
				<!--{/if}-->
			</div>
			<p class="nb-m-section__body"><!--{if $nb_personal && $nb_bio}-->$nb_bio<!--{else}-->{$nb_cfg['rail_about_desc']}<!--{/if}--></p>
		</section>

		<!--[diy=diy4]--><div id="diy4" class="area"></div><!--[/diy]-->
	</div>
</div>

<script type="text/javascript">
	function fuidgoto(fuid) {
		var parameter = fuid != '' ? '&fuid=' + fuid : '';
		window.location.href = 'home.php?mod=space&do=blog&view=we' + parameter;
	}
</script>

<!--{template common/footer}-->
