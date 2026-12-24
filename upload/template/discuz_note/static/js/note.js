/* ==========================================================================
   discuz_note · 站点交互
   页头吸附 / 抽屉 / 用户菜单 / 阅读进度 / 文内目录
   无依赖，全部基于原生 API。
   ========================================================================== */
(function () {
	'use strict';

	var doc = document;
	var header = doc.getElementById('nb-header');
	var progress = doc.getElementById('nb-progress');

	/* 页头吸附 --------------------------------------------------------- */
	function onScrollHeader() {
		if (!header) {
			return;
		}
		if (window.pageYOffset > 6) {
			header.classList.add('is-stuck');
		} else {
			header.classList.remove('is-stuck');
		}
	}

	/* 侧边抽屉（移动端） ----------------------------------------------- */
	var burger = doc.querySelector('[data-nb-burger]');
	var sheet = doc.getElementById('nb-sheet');

	var setSheet = function (open) {
		doc.body.classList.toggle('nb-drawer-open', open);
		if (sheet) {
			sheet.setAttribute('aria-hidden', open ? 'false' : 'true');
		}
		if (burger) {
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		if (open && header) {
			header.classList.remove('is-search');
		}
	};

	if (burger && !sheet && header) {
		/* 桌面端：页头内的下拉抽屉 */
		burger.addEventListener('click', function () {
			var open = header.classList.toggle('is-open');
			header.classList.remove('is-search');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	if (burger && sheet) {
		burger.addEventListener('click', function () {
			setSheet(!doc.body.classList.contains('nb-drawer-open'));
		});
		var closers = doc.querySelectorAll('[data-nb-drawer-close]');
		for (var ci = 0; ci < closers.length; ci++) {
			closers[ci].addEventListener('click', function () {
				setSheet(false);
			});
		}
		var links = sheet.querySelectorAll('a');
		for (var li = 0; li < links.length; li++) {
			links[li].addEventListener('click', function () {
				setSheet(false);
			});
		}
		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && doc.body.classList.contains('nb-drawer-open')) {
				setSheet(false);
			}
		});
	}

	/* 移动端搜索开关 --------------------------------------------------- */
	var msearchBtn = doc.querySelector('[data-nb-msearch]');
	if (msearchBtn && header) {
		msearchBtn.addEventListener('click', function () {
			var open = header.classList.toggle('is-search');
			if (open && typeof setSheet === 'function') {
				setSheet(false);
			}
			if (open) {
				var input = header.querySelector('.nb-msearch input');
				if (input) {
					input.focus();
				}
			}
		});
	}

	/* 用户菜单 --------------------------------------------------------- */
	var user = doc.querySelector('[data-nb-user]');
	if (user) {
		var userBtn = user.querySelector('.nb-user__btn');
		if (userBtn) {
			userBtn.addEventListener('click', function (e) {
				e.preventDefault();
				var open = user.classList.toggle('is-open');
				userBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}
		doc.addEventListener('click', function (e) {
			if (!user.contains(e.target)) {
				user.classList.remove('is-open');
			}
		});
	}

	/* 阅读进度 --------------------------------------------------------- */
	var article = doc.querySelector('[data-nb-article]');
	if (progress && article) {
		var bar = progress.querySelector('span');
		var ticking = false;

		var updateProgress = function () {
			ticking = false;
			var rect = article.getBoundingClientRect();
			var start = window.pageYOffset + rect.top;
			var height = rect.height - window.innerHeight * 0.55;
			var passed = window.pageYOffset - start + window.innerHeight * 0.3;
			var ratio = height > 0 ? passed / height : 0;
			ratio = Math.max(0, Math.min(1, ratio));
			if (bar) {
				bar.style.width = (ratio * 100).toFixed(2) + '%';
			}
		};

		var requestTick = function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(updateProgress);
			}
		};

		window.addEventListener('scroll', requestTick, { passive: true });
		window.addEventListener('resize', requestTick);
		updateProgress();
	}

	/* 文内目录 --------------------------------------------------------- */
	var toc = doc.getElementById('nb-toc');
	if (toc && article) {
		var heads = article.querySelectorAll('h2, h3');
		var items = [];
		var used = {};

		var slug = function (text, index) {
			var base = (text || '').replace(/\s+/g, '-').replace(/[^\w\u4e00-\u9fa5-]/g, '').toLowerCase();
			if (!base) {
				base = 'section-' + index;
			}
			if (used[base]) {
				used[base] += 1;
				base = base + '-' + used[base];
			} else {
				used[base] = 1;
			}
			return base;
		};

		for (var i = 0; i < heads.length; i++) {
			var h = heads[i];
			if (!h.id) {
				h.id = slug(h.textContent, i);
			}
			var link = doc.createElement('a');
			link.href = '#' + h.id;
			link.className = 'nb-toc__link nb-toc__link--' + h.tagName.toLowerCase();
			link.textContent = h.textContent;
			var li = doc.createElement('li');
			li.appendChild(link);
			toc.appendChild(li);
			items.push({ el: h, link: link });
			h.style.scrollMarginTop = '90px';
		}

		if (items.length) {
			toc.parentNode.classList.add('is-ready');
		}

		if (items.length && 'IntersectionObserver' in window) {
			var active = null;
			var spy = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}
					var hit = null;
					for (var k = 0; k < items.length; k++) {
						if (items[k].el === entry.target) {
							hit = items[k];
							break;
						}
					}
					if (hit) {
						if (active) {
							active.link.classList.remove('is-active');
						}
						hit.link.classList.add('is-active');
						active = hit;
					}
				});
			}, { rootMargin: '-84px 0px -68% 0px', threshold: 0 });

			items.forEach(function (item) {
				spy.observe(item.el);
			});
		}
	}

	/* 正文图片懒加载与自适应 ------------------------------------------- */
	if (article) {
		var imgs = article.querySelectorAll('img');
		for (var j = 0; j < imgs.length; j++) {
			var img = imgs[j];
			if (!img.getAttribute('loading')) {
				img.setAttribute('loading', 'lazy');
			}
			if (!img.getAttribute('decoding')) {
				img.setAttribute('decoding', 'async');
			}
			img.addEventListener('load', function () {
				if (this.naturalWidth && this.naturalWidth < 260) {
					this.classList.add('is-small');
				}
			});
		}
	}

	/* ======================================================================
	   写作台：字数统计 / 状态提示 / 编辑器外观注入
	   ====================================================================== */
	var writeForm = doc.getElementById('ttHtmlEditor');
	if (writeForm) {
		var subjectInput = doc.getElementById('subject');
		var stateEl = doc.getElementById('nb-write-state');
		var sideStateEl = doc.getElementById('nb-side-state');
		var wordsEl = doc.getElementById('nb-write-words');
		var subjLenEl = doc.getElementById('nb-subject-len');
		var dirty = false;
		var submitting = false;

		var setState = function (text, flag) {
			[stateEl, sideStateEl].forEach(function (el) {
				if (el) {
					el.textContent = text;
					el.classList.toggle('is-dirty', !!flag);
				}
			});
		};

		var markDirty = function () {
			if (!dirty && !submitting) {
				dirty = true;
				setState('有未保存的修改', true);
			}
		};

		var updateSubjectLen = function () {
			if (subjectInput && subjLenEl) {
				subjLenEl.textContent = subjectInput.value.length;
			}
		};

		var editorFrame = doc.getElementById('uchome-ifrHtmlEditor');
		var contentDoc = null;

		var countWords = function () {
			var text = '';
			try {
				if (contentDoc && contentDoc.body) {
					text = contentDoc.body.innerText || '';
				}
			} catch (e) {
				text = '';
			}
			if (!text) {
				var holder = doc.getElementById('uchome-ttHtmlEditor');
				if (holder) {
					text = holder.value.replace(/<[^>]+>/g, '');
				}
			}
			if (wordsEl) {
				wordsEl.textContent = text.replace(/\s/g, '').length + ' 字';
			}
		};

		var cssBase = (window.SITEURL || '') + 'template/discuz_note/static/css/';
		var cssVer = '?v=20261124v';

		var linkCss = function (idoc, file, id) {
			if (!idoc || idoc.getElementById(id)) {
				return;
			}
			var link = idoc.createElement('link');
			link.id = id;
			link.rel = 'stylesheet';
			link.type = 'text/css';
			link.href = cssBase + file + cssVer;
			(idoc.head || idoc.documentElement).appendChild(link);
		};

		var syncEmptyState = function () {
			if (!contentDoc || !contentDoc.body) {
				return;
			}
			var body = contentDoc.body;
			var html = (body.innerHTML || '').replace(/<br\s*\/?>/gi, '').replace(/&nbsp;/gi, '').replace(/\s/g, '');
			var hasMedia = body.querySelector('img,hr,table,iframe,video');
			body.setAttribute('data-nb-empty', !html && !hasMedia ? '1' : '0');
		};

		var bindContent = function (idoc) {
			if (!idoc || idoc.__nbBound) {
				return;
			}
			idoc.__nbBound = 1;
			var refresh = function () {
				markDirty();
				syncEmptyState();
				setTimeout(countWords, 30);
			};
			idoc.addEventListener('input', refresh, true);
			idoc.addEventListener('keyup', refresh, true);
			idoc.addEventListener('paste', refresh, true);
			idoc.addEventListener('drop', refresh, true);
			idoc.addEventListener('mouseup', function () {
				setTimeout(countWords, 30);
			}, true);
		};

		var injectEditor = function () {
			if (!editorFrame) {
				return true;
			}
			var chrome = null;
			try {
				chrome = editorFrame.contentDocument || (editorFrame.contentWindow && editorFrame.contentWindow.document);
			} catch (e) {
				return false;
			}
			if (!chrome || !chrome.body) {
				return false;
			}
			if (!chrome.getElementById('nb-editor-boot')) {
				var boot = chrome.createElement('style');
				boot.id = 'nb-editor-boot';
				boot.textContent = 'html,body{background:transparent}.edTb{background:#faf7f1 !important;border-bottom:1px solid #e5ded1 !important}#divEditor{background:#fffdf9 !important}';
				(chrome.head || chrome.documentElement).appendChild(boot);
			}
			linkCss(chrome, 'note-editor.css', 'nb-editor-chrome');

			var inner = chrome.getElementById('HtmlEditor');
			if (!inner || !inner.contentDocument || !inner.contentDocument.body) {
				return false;
			}
			contentDoc = inner.contentDocument;
			linkCss(contentDoc, 'note-editor-content.css', 'nb-editor-content');
			bindContent(contentDoc);
			syncEmptyState();
			setTimeout(syncEmptyState, 400);
			if (!chrome.__nbMenuBound) {
				chrome.__nbMenuBound = 1;
				chrome.addEventListener('click', function (e) {
					try {
						var t = e.target;
						while (t && t.tagName !== 'A') {
							t = t.parentNode;
						}
						if (!t || !t.id) {
							return;
						}
						var map = {
							imgFontface: 'fontface',
							imgFontsize: 'fontsize',
							imgList: 'divList',
							imgInOut: 'divInOut',
							imgFontColor: 'dvForeColor'
						};
						var menuId = map[t.id];
						if (!menuId) {
							return;
						}
						var menu = chrome.getElementById(menuId);
						var bar = chrome.getElementById('dvToolbar');
						if (!menu || !bar) {
							return;
						}
						var wr = bar.getBoundingClientRect();
						var br = t.getBoundingClientRect();
						menu.style.left = Math.max(2, Math.round(br.left - wr.left)) + 'px';
					} catch (err) {
					}
				}, true);
			}
			return true;
		};

		if (editorFrame) {
			editorFrame.addEventListener('load', function () {
				setTimeout(injectEditor, 60);
				setTimeout(countWords, 200);
			});
			var tries = 0;
			var timer = window.setInterval(function () {
				tries++;
				if (injectEditor() || tries > 60) {
					window.clearInterval(timer);
				}
			}, 250);
			window.addEventListener('load', function () {
				setTimeout(injectEditor, 300);
			});
		}

		if (subjectInput) {
			subjectInput.addEventListener('input', function () {
				markDirty();
				updateSubjectLen();
			});
			updateSubjectLen();
		}
		countWords();
		setTimeout(countWords, 600);

		window.nbMarkSubmitting = function () {
			submitting = true;
			dirty = false;
			writeForm.setAttribute('data-submitting', '1');
			setState('正在发布…', false);
		};

		writeForm.addEventListener('keydown', function (e) {
			if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
				e.preventDefault();
				if (writeForm.requestSubmit) {
					writeForm.requestSubmit();
				}
			}
		});

		window.addEventListener('beforeunload', function (e) {
			if (dirty && !submitting) {
				e.preventDefault();
				e.returnValue = '';
			}
		});
	}

	/* 移动端横向导航兜底 -------------------------------------------------
	   .dhnavs_box / .dhnav_box 由模板里的 initdhnav() 交给 Swiper；
	   Swiper 未加载或初始化失败时，默认样式是 40px 高 + overflow:hidden，
	   超出部分会既看不到也滑不动 —— 这里退回原生横向滚动。 */
	var navBoxes = doc.querySelectorAll('.dhnavs_box, .dhnav_box');
	if (navBoxes.length) {
		for (var nb = 0; nb < navBoxes.length; nb++) {
			var box = navBoxes[nb];
			var host = box.querySelector('#dhnavs_li, #dhnav_li');
			var inited = host && (/swiper-(container-)?initialized/.test(host.className));
			if (inited) {
				continue;
			}
			box.style.overflowX = 'auto';
			box.style.overflowY = 'hidden';
			box.style.webkitOverflowScrolling = 'touch';
			if (host) {
				host.style.width = 'max-content';
				host.style.minWidth = '100%';
				host.style.display = 'flex';
				host.style.flexWrap = 'nowrap';
				var wrap = host.querySelector('.swiper-wrapper');
				if (wrap) {
					wrap.style.transform = 'none';
					wrap.style.width = 'auto';
				}
			}
		}
	}

	window.addEventListener('scroll', onScrollHeader, { passive: true });
	onScrollHeader();
})();
