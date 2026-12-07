(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Header ---------- */
  const top = $('.top');
  const onScroll = () => top.classList.toggle('is-solid', scrollY > 40);
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Reveal + count-up ---------- */
  const countUp = (el) => {
    const target = Number(el.dataset.count);
    if (!target || reduced) return;
    const start = performance.now();
    const DURATION = 1400;
    const tick = (now) => {
      const t = Math.min(1, (now - start) / DURATION);
      el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));
      if (t < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const reveals = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduced) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
      if (!e.isIntersecting) return;
      e.target.classList.add('is-in');
      $$('[data-count]', e.target).forEach(countUp);
      io.unobserve(e.target);
    }), { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-in'));
  }

  /* ---------- Menu tabs ---------- */
  const tabs = $$('.tabs__btn');
  tabs.forEach((btn) => btn.addEventListener('click', () => {
    tabs.forEach((b) => {
      const on = b === btn;
      b.classList.toggle('is-active', on);
      b.setAttribute('aria-selected', String(on));
    });
    $$('.menu__panel').forEach((p) => p.classList.toggle('is-active', p.dataset.panel === btn.dataset.tab));
  }));

  /* ---------- Hero sparks ---------- */
  const canvas = $('.hero__sparks');
  if (canvas && !reduced) {
    const ctx = canvas.getContext('2d');
    const SPARKS = 90;
    let w = 0, h = 0, sparks = [], running = false, raf = 0;
    const spawn = (anywhere) => ({
      x: Math.random() * w,
      y: anywhere ? Math.random() * h : h + 10,
      r: 0.6 + Math.random() * 2.2,
      vy: 0.3 + Math.random() * 1.3,
      drift: (Math.random() - 0.5) * 0.6,
      phase: Math.random() * Math.PI * 2,
      life: 0.4 + Math.random() * 0.6,
    });
    const resize = () => {
      const dpr = Math.min(devicePixelRatio || 1, 2);
      w = canvas.clientWidth; h = canvas.clientHeight;
      canvas.width = w * dpr; canvas.height = h * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      sparks = Array.from({ length: SPARKS }, () => spawn(true));
    };
    const frame = (t) => {
      ctx.clearRect(0, 0, w, h);
      for (let i = 0; i < sparks.length; i++) {
        const s = sparks[i];
        s.y -= s.vy;
        s.x += s.drift + Math.sin(t / 700 + s.phase) * 0.35;
        const fade = Math.max(0, Math.min(1, (s.y / h - (1 - s.life)) / s.life));
        if (fade <= 0 || s.x < -20 || s.x > w + 20) { sparks[i] = spawn(false); continue; }
        const alpha = fade * (0.55 + 0.45 * Math.sin(t / 130 + s.phase));
        const g = ctx.createRadialGradient(s.x, s.y, 0, s.x, s.y, s.r * 5);
        g.addColorStop(0, `rgba(255, 214, 140, ${alpha})`);
        g.addColorStop(0.25, `rgba(255, 120, 30, ${alpha * 0.7})`);
        g.addColorStop(1, 'rgba(255, 60, 10, 0)');
        ctx.fillStyle = g;
        ctx.beginPath();
        ctx.arc(s.x, s.y, s.r * 5, 0, Math.PI * 2);
        ctx.fill();
      }
      if (running) raf = requestAnimationFrame(frame);
    };
    resize();
    addEventListener('resize', resize);
    // Only burn CPU while the hero is actually on screen.
    new IntersectionObserver(([e]) => {
      running = e.isIntersecting;
      cancelAnimationFrame(raf);
      if (running) raf = requestAnimationFrame(frame);
    }).observe(canvas);
  }

  /* ---------- Reservation form ---------- */
  const form = $('.rform');
  if (form && window.EMBER) {
    const done = $('.rdone');
    const errorBox = $('.rform__error', form);
    const submit = $('.rform__submit', form);
    const guests = form.elements.guests;
    const date = form.elements.date;

    const setError = (name, msg) => {
      const field = $(`[data-field="${name}"]`, form);
      if (!field) return;
      field.classList.toggle('is-bad', !!msg);
      $('small', field).textContent = msg || '';
    };
    const clearErrors = () => {
      $$('.field', form).forEach((f) => setError(f.dataset.field, ''));
      errorBox.hidden = true;
    };

    $$('[data-step]', form).forEach((b) => b.addEventListener('click', () => {
      const next = (Number(guests.value) || 1) + Number(b.dataset.step);
      guests.value = Math.max(Number(guests.min), Math.min(Number(guests.max), next));
      setError('guests', '');
    }));

    // Default to the next open evening.
    const pad = (n) => String(n).padStart(2, '0');
    const iso = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const first = new Date();
    first.setDate(first.getDate() + 1);
    while (first.getDay() === EMBER.closedWeekday) first.setDate(first.getDate() + 1);
    date.value = iso(first);

    const isClosed = (value) => {
      const [y, m, d] = value.split('-').map(Number);
      return !!y && new Date(y, m - 1, d).getDay() === EMBER.closedWeekday;
    };
    date.addEventListener('change', () => {
      setError('date', isClosed(date.value) ? 'The fire rests on Mondays — please pick another day.' : '');
    });
    form.addEventListener('input', (e) => {
      const field = e.target.closest('.field');
      if (field && e.target !== date) setError(field.dataset.field, '');
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearErrors();
      const body = new FormData(form);
      body.append('action', 'ember_reserve');
      body.append('nonce', EMBER.nonce);
      submit.classList.add('is-busy');
      try {
        const res = await fetch(EMBER.ajax, { method: 'POST', body, credentials: 'same-origin' });
        const json = await res.json();
        if (!json.success) {
          Object.entries(json.data?.errors || {}).forEach(([k, v]) => setError(k, v));
          errorBox.textContent = json.data?.message || 'Something went wrong. Please try again.';
          errorBox.hidden = false;
          const bad = $('.field.is-bad input, .field.is-bad select', form);
          if (bad) bad.focus();
          return;
        }
        $('.rdone__title span', done).textContent = (json.data.name || '').split(' ')[0];
        $('.rdone__msg', done).textContent = json.data.message;
        $('.rdone__ref b', done).textContent = json.data.ref;
        form.hidden = true;
        done.hidden = false;
        done.focus();
      } catch (err) {
        errorBox.textContent = 'We could not reach the kitchen. Check your connection and try again.';
        errorBox.hidden = false;
      } finally {
        submit.classList.remove('is-busy');
      }
    });

    $('.rdone__again', done).addEventListener('click', () => {
      done.hidden = true;
      form.hidden = false;
      form.elements.notes.value = '';
    });
  }
})();
