<?php exit('Access Denied'); ?>
<!--{template common/lc_cfg}-->
<!--{template common/header}-->
<!--{eval $lc_is_detail = !empty($doid) && is_numeric($doid);}-->
<!--{eval}
$lc_today = 0;
$lc_people = array();
if(!empty($dolist) && is_array($dolist)) {
	foreach($dolist as $lc_dv) {
		if(!empty($lc_dv['uid'])) {
			$lc_people[$lc_dv['uid']] = 1;
		}
		if(!empty($lc_dv['dateline']) && $lc_dv['dateline'] >= TIMESTAMP - 86400) {
			$lc_today++;
		}
	}
}
$lc_people_count = count($lc_people);
{/eval}-->

<div class="lc-mtop">
	<!--{if $lc_is_detail}-->
	<a class="lc-mtop-btn" href="home.php?mod=space&do=doing&view=all" aria-label="{lang lc_226}"><i class="dm-c-left" aria-hidden="true"></i></a>
	<!--{else}-->
	<a class="lc-mtop-logo" href="./" aria-label="$_G[setting][bbname]">
		<svg viewBox="0 0 24 24" fill="none"><path d="M4.8 16.9c3.5 0 6.1-2.6 6.1-6.1S8.3 4.7 4.8 4.7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><circle cx="16.6" cy="8.1" r="3.4" fill="currentColor"/><circle cx="15.8" cy="16.9" r="2.1" fill="currentColor" opacity=".55"/></svg>
	</a>
	<!--{/if}-->
	<div class="lc-mtop-title">
		<strong><!--{if $lc_is_detail}-->{$lc_cfg['m_detail_title']}<!--{elseif $_GET['view'] == 'me'}-->{$lc_cfg['m_tab_me']}<!--{elseif $_GET['view'] == 'follow'}-->{$lc_cfg['m_tab_follow']}<!--{elseif $_GET['view'] == 'we'}-->{$lc_cfg['m_tab_we']}<!--{else}-->{$lc_cfg['m_title']}<!--{/if}--></strong>
		<span>{$lc_cfg['m_title_sub']}</span>
	</div>
	<div class="lc-mtop-actions">
		<!--{if $lc_cfg['m_search']}-->
		<a class="lc-mtop-btn" href="javascript:;" id="lc-search-btn" aria-label="{lang lc_199}"><i class="dm-search" aria-hidden="true"></i></a>
		<!--{/if}-->
		<!--{if $_G['uid']}-->
		<!--{if $lc_cfg['m_notice']}-->
		<a class="lc-mtop-btn" href="home.php?mod=space&do=notice" aria-label="{lang remind}">
			<i class="dm-notice" aria-hidden="true"></i>
			<!--{if $_G['member']['newprompt']}--><em class="lc-mtop-dot"></em><!--{/if}-->
		</a>
		<!--{/if}-->
		<!--{else}-->
		<a class="lc-mtop-btn" href="member.php?mod=logging&action=login" aria-label="{lang login}"><i class="dm-profile" aria-hidden="true"></i></a>
		<!--{/if}-->
	</div>
</div>

<!--{if $lc_cfg['m_search']}-->
<div class="lc-msearch" id="lc-msearch">
	<form action="home.php" method="get" role="search">
		<input type="hidden" name="mod" value="space" />
		<input type="hidden" name="do" value="doing" />
		<input type="hidden" name="view" value="all" />
		<i class="dm-search" aria-hidden="true"></i>
		<input type="text" name="searchkey" value="<!--{if !empty($searchkey)}-->$searchkey<!--{/if}-->" placeholder="{$lc_cfg['search_ph']}" autocomplete="off" />
		<button type="submit">{lang lc_199}</button>
	</form>
</div>
<!--{/if}-->

