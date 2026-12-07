<?php
/**
 * Vanta demo content. Idempotent — safe to re-run.
 *
 *   ./wp shop eval-file /project/seed.php
 */

if ( ! defined( 'WP_CLI' ) || ! class_exists( 'WooCommerce' ) ) {
	echo "Run with wp-cli and WooCommerce active.\n";
	return;
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/* ------------------------------------------------------------- Theme */

if ( 'vanta' !== get_stylesheet() ) {
	switch_theme( 'vanta' );
	WP_CLI::log( 'Theme activated — restarting seed so the theme is loaded.' );
	WP_CLI::runcommand( 'eval-file ' . __FILE__ );
	return;
}

/* ----------------------------------------------------------- Options */

$options = array(
	'blogname'                                  => 'Vanta',
	'blogdescription'                           => 'Clothing cut for the hours after dark',
	'woocommerce_currency'                      => 'USD',
	'woocommerce_coming_soon'                   => 'no',
	'woocommerce_store_pages_only'              => 'no',
	'woocommerce_default_country'               => 'US:NY',
	'woocommerce_store_address'                 => '14 Rue de la Nuit',
	'woocommerce_store_city'                    => 'New York',
	'woocommerce_store_postcode'                => '10012',
	'woocommerce_calc_taxes'                    => 'no',
	'woocommerce_enable_guest_checkout'         => 'yes',
	'woocommerce_enable_signup_and_login_from_checkout' => 'no',
	'woocommerce_allow_tracking'                => 'no',
	'woocommerce_show_marketplace_suggestions'  => 'no',
	'woocommerce_task_list_hidden'              => 'yes',
	'woocommerce_task_list_complete'            => 'yes',
	'woocommerce_extended_task_list_hidden'     => 'yes',
	'woocommerce_onboarding_profile'            => array( 'skipped' => true, 'completed' => true ),
	'woocommerce_cod_settings'                  => array(
		'enabled'            => 'yes',
		'title'              => 'Cash on delivery',
		'description'        => 'Pay when your order arrives. (Demo store — no real orders.)',
		'instructions'       => 'Pay on delivery.',
		'enable_for_methods' => '',
		'enable_for_virtual' => 'yes',
	),
);
foreach ( $options as $k => $v ) {
	update_option( $k, $v );
}
delete_transient( '_wc_activation_redirect' );

/* Free shipping everywhere so checkout completes. */
$zone = new WC_Shipping_Zone( 0 );
if ( ! $zone->get_shipping_methods() ) {
	$instance_id = $zone->add_shipping_method( 'free_shipping' );
	update_option(
		'woocommerce_free_shipping_' . $instance_id . '_settings',
		array( 'title' => 'Complimentary shipping', 'requires' => '', 'min_amount' => '0' )
	);
}

/* ------------------------------------------------------------- Media */

function vanta_seed_image( $key, $photo, $params, $title ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_vanta_src',
			'meta_value'  => $key,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}

	$url = 'https://images.unsplash.com/photo-' . $photo . '?' . $params . '&q=80&fm=jpg';
	$tmp = download_url( $url, 60 );
	if ( is_wp_error( $tmp ) ) {
		WP_CLI::warning( "Image $key: " . $tmp->get_error_message() );
		return 0;
	}
	$id = media_handle_sideload(
		array( 'name' => 'vanta-' . $key . '.jpg', 'tmp_name' => $tmp ),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		WP_CLI::warning( "Image $key: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_vanta_src', $key );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	WP_CLI::log( "  image  $key" );
	return (int) $id;
}

$card   = 'w=1200&h=1500&fit=crop';
$detail = 'w=1200&h=1500&fit=crop&crop=focalpoint&fp-x=0.5&fp-y=0.42&fp-z=1.7';

WP_CLI::log( 'Editorial images…' );
$editorial = array(
	'hero'            => array( '1539109136881-3be0616acf4b', 'w=2400&h=1500&fit=crop&crop=focalpoint&fp-x=0.5&fp-y=0.35', 'Vanta AW26 campaign' ),
	'lookbook'        => array( '1529139574466-a303027c1d8b', 'w=1600&h=2000&fit=crop', 'Lookbook AW26' ),
	'cat-women'       => array( '1485968579580-b6d095142e6e', 'w=1200&h=1600&fit=crop', 'Women' ),
	'cat-men'         => array( '1487222477894-8943e31ef7b2', 'w=1200&h=1600&fit=crop', 'Men' ),
	'cat-accessories' => array( '1492707892479-7bc8d5a4ee93', 'w=1200&h=1600&fit=crop', 'Accessories' ),
	'editorial'       => array( '1445205170230-053b83016050', 'w=2400&h=1400&fit=crop', 'The Vanta atelier' ),
	'story'           => array( '1558769132-cb1aea458c5e', 'w=2000&h=1200&fit=crop', 'Inside the atelier' ),
);
$media_map = array();
foreach ( $editorial as $key => $e ) {
	$media_map[ $key ] = vanta_seed_image( $key, $e[0], $e[1], $e[2] );
}
update_option( 'vanta_media', array_filter( $media_map ) );

/* -------------------------------------------------------- Categories */

$cat_ids = array();
foreach (
	array(
		'women'       => array( 'Women', 'Tailoring, knitwear and outerwear for the hours after dark.' ),
		'men'         => array( 'Men', 'Leather, wool and washed denim — built to be worn in.' ),
		'accessories' => array( 'Accessories', 'Finishing objects, made in small runs.' ),
	) as $slug => $c
) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term ) {
		$res  = wp_insert_term( $c[0], 'product_cat', array( 'slug' => $slug, 'description' => $c[1] ) );
		$term = get_term( $res['term_id'], 'product_cat' );
	}
	$cat_ids[ $slug ] = (int) $term->term_id;
	if ( ! empty( $media_map[ 'cat-' . $slug ] ) ) {
		update_term_meta( $term->term_id, 'thumbnail_id', $media_map[ 'cat-' . $slug ] );
	}
}

