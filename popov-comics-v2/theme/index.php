<?php get_header(); ?>
<section class="section plain">
  <div class="wrap">
    <?php if (have_posts() && !is_home()) : while (have_posts()) : the_post(); ?>
      <article class="panel pad">
        <h2><?php the_title(); ?></h2>
        <?php the_content(); ?>
      </article>
    <?php endwhile; else : ?>
      <article class="panel pad">
        <span class="sfx">POOF!</span>
        <h2>404: this scene was cut</h2>
        <p>Pavel did not delete it. Probably. <a href="<?php echo esc_url(home_url('/')); ?>">Back to the movie</a>.</p>
      </article>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
