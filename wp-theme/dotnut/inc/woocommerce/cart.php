<?php
/**
 * AJAX cart drawer + favourites sync.
 *
 * Actions (admin-ajax.php): dn_cart, dn_cart_add, dn_cart_qty, dn_cart_remove, dn_wish.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cart as JSON for the drawer.
 */
function dn_cart_payload() {
	$cart  = WC()->cart;
	$items = array();
	foreach ( $cart->get_cart() as $key => $it ) {
		$p = $it['data'];
		if ( ! $p ) {
			continue;
		}
		$d       = dn_pdata( wc_get_product( $it['product_id'] ) );
		$items[] = array(
			'key'     => $key,
			'id'      => $it['product_id'],
			'title'   => $p->get_name(),
			'url'     => $p->get_permalink(),
			'img'     => wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' ),
			'variant' => trim( implode( ' · ', array_filter( array( $d['variant'], isset( $it['dn_roast'] ) ? $it['dn_roast'] : '' ) ) ) ),
			'qty'     => (int) $it['quantity'],
			'price'   => wp_strip_all_tags( apply_filters( 'woocommerce_cart_item_subtotal', $cart->get_product_subtotal( $p, $it['quantity'] ), $it, $key ) ),
		);
	}
	return array(
		'count'    => $cart->get_cart_contents_count(),
		'items'    => $items,
		'subtotal' => wp_strip_all_tags( $cart->get_cart_subtotal() ),
	);
}

/**
 * Boot the session/cart for AJAX and verify the nonce.
 */
function dn_cart_boot() {
	check_ajax_referer( 'dn', 'nonce' );
	if ( null === WC()->cart && function_exists( 'wc_load_cart' ) ) {
		wc_load_cart();
	}
}

add_action( 'wp_ajax_dn_cart', 'dn_ajax_cart' );
add_action( 'wp_ajax_nopriv_dn_cart', 'dn_ajax_cart' );
/**
 * Get cart.
 */
function dn_ajax_cart() {
	dn_cart_boot();
	wp_send_json_success( dn_cart_payload() );
}

add_action( 'wp_ajax_dn_cart_add', 'dn_ajax_cart_add' );
add_action( 'wp_ajax_nopriv_dn_cart_add', 'dn_ajax_cart_add' );
/**
 * Add to cart.
 */
function dn_ajax_cart_add() {
	dn_cart_boot();
	$id  = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$qty = isset( $_POST['qty'] ) ? max( 1, min( 999, absint( $_POST['qty'] ) ) ) : 1;
	$p   = $id ? wc_get_product( $id ) : null;
	if ( ! $p || ! $p->is_purchasable() || ! $p->is_in_stock() ) {
		wp_send_json_error( array( 'message' => __( 'This product can’t be ordered online right now — please call us.', 'dotnut' ) ) );
	}
	$added = WC()->cart->add_to_cart( $id, $qty );
	if ( ! $added ) {
		$notices = wc_get_notices( 'error' );
		wc_clear_notices();
		wp_send_json_error( array( 'message' => $notices ? wp_strip_all_tags( $notices[0]['notice'] ) : __( 'Could not add this product.', 'dotnut' ) ) );
	}
	wc_clear_notices();
	wp_send_json_success( dn_cart_payload() );
}

add_action( 'wp_ajax_dn_cart_qty', 'dn_ajax_cart_qty' );
add_action( 'wp_ajax_nopriv_dn_cart_qty', 'dn_ajax_cart_qty' );
/**
 * Change quantity.
 */
function dn_ajax_cart_qty() {
	dn_cart_boot();
	$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? min( 999, absint( $_POST['qty'] ) ) : 1;
	if ( $key && WC()->cart->get_cart_item( $key ) ) {
		WC()->cart->set_quantity( $key, $qty );
	}
	wp_send_json_success( dn_cart_payload() );
}

add_action( 'wp_ajax_dn_cart_remove', 'dn_ajax_cart_remove' );
add_action( 'wp_ajax_nopriv_dn_cart_remove', 'dn_ajax_cart_remove' );
/**
 * Remove item.
 */
function dn_ajax_cart_remove() {
	dn_cart_boot();
	$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	if ( $key ) {
		WC()->cart->remove_cart_item( $key );
	}
	wp_send_json_success( dn_cart_payload() );
}

/* Favourites: stored in the browser; mirrored to the account when logged in. */
add_action(
	'wp_ajax_dn_wish',
	function () {
		check_ajax_referer( 'dn', 'nonce' );
		$ids = isset( $_POST['ids'] ) ? array_slice( array_values( array_unique( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['ids'] ) ) ) ) ) ) ), 0, 100 ) : array();
		$merge = ! empty( $_POST['merge'] );
		$saved = array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_dn_wishlist', true ) );
		$list  = $merge ? array_values( array_unique( array_merge( $saved, $ids ) ) ) : $ids;
		update_user_meta( get_current_user_id(), '_dn_wishlist', $list );
		wp_send_json_success( array( 'ids' => $list ) );
	}
);

/* Roast choice from product forms / cards when adding via the standard ?add-to-cart= flow keeps working too. */

/* Keep the header count fresh after full-page cart actions. */
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['#cartCount'] = '<span class="ph-cart-count" id="cartCount">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
		return $fragments;
	}
);

/**
 * One-line variant for a cart row: pack label · roast. Other item data (plugins) follows.
 *
 * @param array $item Cart item.
 * @param array $d    dn_pdata().
 * @param string $tag Wrapper tag + class, e.g. 'p.cart-var'.
 */
function dn_cart_item_variant( $item, $d, $tag = 'p.cart-var' ) {
	list( $el, $class ) = array_pad( explode( '.', $tag, 2 ), 2, '' );
	$line = implode( ' · ', array_filter( array( $d['variant'], isset( $item['dn_roast'] ) ? $item['dn_roast'] : '' ) ) );
	if ( $line ) {
		printf( '<%1$s%2$s>%3$s</%1$s>', tag_escape( $el ), $class ? ' class="' . esc_attr( $class ) . '"' : '', esc_html( $line ) );
	}
	$GLOBALS['dn_inline_roast'] = true;
	echo wc_get_formatted_cart_item_data( $item ); // phpcs:ignore
	$GLOBALS['dn_inline_roast'] = false;
}