/* ---------------------------------------------------------- Products */

$care = "<h3>Details</h3><ul><li>Designed in Paris, made in Portugal</li><li>Produced in a single limited run</li><li>Numbered inside label</li></ul><h3>Care</h3><p>Dry clean or cold hand-wash. Store on a wide hanger. Complimentary repairs through the Vanta atelier.</p>";

// sku, name, cat, photo id, price, sale, featured, short, long, sizes (null = simple)
$products = array(
	array( 'VNT-W-001', 'Bordeaux Wool Overcoat', 'women', '1483985988355-763728e1935b', 640, null, true, 'A double-faced Italian wool coat in deep bordeaux, cut long with a soft dropped shoulder.', 'Our signature overcoat, hand-finished from double-faced Italian wool so it needs no lining. Wide lapels, horn buttons and a hem that falls just below the knee.' ),
	array( 'VNT-M-002', 'Noir Leather Biker Jacket', 'men', '1551028719-00167b16eac5', 890, null, true, 'Full-grain lambskin, asymmetric zip and hand-burnished hardware. The piece the season was built around.', 'Cut from a single batch of full-grain lambskin and washed for a broken-in hand from the first wear. Quilted viscose lining, YKK Excella zips, belted hem.' ),
	array( 'VNT-W-003', 'Checked Oversized Blazer', 'women', '1485968579580-b6d095142e6e', 420, 336, false, 'A midnight Prince-of-Wales check in brushed wool, tailored one size up on purpose.', 'Borrowed-from-him proportions with a strong shoulder and a single button. Fully canvassed front, half lined in cupro.' ),
	array( 'VNT-M-004', 'Tailored Wool Three-Piece', 'men', '1594938298603-c8148c4dae35', 1150, null, true, 'An ink-blue three-piece in Super 120s wool with a soft, natural shoulder.', 'Jacket, waistcoat and trouser, cut in a Biella-woven Super 120s. Half-canvas construction, pick-stitched lapels and working cuffs.' ),
	array( 'VNT-W-005', 'Milano Denim Trench', 'women', '1539109136881-3be0616acf4b', 520, null, true, 'A floor-skimming trench in washed Japanese denim with a storm flap and belted waist.', 'Twelve-ounce Japanese selvedge, stone-washed until it drapes like cotton gabardine. Raglan sleeves, gun flap and a full-length back vent.' ),
	array( 'VNT-M-006', 'Terracotta Suede-Touch Bomber', 'men', '1591047139829-d91aecb6caea', 380, 289, false, 'A clean-lined bomber in terracotta with a ribbed collar, cuffs and hem.', 'Peached cotton-twill with a suede-like hand, lined in lightweight satin. Two-way zip, hidden welt pockets.' ),
	array( 'VNT-W-007', 'Riviera Floral Tea Dress', 'women', '1496747611176-843222e1e57c', 295, null, false, 'A fluid, bias-cut dress in ivory with a hand-painted botanical print.', 'Printed on washed viscose crêpe from an original watercolour. Wrap front, flutter sleeve and a hem that moves.' ),
	array( 'VNT-M-008', 'Fog Grey Heavyweight Hoodie', 'men', '1556821840-3a63f95609a7', 185, null, false, 'A 480gsm loopback cotton hoodie in fog grey, garment-dyed and cut boxy.', 'Knitted on vintage loopwheel machines, then garment-dyed for depth of colour. Double-layer hood, no drawcords, flatlocked seams.' ),
	array( 'VNT-W-009', 'Pinstripe Wide-Leg Trouser', 'women', '1509631179647-0177331693ae', 260, null, true, 'High-rise, wide-leg trousers in a chalk pinstripe that pools at the shoe.', 'Fluid wool-blend suiting with a pressed front crease, extended tab waistband and side-seam pockets.' ),
	array( 'VNT-M-010', 'Essential Supima Tee', 'men', '1521572163474-6864f9cf17ab', 75, null, false, 'The white tee, resolved: heavyweight Supima cotton with a bound collar that holds.', 'A 240gsm Supima jersey, tubular knit with no side seams. Pre-washed so the fit you buy is the fit you keep.' ),
	array( 'VNT-W-011', 'Fringed Hand-Knit Poncho', 'women', '1434389677669-e08b4cac3105', 340, 255, false, 'An open-stitch poncho in undyed cotton, hand-knitted and finished with a long fringe.', 'Each piece takes eleven hours to knit by hand in a cooperative outside Porto. No two are quite alike.' ),
	array( 'VNT-M-012', 'Worn-In Selvedge Denim', 'men', '1541099649105-f69ad21f3246', 245, null, false, 'A tapered jean in 13oz selvedge, hand-distressed and repaired in the atelier.', 'Rope-dyed indigo selvedge with hand-sanded fades and visible darning. Button fly, chain-stitched hem.' ),
	array( 'VNT-W-013', 'Saffron Co-ord Set', 'women', '1515886657613-9f3515b0c78f', 310, null, false, 'The one shot of colour: a cropped hoodie and tapered trouser in saffron fleece.', 'Brushed-back organic cotton fleece, sold as a set. Cropped, boxy top with a dropped shoulder; high-rise trouser with an elasticated cuff.' ),
	array( 'VNT-A-014', 'Nocturne Backpack', 'accessories', '1553062407-98eeb64c6a62', 280, null, true, 'A minimal day pack in water-repellent midnight nylon with a padded laptop sleeve.', 'Recycled ballistic nylon with a matte coating, leather zip pulls and a suspended 16-inch sleeve. 22 litres.', null ),
	array( 'VNT-A-015', 'Onyx Acetate Sunglasses', 'accessories', '1572635196237-14b3f281503f', 210, null, false, 'Hand-polished black acetate frames with category 3 mineral lenses.', 'Cut from Italian acetate and tumbled for four days. Five-barrel hinges, 100% UV protection, supplied with a leather case.', null ),
	array( 'VNT-A-016', 'Blanc Minimal Watch', 'accessories', '1523275335684-37898b6baf30', 320, 256, false, 'A 40mm matte white case and strap with a single, unmarked dial.', 'Swiss quartz movement, sapphire crystal, silicone strap. Water resistant to 50 metres.', null ),
	array( 'VNT-A-017', 'Bordeaux Canvas Sneaker', 'accessories', '1525966222134-fcfa99b8ae77', 145, null, false, 'A low-profile canvas sneaker in bordeaux on a vulcanised gum sole.', 'Heavy organic canvas upper with suede overlays and a cushioned cork footbed. Unisex sizing.', null ),
);

