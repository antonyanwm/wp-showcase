<?php get_header(); the_post(); ?>
<section class="page-hero">
  <p class="label" data-reveal>( Contact )</p>
  <h1 class="page-hero__title" data-reveal>Say <em>hello.</em></h1>
</section>
<section class="contact">
  <div class="contact__side" data-reveal>
    <div class="contact__text"><?php the_content(); ?></div>
    <p class="label">Email</p>
    <a class="contact__big" href="mailto:studio@obscura.test">studio@obscura.test</a>
    <p class="label">Studio</p>
    <p>Mariahilfstraße 12<br>6020 Innsbruck, Austria</p>
  </div>
  <form class="form" data-reveal action="mailto:studio@obscura.test" method="post" enctype="text/plain">
    <label><span class="label">Name</span><input name="name" required></label>
    <label><span class="label">Email</span><input name="email" type="email" required></label>
    <label><span class="label">Regarding</span>
      <select name="topic"><option>Print enquiry</option><option>Commission</option><option>Exhibition</option><option>Something else</option></select>
    </label>
    <label><span class="label">Message</span><textarea name="message" rows="5" required></textarea></label>
    <button class="btn" type="submit">Send message <span>→</span></button>
  </form>
</section>
<?php get_footer(); ?>
