<?php
/**
 * My Account orders.
 *
 * @package DotNut
 * @version 9.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );
echo '<h1 class="dash-title">' . esc_html__( 'Orders', 'dotnut' ) . '</h1>';
dn_orders_table( $has_orders ? array_filter( array_map( 'wc_get_order', $customer_orders->orders ) ) : array() );
if ( $has_orders && 1 < $customer_orders->max_num_pages ) :
	?>
	<div class="dash-pager">
		<?php if ( 1 !== $current_page ) : ?><a class="btn btn--outline btn--sm" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>"><?php esc_html_e( 'Previous', 'dotnut' ); ?></a><?php endif; ?>
		<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?><a class="btn btn--outline btn--sm" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>"><?php esc_html_e( 'Next', 'dotnut' ); ?></a><?php endif; ?>
	</div>
	<?php
endif;
do_action( 'woocommerce_after_account_orders', $has_orders );
