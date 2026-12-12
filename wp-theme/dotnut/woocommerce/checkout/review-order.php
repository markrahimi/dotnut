<?php
/**
 * Order review (refreshed by WooCommerce via AJAX — keep the root class).
 *
 * @package DotNut
 * @version 11.2.2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="shop_table woocommerce-checkout-review-order-table">
	<ul class="co-items">
		<?php
		do_action( 'woocommerce_review_order_before_cart_contents' );
		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
			$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				continue;
			}
			$d = dn_pdata( wc_get_product( $cart_item['product_id'] ) );
			?>
		<li class="<?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
			<span class="co-thumb"><?php echo $_product->get_image( 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?><b><?php echo (int) $cart_item['quantity']; ?></b></span>
			<span><b><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?></b>
				<?php dn_cart_item_variant( $cart_item, $d, 'small' ); ?></span>
			<em><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore ?></em>
		</li>
			<?php
		endforeach;
		do_action( 'woocommerce_review_order_after_cart_contents' );
		?>
	</ul>
	<dl class="sum-rows">
		<div class="cart-subtotal"><dt><?php esc_html_e( 'Subtotal', 'dotnut' ); ?></dt><dd><?php wc_cart_totals_subtotal_html(); ?></dd></div>
		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
		<div class="cart-discount"><dt><?php wc_cart_totals_coupon_label( $coupon ); ?></dt><dd><?php wc_cart_totals_coupon_html( $coupon ); ?></dd></div>
		<?php endforeach; ?>
		<?php if ( dn_quote_mode() ) : ?>
		<div><dt><?php esc_html_e( 'Shipping', 'dotnut' ); ?></dt><dd><?php esc_html_e( 'Confirmed by email', 'dotnut' ); ?></dd></div>
		<?php elseif ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
		</dl>
		<table class="dn-ship-table"><?php do_action( 'woocommerce_review_order_before_shipping' ); wc_cart_totals_shipping_html(); do_action( 'woocommerce_review_order_after_shipping' ); ?></table>
		<dl class="sum-rows">
		<?php endif; ?>
		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
		<div class="fee"><dt><?php echo esc_html( $fee->name ); ?></dt><dd><?php wc_cart_totals_fee_html( $fee ); ?></dd></div>
		<?php endforeach; ?>
		<?php if ( ! dn_quote_mode() && wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
			<?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : ?>
			<div class="tax-rate"><dt><?php echo esc_html( $tax->label ); ?></dt><dd><?php echo wp_kses_post( $tax->formatted_amount ); ?></dd></div>
			<?php endforeach; ?>
		<?php endif; ?>
	</dl>
	<?php do_action( 'woocommerce_review_order_before_order_total' ); ?>
	<div class="sum-total order-total"><span><?php esc_html_e( 'Total', 'dotnut' ); ?></span><b><?php wc_cart_totals_order_total_html(); ?></b></div>
	<?php do_action( 'woocommerce_review_order_after_order_total' ); ?>
</div>
