/**
 * Dora Stratou theme: colour theme switch, mobile drawer, scroll reveal,
 * programme filter tabs. No dependencies.
 */
(function () {
	'use strict';

	var root = document.documentElement;

	/* ---------- Dark / light ---------- */
	function syncToggles() {
		var t = root.dataset.theme === 'light' ? 'light' : 'dark';
		document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', t === 'light' ? 'true' : 'false');
			var key = t === 'light' ? 'labelLight' : 'labelDark';
			var label = btn.querySelector('.theme-toggle__label');
			if (label) label.textContent = label.dataset[key];
			if (btn.dataset[key]) btn.setAttribute('aria-label', btn.dataset[key]);
		});
	}
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-theme-toggle]');
		if (!btn) return;
		var next = root.dataset.theme === 'light' ? 'dark' : 'light';
		root.dataset.theme = next;
		try { localStorage.setItem('ds-theme', next); } catch (err) {}
		syncToggles();
	});

	// No saved choice: keep following the device if it changes (falls back to dark).
	var site = root.dataset.themeDefault || 'system';
	if (site === 'system' && window.matchMedia) {
		window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', function (m) {
			var saved; try { saved = localStorage.getItem('ds-theme'); } catch (err) {}
			if (saved === 'dark' || saved === 'light') return;
			root.dataset.theme = m.matches ? 'light' : 'dark';
			syncToggles();
		});
	}
	syncToggles();

	/* ---------- Mobile drawer ---------- */
	var drawer = document.getElementById('drawer');
	var opener = document.querySelector('[data-drawer-open]');
	function openDrawer() {
		if (!drawer) return;
		drawer.hidden = false;
		root.classList.add('drawer-open');
		opener && opener.setAttribute('aria-expanded', 'true');
		var first = drawer.querySelector('[data-drawer-close]');
		first && first.focus();
	}
	function closeDrawer() {
		if (!drawer || drawer.hidden) return;
		drawer.hidden = true;
		root.classList.remove('drawer-open');
		opener && opener.setAttribute('aria-expanded', 'false');
		opener && opener.focus();
	}
	opener && opener.addEventListener('click', openDrawer);
	drawer && drawer.addEventListener('click', function (e) {
		if (e.target.closest('[data-drawer-close]')) closeDrawer();
		else if (e.target.closest('a[href^="#"]')) closeDrawer();
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') closeDrawer();
		// Keep Tab inside the open drawer.
		if (e.key === 'Tab' && drawer && !drawer.hidden) {
			var f = drawer.querySelectorAll('a[href], button:not([disabled]), input, select, textarea');
			if (!f.length) return;
			var a = f[0], z = f[f.length - 1];
			if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); }
			else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); }
		}
	});
	window.matchMedia('(min-width: 1000px)').addEventListener('change', function (m) {
		if (m.matches) closeDrawer();
	});

	/* ---------- Scroll reveal ---------- */
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var items = document.querySelectorAll('.rv');
	if (reduce || !('IntersectionObserver' in window)) {
		items.forEach(function (el) { el.classList.add('is-in'); });
	} else {
		var io = new IntersectionObserver(function (entries) {
			var batch = 0;
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				// Stagger siblings that enter together.
				entry.target.style.setProperty('--rv-delay', (batch++ * 0.08) + 's');
				entry.target.classList.add('is-in');
				io.unobserve(entry.target);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		items.forEach(function (el) { io.observe(el); });
	}

	/* ---------- Programme filter tabs (home) ----------
	   Tabs are links to the filtered archive; with JS they filter in place. */
	document.querySelectorAll('[data-filter-group]').forEach(function (group) {
		var list = document.getElementById(group.getAttribute('aria-controls'));
		if (!list) return;
		var empty = list.parentNode.querySelector('[data-filter-empty]');
		group.addEventListener('click', function (e) {
			var tab = e.target.closest('[data-filter]');
			if (!tab) return;
			e.preventDefault();
			var key = tab.dataset.filter;
			group.querySelectorAll('[data-filter]').forEach(function (t) {
				t.setAttribute('aria-pressed', t === tab ? 'true' : 'false');
			});
			var shown = 0;
			list.querySelectorAll('[data-kind]').forEach(function (row) {
				var on = key === 'all' || row.dataset.kind === key;
				row.hidden = !on;
				if (on) { shown++; row.classList.add('is-in'); }
			});
			if (empty) empty.hidden = shown > 0;
		});
	});

	/* ---------- Page sub-menu (People) ----------
	   Sticks under the header (its real height) and marks the section in view. */
	var subnav = document.querySelector('.subnav');
	var header = document.querySelector('.site-header');
	if (subnav && header) {
		var setTop = function () {
			var top = parseFloat(getComputedStyle(header).top) || 0;
			document.documentElement.style.setProperty('--head-h', (header.offsetHeight + top) + 'px');
		};
		setTop();
		window.addEventListener('resize', setTop);
		var links = Array.prototype.slice.call(subnav.querySelectorAll('a[href^="#"]'));
		var mark = function (id) {
			links.forEach(function (a) {
				var on = a.getAttribute('href') === '#' + id;
				if (on) { a.setAttribute('aria-current', 'location'); } else { a.removeAttribute('aria-current'); }
			});
		};
		if ('IntersectionObserver' in window) {
			var spy = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) { if (en.isIntersecting) mark(en.target.id); });
			}, { rootMargin: '-35% 0px -60% 0px' });
			links.forEach(function (a) {
				var sec = document.getElementById(a.getAttribute('href').slice(1));
				if (sec) spy.observe(sec);
			});
		}
	}
})();
