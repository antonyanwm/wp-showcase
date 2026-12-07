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
<?php wp_body_open(); $home = is_front_page() ? '' : home_url('/'); ?>
<header class="top">
  <a class="top__brand" href="<?php echo esc_url(home_url('/')); ?>">Ember<i></i></a>
  <nav class="top__nav" aria-label="Primary">
    <a href="<?php echo esc_url($home); ?>#story">Story</a>
    <a href="<?php echo esc_url($home); ?>#menu">Menu</a>
    <a href="<?php echo esc_url($home); ?>#tasting">Fire menu</a>
    <a href="<?php echo esc_url($home); ?>#chef">Chef</a>
    <a href="<?php echo esc_url($home); ?>#visit">Visit</a>
  </nav>
  <a class="btn btn--fire top__cta" href="<?php echo esc_url($home); ?>#reserve">Reserve</a>
</header>
<main>
