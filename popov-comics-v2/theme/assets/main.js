(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const root = document.documentElement;
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) { /* private mode */ } },
  };

  /* ---------- sound effects (off until switched on) ---------- */
  let audio = null;
  let soundOn = store.get('p2-sound') === '1';
  const soundBtn = $('#sound');
  function paintSound() {
    if (!soundBtn) return;
    soundBtn.setAttribute('aria-pressed', soundOn);
    soundBtn.firstElementChild.textContent = soundOn ? '🔊' : '🔇';
  }
  function beep(freq = 440, dur = 0.09, type = 'square', slide = 0) {
    if (!soundOn) return;
    try {
      audio = audio || new (window.AudioContext || window.webkitAudioContext)();
      const o = audio.createOscillator();
      const g = audio.createGain();
      const t = audio.currentTime;
      o.type = type;
      o.frequency.setValueAtTime(freq, t);
      if (slide) o.frequency.exponentialRampToValueAtTime(Math.max(40, freq + slide), t + dur);
      g.gain.setValueAtTime(0.08, t);
      g.gain.exponentialRampToValueAtTime(0.001, t + dur);
      o.connect(g).connect(audio.destination);
      o.start(t);
      o.stop(t + dur);
    } catch (e) { /* no audio, no problem */ }
  }
  if (soundBtn) {
    soundBtn.addEventListener('click', () => {
      soundOn = !soundOn;
      store.set('p2-sound', soundOn ? '1' : '0');
      paintSound();
      beep(660, 0.12, 'square', 400);
    });
    paintSound();
  }

  /* ---------- comic burst at a point ---------- */
  const WORDS = ['POW!', 'BAM!', 'ZAP!', 'WHAM!', 'BOOM!', 'KA-POW!'];
  function pow(x, y, text, color) {
    const el = document.createElement('span');
    el.className = 'pow';
    el.textContent = text || WORDS[Math.floor(Math.random() * WORDS.length)];
    el.style.left = x + 'px';
    el.style.top = y + 'px';
    if (color) el.style.color = color;
    document.body.appendChild(el);
    el.addEventListener('animationend', () => el.remove());
    setTimeout(() => el.remove(), 1200);
  }
  document.addEventListener('click', (e) => {
    const b = e.target.closest('.btn');
    if (!b || calm) return;
    pow(e.clientX || b.getBoundingClientRect().left + 40, e.clientY || b.getBoundingClientRect().top);
    beep(520, 0.07);
  });

  /* ---------- opening trailer ---------- */
  const trailer = $('#trailer');
  let stopTrailer = null;
  function playTrailer() {
    if (!trailer) return;
    if (stopTrailer) stopTrailer();
    const cards = $$('.t-card', trailer);
    const count = $('#t-count');
    const skip = $('#t-skip');
    let over = false;
    let timer = 0;
    const wait = (ms) => new Promise((r) => { timer = setTimeout(r, ms); });

    trailer.hidden = false;
    trailer.classList.remove('done', 'flash');
    trailer.classList.add('play');
    cards.forEach((c) => c.classList.remove('on'));
    document.body.classList.add('trailer-on');
    const back = document.activeElement && document.activeElement !== document.body ? document.activeElement : null;
    skip.focus({ preventScroll: true });

    const onKey = (e) => { if (e.key === 'Escape' || e.key === 'Enter' || e.key === ' ') { e.preventDefault(); finish(); } };
    function finish() {
      if (over) return;
      over = true;
      clearTimeout(timer);
      stopTrailer = null;
      document.removeEventListener('keydown', onKey);
      trailer.classList.add('done');
      document.body.classList.remove('trailer-on');
      try { sessionStorage.setItem('p2-trailer', '1'); } catch (e) { /* fine */ }
      if (back && back.focus) back.focus({ preventScroll: true });
      setTimeout(() => {
        trailer.hidden = true;
        trailer.classList.remove('play', 'done', 'flash');
        cards.forEach((c) => c.classList.remove('on'));
        count.textContent = '';
      }, calm ? 0 : 850);
    }
    stopTrailer = finish;
    skip.onclick = finish;
    document.addEventListener('keydown', onKey);

    (async () => {
      for (const n of [3, 2, 1]) {
        if (over) return;
        count.textContent = n;
        count.classList.remove('tick');
        void count.offsetWidth;
        count.classList.add('tick');
        beep(330, 0.08);
        await wait(560);
      }
      count.textContent = '';
      for (let i = 0; i < cards.length; i++) {
        if (over) return;
        const last = i === cards.length - 1;
        cards[i].classList.add('on');
        if (last) { trailer.classList.add('flash'); beep(110, 0.5, 'sawtooth', -60); } else { beep(90, 0.3, 'sine'); }
        await wait(last ? 2700 : 2000);
        if (!last) cards[i].classList.remove('on');
      }
      finish();
    })();
  }
  if (trailer) {
    if (root.classList.contains('no-trailer')) trailer.hidden = true;
    else playTrailer();
    const replay = $('#replay');
    if (replay) replay.addEventListener('click', playTrailer);
  }

  /* ---------- top bar: progress, active link, burger, back to top ---------- */
  const bar = $('#progress');
  const toTop = $('.to-top');
  let ticking = false;
  function onScroll() {
    ticking = false;
    const max = root.scrollHeight - innerHeight;
    if (bar) bar.style.transform = `scaleX(${max > 0 ? Math.min(1, scrollY / max) : 0})`;
    if (toTop) toTop.classList.toggle('show', scrollY > innerHeight * 0.8);
  }
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  const nav = $('#nav');
  const burger = $('#burger');
  if (nav && burger) {
    const setOpen = (open) => { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); };
    burger.addEventListener('click', () => setOpen(!nav.classList.contains('open')));
    nav.addEventListener('click', (e) => { if (e.target.closest('a')) setOpen(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
  }
  const links = $$('.scenes a');
  if (links.length && 'IntersectionObserver' in window) {
    const byId = Object.fromEntries(links.map((a) => [a.getAttribute('href').slice(1), a]));
    const spy = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        links.forEach((a) => a.classList.remove('on'));
        if (byId[e.target.id]) byId[e.target.id].classList.add('on');
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    $$('main > section[id]').forEach((s) => spy.observe(s));
  }

  /* ---------- reveal on scroll + count-up ---------- */
  function countUp(el) {
    const full = el.textContent;
    const m = full.match(/\d+(\.\d+)?/);
    if (!m || calm) return;
    const target = parseFloat(m[0]);
    const decimals = (m[1] || '').length ? m[1].length - 1 : 0;
    const before = full.slice(0, m.index);
    const after = full.slice(m.index + m[0].length);
    const t0 = performance.now();
    const dur = 1100;
    (function step(now) {
      const k = Math.min(1, (now - t0) / dur);
      const eased = 1 - Math.pow(1 - k, 3);
      el.textContent = before + (target * eased).toFixed(decimals) + after;
      if (k < 1) requestAnimationFrame(step);
      else el.textContent = full;
    })(t0);
  }
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.add('in');
        $$('[data-count]', e.target).forEach(countUp);
        io.unobserve(e.target);
      });
    }, { threshold: 0.15 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('in'));
  }

  /* ---------- hero: typed catchphrases + pointer parallax ---------- */
  const typed = $('#typed');
  if (typed) {
    let lines = [];
    try { lines = JSON.parse(typed.dataset.lines || '[]'); } catch (e) { lines = []; }
    if (lines.length > 1) {
      let li = 0;
      if (calm) {
        setInterval(() => { li = (li + 1) % lines.length; typed.textContent = lines[li]; }, 4500);
      } else {
        let ci = lines[0].length;
        let dir = -1;
        (function type() {
          const line = lines[li];
          let delay = dir > 0 ? 42 : 16;
          if (dir > 0 && ci >= line.length) { dir = -1; delay = 2400; }
          else if (dir < 0 && ci <= 0) { dir = 1; li = (li + 1) % lines.length; delay = 300; }
          else { ci += dir; typed.textContent = line.slice(0, ci); }
          setTimeout(type, delay);
        })();
      }
    }
  }
  const hero = $('.hero');
  if (hero && !calm && matchMedia('(hover: hover)').matches) {
    const layers = $$('[data-depth]', hero);
    let raf = 0;
    hero.addEventListener('pointermove', (e) => {
      if (raf) return;
      raf = requestAnimationFrame(() => {
        raf = 0;
        const r = hero.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        layers.forEach((l) => {
          const d = parseFloat(l.dataset.depth);
          l.style.translate = `${(x * d).toFixed(1)}px ${(y * d * 0.6).toFixed(1)}px`;
        });
      });
    });
  }

  /* ---------- tilt cards ---------- */
  if (!calm && matchMedia('(hover: hover)').matches) {
    $$('[data-tilt]').forEach((el) => {
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--ry', `${(((e.clientX - r.left) / r.width) - 0.5) * 14}deg`);
        el.style.setProperty('--rx', `${(0.5 - ((e.clientY - r.top) / r.height)) * 12}deg`);
      });
      el.addEventListener('pointerleave', () => { el.style.setProperty('--rx', '0deg'); el.style.setProperty('--ry', '0deg'); });
    });
  }

  /* ---------- dossier flip cards ---------- */
  $$('.flip').forEach((b) => {
    b.addEventListener('click', () => {
      b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') !== 'true');
      beep(700, 0.05, 'triangle');
    });
  });

  /* ---------- origin reel ---------- */
  const reel = $('#reel');
  if (reel) {
    const frames = $$('.frame', reel);
    const pos = $('#reel-pos');
    const prev = $('#reel-prev');
    const next = $('#reel-next');
    let current = 0;
    const go = (i) => {
      const f = frames[Math.max(0, Math.min(frames.length - 1, i))];
      reel.scrollTo({ left: f.offsetLeft - (reel.clientWidth - f.offsetWidth) / 2, behavior: calm ? 'auto' : 'smooth' });
    };
    const paint = (i) => {
      if (i !== current && frames[i].querySelector('.sfx')) beep(160, 0.18, 'sawtooth', -80);
      current = i;
      frames.forEach((f, n) => f.classList.toggle('on', n === i));
      pos.textContent = `Panel ${i + 1} / ${frames.length}`;
      prev.disabled = i === 0;
      next.disabled = i === frames.length - 1;
    };
    let raf = 0;
    reel.addEventListener('scroll', () => {
      if (raf) return;
      raf = requestAnimationFrame(() => {
        raf = 0;
        const mid = reel.scrollLeft + reel.clientWidth / 2;
        let best = 0;
        let dist = Infinity;
        frames.forEach((f, n) => {
          const d = Math.abs(f.offsetLeft + f.offsetWidth / 2 - mid);
          if (d < dist) { dist = d; best = n; }
        });
        if (best !== current) paint(best);
      });
    }, { passive: true });
    prev.addEventListener('click', () => go(current - 1));
    next.addEventListener('click', () => go(current + 1));
    reel.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
    });
    frames.forEach((f, n) => f.addEventListener('click', () => { if (n !== current) go(n); }));
    paint(0);
  }

  /* ---------- headings: split into letters ---------- */
  $$('.head h2, [data-letters]').forEach((h) => {
    const text = h.textContent;
    h.setAttribute('aria-label', text);
    h.textContent = '';
    let n = 0;
    text.split(' ').forEach((word, wi, all) => {
      const w = document.createElement('span');
      w.className = 'w';
      w.setAttribute('aria-hidden', 'true');
      [...word].forEach((ch) => {
        const l = document.createElement('span');
        l.className = 'l';
        l.style.setProperty('--n', n++);
        l.textContent = ch;
        l.addEventListener('animationend', () => l.classList.add('done'));
        if (calm) l.classList.add('done');
        w.appendChild(l);
      });
      h.appendChild(w);
      if (wi < all.length - 1) h.appendChild(document.createTextNode(' '));
    });
  });

  /* ---------- hero fly-by: once per visit to a few sections ---------- */
  const fig = $('.hero-fig');
  function flyby(word) {
    if (!fig || calm || $('.flyby')) return;
    const el = document.createElement('div');
    el.className = 'flyby';
    el.setAttribute('aria-hidden', 'true');
    const svg = fig.cloneNode(true);
    svg.removeAttribute('class');
    svg.removeAttribute('data-depth');
    svg.removeAttribute('style');
    const sfx = document.createElement('span');
    sfx.className = 'sfx';
    sfx.textContent = word;
    el.append(sfx, svg);
    document.body.appendChild(el);
    beep(300, 0.5, 'sawtooth', 900);
    el.addEventListener('animationend', (e) => { if (e.target === el) el.remove(); });
    setTimeout(() => el.remove(), 2500);
  }
  if ('IntersectionObserver' in window) {
    const stops = { powers: 'WHOOSH!', critics: 'ZOOM!', credits: 'BYE!' };
    const fly = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        flyby(stops[e.target.id]);
        fly.unobserve(e.target);
      });
    }, { threshold: 0.25 });
    Object.keys(stops).forEach((id) => { const s = document.getElementById(id); if (s) fly.observe(s); });
  }

  /* ---------- confetti ---------- */
  function confetti(x, y) {
    if (calm) return;
    const colors = ['#ffd60a', '#ff3131', '#22d3ee', '#ff4fa3', '#35e08a', '#6d3bff'];
    for (let i = 0; i < 36; i++) {
      const c = document.createElement('span');
      c.className = 'confetti';
      c.textContent = i % 3 ? '★' : '✦';
      c.style.left = x + 'px';
      c.style.top = y + 'px';
      c.style.color = colors[i % colors.length];
      document.body.appendChild(c);
      const a = Math.random() * Math.PI * 2;
      const d = 140 + Math.random() * 260;
      c.animate([
        { transform: 'translate(-50%, -50%) scale(.3)', opacity: 1 },
        { transform: `translate(${Math.cos(a) * d}px, ${Math.sin(a) * d - 120}px) rotate(${Math.random() * 720 - 360}deg) scale(1.2)`, opacity: 1, offset: 0.6 },
        { transform: `translate(${Math.cos(a) * d * 1.15}px, ${Math.sin(a) * d + 260}px) rotate(${Math.random() * 900}deg) scale(.8)`, opacity: 0 },
      ], { duration: 1500 + Math.random() * 700, easing: 'cubic-bezier(.2, .7, .4, 1)' }).onfinish = () => c.remove();
    }
  }

  /* ---------- type text into an element (used by Summon) ---------- */
  function typeInto(el, text) {
    clearInterval(el._typing);
    if (calm) { el.textContent = text; return; }
    let i = 0;
    el.textContent = '';
    el._typing = setInterval(() => {
      i += 1;
      el.textContent = text.slice(0, i);
      if (i % 3 === 0) beep(900, 0.015, 'square');
      if (i >= text.length) clearInterval(el._typing);
    }, 24);
  }

  /* ---------- hero test ---------- */
  const quizEl = $('#quiz');
  if (quizEl) {
    let data = { questions: [], results: [] };
    try { data = JSON.parse($('#quiz-data').textContent); } catch (e) { /* keep empty */ }
    const body = $('#q-body');
    const step = $('#q-step');
    const qbar = $('#q-bar');
    const total = data.questions.length;
    const maxScore = data.questions.reduce((sum, q) => sum + Math.max(...q.a.map((x) => x.s)), 0);
    let at = 0;
    let score = 0;
    const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = text; return n; };
    const swap = (node) => {
      const old = body.firstElementChild;
      const put = () => { body.textContent = ''; body.appendChild(node); };
      if (old && !calm) { old.classList.add('out'); setTimeout(put, 260); } else put();
    };
    function ask() {
      const q = data.questions[at];
      step.textContent = `Question ${at + 1} / ${total}`;
      qbar.style.setProperty('--to', `${(at / total) * 100}%`);
      const card = el('div', 'q-card');
      card.appendChild(el('h2', '', q.q));
      const list = el('div', 'answers');
      const order = q.a.map((x) => x).sort(() => Math.random() - 0.5);
      order.forEach((ans, i) => {
        const b = el('button', `answer s${ans.s}`);
        b.type = 'button';
        b.style.setProperty('--i', i);
        b.append(el('b', '', 'ABC'[i]), el('span', '', ans.t));
        b.addEventListener('click', (e) => {
          if (list.classList.contains('locked')) return;
          list.classList.add('locked');
          b.classList.add('picked');
          score += ans.s;
          const r = b.getBoundingClientRect();
          const word = ans.s === 2 ? 'HEROIC!' : ans.s === 1 ? 'HMM…' : 'YIKES!';
          pow(e.clientX || r.left + r.width / 2, e.clientY || r.top, word, ans.s === 2 ? '#35e08a' : ans.s === 1 ? '#ffd60a' : '#ff3131');
          beep(ans.s === 2 ? 780 : ans.s === 1 ? 440 : 160, 0.14, ans.s ? 'square' : 'sawtooth', ans.s ? 200 : -80);
          setTimeout(() => { at += 1; if (at < total) ask(); else finish(); }, calm ? 300 : 800);
        });
        list.appendChild(b);
      });
      card.appendChild(list);
      swap(card);
    }
    function finish() {
      step.textContent = 'Verdict';
      qbar.style.setProperty('--to', '100%');
      const res = data.results.filter((r) => score >= r.min).sort((x, y) => x.min - y.min).pop() || data.results[0];
      const card = el('div', 'result');
      card.append(el('span', 'result-ico', res.icon), el('br'), el('span', 'caption tilt-l', `You scored ${score} out of ${maxScore}`), el('h2', '', res.title), el('p', '', res.text));
      const btns = el('div', 'result-btns');
      const again = el('button', 'btn', 'Try again');
      again.type = 'button';
      again.addEventListener('click', () => { at = 0; score = 0; ask(); });
      const go = el('a', 'btn red', 'Summon the real one');
      go.href = data.summon || '#';
      btns.append(again, go);
      card.appendChild(btns);
      swap(card);
      setTimeout(() => {
        const r = quizEl.getBoundingClientRect();
        if (score >= maxScore * 0.75) confetti(r.left + r.width / 2, Math.max(120, r.top + 160));
        [392, 523, 659].forEach((f, i) => setTimeout(() => beep(f, 0.15), i * 110));
      }, 400);
    }
    if (total) { body.textContent = ''; ask(); }
  }

  /* ---------- summon: emergencies ---------- */
  const dispatch = $('#dispatch');
  if (dispatch) {
    const alarms = $$('.alarm');
    const text = $('#dispatch-text');
    const meter = $('#dispatch-meter i');
    const level = $('#dispatch-level');
    const eta = $('#dispatch-eta');
    const sky = $('#signal');
    alarms.forEach((b) => {
      b.addEventListener('click', () => {
        alarms.forEach((x) => x.setAttribute('aria-pressed', x === b));
        typeInto(text, b.dataset.reply);
        meter.style.setProperty('--to', `${b.dataset.level}%`);
        level.textContent = b.dataset.level;
        eta.textContent = b.dataset.eta;
        dispatch.classList.remove('go');
        void dispatch.offsetWidth;
        dispatch.classList.add('go');
        if (sky) { sky.classList.remove('alert'); void sky.offsetWidth; sky.classList.add('alert'); }
        beep(880, 0.12, 'square', -300);
        setTimeout(() => beep(880, 0.12, 'square', -300), 180);
        if (innerWidth < 1080) dispatch.scrollIntoView({ block: 'center', behavior: calm ? 'auto' : 'smooth' });
      });
    });
  }

  /* ---------- end credits: start rolling from the top each time they come into view ---------- */
  const roll = $('#credits-roll');
  if (roll) {
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((entries) => {
        entries.forEach((e) => roll.classList.toggle('rolling', e.isIntersecting));
      }, { threshold: 0.2 }).observe(roll);
    } else {
      roll.classList.add('rolling');
    }
  }

  /* ---------- whack-a-plugin ---------- */
  const holesEl = $('#holes');
  if (holesEl) {
    let plugins = [];
    try { plugins = JSON.parse($('#g-data').textContent); } catch (e) { plugins = []; }
    const bad = plugins.filter((p) => !p.good);
    const good = plugins.filter((p) => p.good);
    const holes = $$('.hole', holesEl);
    const arc = $('#g-arc');
    const scoreEl = $('#g-score');
    const timeEl = $('#g-time');
    const hitsEl = $('#g-hits');
    const bestEl = $('#g-best');
    const verdictEl = $('#g-verdict');
    const startBtn = $('#g-start');
    const hud = $('#hud');
    const START = 23;
    const TIME = 25;
    const verdicts = [
      [0, 'This site loads slower than a pot of soup cooks. Try again.'],
      [40, 'It opens on a phone now. In theory.'],
      [60, 'The hosting company has stopped calling in tears.'],
      [80, 'Google nods approvingly. So close!'],
      [100, '100! You’re hired as an intern. Cape issued later.'],
    ];
    const state = { on: false, speed: START, hits: 0, left: TIME, tick: 0, spawn: 0, t0: 0 };
    const up = new Map(); // hole -> { plugin, timer }

    const best = parseInt(store.get('p2-best'), 10);
    if (best) bestEl.textContent = best;

    function paint() {
      const s = Math.max(0, Math.min(100, Math.round(state.speed)));
      arc.style.strokeDashoffset = 100 - s;
      arc.style.stroke = s >= 90 ? '#35e08a' : s >= 50 ? '#ffd60a' : '#ff3131';
      scoreEl.textContent = s;
      timeEl.textContent = Math.max(0, state.left).toFixed(1);
      hitsEl.textContent = state.hits;
    }
    function lower(hole, cls) {
      const item = up.get(hole);
      if (!item) return;
      clearTimeout(item.timer);
      up.delete(hole);
      hole.classList.remove('up', 'good');
      hole.setAttribute('aria-label', hole.getAttribute('aria-label').replace(/, .*/, ', empty'));
      if (cls) {
        hole.classList.add(cls);
        setTimeout(() => hole.classList.remove(cls), 400);
      }
    }
    function spawn() {
      if (!state.on) return;
      const elapsed = (performance.now() - state.t0) / 1000;
      const free = holes.filter((h) => !up.has(h));
      if (free.length && bad.length) {
        const hole = free[Math.floor(Math.random() * free.length)];
        const pool = good.length && Math.random() < 0.16 ? good : bad;
        const plugin = pool[Math.floor(Math.random() * pool.length)];
        $('.mole-ico', hole).textContent = plugin.icon;
        $('.mole-name', hole).textContent = plugin.name;
        hole.classList.toggle('good', plugin.good);
        hole.classList.add('up');
        hole.setAttribute('aria-label', hole.getAttribute('aria-label').replace(/, .*/, `, ${plugin.name}`));
        const stay = Math.max(800, 1500 - elapsed * 26);
        const timer = setTimeout(() => {
          if (!plugin.good && state.on) { state.speed = Math.max(0, state.speed - 3); beep(140, 0.12, 'sawtooth', -60); }
          lower(hole, plugin.good ? '' : 'missed');
          paint();
        }, stay);
        up.set(hole, { plugin, timer });
      }
      state.spawn = setTimeout(spawn, Math.max(330, 760 - elapsed * 16));
    }
    function whack(hole) {
      const item = up.get(hole);
      if (!state.on || !item) return;
      const r = hole.getBoundingClientRect();
      if (item.plugin.good) {
        state.speed = Math.max(0, state.speed - 15);
        pow(r.left + r.width / 2, r.top + r.height / 2, item.plugin.sfx, '#ff3131');
        hud.classList.add('hit');
        setTimeout(() => hud.classList.remove('hit'), 400);
        beep(200, 0.35, 'sawtooth', -150);
      } else {
        state.hits += 1;
        state.speed = Math.min(100, state.speed + 6);
        pow(r.left + r.width / 2, r.top + r.height / 2, item.plugin.sfx);
        beep(500 + state.hits * 25, 0.08, 'square', 300);
      }
      lower(hole, 'smash');
      paint();
      if (state.speed >= 100) end();
    }
    function end() {
      state.on = false;
      clearInterval(state.tick);
      clearTimeout(state.spawn);
      holes.forEach((h) => lower(h));
      const s = Math.round(state.speed);
      verdictEl.textContent = verdicts.filter(([min]) => s >= min).pop()[1];
      const prevBest = parseInt(store.get('p2-best'), 10) || 0;
      if (s > prevBest) { store.set('p2-best', s); bestEl.textContent = s; }
      startBtn.textContent = 'Play again';
      startBtn.disabled = false;
      if (s >= 100) {
        const r = hud.getBoundingClientRect();
        ['KA-POW!', '100!', 'ZOOM!'].forEach((w, i) => setTimeout(() => pow(r.left + 60 + i * 90, r.top + 80, w, '#35e08a'), i * 180));
        confetti(r.left + r.width / 2, r.top + r.height / 2);
        [523, 659, 784, 1047].forEach((f, i) => setTimeout(() => beep(f, 0.16), i * 120));
      }
      paint();
    }
    function start() {
      Object.assign(state, { on: true, speed: START, hits: 0, left: TIME, t0: performance.now() });
      verdictEl.textContent = 'Smash them! But not the backup!';
      startBtn.disabled = true;
      startBtn.textContent = 'Smashing…';
      paint();
      state.tick = setInterval(() => {
        state.left = TIME - (performance.now() - state.t0) / 1000;
        if (state.left <= 0) { state.left = 0; end(); } else paint();
      }, 100);
      spawn();
      if (innerWidth < 1080) holesEl.scrollIntoView({ block: 'center', behavior: calm ? 'auto' : 'smooth' });
    }
    startBtn.addEventListener('click', start);
    holes.forEach((h) => h.addEventListener('pointerdown', (e) => { e.preventDefault(); whack(h); }));
    holes.forEach((h) => h.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); whack(h); } }));
    document.addEventListener('keydown', (e) => {
      if (!state.on || e.metaKey || e.ctrlKey || e.altKey) return;
      const n = parseInt(e.key, 10);
      if (n >= 1 && n <= 9) whack(holes[n - 1]);
    });
    document.addEventListener('visibilitychange', () => { if (document.hidden && state.on) end(); });
    paint();
  }
})();
