<?php
get_header();

$courses   = get_terms(['taxonomy' => 'course', 'hide_empty' => true, 'orderby' => 'term_id', 'order' => 'ASC']);
$courses   = is_wp_error($courses) ? [] : $courses;
$signature = get_posts(['post_type' => 'dish', 'numberposts' => 4, 'meta_key' => '_em_signature', 'meta_value' => '1', 'orderby' => 'menu_order', 'order' => 'ASC']);
$today     = wp_date('Y-m-d');
?>

<section class="hero" id="top">
  <div class="hero__img"><?php echo ember_img('ember-hero', 'ember-xl', ['loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw']); ?></div>
  <div class="hero__shade"></div>
  <canvas class="hero__sparks" aria-hidden="true"></canvas>

  <div class="hero__body">
    <p class="eyebrow hero__eyebrow">Open-fire kitchen · Brooklyn · Est. 2016</p>
    <h1 class="hero__title" aria-label="Ember"><span>E</span><span>m</span><span>b</span><span>e</span><span>r</span></h1>
    <p class="hero__lead">No gas. No induction. Just oak, cherry wood <br>and <em>whatever the fire decides.</em></p>
    <div class="hero__cta">
      <a class="btn btn--fire" href="#reserve">Reserve a table</a>
      <a class="btn" href="#menu">See the menu</a>
    </div>
  </div>

  <ul class="hero__facts">
    <li><span>Tonight</span><b>17:30 — 23:00</b></li>
    <li><span>Find us</span><b>21 Tanner Row, Brooklyn</b></li>
    <li><span>Call</span><b>+1 (718) 555 0142</b></li>
  </ul>
</section>

<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    <?php for ($i = 0; $i < 2; $i++) : ?>
      <span>Oak</span><i></i><span>Smoke</span><i></i><span>Salt</span><i></i><span>Time</span><i></i><span>Cherry wood</span><i></i><span>Cast iron</span><i></i><span>Patience</span><i></i>
    <?php endfor; ?>
  </div>
</div>

<section class="story" id="story">
  <div class="story__text">
    <p class="eyebrow" data-reveal>Our story</p>
    <h2 class="h-xl" data-reveal>One hearth.<br><em>Nine years</em> burning.</h2>
    <p class="lead" data-reveal>Ember started as a single brick hearth in the back of an old tannery. We light it at noon, cook on it until midnight, and bank the coals for the morning bread.</p>
    <p data-reveal>Everything on the menu passes through that fire — seared over it, hung above it, buried under it or simply warmed by it. The farms are within two hours of the door, the beef is dry-aged in-house, and the menu changes when the season does.</p>
    <ul class="figures">
      <li data-reveal><b data-count="700">700</b><span>°C at the grate</span></li>
      <li data-reveal><b data-count="45">45</b><span>day dry-aged beef</span></li>
      <li data-reveal><b data-count="38">38</b><span>seats, one room</span></li>
    </ul>
  </div>
  <div class="story__media">
    <figure class="story__a" data-reveal><?php echo ember_img('ember-room', 'large', ['sizes' => '(min-width: 900px) 40vw, 100vw']); ?></figure>
    <figure class="story__b" data-reveal><?php echo ember_img('ember-hands', 'large', ['sizes' => '(min-width: 900px) 24vw, 60vw']); ?></figure>
  </div>
</section>

