<?php exit('Access Denied');?>
<!--{template common/header}-->
<div id="pt" class="bm cl">
	<div class="z">
		<a href="./" class="nvhm" title="{lang homepage}">$_G['setting']['bbname']</a> <em>&rsaquo;</em>
		<a href="misc.php?mod=darkroom">{lang darkroom}</a>
	</div>
</div>

<div class="dr-page" id="darkroompage">
	<div class="dr-hero">
		<div class="dr-hero__text">
			<h1 class="dr-hero__title">{lang darkroom}</h1>
			<p class="dr-hero__desc">{lang darkroom_desc}</p>
		</div>
		<form id="darkroomSearchForm" class="dr-search" method="get" action="misc.php" role="search">
			<input type="hidden" name="mod" value="darkroom" />
			<label class="dr-sr" for="searchUsername">{lang darkroom_search_placeholder}</label>
			<input type="text" id="searchUsername" name="username" value="$usernamehtml" placeholder="{lang darkroom_search_placeholder}" class="dr-input" maxlength="30" autocomplete="off" />
			<button type="submit" class="dr-btn dr-btn--primary">{lang darkroom_search}</button>
			{if $username}<a href="misc.php?mod=darkroom" class="dr-btn dr-btn--ghost">{lang darkroom_search_clear}</a>{/if}
		</form>
	</div>

	<div class="dr-list" id="darkroomlist" role="list" aria-live="polite"
		data-l-time="{lang crime_dateline}" data-l-expire="{lang expire_dateline}">
	<!--{if $crimelist}-->
		<!--{loop $crimelist $crime}-->
		<div class="dr-item" role="listitem" id="$crime[domid]">
			<a class="dr-av" href="$crime[profileurl]" target="_blank" rel="noopener">
				<img src="$crime[avatar]" alt="$crime[username]" width="48" height="48" loading="lazy" />
			</a>
			<div class="dr-main">
				<div class="dr-line1">
					<a class="dr-name" href="$crime[profileurl]" target="_blank" rel="noopener">$crime[username]</a>
					<span class="dr-badge dr-badge--$crime[actionclass]">$crime[action]</span>
				</div>
				<p class="dr-reason">$crime[reason]</p>
				<div class="dr-meta">
					<span class="dr-meta__i"><span class="dr-meta__k">{lang crime_dateline}</span><time datetime="$crime[datetimeiso]" title="$crime[datetimetext]">$crime[dateline]</time></span>
					<span class="dr-meta__i"><span class="dr-meta__k">{lang expire_dateline}</span><span>$crime[groupexpiry]</span>{if $crime[remaintext]}<span class="dr-days{if $crime[expired]} dr-days--off{/if}">$crime[remaintext]</span>{/if}</span>
				</div>
			</div>
		</div>
		<!--{/loop}-->
	<!--{else}-->
		<div class="dr-empty" id="darkroomempty">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="10" rx="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
			<p class="dr-empty__t">{if $username}{lang darkroom_no_search_result}{else}{lang darkroom_no_users}{/if}</p>
			{if $username}<a href="misc.php?mod=darkroom" class="dr-btn dr-btn--ghost">{lang darkroom_search_clear}</a>{/if}
		</div>
	<!--{/if}-->
	</div>

	<!--{if $crimelist}-->
	<div class="dr-foot">
		{if $hasmore}
		<button type="button" class="dr-btn dr-btn--more" id="darkroommore" data-url="misc.php?mod=darkroom" data-cid="$cid"
			data-t-more="{lang darkroom_load_more}" data-t-loading="{lang darkroom_loading}" data-t-fail="{lang darkroom_load_fail}" data-t-end="{lang darkroom_no_more}">{lang darkroom_load_more}</button>
		{else}
		<p class="dr-foot__end" id="darkroomend">{lang darkroom_no_more}</p>
		{/if}
	</div>
	<!--{/if}-->
</div>

