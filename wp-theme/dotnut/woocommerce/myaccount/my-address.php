<?php
/**
 * My Addresses - Dot Nut layout (dash-title + address cards).
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id   = get_current_user_id();
$get_addresses = ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() )
	? array(
		'billing'  => __( 'Billing address', 'woocommerce' ),
		'shipping' => __( 'Shipping address', 'woocommerce' ),
	)
	: array( 'billing' => __( 'Billing address', 'woocommerce' ) );
$get_addresses = apply_filters( 'woocommerce_my_account_get_addresses', $get_addresses, $customer_id );
?>
<h1 class="dash-title"><?php esc_html_e( 'Addresses', 'dotnut' ); ?></h1>
<p class="dash-lead"><?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'These addresses are used by default at checkout.', 'dotnut' ) ); // phpcs:ignore ?></p>
<div class="addr-grid woocommerce-Addresses">
	<?php foreach ( $get_addresses as $name => $address_title ) : ?>
		<?php $address = wc_get_account_formatted_address( $name ); ?>
	<div class="addr-card woocommerce-Address">
		<div class="dash-block-head">
			<p class="dash-h"><?php echo esc_html( $address_title ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>"><?php echo $address ? esc_html__( 'Edit', 'dotnut' ) : esc_html__( 'Add', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<?php if ( $address ) : ?>
		<address><?php echo wp_kses_post( $address ); ?></address>
		<?php else : ?>
		<p class="addr-none"><?php esc_html_e( 'You haven’t set up this address yet.', 'dotnut' ); ?></p>
		<?php endif; ?>
		<?php do_action( 'woocommerce_my_account_after_my_address', $name ); ?>
	</div>
	<?php endforeach; ?>
</div>
