/* Nikon Institute — mobile menu + hero slider. */
(function () {
	'use strict';

	// Mobile menu
	var burger = document.querySelector('.ni-burger');
	var mnav = document.getElementById('ni-mnav');
	if (burger && mnav) {
		burger.addEventListener('click', function () {
			var open = mnav.classList.toggle('is-open');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// Hero slider
	var hero = document.querySelector('[data-screen-label="Hero"]');
	if (!hero) return;
	var stage = hero.firstElementChild;
	var slides = Array.prototype.slice.call(stage.children, 0, 5).filter(function (el) { return el.querySelector('img'); });
	var dots = Array.prototype.slice.call(hero.querySelectorAll('button[aria-label^="Slide"]'));
	var fills = dots.map(function (b) { return b.querySelector('span span'); });
	var counter = hero.querySelector('span[dir="ltr"]');
	var caps = [];
	try { caps = JSON.parse(hero.getAttribute('data-ni-caps') || '[]'); } catch (e) {}
	var caption = dots.length ? dots[0].parentElement.nextElementSibling : null;
	var prev = hero.querySelector('button[aria-label="Previous slide"]');
	var next = hero.querySelector('button[aria-label="Next slide"]');
	var n = slides.length, i = 0, timer = null;
	if (!n) return;

	function show(k) {
		i = (k + n) % n;
		slides.forEach(function (s, j) {
			s.style.opacity = j === i ? '1' : '0';
			s.style.pointerEvents = j === i ? 'auto' : 'none';
			s.style.transform = j === i ? 'scale(1.09)' : 'scale(1)';
		});
		fills.forEach(function (f, j) {
			if (!f) return;
			f.style.transition = 'none';
			f.style.width = '0%';
			if (j === i) {
				void f.offsetWidth;
				f.style.transition = 'width 5s linear';
				f.style.width = '100%';
			}
		});
		if (counter && counter.firstChild) counter.firstChild.nodeValue = '0' + (i + 1) + ' ';
		if (caption && caps[i]) {
			var last = caption.lastChild;
			if (last && last.nodeType === 3) last.nodeValue = caps[i];
			else caption.appendChild(document.createTextNode(caps[i]));
		}
	}
	function start() { clearInterval(timer); timer = setInterval(function () { show(i + 1); }, 5000); }
	dots.forEach(function (d, j) { d.addEventListener('click', function () { show(j); start(); }); });
	if (prev) prev.addEventListener('click', function () { show(i - 1); start(); });
	if (next) next.addEventListener('click', function () { show(i + 1); start(); });
	requestAnimationFrame(function () { requestAnimationFrame(function () { show(0); start(); }); });
})();

/* v1.1 — donate box, copy buttons, book viewer, email chooser */
(function () {
	'use strict';
	function copyText(t, btn) {
		var done = function () { if (!btn) return; var old = btn.getAttribute('data-label') || btn.textContent; btn.setAttribute('data-label', old); var lbl = btn.querySelector('span') || btn; var prev = lbl.textContent; lbl.textContent = btn.getAttribute('data-done') || '✓'; setTimeout(function () { lbl.textContent = prev; }, 1600); };
		if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(t).then(done, done); }
		else { var a = document.createElement('textarea'); a.value = t; document.body.appendChild(a); a.select(); try { document.execCommand('copy'); } catch (e) {} a.remove(); done(); }
	}
	document.addEventListener('click', function (e) {
		var c = e.target.closest('.ni-copy');
		if (c) { copyText(c.getAttribute('data-copy'), c); }
	});

	// Donate
	var give = document.querySelector('.ni-give');
	if (give) {
		var freq = 'once', amt = 100;
		var fBtns = give.querySelectorAll('[data-freq]');
		var aBtns = give.querySelectorAll('[data-amt]');
		var other = give.querySelector('.ni-give__other input');
		var purpose = give.querySelector('.ni-give__purpose');
		var goTxt = give.querySelector('.ni-give__go-txt');
		var banks = document.getElementById('ni-banks');
		var sum = banks ? banks.querySelector('.ni-banks__sum') : null;
		var giftField = banks ? banks.querySelector('input[name="f_gift"]') : null;
		if (giftField) giftField.readOnly = true;
		var D = give.dataset;
		function label() { return '$' + amt + (freq === 'monthly' ? ' ' + D.month : ''); }
		function sync() {
			goTxt.textContent = D.donate + ' ' + label();
			var line = '$' + amt + ' · ' + (freq === 'monthly' ? D.monthly : D.once) + ' · ' + purpose.value;
			if (sum) sum.textContent = line;
			if (giftField) giftField.value = line;
		}
		fBtns.forEach(function (b) { b.addEventListener('click', function () { freq = b.getAttribute('data-freq'); fBtns.forEach(function (x) { var on = x === b; x.classList.toggle('is-on', on); x.setAttribute('aria-checked', on); }); sync(); }); });
		aBtns.forEach(function (b) { b.addEventListener('click', function () { amt = parseInt(b.getAttribute('data-amt'), 10); other.value = ''; aBtns.forEach(function (x) { var on = x === b; x.classList.toggle('is-on', on); x.setAttribute('aria-checked', on); }); sync(); }); });
		other.addEventListener('input', function () { var v = parseInt(other.value, 10); if (v > 0) { amt = v; aBtns.forEach(function (x) { x.classList.remove('is-on'); x.setAttribute('aria-checked', 'false'); }); sync(); } });
		purpose.addEventListener('change', sync);
		give.querySelector('.ni-give__go').addEventListener('click', function () {
			sync();
			if (!banks) return;
			banks.scrollIntoView({ behavior: 'smooth', block: 'start' });
			banks.classList.remove('is-flash'); void banks.offsetWidth; banks.classList.add('is-flash');
		});
		sync();
	}

	// Book viewer
	var viewer = document.querySelector('.ni-viewer');
	if (viewer) {
		var frame = viewer.querySelector('.ni-viewer__frame');
		var vt = viewer.querySelector('.ni-viewer__title');
		var vdl = viewer.querySelector('.ni-viewer__dl');
		var close = function () { viewer.hidden = true; frame.src = 'about:blank'; var pg = viewer.querySelector('.ni-viewer__pages'); if (pg) { pg.innerHTML = ''; } document.documentElement.style.overflow = ''; };
		document.addEventListener('click', function (e) {
			var b = e.target.closest('[data-pdf]');
			if (!b) return;
			var url = b.getAttribute('data-pdf');
			var dir = b.getAttribute('data-pages'), count = parseInt(b.getAttribute('data-count') || '0', 10);
			var small = window.matchMedia('(max-width: 900px)').matches;
			vt.textContent = b.getAttribute('data-title') || '';
			vdl.href = url;
			// Phones and tablets cannot show a PDF inside a page, so show the pre-rendered pages instead.
			var pages = viewer.querySelector('.ni-viewer__pages');
			if (small && dir && count) {
				if (!pages) { pages = document.createElement('div'); pages.className = 'ni-viewer__pages'; viewer.appendChild(pages); }
				var html = '';
				for (var i = 1; i <= count; i++) {
					var n = (count > 9 && i < 10 ? '0' : '') + i;
					html += '<figure class="ni-viewer__page"><img src="' + dir + '/p-' + n + '.jpg" alt="Page ' + i + '" loading="' + (i < 3 ? 'eager' : 'lazy') + '"><figcaption>' + i + ' / ' + count + '</figcaption></figure>';
				}
				pages.innerHTML = html; pages.scrollTop = 0; pages.hidden = false; frame.hidden = true; frame.src = 'about:blank';
			} else if (small) {
				window.open(url, '_blank', 'noopener'); return;
			} else {
				if (pages) { pages.hidden = true; pages.innerHTML = ''; }
				frame.hidden = false; frame.src = url + '#view=FitH';
			}
			viewer.hidden = false; document.documentElement.style.overflow = 'hidden';
		});
		viewer.querySelector('.ni-viewer__close').addEventListener('click', close);
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !viewer.hidden) close(); });
	}

	// Email chooser for every mailto link
	var box = document.querySelector('.ni-mailbox');
	if (box) {
		var addrEl = box.querySelector('.ni-mailbox__addr');
		var current = '';
		var shut = function () { box.hidden = true; };
		document.addEventListener('click', function (e) {
			var a = e.target.closest('a[href^="mailto:"]');
			if (!a || box.contains(a)) return;
			e.preventDefault();
			current = a.getAttribute('href').replace(/^mailto:/, '').split('?')[0];
			addrEl.textContent = current;
			var to = encodeURIComponent(current);
			box.querySelector('[data-kind="gmail"]').href = 'https://mail.google.com/mail/?view=cm&fs=1&to=' + to;
			box.querySelector('[data-kind="outlook"]').href = 'https://outlook.live.com/mail/0/deeplink/compose?to=' + to;
			box.querySelector('[data-kind="mailto"]').href = 'mailto:' + current;
			box.hidden = false;
		});
		box.addEventListener('click', function (e) {
			if (e.target === box || e.target.closest('.ni-mailbox__x')) { shut(); return; }
			var cp = e.target.closest('[data-kind="copy"]');
			if (cp) { copyText(current, cp); return; }
			if (e.target.closest('.ni-mailbox__opt')) setTimeout(shut, 150);
		});
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) shut(); });
	}
})();

