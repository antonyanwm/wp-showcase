<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="topbar">
  <div class="wrap">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">POPOV<span>COMICS</span></a>
    <nav class="nav" aria-label="Sections">
      <a href="#dossier">Dossier</a>
      <a href="#powers">Powers</a>
      <a href="#strip">Comic</a>
      <a href="#game">Game</a>
      <a href="#reviews">Reviews</a>
      <a href="#faq">FAQ</a>
    </nav>
    <span class="issue">Issue #131 · cover price: $29/hr</span>
  </div>
</header>
<main>
