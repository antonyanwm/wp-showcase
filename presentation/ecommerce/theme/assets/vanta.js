(function () {
	'use strict';
	var doc = document.documentElement;
	doc.classList.add('js');

	/* Header: solid after scroll, hide announcement offset */
	var header = document.getElementById('v-header');
	function onScroll() {
		var y = window.scrollY || 0;
		if (header) header.classList.toggle('is-solid', y > 40);
		var media = document.querySelector('[data-parallax] img');
		if (media && y < window.innerHeight * 1.2) {
			media.style.transform = 'translate3d(0,' + (y * 0.18).toFixed(1) + 'px,0) scale(' + (1.06 + y * 0.00012).toFixed(4) + ')';
		}
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Mobile menu */
	var burger = document.querySelector('.v-burger');
	if (burger) {
		burger.addEventListener('click', function () {
			var open = document.body.classList.toggle('v-menu-open');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') document.body.classList.remove('v-menu-open');
		});
	}

	/* Scroll reveal */
	var items = [].slice.call(document.querySelectorAll('.reveal'));
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					en.target.classList.add('is-in');
					io.unobserve(en.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
		items.forEach(function (el, i) {
			if (el.classList.contains('v-card') && !el.style.getPropertyValue('--d')) {
				el.style.setProperty('--d', (i % 4) * 90 + 'ms');
			}
			io.observe(el);
		});
		/* Safety net: never leave content hidden. */
		setTimeout(function () {
			items.forEach(function (el) {
				var r = el.getBoundingClientRect();
				if (r.top < window.innerHeight) el.classList.add('is-in');
			});
		}, 1200);
	} else {
		items.forEach(function (el) { el.classList.add('is-in'); });
	}
	window.addEventListener('load', function () { document.body.classList.add('is-loaded'); });
	setTimeout(function () { document.body.classList.add('is-loaded'); }, 1500);

	/* Size pills built from the WooCommerce variation <select> */
	[].slice.call(document.querySelectorAll('.variations_form .variations select')).forEach(function (select) {
		var wrap = document.createElement('div');
		wrap.className = 'v-pills';
		function build() {
			wrap.innerHTML = '';
			[].slice.call(select.options).forEach(function (opt) {
				if (!opt.value) return;
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'v-pill' + (opt.value === select.value ? ' is-active' : '');
				b.textContent = opt.textContent;
				b.disabled = opt.disabled;
				b.addEventListener('click', function () {
					select.value = select.value === opt.value ? '' : opt.value;
					if (window.jQuery) { window.jQuery(select).trigger('change'); }
					else { select.dispatchEvent(new Event('change', { bubbles: true })); }
					build();
				});
				wrap.appendChild(b);
			});
		}
		select.classList.add('v-select-hidden');
		select.parentNode.insertBefore(wrap, select);
		build();
		if (window.jQuery) {
			window.jQuery(select).closest('form').on('woocommerce_update_variation_values reset_data', function () {
				setTimeout(build, 0);
			});
		}
	});
})();
