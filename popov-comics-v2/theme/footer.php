</main>
<footer class="footer">
  <div class="wrap">
    <nav class="foot-nav" aria-label="Footer">
      <?php foreach (p2_nav() as [$label, $url]) : ?>
        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
      <?php endforeach; ?>
    </nav>
    <p class="disclaimer">
      This is a friendly parody, made with love. Numbers stamped “fact” come from the hero’s public
      Upwork profile. Everything else is invented — the trailer, the villains and especially the
      reviews: plugins cannot write.
    </p>
    <p>© <?php echo esc_html(date('Y')); ?> Popov Comics · Version 2 · Powered by WordPress. Obviously.</p>
  </div>
</footer>
<a class="to-top" href="#top" aria-label="Back to top">▲</a>
<?php wp_footer(); ?>
</body>
</html>
