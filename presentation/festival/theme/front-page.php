<?php
get_header();

$days    = afterglow_days();
$stages  = afterglow_stages();
$acts    = afterglow_acts();
$poster  = $acts;
usort($poster, fn($a, $b) => [$a['tier'], $a['name']] <=> [$b['tier'], $b['name']]);
$featured = array_values(array_filter($poster, fn($a) => $a['thumb']));
$heads    = array_values(array_filter($poster, fn($a) => $a['tier'] === 1));
$slot     = fn($a) => sprintf('%s · %s–%s · %s', $days[$a['day']][0], $a['start'], $a['end'], $stages[$a['stage']][0] ?? '');
?>

<section class="hero" id="top">
  <div class="hero__img"><?php echo afterglow_img('afterglow-hero', 'afterglow-xl', ['loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw']); ?></div>
  <div class="hero__mesh" aria-hidden="true"><i></i><i></i><i></i></div>

  <div class="hero__top">
    <span>16 — 18 July 2027</span>
    <span>Praia do Guincho, Portugal</span>
  </div>

  <h1 class="hero__title" aria-label="Afterglow">
    <span class="hero__line"><span>After</span></span>
    <span class="hero__line hero__line--b"><span>glow</span></span>
  </h1>

  <div class="sticker" aria-hidden="true">
    <svg viewBox="0 0 200 200"><defs><path id="circ" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs>
      <text><textPath href="#circ">3 nights ✦ <?php echo count($acts); ?> acts ✦ 3 stages ✦ 1 ocean ✦ </textPath></text></svg>
    <b>’27</b>
  </div>

  <div class="hero__foot">
    <p class="hero__lead">Three nights of electronic, indie and everything after dark — on a beach at the western edge of Europe.</p>
    <div class="count" aria-label="Countdown to gates">
      <div><b data-cd="d">000</b><span>days</span></div>
      <div><b data-cd="h">00</b><span>hours</span></div>
      <div><b data-cd="m">00</b><span>min</span></div>
      <div><b data-cd="s">00</b><span>sec</span></div>
    </div>
    <div class="hero__cta">
      <a class="pill pill--lime pill--lg" href="#tickets">Get tickets</a>
      <a class="pill pill--lg" href="#lineup">See the line-up</a>
    </div>
  </div>
</section>

<div class="tape" aria-hidden="true">
  <div class="tape__track">
    <?php for ($i = 0; $i < 2; $i++) : foreach ($heads as $h) : ?>
      <span><?php echo esc_html($h['name']); ?></span><i>✦</i>
    <?php endforeach; ?><span>3 nights</span><i>✦</i><span>Guincho beach</span><i>✦</i><?php endfor; ?>
  </div>
</div>

<section class="lineup" id="lineup">
  <header class="head">
    <p class="kicker" data-reveal>Line-up 2027</p>
    <h2 class="display" data-reveal>Who’s <em>playing</em></h2>
    <div class="chips" data-filter-group="lineup" data-reveal>
      <button class="chip is-active" data-day="*">All days</button>
      <?php foreach ($days as $key => [$name, $date]) : ?>
        <button class="chip" data-day="<?php echo esc_attr($key); ?>"><?php echo esc_html($name); ?> <small><?php echo esc_html($date); ?></small></button>
      <?php endforeach; ?>
    </div>
    <p class="lineup__hint" data-reveal>Tap a name to add it to <b>My night</b> ♥</p>
  </header>

  <div class="poster" data-reveal>
    <?php foreach ($poster as $a) : ?>
      <button class="act act--t<?php echo esc_attr($a['tier']); ?>" type="button"
              data-save="<?php echo esc_attr($a['id']); ?>" data-day="<?php echo esc_attr($a['day']); ?>"
              data-img="<?php echo esc_url($a['img']); ?>" data-slot="<?php echo esc_attr($slot($a)); ?>" aria-pressed="false">
        <?php echo esc_html($a['name']); ?>
      </button>
    <?php endforeach; ?>
  </div>
</section>

