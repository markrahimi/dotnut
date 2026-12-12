<?php
/**
 * Cart totals — summary card.
 *
 * @package DotNut
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;
$quote = dn_quote_mode();
?>
<aside class="sum-card cart_totals <?php echo WC()->customer->has_calculated_shipping() ? 'calculated_shipping' : ''; ?>">
	<?php do_action( 'woocommerce_before_cart_totals' ); ?>
	<p class="sum-title"><?php esc_html_e( 'Order summary', 'dotnut' ); ?></p>
	<dl class="sum-rows">
		<div><dt><?php esc_html_e( 'Items', 'dotnut' ); ?></dt><dd><?php echo (int) WC()->cart->get_cart_contents_count(); ?></dd></div>
		<div><dt><?php esc_html_e( 'Subtotal', 'dotnut' ); ?></dt><dd><?php wc_cart_totals_subtotal_html(); ?></dd></div>
		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
		<div class="cart-discount"><dt><?php wc_cart_totals_coupon_label( $coupon ); ?></dt><dd><?php wc_cart_totals_coupon_html( $coupon ); ?></dd></div>
		<?php endforeach; ?>
		<?php if ( $quote ) : ?>
		<div><dt><?php esc_html_e( 'Shipping', 'dotnut' ); ?></dt><dd><?php esc_html_e( 'Confirmed by email', 'dotnut' ); ?></dd></div>
		<?php elseif ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
		<div><dt><?php esc_html_e( 'Shipping', 'dotnut' ); ?></dt><dd><?php esc_html_e( 'Calculated at checkout', 'dotnut' ); ?></dd></div>
		<?php endif; ?>
		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
		<div class="fee"><dt><?php echo esc_html( $fee->name ); ?></dt><dd><?php wc_cart_totals_fee_html( $fee ); ?></dd></div>
		<?php endforeach; ?>
		<?php if ( ! $quote && wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
			<?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : ?>
			<div class="tax-rate"><dt><?php echo esc_html( $tax->label ); ?></dt><dd><?php echo wp_kses_post( $tax->formatted_amount ); ?></dd></div>
			<?php endforeach; ?>
		<?php endif; ?>
	</dl>
	<div class="sum-total order-total"><span><?php esc_html_e( 'Total', 'dotnut' ); ?></span><b><?php wc_cart_totals_order_total_html(); ?></b></div>
	<div class="wc-proceed-to-checkout">
		<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn--primary sum-cta checkout-button"><?php esc_html_e( 'Proceed to checkout', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
		<?php if ( $quote && dn_opt( 'phone_au' ) ) : ?>
		<a href="<?php echo esc_attr( dn_tel( dn_opt( 'phone_au' ) ) ); ?>" class="btn btn--outline sum-cta"><?php echo esc_html( dn_opt( 'call_label' ) ); ?></a>
		<?php endif; ?>
	</div>
	<?php if ( $quote && dn_opt( 'shop_note' ) ) : ?>
	<div class="sum-info"><?php echo dn_icon( 'info' ); // phpcs:ignore ?><p><?php echo esc_html( dn_opt( 'shop_note' ) ); ?></p></div>
	<?php endif; ?>
	<ul class="sum-pay" aria-label="<?php esc_attr_e( 'Accepted payments', 'dotnut' ); ?>"><li>Visa</li><li>Mastercard</li><li>Amex</li><li>Apple Pay</li><li>Google Pay</li></ul>
	<?php do_action( 'woocommerce_after_cart_totals' ); ?>
</aside>
