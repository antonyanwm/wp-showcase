<?php
get_header();
$profile = p2_profile_url();
$cards   = p2_items('p2_card');
$lines   = wp_list_pluck(p2_items('p2_line'), 'post_title');
$frames  = p2_items('p2_frame');
?>

<?php if ($cards) : ?>
<div class="trailer" id="trailer" role="dialog" aria-label="Opening trailer">
  <div class="t-screen">
    <div class="t-grain" aria-hidden="true"></div>
    <div class="t-count" id="t-count" aria-hidden="true"></div>
    <?php foreach ($cards as $i => $c) : ?>
      <div class="t-card<?php echo $i === count($cards) - 1 ? ' t-title' : ''; ?>">
        <strong><?php echo esc_html($c->post_title); ?></strong>
        <em><?php echo esc_html(wp_strip_all_tags($c->post_content)); ?></em>
      </div>
    <?php endforeach; ?>
    <div class="t-flash" aria-hidden="true"></div>
  </div>
  <button class="t-skip" id="t-skip" type="button">Skip trailer ▸</button>
  <span class="t-rating" aria-hidden="true">Rated W — for WordPress</span>
</div>
<?php endif; ?>

<section class="hero" id="cover">
  <div class="hero-sky" aria-hidden="true">
    <div class="rays" data-depth="6"></div>
    <div class="stars-sky"></div>
    <i class="comet"></i><i class="comet two"></i>
    <div class="moon" data-depth="10"></div>
    <svg class="skyline" data-depth="16" viewBox="0 0 1200 240" preserveAspectRatio="xMidYMax slice">
      <defs>
        <pattern id="win" width="16" height="20" patternUnits="userSpaceOnUse">
          <rect x="4" y="5" width="6" height="8" fill="#ffd60a"/>
        </pattern>
      </defs>
      <g fill="#120a2e">
        <rect x="0" y="150" width="70" height="90"/><rect x="60" y="110" width="56" height="130"/>
        <rect x="120" y="140" width="80" height="100"/><rect x="196" y="80" width="50" height="160"/>
        <rect x="250" y="126" width="74" height="114"/><rect x="330" y="96" width="44" height="144"/>
        <rect x="380" y="150" width="90" height="90"/><rect x="474" y="116" width="60" height="124"/>
        <polygon points="566,240 578,96 586,96 590,58 596,58 599,6 602,58 608,58 612,96 620,96 632,240"/>
        <rect x="640" y="130" width="70" height="110"/><rect x="716" y="88" width="48" height="152"/>
        <rect x="770" y="144" width="86" height="96"/><rect x="860" y="104" width="54" height="136"/>
        <rect x="920" y="136" width="76" height="104"/><rect x="1000" y="74" width="46" height="166"/>
        <rect x="1050" y="124" width="70" height="116"/><rect x="1124" y="150" width="76" height="90"/>
      </g>
      <g fill="url(#win)" opacity=".85">
        <rect x="60" y="110" width="56" height="130"/><rect x="196" y="80" width="50" height="160"/>
        <rect x="330" y="96" width="44" height="144"/><rect x="474" y="116" width="60" height="124"/>
        <rect x="716" y="88" width="48" height="152"/><rect x="860" y="104" width="54" height="136"/>
        <rect x="1000" y="74" width="46" height="166"/>
      </g>
    </svg>
  </div>

  <div class="wrap hero-grid">
    <div class="hero-text">
      <span class="caption tilt-l">Version 2 · the sequel no slow website asked for</span>
      <h1><span>Pavel</span><span>Popov</span></h1>
      <p class="tagline">Cache Me If You Can</p>
      <p class="hero-lead">
        He came. He took a backup. He deleted the slider. 130+ websites later, the terror of slow
        WordPress is back — bigger, faster and with a suspiciously cinematic intro.
      </p>
      <div class="hero-cta">
        <a class="btn red" href="#game">Play the game</a>
        <a class="btn" href="#origin">Origin story</a>
        <button class="btn ghost" id="replay" type="button">▶ Replay trailer</button>
      </div>
    </div>

    <div class="hero-art">
      <div class="speed" aria-hidden="true"></div>
      <?php get_template_part('parts/hero', null, ['class' => 'hero-fig', 'depth' => '-14']); ?>
      <div class="bubble hero-bubble" data-depth="-24" aria-live="off">
        <span id="typed" data-lines="<?php echo esc_attr(wp_json_encode(array_values($lines))); ?>"><?php echo esc_html($lines[0] ?? ''); ?></span><i class="caret" aria-hidden="true"></i>
      </div>
      <div class="burst hero-burst" data-depth="-30"><span><b>100%</b>Job Success</span></div>
      <div class="burst hero-burst two" data-depth="-20"><span><b>v2</b>now with cape physics</span></div>
    </div>
  </div>
  <a class="scroll-cue" href="#origin">Roll film <span aria-hidden="true">▼</span></a>
