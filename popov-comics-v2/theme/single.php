<?php get_header(); ?>
<section class="section paper-sec">
  <div class="wrap narrow">
    <?php while (have_posts()) : the_post(); ?>
      <article class="paper article slide-in">
        <div class="mast-row"><a href="<?php echo esc_url(p2_link('daily-cache')); ?>">◂ The Daily Cache</a><span><?php echo esc_html(get_the_date('F j, Y')); ?></span><span>Price: $29/hr</span></div>
        <span class="kicker"><?php echo esc_html(get_post_meta(get_the_ID(), 'kicker', true) ?: 'News'); ?></span>
        <h1><?php the_title(); ?></h1>
        <p class="byline">By our plugin correspondent · <?php echo esc_html(max(1, (int) ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 200))); ?> min read, 0.9 s load</p>
        <div class="photo" aria-hidden="true"><span><?php echo esc_html(get_post_meta(get_the_ID(), 'photo', true)); ?></span></div>
        <p class="photo-cap"><?php echo esc_html(get_post_meta(get_the_ID(), 'caption', true)); ?></p>
        <div class="article-body"><?php the_content(); ?></div>
        <nav class="article-nav" aria-label="More stories">
          <span class="prev"><?php previous_post_link('%link', '◂ %title'); ?></span>
          <span class="next"><?php next_post_link('%link', '%title ▸'); ?></span>
        </nav>
      </article>
    <?php endwhile; ?>
    <p class="back-row"><a class="btn" href="<?php echo esc_url(p2_link('daily-cache')); ?>">Back to the front page</a></p>
  </div>
</section>
<?php get_footer(); ?>
