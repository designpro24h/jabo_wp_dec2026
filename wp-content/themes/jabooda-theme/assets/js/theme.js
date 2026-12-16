/**
 * Jabooda Theme front-end behaviour (Bootstrap handles tabs + off-canvas).
 */
(function () {
	'use strict';

	// Expand / Collapse: toggles .is-expanded on the closest .js-expandable.
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.js-expand');
		if (!btn) {
			return;
		}
		var box = btn.closest('.js-expandable');
		if (!box) {
			return;
		}
		var open = !box.classList.contains('is-expanded');
		box.classList.toggle('is-expanded', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
	});

	// "Why choose" cards: click / Enter shows the full text.
	function toggleWhy(card) {
		var open = !card.classList.contains('is-open');
		card.classList.toggle('is-open', open);
		card.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	document.addEventListener('click', function (e) {
		var card = e.target.closest('.js-why');
		if (card && !e.target.closest('a')) {
			toggleWhy(card);
		}
	});
	document.addEventListener('keydown', function (e) {
		if ((e.key === 'Enter' || e.key === ' ') && e.target.classList && e.target.classList.contains('js-why')) {
			e.preventDefault();
			toggleWhy(e.target);
		}
	});

	// Sliders: dots + arrows over a natively scrolling track.
	function initSlider(slider) {
		var track = slider.querySelector('.jb-slider__track');
		var dotsBox = slider.querySelector('.jb-slider__dots');
		var prev = slider.querySelector('.jb-slider__arrow--prev');
		var next = slider.querySelector('.jb-slider__arrow--next');
		if (!track) {
			return;
		}
		if (slider.jbBuild) {
			slider.jbBuild();
			return;
		}
		function pages() {
			var w = track.clientWidth || 1;
			return Math.max(1, Math.ceil((track.scrollWidth - 4) / w));
		}
		function current() {
			var w = track.clientWidth || 1;
			var max = track.scrollWidth - w;
			if (max <= 0) {
				return 0;
			}
			if (track.scrollLeft >= max - 4) {
				return pages() - 1;
			}
			return Math.round(track.scrollLeft / w);
		}
		var loop = slider.hasAttribute('data-loop');
		function go(i) {
			var w = track.clientWidth;
			if (loop) {
				var n = pages();
				i = (i % n + n) % n;
			}
			track.scrollTo({ left: Math.max(0, Math.min(i * w, track.scrollWidth - w)), behavior: 'smooth' });
		}
		function build() {
			var n = pages();
			slider.classList.toggle('is-scrollable', n > 1);
			if (dotsBox) {
				dotsBox.innerHTML = '';
				if (n > 1) {
					for (var i = 0; i < n; i++) {
						var b = document.createElement('button');
						b.type = 'button';
						b.className = 'jb-slider__dot';
						b.setAttribute('aria-label', 'Slide ' + (i + 1));
						b.addEventListener('click', go.bind(null, i));
						dotsBox.appendChild(b);
					}
				}
			}
			update();
		}
		function update() {
			var c = current();
			var n = pages();
			if (dotsBox) {
				Array.prototype.forEach.call(dotsBox.children, function (d, i) {
					d.classList.toggle('is-active', i === c);
				});
			}
			if (prev) { prev.disabled = !loop && c <= 0; }
			if (next) { next.disabled = !loop && c >= n - 1; }
		}
		if (prev) { prev.addEventListener('click', function () { go(current() - 1); }); }
		if (next) { next.addEventListener('click', function () { go(current() + 1); }); }
		var t;
		track.addEventListener('scroll', function () {
			window.cancelAnimationFrame(t);
			t = window.requestAnimationFrame(update);
		}, { passive: true });
		var rt;
		window.addEventListener('resize', function () {
			clearTimeout(rt);
			rt = setTimeout(build, 150);
		});
		// Autoplay (data-autoplay=ms): advances one page, pauses while hovered or focused.
		var delay = parseInt(slider.getAttribute('data-autoplay'), 10);
		if (delay > 0 && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
			var paused = false;
			slider.addEventListener('mouseenter', function () { paused = true; });
			slider.addEventListener('mouseleave', function () { paused = false; });
			slider.addEventListener('focusin', function () { paused = true; });
			slider.addEventListener('focusout', function () { paused = false; });
			setInterval(function () {
				if (!paused && !document.hidden && pages() > 1) {
					go(current() + 1);
				}
			}, delay);
		}
		slider.jbBuild = build;
		build();
	}
	function initAll() {
		Array.prototype.forEach.call(document.querySelectorAll('.jb-slider'), initSlider);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
	window.addEventListener('load', initAll, { once: true });

	// Video popup (YouTube / Vimeo / direct embed URL).
	function embedUrl(url) {
		var m = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/);
		if (m) {
			return 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1&rel=0';
		}
		m = url.match(/vimeo\.com\/(\d+)/);
		if (m) {
			return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
		}
		return url;
	}
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.js-video');
		if (!btn) {
			return;
		}
		e.preventDefault();
		var modal = document.createElement('div');
		modal.className = 'jb-video-modal';
		modal.setAttribute('role', 'dialog');
		modal.setAttribute('aria-modal', 'true');
		modal.innerHTML = '<div class="jb-video-modal__frame"><button type="button" class="jb-video-modal__close" aria-label="Close"><svg width="32" height="32" viewBox="0 0 32 32" fill="none"><path d="M8 8l16 16M24 8 8 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button><iframe allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>';
		modal.querySelector('iframe').src = embedUrl(btn.getAttribute('data-video'));
		function close() {
			modal.remove();
			document.removeEventListener('keydown', onKey);
			btn.focus();
		}
		function onKey(ev) {
			if (ev.key === 'Escape') {
				close();
			}
		}
		modal.addEventListener('click', function (ev) {
			if (ev.target === modal || ev.target.closest('.jb-video-modal__close')) {
				close();
			}
		});
		document.addEventListener('keydown', onKey);
		document.body.appendChild(modal);
		modal.querySelector('.jb-video-modal__close').focus();
	});

	// Inline video: replace the card thumbnail with the player (Press > Exclusive Interviews).
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.js-vinline');
		if (!btn) {
			return;
		}
		e.preventDefault();
		var media = btn.closest('.jb-vcard__media');
		if (!media) {
			return;
		}
		var frame = document.createElement('iframe');
		frame.src = embedUrl(btn.getAttribute('data-video'));
		frame.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture; encrypted-media');
		frame.setAttribute('allowfullscreen', '');
		frame.setAttribute('title', 'Video');
		media.innerHTML = '';
		media.appendChild(frame);
		media.classList.add('is-playing');
	});

	// Lightbox for post/page galleries: click a photo to open a full-screen slideshow
	// (prev/next, counter, keyboard arrows, Esc, swipe), as on the live site.
	var IMG_RE = /\.(jpe?g|png|gif|webp|avif)(\?.*)?$/i;
	function lightboxLinks(link) {
		var group = link.closest('.gallery');
		var scope = group || link.closest('.jb-prose');
		if (!scope) {
			return [link];
		}
		var sel = group ? '.gallery-item a[href]' : 'a[href]';
		return Array.prototype.filter.call(scope.querySelectorAll(sel), function (a) {
			return IMG_RE.test(a.getAttribute('href')) && a.querySelector('img') && (group || !a.closest('.gallery'));
		});
	}
	function openLightbox(links, start) {
		var idx = start;
		var box = document.createElement('div');
		box.className = 'jb-lightbox';
		box.setAttribute('role', 'dialog');
		box.setAttribute('aria-modal', 'true');
		box.innerHTML =
			'<button type="button" class="jb-lightbox__close" aria-label="Close"><svg width="30" height="30" viewBox="0 0 32 32" fill="none"><path d="M7 7l18 18M25 7 7 25" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>' +
			'<div class="jb-lightbox__main"><figure class="jb-lightbox__frame"><img alt=""><span class="jb-lightbox__counter"></span><figcaption class="jb-lightbox__caption"></figcaption></figure></div>' +
			'<div class="jb-lightbox__bar">' +
			'<button type="button" class="jb-lightbox__nav jb-lightbox__prev" aria-label="Previous"><svg width="32" height="32" viewBox="0 0 24 24" fill="none"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>' +
			'<div class="jb-lightbox__thumbs"></div>' +
			'<button type="button" class="jb-lightbox__nav jb-lightbox__next" aria-label="Next"><svg width="32" height="32" viewBox="0 0 24 24" fill="none"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>' +
			'</div>';
		var img = box.querySelector('.jb-lightbox__frame img');
		var counter = box.querySelector('.jb-lightbox__counter');
		var caption = box.querySelector('.jb-lightbox__caption');
		var strip = box.querySelector('.jb-lightbox__thumbs');
		var single = links.length < 2;
		box.classList.toggle('is-single', single);
		// Thumbnail strip: the gallery's own small images.
		var thumbs = links.map(function (a, n) {
			var t = document.createElement('button');
			var small = a.querySelector('img');
			t.type = 'button';
			t.className = 'jb-lightbox__thumb';
			t.setAttribute('aria-label', 'Image ' + (n + 1));
			t.innerHTML = '<img alt="" loading="lazy">';
			t.firstChild.src = small ? (small.currentSrc || small.src) : a.getAttribute('href');
			t.addEventListener('click', function () { show(n); });
			strip.appendChild(t);
			return t;
		});
		function show(i) {
			idx = (i + links.length) % links.length;
			var a = links[idx];
			var thumb = a.querySelector('img');
			img.classList.remove('is-loaded');
			img.onload = function () { img.classList.add('is-loaded'); };
			img.src = a.getAttribute('href');
			img.alt = thumb ? thumb.alt : '';
			var fig = a.closest('figure');
			var cap = fig ? fig.querySelector('figcaption') : null;
			caption.textContent = cap ? cap.textContent.trim() : '';
			counter.textContent = single ? '' : (idx + 1) + ' / ' + links.length;
			thumbs.forEach(function (t, n) { t.classList.toggle('is-active', n === idx); });
			var act = thumbs[idx];
			if (act) {
				strip.scrollTo({ left: act.offsetLeft - (strip.clientWidth - act.offsetWidth) / 2, behavior: 'smooth' });
			}
			// Preload neighbours.
			if (!single) {
				[idx + 1, idx - 1].forEach(function (n) {
					(new Image()).src = links[(n + links.length) % links.length].getAttribute('href');
				});
			}
		}
		function close() {
			box.remove();
			document.removeEventListener('keydown', onKey);
			document.documentElement.classList.remove('jb-lightbox-open');
			if (links[idx]) {
				links[idx].focus();
			}
		}
		function onKey(ev) {
			if (ev.key === 'Escape') { close(); }
			else if (ev.key === 'ArrowRight') { show(idx + 1); }
			else if (ev.key === 'ArrowLeft') { show(idx - 1); }
		}
		box.addEventListener('click', function (ev) {
			if (ev.target.closest('.jb-lightbox__prev')) { show(idx - 1); }
			else if (ev.target.closest('.jb-lightbox__next')) { show(idx + 1); }
			else if (ev.target.closest('.jb-lightbox__close') || ev.target === box || ev.target.classList.contains('jb-lightbox__main')) { close(); }
		});
		var x0 = null;
		box.addEventListener('touchstart', function (ev) { x0 = ev.target.closest('.jb-lightbox__bar') ? null : ev.touches[0].clientX; }, { passive: true });
		box.addEventListener('touchend', function (ev) {
			if (x0 === null) { return; }
			var dx = ev.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 40) { show(idx + (dx < 0 ? 1 : -1)); }
			x0 = null;
		});
		document.addEventListener('keydown', onKey);
		document.documentElement.classList.add('jb-lightbox-open');
		document.body.appendChild(box);
		show(idx);
		box.querySelector('.jb-lightbox__close').focus();
	}
	document.addEventListener('click', function (e) {
		var a = e.target.closest('.jb-prose a[href]');
		if (!a || !IMG_RE.test(a.getAttribute('href')) || !a.querySelector('img') || e.ctrlKey || e.metaKey || e.shiftKey) {
			return;
		}
		var links = lightboxLinks(a);
		var i = links.indexOf(a);
		if (i < 0) {
			return;
		}
		e.preventDefault();
		openLightbox(links, i);
	});

	// Close the mobile menu when a link inside it is followed.
	document.addEventListener('click', function (e) {
		var link = e.target.closest('#jb-offcanvas a[href]');
		if (link && window.bootstrap) {
			var oc = window.bootstrap.Offcanvas.getInstance(document.getElementById('jb-offcanvas'));
			if (oc) {
				oc.hide();
			}
		}
	});
})();
