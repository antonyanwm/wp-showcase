<?php get_header(); ?>
<section class="plain">
  <p class="kicker"><?php echo is_404() ? 'Error 404' : 'Afterglow'; ?></p>
  <h1 class="display"><?php if (is_404()) : ?>Wrong <em>stage.</em><?php else : the_title(); endif; ?></h1>
  <div class="plain__body">
    <?php if (is_404()) : ?>
      <p>Nothing is playing here. <a href="<?php echo esc_url(home_url('/')); ?>">Back to the main stage →</a></p>
    <?php else : while (have_posts()) : the_post(); the_content(); endwhile; endif; ?>
  </div>
</section>
<?php get_footer(); ?>
