<?php
/**
 * Footer, cart drawer and toast.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;
$dn_ig = dn_instagram_url();
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-card">
			<a href="<?php echo esc_url( dn_is_home_layout() ? '#top' : home_url( '/' ) ); ?>" class="footer-brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'home', 'dotnut' ); ?>">
				<img src="<?php echo esc_url( dn_asset( 'images/logo-mark.svg' ) ); ?>" alt="" width="96" height="26">
				<span class="footer-dotnut">DOT NUT</span>
			</a>
			<?php dn_footer_nav(); ?>
			<div class="footer-follow">
				<p class="footer-col-title"><?php esc_html_e( 'Follow Us', 'dotnut' ); ?></p>
				<div class="footer-social">
					<?php if ( $dn_ig ) : ?>
						<a href="<?php echo esc_url( $dn_ig ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo dn_icon( 'instagram' ); // phpcs:ignore ?></a>
					<?php endif; ?>
					<?php if ( dn_opt( 'facebook' ) ) : ?>
						<a href="<?php echo esc_url( dn_opt( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo dn_icon( 'facebook' ); // phpcs:ignore ?></a>
					<?php endif; ?>
					<?php if ( dn_opt( 'pinterest' ) ) : ?>
						<a href="<?php echo esc_url( dn_opt( 'pinterest' ) ); ?>" target="_blank" rel="noopener" aria-label="Pinterest"><?php echo dn_icon( 'pinterest' ); // phpcs:ignore ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<?php if ( $dn_ig ) : ?>
				<a class="footer-insta" href="<?php echo esc_url( $dn_ig ); ?>" target="_blank" rel="noopener">
					<?php echo dn_icon( 'instagram' ); // phpcs:ignore ?>
					<span><?php esc_html_e( 'Follow us on Instagram', 'dotnut' ); ?> <b>@<?php echo esc_html( ltrim( dn_opt( 'instagram' ), '@' ) ); ?></b></span>
				</a>
			<?php endif; ?>
			<p><?php echo esc_html( dn_copyright() ); ?></p>
		</div>
	</div>
</footer>

<?php if ( class_exists( 'WooCommerce' ) && ! dn_is_home_layout() ) : ?>
	<div class="cart-scrim" id="cartScrim" hidden></div>
	<aside class="cart-drawer" id="cartDrawer" aria-label="<?php esc_attr_e( 'Your order', 'dotnut' ); ?>" hidden>
		<div class="cd-head">
			<h2 class="cd-title"><?php esc_html_e( 'Your order', 'dotnut' ); ?></h2>
			<button class="cd-close" type="button" id="cartClose" aria-label="<?php esc_attr_e( 'Close order', 'dotnut' ); ?>"><?php echo dn_icon( 'close' ); // phpcs:ignore ?></button>
		</div>
		<ul class="cd-list" id="cartList"></ul>
		<div class="cd-empty" id="cartEmpty">
			<p><?php esc_html_e( 'Your order is empty.', 'dotnut' ); ?></p>
			<a href="<?php echo esc_url( dn_page_url( 'retail' ) ); ?>#range" class="link-arrow"><?php esc_html_e( 'Browse the range', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<div class="cd-foot" id="cartFoot" hidden>
			<div class="cd-total"><span><?php esc_html_e( 'Items', 'dotnut' ); ?></span><strong id="cartTotal">0</strong></div>
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn--primary cd-send"><?php esc_html_e( 'Checkout', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn--outline cd-view"><?php esc_html_e( 'View cart', 'dotnut' ); ?></a>
			<p class="cd-note"><?php echo esc_html( dn_quote_mode() ? __( 'Prices are confirmed by our team before any payment.', 'dotnut' ) : __( 'Shipping and taxes are calculated at checkout.', 'dotnut' ) ); ?></p>
		</div>
	</aside>
<?php endif; ?>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
