/**
 * "Find us" maps: square icon pins in the theme colour (a place sharing a spot
 * with another shows both icons in one pin), CARTO tiles that follow the dark /
 * light theme. Leaflet is bundled with the theme. One or more maps per page.
 */
(function () {
	'use strict';
	if (!window.L) return;
	document.querySelectorAll('.findus__map[data-pins]').forEach(setup);

	function setup(el) {
	var pins = [];
	try { pins = JSON.parse(el.dataset.pins || '[]'); } catch (e) { return; }
	if (!pins.length) return;

	var map = L.map(el, { scrollWheelZoom: false, zoomControl: true, attributionControl: true });
	map.attributionControl.setPrefix('<a href="https://leafletjs.com">Leaflet</a>');
	// CARTO needs a key since 25 Sep 2026; without one use OSM's own tiles,
	// tinted in CSS (.findus__map--osm) to sit in the dark / light theme.
	var key = el.dataset.cartoKey || '';
	var osm = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>';
	var attribution = key ? osm + ' &copy; <a href="https://carto.com/attributions">CARTO</a>' : osm;
	function tileUrl() {
		if (!key) return 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
		var style = document.documentElement.dataset.theme === 'light' ? 'light_all' : 'dark_all';
		return 'https://basemaps.cartocdn.com/rastertiles/' + style + '/{z}/{x}/{y}{r}.png?key=' + encodeURIComponent(key);
	}
	if (!key) el.classList.add('findus__map--osm');
	var tiles = L.tileLayer(tileUrl(), { attribution: attribution, maxZoom: 19 }).addTo(map);

	// Popup: place name plus the same Google Maps directions link as the list beside the map.
	function popup(p) {
		var box = document.createElement('div');
		box.className = 'findus__pop';
		var t = document.createElement('span');
		t.className = 'findus__pop-title';
		t.textContent = p.title;
		box.appendChild(t);
		if (p.dir) {
			var a = document.createElement('a');
			a.className = 'lnk';
			a.href = p.dir;
			a.target = '_blank';
			a.rel = 'noopener';
			a.textContent = el.dataset.dirLabel || 'Directions';
			if (el.dataset.dirHint) {
				var sr = document.createElement('span');
				sr.className = 'screen-reader-text';
				sr.textContent = ' (' + el.dataset.dirHint + ')';
				a.appendChild(sr);
			}
			box.appendChild(a);
		}
		return box;
	}

	var bounds = [];
	pins.forEach(function (p) {
		var icons = p.icons && p.icons.length ? p.icons : [String(p.n)];
		var w = 40 * icons.length;
		var html = '<span>' + icons.map(function (i) { return '<i>' + i + '</i>'; }).join('') + '</span>';
		var icon = L.divIcon({ className: 'pin', html: html, iconSize: [w, 40], iconAnchor: [w / 2, 46], popupAnchor: [0, -46] });
		var m = L.marker([p.lat, p.lng], { icon: icon, title: p.title, alt: p.title }).addTo(map);
		m.bindPopup(popup(p));
		bounds.push([p.lat, p.lng]);
		var item = el.parentNode.querySelector('.findus__item[data-pin="' + p.n + '"]');
		if (item) {
			item.addEventListener('mouseenter', function () { m.openPopup(); });
			item.addEventListener('focusin', function () { m.openPopup(); });
		}
	});
	if (bounds.length === 1) {
		map.setView(bounds[0], 16);
	} else {
		map.fitBounds(bounds, { padding: [56, 56], maxZoom: 16 });
		// One step wider than the tight fit, so every pin sits well inside the frame.
		map.setZoom(map.getZoom() - 1, { animate: false });
	}

	// Swap tiles when the colour theme changes.
	new MutationObserver(function () { tiles.setUrl(tileUrl()); })
		.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
	}
})();