<section class="feat">
  <header class="head head--row">
    <h2 class="display display--sm" data-reveal>Don’t <em>miss</em></h2>
    <p class="kicker" data-reveal>Drag →</p>
  </header>
  <div class="feat__row" data-drag>
    <?php foreach ($featured as $i => $a) : ?>
      <article class="card" data-reveal style="--d: <?php echo esc_attr(min($i, 4) * .07); ?>s">
        <div class="card__img"><?php echo wp_get_attachment_image($a['thumb'], 'large', false, ['loading' => 'lazy', 'alt' => $a['name'], 'draggable' => 'false', 'sizes' => '(min-width: 900px) 28vw, 70vw']); ?></div>
        <span class="tag tag--<?php echo esc_attr($a['stage']); ?>"><?php echo esc_html($stages[$a['stage']][0] ?? ''); ?></span>
        <?php echo afterglow_save_button($a); ?>
        <div class="card__body">
          <h3><?php echo esc_html($a['name']); ?></h3>
          <p><?php echo esc_html($a['genre']); ?> · <?php echo esc_html($a['origin']); ?></p>
          <p class="card__slot"><?php echo esc_html($days[$a['day']][0]); ?> · <?php echo esc_html($a['start']); ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="tt" id="timetable">
  <header class="head">
    <p class="kicker" data-reveal>Plan it</p>
    <h2 class="display" data-reveal>Time<em>table</em></h2>
    <div class="chips" data-filter-group="timetable" data-reveal>
      <?php $first = true; foreach ($days as $key => [$name, $date]) : ?>
        <button class="chip<?php echo $first ? ' is-active' : ''; ?>" data-day="<?php echo esc_attr($key); ?>"><?php echo esc_html($name); ?> <small><?php echo esc_html($date); ?></small></button>
      <?php $first = false; endforeach; ?>
    </div>
  </header>

  <?php $first = true; foreach ($days as $dkey => [$dname]) : ?>
    <div class="tt__scroll<?php echo $first ? ' is-active' : ''; ?>" data-day-panel="<?php echo esc_attr($dkey); ?>">
      <div class="tt__grid" style="--slots: <?php echo esc_attr(AFTERGLOW_SLOTS); ?>; --stages: <?php echo count($stages); ?>">
        <?php $col = 2; foreach ($stages as $skey => [$sname]) : ?>
          <div class="tt__stage tag--<?php echo esc_attr($skey); ?>" style="grid-column: <?php echo esc_attr($col++); ?>"><?php echo esc_html($sname); ?></div>
        <?php endforeach; ?>
        <?php for ($h = 0; $h <= AFTERGLOW_SLOTS / 2; $h++) : ?>
          <div class="tt__hour" style="grid-row: <?php echo esc_attr($h * 2 + 2); ?>"><?php echo esc_html(sprintf('%02d:00', (AFTERGLOW_DAY_START + $h) % 24)); ?></div>
        <?php endfor; ?>
        <?php foreach ($acts as $a) :
            if ($a['day'] !== $dkey) continue;
            $col = array_search($a['stage'], array_keys($stages), true);
            if ($col === false) continue;
            $row_a = intdiv($a['from'], AFTERGLOW_SLOT_MIN) + 2;
            $row_b = intdiv($a['to'], AFTERGLOW_SLOT_MIN) + 2; ?>
          <div class="slot slot--<?php echo esc_attr($a['stage']); ?> slot--t<?php echo esc_attr($a['tier']); ?>" style="grid-column: <?php echo esc_attr($col + 2); ?>; grid-row: <?php echo esc_attr($row_a . ' / ' . $row_b); ?>">
            <div><b><?php echo esc_html($a['name']); ?></b><span><?php echo esc_html($a['start'] . ' – ' . $a['end']); ?> · <?php echo esc_html($a['genre']); ?></span></div>
            <?php echo afterglow_save_button($a); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php $first = false; endforeach; ?>
</section>