<?php if ($signature) : ?>
<section class="sig">
  <header class="sec-head">
    <p class="eyebrow" data-reveal>From the hearth</p>
    <h2 class="h-xl" data-reveal>The <em>signatures</em></h2>
  </header>
  <div class="sig__grid">
    <?php foreach ($signature as $i => $d) : ?>
      <article class="sig__card" data-reveal style="--d: <?php echo esc_attr($i * .08); ?>s">
        <div class="sig__img"><?php echo get_the_post_thumbnail($d, 'large', ['loading' => 'lazy', 'alt' => get_the_title($d), 'sizes' => '(min-width: 900px) 25vw, 50vw']); ?></div>
        <div class="sig__body">
          <span class="sig__no">N°<?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
          <h3><?php echo esc_html(get_the_title($d)); ?></h3>
          <p><?php echo esc_html($d->post_excerpt); ?></p>
          <span class="sig__price">$<?php echo esc_html(get_post_meta($d->ID, '_em_price', true)); ?></span>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="menu" id="menu">
  <header class="sec-head sec-head--center">
    <p class="eyebrow" data-reveal>Winter <?php echo esc_html(date('Y')); ?></p>
    <h2 class="h-xl" data-reveal>The <em>menu</em></h2>
    <div class="tabs" role="tablist" data-reveal>
      <?php foreach ($courses as $i => $c) : ?>
        <button class="tabs__btn<?php echo $i === 0 ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr($c->slug); ?>"><?php echo esc_html($c->name); ?></button>
      <?php endforeach; ?>
    </div>
  </header>

  <?php foreach ($courses as $i => $c) :
      $dishes = get_posts([
          'post_type' => 'dish', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC',
          'tax_query' => [['taxonomy' => 'course', 'terms' => $c->term_id]],
      ]); ?>
    <div class="menu__panel<?php echo $i === 0 ? ' is-active' : ''; ?>" role="tabpanel" data-panel="<?php echo esc_attr($c->slug); ?>">
      <?php if ($c->description) : ?><p class="menu__note"><?php echo esc_html($c->description); ?></p><?php endif; ?>
      <ul class="menu__list">
        <?php foreach ($dishes as $d) : ?>
          <li class="dish">
            <div class="dish__top">
              <h3><?php echo esc_html(get_the_title($d)); ?><?php if (get_post_meta($d->ID, '_em_signature', true)) : ?><i class="dish__flame" title="Signature"></i><?php endif; ?></h3>
              <span class="dish__dots"></span>
              <span class="dish__price"><?php echo esc_html(get_post_meta($d->ID, '_em_price', true)); ?></span>
            </div>
            <p><?php echo esc_html($d->post_excerpt); ?> <span class="dish__tags"><?php echo ember_tags($d->ID); ?></span></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
  <p class="menu__legend"><i class="dish__flame"></i> Signature &nbsp;·&nbsp; V vegetarian &nbsp;·&nbsp; VG vegan &nbsp;·&nbsp; GF gluten free &nbsp;·&nbsp; Prices in USD</p>
</section>

<section class="tasting" id="tasting">
  <div class="tasting__img"><?php echo ember_img('ember-table', 'ember-xl', ['sizes' => '100vw']); ?></div>
  <div class="tasting__card" data-reveal>
    <p class="eyebrow">Seven courses · whole table</p>
    <h2 class="h-xl">The <em>Fire</em> Menu</h2>
    <ol class="tasting__list">
      <li><span>Ash</span><i>Coal-baked leek, smoked buttermilk</i></li>
      <li><span>Spark</span><i>Oyster warmed in beef fat</i></li>
      <li><span>Flame</span><i>Scallop, brown butter, burnt lemon</i></li>
      <li><span>Smoke</span><i>Hay-smoked trout, pickled apple</i></li>
      <li><span>Heat</span><i>45-day rib, bone marrow, charred onion</i></li>
      <li><span>Ember</span><i>Blue cheese, honey from the coals</i></li>
      <li><span>Cinder</span><i>Burnt cream, wood-roasted pear</i></li>
    </ol>
    <div class="tasting__foot">
      <div><b>$145</b><span>per guest · wine pairing +$85</span></div>
      <a class="btn btn--fire" href="#reserve">Book the Fire Menu</a>
    </div>
  </div>
</section>

<section class="chef" id="chef">
  <figure class="chef__img" data-reveal><?php echo ember_img('ember-chef', 'ember-xl', ['sizes' => '(min-width: 900px) 45vw, 100vw']); ?></figure>
  <div class="chef__text">
    <p class="eyebrow" data-reveal>The chef</p>
    <blockquote data-reveal>“Fire is the only ingredient you can’t <em>buy better.</em> You just have to learn to listen to it.”</blockquote>
    <p class="chef__name" data-reveal><b>Mateo Arriaga</b><span>Chef &amp; founder — born in Getaria, raised on the grill</span></p>
    <p data-reveal>After a decade in the asadors of the Basque coast, Mateo brought one idea to Brooklyn: a kitchen with nothing to hide behind. No dials, no timers — a grate, a chain, and a pile of wood.</p>
  </div>