WP_CLI::log( 'Products…' );
$sizes = array( 'S', 'M', 'L', 'XL' );
$order = 0;

foreach ( $products as $p ) {
	list( $sku, $name, $cat, $photo, $price, $sale, $featured, $short, $long ) = $p;
	$is_simple = array_key_exists( 9, $p ) && null === $p[9];
	$order++;

	$existing = wc_get_product_id_by_sku( $sku );
	$product  = $existing ? wc_get_product( $existing ) : ( $is_simple ? new WC_Product_Simple() : new WC_Product_Variable() );

	$img    = vanta_seed_image( strtolower( $sku ), $photo, $card, $name );
	$img2   = vanta_seed_image( strtolower( $sku ) . '-detail', $photo, $detail, $name . ' — detail' );

	$product->set_name( $name );
	$product->set_sku( $sku );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_short_description( $short );
	$product->set_description( '<p>' . $long . '</p>' . $care );
	$product->set_category_ids( array( $cat_ids[ $cat ] ) );
	$product->set_featured( (bool) $featured );
	$product->set_menu_order( $order );
	$product->set_reviews_allowed( false );
	if ( $img ) {
		$product->set_image_id( $img );
	}
	if ( $img2 ) {
		$product->set_gallery_image_ids( array( $img2 ) );
	}

	if ( $is_simple ) {
		$product->set_regular_price( (string) $price );
		$product->set_sale_price( $sale ? (string) $sale : '' );
		$product->set_manage_stock( false );
		$product->set_stock_status( 'instock' );
		$product->save();
	} else {
		$attr = new WC_Product_Attribute();
		$attr->set_name( 'Size' );
		$attr->set_options( $sizes );
		$attr->set_position( 0 );
		$attr->set_visible( true );
		$attr->set_variation( true );
		$product->set_attributes( array( $attr ) );
		$parent_id = $product->save();

		$have = array();
		foreach ( $product->get_children() as $child_id ) {
			$child = wc_get_product( $child_id );
			if ( $child ) {
				$have[ $child->get_attribute( 'size' ) ] = $child;
			}
		}
		foreach ( $sizes as $size ) {
			$variation = isset( $have[ $size ] ) ? $have[ $size ] : new WC_Product_Variation();
			$variation->set_parent_id( $parent_id );
			$variation->set_attributes( array( 'size' => $size ) );
			$variation->set_regular_price( (string) $price );
			$variation->set_sale_price( $sale ? (string) $sale : '' );
			$variation->set_manage_stock( false );
			// One sold-out size on a few pieces, for realism.
			$variation->set_stock_status( ( 'XL' === $size && 0 === $order % 4 ) ? 'outofstock' : 'instock' );
			$variation->set_status( 'publish' );
			$variation->save();
		}
		WC_Product_Variable::sync( $parent_id );
	}
	WP_CLI::log( "  product  $sku  $name" );
}

