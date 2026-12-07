<?php
/**
 * Generic fallback template.
 */

get_header();
?>
<main class="v-main v-page">
	<div class="v-container v-container--narrow">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'v-entry' ); ?>>
					<p class="v-label"><?php echo esc_html( get_the_date() ); ?></p>
					<h1 class="v-page__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
					<div class="v-content"><?php is_singular() ? the_content() : the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<h1 class="v-page__title">Nothing <em>here</em></h1>
			<p><a class="v-btn v-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the house</a></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
