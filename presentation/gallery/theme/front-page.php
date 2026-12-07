<?php
get_header();

$hero = get_posts([
    'post_type' => 'photo', 'numberposts' => 5,
    'meta_key' => '_ob_featured', 'meta_value' => '1',
    'orderby' => ['menu_order' => 'ASC'],
]);
$works  = get_posts(['post_type' => 'photo', 'numberposts' => 12, 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC']]);
$series = get_terms(['taxonomy' => 'series', 'hide_empty' => true]);
$total  = wp_count_posts('photo')->publish;
?>

<section class="hero" id="top">
  <div class="hero__slides">
    <?php foreach ($hero as $i => $p) : ?>
      <div class="hero__slide<?php echo $i === 0 ? ' is-active' : ''; ?>"
           data-title="<?php echo esc_attr(get_the_title($p)); ?>"
           data-loc="<?php echo esc_attr(obscura_meta('location', $p->ID)); ?>"
           data-href="<?php echo esc_url(get_permalink($p)); ?>">
        <?php echo get_the_post_thumbnail($p, 'obscura-xl', ['loading' => $i === 0 ? 'eager' : 'lazy', 'fetchpriority' => $i === 0 ? 'high' : 'auto', 'sizes' => '100vw', 'alt' => '']); ?>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="hero__shade"></div>

  <div class="hero__body">
    <p class="label hero__kicker"><span>Portfolio</span><span>Vol. 15</span></p>
    <h1 class="hero__title">
      <span class="line"><span>Light,</span></span>
      <span class="line"><span><em>held</em> still.</span></span>
    </h1>
  </div>

  <div class="hero__foot">
    <a class="hero__now" href="#">
      <span class="label">Now showing</span>
      <strong class="hero__now-title"></strong>
      <span class="hero__now-loc"></span>
    </a>
    <div class="hero__progress"><i></i></div>
    <div class="hero__count"><b>01</b> / <?php echo esc_html(str_pad((string) count($hero), 2, '0', STR_PAD_LEFT)); ?></div>
  </div>
  <a class="hero__scroll label" href="#statement">Scroll</a>
</section>

<section class="statement" id="statement">
  <p class="label" data-reveal>( The journal )</p>
  <h2 class="statement__text" data-reveal>
    Fifteen years of mountains, water, forests and cities — photographed slowly, in available light, and printed
    <em>by hand</em> in a small darkroom in Innsbruck.
  </h2>
  <ul class="stats">
    <li data-reveal><b><?php echo esc_html($total); ?></b><span>Photographs</span></li>
    <li data-reveal><b><?php echo esc_html(is_array($series) ? count($series) : 0); ?></b><span>Series</span></li>
    <li data-reveal><b>14</b><span>Countries</span></li>
    <li data-reveal><b>2011</b><span>Since</span></li>
  </ul>
</section>

<section class="section" id="works">
  <header class="section__head">
    <h2 class="section__title" data-reveal>Selected <em>works</em></h2>
    <?php obscura_filters(); ?>
  </header>
  <div class="works">
    <?php foreach ($works as $i => $p) obscura_work($p->ID, $i); ?>
  </div>
  <p class="section__more" data-reveal>
    <a class="btn" href="<?php echo esc_url(get_post_type_archive_link('photo')); ?>">View all <?php echo esc_html($total); ?> photographs <span>→</span></a>
  </p>
</section>

<?php if ($series && !is_wp_error($series)) : ?>
<section class="section section--series" id="series">
  <header class="section__head">
    <h2 class="section__title" data-reveal>The <em>series</em></h2>
    <p class="label" data-reveal>Drag ←→</p>
  </header>
  <div class="strip" data-drag>
    <?php foreach ($series as $i => $t) : ?>
      <a class="strip__card" href="<?php echo esc_url(get_term_link($t)); ?>" data-reveal>
        <img src="<?php echo esc_url(obscura_series_cover($t)); ?>" alt="" loading="lazy" draggable="false">
        <span class="strip__no"><?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
        <span class="strip__body">
          <strong><?php echo esc_html($t->name); ?></strong>
          <span><?php echo esc_html($t->count); ?> photographs</span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="cta">
  <p class="label" data-reveal>Prints · Commissions · Exhibitions</p>
  <a class="cta__link" href="<?php echo esc_url(home_url('/contact/')); ?>" data-reveal>Let’s make <em>something quiet.</em></a>
</section>

<?php get_footer(); ?>
