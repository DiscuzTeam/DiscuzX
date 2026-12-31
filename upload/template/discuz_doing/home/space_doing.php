<?php exit('Access Denied');?>
<!--{template common/lc_cfg}-->
<!--{template common/header}-->
<!--{eval $lc_is_detail = !empty($doid) && is_numeric($doid);}-->
<!--{eval}
$lc_today = 0;
$lc_people = array();
$lc_people_names = array();
$lc_top_people = array();
if(!empty($dolist) && is_array($dolist)) {
	foreach($dolist as $lc_dv) {
		if(!empty($lc_dv['uid'])) {
			$lc_people[$lc_dv['uid']] = isset($lc_people[$lc_dv['uid']]) ? $lc_people[$lc_dv['uid']] + 1 : 1;
			$lc_people_names[$lc_dv['uid']] = $lc_dv['username'];
		}
		if(!empty($lc_dv['dateline']) && $lc_dv['dateline'] >= TIMESTAMP - 86400) {
			$lc_today++;
		}
	}
}
arsort($lc_people);
$lc_people_count = count($lc_people);
$lc_top_people = array_slice($lc_people, 0, 5, true);
{/eval}-->

<div class="lc-doing">
	<div class="wp">
		<!--[diy=diy1]--><div id="diy1" class="area"></div><!--[/diy]-->
	</div>

	<div class="lc-shell">
		<!--{if !$lc_is_detail}-->
		<!--{if $lc_cfg['hero_show']}-->
		<section class="lc-hero">
			<div class="lc-hero-main">
				<!--{if !empty($_GET['uid']) && !empty($space['username'])}-->
				<div class="lc-hero-user">
					<!--{avatar($space['uid'], 'small')}-->
					<span>{lang lc_185} <strong>$space[username]</strong> {lang lc_186}</span>
				</div>
				<!--{else}-->
				<span class="lc-eyebrow">{lang lc_187}</span>
				<!--{/if}-->
				<h1 class="lc-hero-title">{$lc_cfg['hero_title']}<em>{$lc_cfg['hero_title_em']}</em></h1>
				<p class="lc-hero-desc">{$lc_cfg['hero_desc']}</p>
			</div>
			<div class="lc-hero-side">
				<!--{if $lc_cfg['hero_stats']}-->
				<div class="lc-hero-stat">
					<strong>$count</strong>
					<span>{lang lc_188}</span>
				</div>
				<div class="lc-hero-stat">
					<strong>$lc_people_count</strong>
					<span>{lang lc_189}</span>
				</div>
				<div class="lc-hero-stat">
					<strong>$lc_today</strong>
					<span>{lang lc_190}</span>
				</div>
				<!--{/if}-->
				<!--{if $lc_cfg['hero_cta']}-->
				<div class="lc-hero-cta">
					<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
					<a class="lc-btn lc-btn--primary" href="home.php?mod=spacecp&ac=doing" onclick="return lcPublish(event);"><i class="fico-edit" aria-hidden="true"></i>{$lc_cfg['hero_cta_text']}</a>
					<small>{$lc_cfg['hero_cta_sub']}</small>
					<!--{else}-->
					<a class="lc-btn lc-btn--primary" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang lc_191}</a>
					<small>{lang lc_192}</small>
					<!--{/if}-->
				</div>
				<!--{/if}-->
			</div>
		</section>
		<!--{/if}-->
		<!--{else}-->
		<div class="lc-detail-head">
			<a class="lc-back" href="home.php?mod=space&do=doing&view=all"><i class="fico-left" aria-hidden="true"></i>{lang lc_193}</a>
			<div class="lc-detail-crumb"><a href="home.php?mod=space&do=doing&view=all">{lang lc_002}</a><em>/</em>{lang lc_035}</div>
		</div>
		<!--{/if}-->

		<!--{hook/space_doing_top}-->

		<!--{if !$lc_is_detail && $lc_cfg['toolbar_show']}-->
		<nav class="lc-toolbar" aria-label="{lang lc_194}">
			<!--{if $lc_cfg['tabs_show']}-->
			<div class="lc-tabs">
				<a class="lc-tab<!--{if $_GET['view'] == 'all'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=all">{lang view_all}</a>
				<a class="lc-tab<!--{if $_GET['view'] == 'me'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=me"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"{/if}>{lang doing_view_me}</a>
				<!--{if helper_access::check_module('follower')}-->
				<a class="lc-tab<!--{if $_GET['view'] == 'follow'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=follow"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"{/if}>{lang me_follow_doing}</a>
				<!--{/if}-->
				<!--{if helper_access::check_module('friend')}-->
				<a class="lc-tab<!--{if $_GET['view'] == 'we'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=we"{if !$_G['uid']} onclick="showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer='+encodeURIComponent(this.href));return false;"{/if}>{lang me_friend_doing}</a>
				<!--{/if}-->
			</div>
			<!--{/if}-->
			<div class="lc-toolbar-meta">{lang lc_195} <strong>$count</strong> {lang lc_188}</div>
		</nav>
		<!--{/if}-->

		<div class="lc-layout<!--{if !$lc_cfg['rail_show']}--> lc-layout--full<!--{/if}-->">
			<main class="lc-main">
				<div class="wp">
					<!--[diy=diycontenttop]--><div id="diycontenttop" class="area"></div><!--[/diy]-->
				</div>

				<!--{if !$lc_is_detail && !$lc_cfg['publish_popup'] && $_G['uid'] && $space[self] && helper_access::check_module('doing')}-->
				<section class="lc-composer">
					<div class="lc-composer-head">
						<div class="lc-composer-avatar"><!--{avatar($_G['uid'], 'small')}--></div>
						<div>
							<strong>{$lc_cfg['composer_title']}</strong>
							<p>{$lc_cfg['composer_desc']}</p>
						</div>
					</div>
					<div class="lc-composer-body">
						<!--{template home/space_doing_form}-->
					</div>
				</section>
				<!--{/if}-->

				<!--{if $tagname}-->
				<div class="lc-notice">
					<span class="lc-notice-label">{lang lc_196}</span>
					<strong>#{$tag['tagname']}#</strong>
					<span>{lang lc_197}</span>
					<a class="lc-notice-clear" href="home.php?mod=space&do=doing&view=all">{lang lc_198}</a>
				</div>
				<!--{/if}-->
				<!--{if $searchkey}-->
				<div class="lc-notice">
					<span class="lc-notice-label">{lang lc_199}</span>
					<strong>“$searchkey”</strong>
					<span>{lang lc_200}</span>
					<a class="lc-notice-clear" href="home.php?mod=space&do=doing&view=all">{lang lc_201}</a>
				</div>
				<!--{/if}-->

				<!--{if $dolist}-->
				<div class="lc-feed doing_list">
					<!--{loop $dolist $dv}-->
					<!--{template home/space_doing_item}-->
					<!--{/loop}-->
				</div>
				<!--{if $pricount}-->
				<p class="lc-list-more">{lang hide_doing}</p>
				<!--{/if}-->
				<!--{else}-->
				<div class="lc-empty">
					<div class="lc-empty-mark"><i class="fico-comment" aria-hidden="true"></i></div>
					<h3>{$lc_cfg['empty_title']}</h3>
					<p>{$lc_cfg['empty_desc']}</p>
					<!--{if $_G['uid'] && $space[self] && helper_access::check_module('doing')}-->
					<a class="lc-btn lc-btn--primary" href="home.php?mod=spacecp&ac=doing" onclick="return lcPublish(event);">{lang lc_202}</a>
					<!--{else}-->
					<a class="lc-btn" href="home.php?mod=space&do=doing&view=all">{lang lc_203}</a>
					<!--{/if}-->
				</div>
				<!--{/if}-->

				<!--{if $multi}-->
				<div class="lc-pager pgs cl">$multi</div>
				<!--{elseif $_GET[highlight]}-->
				<div class="lc-pager pgs cl"><div class="pg"><a href="home.php?mod=space&do=doing&view=me">{lang viewmore}</a></div></div>
				<!--{/if}-->

				<!--{hook/space_doing_bottom}-->

				<div class="wp mtn">
					<!--[diy=diycontentbottom]--><div id="diycontentbottom" class="area"></div><!--[/diy]-->
				</div>
			</main>

			<!--{if $lc_cfg['rail_show']}-->
			<aside class="lc-rail">
				<!--{if !$lc_is_detail && $lc_cfg['rail_stats']}-->
				<section class="lc-card lc-card--stats">
					<span class="lc-eyebrow">{lang lc_204}</span>
					<div class="lc-stat-grid">
						<div><strong>$count</strong><span>{lang lc_188}</span></div>
						<div><strong>$lc_people_count</strong><span>{lang lc_189}</span></div>
						<div><strong>$lc_today</strong><span>{lang lc_190}</span></div>
					</div>
				</section>
				<!--{/if}-->

				<!--{if !$lc_is_detail && $lc_cfg['rail_people'] && $lc_top_people}-->
				<section class="lc-card">
					<span class="lc-eyebrow">{lang lc_205}</span>
					<h3>{lang lc_206}</h3>
					<ul class="lc-people">
						<!--{loop $lc_top_people $lc_uid $lc_num}-->
						<!--{eval $lc_pname = isset($lc_people_names[$lc_uid]) ? $lc_people_names[$lc_uid] : '';}-->
						<li>
							<a href="home.php?mod=space&uid=$lc_uid"><!--{avatar($lc_uid, 'small')}--></a>
							<a class="lc-person" href="home.php?mod=space&uid=$lc_uid">$lc_pname</a>
							<span class="lc-person-count">$lc_num {lang lc_219}</span>
						</li>
						<!--{/loop}-->
					</ul>
				</section>
				<!--{/if}-->

				<!--{if $lc_cfg['rail_quick']}-->
				<section class="lc-card">
					<span class="lc-eyebrow">{lang lc_207}</span>
					<ul class="lc-quick">
						<li><a href="home.php?mod=space&do=doing&view=all">{lang view_all}<i class="fico-right"></i></a></li>
						<li><a href="home.php?mod=space&do=doing&view=me">{lang doing_view_me}<i class="fico-right"></i></a></li>
						<!--{if helper_access::check_module('follower')}-->
						<li><a href="home.php?mod=space&do=doing&view=follow">{lang me_follow_doing}<i class="fico-right"></i></a></li>
						<!--{/if}-->
						<!--{if $_G['uid']}-->
						<li><a href="home.php?mod=space&uid=$_G[uid]">{lang lc_013}<i class="fico-right"></i></a></li>
						<!--{/if}-->
					</ul>
				</section>
				<!--{/if}-->

				<!--{if $lc_cfg['rail_promo']}-->
				<section class="lc-card lc-card--accent">
					<span class="lc-eyebrow">{lang lc_208}</span>
					<h3>{$lc_cfg['rail_promo_title']}</h3>
					<p>{$lc_cfg['rail_promo_desc']}</p>
					<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
					<a class="lc-side-cta" href="home.php?mod=spacecp&ac=doing" onclick="return lcPublish(event);">{$lc_cfg['rail_promo_btn']}</a>
					<!--{else}-->
					<a class="lc-side-cta" href="member.php?mod=logging&action=login" onclick="showWindow('login', this.href);return false;">{lang lc_209}</a>
					<!--{/if}-->
				</section>
				<!--{/if}-->

				<div class="wp">
					<!--[diy=diy3]--><div id="diy3" class="area"></div><!--[/diy]-->
				</div>
			</aside>
			<!--{/if}-->
		</div>
	</div>
