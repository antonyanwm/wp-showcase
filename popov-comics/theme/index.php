<?php get_header(); ?>
<section class="plain">
  <div class="wrap">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article class="panel">
        <h2><?php the_title(); ?></h2>
        <?php the_content(); ?>
      </article>
    <?php endwhile; else : ?>
      <article class="panel">
        <h2>404: this page ran away</h2>
        <p>Pavel did not delete it. Probably. <a href="<?php echo esc_url(home_url('/')); ?>">Back to the comic</a>.</p>
      </article>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
