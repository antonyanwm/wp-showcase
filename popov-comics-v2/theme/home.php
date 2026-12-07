<?php get_header(); ?>
<section class="section paper-sec">
  <div class="wrap">
    <div class="paper spin-in">
      <header class="masthead">
        <div class="mast-row"><span>Dubai edition</span><span><?php echo esc_html(p2_paper_date()); ?></span><span>Price: $29/hr</span></div>
        <h1>The Daily Cache</h1>
        <p class="mast-motto">“All the news that loads in under two seconds”</p>
      </header>
      <div class="paper-grid">
        <?php $n = 0; if (have_posts()) : while (have_posts()) : the_post(); $n++; ?>
          <article class="story<?php echo $n === 1 ? ' lead' : ''; ?> reveal" data-fx="up" style="--i:<?php echo $n; ?>">
            <span class="kicker"><?php echo esc_html(get_post_meta(get_the_ID(), 'kicker', true) ?: 'News'); ?></span>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php if ($n === 1) : ?>
              <a class="photo" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><span><?php echo esc_html(get_post_meta(get_the_ID(), 'photo', true)); ?></span></a>
              <p class="photo-cap"><?php echo esc_html(get_post_meta(get_the_ID(), 'caption', true)); ?></p>
            <?php endif; ?>
            <p><?php echo esc_html(get_the_excerpt()); ?></p>
            <a class="more-link" href="<?php the_permalink(); ?>">Read the full story ▸</a>
          </article>
        <?php endwhile; else : ?>
          <p>No news today. Everything loaded fine.</p>
        <?php endif; ?>
      </div>
      <footer class="paper-foot">
        <span>Weather: 41°C, 0% chance of downtime</span>
        <span>Horoscope: back up your site</span>
        <span>Lost &amp; found: one semicolon</span>
      </footer>
    </div>
  </div>
</section>
<?php get_footer(); ?>
