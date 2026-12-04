/* Vapor Hub theme scripts (no dependencies). */
(function () {
	'use strict';

	var settings = window.vhSettings || {};
	var body = document.body;
	var overlay = document.querySelector('.vh-overlay');
	var lastFocus = null;

	/* ---------- Drawers: menu, cart, filters ---------- */
	var panels = {
		menu: document.getElementById('vh-menu-drawer'),
		cart: document.getElementById('vh-cart-drawer'),
		filters: document.getElementById('vh-filters')
	};

	function openPanel(name) {
		var el = panels[name];
		if (!el) { return false; }
		closeAll();
		lastFocus = document.activeElement;
		el.classList.add('is-open');
		el.setAttribute('aria-hidden', 'false');
		if (overlay) { overlay.classList.add('is-visible'); }
		body.classList.add('vh-lock');
		var focusable = el.querySelector('button, a, input');
		if (focusable) { setTimeout(function () { focusable.focus(); }, 50); }
		return true;
	}

	function closeAll() {
		Object.keys(panels).forEach(function (k) {
			if (panels[k]) {
				panels[k].classList.remove('is-open');
				panels[k].setAttribute('aria-hidden', 'true');
			}
		});
		if (overlay) { overlay.classList.remove('is-visible'); }
		body.classList.remove('vh-lock');
	}

	document.addEventListener('click', function (e) {
		var opener = e.target.closest('[data-vh-open]');
		if (opener) {
			var name = opener.getAttribute('data-vh-open');
			// On the cart page or checkout there is no drawer: follow the link.
			if (openPanel(name)) { e.preventDefault(); }
			return;
		}
		if (e.target.closest('[data-vh-close]')) {
			e.preventDefault();
			closeAll();
			if (lastFocus) { lastFocus.focus(); }
		}
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { closeAll(); }
	});

	// Open the cart drawer after "Add to cart" (WooCommerce fires this through jQuery).
	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', function () {
			if (window.innerWidth > 0) { openPanel('cart'); }
		});
	}

	/* ---------- Mobile menu sub-menus ---------- */
	document.querySelectorAll('.vh-mobile-menu .menu-item-has-children').forEach(function (li) {
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'vh-sub-toggle';
		btn.setAttribute('aria-expanded', 'false');
		btn.setAttribute('aria-label', 'Show sub-menu');
		btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
		btn.addEventListener('click', function () {
			var open = li.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		li.insertBefore(btn, li.querySelector('.sub-menu'));
	});

	/* ---------- Sticky header shadow ---------- */
	var header = document.getElementById('vh-header');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 10); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
		var setH = function () { document.documentElement.style.setProperty('--vh-header-h', header.offsetHeight + 'px'); };
		window.addEventListener('resize', setH);
		setH();
	}

	/* ---------- Hero slider ---------- */
	document.querySelectorAll('[data-vh-hero]').forEach(function (hero) {
		var slides = hero.querySelectorAll('.vh-hero__slide');
		var dots = hero.querySelectorAll('.vh-hero__dot');
		if (slides.length < 2) { return; }
		var i = 0;
		var timer = null;

		var speed = settings.heroSpeed || 6000;
		hero.style.setProperty('--vh-hero-time', (speed / 1000) + 's');

		function go(n) {
			var old = slides[i];
			n = (n + slides.length) % slides.length;
			if (n === i) { return; }
			slides.forEach(function (s) { s.classList.remove('is-leaving'); });
			old.classList.remove('is-active');
			old.classList.add('is-leaving');
			setTimeout(function () { old.classList.remove('is-leaving'); }, 800);
			if (dots[i]) { dots[i].classList.remove('is-active'); }
			i = n;
			slides[i].classList.add('is-active');
			if (dots[i]) { dots[i].classList.add('is-active'); }
		}
		function start() {
			if (!settings.heroAuto) { return; }
			stop();
			void hero.offsetWidth; // restart the dot's progress fill
			hero.classList.add('is-playing');
			timer = setInterval(function () { go(i + 1); }, speed);
		}
		function stop() {
			hero.classList.remove('is-playing');
			if (timer) { clearInterval(timer); timer = null; }
		}

		var prev = hero.querySelector('.vh-hero__prev');
		var next = hero.querySelector('.vh-hero__next');
		if (prev) { prev.addEventListener('click', function () { go(i - 1); start(); }); }
		if (next) { next.addEventListener('click', function () { go(i + 1); start(); }); }
		dots.forEach(function (d, n) { d.addEventListener('click', function () { go(n); start(); }); });
		// Pause while a keyboard user is inside the slider or the tab is hidden.
		hero.addEventListener('focusin', stop);
		hero.addEventListener('focusout', function (e) { if (!hero.contains(e.relatedTarget)) { start(); } });
		document.addEventListener('visibilitychange', function () { if (document.hidden) { stop(); } else { start(); } });

		// Swipe on touch screens.
		var x0 = null;
		hero.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		hero.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 40) { go(dx < 0 ? i + 1 : i - 1); start(); }
			x0 = null;
		});

		// Play the first slide's entrance again once the 18+ popup is closed, so visitors see it.
		function replay() {
			var s = slides[i];
			s.classList.remove('is-active');
			void s.offsetWidth;
			s.classList.add('is-active');
			start();
		}
		document.addEventListener('vh:age-ok', replay);
		setTimeout(function () {
			if (!body.classList.contains('vh-age-open')) { start(); }
		}, 0);
	});

	/* ---------- Product carousels ---------- */
	document.querySelectorAll('[data-vh-carousel]').forEach(function (c) {
		var track = c.querySelector('.vh-carousel__track');
		var prev = c.querySelector('.vh-carousel__prev');
		var next = c.querySelector('.vh-carousel__next');
		if (!track) { return; }
		function update() {
			var max = track.scrollWidth - track.clientWidth - 2;
			if (prev) { prev.disabled = track.scrollLeft <= 2; }
			if (next) { next.disabled = track.scrollLeft >= max; }
		}
		function step(dir) {
			var item = track.querySelector('li');
			var w = item ? item.getBoundingClientRect().width + 20 : track.clientWidth / 2;
			track.scrollBy({ left: dir * w * Math.max(1, Math.floor(track.clientWidth / w)), behavior: 'smooth' });
		}
		if (prev) { prev.addEventListener('click', function () { step(-1); }); }
		if (next) { next.addEventListener('click', function () { step(1); }); }
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	});

	/* ---------- 18+ age gate ---------- */
	var gate = document.getElementById('vh-age');
	function getCookie(name) {
		var m = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
		return m ? decodeURIComponent(m[1]) : null;
	}
	function remembered() {
		if (getCookie('vh_age_ok') === '1') { return true; }
		try { return window.sessionStorage.getItem('vh_age_ok') === '1'; } catch (err) { return false; }
	}
	if (gate && settings.ageEnabled && !remembered()) {
		gate.hidden = false;
		body.classList.add('vh-age-open');
		var yes = gate.querySelector('[data-vh-age="yes"]');
		var no = gate.querySelector('[data-vh-age="no"]');
		if (yes) { setTimeout(function () { yes.focus(); }, 60); }
		gate.addEventListener('click', function (e) {
			var b = e.target.closest('[data-vh-age]');
			if (!b) { return; }
			if (b.getAttribute('data-vh-age') === 'yes') {
				var days = parseInt(settings.ageDays, 10) || 0;
				var cookie = 'vh_age_ok=1; path=/; SameSite=Lax';
				if (days > 0) { cookie += '; max-age=' + (days * 86400); }
				if (location.protocol === 'https:') { cookie += '; Secure'; }
				document.cookie = cookie;
				try { window.sessionStorage.setItem('vh_age_ok', '1'); } catch (err) { /* private mode */ }
				gate.hidden = true;
				body.classList.remove('vh-age-open');
				document.dispatchEvent(new CustomEvent('vh:age-ok'));
			} else {
				var denied = gate.querySelector('.vh-age__denied');
				if (denied) { denied.hidden = false; }
				gate.querySelectorAll('[data-vh-age]').forEach(function (x) { x.disabled = true; });
				setTimeout(function () { window.location.href = settings.ageExit || 'https://www.google.com/'; }, 1800);
			}
		});
		// Keep keyboard focus inside the popup.
		gate.addEventListener('keydown', function (e) {
			if (e.key !== 'Tab') { return; }
			var f = gate.querySelectorAll('button:not([disabled]), a[href]');
			if (!f.length) { return; }
			var first = f[0];
			var last = f[f.length - 1];
			if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
		});
	}
})();
