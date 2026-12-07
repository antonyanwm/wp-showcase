<?php
/**
 * Vanta — theme setup.
 */

defined( 'ABSPATH' ) || exit;

define( 'VANTA_VERSION', '1.0.0' );

/* ---------------------------------------------------------------- Setup */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 800,
			'single_image_width'    => 1200,
			'product_grid'          => array(
				'default_columns' => 4,
				'default_rows'    => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'vanta' ),
			'footer'  => __( 'Footer menu', 'vanta' ),
		)
	);
} );

/* 4:5 portrait product cards. */
add_filter( 'woocommerce_get_image_size_thumbnail', function () {
	return array( 'width' => 800, 'height' => 1000, 'crop' => 1 );
} );

/* --------------------------------------------------------------- Assets */

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'vanta-fonts',
		'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,500;1,6..96,400;1,6..96,500&family=Manrope:wght@300;400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'vanta', get_stylesheet_uri(), array( 'vanta-fonts' ), filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'vanta', $uri . '/assets/vanta.js', array(), filemtime( $dir . '/assets/vanta.js' ), true );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}, 20 );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* -------------------------------------------------------------- Helpers */

/**
 * Editorial image imported by the seed script (falls back to the remote source).
 */
function vanta_media( $key, $size = 'full' ) {
	static $map = null;
	if ( null === $map ) {
		$map = (array) get_option( 'vanta_media', array() );
	}
	if ( ! empty( $map[ $key ] ) ) {
		$src = wp_get_attachment_image_url( (int) $map[ $key ], $size );
		if ( $src ) {
			return $src;
		}
	}
	return '';
}

function vanta_cart_count_html() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="v-cart-count" data-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
}

function vanta_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

function vanta_term_url( $slug ) {
	$link = get_term_link( $slug, 'product_cat' );
	return is_wp_error( $link ) ? vanta_shop_url() : $link;
}

function vanta_fallback_menu() {
	echo '<ul class="v-nav__list">';
	printf( '<li><a href="%s">New In</a></li>', esc_url( vanta_shop_url() ) );
	foreach ( array( 'women' => 'Women', 'men' => 'Men', 'accessories' => 'Accessories' ) as $slug => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( vanta_term_url( $slug ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

add_filter( 'body_class', function ( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'v-has-hero';
	}
	return $classes;
} );

/* ---------------------------------------------------------- WooCommerce */

if ( class_exists( 'WooCommerce' ) ) {

	/* Live cart count in the header. */
	add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
		$fragments['span.v-cart-count'] = vanta_cart_count_html();
		return $fragments;
	} );

	/* Our own page wrappers. */
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	add_action( 'woocommerce_before_main_content', function () {
		echo '<main class="v-main v-shop"><div class="v-container">';
	}, 5 );
	add_action( 'woocommerce_after_main_content', function () {
		echo '</div></main>';
	}, 50 );

	/* Breadcrumb look. */
	add_filter( 'woocommerce_breadcrumb_defaults', function ( $args ) {
		$args['delimiter']   = '<span class="v-crumb-sep">/</span>';
		$args['wrap_before'] = '<nav class="woocommerce-breadcrumb v-label" aria-label="Breadcrumb">';
		return $args;
	} );

	/* Archive header: eyebrow above the title. */
	add_action( 'woocommerce_before_main_content', function () {
		if ( is_shop() || is_product_taxonomy() ) {
			echo '<p class="v-label v-shop__eyebrow">' . esc_html( is_shop() ? 'Autumn / Winter 2026' : 'Collection' ) . '</p>';
		}
	}, 25 );

	add_filter( 'loop_shop_per_page', function () {
		return 16;
	} );

	add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	} );

	add_filter( 'woocommerce_product_related_products_heading', function () {
		return 'You may also like';
	} );

	add_filter( 'woocommerce_sale_flash', function () {
		return '<span class="onsale v-badge">Sale</span>';
	} );

	add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
		if ( $product->is_type( 'variable' ) ) {
			return 'Select size';
		}
		return $product->is_purchasable() && $product->is_in_stock() ? 'Add to bag' : $text;
	}, 10, 2 );

	add_filter( 'woocommerce_product_single_add_to_cart_text', function () {
		return 'Add to bag';
	} );

	/* Single product: category eyebrow above title, service notes below the form. */
	add_action( 'woocommerce_single_product_summary', function () {
		global $product;
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			echo '<p class="v-label v-product__eyebrow">' . esc_html( $terms[0]->name ) . ' — AW26</p>';
		}
	}, 4 );

	add_action( 'woocommerce_single_product_summary', function () {
		echo '<ul class="v-service">'
			. '<li><span>Complimentary shipping</span>Worldwide, on every order</li>'
			. '<li><span>30-day returns</span>Prepaid label included</li>'
			. '<li><span>Atelier care</span>Lifetime repairs on outerwear</li>'
			. '</ul>';
	}, 35 );

	/* Calm the admin down for the demo. */
	add_filter( 'woocommerce_helper_suppress_admin_notices', '__return_true' );
	add_filter( 'woocommerce_show_admin_notice', '__return_false' );
	add_filter( 'woocommerce_allow_marketplace_suggestions', '__return_false' );
}
