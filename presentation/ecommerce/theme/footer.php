<footer class="v-footer">
	<div class="v-container v-footer__grid">
		<div class="v-footer__about">
			<p class="v-label">The house</p>
			<p class="v-footer__lead">Clothing cut for the hours after dark. Designed in small runs, made to be kept.</p>
		</div>
		<div>
			<p class="v-label">Shop</p>
			<ul>
				<li><a href="<?php echo esc_url( vanta_shop_url() ); ?>">New in</a></li>
				<li><a href="<?php echo esc_url( vanta_term_url( 'women' ) ); ?>">Women</a></li>
				<li><a href="<?php echo esc_url( vanta_term_url( 'men' ) ); ?>">Men</a></li>
				<li><a href="<?php echo esc_url( vanta_term_url( 'accessories' ) ); ?>">Accessories</a></li>
			</ul>
		</div>
		<div>
			<p class="v-label">Client services</p>
			<ul>
				<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">My account</a></li>
					<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Shopping bag</a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">Our story</a></li>
				<li><a href="<?php echo esc_url( home_url( '/returns/' ) ); ?>">Returns</a></li>
			</ul>
		</div>
		<div>
			<p class="v-label">Atelier</p>
			<ul>
				<li>14 Rue de la Nuit</li>
				<li>75003 Paris</li>
				<li><a href="mailto:atelier@vanta.test">atelier@vanta.test</a></li>
			</ul>
		</div>
	</div>

	<div class="v-footer__mark" aria-hidden="true">VANTA</div>

	<div class="v-container v-footer__base v-label">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Vanta Maison</span>
		<span>Instagram · Pinterest · TikTok</span>
		<span>Demo store — no real orders</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