</div>

<script type="text/javascript">
(function() {
	var lcFeedBar = document.querySelectorAll('.doing_images');
	for(var i = 0; i < lcFeedBar.length; i++) {
		var images = lcFeedBar[i].querySelectorAll('.doing_image');
		if(images.length > 1) {
			var groupId = 'doing_group_' + i;
			if(typeof zoomgroup === 'undefined') {
				zoomgroup = {};
			}
			if(typeof aimgcount === 'undefined') {
				aimgcount = {};
			}
			aimgcount[groupId] = [];
			for(var j = 0; j < images.length; j++) {
				var imgId = images[j].id;
				if(imgId) {
					zoomgroup[imgId] = groupId;
					aimgcount[groupId].push(imgId.replace('aimg_', ''));
				}
			}
		}
	}

	var lcLikeBtns = document.querySelectorAll('.doing_recommend_btn');
	for(var k = 0; k < lcLikeBtns.length; k++) {
		lcLikeBtns[k].addEventListener('click', function() {
			if(this.classList.contains('disabled')) {
				return;
			}
			if(!parseInt(discuz_uid)) {
				showWindow('login', 'member.php?mod=logging&action=login');
				return;
			}
			var btn = this;
			var doid = btn.getAttribute('data-doid');
			var countElem = btn.querySelector('.recommend_count');
			var iconElem = btn.querySelector('i');
			btn.classList.add('disabled');
			fetch('home.php?mod=spacecp&ac=doing&op=recommend&doid=' + doid)
				.then(function(response) { return response.json(); })
				.then(function(data) {
					btn.classList.remove('disabled');
					if(data && data.message === 'doing_recommend_success') {
						var liked = parseInt(data.status) === 1;
						btn.setAttribute('data-status', data.status);
						btn.classList.toggle('is-liked', liked);
						if(countElem) {
							countElem.innerHTML = data.count > 0 ? data.count : '{lang lc_210}';
						}
						if(iconElem) {
							iconElem.className = liked ? 'fico-thumbup fc-i' : 'fico-thumbup fc-s';
						}
					}
				})
				.catch(function() { btn.classList.remove('disabled'); });
		});
	}

	/* 评论展开 / 折叠 */
	window.toggle_child_comments = function(root_id) {
		var btn = document.querySelector('.lc-toggle-btn[data-root-id="' + root_id + '"]');
		var items = document.querySelectorAll('.lc-comment[data-lc-hidden="1"][data-root-id="' + root_id + '"]');
		if(!items.length) {
			return;
		}
		var opened = items[0].classList.contains('is-hidden') === false;
		for(var i = 0; i < items.length; i++) {
			items[i].classList.toggle('is-hidden', opened);
		}
		if(btn) {
			var icon = btn.querySelector('.lc-toggle-icon');
			var label = btn.querySelector('.lc-toggle-label');
			if(icon) {
				icon.textContent = opened ? '+' : '−';
			}
			if(label) {
				label.textContent = opened ? ('{lang lc_211}' + btn.getAttribute('data-count') + '{lang lc_212}') : '{lang lc_213}';
			}
		}
	};

	/* 评论分页：整块替换评论容器 */
	window.docomment_get_page = function(doid, key, page) {
		var showid = key + '_' + doid;
		var url = 'home.php?mod=spacecp&ac=doing&op=getcomment&handlekey=msg_' + doid + '&doid=' + doid + '&key=' + key + '&page_c=' + page;
		if(typeof current_comment_pages === 'undefined') {
			current_comment_pages = {};
		}
		current_comment_pages[doid] = page;
		ajaxget(url, showid);
		if(window.scrollTo) {
			var box = document.getElementById(showid);
			if(box) {
				var top = box.getBoundingClientRect().top + window.pageYOffset - 120;
				window.scrollTo({top: top, behavior: 'smooth'});
			}
		}
	};

	/* 载入详情页评论（不强制弹出回复框） */
	function lcLoadComments(doid, key, withForm) {
		var box = document.getElementById(key + '_' + doid);
		if(!box) {
			return;
		}
		box.style.display = '';
		box.className = 'doingreply_box';
		var url = 'home.php?mod=spacecp&ac=doing&op=getcomment&handlekey=msg_' + doid + '&doid=' + doid + '&key=' + key + '&page_c=1';
		ajaxget(url, key + '_' + doid, null, null, null, function() {
			if(withForm && parseInt(discuz_uid) && typeof docomment_form === 'function') {
				docomment_form(doid, 0, key);
			}
		});
	}

	window.lcOpenComments = function(doid, key) {
		var box = document.getElementById(key + '_' + doid);
		if(box && !box.innerHTML) {
			lcLoadComments(doid, key, true);
		} else if(parseInt(discuz_uid) && typeof docomment_form === 'function') {
			docomment_form(doid, 0, key);
		}
		var sec = document.getElementById('lc-comments');
		if(sec) {
			var top = sec.getBoundingClientRect().top + window.pageYOffset - 96;
			window.scrollTo({top: top, behavior: 'smooth'});
		}
	};

	<!--{if $lc_is_detail}-->
	document.addEventListener('DOMContentLoaded', function() {
		var lcDoid = '{$doid}';
		var lcKey = '{$key}';
		if(!lcDoid) {
			return;
		}
		lcLoadComments(lcDoid, lcKey, true);
	});
	<!--{/if}-->
})();
</script>

