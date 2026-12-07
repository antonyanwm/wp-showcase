<?php
get_header();
$term  = get_queried_object();
$cover = obscura_series_cover($term, 'obscura-xl');
?>
<section class="series-hero">
  <?php if ($cover) : ?><img class="series-hero__img" src="<?php echo esc_url($cover); ?>" alt=""><?php endif; ?>
  <div class="hero__shade"></div>
  <div class="series-hero__body">
    <p class="label">Series — <?php echo esc_html($term->count); ?> photographs</p>
    <h1 class="page-hero__title"><em><?php echo esc_html($term->name); ?></em></h1>
    <?php if ($term->description) : ?><p class="series-hero__desc"><?php echo esc_html($term->description); ?></p><?php endif; ?>
  </div>
</section>
<section class="section">
  <div class="works">
    <?php $i = 0; while (have_posts()) : the_post(); obscura_work(get_the_ID(), $i++); endwhile; ?>
  </div>
  <p class="section__more"><a class="btn" href="<?php echo esc_url(get_post_type_archive_link('photo')); ?>">All works <span>→</span></a></p>
</section>
<?php get_footer(); ?>