<script type="text/javascript">
var lcDpLoaded = false;
var lcDpLoading = false;
var lcDpQueue = [];
function lcVideoPlayer(id, src) {
	var box = document.getElementById(id);
	if(!box) {
		return;
	}
	var start = function() {
		box.innerHTML = '';
		if(typeof DPlayer === 'undefined') {
			return;
		}
		new DPlayer({
			container: box,
			autoplay: false,
			preload: 'none',
			mutex: true,
			video: {url: src, pic: src + '.thumb.jpg'}
		});
	};
	if(typeof DPlayer !== 'undefined') {
		start();
		return;
	}
	lcDpQueue.push(start);
	if(!lcDpLoaded && !lcDpLoading) {
		lcDpLoading = true;
		var css = document.createElement('link');
		css.rel = 'stylesheet';
		css.href = STATICURL + 'js/player/dplayer.min.css';
		document.head.appendChild(css);
		var js = document.createElement('script');
		js.src = STATICURL + 'js/player/dplayer.min.js';
		js.onload = function() {
			lcDpLoaded = true;
			var queue = lcDpQueue;
			lcDpQueue = [];
			for(var i = 0; i < queue.length; i++) {
				queue[i]();
			}
		};
		document.body.appendChild(js);
		var timer = setInterval(function() {
			if(typeof DPlayer !== 'undefined') {
				clearInterval(timer);
				lcDpLoaded = true;
				var queue = lcDpQueue;
				lcDpQueue = [];
				for(var i = 0; i < queue.length; i++) {
					queue[i]();
				}
			}
		}, 120);
		setTimeout(function() {
			clearInterval(timer);
		}, 10000);
	}
}
</script>

<div class="lc-mpage">
	<!--{if !$lc_is_detail}-->
	<!--{if $lc_cfg['m_hero']}-->
	<section class="lc-mhero">
		<!--{if !empty($_GET['uid']) && !empty($space['username'])}-->
		<div class="lc-mhero-user">
			<!--{avatar($space['uid'], 'small')}-->
			<span>{lang lc_185} <strong>$space[username]</strong> {lang lc_186}</span>
		</div>
		<!--{else}-->
		<span class="lc-eyebrow">{lang lc_187}</span>
		<!--{/if}-->
		<h1>{$lc_cfg['m_hero_title']}<em>{$lc_cfg['m_hero_title_em']}</em></h1>
		<p>{$lc_cfg['m_hero_desc']}</p>
		<!--{if $lc_cfg['m_hero_stats']}-->
		<div class="lc-mstats">
			<div class="lc-mstat"><strong>$count</strong><span>{lang lc_188}</span></div>
			<div class="lc-mstat"><strong>$lc_people_count</strong><span>{lang lc_189}</span></div>
			<div class="lc-mstat"><strong>$lc_today</strong><span>{lang lc_190}</span></div>
		</div>
		<!--{/if}-->
	</section>
	<!--{/if}-->

	<!--{if $lc_cfg['m_tabs']}-->
	<nav class="lc-mtabs" aria-label="{lang lc_194}">
		<a class="lc-mtab<!--{if $_GET['view'] == 'all'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=all">{$lc_cfg['m_tab_all']}</a>
		<a class="lc-mtab<!--{if $_GET['view'] == 'me'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=me"{if !$_G['uid']} onclick="location.href='member.php?mod=logging&action=login';return false;"{/if}>{$lc_cfg['m_tab_me']}</a>
		<!--{if helper_access::check_module('follower')}-->
		<a class="lc-mtab<!--{if $_GET['view'] == 'follow'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=follow"{if !$_G['uid']} onclick="location.href='member.php?mod=logging&action=login';return false;"{/if}>{$lc_cfg['m_tab_follow']}</a>
		<!--{/if}-->
		<!--{if helper_access::check_module('friend')}-->
		<a class="lc-mtab<!--{if $_GET['view'] == 'we'}--> is-active<!--{/if}-->" href="home.php?mod=space&do=$do&view=we"{if !$_G['uid']} onclick="location.href='member.php?mod=logging&action=login';return false;"{/if}>{$lc_cfg['m_tab_we']}</a>
		<!--{/if}-->
	</nav>
	<!--{/if}-->

	<!--{if $lc_cfg['m_composer'] && $_G['uid'] && $space[self] && helper_access::check_module('doing')}-->
	<section class="lc-mcomposer">
		<div class="lc-mcomposer-head">
			<!--{avatar($_G['uid'], 'small')}-->
			<div>
				<strong>{$lc_cfg['m_composer_title']}</strong>
				<span>{$lc_cfg['m_composer_desc']}</span>
			</div>
		</div>
		<div class="lc-mcomposer-body">
			<!--{template home/space_doing_form}-->
		</div>
	</section>
	<!--{/if}-->

	<!--{if $tagname}-->
	<div class="lc-mnotice">{lang lc_196} <strong>#{$tag['tagname']}#</strong> {lang lc_228}<a href="home.php?mod=space&do=doing&view=all">{lang lc_229}</a></div>
	<!--{/if}-->
	<!--{if $searchkey}-->
	<div class="lc-mnotice">{lang lc_199} <strong>“$searchkey”</strong> {lang lc_230}<a href="home.php?mod=space&do=doing&view=all">{lang lc_201}</a></div>
	<!--{/if}-->
	<!--{/if}-->

	<!--{if $dolist}-->
	<div class="lc-mfeed doing_list cl">
		<!--{loop $dolist $dv}-->
		<!--{template home/space_doing_item}-->
		<!--{/loop}-->
	</div>
	<!--{if $pricount}-->
	<p class="lc-mnotice">{lang hide_doing}</p>
	<!--{/if}-->
	<!--{if $multi}-->
	<div class="lc-pager cl">$multi</div>
	<!--{/if}-->
	<!--{else}-->
	<div class="lc-mempty">
		<div class="lc-mempty-mark"><i class="fico-comment" aria-hidden="true"></i></div>
		<h3>{$lc_cfg['empty_title']}</h3>
		<p>{$lc_cfg['empty_desc']}</p>
		<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
		<a href="home.php?mod=spacecp&ac=doing">{lang lc_008}</a>
		<!--{else}-->
		<a href="home.php?mod=space&do=doing&view=all">{lang lc_203}</a>
		<!--{/if}-->
	</div>
	<!--{/if}-->