/* v1.3 — article enhancements: TOC, progress, drop cap, lists, pull quote */
(function () {
	'use strict';
	var art = document.querySelector('.ni-article');
	if (!art) return;
	var bar = document.querySelector('.ni-progress span');
	function progress() {
		var r = art.getBoundingClientRect(), h = art.offsetHeight - window.innerHeight * 0.6;
		var p = Math.min(1, Math.max(0, -r.top / Math.max(1, h)));
		if (bar) bar.style.width = (p * 100).toFixed(1) + '%';
	}
	window.addEventListener('scroll', progress, { passive: true }); progress();
	// drop cap on first real paragraph
	var paras = art.querySelectorAll('p');
	for (var i = 0; i < paras.length; i++) { var p = paras[i]; if (!p.className && p.textContent.trim().length > 140) { p.classList.add('ni-dropcap'); break; } }
	// lists: short items -> chips, long items -> numbered steps
	art.querySelectorAll('ol').forEach(function (ol) {
		var items = ol.querySelectorAll(':scope > li'); var max = 0;
		items.forEach(function (li) { max = Math.max(max, li.textContent.trim().length); });
		ol.classList.add(max < 60 ? 'ni-chips' : 'ni-steps');
	});
	// closing statement -> pull quote
	var ps = art.querySelectorAll('p');
	if (ps.length) { var last = ps[ps.length - 1], st = last.querySelector('strong'); if (st && st.textContent.trim() === last.textContent.trim() && last.textContent.length > 60) last.classList.add('ni-pull'); }
	// table of contents
	var hs = art.querySelectorAll('h2'), toc = document.querySelector('.ni-toc'), list = toc ? toc.querySelector('ol') : null;
	if (toc && list && hs.length > 2) {
		var links = [];
		hs.forEach(function (h, n) {
			if (!h.id) h.id = 'section-' + (n + 1);
			var li = document.createElement('li'), a = document.createElement('a');
			a.href = '#' + h.id; a.textContent = h.textContent.replace(/:.*$/, '');
			li.appendChild(a); list.appendChild(li); links.push(a);
		});
		toc.hidden = false;
		var spy = function () {
			var cur = 0; hs.forEach(function (h, n) { if (h.getBoundingClientRect().top < 160) cur = n; });
			links.forEach(function (a, n) { a.classList.toggle('is-active', n === cur); });
		};
		window.addEventListener('scroll', spy, { passive: true }); spy();
	}
	// copy-link button feedback
	document.addEventListener('click', function (e) { var b = e.target.closest('.ni-share__copy'); if (b) { b.classList.add('is-done'); setTimeout(function () { b.classList.remove('is-done'); }, 1600); } });
})();

