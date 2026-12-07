(() => {
  const root = document.documentElement;
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Loader (first visit of the session only) ---------- */
  const done = () => root.classList.add('is-loaded');
  let seen = false;
  try { seen = sessionStorage.getItem('ob-seen') === '1'; sessionStorage.setItem('ob-seen', '1'); } catch (e) {}
  if (seen || reduced) {
    root.classList.add('skip-loader');
    requestAnimationFrame(done);
  } else {
    const count = $('.loader__count');
    const start = performance.now();
    const DURATION = 1700;
    const tick = (now) => {
      const t = Math.min(1, (now - start) / DURATION);
      const eased = 1 - Math.pow(1 - t, 3);
      if (count) count.textContent = String(Math.round(eased * 100)).padStart(3, '0');
      if (t < 1) requestAnimationFrame(tick); else done();
    };
    requestAnimationFrame(tick);
    setTimeout(done, DURATION + 800); // safety net if the tab is throttled
  }

  /* ---------- Header: solid on scroll, hide on scroll down ---------- */
  const header = $('.site-header');
  let lastY = 0;
  const onScroll = () => {
    const y = window.scrollY;
    header.classList.toggle('is-solid', y > 40);
    header.classList.toggle('is-hidden', y > 500 && y > lastY && !root.classList.contains('menu-open'));
    lastY = y;
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile menu ---------- */
  const burger = $('.burger');
  const menu = $('.menu');
  const setMenu = (open) => {
    root.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', String(open));
    menu.setAttribute('aria-hidden', String(!open));
  };
  burger.addEventListener('click', () => setMenu(!root.classList.contains('menu-open')));
  $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));

  /* ---------- Scroll reveal ---------- */
  const reveals = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduced) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.add('is-in');
        io.unobserve(e.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-in'));
  }

  /* ---------- Hero slideshow ---------- */
  const slides = $$('.hero__slide');
  if (slides.length) {
    const SLIDE_MS = 6500;
    const title = $('.hero__now-title');
    const loc = $('.hero__now-loc');
    const link = $('.hero__now');
    const num = $('.hero__count b');
    const bar = $('.hero__progress');
    bar.style.setProperty('--slide-ms', SLIDE_MS + 'ms');
    let i = 0;
    const show = (n) => {
      slides[i].classList.remove('is-active');
      i = (n + slides.length) % slides.length;
      const s = slides[i];
      s.classList.add('is-active');
      title.textContent = s.dataset.title;
      loc.textContent = s.dataset.loc;
      link.href = s.dataset.href;
      num.textContent = String(i + 1).padStart(2, '0');
      bar.classList.remove('is-run');
      void bar.offsetWidth; // restart the progress transition
      bar.classList.add('is-run');
    };
    show(0);
    if (slides.length > 1 && !reduced) {
      let timer = setInterval(() => show(i + 1), SLIDE_MS);
      document.addEventListener('visibilitychange', () => {
        clearInterval(timer);
        if (!document.hidden) timer = setInterval(() => show(i + 1), SLIDE_MS);
      });
    }
  }

  /* ---------- Series filter ---------- */
  const works = $$('.work');
  $$('.filters__btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const f = btn.dataset.filter;
      $$('.filters__btn').forEach((b) => b.classList.toggle('is-active', b === btn));
      works.forEach((w) => {
        const out = f !== '*' && w.dataset.series !== f;
        w.classList.toggle('is-out', out);
        if (!out) w.classList.add('is-in');
      });
    });
  });

  /* ---------- Lightbox ---------- */
  const lb = $('.lightbox');
  if (lb && works.length) {
    const img = $('img', lb);
    const els = {
      title: $('.lightbox__title', lb), meta: $('.lightbox__meta', lb),
      count: $('.lightbox__count', lb), link: $('.lightbox__link', lb),
    };
    let set = [];
    let at = 0;
    let lastFocus = null;

    const render = () => {
      const w = set[at];
      img.classList.remove('is-ready');
      const next = new Image();
      next.onload = () => {
        if (set[at] !== w) return; // user already moved on
        img.src = next.src;
        img.alt = w.dataset.title;
        requestAnimationFrame(() => img.classList.add('is-ready'));
      };
      next.src = w.dataset.full;
      els.title.textContent = w.dataset.title;
      els.meta.textContent = w.dataset.meta;
      els.count.textContent = `${String(at + 1).padStart(2, '0')} / ${String(set.length).padStart(2, '0')}`;
      els.link.href = w.href;
      const ahead = set[(at + 1) % set.length];
      if (ahead) new Image().src = ahead.dataset.full;
    };
    const go = (d) => { at = (at + d + set.length) % set.length; render(); };
    const open = (w) => {
      set = works.filter((x) => !x.classList.contains('is-out'));
      at = Math.max(0, set.indexOf(w));
      lastFocus = document.activeElement;
      lb.classList.add('is-open');
      lb.setAttribute('aria-hidden', 'false');
      root.style.overflow = 'hidden';
      render();
      $('.lightbox__close', lb).focus();
    };
    const close = () => {
      lb.classList.remove('is-open');
      lb.setAttribute('aria-hidden', 'true');
      root.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    };

    works.forEach((w) => w.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return; // keep "open in new tab"
      e.preventDefault();
      open(w);
    }));
    $('.lightbox__close', lb).addEventListener('click', close);
    $('.lightbox__nav--prev', lb).addEventListener('click', () => go(-1));
    $('.lightbox__nav--next', lb).addEventListener('click', () => go(1));
    $('.lightbox__stage', lb).addEventListener('click', (e) => { if (e.target !== img) close(); });
    addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') go(-1);
      if (e.key === 'ArrowRight') go(1);
    });
    let touchX = null;
    lb.addEventListener('touchstart', (e) => { touchX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', (e) => {
      if (touchX === null) return;
      const dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
      touchX = null;
    });
  }

  /* ---------- Drag-to-scroll strip ---------- */
  $$('[data-drag]').forEach((el) => {
    let down = false, startX = 0, startLeft = 0, moved = false;
    el.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse') return;
      down = true; moved = false; startX = e.clientX; startLeft = el.scrollLeft;
    });
    addEventListener('pointermove', (e) => {
      if (!down) return;
      const dx = e.clientX - startX;
      if (Math.abs(dx) > 6) { moved = true; el.classList.add('is-dragging'); }
      el.scrollLeft = startLeft - dx;
    });
    addEventListener('pointerup', () => {
      down = false;
      setTimeout(() => el.classList.remove('is-dragging'), 0);
    });
    el.addEventListener('click', (e) => { if (moved) e.preventDefault(); }, true);
    el.addEventListener('dragstart', (e) => e.preventDefault());
  });

  /* ---------- Custom cursor (mouse only) ---------- */
  const cursor = $('.cursor');
  if (cursor && matchMedia('(hover: hover) and (pointer: fine)').matches && !reduced) {
    let x = 0, y = 0, cx = 0, cy = 0, raf = null;
    const loop = () => {
      cx += (x - cx) * 0.22; cy += (y - cy) * 0.22;
      cursor.style.transform = `translate3d(${cx}px, ${cy}px, 0)`;
      raf = Math.abs(x - cx) + Math.abs(y - cy) > 0.1 ? requestAnimationFrame(loop) : null;
    };
    addEventListener('mousemove', (e) => {
      x = e.clientX; y = e.clientY;
      cursor.classList.add('is-on');
      const t = e.target instanceof Element ? e.target : null;
      const view = t && t.closest('.work, .strip__card, .photo__adj, .hero__now');
      cursor.classList.toggle('is-view', !!view);
      cursor.classList.toggle('is-link', !view && !!(t && t.closest('a, button')));
      if (!raf) raf = requestAnimationFrame(loop);
    }, { passive: true });
    document.addEventListener('mouseleave', () => cursor.classList.remove('is-on'));
  }
})();
