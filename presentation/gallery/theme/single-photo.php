<?php
get_header();
the_post();
$series = obscura_series_of();
$prev = get_adjacent_post(false, '', true);
$next = get_adjacent_post(false, '', false);
?>
<article class="photo">
  <figure class="photo__stage">
    <?php the_post_thumbnail('obscura-xl', ['sizes' => '100vw', 'fetchpriority' => 'high']); ?>
  </figure>

  <div class="photo__info">
    <div class="photo__lead">
      <?php if ($series) : ?>
        <a class="label" href="<?php echo esc_url(get_term_link($series)); ?>">Series — <?php echo esc_html($series->name); ?></a>
      <?php endif; ?>
      <h1 class="photo__title" data-reveal><?php the_title(); ?></h1>
      <div class="photo__text" data-reveal><?php the_content(); ?></div>
    </div>
    <dl class="photo__meta" data-reveal>
      <?php foreach (obscura_fields() as $key => $label) : $v = obscura_meta($key); if (!$v) continue; ?>
        <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($v); ?></dd></div>
      <?php endforeach; ?>
      <div><dt>Print</dt><dd>Edition of 25 · on request</dd></div>
    </dl>
  </div>

  <nav class="photo__nav">
    <?php foreach (['Previous' => $prev, 'Next' => $next] as $label => $p) : ?>
      <?php if ($p) : ?>
        <a class="photo__adj" href="<?php echo esc_url(get_permalink($p)); ?>">
          <?php echo get_the_post_thumbnail($p, 'large', ['loading' => 'lazy', 'alt' => '']); ?>
          <span class="label"><?php echo esc_html($label); ?></span>
          <strong><?php echo esc_html(get_the_title($p)); ?></strong>
        </a>
      <?php else : ?>
        <a class="photo__adj photo__adj--all" href="<?php echo esc_url(get_post_type_archive_link('photo')); ?>">
          <span class="label">Archive</span><strong>All works</strong>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</article>
<?php get_footer(); ?>