/* v1.3.1 — numeric bars in article tables */
(function () {
  document.querySelectorAll('.ni-article table').forEach(function (t) {
    var rows = Array.prototype.slice.call(t.querySelectorAll('tbody tr'));
    if (!rows.length) return;
    var data = rows.map(function (r) { var c = r.cells[r.cells.length - 1]; return { r: r, c: c, v: c ? parseFloat(c.textContent.trim()) : NaN }; });
    var body = data.filter(function (d) { return !/total|wadar|المجموع|الإجمالي/i.test(d.r.cells[0].textContent); });
    if (body.length < 2 || body.some(function (d) { return isNaN(d.v) || !/^\d+(\.\d+)?$/.test(d.c.textContent.trim()); })) return;
    var max = Math.max.apply(null, body.map(function (d) { return d.v; })) || 1;
    body.forEach(function (d) {
      var n = d.c.textContent.trim();
      d.c.innerHTML = '<span class="ni-bar"><span class="ni-bar__n">' + n + '</span><span class="ni-bar__t"><span class="ni-bar__f" data-w="' + (d.v / max * 100).toFixed(1) + '"></span></span></span>';
    });
    var fill = function () { t.querySelectorAll('.ni-bar__f').forEach(function (f) { f.style.width = f.getAttribute('data-w') + '%'; }); };
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (e) { if (e[0].isIntersecting) { fill(); io.disconnect(); } }, { threshold: .3 });
      io.observe(t);
    } else fill();
  });
})();