/* ------------------------------------------------------------- Pages */

function vanta_seed_page( $slug, $title, $content ) {
	$page = get_page_by_path( $slug );
	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	);
	if ( $page ) {
		$data['ID'] = $page->ID;
		wp_update_post( $data );
		return (int) $page->ID;
	}
	return (int) wp_insert_post( $data );
}

if ( ! wc_get_page_id( 'shop' ) || wc_get_page_id( 'shop' ) < 1 ) {
	WC_Install::create_pages();
}

$home_id = vanta_seed_page( 'home', 'Home', '' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );

// Classic shortcode cart / checkout (easier to theme than the blocks).
foreach ( array( 'cart' => array( 'Shopping bag', '[woocommerce_cart]' ), 'checkout' => array( 'Checkout', '[woocommerce_checkout]' ), 'myaccount' => array( 'My account', '[woocommerce_my_account]' ) ) as $key => $def ) {
	$id = wc_get_page_id( $key );
	if ( $id > 0 ) {
		wp_update_post( array( 'ID' => $id, 'post_title' => $def[0], 'post_content' => '<!-- wp:shortcode -->' . $def[1] . '<!-- /wp:shortcode -->' ) );
	}
}
$shop_id = wc_get_page_id( 'shop' );
if ( $shop_id > 0 ) {
	wp_update_post( array( 'ID' => $shop_id, 'post_title' => 'The Collection' ) );
}

