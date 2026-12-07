<?php get_header(); global $wp_query; ?>
<section class="page-hero">
  <p class="label" data-reveal>( Archive — <?php echo esc_html($wp_query->found_posts); ?> photographs )</p>
  <h1 class="page-hero__title" data-reveal>All <em>works</em></h1>
</section>
<section class="section section--flush">
  <header class="section__head"><?php obscura_filters(); ?></header>
  <div class="works">
    <?php $i = 0; while (have_posts()) : the_post(); obscura_work(get_the_ID(), $i++); endwhile; ?>
  </div>
</section>
<?php get_footer(); ?>