</section>

<div class="ticker" aria-hidden="true">
  <div class="ticker-track">
    <?php
    $words = ['130+ websites', 'BAM!', 'PageSpeed 98–100', 'WHOOSH!', '5.0 out of 5', 'KA-POW!', 'Rising Talent', 'POOF!', '$29 an hour', 'CHA-CHING!', 'Version 2', 'ZOOM!'];
    foreach (array_merge($words, $words) as $w) {
        echo '<span>' . esc_html($w) . '</span>';
    }
    ?>
  </div>
</div>

<section class="section origin" id="origin">
  <div class="wrap">
    <?php p2_head('01', 'The origin story', 'Every hero has one. His involves a Friday, a button and a very white screen.'); ?>
  </div>
  <div class="reel-wrap reveal" data-fx="up">
    <div class="reel" id="reel" tabindex="0" aria-label="Origin story, <?php echo count($frames); ?> panels. Use arrow keys to move.">
      <?php foreach ($frames as $i => $f) :
          $sfx = p2_meta($f, 'sfx'); ?>
        <article class="frame tone-<?php echo esc_attr(p2_meta($f, 'tone') ?: 'cyan'); ?>">
          <span class="frame-n"><?php echo (int) $i + 1; ?></span>
          <span class="caption"><?php echo esc_html($f->post_title); ?></span>
          <span class="bubble <?php echo p2_meta($f, 'side') === 'right' ? 'right' : ''; ?>"><?php echo esc_html(p2_meta($f, 'bubble')); ?></span>
          <div class="scene" aria-hidden="true"><?php echo esc_html(p2_meta($f, 'scene')); ?></div>
          <?php if ($sfx) : ?><span class="sfx"><?php echo esc_html($sfx); ?></span><?php endif; ?>
          <p class="foot"><?php echo p2_text($f); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="wrap reel-ctrl">
    <button class="btn small" id="reel-prev" type="button" aria-label="Previous panel">◀ Back</button>
    <span class="reel-pos" id="reel-pos" aria-live="polite">Panel 1 / <?php echo count($frames); ?></span>
    <button class="btn small red" id="reel-next" type="button" aria-label="Next panel">Next ▶</button>
  </div>
</section>