</section>

<section class="mosaic" aria-label="Gallery">
  <?php foreach (['ember-room-2', 'ember-wine', 'ember-cocktail', 'ember-plate', 'ember-whisky'] as $i => $slug) : ?>
    <figure data-reveal style="--d: <?php echo esc_attr($i * .06); ?>s"><?php echo ember_img($slug, 'large', ['sizes' => '(min-width: 900px) 33vw, 50vw']); ?></figure>
  <?php endforeach; ?>
</section>

<section class="reserve" id="reserve">
  <div class="reserve__intro">
    <p class="eyebrow" data-reveal>Reservations</p>
    <h2 class="h-xl" data-reveal>Pull up a <em>chair.</em></h2>
    <p class="lead" data-reveal>Bookings open 90 days ahead. For parties over ten, or the chef’s counter, call us — we’ll make room.</p>
    <dl class="hours" id="visit" data-reveal>
      <div><dt>Tue — Thu</dt><dd>17:30 — 23:00</dd></div>
      <div><dt>Fri — Sat</dt><dd>17:30 — 00:30</dd></div>
      <div><dt>Sunday</dt><dd>12:00 — 21:00</dd></div>
      <div><dt>Monday</dt><dd>The fire rests</dd></div>
    </dl>
    <p class="reserve__addr" data-reveal>21 Tanner Row, Brooklyn NY 11222<br><a href="tel:+17185550142">+1 (718) 555 0142</a> · <a href="mailto:table@ember.test">table@ember.test</a></p>
  </div>

  <div class="reserve__box" data-reveal>
    <form class="rform" novalidate>
      <input type="text" name="website" class="rform__hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="rform__row rform__row--3">
        <label class="field" data-field="date"><span>Date</span>
          <input type="date" name="date" min="<?php echo esc_attr($today); ?>" max="<?php echo esc_attr(wp_date('Y-m-d', strtotime('+90 days'))); ?>" required>
          <small></small>
        </label>
        <label class="field" data-field="time"><span>Time</span>
          <select name="time" required>
            <?php foreach (EMBER_SLOTS as $slot) : ?><option<?php selected($slot, '19:30'); ?>><?php echo esc_html($slot); ?></option><?php endforeach; ?>
          </select>
          <small></small>
        </label>
        <div class="field" data-field="guests"><span>Guests</span>
          <div class="stepper">
            <button type="button" data-step="-1" aria-label="Fewer guests">−</button>
            <input type="number" name="guests" value="2" min="1" max="<?php echo esc_attr(EMBER_MAX_PARTY); ?>" aria-label="Guests" required>
            <button type="button" data-step="1" aria-label="More guests">+</button>
          </div>
          <small></small>
        </div>
      </div>
      <div class="rform__row rform__row--2">
        <label class="field" data-field="name"><span>Name</span><input name="name" autocomplete="name" required><small></small></label>
        <label class="field" data-field="phone"><span>Phone</span><input name="phone" type="tel" autocomplete="tel" required><small></small></label>
      </div>
      <label class="field" data-field="email"><span>Email</span><input name="email" type="email" autocomplete="email" required><small></small></label>
      <label class="field" data-field="notes"><span>Anything we should know? <i>(optional)</i></span><textarea name="notes" rows="2" placeholder="Allergies, a birthday, a favourite corner…"></textarea><small></small></label>
      <p class="rform__error" role="alert" hidden></p>
      <button class="btn btn--fire rform__submit" type="submit"><span>Request this table</span></button>
      <p class="rform__fine">No card needed. We hold your table for 15 minutes.</p>
    </form>

    <div class="rdone" hidden tabindex="-1">
      <div class="rdone__flame" aria-hidden="true"></div>
      <p class="eyebrow">You’re on the list</p>
      <h3 class="rdone__title">See you soon, <span></span>.</h3>
      <p class="rdone__msg"></p>
      <p class="rdone__ref">Reference <b></b></p>
      <button class="btn rdone__again" type="button">Make another booking</button>
    </div>
  </div>
</section>

<?php get_footer(); ?>
