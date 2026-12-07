(() => {
  // Reveal blocks on scroll
  const reveal = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    reveal.forEach((el) => io.observe(el));
  } else {
    reveal.forEach((el) => el.classList.add('in'));
  }

  // Game: delete plugins, PageSpeed goes up
  const plugins = [...document.querySelectorAll('#plugins .plugin')];
  const arc = document.getElementById('gauge-arc');
  const scoreEl = document.getElementById('gauge-score');
  const verdictEl = document.getElementById('gauge-verdict');
  const START = 23;
  const verdicts = [
    [0, 'This site loads slower than a pot of soup cooks.'],
    [40, 'You can now open it on a phone. In theory.'],
    [60, 'The hosting company has stopped calling in tears.'],
    [80, 'Google nods approvingly.'],
    [95, 'So close. Don’t stop now!'],
    [100, '100! You’re hired as an intern. Cape issued later.'],
  ];

  function render() {
    if (!arc) return;
    const dead = plugins.filter((p) => p.classList.contains('dead')).length;
    const score = plugins.length
      ? Math.round(START + (100 - START) * (dead / plugins.length))
      : START;
    arc.style.strokeDashoffset = 100 - score;
    arc.style.stroke = score >= 90 ? '#3ddc84' : score >= 50 ? '#ffd23f' : '#ef3e36';
    scoreEl.textContent = score;
    verdictEl.textContent = verdicts.filter(([min]) => score >= min).pop()[1];
  }

  plugins.forEach((p) => {
    p.addEventListener('click', () => {
      if (p.classList.contains('dead')) return;
      const pow = document.createElement('span');
      pow.className = 'pow';
      pow.textContent = p.dataset.sfx || 'BAM!';
      p.appendChild(pow);
      pow.addEventListener('animationend', () => pow.remove());
      p.classList.add('dead');
      p.setAttribute('aria-disabled', 'true');
      render();
    });
  });

  const reset = document.getElementById('game-reset');
  if (reset) {
    reset.addEventListener('click', () => {
      plugins.forEach((p) => { p.classList.remove('dead'); p.removeAttribute('aria-disabled'); });
      render();
    });
  }
  render();

  // “WordPress” counter
  const btn = document.getElementById('wp-btn');
  const nEl = document.getElementById('wp-n');
  const sayEl = document.getElementById('wp-say');
  const lines = {
    1: 'Good start. In the profile that’s just line one.',
    5: 'Five. The paragraph isn’t over yet.',
    10: 'Ten. The SEO plugin just turned green with joy.',
    20: 'Twenty. Elementor asks to be mentioned too.',
    30: 'Thirty. WooCommerce is sulking quietly.',
    50: 'Fifty! Matt Mullenweg just felt a warm glow.',
    75: 'Seventy-five. You still haven’t caught up with the original.',
    100: 'ONE HUNDRED. You are now a WordPress developer WordPress expert WordPress.',
  };
  let n = 0;
  if (btn) {
    btn.addEventListener('click', () => {
      n += 1;
      nEl.textContent = n;
      if (lines[n]) sayEl.textContent = lines[n];
      nEl.animate(
        [{ transform: 'scale(1.25) rotate(-4deg)' }, { transform: 'scale(1) rotate(0)' }],
        { duration: 180, easing: 'ease-out' }
      );
    });
  }
})();
