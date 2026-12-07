(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const DATA = window.AFTERGLOW || { acts: [], days: {}, stages: {} };

  /* ---------- Header ---------- */
  const bar = $('.bar');
  const onScroll = () => {
    bar.classList.toggle('is-solid', scrollY > 40);
    const fabBtn = $('.fab');
    if (fabBtn) fabBtn.classList.toggle('is-shown', scrollY > innerHeight * 0.6);
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Reveal ---------- */
  const reveals = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduced) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
      if (!e.isIntersecting) return;
      e.target.classList.add('is-in');
      io.unobserve(e.target);
    }), { rootMargin: '0px 0px -6% 0px', threshold: 0.04 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-in'));
  }

  /* ---------- Countdown ---------- */
  const cd = { d: $('[data-cd="d"]'), h: $('[data-cd="h"]'), m: $('[data-cd="m"]'), s: $('[data-cd="s"]') };
  if (cd.d && DATA.gates) {
    const gates = new Date(DATA.gates).getTime();
    const tick = () => {
      const left = Math.max(0, gates - Date.now());
      const sec = Math.floor(left / 1000);
      cd.d.textContent = String(Math.floor(sec / 86400)).padStart(3, '0');
      cd.h.textContent = String(Math.floor(sec / 3600) % 24).padStart(2, '0');
      cd.m.textContent = String(Math.floor(sec / 60) % 60).padStart(2, '0');
      cd.s.textContent = String(sec % 60).padStart(2, '0');
    };
    tick();
    setInterval(tick, 1000);
  }

  /* ---------- Day filters ---------- */
  $$('[data-filter-group]').forEach((group) => {
    const chips = $$('.chip', group);
    chips.forEach((chip) => chip.addEventListener('click', () => {
      chips.forEach((c) => c.classList.toggle('is-active', c === chip));
      const day = chip.dataset.day;
      if (group.dataset.filterGroup === 'lineup') {
        $$('.act').forEach((a) => a.classList.toggle('is-dim', day !== '*' && a.dataset.day !== day));
      } else {
        $$('[data-day-panel]').forEach((p) => p.classList.toggle('is-active', p.dataset.dayPanel === day));
      }
    }));
  });

  /* ---------- My night (saved acts, kept in localStorage) ---------- */
  const KEY = 'afterglow-my-night';
  const byId = new Map(DATA.acts.map((a) => [String(a.id), a]));
  const load = () => {
    try {
      const ids = JSON.parse(localStorage.getItem(KEY) || '[]');
      return new Set(Array.isArray(ids) ? ids.map(String).filter((id) => byId.has(id)) : []);
    } catch (e) { return new Set(); }
  };
  let saved = load();
  const persist = () => { try { localStorage.setItem(KEY, JSON.stringify([...saved])); } catch (e) {} };

  const fab = $('.fab');
  const drawer = $('.drawer');
  const scrim = $('.scrim');
  const body = drawer && $('.drawer__body', drawer);

  const renderDrawer = () => {
    if (!drawer) return;
    const picks = DATA.acts.filter((a) => saved.has(String(a.id))); // already sorted by day, then time
    drawer.classList.toggle('has-picks', picks.length > 0);
    body.textContent = '';
    let day = null;
    picks.forEach((a, i) => {
      if (a.day !== day) {
        day = a.day;
        const h = document.createElement('h3');
        h.className = 'drawer__day';
        h.textContent = DATA.days[day] || day;
        body.appendChild(h);
      }
      const prev = picks[i - 1];
      const clash = prev && prev.day === a.day && prev.to > a.from;
      const row = document.createElement('div');
      row.className = 'pick';
      row.dataset.stage = a.stage;
      const time = document.createElement('time'); time.textContent = a.start;
      const info = document.createElement('div');
      const name = document.createElement('b'); name.textContent = a.name;
      const where = document.createElement('span'); where.textContent = `${DATA.stages[a.stage] || ''} · until ${a.end}`;
      info.append(name, where);
      if (clash) {
        const warn = document.createElement('small');
        warn.textContent = `Overlaps with ${prev.name}`;
        info.appendChild(warn);
      }
      const rm = document.createElement('button');
      rm.type = 'button'; rm.textContent = '✕';
      rm.setAttribute('aria-label', `Remove ${a.name}`);
      rm.addEventListener('click', () => toggle(String(a.id)));
      row.append(time, info, rm);
      body.appendChild(row);
    });
  };

  const paint = () => {
    $$('[data-save]').forEach((el) => {
      const on = saved.has(el.dataset.save);
      el.classList.toggle('is-saved', on);
      el.setAttribute('aria-pressed', String(on));
    });
    if (fab) $('.fab__n', fab).textContent = saved.size;
    renderDrawer();
  };

  const toggle = (id) => {
    if (!byId.has(id)) return;
    if (saved.has(id)) saved.delete(id); else {
      saved.add(id);
      if (fab) { fab.classList.remove('is-bump'); void fab.offsetWidth; fab.classList.add('is-bump'); }
    }
    persist();
    paint();
  };

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-save]');
    if (!btn || btn.closest('.is-dragging')) return;
    toggle(btn.dataset.save);
  });

  const setDrawer = (open) => {
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', String(!open));
    fab.setAttribute('aria-expanded', String(open));
    scrim.hidden = !open;
    document.documentElement.style.overflow = open ? 'hidden' : '';
    if (open) $('.drawer__close', drawer).focus(); else fab.focus();
  };
  if (drawer) {
    fab.addEventListener('click', () => setDrawer(true));
    scrim.addEventListener('click', () => setDrawer(false));
    $('.drawer__close', drawer).addEventListener('click', () => setDrawer(false));
    $('.drawer__clear', drawer).addEventListener('click', () => { saved = new Set(); persist(); paint(); });
    addEventListener('keydown', (e) => { if (e.key === 'Escape' && drawer.classList.contains('is-open')) setDrawer(false); });
    addEventListener('storage', (e) => { if (e.key === KEY) { saved = load(); paint(); } });
  }
  paint();

  /* ---------- Poster hover preview ---------- */
  const peek = $('.peek');
  if (peek && matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const poster = $('.poster');
    poster.addEventListener('mousemove', (e) => {
      const act = e.target.closest('.act');
      const src = act && !act.classList.contains('is-dim') ? act.dataset.img : '';
      if (!src) { peek.classList.remove('is-on'); return; }
      if (peek.getAttribute('src') !== src) peek.src = src;
      const x = Math.min(e.clientX + 24, innerWidth - 280);
      const y = Math.min(Math.max(e.clientY - 160, 80), innerHeight - 340);
      peek.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      peek.classList.add('is-on');
    });
    poster.addEventListener('mouseleave', () => peek.classList.remove('is-on'));
  }

  /* ---------- Drag-to-scroll ---------- */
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
    addEventListener('pointerup', () => { down = false; setTimeout(() => el.classList.remove('is-dragging'), 0); });
    el.addEventListener('dragstart', (e) => e.preventDefault());
  });

  /* ---------- Tickets → waitlist ---------- */
  const wait = $('.wait');
  if (wait) {
    const msg = $('.wait__msg', wait);
    const tierNote = $('.wait__tier', wait);
    $$('[data-pick]').forEach((b) => b.addEventListener('click', () => {
      wait.elements.tier.value = b.dataset.pick;
      tierNote.textContent = `Pass: ${b.dataset.pick}.`;
      wait.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
      wait.elements.email.focus({ preventScroll: true });
    }));
    wait.addEventListener('submit', async (e) => {
      e.preventDefault();
      const say = (text, ok) => { msg.textContent = text; msg.className = `wait__msg ${ok ? 'is-ok' : 'is-bad'}`; };
      const email = wait.elements.email.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { say('That email does not look right.', false); wait.elements.email.focus(); return; }
      const body = new FormData(wait);
      body.append('action', 'afterglow_signup');
      body.append('nonce', DATA.nonce);
      wait.classList.add('is-busy');
      try {
        const res = await fetch(DATA.ajax, { method: 'POST', body, credentials: 'same-origin' });
        const json = await res.json();
        say(json.data?.message || 'Something went wrong.', !!json.success);
        if (json.success) wait.elements.email.value = '';
      } catch (err) {
        say('No connection — please try again.', false);
      } finally {
        wait.classList.remove('is-busy');
      }
    });
  }
})();
