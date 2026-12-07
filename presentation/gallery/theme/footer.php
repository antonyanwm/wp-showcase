</main>

<footer class="site-footer">
  <div class="site-footer__top">
    <div>
      <p class="label">Commissions &amp; prints</p>
      <a class="site-footer__mail" href="mailto:studio@obscura.test">studio@obscura.test</a>
    </div>
    <ul class="site-footer__links">
      <li><a href="<?php echo esc_url(get_post_type_archive_link('photo')); ?>">Works</a></li>
      <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
      <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
    </ul>
    <ul class="site-footer__links">
      <li><a href="#">Instagram</a></li>
      <li><a href="#">Behance</a></li>
      <li><a href="#">Vimeo</a></li>
    </ul>
  </div>
  <div class="site-footer__word" aria-hidden="true">Obscura</div>
  <div class="site-footer__base">
    <span>© <?php echo esc_html(date('Y')); ?> Elias Varden. All photographs protected.</span>
    <a href="#top" class="to-top">Back to top ↑</a>
  </div>
</footer>

<div class="lightbox" aria-hidden="true" role="dialog" aria-label="Photo viewer">
  <button class="lightbox__close" aria-label="Close">Close ✕</button>
  <button class="lightbox__nav lightbox__nav--prev" aria-label="Previous">←</button>
  <button class="lightbox__nav lightbox__nav--next" aria-label="Next">→</button>
  <figure class="lightbox__stage"><img alt=""></figure>
  <div class="lightbox__bar">
    <div><strong class="lightbox__title"></strong><span class="lightbox__meta"></span></div>
    <div class="lightbox__right"><span class="lightbox__count"></span><a class="lightbox__link" href="#">Details →</a></div>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