<!--{if $_G['setting']['doingpollallow']}-->
<script type="text/javascript">
	var doingPollLang = {
		vote: '{lang doing_poll_vote}',
		voted: '{lang doing_poll_voted}',
		expired: '{lang doing_poll_expired}',
		voters: '{lang doing_poll_voters}',
		deadline: '{lang doing_poll_deadline}',
		choose: '{lang doing_poll_choose}'
	};
	var doingPollFormhash = '{FORMHASH}';

	function doingPollDate(ts) {
		var d = new Date(ts * 1000);
		var p = function(n) { return n < 10 ? '0' + n : n; };
		return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate()) + ' ' + p(d.getHours()) + ':' + p(d.getMinutes());
	}

	function doingPollError(msg) {
		if (typeof showError === 'function') {
			showError(msg);
		} else {
			alert(msg);
		}
	}

	function doingPollVote(btn, doid) {
		var box = btn.closest('.doing_poll');
		if (!box || box.getAttribute('data-canvote') !== '1') {
			return;
		}
		var checked = box.querySelectorAll('input:checked');
		if (!checked.length) {
			doingPollError(doingPollLang.choose);
			return;
		}
		var body = new URLSearchParams();
		body.append('formhash', doingPollFormhash);
		for (var i = 0; i < checked.length; i++) {
			body.append('opt[]', checked[i].value);
		}
		btn.classList.add('disabled');
		fetch('home.php?mod=spacecp&ac=doing&op=vote&doid=' + doid, {
			method: 'POST',
			headers: {'Content-Type': 'application/x-www-form-urlencoded'},
			body: body.toString()
		}).then(function(r) {
			return r.json();
		}).then(function(data) {
			btn.classList.remove('disabled');
			if (data && data.poll) {
				doingPollRender(box, data.poll);
			} else {
				doingPollError(data && data.message ? data.message : doingPollLang.choose);
			}
		}).catch(function() {
			btn.classList.remove('disabled');
			doingPollError(doingPollLang.choose);
		});
	}

	function doingPollRender(box, poll) {
		var doid = box.getAttribute('data-doid');
		box.setAttribute('data-canvote', poll.canvote);
		box.setAttribute('data-showresult', poll.showresult);
		box.setAttribute('data-expire', poll.expire);
		var optsHtml = '';
		for (var i = 0; i < poll.opts.length; i++) {
			var o = poll.opts[i];
			optsHtml += '<label class="doing_poll_opt' + (o.voted ? ' voted' : '') + '" data-optid="' + o.id + '">'
				+ '<input type="' + (poll.multi ? 'checkbox' : 'radio') + '" name="poll_opt_' + doid + '" value="' + o.id + '"'
				+ (o.voted ? ' checked' : '') + (poll.canvote ? '' : ' disabled') + '>'
				+ '<span class="doing_poll_label">' + o.label + '</span>'
				+ '<span class="doing_poll_bar"><i style="width:' + o.percent + '%"></i></span>'
				+ '<span class="doing_poll_count">' + o.count + '</span>'
				+ '</label>';
		}
		var foot = '<span class="doing_poll_stat">' + poll.voters + ' ' + doingPollLang.voters + '</span>';
		if (poll.expire) {
			foot += '<span class="doing_poll_deadline">' + doingPollLang.deadline + ' ' + doingPollDate(poll.expire) + '</span>';
		}
		if (poll.canvote) {
			foot += '<a href="javascript:;" class="doing_poll_submit" onclick="doingPollVote(this, ' + doid + ');">' + doingPollLang.vote + '</a>';
		} else if (poll.hasvoted) {
			foot += '<span class="doing_poll_voted">' + doingPollLang.voted + '</span>';
		} else if (poll.expired) {
			foot += '<span class="doing_poll_expired">' + doingPollLang.expired + '</span>';
		}
		box.querySelector('.doing_poll_opts').innerHTML = optsHtml;
		box.querySelector('.doing_poll_foot').innerHTML = foot;
	}
