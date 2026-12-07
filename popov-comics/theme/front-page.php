<?php
get_header();
$profile = popov_profile_url();
?>

<section class="hero">
  <div class="wrap hero-grid">
    <div class="panel hero-text">
      <span class="caption tilt-l">Dubai. 41°C. Somewhere, a website is loading…</span>
      <h1>Pavel <em>Popov</em></h1>
      <p class="hero-lead">
        The man slow websites have nightmares about. For 8+ years he has been rescuing WordPress
        from sliders, forty-seven plugins and the words “we just tweaked it a little ourselves”.
      </p>
      <div class="hero-cta">
        <a class="btn red" href="#game">Save a site yourself</a>
        <a class="btn ghost" href="#dossier">Open the dossier</a>
      </div>
    </div>

    <div class="panel hero-art">
      <div class="rays"></div>
      <svg viewBox="0 0 400 520" role="img" aria-label="Cartoon superhero with a W on his chest">
        <g stroke="#14110f" stroke-width="6" stroke-linejoin="round" stroke-linecap="round">
          <path d="M128 205 Q20 330 52 512 L348 512 Q380 330 272 205 Z" fill="#ef3e36"/>
          <path d="M92 512 Q110 400 150 330" fill="none" stroke-width="4"/>
          <path d="M308 512 Q290 400 250 330" fill="none" stroke-width="4"/>
          <!-- legs -->
          <path d="M156 360 L150 470 L186 470 L198 380 L212 470 L250 470 L244 360 Z" fill="#2747c9"/>
          <path d="M140 470 L190 470 L190 508 L128 508 Q126 484 140 470 Z" fill="#ffd23f"/>
          <path d="M210 470 L260 470 Q274 484 272 508 L210 508 Z" fill="#ffd23f"/>
          <!-- hands on hips -->
          <path d="M148 222 L84 292 L150 338" fill="none" stroke-width="46"/>
          <path d="M252 222 L316 292 L250 338" fill="none" stroke-width="46"/>
          <path d="M148 222 L84 292 L150 338" fill="none" stroke="#2747c9" stroke-width="34"/>
          <path d="M252 222 L316 292 L250 338" fill="none" stroke="#2747c9" stroke-width="34"/>
          <!-- torso -->
          <path d="M136 210 Q200 192 264 210 L250 366 L150 366 Z" fill="#3560f0"/>
          <rect x="146" y="346" width="108" height="24" fill="#ffd23f"/>
          <rect x="186" y="342" width="28" height="32" rx="4" fill="#fff6dc"/>
          <circle cx="152" cy="340" r="19" fill="#f6c9a0"/>
          <circle cx="248" cy="340" r="19" fill="#f6c9a0"/>
          <!-- emblem -->
          <circle cx="200" cy="272" r="38" fill="#ffd23f"/>
          <!-- neck and head -->
          <rect x="182" y="184" width="36" height="30" fill="#f6c9a0"/>
          <ellipse cx="141" cy="140" rx="11" ry="16" fill="#f6c9a0"/>
          <ellipse cx="259" cy="140" rx="11" ry="16" fill="#f6c9a0"/>
          <ellipse cx="200" cy="136" rx="60" ry="68" fill="#f6c9a0"/>
          <path d="M140 126 Q134 58 200 58 Q270 56 260 128 Q244 92 204 96 Q170 84 140 126 Z" fill="#3a2a20"/>
          <!-- sunglasses -->
          <rect x="150" y="122" width="44" height="28" rx="10" fill="#14110f"/>
          <rect x="206" y="122" width="44" height="28" rx="10" fill="#14110f"/>
          <path d="M194 132 L206 132" fill="none"/>
          <path d="M158 130 L172 130" stroke="#fff" stroke-width="4" fill="none"/>
          <path d="M214 130 L228 130" stroke="#fff" stroke-width="4" fill="none"/>
          <!-- grin -->
          <path d="M172 170 Q202 194 232 166" fill="#fff"/>
          <path d="M172 170 Q200 176 232 166" fill="none" stroke-width="4"/>
        </g>
        <text x="200" y="291" text-anchor="middle" font-family="'Dela Gothic One','Arial Black',sans-serif" font-size="50" fill="#14110f">W</text>
      </svg>
      <span class="bubble">Relax. I’ll take a backup first.</span>
      <div class="burst"><span><b>100%</b>Job Success</span></div>
      <span class="caption">Artist’s impression. The cape is real*</span>
    </div>
  </div>