/* v1.5 — Mega menu */
(function () {
	var header = document.querySelector('.ni-header.ni-has-mega');
	if (!header) return;
	var panels = Array.prototype.slice.call(header.querySelectorAll('.ni-mega'));
	if (!panels.length) return;
	var veil = document.createElement('div');
	veil.className = 'ni-mega-veil';
	document.body.appendChild(veil);
	var current = null;
	var desktop = function () { return window.matchMedia('(min-width: 1200px)').matches; };
	function lazy(panel) {
		panel.querySelectorAll('img[data-src]').forEach(function (im) { im.src = im.getAttribute('data-src'); im.removeAttribute('data-src'); });
	}
	function place(panel, li) {
		var r = li.getBoundingClientRect();
		panel.style.setProperty('--ni-caret', (r.left + r.width / 2 - panel.getBoundingClientRect().left) + 'px');
	}
	function close() {
		if (!current) return;
		current.panel.classList.remove('is-open');
		current.panel.hidden = true;
		current.li.classList.remove('is-mega-open');
		current.a.setAttribute('aria-expanded', 'false');
		veil.classList.remove('is-on');
		current = null;
	}
	function open(entry) {
		if (current && current.panel === entry.panel) return;
		close();
		lazy(entry.panel);
		entry.panel.hidden = false;
		place(entry.panel, entry.li);
		entry.panel.classList.add('is-open');
		entry.li.classList.add('is-mega-open');
		entry.a.setAttribute('aria-expanded', 'true');
		veil.classList.add('is-on');
		current = entry;
	}
	var entries = panels.map(function (panel) {
		var li = document.getElementById(panel.getAttribute('data-for'));
		if (!li) return null;
		var a = li.querySelector(':scope > a');
		var e = { panel: panel, li: li, a: a };
		a.setAttribute('aria-haspopup', 'true');
		a.setAttribute('aria-expanded', 'false');
		a.setAttribute('aria-controls', panel.id);
		a.addEventListener('click', function (ev) {
			if (!desktop()) return;
			ev.preventDefault();
			if (current && current.panel === panel) close(); else open(e);
		});
		li.addEventListener('mouseenter', function () { if (current && current.panel !== panel && desktop()) open(e); });
		// panes
		var items = panel.querySelectorAll('.ni-mega__item');
		function activate(i) {
			panel.querySelectorAll('[data-pane]').forEach(function (el) { el.classList.toggle('is-active', el.getAttribute('data-pane') === i); });
		}
		items.forEach(function (it) {
			it.addEventListener('mouseenter', function () { activate(it.getAttribute('data-pane')); });
			it.addEventListener('focus', function () { activate(it.getAttribute('data-pane')); });
		});
		return e;
	}).filter(Boolean);
	veil.addEventListener('click', close);
	// Buttons elsewhere on the page that open a header menu (e.g. "Explore the core programmes").
	document.addEventListener('click', function (ev) {
		var b = ev.target.closest && ev.target.closest('[data-ni-open-mega]');
		if (!b || !desktop()) return;
		var hit = entries.filter(function (en) { return en.a.href === b.href; })[0];
		if (!hit) return;
		ev.preventDefault();
		ev.stopPropagation();
		open(hit);
		hit.a.focus({ preventScroll: true });
	}, true);
	document.addEventListener('click', function (ev) {
		if (current && !current.panel.contains(ev.target) && !current.li.contains(ev.target)) close();
	});
	document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape' && current) { var a = current.a; close(); a.focus(); } });
	window.addEventListener('resize', function () { if (current) { if (!desktop()) close(); else place(current.panel, current.li); } });
})();

