<?php
/**
 * Empty cart.
 *
 * @package DotNut
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

dn_shop_head( __( 'Your order', 'dotnut' ), __( 'Your ', 'dotnut' ), __( 'cart.', 'dotnut' ), 1 );
do_action( 'woocommerce_cart_is_empty' );
?>
<section class="container">
	<div class="sp-empty">
		<?php echo dn_img( 'images/friends/cta-pistachio.webp' ); // phpcs:ignore ?>
		<h2 class="grunge-title"><?php esc_html_e( 'Your cart is', 'dotnut' ); ?><br><span><?php esc_html_e( 'feeling empty.', 'dotnut' ); ?></span></h2>
		<p><?php esc_html_e( 'Let’s fix that — our jars and bulk packs are one click away.', 'dotnut' ); ?></p>
		<div class="phero-actions">
			<?php echo dn_btn( __( 'Shop retail', 'dotnut' ), '{retail}#range' ) . dn_btn( __( 'Shop wholesale', 'dotnut' ), '{wholesale}#range', 'btn--outline', false ); // phpcs:ignore ?>
		</div>
	</div>
</section>
