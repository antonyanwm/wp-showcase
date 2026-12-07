<?php
/**
 * Front page — editorial home.
 */

get_header();

$has_wc = class_exists( 'WooCommerce' );
$shop   = vanta_shop_url();
?>
<main class="v-home">

	<!-- Hero -->
	<section class="v-hero">
		<div class="v-hero__media" data-parallax>
			<?php if ( vanta_media( 'hero' ) ) : ?>
				<img src="<?php echo esc_url( vanta_media( 'hero' ) ); ?>" alt="" fetchpriority="high">
			<?php endif; ?>
		</div>
		<div class="v-hero__shade"></div>

		<div class="v-hero__content v-container">
			<p class="v-label v-hero__eyebrow"><span class="v-line"></span>Autumn / Winter 2026 — Collection N°07</p>
			<h1 class="v-hero__title">
				<span class="v-mask"><span>Dressed in</span></span>
				<span class="v-mask"><span><em>midnight</em></span></span>
			</h1>
			<div class="v-hero__foot">
				<p class="v-hero__lead">Seventeen pieces in wool, leather and washed denim — cut for the hours after dark.</p>
				<div class="v-hero__cta">
					<a class="v-btn v-btn--solid" href="<?php echo esc_url( $shop ); ?>">Shop the collection</a>
					<a class="v-btn v-btn--ghost" href="#lookbook">View the lookbook</a>
				</div>
			</div>
		</div>

		<div class="v-hero__meta v-label">
			<span>Paris — 48.8566° N</span>
			<span class="v-hero__scroll">Scroll<i></i></span>
			<span>N°07 / 2026</span>
		</div>
	</section>

	<!-- Marquee -->
	<div class="v-marquee" aria-hidden="true">
		<div class="v-marquee__track">
			<?php for ( $i = 0; $i < 2; $i++ ) : ?>
				<span>New season</span><i>✦</i>
				<span><em>Limited runs</em></span><i>✦</i>
				<span>Complimentary shipping</span><i>✦</i>
				<span><em>Made to be kept</em></span><i>✦</i>
				<span>Collection N°07</span><i>✦</i>
				<span><em>After dark</em></span><i>✦</i>
			<?php endfor; ?>
		</div>
	</div>

	<!-- Manifesto -->
	<section class="v-manifesto v-container">
		<p class="v-label reveal">The house</p>
		<p class="v-manifesto__text reveal">
			Vanta is a study in <em>black, bone and shadow</em>. We make a small number of garments each season,
			from materials that grow better with wear — and then we stop.
		</p>
		<div class="v-stats reveal">
			<div><strong>17</strong><span class="v-label">Pieces this season</span></div>
			<div><strong>04</strong><span class="v-label">Partner ateliers</span></div>
			<div><strong>100%</strong><span class="v-label">Traceable fabrics</span></div>
		</div>
	</section>

	<!-- Categories -->
	<section class="v-cats v-container">
		<?php
		$cats = array(
			array( 'women', 'Women', 'Tailoring, knitwear and outerwear' ),
			array( 'men', 'Men', 'Leather, wool and washed denim' ),
			array( 'accessories', 'Accessories', 'Finishing objects' ),
		);
		foreach ( $cats as $i => $cat ) :
			$img = vanta_media( 'cat-' . $cat[0], 'large' );
			?>
			<a class="v-cat reveal" style="--d:<?php echo esc_attr( $i * 120 ); ?>ms" href="<?php echo esc_url( vanta_term_url( $cat[0] ) ); ?>">
				<div class="v-cat__media"><?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy"><?php endif; ?></div>
				<div class="v-cat__body">
					<span class="v-label">0<?php echo esc_html( $i + 1 ); ?></span>
					<h2><?php echo esc_html( $cat[1] ); ?></h2>
					<p><?php echo esc_html( $cat[2] ); ?></p>
					<span class="v-link">Discover</span>
				</div>
			</a>
		<?php endforeach; ?>
	</section>

	<!-- New arrivals -->
	<?php if ( $has_wc ) : ?>
		<section class="v-section v-container">
			<header class="v-section__head reveal">
				<div>
					<p class="v-label">Just landed</p>
					<h2 class="v-h2">New <em>arrivals</em></h2>
				</div>
				<a class="v-link" href="<?php echo esc_url( $shop ); ?>">View all pieces</a>
			</header>

			<?php
			$q = new WP_Query(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 8,
					'orderby'        => 'menu_order date',
					'order'          => 'ASC',
					'no_found_rows'  => true,
				)
			);
			if ( $q->have_posts() ) {
				wc_set_loop_prop( 'columns', 4 );
				woocommerce_product_loop_start();
				while ( $q->have_posts() ) {
					$q->the_post();
					wc_get_template_part( 'content', 'product' );
				}
				woocommerce_product_loop_end();
				wp_reset_postdata();
			}
			?>
		</section>
	<?php endif; ?>

	<!-- Lookbook -->
	<section class="v-look" id="lookbook">
		<div class="v-look__media reveal">
			<?php if ( vanta_media( 'lookbook' ) ) : ?>
				<img src="<?php echo esc_url( vanta_media( 'lookbook' ) ); ?>" alt="Lookbook — Autumn / Winter 2026" loading="lazy">
			<?php endif; ?>
			<span class="v-label v-look__tag">Look 03 / 12</span>
		</div>
		<div class="v-look__body">
			<p class="v-label reveal">Lookbook — AW26</p>
			<h2 class="v-h2 reveal">The city<br>after <em>hours</em></h2>
			<p class="v-look__text reveal">
				Shot between midnight and first light. Oversized shoulders, soft knits against hard leather,
				and one shot of colour against the dark.
			</p>
			<ul class="v-look__list reveal">
				<li><span>01</span>Layered outerwear</li>
				<li><span>02</span>Relaxed tailoring</li>
				<li><span>03</span>Washed, worn-in denim</li>
			</ul>
			<a class="v-btn v-btn--ghost reveal" href="<?php echo esc_url( $shop ); ?>">Shop the look</a>
		</div>
	</section>

	<!-- Spotlight -->
	<?php
	$spot_id = $has_wc ? wc_get_product_id_by_sku( 'VNT-M-002' ) : 0;
	$spot    = $spot_id ? wc_get_product( $spot_id ) : null;
	if ( $spot ) :
		?>
		<section class="v-spot v-container">
			<div class="v-spot__body">
				<p class="v-label reveal">Icon of the season</p>
				<h2 class="v-h2 reveal"><?php echo esc_html( $spot->get_name() ); ?></h2>
				<p class="v-spot__text reveal"><?php echo wp_kses_post( wp_strip_all_tags( $spot->get_short_description() ) ); ?></p>
				<p class="v-spot__price reveal"><?php echo wp_kses_post( $spot->get_price_html() ); ?></p>
				<a class="v-btn v-btn--solid reveal" href="<?php echo esc_url( $spot->get_permalink() ); ?>">Discover the piece</a>
			</div>
			<a class="v-spot__media reveal" href="<?php echo esc_url( $spot->get_permalink() ); ?>">
				<?php echo $spot->get_image( 'large' ); // phpcs:ignore ?>
				<span class="v-spot__ring" aria-hidden="true">
					<svg viewBox="0 0 120 120"><defs><path id="v-ring" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs><text><textPath href="#v-ring">Icon of the season ✦ Limited run ✦ AW26 ✦ </textPath></text></svg>
				</span>
			</a>
		</section>
	<?php endif; ?>

	<!-- Services -->
	<section class="v-values v-container">
		<div class="reveal"><span class="v-label">01</span><h3>Complimentary shipping</h3><p>Tracked, carbon-neutral delivery on every order, anywhere.</p></div>
		<div class="reveal" style="--d:100ms"><span class="v-label">02</span><h3>Thirty-day returns</h3><p>Changed your mind? A prepaid label is in every box.</p></div>
		<div class="reveal" style="--d:200ms"><span class="v-label">03</span><h3>Atelier care</h3><p>Lifetime repairs on outerwear, by the people who made it.</p></div>
	</section>

	<!-- Newsletter -->
	<section class="v-news">
		<?php if ( vanta_media( 'editorial' ) ) : ?>
			<img class="v-news__bg" src="<?php echo esc_url( vanta_media( 'editorial' ) ); ?>" alt="" loading="lazy">
		<?php endif; ?>
		<div class="v-news__inner reveal">
			<p class="v-label">The list</p>
			<h2 class="v-h2">First access.<br><em>Nothing else.</em></h2>
			<p>Private previews of each collection, one letter a season.</p>
			<form class="v-news__form" onsubmit="event.preventDefault();this.classList.add('is-done');">
				<input type="email" placeholder="Email address" aria-label="Email address" required>
				<button type="submit">Join</button>
				<span class="v-news__ok">Thank you — you are on the list.</span>
			</form>
		</div>
	</section>

</main>
<?php
get_footer();
