<?php get_header(); ?>
<section class="page-hero">
  <p class="label" data-reveal>( <?php echo is_404() ? 'Error 404' : 'Journal'; ?> )</p>
  <h1 class="page-hero__title" data-reveal>
    <?php if (is_404()) : ?>Lost in the <em>dark.</em><?php elseif (is_singular()) : the_title(); else : ?>Notes<?php endif; ?>
  </h1>
</section>
<section class="prose">
  <?php if (is_404()) : ?>
    <p>This frame was never exposed. <a href="<?php echo esc_url(home_url('/')); ?>">Return home →</a></p>
  <?php else : while (have_posts()) : the_post(); ?>
    <?php if (!is_singular()) : ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php endif; ?>
    <?php the_content(); ?>
  <?php endwhile; endif; ?>
</section>
<?php get_footer(); ?>
