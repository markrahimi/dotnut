<?php
/**
 * WooCommerce markup tweaks so core forms match the theme.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/* Form rows → theme "field" rows. Full width for wide rows. */
add_filter(
	'woocommerce_form_field_args',
	function ( $args, $key ) {
		$args['class']       = (array) $args['class'];
		$args['class'][]     = 'field';
		if ( in_array( 'form-row-wide', $args['class'], true ) || in_array( $args['type'], array( 'textarea', 'radio' ), true ) ) {
			$args['class'][] = 'field--full';
		}
		if ( in_array( $key, array( 'billing_state', 'billing_postcode', 'shipping_state', 'shipping_postcode' ), true ) ) {
			$args['class'][] = 'field--third';
		}
		return $args;
	},
	10,
	2
);

/* Australian defaults. */
add_filter( 'default_checkout_billing_country', fn( $c ) => $c ? $c : 'AU' );
add_filter( 'default_checkout_billing_state', fn( $s ) => $s ? $s : 'ACT' );
add_filter(
	'woocommerce_checkout_fields',
	function ( $f ) {
		if ( isset( $f['billing']['billing_phone'] ) ) {
			$f['billing']['billing_phone']['required']    = true;
			$f['billing']['billing_phone']['placeholder'] = '+61';
		}
		if ( isset( $f['order']['order_comments'] ) ) {
			$f['order']['order_comments']['placeholder'] = __( 'Delivery instructions, business hours, gift message…', 'dotnut' );
		}
		return $f;
	},
	20
);

/* Single product: the theme template renders everything itself. */
remove_all_actions( 'woocommerce_before_single_product_summary' );
remove_all_actions( 'woocommerce_single_product_summary' );
remove_all_actions( 'woocommerce_after_single_product_summary' );

/* Archive: theme template renders its own grid header. */
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );

/* Cart: cross-sells are printed by the theme template. */
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );

/* Product reviews: keep core comments, styled by the theme. */
add_filter( 'woocommerce_product_review_comment_form_args', function ( $a ) {
	$a['class_submit']  = 'btn btn--primary';
	$a['title_reply']   = __( 'Write a review', 'dotnut' );
	return $a;
} );

/* Wholesale products: "Request a quote" link prefilled on the wholesale form. */
function dn_quote_url( $p ) {
	return add_query_arg( 'quote', $p->get_slug(), dn_page_url( 'wholesale' ) ) . '#enquiry';
}

/* Recently viewed products (cookie, no plugin needed). */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular( 'product' ) ) {
			return;
		}
		$id     = get_queried_object_id();
		$viewed = isset( $_COOKIE['dn_recent'] ) ? array_filter( array_map( 'absint', explode( '|', sanitize_text_field( wp_unslash( $_COOKIE['dn_recent'] ) ) ) ) ) : array();
		$viewed = array_values( array_diff( $viewed, array( $id ) ) );
		array_unshift( $viewed, $id );
		wc_setcookie( 'dn_recent', implode( '|', array_slice( $viewed, 0, 9 ) ) );
		$GLOBALS['dn_recent'] = array_slice( array_diff( $viewed, array( $id ) ), 0, 4 );
	}
);

/* Page bodies of the Woo pages are rendered by our templates, no extra title. */
add_filter( 'dn_show_page_title', fn( $show ) => ( is_cart() || is_checkout() || is_account_page() ) ? false : $show );

/* Theme button styling for core buttons. */
add_filter( 'woocommerce_order_button_html', fn( $h ) => str_replace( 'class="button alt', 'class="btn btn--primary sum-cta co-place button alt', $h ) );
remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );

/* "First name is required", not "Billing First name is a required field". */
add_filter(
	'woocommerce_checkout_required_field_notice',
	function ( $notice, $label ) {
		$name = preg_replace( '/^(Billing|Shipping) /', '', wp_strip_all_tags( $label ) );
		/* translators: %s field name */
		return sprintf( esc_html__( '%s is required.', 'dotnut' ), '<strong>' . esc_html( $name ) . '</strong>' );
	},
	10,
	2
);
add_filter( 'default_option_woocommerce_checkout_phone_field', fn() => 'required' );
