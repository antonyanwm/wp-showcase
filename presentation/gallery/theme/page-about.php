<?php
get_header();
the_post();
$img = get_posts(['post_type' => 'photo', 'name' => 'white-silence', 'numberposts' => 1]);
?>
<section class="page-hero">
  <p class="label" data-reveal>( About )</p>
  <h1 class="page-hero__title" data-reveal>Elias <em>Varden</em></h1>
</section>
<section class="about">
  <figure class="about__img" data-reveal>
    <?php if ($img) echo get_the_post_thumbnail($img[0], 'obscura-xl', ['sizes' => '(min-width: 900px) 45vw, 100vw', 'alt' => '']); ?>
    <figcaption class="label">White Silence — Black Forest, 2019</figcaption>
  </figure>
  <div class="about__body">
    <div class="about__text" data-reveal><?php the_content(); ?></div>
    <div class="about__lists">
      <div data-reveal>
        <p class="label">Selected exhibitions</p>
        <ul class="rows">
          <li><span>Slow Light</span><span>Fotohof, Salzburg</span><span>2025</span></li>
          <li><span>High Country</span><span>Galerie Nord, Oslo</span><span>2023</span></li>
          <li><span>Concrete Light</span><span>Lx Factory, Lisbon</span><span>2021</span></li>
          <li><span>Still Water</span><span>Kunsthalle, Innsbruck</span><span>2018</span></li>
        </ul>
      </div>
      <div data-reveal>
        <p class="label">Published in</p>
        <ul class="rows rows--plain">
          <li><span>Kinfolk</span></li><li><span>Cereal</span></li><li><span>National Geographic Traveller</span></li><li><span>Monocle</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