$story_id = vanta_seed_page(
	'our-story',
	'Our story',
	'<p class="v-lede">Vanta began in 2019 in a third-floor studio in the Marais, with one pattern table, one leather jacket and a rule: make less, and make it properly.</p>'
	. '<p>Seven collections later the rule has not changed. Each season we design a small number of garments — never more than twenty — and produce them once, with four family-run ateliers in Portugal and northern Italy. When a piece is gone, it is gone.</p>'
	. '<h2>Materials first</h2><p>We start with cloth, not sketches: double-faced wool from Biella, lambskin from a single tannery outside Porto, selvedge woven on shuttle looms in Okayama. Every fabric is traceable to the mill.</p>'
	. '<h2>Made to be kept</h2><p>Outerwear carries a numbered label and a lifetime of complimentary repairs. We would rather mend a jacket than sell you a new one.</p>'
);
if ( ! empty( $media_map['story'] ) ) {
	set_post_thumbnail( $story_id, $media_map['story'] );
}

// Remove WordPress defaults.
foreach ( array( 'sample-page' => 'page', 'hello-world' => 'post' ) as $slug => $type ) {
	$junk = get_page_by_path( $slug, OBJECT, $type );
	if ( $junk ) {
		wp_delete_post( $junk->ID, true );
	}
}

/* -------------------------------------------------------------- Menu */

$menu_name = 'Vanta Primary';
$menu      = wp_get_nav_menu_object( $menu_name );
if ( $menu ) {
	foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
		wp_delete_post( $item->ID, true );
	}
	$menu_id = $menu->term_id;
} else {
	$menu_id = wp_create_nav_menu( $menu_name );
}
wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'New In', 'menu-item-object-id' => $shop_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
foreach ( array( 'women' => 'Women', 'men' => 'Men', 'accessories' => 'Accessories' ) as $slug => $label ) {
	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $label, 'menu-item-object-id' => $cat_ids[ $slug ], 'menu-item-object' => 'product_cat', 'menu-item-type' => 'taxonomy', 'menu-item-status' => 'publish' ) );
}
wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Our Story', 'menu-item-object-id' => $story_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
$locations            = (array) get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

/* -------------------------------------------------------- Permalinks */

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
update_option( 'woocommerce_permalinks', array_merge( (array) get_option( 'woocommerce_permalinks', array() ), array( 'product_base' => '/product', 'category_base' => 'collection' ) ) );
$wp_rewrite->flush_rules( true );
update_option( 'woocommerce_queue_flush_rewrite_rules', 'yes' );

wc_delete_product_transients();
if ( function_exists( 'wc_update_product_lookup_tables' ) ) {
	wc_update_product_lookup_tables();
}

WP_CLI::success( 'Vanta seeded: ' . count( $products ) . ' products. Open http://localhost:8082' );
