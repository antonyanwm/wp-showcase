<?php
/**
 * Pages (incl. cart / checkout / account).
 */

get_header();

$is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main class="v-main v-page<?php echo $is_wc_page ? ' v-page--wc' : ''; ?>">
	<div class="v-container<?php echo $is_wc_page ? '' : ' v-container--narrow'; ?>">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="v-page__head">
				<p class="v-label">Vanta Maison</p>
				<h1 class="v-page__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="v-page__media"><?php the_post_thumbnail( 'full' ); ?></div>
			<?php endif; ?>
			<div class="v-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