</script>
<!--{/if}-->
<!--{if $_G['setting']['doingdebateallow']}-->
<script type="text/javascript">
	var doingDebateLang = {
		open: '{lang doing_debate_open}',
		closed: '{lang doing_debate_closed}',
		winner: '{lang doing_debate_winner}',
		pro: '{lang doing_debate_pro}',
		con: '{lang doing_debate_con}',
		points: '{lang doing_debate_points}',
		failed: '{lang doing_debate_failed}'
	};
	var doingDebateFormhash = '{FORMHASH}';

	function doingDebateBox(doid) {
		return document.querySelector('.doing_debate[data-doid="' + doid + '"]');
	}

	function doingDebateJoin(doid, side) {
		var url = 'home.php?mod=space&do=doing&doid=' + doid;
		var trySelect = function() {
			var boxes = document.querySelectorAll('[id$="_form_' + doid + '_0"]');
			for (var i = 0; i < boxes.length; i++) {
				var radio = boxes[i].querySelector('input[name="side"][value="' + side + '"]');
				if (radio) {
					radio.checked = true;
					var ta = boxes[i].querySelector('textarea');
					if (ta) {
						ta.focus();
					}
					boxes[i].scrollIntoView({behavior: 'smooth', block: 'center'});
					return true;
				}
			}
			return false;
		};
		if (trySelect()) {
			return;
		}
		if (!new RegExp('[?&]doid=' + doid + '([&#]|$)').test(location.search)) {
			location.href = url;
			return;
		}
		// 详情页评论表单可能仍在异步加载，稍后重试一次
		setTimeout(function() {
			if (!trySelect()) {
				location.href = url;
			}
		}, 800);
	}

	function doingDebateJudge(btn, doid, action, winner) {
		if (btn && btn.classList.contains('disabled')) {
			return;
		}
		var body = new URLSearchParams();
		body.append('formhash', doingDebateFormhash);
		if (winner) {
			body.append('winner', winner);
		}
		if (btn) {
			btn.classList.add('disabled');
		}
		fetch('home.php?mod=spacecp&ac=doing&op=debate&doid=' + doid + '&action=' + action, {
			method: 'POST',
			headers: {'Content-Type': 'application/x-www-form-urlencoded'},
			body: body.toString()
		}).then(function(r) {
			return r.json();
		}).then(function(data) {
			if (btn) {
				btn.classList.remove('disabled');
			}
			if (data && data.debate) {
				doingDebateRender(doid, data.debate);
			} else {
				alert(data && data.message ? data.message : doingDebateLang.failed);
			}
		}).catch(function() {
			if (btn) {
				btn.classList.remove('disabled');
			}
			alert(doingDebateLang.failed);
		});
	}

	function doingDebateRender(doid, d) {
		var box = doingDebateBox(doid);
		if (!box || !d) {
			return;
		}
		box.setAttribute('data-closed', d.closed);
		box.setAttribute('data-showscore', d.showscore);
		var sides = ['pro', 'con'];
		for (var i = 0; i < sides.length; i++) {
			var side = sides[i];
			var card = box.querySelector('.doing_debate_' + side);
			if (!card) {
				continue;
			}
			var item = d[side] || {};
			var score = card.querySelector('.doing_debate_side_score');
			if (score) {
				score.innerHTML = d.showscore ? item.score : '--';
			}
			var count = card.querySelector('.doing_debate_side_count');
			if (count) {
				count.innerHTML = item.count + ' ' + doingDebateLang.points;
			}
			var bar = card.querySelector('.doing_debate_bar i');
			if (bar) {
				bar.style.width = (item.percent || 0) + '%';
			}
			if (item.winner) {
				card.classList.add('winner');
			} else {
				card.classList.remove('winner');
			}
		}
		var state = box.querySelector('.doing_debate_state');
		if (state) {
			state.innerHTML = d.closed ? doingDebateLang.closed : doingDebateLang.open;
			if (d.closed) {
				state.classList.add('closed');
			} else {
				state.classList.remove('closed');
			}
		}
		var winnerElem = box.querySelector('.doing_debate_winner');
		if (winnerElem) {
			if (d.winner) {
				winnerElem.style.display = '';
				winnerElem.innerHTML = doingDebateLang.winner + ': ' + (d.winner === 'pro' ? ((d.pro && d.pro.title) || doingDebateLang.pro) : ((d.con && d.con.title) || doingDebateLang.con));
			} else {
				winnerElem.style.display = 'none';
			}
		}
		var judge = box.querySelector('.doing_debate_judge');
		if (judge) {
			judge.style.display = (d.canjudge && !d.closed) ? '' : 'none';
		}
		var join = box.querySelector('.doing_debate_join');
		if (join) {
			join.style.display = (d.canjoin && !d.mystance) ? '' : 'none';
		}
	}
