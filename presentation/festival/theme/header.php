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
<header class="bar">
  <a class="bar__brand" href="<?php echo esc_url(home_url('/')); ?>">After<b>glow</b></a>
  <nav class="bar__nav" aria-label="Primary">
    <a href="<?php echo esc_url($home); ?>#lineup">Line-up</a>
    <a href="<?php echo esc_url($home); ?>#timetable">Timetable</a>
    <a href="<?php echo esc_url($home); ?>#stages">Stages</a>
    <a href="<?php echo esc_url($home); ?>#info">Info</a>
  </nav>
  <a class="pill pill--lime" href="<?php echo esc_url($home); ?>#tickets">Tickets</a>
</header>
<main>