<section class="section" id="dossier">
  <div class="wrap">
    <?php p2_head('02', 'The secret dossier', 'The numbers are real — straight from his Upwork profile. Flip a card for the classified commentary.'); ?>
    <div class="stats">
      <?php foreach (p2_items('p2_stat') as $i => $s) : ?>
        <button class="flip reveal" data-fx="slam" style="--i:<?php echo (int) $i; ?>" type="button" aria-pressed="false">
          <span class="flip-in">
            <span class="face front">
              <span class="stamp">fact</span>
              <b data-count><?php echo esc_html(p2_meta($s, 'value')); ?></b>
              <span class="label"><?php echo esc_html($s->post_title); ?></span>
              <span class="hint">flip ↻</span>
            </span>
            <span class="face back">
              <span class="tag">Classified</span>
              <span class="joke"><?php echo esc_html(wp_strip_all_tags($s->post_content)); ?></span>
            </span>
          </span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section powers" id="powers">
  <div class="wrap">
    <?php p2_head('03', 'Superpowers', 'Not from a radioactive spider. From eight years of reading other people’s functions.php. Which is worse.'); ?>
    <div class="power-grid">
      <?php foreach (p2_items('p2_power') as $i => $p) :
          $level = max(0, min(100, (int) p2_meta($p, 'level'))); ?>
        <article class="power reveal" data-fx="up" style="--i:<?php echo (int) $i; ?>">
          <div class="panel power-in" data-tilt>
            <span class="sfx"><?php echo esc_html(p2_meta($p, 'sfx')); ?></span>
            <span class="power-ico" aria-hidden="true"><?php echo esc_html(p2_meta($p, 'icon')); ?></span>
            <h3><?php echo esc_html($p->post_title); ?></h3>
            <p><?php echo p2_text($p); ?></p>
            <div class="meter" role="img" aria-label="Power level <?php echo $level; ?> out of 100">
              <i style="--to:<?php echo $level; ?>%"></i><span><?php echo $level; ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section villains" id="villains">
  <div class="wrap">
    <?php p2_head('04', 'Rogues gallery', 'Every sequel needs more villains. All six tried their luck on a website near you. All six met the same man.'); ?>
    <div class="wanted-grid">
      <?php foreach (p2_items('p2_villain') as $i => $v) :
          $threat = max(0, min(100, (int) p2_meta($v, 'threat'))); ?>
        <article class="wanted reveal" data-fx="drop" style="--i:<?php echo (int) $i; ?>">
          <span class="pin" aria-hidden="true"></span>
          <span class="wanted-top">Wanted</span>
          <div class="mug" aria-hidden="true"><?php echo esc_html(p2_meta($v, 'icon')); ?></div>
          <h3><?php echo esc_html($v->post_title); ?></h3>
          <p><?php echo p2_text($v); ?></p>
          <div class="meter threat" role="img" aria-label="Threat level <?php echo $threat; ?> out of 100">
            <i style="--to:<?php echo $threat; ?>%"></i><span>threat <?php echo $threat; ?></span>
          </div>
          <p class="weak"><b>Weakness:</b> <?php echo esc_html(p2_meta($v, 'weakness')); ?></p>
          <span class="busted" aria-hidden="true">Busted</span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section game" id="game">
  <div class="wrap">
    <?php p2_head('05', 'Whack-a-plugin', 'The client installed everything. Junk plugins pop up — smash them before they escape. Do not hit the backup. Never hit the backup.'); ?>
    <div class="game-grid">
      <div class="panel hud" id="hud">
        <svg width="240" height="140" viewBox="0 0 240 140" aria-hidden="true">
          <path d="M20 128 A100 100 0 0 1 220 128" fill="none" stroke="#120a2e" stroke-width="30"/>
          <path id="g-arc" d="M20 128 A100 100 0 0 1 220 128" fill="none" stroke="#ff3131" stroke-width="20" pathLength="100" stroke-dasharray="100" stroke-dashoffset="77"/>
        </svg>
        <div class="hud-score"><b id="g-score">23</b><span>PageSpeed</span></div>
        <div class="hud-row">
          <span>Time <b id="g-time">25.0</b></span>
          <span>Smashed <b id="g-hits">0</b></span>
          <span>Best <b id="g-best">–</b></span>
        </div>
        <p class="verdict" id="g-verdict" aria-live="polite">Get to 100 before the timer runs out.</p>
        <button class="btn red" id="g-start" type="button">Start smashing</button>
        <p class="legend">Smash: everything. Except <span>💾 Backup</span> and <span>🛡️ Security</span>. Keys 1–9 work too.</p>
      </div>
      <div class="holes" id="holes">
        <?php for ($h = 1; $h <= 9; $h++) : ?>
          <button class="hole" type="button" aria-label="Slot <?php echo $h; ?>, empty">
            <span class="key" aria-hidden="true"><?php echo $h; ?></span>
            <span class="mole"><span class="mole-ico" aria-hidden="true"></span><span class="mole-name"></span></span>
          </button>
        <?php endfor; ?>
      </div>
    </div>
    <script type="application/json" id="g-data"><?php
      echo wp_json_encode(array_map(function ($pl) {
          return [
              'name' => $pl->post_title,
              'icon' => p2_meta($pl, 'icon'),
              'sfx'  => p2_meta($pl, 'sfx') ?: 'BAM!',
              'good' => (bool) p2_meta($pl, 'good'),
          ];
      }, p2_items('p2_plugin')));
    ?></script>
  </div>
</section>

<section class="section critics" id="critics">
  <div class="wrap">
    <?php p2_head('06', 'Critics are raving', 'The humans were busy, so we asked the plugins, servers and mockups who worked with him.'); ?>
    <div class="reviews">
      <?php foreach (p2_items('p2_review') as $i => $r) :
          $stars = max(1, min(5, (int) p2_meta($r, 'stars'))); ?>
        <figure class="panel review reveal" data-fx="<?php echo $i % 2 ? 'right' : 'left'; ?>" style="--i:<?php echo (int) $i; ?>">
          <div class="stars" aria-label="<?php echo $stars; ?> out of 5">
            <?php for ($s = 1; $s <= 5; $s++) : ?><span class="<?php echo $s <= $stars ? 'on' : ''; ?>" style="--s:<?php echo $s; ?>">★</span><?php endfor; ?>
          </div>
          <blockquote>“<?php echo p2_text($r); ?>”</blockquote>
          <figcaption>
            <span class="who"><?php echo esc_html($r->post_title); ?></span>
            <span class="role"><?php echo esc_html(p2_meta($r, 'role')); ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <div class="panel real-rating reveal" data-fx="slam">
      <b>5.0</b>
      <span>This part is not a joke: his real Upwork rating is 5.0 across four reviews from actual humans, with 100% Job Success.</span>
      <a class="btn" href="<?php echo esc_url($profile); ?>" target="_blank" rel="noopener">Check on Upwork ↗</a>
    </div>
  </div>
