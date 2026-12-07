<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<script>
(function (d) {
  d.classList.add('js');
  // Always open at the top (browsers otherwise restore the old scroll position on reload).
  try { if (!location.hash && 'scrollRestoration' in history) history.scrollRestoration = 'manual'; } catch (e) {}
  try {
    if (sessionStorage.getItem('p2-trailer') || matchMedia('(prefers-reduced-motion: reduce)').matches) d.classList.add('no-trailer');
  } catch (e) {}
})(document.documentElement);
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to the comic</a>
<?php if (!is_front_page()) : ?><div class="wipe" aria-hidden="true"></div><?php endif; ?>
<header class="topbar" id="top">
  <div class="wrap">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">POPOV<span>COMICS</span><b>v2</b></a>
    <nav class="nav" id="nav" aria-label="Pages">
      <?php foreach (p2_nav() as [$label, $url, $on]) : ?>
        <a href="<?php echo esc_url($url); ?>"<?php echo $on ? ' class="on" aria-current="page"' : ''; ?>><?php echo esc_html($label); ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="tools">
      <button class="tool" id="sound" type="button" aria-pressed="false" title="Sound effects">
        <span aria-hidden="true">🔇</span><span class="sr">Sound effects</span>
      </button>
      <button class="tool burger" id="burger" type="button" aria-expanded="false" aria-controls="nav">
        <span aria-hidden="true">☰</span><span class="sr">Menu</span>
      </button>
    </div>
  </div>
  <?php if (is_front_page()) : ?>
  <nav class="scenes" aria-label="Scenes on this page">
    <div class="wrap">
      <span>Scenes:</span>
      <a href="#origin">Origin</a>
      <a href="#dossier">Dossier</a>
      <a href="#powers">Powers</a>
      <a href="#villains">Villains</a>
      <a href="#game">Game</a>
      <a href="#critics">Critics</a>
      <a href="#tickets">Tickets</a>
      <a href="#faq">FAQ</a>
    </div>
  </nav>
  <?php endif; ?>
  <div class="progress" aria-hidden="true"><i id="progress"></i></div>
</header>
<main id="main">
