<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="loader" aria-hidden="true">
  <span class="loader__mark">Obscura</span>
  <span class="loader__count">000</span>
</div>
<div class="grain" aria-hidden="true"></div>
<div class="cursor" aria-hidden="true"><span>View</span></div>

<header class="site-header">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">Obscura<sup>®</sup></a>
  <span class="site-header__tag">Photographs by Elias Varden — 2011 / <?php echo esc_html(date('Y')); ?></span>
  <nav class="nav" aria-label="Primary">
    <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav__list', 'fallback_cb' => 'obscura_default_menu', 'depth' => 1]); ?>
  </nav>
  <button class="burger" aria-label="Menu" aria-expanded="false"><i></i><i></i></button>
</header>

<div class="menu" aria-hidden="true">
  <nav aria-label="Mobile">
    <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'menu__list', 'fallback_cb' => 'obscura_default_menu', 'depth' => 1]); ?>
  </nav>
  <p class="menu__foot">studio@obscura.test<br>Innsbruck — Lisbon</p>
</div>

<main class="site-main">