</section>

<div class="ticker" aria-hidden="true">
  <div class="ticker-track">
    <?php
    $words = ['130+ websites', 'BAM!', 'PageSpeed 98–100', 'WHOOSH!', '5.0 out of 5', 'KA-POW!', 'Rising Talent', 'POOF!', '$29 an hour', 'CHA-CHING!'];
    foreach (array_merge($words, $words) as $w) {
        echo '<span>' . esc_html($w) . '</span>';
    }
    ?>
  </div>
</div>

<section class="section" id="dossier">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 1</span>
      <h2>The secret dossier</h2>
      <p>The numbers are real — we peeked at his Upwork profile. The commentary is ours, and we regret nothing.</p>
    </div>
    <div class="stats">
      <?php foreach (popov_items('pp_stat') as $s) : ?>
        <div class="panel stat reveal">
          <span class="stamp">fact</span>
          <b><?php echo esc_html(popov_meta($s, 'value')); ?></b>
          <span class="label"><?php echo esc_html($s->post_title); ?></span>
          <span class="joke"><?php echo popov_text($s); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section powers-bg" id="powers">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 2</span>
      <h2>Superpowers</h2>
      <p>Not from a radioactive spider bite. From eight years of reading other people’s functions.php. Which is worse.</p>
    </div>
    <div class="powers">
      <?php foreach (popov_items('pp_power') as $i => $p) : ?>
        <article class="panel power reveal">
          <span class="sfx"><?php echo esc_html(popov_meta($p, 'sfx')); ?></span>
          <span class="num">Power #<?php echo (int) $i + 1; ?></span>
          <h3><?php echo esc_html($p->post_title); ?></h3>
          <p><?php echo popov_text($p); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="strip">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 3</span>
      <h2>A day in the life</h2>
      <p>Based on true events that have happened to everyone who ever clicked “Update all”.</p>
    </div>
    <div class="strip">
      <?php foreach (popov_items('pp_frame') as $f) :
          $sfx = popov_meta($f, 'sfx'); ?>
        <div class="panel frame reveal">
          <span class="caption"><?php echo esc_html($f->post_title); ?></span>
          <span class="bubble <?php echo popov_meta($f, 'side') === 'right' ? 'right' : ''; ?>"><?php echo esc_html(popov_meta($f, 'bubble')); ?></span>
          <div class="scene" aria-hidden="true"><?php echo esc_html(popov_meta($f, 'scene')); ?></div>
          <?php if ($sfx) : ?><span class="sfx"><?php echo esc_html($sfx); ?></span><?php endif; ?>
          <div class="foot"><?php echo popov_text($f); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section game-bg" id="game">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 4 · interactive</span>
      <h2>Be Pavel</h2>
      <p>The client installed everything they could find. PageSpeed is weeping. Delete plugins until the needle hits 100.</p>
    </div>
    <div class="game">
      <div class="panel gauge">
        <svg width="240" height="150" viewBox="0 0 240 150" aria-hidden="true">
          <path d="M20 130 A100 100 0 0 1 220 130" fill="none" stroke="#14110f" stroke-width="30" stroke-linecap="butt"/>
          <path id="gauge-arc" d="M20 130 A100 100 0 0 1 220 130" fill="none" stroke="#ef3e36" stroke-width="20" pathLength="100" stroke-dasharray="100" stroke-dashoffset="100" style="transition: stroke-dashoffset .4s, stroke .4s"/>
        </svg>
        <div class="score" id="gauge-score" aria-live="polite">0</div>
        <div class="verdict" id="gauge-verdict"></div>
        <button class="btn ghost" id="game-reset" type="button">Client reinstalled it all</button>
      </div>
      <div class="plugins" id="plugins">
        <?php foreach (popov_items('pp_plugin') as $pl) : ?>
          <button class="plugin" type="button" data-sfx="<?php echo esc_attr(popov_meta($pl, 'sfx')); ?>">
            <span class="ico" aria-hidden="true"><?php echo esc_html(popov_meta($pl, 'icon')); ?></span>
            <b><?php echo esc_html($pl->post_title); ?></b>
            <small><?php echo popov_text($pl); ?></small>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section" id="counter">
  <div class="wrap counter">
    <div class="reveal">
      <div class="section-head">
        <span class="caption">Chapter 5 · investigation</span>
        <h2>The W-word</h2>
      </div>
      <p>
        Pavel says “WordPress” in his profile bio so often that search engines get nervous
        and Elementor gets jealous. We tried to count. We could not.
      </p>
      <p>Help science: every click adds one more “WordPress” to his bio.</p>
      <button class="btn" id="wp-btn" type="button">Say “WordPress”</button>
    </div>
    <div class="counter-box tilt-r reveal">
      <div class="n" id="wp-n">0</div>
      <div class="word">× “WordPress”</div>
      <div class="counter-say" id="wp-say">The counter is ready. So is Pavel.</div>
    </div>
  </div>
