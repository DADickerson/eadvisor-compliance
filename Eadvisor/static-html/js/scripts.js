(function ($, root, undefined) {
	
	$(function () {
		
		'use strict';
		
		// DOM ready, take it away
		
	});
	
})(jQuery, this);
/* Keep the footer copyright year current */
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
});

/* Scroll-drawn line art
   Every <svg data-draw> draws its lines as you scroll. Each line uses its own
   length (so pieces finish together, with no gaps), drawing starts when the
   graphic enters the bottom of the screen and is always complete by the time
   it reaches the upper-middle of the screen (or the bottom of the page).
   Arrowheads fade in as the line finishes. */
(function () {
	'use strict';
	var START = 0.95;  // start drawing when the graphic's top is 95% down the screen
	var END   = 0.45;  // finished when its top reaches 45% down the screen

	function setup(svg) {
		var tips = [].slice.call(svg.querySelectorAll('[data-draw-tip], path[data-name="Path 234"]'));
		var lines = [].slice.call(svg.querySelectorAll('path, line, polyline, polygon, circle, ellipse, rect')).filter(function (el) {
			if (el.closest('clipPath, defs, mask')) return false;
			if (tips.some(function (t) { return t === el || t.contains(el); })) return false;
			var stroke = el.getAttribute('stroke') || getComputedStyle(el).stroke;
			return stroke && stroke !== 'none';
		}).map(function (el) {
			var len = 0;
			try { len = el.getTotalLength(); } catch (e) {}
			len = Math.ceil(len) + 2;
			el.style.strokeDasharray = len + ' ' + len;
			el.style.strokeDashoffset = len;
			return { el: el, len: len };
		});
		return { svg: svg, lines: lines, tips: tips };
	}

	function render(item, p) {
		item.lines.forEach(function (l) { l.el.style.strokeDashoffset = (l.len * (1 - p)).toFixed(1); });
		var t = Math.max(0, Math.min(1, (p - 0.85) / 0.15));
		item.tips.forEach(function (tip) { tip.style.opacity = t; });
	}

	function init() {
		var items = [].slice.call(document.querySelectorAll('svg[data-draw]')).map(setup);
		if (!items.length) return;
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var ticking = false;
		function update() {
			ticking = false;
			var vh = window.innerHeight;
			var atBottom = window.innerHeight + window.pageYOffset >= document.documentElement.scrollHeight - 2;
			items.forEach(function (item) {
				var r = item.svg.getBoundingClientRect();
				if (!r.width && !r.height) return;                 // hidden on this screen size
				var p = (vh * START - r.top) / (vh * (START - END));
				if (reduce || atBottom || r.bottom < 0) p = 1;     // never leave a line unfinished
				render(item, Math.max(0, Math.min(1, p)));
			});
		}
		function request() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', function () { items = items.map(function (i) { return setup(i.svg); }); request(); });
		window.addEventListener('load', request);
		update();
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();

/* Scroll reveals
   Elements with data-reveal="x:20;y:0;scale:1" fade and slide into place as
   they come up the screen, finishing well before they reach the middle, so
   content is never left invisible while you are looking at it. */
(function () {
	'use strict';
	var START = 0.98;  // begin when the element's top is 98% down the screen
	var END   = 0.70;  // fully shown when its top is 70% down the screen

	function init() {
		var items = [].slice.call(document.querySelectorAll('[data-reveal]')).map(function (el) {
			var o = { el: el, x: 0, y: 0, scale: 1 };
			el.getAttribute('data-reveal').split(';').forEach(function (pair) {
				var kv = pair.split(':'); if (kv.length === 2) o[kv[0].trim()] = parseFloat(kv[1]) || 0;
			});
			if (!o.scale) o.scale = 1;
			el.style.willChange = 'opacity, transform';
			return o;
		});
		if (!items.length) return;
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var ticking = false;
		function update() {
			ticking = false;
			var vh = window.innerHeight;
			var atBottom = window.innerHeight + window.pageYOffset >= document.documentElement.scrollHeight - 2;
			items.forEach(function (o) {
				var r = o.el.getBoundingClientRect();
				var p = (vh * START - r.top) / (vh * (START - END));
				if (reduce || atBottom || r.bottom < 0) p = 1;
				p = Math.max(0, Math.min(1, p));
				var e = 1 - Math.pow(1 - p, 3);   // ease-out
				o.el.style.opacity = e;
				o.el.style.transform = 'translate(' + (o.x * (1 - e)).toFixed(1) + 'px,' + (o.y * (1 - e)).toFixed(1) + 'px) scale(' + (o.scale + (1 - o.scale) * e).toFixed(3) + ')';
			});
		}
		function request() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', request);
		window.addEventListener('load', request);
		update();
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();

/* Spin on scroll
   <img data-spin="1"> turns clockwise as you scroll down, data-spin="-1" turns
   the other way. Change SPEED to make them spin faster or slower. */
(function () {
	'use strict';
	var SPEED = 0.35; // degrees of rotation per pixel scrolled
	function init() {
		var els = [].slice.call(document.querySelectorAll('[data-spin]'));
		if (!els.length) return;
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		els.forEach(function (el) { el.style.transformOrigin = '50% 50%'; el.style.willChange = 'transform'; });
		var ticking = false;
		function update() {
			ticking = false;
			var vh = window.innerHeight;
			els.forEach(function (el) {
				var r = el.getBoundingClientRect();
				var dir = parseFloat(el.getAttribute('data-spin')) || 1;
				var travelled = vh - r.top;                 // pixels scrolled since it entered the screen
				el.style.transform = 'rotate(' + (travelled * SPEED * dir).toFixed(1) + 'deg)';
			});
		}
		function request() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', request);
		update();
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
