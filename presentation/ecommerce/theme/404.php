<?php
get_header();
?>
<main class="v-main v-page">
	<div class="v-container v-container--narrow v-404">
		<p class="v-label">Error 404</p>
		<h1 class="v-page__title">Lost in the <em>dark</em></h1>
		<p>The page you were looking for has slipped out of sight.</p>
		<p><a class="v-btn v-btn--solid" href="<?php echo esc_url( vanta_shop_url() ); ?>">Back to the collection</a></p>
	</div>
</main>
<?php
get_footer();