</section>

<section class="section reviews-bg" id="reviews">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 6</span>
      <h2>Reviews that never happened</h2>
      <p>We interviewed those who know his work best. The humans were busy, so the plugins and servers answered.</p>
    </div>
    <div class="reviews">
      <?php foreach (popov_items('pp_review') as $r) :
          $stars = max(1, min(5, (int) popov_meta($r, 'stars'))); ?>
        <figure class="panel review reveal">
          <p>“<?php echo popov_text($r); ?>”</p>
          <div class="stars" aria-label="<?php echo $stars; ?> out of 5"><?php echo str_repeat('★', $stars) . str_repeat('☆', 5 - $stars); ?></div>
          <figcaption>
            <span class="who"><?php echo esc_html($r->post_title); ?></span>
            <span class="role"><?php echo esc_html(popov_meta($r, 'role')); ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <div class="panel real-rating reveal">
      <b>5.0</b>
      <span>This part is not a joke: his real Upwork rating is 5.0 across four reviews from actual humans, with 100% Job Success.</span>
      <a class="btn" href="<?php echo esc_url($profile); ?>" target="_blank" rel="noopener">Check on Upwork</a>
    </div>
  </div>
</section>

<section class="section" id="prices">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 7</span>
      <h2>The honest price list</h2>
      <p>Two of these lines are real. Guess which.</p>
    </div>
    <ul class="panel prices reveal">
      <?php foreach (popov_items('pp_price') as $pr) : ?>
        <li>
          <span><?php echo esc_html($pr->post_title); ?><?php if (popov_meta($pr, 'real')) : ?><span class="real">fact</span><?php endif; ?></span>
          <span class="dots"></span>
          <span class="price"><?php echo esc_html(popov_meta($pr, 'price')); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" id="faq" style="padding-top:0">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="caption">Chapter 8</span>
      <h2>Ask the hero</h2>
    </div>
    <div class="faq">
      <?php foreach (popov_items('pp_faq') as $q) : ?>
        <details class="reveal">
          <summary><?php echo esc_html($q->post_title); ?></summary>
          <div class="answer"><p><?php echo popov_text($q); ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="finale">
  <div class="wrap">
    <span class="sfx" style="font-size:44px">THE END?</span>
    <h2>To be continued</h2>
    <p>While you were reading this comic, somewhere a client installed another slider. Pavel is already on his way.</p>
    <a class="btn" href="<?php echo esc_url($profile); ?>" target="_blank" rel="noopener">Summon Pavel</a>
    <p style="font-family:var(--hand);font-size:18px;opacity:.7;margin-top:34px">* the cape is also made up</p>
  </div>
</section>

<?php get_footer(); ?>