/* v1.5 — simple lightbox */
(function () {
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('[data-ni-lightbox]');
		if (!a) return;
		e.preventDefault();
		var box = document.createElement('div');
		box.className = 'ni-lightbox';
		box.innerHTML = '<img alt=""><button type="button" aria-label="Close">×</button>';
		box.querySelector('img').src = a.getAttribute('href');
		var shut = function () { box.remove(); document.removeEventListener('keydown', esc); };
		var esc = function (ev) { if (ev.key === 'Escape') shut(); };
		box.addEventListener('click', shut);
		document.addEventListener('keydown', esc);
		document.body.appendChild(box);
	});
})();

/* v2.0 — Somali coast map: zones list <-> map */
(function () {
	var map = document.querySelector('.nh-map');
	if (!map) return;
	var btns = Array.prototype.slice.call(document.querySelectorAll('.nh-zone'));
	function set(n, focusList) {
		map.setAttribute('data-active', n);
		btns.forEach(function (b) {
			var on = b.getAttribute('data-zone') === String(n);
			b.classList.toggle('is-active', on);
			b.setAttribute('aria-expanded', on ? 'true' : 'false');
			if (on && focusList) b.focus({ preventScroll: true });
		});
	}
	btns.forEach(function (b) {
		b.addEventListener('click', function () { set(b.getAttribute('data-zone')); });
		b.addEventListener('mouseenter', function () { map.setAttribute('data-active', b.getAttribute('data-zone')); });
	});
	var list = document.querySelector('.nh-zones');
	if (list) list.addEventListener('mouseleave', function () {
		var a = document.querySelector('.nh-zone.is-active');
		if (a) map.setAttribute('data-active', a.getAttribute('data-zone'));
	});
	map.querySelectorAll('.ni-map__badge, .ni-map__zone').forEach(function (el) {
		el.style.cursor = 'pointer';
		el.addEventListener('click', function () { set(el.getAttribute('data-zone')); });
		el.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); set(el.getAttribute('data-zone'), true); } });
	});
})();

/* v3.0 — Parallax ocean home: parallax layers, reveals, depth gauge, bubbles */
(function () {
	var root = document.getElementById('nh');
	if (!root) return;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var rtl = document.documentElement.dir === 'rtl';

	// reveal
	var rv = root.querySelectorAll('.nh-rv');
	if ('IntersectionObserver' in window && !reduce) {
		var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } }); }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
		rv.forEach(function (el) { io.observe(el); });
	} else rv.forEach(function (el) { el.classList.add('is-in'); });

	// bubbles + marine snow
	if (!reduce) {
		var b = root.querySelector('.nh-bubbles'), s = root.querySelector('.nh-snow'), i, el;
		if (b) for (i = 0; i < 26; i++) { el = document.createElement('i'); el.style.cssText = 'left:' + (Math.random() * 100).toFixed(1) + '%;--s:' + (4 + Math.random() * 14).toFixed(0) + 'px;--t:' + (9 + Math.random() * 12).toFixed(1) + 's;--dl:-' + (Math.random() * 20).toFixed(1) + 's'; b.appendChild(el); }
		if (s) for (i = 0; i < 60; i++) { el = document.createElement('i'); el.style.cssText = 'left:' + (Math.random() * 100).toFixed(1) + '%;top:' + (40 + Math.random() * 58).toFixed(1) + '%;--s:' + (1 + Math.random() * 2.5).toFixed(1) + 'px;--t:' + (10 + Math.random() * 14).toFixed(1) + 's;--dl:-' + (Math.random() * 20).toFixed(1) + 's'; s.appendChild(el); }
	}

	// counters
	var counters = root.querySelectorAll('[data-count]');
	if (!reduce) counters.forEach(function (c) {
		var end = +c.getAttribute('data-count'), t0 = null;
		c.textContent = '0';
		function step(ts) { if (!t0) t0 = ts; var p = Math.min(1, (ts - t0) / 1600), e = 1 - Math.pow(1 - p, 3); c.textContent = Math.round(end * e).toLocaleString('en-US'); if (p < 1) requestAnimationFrame(step); }
		setTimeout(function () { requestAnimationFrame(step); }, 300);
	});

	// parallax + gauge
	var layers = Array.prototype.slice.call(root.querySelectorAll('[data-px]'));
	var sections = Array.prototype.slice.call(root.querySelectorAll('[data-depth]'));
	var gauge = root.querySelector('.nh-gauge'), gm = gauge && gauge.querySelector('.nh-gauge__m'), gz = gauge && gauge.querySelector('.nh-gauge__z'), gf = gauge && gauge.querySelector('.nh-gauge__fill');
	var ocean = root.querySelector('.nh-ocean');
	var ticking = false, scale = window.innerWidth < 760 ? 0.45 : 1;
	function frame() {
		ticking = false;
		var vh = window.innerHeight;
		if (!reduce) layers.forEach(function (el) {
			var host = el.parentElement.getBoundingClientRect();
			if (host.bottom < -200 || host.top > vh + 200) return;
			var c = host.top + host.height / 2 - vh / 2;
			var off = c * parseFloat(el.getAttribute('data-px')) * scale, lim = el.hasAttribute('data-px-free') ? 9999 : 140;
			el.style.transform = 'translate3d(0,' + Math.max(-lim, Math.min(lim, off)).toFixed(1) + 'px,0)';
		});
		if (!gauge) return;
		var cur = null, mid = vh * 0.45;
		for (var k = 0; k < sections.length; k++) { var r = sections[k].getBoundingClientRect(); if (r.top <= mid) cur = sections[k]; }
		var y = window.scrollY, docH = root.offsetHeight + root.offsetTop - vh;
		gauge.classList.toggle('is-on', y > vh * 0.6 && y < docH);
		if (cur) {
			var d = +cur.getAttribute('data-depth');
			gm.textContent = d.toLocaleString('en-US') + ' m';
			gz.textContent = cur.getAttribute('data-zone-name');
		}
		var or = ocean ? ocean.getBoundingClientRect() : null;
		gauge.classList.toggle('is-deep', !!(or && or.top < mid));
		gf.style.setProperty('--p', Math.max(0, Math.min(100, (y - root.offsetTop) / Math.max(1, docH - root.offsetTop) * 100)).toFixed(1) + '%');
	}
	function req() { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }
	window.addEventListener('scroll', req, { passive: true });
	window.addEventListener('resize', function () { scale = window.innerWidth < 760 ? 0.45 : 1; req(); });
	frame();
})();

