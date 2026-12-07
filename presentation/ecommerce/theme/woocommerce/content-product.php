<?php
/**
 * Product card.
 *
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$gallery = $product->get_gallery_image_ids();
$terms   = get_the_terms( $product->get_id(), 'product_cat' );
$cat     = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$is_new  = ( time() - (int) get_post_time( 'U', true, $product->get_id() ) ) < 5 * DAY_IN_SECONDS && $product->is_featured();
?>
<li <?php wc_product_class( 'v-card reveal', $product ); ?>>
	<div class="v-card__media">
		<a href="<?php the_permalink(); ?>" class="v-card__link" aria-label="<?php the_title_attribute(); ?>">
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'v-card__img' ) ); // phpcs:ignore ?>
			<?php
			if ( $gallery ) {
				echo wp_get_attachment_image( $gallery[0], 'woocommerce_thumbnail', false, array( 'class' => 'v-card__img v-card__img--hover', 'alt' => '' ) );
			}
			?>
		</a>
		<div class="v-card__badges">
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="v-badge v-badge--sale">Sale</span>
			<?php elseif ( $product->is_featured() ) : ?>
				<span class="v-badge">New</span>
			<?php endif; ?>
		</div>
		<div class="v-card__action"><?php woocommerce_template_loop_add_to_cart(); ?></div>
	</div>
	<div class="v-card__info">
		<div>
			<?php if ( $cat ) : ?><p class="v-label v-card__cat"><?php echo esc_html( $cat ); ?></p><?php endif; ?>
			<h3 class="v-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		</div>
		<p class="v-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
	</div>
</li>
