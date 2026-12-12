<?php
/**
 * Checkout form — Dot Nut layout (core hooks kept so payment plugins like Stripe work).
 *
 * @package DotNut
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

dn_shop_head( __( 'Almost there', 'dotnut' ), __( 'Check', 'dotnut' ), __( 'out.', 'dotnut' ), 2 );
?>
<section class="container woocommerce-checkout-wrap">
<?php
do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) ); // phpcs:ignore
	echo '</section>';
	return;
}
?>
<form name="checkout" method="post" class="checkout woocommerce-checkout ct-layout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php esc_attr_e( 'Checkout', 'dotnut' ); ?>" novalidate>
	<div class="co-main">
		<?php if ( $checkout->get_checkout_fields() ) : ?>
			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
			<div id="customer_details">
				<div class="co-card co-card--billing"><?php do_action( 'woocommerce_checkout_billing' ); ?></div>
				<div class="co-card co-card--shipping"><?php do_action( 'woocommerce_checkout_shipping' ); ?></div>
			</div>
			<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
		<?php endif; ?>
	</div>
	<aside class="sum-card co-review">
		<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
		<p class="sum-title" id="order_review_heading"><?php esc_html_e( 'Your order', 'dotnut' ); ?> <a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Edit', 'dotnut' ); ?></a></p>
		<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
		<div id="order_review" class="woocommerce-checkout-review-order">
			<?php do_action( 'woocommerce_checkout_order_review' ); ?>
		</div>
		<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
		<?php if ( dn_quote_mode() && dn_opt( 'checkout_note' ) ) : ?>
		<div class="sum-info sum-info--ok"><?php echo dn_icon( 'shield' ); // phpcs:ignore ?><p><?php echo esc_html( dn_opt( 'checkout_note' ) ); ?></p></div>
		<?php else : ?>
		<div class="sum-info sum-info--ok"><?php echo dn_icon( 'lock' ); // phpcs:ignore ?><p><?php esc_html_e( 'Secure checkout. Card details are handled by Stripe and never touch our servers.', 'dotnut' ); ?></p></div>
		<?php endif; ?>
	</aside>
</form>
<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
</section>
