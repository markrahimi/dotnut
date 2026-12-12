<?php
/**
 * "Price on request" mode.
 *
 * While on (Customize → Dot Nut → Shop & prices):
 * - products without a price can still be added to the cart,
 * - prices show "Price on request",
 * - checkout needs no payment; orders land in the "Awaiting price" status,
 * - the shop owner adds prices to the order, sets it to "Pending payment" and
 *   sends the customer the payment link (Order actions → Send order details).
 *
 * Turn it off once prices are entered and Stripe is connected.
 * Products that still have no price then show "Call for price" instead of a cart button.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/* ---------- order status ---------- */
add_action(
	'init',
	function () {
		register_post_status(
			'wc-awaiting-price',
			array(
				'label'                     => _x( 'Awaiting price', 'Order status', 'dotnut' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s count */
				'label_count'               => _n_noop( 'Awaiting price <span class="count">(%s)</span>', 'Awaiting price <span class="count">(%s)</span>', 'dotnut' ),
			)
		);
	}
);

add_filter(
	'wc_order_statuses',
	function ( $statuses ) {
		$out = array();
		foreach ( $statuses as $k => $v ) {
			$out[ $k ] = $v;
			if ( 'wc-pending' === $k ) {
				$out['wc-awaiting-price'] = _x( 'Awaiting price', 'Order status', 'dotnut' );
			}
		}
		return $out;
	}
);

// Counts as an "open" order for reports, editing and stock.
add_filter( 'woocommerce_valid_order_statuses_for_payment', fn( $s ) => array_merge( $s, array( 'awaiting-price' ) ) );
add_filter( 'wc_order_is_editable', fn( $editable, $order ) => $editable || $order->has_status( 'awaiting-price' ), 10, 2 );
add_filter( 'woocommerce_reports_order_statuses', fn( $s ) => is_array( $s ) ? array_merge( $s, array( 'awaiting-price' ) ) : $s );
add_filter( 'woocommerce_order_is_pending_statuses', fn( $s ) => array_merge( $s, array( 'awaiting-price' ) ) );

/* Orders without payment go to "Awaiting price" in quote mode. */
add_filter(
	'woocommerce_payment_complete_order_status',
	function ( $status, $order_id, $order ) {
		if ( dn_quote_mode() && $order && (float) $order->get_total() <= 0 ) {
			return 'awaiting-price';
		}
		return $status;
	},
	10,
	3
);

/* Emails: admin "new order" + customer confirmation for awaiting-price orders. */
add_filter(
	'woocommerce_email_actions',
	function ( $actions ) {
		$actions[] = 'woocommerce_order_status_pending_to_awaiting-price';
		return $actions;
	}
);
add_action(
	'woocommerce_email',
	function ( $mailer ) {
		if ( isset( $mailer->emails['WC_Email_New_Order'] ) ) {
			add_action( 'woocommerce_order_status_pending_to_awaiting-price_notification', array( $mailer->emails['WC_Email_New_Order'], 'trigger' ), 10, 2 );
		}
		if ( isset( $mailer->emails['WC_Email_Customer_On_Hold_Order'] ) ) {
			add_action( 'woocommerce_order_status_pending_to_awaiting-price_notification', array( $mailer->emails['WC_Email_Customer_On_Hold_Order'], 'trigger' ), 10, 2 );
		}
	}
);
add_filter(
	'woocommerce_email_subject_customer_on_hold_order',
	function ( $subject, $order ) {
		return $order && $order->has_status( 'awaiting-price' ) ? sprintf( /* translators: %s order number */ __( 'We’ve got your order #%s — price confirmation coming soon', 'dotnut' ), $order->get_order_number() ) : $subject;
	},
	10,
	2
);
add_filter(
	'woocommerce_email_heading_customer_on_hold_order',
	function ( $heading, $order ) {
		return $order && $order->has_status( 'awaiting-price' ) ? __( 'Thanks for your order!', 'dotnut' ) : $heading;
	},
	10,
	2
);

/* ---------- purchasability & prices ---------- */
add_filter(
	'woocommerce_is_purchasable',
	function ( $purchasable, $product ) {
		if ( dn_quote_mode() && 'publish' === $product->get_status() && in_array( $product->get_type(), array( 'simple', 'variation' ), true ) ) {
			return true;
		}
		return $purchasable;
	},
	10,
	2
);
add_filter( 'woocommerce_variation_is_purchasable', fn( $p, $v ) => dn_quote_mode() ? true : $p, 10, 2 );

add_filter(
	'woocommerce_get_price_html',
	function ( $html, $product ) {
		if ( dn_quote_mode() || '' === $product->get_price() ) {
			return '<span class="dn-price-req">' . esc_html( dn_opt( 'price_label' ) ) . '</span>';
		}
		return $html;
	},
	10,
	2
);
add_filter( 'woocommerce_empty_price_html', fn() => '<span class="dn-price-req">' . esc_html( dn_opt( 'price_label' ) ) . '</span>' );

$dn_req = function ( $html ) {
	return dn_quote_mode() ? esc_html( dn_opt( 'price_short' ) ) : $html;
};
add_filter( 'woocommerce_cart_item_price', $dn_req, 20 );
add_filter( 'woocommerce_cart_item_subtotal', $dn_req, 20 );
add_filter( 'woocommerce_cart_subtotal', $dn_req, 20 );
add_filter( 'woocommerce_cart_totals_order_total_html', fn( $h ) => dn_quote_mode() ? esc_html( dn_opt( 'price_label' ) ) : $h, 20 );
add_filter( 'woocommerce_cart_total', fn( $h ) => dn_quote_mode() ? esc_html( dn_opt( 'price_label' ) ) : $h, 20 );

/* No payment step and no shipping-rate step in quote mode (the address is still collected). */
add_filter( 'woocommerce_cart_needs_payment', fn( $needs ) => dn_quote_mode() ? false : $needs );
add_filter( 'woocommerce_cart_needs_shipping', fn( $needs ) => dn_quote_mode() ? false : $needs );
add_filter( 'woocommerce_cart_needs_shipping_address', fn( $needs ) => dn_quote_mode() ? true : $needs );
add_filter( 'woocommerce_order_button_text', fn( $t ) => dn_quote_mode() ? __( 'Place order', 'dotnut' ) : __( 'Pay securely', 'dotnut' ) );

/* Delivery preference (quote mode replaces shipping rates). */
add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		if ( dn_quote_mode() ) {
			$fields['order']['dn_delivery'] = array(
				'type'     => 'radio',
				'label'    => __( 'Delivery', 'dotnut' ),
				'required' => true,
				'default'  => 'delivery',
				'options'  => array(
					'delivery' => __( 'Delivery — cost confirmed by email with your order', 'dotnut' ),
					/* translators: %s suburb */
					'pickup'   => sprintf( __( 'Local pickup — %s, we’ll arrange a time', 'dotnut' ), 'Kingston ACT' ),
				),
				'priority' => 5,
				'class'    => array( 'form-row-wide', 'dn-delivery' ),
			);
		}
		return $fields;
	}
);
add_action(
	'woocommerce_checkout_create_order',
	function ( $order, $data ) {
		if ( ! empty( $data['dn_delivery'] ) ) {
			$order->update_meta_data( '_dn_delivery', 'pickup' === $data['dn_delivery'] ? __( 'Local pickup', 'dotnut' ) : __( 'Delivery', 'dotnut' ) );
		}
		if ( dn_quote_mode() ) {
			$order->update_meta_data( '_dn_quote', 'yes' );
		}
	},
	10,
	2
);
add_action(
	'woocommerce_admin_order_data_after_shipping_address',
	function ( $order ) {
		$d = $order->get_meta( '_dn_delivery' );
		if ( $d ) {
			echo '<p><strong>' . esc_html__( 'Delivery preference', 'dotnut' ) . ':</strong> ' . esc_html( $d ) . '</p>';
		}
		if ( $order->has_status( 'awaiting-price' ) ) {
			echo '<p class="description" style="background:#fbf1e3;padding:8px 10px;border-left:3px solid #74931e">' . esc_html__( 'Next step: enter the item prices and shipping, click “Recalculate”, set the status to “Pending payment”, then choose “Send order details to customer” — they get a secure payment link.', 'dotnut' ) . '</p>';
		}
	}
);

/* Order totals shown to the customer while the price is pending. */
add_filter(
	'woocommerce_get_order_item_totals',
	function ( $rows, $order ) {
		if ( $order->has_status( 'awaiting-price' ) || ( 'yes' === $order->get_meta( '_dn_quote' ) && (float) $order->get_total() <= 0 ) ) {
			foreach ( $rows as $k => $row ) {
				if ( in_array( $k, array( 'cart_subtotal', 'order_total' ), true ) ) {
					$rows[ $k ]['value'] = esc_html( dn_opt( 'price_label' ) );
				}
				if ( 'payment_method' === $k ) {
					unset( $rows[ $k ] );
				}
			}
			$d = $order->get_meta( '_dn_delivery' );
			if ( $d ) {
				$rows['dn_delivery'] = array( 'label' => __( 'Delivery:', 'dotnut' ), 'value' => esc_html( $d ) );
			}
		}
		return $rows;
	},
	10,
	2
);
add_filter(
	'woocommerce_order_formatted_line_subtotal',
	function ( $html, $item, $order ) {
		return 'yes' === $order->get_meta( '_dn_quote' ) && (float) $order->get_total() <= 0 ? esc_html( dn_opt( 'price_short' ) ) : $html;
	},
	10,
	3
);