<script type="text/javascript">
(function() {
	var btn = document.getElementById('darkroommore');
	var list = document.getElementById('darkroomlist');
	if(!btn || !list) {
		return;
	}

	var endpoint = btn.getAttribute('data-url') || 'misc.php?mod=darkroom';
	var labelMore = btn.getAttribute('data-t-more') || '';
	var labelLoading = btn.getAttribute('data-t-loading') || '';
	var labelFail = btn.getAttribute('data-t-fail') || '';
	var labelTime = list.getAttribute('data-l-time') || '';
	var labelExpire = list.getAttribute('data-l-expire') || '';

	function build(item) {
		var row = document.createElement('div');
		row.className = 'dr-item';
		row.setAttribute('role', 'listitem');
		row.id = item.domid || ('darkroomuid_' + item.uid);

		var av = document.createElement('a');
		av.className = 'dr-av';
		av.href = item.profileurl;
		av.target = '_blank';
		av.rel = 'noopener';
		var img = document.createElement('img');
		img.src = item.avatar;
		img.alt = item.username;
		img.width = 48;
		img.height = 48;
		img.loading = 'lazy';
		av.appendChild(img);
		row.appendChild(av);

		var main = document.createElement('div');
		main.className = 'dr-main';

		var line = document.createElement('div');
		line.className = 'dr-line1';
		var name = document.createElement('a');
		name.className = 'dr-name';
		name.href = item.profileurl;
		name.target = '_blank';
		name.rel = 'noopener';
		name.textContent = item.username;
		line.appendChild(name);
		var badge = document.createElement('span');
		badge.className = 'dr-badge dr-badge--' + item.actionclass;
		badge.textContent = item.action;
		line.appendChild(badge);
		main.appendChild(line);

		var reason = document.createElement('p');
		reason.className = 'dr-reason';
		reason.textContent = item.reason;
		main.appendChild(reason);

		var meta = document.createElement('div');
		meta.className = 'dr-meta';
		var t = document.createElement('span');
		t.className = 'dr-meta__i';
		var tk = document.createElement('span');
		tk.className = 'dr-meta__k';
		tk.textContent = labelTime;
		var tv = document.createElement('time');
		tv.textContent = item.dateline;
		tv.setAttribute('datetime', item.datetimeiso);
		tv.setAttribute('title', item.datetimetext);
		t.appendChild(tk);
		t.appendChild(tv);
		meta.appendChild(t);
		var e = document.createElement('span');
		e.className = 'dr-meta__i';
		var ek = document.createElement('span');
		ek.className = 'dr-meta__k';
		ek.textContent = labelExpire;
		var ev = document.createElement('span');
		ev.textContent = item.groupexpiry;
		e.appendChild(ek);
		e.appendChild(ev);
		if(item.remaintext) {
			var en = document.createElement('span');
			en.className = 'dr-days' + (item.expired ? ' dr-days--off' : '');
			en.textContent = item.remaintext;
			e.appendChild(en);
		}
		meta.appendChild(e);
		main.appendChild(meta);
		row.appendChild(main);
		return row;
	}

	function showEnd() {
		var foot = btn.parentNode;
		var end = document.createElement('p');
		end.className = 'dr-foot__end';
		end.id = 'darkroomend';
		end.textContent = btn.getAttribute('data-t-end') || '';
		if(foot) {
			foot.removeChild(btn);
			foot.appendChild(end);
		}
	}

	btn.addEventListener('click', function() {
		if(btn.disabled) {
			return;
		}
		var cid = btn.getAttribute('data-cid') || '0';
		var url = new URL(endpoint, window.location.href);
		url.searchParams.set('cid', cid);
		url.searchParams.set('ajaxdata', 'json');
		url.searchParams.set('t', String(new Date().getTime()));

		btn.disabled = true;
		btn.textContent = labelLoading;

		fetch(url.toString(), {credentials: 'same-origin'})
			.then(function(res) {
				if(!res.ok) {
					throw new Error('HTTP ' + res.status);
				}
				return res.json();
			})
			.then(function(res) {
				var data = (res && res.data) || {};
				var items = data.list || [];
				var added = 0;
				var frag = document.createDocumentFragment();
				for(var i = 0; i < items.length; i++) {
					var domid = items[i].domid || ('darkroomuid_' + items[i].uid);
					if(document.getElementById(domid)) {
						continue;
					}
					frag.appendChild(build(items[i]));
					added++;
				}
				if(added) {
					var empty = document.getElementById('darkroomempty');
					if(empty && empty.parentNode) {
						empty.parentNode.removeChild(empty);
					}
					list.appendChild(frag);
				}
				btn.disabled = false;
				btn.textContent = labelMore;
				if(!data.hasmore) {
					showEnd();
				} else {
					btn.setAttribute('data-cid', data.next || cid);
				}
			})
			.catch(function() {
				btn.disabled = false;
				btn.textContent = labelFail;
				window.setTimeout(function() {
					if(!btn.disabled) {
						btn.textContent = labelMore;
					}
				}, 2500);
			});
	});
})();
</script>
<!--{template common/footer}-->