</script>
<!--{/if}-->
<script type="text/javascript">
	var doingArticleFormhash = '{FORMHASH}';
	var doingArticleLang = {
		failed: '{lang doing_article_pay_failed}',
		empty: '{lang doing_article_payers_empty}',
		income: '{lang doing_article_income}',
		title: '{lang doing_article_payers_title}',
		pay: '{lang doing_article_pay}',
		confirm: '{lang doing_article_pay_confirm}',
		follow: '{lang doing_article_follow_author}'
	};

	function doingArticleFollow(btn, uid) {
		if (!btn || btn.getAttribute('data-loading') === '1') {
			return;
		}
		btn.setAttribute('data-loading', '1');
		btn.classList.add('disabled');
		fetch('home.php?mod=spacecp&ac=follow&op=add&hash=' + doingArticleFormhash + '&fuid=' + uid + '&from=doing&inajax=1', {
			credentials: 'same-origin'
		}).then(function(r) {
			return r.text();
		}).then(function(html) {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			if (html.indexOf('alert_error') !== -1) {
				var box = document.createElement('div');
				box.innerHTML = html;
				var tip = box.querySelector('#messagetext');
				showDialog(tip ? tip.textContent : doingArticleLang.failed, 'alert', doingArticleLang.follow);
			} else {
				location.reload();
			}
		}).catch(function() {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			showDialog(doingArticleLang.failed, 'alert');
		});
	}

	function doingArticlePay(btn, doid) {
		if (!btn || btn.getAttribute('data-loading') === '1') {
			return;
		}
		var price = btn.getAttribute('data-price') || '';
		var unit = btn.getAttribute('data-unit') || '';
		var amount = unit ? price + ' ' + unit : price;
		var msg = doingArticleLang.confirm.replace('@amount@', function() {
			return amount;
		});
		if (typeof showDialog === 'function') {
			showDialog(msg, 'confirm', doingArticleLang.pay, function() {
				doingArticlePaySubmit(btn, doid);
			});
		} else if (window.confirm(msg)) {
			doingArticlePaySubmit(btn, doid);
		}
	}

	function doingArticlePaySubmit(btn, doid) {
		if (!btn || btn.getAttribute('data-loading') === '1') {
			return;
		}
		btn.setAttribute('data-loading', '1');
		btn.classList.add('disabled');
		var body = new URLSearchParams();
		body.append('formhash', doingArticleFormhash);
		fetch('home.php?mod=spacecp&ac=doing&op=pay&doid=' + doid, {
			method: 'POST',
			headers: {'Content-Type': 'application/x-www-form-urlencoded'},
			body: body.toString()
		}).then(function(r) {
			return r.json();
		}).then(function(data) {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			if (data && data.error === 0) {
				location.reload();
			} else if (data && data.login) {
				showWindow('login', 'member.php?mod=logging&action=login&guestmessage=yes&referer=' + encodeURIComponent(location.href));
			} else {
				showDialog(data && data.message ? data.message : doingArticleLang.failed, 'alert');
			}
		}).catch(function() {
			btn.removeAttribute('data-loading');
			btn.classList.remove('disabled');
			showDialog(doingArticleLang.failed, 'alert');
		});
	}

	function doingArticlePayers(doid) {
		fetch('home.php?mod=spacecp&ac=doing&op=payers&doid=' + doid)
			.then(function(r) {
				return r.json();
			}).then(function(data) {
				if (!data || data.error) {
					showDialog(data && data.message ? data.message : doingArticleLang.failed, 'notice');
					return;
				}
				var html = '';
				if (data.payers && data.payers.length) {
					html += '<div class="doing_payers">';
					for (var i = 0; i < data.payers.length; i++) {
						var p = data.payers[i];
						html += '<div class="doing_payer"><a href="home.php?mod=space&uid=' + p.uid + '" target="_blank">'
							+ (p.username || ('UID ' + p.uid)) + '</a><span class="xg1">' + p.dateline + '</span></div>';
					}
					html += '</div>';
				} else {
					html += '<p class="xg1">' + doingArticleLang.empty + '</p>';
				}
				if (data.income) {
					html += '<p class="doing_payer_income">' + doingArticleLang.income + ' <em>' + data.income + '</em> ' + (data.creditunit || '') + '</p>';
				}
				showDialog(html, 'notice', doingArticleLang.title);
			}).catch(function() {
				showDialog(doingArticleLang.failed, 'notice');
			});
	}
</script>

<!--{template common/footer}-->