/* v3.1 — hero slideshow */
(function () {
	var hero = document.querySelector('.nh-hero');
	if (!hero) return;
	var slides = hero.querySelectorAll('.nh-slide'), dots = hero.querySelectorAll('.nh-dot'), place = hero.querySelector('.nh-hero__place');
	if (slides.length < 2) return;
	var cur = 0, timer = null, DUR = 7000, reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	hero.style.setProperty('--dur', DUR / 1000 + 's');
	function go(n) {
		cur = (n + slides.length) % slides.length;
		slides.forEach(function (s, i) { s.classList.toggle('is-on', i === cur); });
		dots.forEach(function (d, i) { d.classList.toggle('is-on', i === cur); d.setAttribute('aria-selected', i === cur ? 'true' : 'false'); var b = d.querySelector('.nh-dot__bar i'); if (b) { b.style.animation = 'none'; void b.offsetWidth; b.style.animation = ''; } });
		if (place) {
			place.classList.add('is-fading');
			setTimeout(function () { var d = dots[cur]; place.querySelector('span').textContent = d.getAttribute('data-place'); place.querySelector('small').textContent = d.getAttribute('data-credit'); place.classList.remove('is-fading'); }, 400);
		}
		var nx = slides[(cur + 1) % slides.length].querySelector('img');
		if (nx && nx.loading === 'lazy') nx.loading = 'eager';
		restart();
	}
	function restart() { clearTimeout(timer); if (!reduce && !hero.classList.contains('is-paused')) timer = setTimeout(function () { go(cur + 1); }, DUR); }
	dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.getAttribute('data-i')); }); });
	var dw = hero.querySelector('.nh-dots'); if (dw) dw.addEventListener('mouseenter', function () { hero.classList.add('is-paused'); clearTimeout(timer); });
	if (dw) dw.addEventListener('mouseleave', function () { hero.classList.remove('is-paused'); restart(); });
	document.addEventListener('visibilitychange', function () { if (document.hidden) clearTimeout(timer); else restart(); });
	var first = slides[1].querySelector('img'); if (first) first.loading = 'eager';
	restart();
})();
