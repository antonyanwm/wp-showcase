<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="v-grain" aria-hidden="true"></div>

<div class="v-announce">
	<span>Complimentary worldwide shipping</span><i>✦</i><span>AW26 — now live</span>
</div>

<header class="v-header" id="v-header">
	<div class="v-header__inner">
		<button class="v-burger" aria-label="Menu" aria-expanded="false" aria-controls="v-nav">
			<span></span><span></span>
		</button>

		<nav class="v-nav" id="v-nav" aria-label="Primary">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'v-nav__list',
					'depth'          => 1,
					'fallback_cb'    => 'vanta_fallback_menu',
				)
			);
			?>
		</nav>

		<a class="v-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?> — home">VANTA</a>

		<div class="v-actions">
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="v-actions__link v-actions__account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Account</a>
				<a class="v-actions__link v-actions__bag" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					Bag <?php echo vanta_cart_count_html(); // phpcs:ignore ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