<section class="stages" id="stages">
  <header class="head">
    <p class="kicker" data-reveal>The site</p>
    <h2 class="display" data-reveal>Three <em>stages,</em><br>one beach</h2>
  </header>
  <div class="stages__grid">
    <?php $imgs = ['sun' => 'afterglow-sun', 'tide' => 'afterglow-tide', 'vault' => 'afterglow-vault']; $n = 0; foreach ($stages as $key => [$name, $text]) : ?>
      <article class="stage stage--<?php echo esc_attr($key); ?>" data-reveal style="--d: <?php echo esc_attr($n * .1); ?>s">
        <div class="stage__img"><?php echo afterglow_img($imgs[$key], 'large', ['sizes' => '(min-width: 900px) 33vw, 100vw']); ?></div>
        <span class="stage__no">0<?php echo esc_html(++$n); ?></span>
        <div class="stage__body"><h3><?php echo esc_html($name); ?></h3><p><?php echo esc_html($text); ?></p></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="tix" id="tickets">
  <header class="head">
    <p class="kicker" data-reveal>Tickets</p>
    <h2 class="display" data-reveal>Pick your <em>pass</em></h2>
  </header>
  <div class="tix__grid">
    <?php
    $tiers = [
        ['General', 189, '3-day pass', ['All three nights, all three stages', 'Free shuttle from Cascais station', 'Re-entry until midnight'], 82, ''],
        ['Plus', 289, '3-day pass', ['Everything in General', 'Fast-lane entry and lockers', 'Raised viewing deck at Sun Stage', 'Welcome drink each night'], 64, 'Most picked'],
        ['Backstage', 549, '3-day pass', ['Everything in Plus', 'Side-of-stage access at Tide', 'Artist-village bar and dinner', 'Boat transfer from Lisbon'], 91, 'Almost gone'],
    ];
    foreach ($tiers as $i => [$name, $price, $unit, $perks, $sold, $badge]) : ?>
      <article class="pass<?php echo $i === 1 ? ' pass--hot' : ''; ?>" data-reveal style="--d: <?php echo esc_attr($i * .1); ?>s">
        <?php if ($badge) : ?><span class="pass__badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
        <h3><?php echo esc_html($name); ?></h3>
        <p class="pass__price"><sup>€</sup><?php echo esc_html($price); ?><span><?php echo esc_html($unit); ?></span></p>
        <ul><?php foreach ($perks as $perk) : ?><li><?php echo esc_html($perk); ?></li><?php endforeach; ?></ul>
        <div class="pass__meter" style="--sold: <?php echo esc_attr($sold); ?>%"><i></i></div>
        <p class="pass__sold"><?php echo esc_html($sold); ?>% of first release claimed</p>
        <button class="pill pill--lg<?php echo $i === 1 ? ' pill--lime' : ''; ?>" type="button" data-pick="<?php echo esc_attr($name); ?>">Join the <?php echo esc_html($name); ?> list</button>
      </article>
    <?php endforeach; ?>
  </div>

  <form class="wait" id="waitlist" novalidate data-reveal>
    <div>
      <h3>Second release drops <em>1 February.</em></h3>
      <p>Leave your email and get the link an hour before everyone else. <span class="wait__tier"></span></p>
    </div>
    <div class="wait__row">
      <input type="text" name="website" class="wait__hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input type="hidden" name="tier" value="">
      <input type="email" name="email" placeholder="you@email.com" autocomplete="email" aria-label="Email" required>
      <button class="pill pill--lime pill--lg" type="submit">Notify me</button>
    </div>
    <p class="wait__msg" role="status" aria-live="polite"></p>
  </form>
</section>

<section class="info" id="info">
  <header class="head">
    <p class="kicker" data-reveal>Good to know</p>
    <h2 class="display display--sm" data-reveal>Before you <em>go</em></h2>
  </header>
  <div class="faq">
    <?php
    $faq = [
        'Where exactly is it?' => 'On the dunes behind Praia do Guincho, 35 minutes west of Lisbon. Free shuttles run from Cascais station every ten minutes from 15:00 until an hour after the last set.',
        'What time do things start and finish?' => 'Gates open at 16:00 each day. Sun Stage and Tide close around 01:00; The Vault runs until 04:00.',
        'Can I camp?' => 'Yes — Afterglow Camp is a ten-minute walk from the gates, with pre-pitched tents, showers and a breakfast canteen. Camping passes go on sale with the second ticket release.',
        'Is it cashless?' => 'Entirely. Top up your wristband in the app or at any bar; unused balance is refunded automatically after the festival.',
        'What about the wind?' => 'Guincho is famous for it. Evenings get cool even in July — bring a layer, and leave the umbrella at home.',
        'How old do I need to be?' => '18 and over. Bring photo ID that matches the name on your ticket.',
    ];
    foreach ($faq as $q => $answer) : ?>
      <details data-reveal><summary><?php echo esc_html($q); ?><i></i></summary><p><?php echo esc_html($answer); ?></p></details>
    <?php endforeach; ?>
  </div>
</section>

<button class="fab" type="button" aria-controls="mynight" aria-expanded="false">
  <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 20.5 4.2 12.9a4.9 4.9 0 0 1 7-6.9l.8.8.8-.8a4.9 4.9 0 0 1 7 6.9z"/></svg>
  My night <b class="fab__n">0</b>
</button>
<div class="scrim" hidden></div>
<aside class="drawer" id="mynight" aria-label="My night" aria-hidden="true">
  <header><h2>My <em>night</em></h2><button class="drawer__close" type="button" aria-label="Close">✕</button></header>
  <div class="drawer__body"></div>
  <p class="drawer__empty">Nothing saved yet. Tap any name in the line-up or the ♥ in the timetable and your personal schedule builds itself here.</p>
  <footer><button class="pill drawer__clear" type="button">Clear all</button><span class="drawer__note">Saved on this device</span></footer>
</aside>
<img class="peek" alt="" aria-hidden="true">

<?php get_footer(); ?>
