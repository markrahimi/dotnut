<?php
/**
 * My Account: menu, icons and the Favourites endpoint.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		add_rewrite_endpoint( 'favourites', EP_ROOT | EP_PAGES );
	}
);
add_filter( 'woocommerce_get_query_vars', fn( $v ) => $v + array( 'favourites' => 'favourites' ) );
add_filter( 'woocommerce_endpoint_favourites_title', fn() => __( 'Favourites', 'dotnut' ) );

add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$out = array(
			'dashboard'       => __( 'Dashboard', 'dotnut' ),
			'orders'          => __( 'Orders', 'dotnut' ),
			'favourites'      => __( 'Favourites', 'dotnut' ),
			'edit-address'    => __( 'Addresses', 'dotnut' ),
			'edit-account'    => __( 'Account details', 'dotnut' ),
			'customer-logout' => __( 'Log out', 'dotnut' ),
		);
		// Keep endpoints added by plugins (e.g. Stripe saved cards).
		foreach ( $items as $k => $v ) {
			if ( ! isset( $out[ $k ] ) && 'downloads' !== $k ) {
				$out = array_slice( $out, 0, -1, true ) + array( $k => $v ) + array_slice( $out, -1, 1, true );
			}
		}
		return $out;
	},
	20
);

/**
 * Icon for an account menu endpoint.
 *
 * @param string $endpoint Endpoint.
 */
function dn_account_icon( $endpoint ) {
	$icons = array(
		'dashboard'       => '<rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/>',
		'orders'          => '<path d="M6 3h12l2 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7l2-4Z"/><path d="M4 7h16M9 11a3 3 0 0 0 6 0"/>',
		'favourites'      => '<path d="M12 20.3S3 15 3 8.7A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 9 2.7C21 15 12 20.3 12 20.3z"/>',
		'edit-address'    => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'edit-account'    => '<circle cx="12" cy="8.5" r="4"/><path d="M4 20.5c1.2-4 4.4-6 8-6s6.8 2 8 6"/>',
		'customer-logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H3"/>',
		'payment-methods' => '<rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20"/>',
	);
	$path = isset( $icons[ $endpoint ] ) ? $icons[ $endpoint ] : '<circle cx="12" cy="12" r="8"/>';
	return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
}

/* Favourites page content. */
add_action(
	'woocommerce_account_favourites_endpoint',
	function () {
		$ids = array_filter( array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_dn_wishlist', true ) ) );
		echo '<h1 class="dash-title">' . esc_html__( 'Favourites', 'dotnut' ) . '</h1>';
		$products = array();
		foreach ( $ids as $id ) {
			$p = wc_get_product( $id );
			if ( $p && 'publish' === $p->get_status() ) {
				$products[] = $p;
			}
		}
		if ( ! $products ) {
			echo '<div class="dash-empty" data-wish-empty>' . dn_img( 'images/friends/cta-almond.webp' ) . '<p><b>' . esc_html__( 'No favourites yet.', 'dotnut' ) . '</b> ' . esc_html__( 'Tap the heart on any product to save it here.', 'dotnut' ) . '</p><a class="btn btn--primary btn--sm" href="' . esc_url( dn_page_url( 'retail' ) ) . '#range">' . esc_html__( 'Browse products', 'dotnut' ) . ' ' . dn_icon( 'arrow' ) . '</a></div>'; // phpcs:ignore
			return;
		}
		echo '<div class="pcards pcards--3" data-wish-grid>';
		foreach ( $products as $p ) {
			dn_product_card( $p, 'mini' );
		}
		echo '</div>';
	}
);

/* Registration on the My Account page, generated usernames — set by the importer; enforce here too. */
add_filter( 'pre_option_woocommerce_enable_myaccount_registration', fn() => 'yes' );
add_filter( 'pre_option_woocommerce_registration_generate_username', fn() => 'yes' );

/* Save first/last name on registration. */
add_action(
	'woocommerce_created_customer',
	function ( $customer_id ) {
		// phpcs:disable WordPress.Security.NonceVerification
		foreach ( array( 'first_name', 'last_name' ) as $k ) {
			if ( ! empty( $_POST[ $k ] ) ) {
				$v = sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
				update_user_meta( $customer_id, $k, $v );
				update_user_meta( $customer_id, 'billing_' . $k, $v );
			}
		}
		// phpcs:enable
	}
);

/**
 * Order status chip class.
 *
 * @param WC_Order $order Order.
 */
function dn_status_class( $order ) {
	if ( $order->has_status( array( 'completed', 'processing' ) ) ) {
		return 'is-ok';
	}
	if ( $order->has_status( array( 'cancelled', 'failed', 'refunded' ) ) ) {
		return 'is-bad';
	}
	return 'is-wait';
}

/**
 * Orders table (dashboard + orders endpoint).
 *
 * @param WC_Order[] $orders Orders.
 */
function dn_orders_table( $orders ) {
	if ( ! $orders ) {
		echo '<div class="dash-empty">' . dn_img( 'images/friends/cta-almond.webp' ) . '<p><b>' . esc_html__( 'No orders yet.', 'dotnut' ) . '</b> ' . esc_html__( 'Your first jar is waiting.', 'dotnut' ) . '</p><a class="btn btn--primary btn--sm" href="' . esc_url( dn_page_url( 'retail' ) ) . '#range">' . esc_html__( 'Browse products', 'dotnut' ) . ' ' . dn_icon( 'arrow' ) . '</a></div>'; // phpcs:ignore
		return;
	}
	echo '<div class="otable" role="table"><div class="otable-row otable-head" role="row"><span>' . esc_html__( 'Order', 'dotnut' ) . '</span><span>' . esc_html__( 'Date', 'dotnut' ) . '</span><span>' . esc_html__( 'Status', 'dotnut' ) . '</span><span>' . esc_html__( 'Items', 'dotnut' ) . '</span><span></span></div>';
	foreach ( $orders as $o ) {
		$imgs = '';
		foreach ( array_slice( $o->get_items(), 0, 3 ) as $item ) {
			$p = $item->get_product();
			if ( $p ) {
				$imgs .= wp_get_attachment_image( $p->get_image_id(), 'thumbnail', false, array( 'alt' => '', 'width' => 34, 'height' => 34 ) );
			}
		}
		$n = $o->get_item_count();
		echo '<div class="otable-row" role="row"><span class="otable-n"><b>#' . esc_html( $o->get_order_number() ) . '</b><span class="otable-imgs">' . $imgs . '</span></span>'; // phpcs:ignore
		echo '<span>' . esc_html( wc_format_datetime( $o->get_date_created() ) ) . '</span>';
		echo '<span><em class="status ' . esc_attr( dn_status_class( $o ) ) . '">' . esc_html( wc_get_order_status_name( $o->get_status() ) ) . '</em></span>';
		/* translators: %d items */
		echo '<span>' . esc_html( sprintf( _n( '%d item', '%d items', $n, 'dotnut' ), $n ) ) . '</span>';
		echo '<span>';
		if ( $o->needs_payment() ) {
			echo '<a class="btn btn--primary btn--sm" href="' . esc_url( $o->get_checkout_payment_url() ) . '">' . esc_html__( 'Pay', 'dotnut' ) . '</a> ';
		}
		echo '<a class="btn btn--outline btn--sm" href="' . esc_url( $o->get_view_order_url() ) . '">' . esc_html__( 'View', 'dotnut' ) . '</a></span></div>';
	}
	echo '</div>';
}