</div>

<script type="text/javascript">
(function() {
	var lcUid = parseInt(discuz_uid) || 0;
	var lcCommentFormhash = '{FORMHASH}';
	var lcCommentRecommendLabel = '{lang doing_comment_recommend}';

	/* 顶栏搜索 */
	var lcSearchBtn = document.getElementById('lc-search-btn');
	var lcSearchBox = document.getElementById('lc-msearch');
	if(lcSearchBtn && lcSearchBox) {
		lcSearchBtn.addEventListener('click', function(e) {
			e.preventDefault();
			lcSearchBox.classList.toggle('is-open');
			if(lcSearchBox.classList.contains('is-open')) {
				var input = lcSearchBox.querySelector('input[name="searchkey"]');
				if(input) {
					input.focus();
				}
			}
		});
	}

	/* 单图使用原图 */
	document.addEventListener('DOMContentLoaded', function() {
		var singleImgs = document.querySelectorAll('.lc-mpost-media > .lc-mmedia-item:only-child img');
		for(var i = 0; i < singleImgs.length; i++) {
			var full = singleImgs[i].getAttribute('data-full');
			if(full) {
				singleImgs[i].src = full;
			}
		}
	});

	/* 点赞 */
	var lcLikeBtns = document.querySelectorAll('.doing_recommend_btn');
	for(var k = 0; k < lcLikeBtns.length; k++) {
		lcLikeBtns[k].addEventListener('click', function() {
			if(this.classList.contains('disabled')) {
				return;
			}
			if(!lcUid) {
				location.href = 'member.php?mod=logging&action=login';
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
							iconElem.className = liked ? 'dm-heart-fill' : 'dm-heart';
						}
					}
				})
				.catch(function() { btn.classList.remove('disabled'); });
		});
	}

	function lcEsc(v) {
		return String(v == null ? '' : v)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function lcCommentItem(c, doid, key) {
		var cls = 'lc-mcomment' + (c.layer > 0 ? ' lc-mcomment--child' : '') + (c.is_hidden ? ' is-hidden' : '');
		var attrs = '';
		if(c.root_id) {
			attrs += ' data-root-id="' + c.root_id + '"';
		}
		if(c.is_hidden) {
			attrs += ' data-lc-hidden="1"';
		}
		var html = '<div class="' + cls + '"' + attrs + '>';
		var avatarHtml = '';
		if(c.avatar) {
			var av = String(c.avatar).replace(/^\s+/, '');
			avatarHtml = av.charAt(0) === '<' ? c.avatar : '<img src="' + lcEsc(c.avatar) + '" alt="" loading="lazy" />';
		}
		html += '<div class="lc-mcomment-avatar"><a href="home.php?mod=space&uid=' + c.uid + '">' + avatarHtml + '</a></div>';
		html += '<div class="lc-mcomment-main">';
		html += '<div class="lc-mcomment-head">';
		html += '<a class="lc-mcomment-name" href="home.php?mod=space&uid=' + c.uid + '">' + lcEsc(c.username) + '</a>';
		if(c.side === 'pro' || c.side === 'con') {
			var sideLabel = c.side === 'pro'
				? (typeof doingDebateLang !== 'undefined' ? doingDebateLang.pro : '{lang lc_231}')
				: (typeof doingDebateLang !== 'undefined' ? doingDebateLang.con : '{lang lc_232}');
			html += '<em class="lc-mcomment-side lc-mcomment-side--' + c.side + '">' + sideLabel + '</em>';
		}
		if(c.reply_to_user) {
			html += '<span class="lc-mcomment-reply">{lang lc_215} <a href="home.php?mod=space&uid=' + c.reply_uid + '">' + lcEsc(c.reply_to_user) + '</a></span>';
		}
		html += '<span class="lc-mcomment-time">' + lcEsc(c.dateline_formatted) + '</span>';
		html += '</div>';
		html += '<div class="lc-mcomment-text">' + c.message + '</div>';
		html += '<div class="lc-mcomment-acts">';
		if(lcUid && c.id) {
			var liked = parseInt(c.recommendstatus) ? true : false;
			var likes = parseInt(c.recomends) || 0;
			html += '<a href="javascript:;" class="docomment_recommend_btn lc-mcomment-like' + (liked ? ' is-liked' : '') + '" data-docid="' + c.id + '" data-status="' + (liked ? 1 : 0) + '" data-label="' + lcEsc(lcCommentRecommendLabel) + '" data-formhash="' + lcCommentFormhash + '" onclick="docomment_recommend(' + c.id + ', this);return false;"><i class="dm-heart' + (liked ? '-fill' : '') + '" aria-hidden="true"></i> <span>' + (likes ? likes : lcEsc(lcCommentRecommendLabel)) + '</span></a>';
			html += '<a href="javascript:;" onclick="lcCommentForm(' + doid + ', ' + c.id + ', \'' + key + '\');return false;">{lang lc_215}</a>';
		} else if(c.id && parseInt(c.recomends) > 0) {
			html += '<span class="lc-mcomment-like"><i class="dm-heart" aria-hidden="true"></i> <span>' + parseInt(c.recomends) + '</span></span>';
		}
		if(c.can_delete) {
			html += '<a href="home.php?mod=spacecp&ac=doing&op=delete&doid=' + doid + '&docid=' + c.id + '&handlekey=doinghk_' + doid + '_' + c.id + '" class="dialog">{lang lc_233}</a>';
		}
		html += '</div>';
		html += '<div class="lc-mcomment-form" id="' + key + '_form_' + doid + '_' + c.id + '"></div>';
		html += '</div></div>';
		return html;
	}

	function lcRenderComments(data, doid, key, append) {
		var box = document.getElementById(key + 'dl' + doid);
		if(!box) {
			return;
		}
		var html = '';
		var list = data.list || [];
		for(var i = 0; i < list.length; i++) {
			var c = list[i];
			if(c.is_toggle) {
				html += '<div class="lc-mtoggle"><a href="javascript:;" class="lc-mtoggle-btn" data-root-id="' + c.root_id + '" data-count="' + c.hide_count + '" onclick="lcToggle(' + c.root_id + ');return false;"><span class="lc-toggle-icon">+</span><span class="lc-mtoggle-label">{lang lc_211}' + c.hide_count + '{lang lc_234}';
			} else {
				html += lcCommentItem(c, doid, key);
			}
		}
		if(append) {
			var more = box.querySelector('.lc-mcomment-more');
			if(more) {
				more.parentNode.removeChild(more);
			}
			box.insertAdjacentHTML('beforeend', html);
		} else {
			box.innerHTML = html;
		}
		if(data.total_pages > data.page) {
			var next = data.page + 1;
			box.insertAdjacentHTML('beforeend', '<div class="lc-mcomment-more"><a href="javascript:;" onclick="lcLoadMore(' + doid + ', \'' + key + '\', ' + next + ');return false;">{lang lc_236}</a></div>');
		}
		if(!append && (!list || !list.length)) {
			box.insertAdjacentHTML('beforeend', '<div class="lc-mcomment-empty">{lang lc_216}</div>');
		}
	}

	window.lcGetComments = function(doid, key, page, append) {
		var url = 'home.php?mod=spacecp&ac=doing&op=getcomment&handlekey=msg_' + doid + '&doid=' + doid + '&key=' + key + '&page_c=' + page;
		var xhr = new XMLHttpRequest();
		xhr.onreadystatechange = function() {
			if(xhr.readyState === 4) {
				var box = document.getElementById(key + 'dl' + doid);
				if(box) {
					box.removeAttribute('data-loading');
				}
				if(xhr.status === 200) {
					try {
						var data = JSON.parse(xhr.responseText);
						lcRenderComments(data, doid, key, append);
					} catch(e) {
						if(window.console) {
							console.error(e);
						}
					}
				}
			}
		};
		xhr.open('GET', url, true);
		xhr.send();
	};

	window.lcLoadMore = function(doid, key, page) {
		var box = document.getElementById(key + 'dl' + doid);
		if(box && box.getAttribute('data-loading') === '1') {
			return;
		}
		if(box) {
			box.setAttribute('data-loading', '1');
		}
		window.lcGetComments(doid, key, page, true);
	};

	window.lcCommentOpen = function(doid, key) {
		var box = document.getElementById(key + 'dl' + doid);
		if(box && box.innerHTML === '') {
			window.lcGetComments(doid, key, 1, false);
		}
		window.lcCommentForm(doid, 0, key);
		var replyBox = document.getElementById('lc-reply-' + doid);
		if(replyBox && replyBox.getAttribute('data-loaded') === '1') {
			replyBox.style.display = 'block';
		}
		var sec = document.getElementById('lc-mcomments-' + doid);
		if(sec) {
			var top = sec.getBoundingClientRect().top + window.pageYOffset - 64;
			window.scrollTo({top: top, behavior: 'smooth'});
		}
	};

	window.lcCommentForm = function(doid, docid, key, autofocus) {
		var id = docid > 0 ? (key + '_form_' + doid + '_' + docid) : ('lc-reply-' + doid);
		var box = document.getElementById(id);
		if(!box) {
			return;
		}
		if(box.getAttribute('data-loaded') === '1') {
			var visible = box.style.display !== 'none' && box.style.display !== '';
			box.style.display = visible ? 'none' : 'block';
			if(!visible) {
				var ta = box.querySelector('textarea');
				if(ta) {
					ta.focus();
				}
			}
			return;
		}
		var url = 'home.php?mod=spacecp&ac=doing&op=docomment&handlekey=msg_' + docid + '&doid=' + doid + '&docid=' + docid + '&key=' + key + '&fragment=1';
		var xhr = new XMLHttpRequest();
		xhr.onreadystatechange = function() {
			if(xhr.readyState === 4 && xhr.status === 200) {
				box.innerHTML = xhr.responseText;
				box.setAttribute('data-loaded', '1');
				box.style.display = 'block';
				var ta = box.querySelector('textarea');
				if(ta && autofocus !== false) {
					ta.focus();
				}
			}
		};
		xhr.open('GET', url, true);
		xhr.send();
	};

	window.lcToggle = function(root) {
		var items = document.querySelectorAll('.lc-mcomment[data-lc-hidden="1"][data-root-id="' + root + '"]');
		if(!items.length) {
			return;
		}
		var opening = items[0].classList.contains('is-hidden');
		for(var i = 0; i < items.length; i++) {
			items[i].classList.toggle('is-hidden', !opening);
		}
		var btn = document.querySelector('.lc-mtoggle-btn[data-root-id="' + root + '"]');
		if(btn) {
			var icon = btn.querySelector('.lc-toggle-icon');
			var label = btn.querySelector('.lc-mtoggle-label');
			if(icon) {
				icon.textContent = opening ? '−' : '+';
			}
			if(label) {
				label.textContent = opening ? '{lang lc_213}' : ('{lang lc_211}' + btn.getAttribute('data-count') + '{lang lc_212}');
			}
		}
	};

	<!--{if $lc_is_detail}-->
	document.addEventListener('DOMContentLoaded', function() {
		var lcDoid = '{$doid}';
		var lcKey = '{$key}';
		if(!lcDoid) {
			return;
		}
		window.lcGetComments(lcDoid, lcKey, 1, false);
		<!--{if $_G['uid'] && helper_access::check_module('doing')}-->
		window.lcCommentForm(lcDoid, 0, lcKey, false);
		<!--{/if}-->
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
			var wrap = document.getElementById('lc-reply-' + doid);
			if (wrap) {
				wrap.style.display = 'block';
			}
			var boxes = document.querySelectorAll('[id$="_form_' + doid + '_0"], #lc-reply-' + doid);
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
		}, 1200);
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
				location.href = 'member.php?mod=logging&action=login';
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
					showDialog(data && data.message ? data.message : doingArticleLang.failed, 'alert');
					return;
				}
				var html = '';
				if (data.payers && data.payers.length) {
					html += '<div class="doing_payers">';
					for (var i = 0; i < data.payers.length; i++) {
						var p = data.payers[i];
						html += '<div class="doing_payer"><a href="home.php?mod=space&uid=' + p.uid + '">'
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
				showDialog(doingArticleLang.failed, 'alert');
			});
	}
</script>

<!--{template common/footer}-->
