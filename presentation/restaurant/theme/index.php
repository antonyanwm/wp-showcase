<?php get_header(); ?>
<section class="plain">
  <p class="eyebrow"><?php echo is_404() ? 'Error 404' : 'Ember'; ?></p>
  <h1 class="h-xl"><?php if (is_404()) : ?>The fire went <em>out.</em><?php else : the_title(); endif; ?></h1>
  <div class="plain__body">
    <?php if (is_404()) : ?>
      <p>This page is cold. <a href="<?php echo esc_url(home_url('/')); ?>">Back to the hearth →</a></p>
    <?php else : while (have_posts()) : the_post(); the_content(); endwhile; endif; ?>
  </div>
</section>
<?php get_footer(); ?>