</section>

<section class="section" id="tickets">
  <div class="wrap">
    <?php p2_head('07', 'Box office', 'Two of these tickets are real. The stamp gives it away.'); ?>
    <div class="tickets">
      <?php foreach (p2_items('p2_price') as $i => $pr) :
          $real = (bool) p2_meta($pr, 'real'); ?>
        <div class="ticket reveal<?php echo $real ? ' real' : ''; ?>" data-fx="up" style="--i:<?php echo (int) $i; ?>">
          <div class="ticket-main">
            <span class="admit">Admit one</span>
            <strong><?php echo esc_html($pr->post_title); ?></strong>
            <?php if ($real) : ?><span class="stamp">fact</span><?php endif; ?>
          </div>
          <div class="ticket-stub"><?php echo esc_html(p2_meta($pr, 'price')); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section faq-sec" id="faq">
  <div class="wrap narrow">
    <?php p2_head('08', 'Ask the hero'); ?>
    <div class="faq">
      <?php foreach (p2_items('p2_faq') as $i => $q) : ?>
        <details class="reveal" data-fx="up" style="--i:<?php echo (int) $i; ?>">
          <summary><?php echo esc_html($q->post_title); ?></summary>
          <div class="answer"><p><?php echo p2_text($q); ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section more" id="more">
  <div class="wrap">
    <?php p2_head('09', 'Extended universe', 'The movie is over, the franchise is not. Pick a spin-off.'); ?>
    <div class="more-grid">
      <a class="panel more-card reveal" data-fx="up" style="--i:0" href="<?php echo esc_url(p2_link('case-files')); ?>">
        <span class="more-ico" aria-hidden="true">🗂️</span><h3>Case Files</h3><p>Six websites. Six rescues. Before and after.</p><span class="more-go">Open ▸</span>
      </a>
      <a class="panel more-card reveal" data-fx="up" style="--i:1" href="<?php echo esc_url(p2_link('daily-cache')); ?>">
        <span class="more-ico" aria-hidden="true">🗞️</span><h3>The Daily Cache</h3><p>All the news that loads in under two seconds.</p><span class="more-go">Read ▸</span>
      </a>
      <a class="panel more-card reveal" data-fx="up" style="--i:2" href="<?php echo esc_url(p2_link('hero-test')); ?>">
        <span class="more-ico" aria-hidden="true">🧪</span><h3>Hero Test</h3><p>Six questions. Are you a hero or a popup?</p><span class="more-go">Take it ▸</span>
      </a>
      <a class="panel more-card reveal" data-fx="up" style="--i:3" href="<?php echo esc_url(p2_link('summon')); ?>">
        <span class="more-ico" aria-hidden="true">🚨</span><h3>Summon</h3><p>Light the signal. State your emergency.</p><span class="more-go">Signal ▸</span>
      </a>
    </div>
  </div>
</section>

<section class="credits" id="credits">
  <div class="credits-roll" id="credits-roll" tabindex="0" aria-label="End credits">
    <div class="credits-in">
      <p class="credits-title">Popov<small>Cache Me If You Can</small></p>
      <?php foreach (p2_items('p2_credit') as $c) : ?>
        <p><span><?php echo esc_html($c->post_title); ?></span><b><?php echo esc_html(wp_strip_all_tags($c->post_content)); ?></b></p>
      <?php endforeach; ?>
      <p class="credits-end">Pavel Popov will return in<br><b>Version 3: Cumulative Layout Shift</b></p>
    </div>
  </div>
</section>

<section class="finale">
  <div class="wrap">
    <span class="sfx big reveal" data-fx="slam">The End?</span>
    <h2 class="reveal" data-fx="up">Post-credits scene</h2>
    <p class="reveal" data-fx="up">Somewhere, right now, a client is installing another slider. A cape rustles. A backup begins.</p>
    <a class="btn red big reveal" data-fx="slam" href="<?php echo esc_url($profile); ?>" target="_blank" rel="noopener">Summon Pavel ↗</a>
    <p class="fine">* no capes were used in the making of 130+ websites</p>
  </div>
</section>

<?php get_footer(); ?>
