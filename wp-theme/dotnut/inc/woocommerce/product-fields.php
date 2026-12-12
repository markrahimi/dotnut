<?php
/**
 * Product editor: "Dot Nut" tab with the extra fields the design uses,
 * plus the Roasted / Raw choice carried through cart → order.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: key => [ type, label, description ].
 */
function dn_product_fields() {
	return array(
		'title'       => array( 'text', __( 'Display title', 'dotnut' ), __( 'Shorter title for cards and the product page (e.g. “100% Pistachio Paste”). Empty = product name.', 'dotnut' ) ),
		'variant'     => array( 'text', __( 'Pack label', 'dotnut' ), __( 'e.g. “4 × 4.5 kg case”. Shown under the title and in the pack-size picker.', 'dotnut' ) ),
		'size'        => array( 'text', __( 'Size flag', 'dotnut' ), __( 'Short size shown on the image (e.g. 250 g).', 'dotnut' ) ),
		'label'       => array( 'text', __( 'Category label', 'dotnut' ), __( 'Shown on cards and the product page (e.g. “Pistachio paste”). Empty = category name.', 'dotnut' ) ),
		'home'        => array( 'text', __( 'Home card text', 'dotnut' ), __( 'One short line for the home page range cards. Empty = short description.', 'dotnut' ) ),
		'home_tint'   => array( 'text', __( 'Home card colour', 'dotnut' ), __( 'One hex colour, e.g. “#eef1d9”. Empty = first card colour.', 'dotnut' ) ),
		'chips'       => array( 'text', __( 'Card chips', 'dotnut' ), __( 'Comma separated, e.g. “10 kg, Bucket”.', 'dotnut' ) ),
		'badges'      => array( 'textarea', __( 'Product page badges', 'dotnut' ), __( 'One per line.', 'dotnut' ) ),
		'uses'        => array( 'textarea', __( '“Made for” list', 'dotnut' ), __( 'One per line (up to 4 look best).', 'dotnut' ) ),
		'specs'       => array( 'textarea', __( 'Details table', 'dotnut' ), __( 'One row per line: Label | Value', 'dotnut' ) ),
		'ingredients' => array( 'textarea', __( 'Ingredients', 'dotnut' ), '' ),
		'allergens'   => array( 'textarea', __( 'Allergens', 'dotnut' ), '' ),
		'tint'        => array( 'text', __( 'Card colours', 'dotnut' ), __( 'Two hex colours, e.g. “#f4effa, #e6dcf2”.', 'dotnut' ) ),
		'accent'      => array( 'select', __( 'Accent', 'dotnut' ), '', array( 'green' => 'Green', 'purple' => 'Purple' ) ),
		'roast'       => array( 'checkbox', __( 'Offer Roasted / Raw choice', 'dotnut' ), '' ),
		'group'       => array( 'text', __( 'Pack-size group', 'dotnut' ), __( 'Products with the same key are linked as pack sizes (e.g. “paste”).', 'dotnut' ) ),
		'pill'        => array( 'text', __( 'Wholesale form label', 'dotnut' ), __( 'Short label in the wholesale enquiry form, e.g. “Paste · 10 kg bucket”.', 'dotnut' ) ),
		'small'       => array( 'checkbox', __( 'Smaller image on wholesale cards', 'dotnut' ), '' ),
	);
}

add_filter(
	'woocommerce_product_data_tabs',
	function ( $tabs ) {
		$tabs['dotnut'] = array(
			'label'    => __( 'Dot Nut', 'dotnut' ),
			'target'   => 'dn_product_data',
			'priority' => 15,
		);
		return $tabs;
	}
);

add_action(
	'woocommerce_product_data_panels',
	function () {
		global $post;
		echo '<div id="dn_product_data" class="panel woocommerce_options_panel"><div class="options_group">';
		foreach ( dn_product_fields() as $key => $f ) {
			$id    = '_dn_' . $key;
			$value = get_post_meta( $post->ID, $id, true );
			$args  = array(
				'id'          => $id,
				'label'       => $f[1],
				'description' => $f[2],
				'desc_tip'    => (bool) $f[2],
				'value'       => $value,
			);
			if ( 'textarea' === $f[0] ) {
				$args['rows']  = 4;
				$args['style'] = 'min-height:84px';
				woocommerce_wp_textarea_input( $args );
			} elseif ( 'checkbox' === $f[0] ) {
				woocommerce_wp_checkbox( $args );
			} elseif ( 'select' === $f[0] ) {
				$args['options'] = $f[3];
				woocommerce_wp_select( $args );
			} else {
				woocommerce_wp_text_input( $args );
			}
		}
		echo '</div></div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		foreach ( dn_product_fields() as $key => $f ) {
			$id = '_dn_' . $key;
			if ( 'checkbox' === $f[0] ) {
				$product->update_meta_data( $id, isset( $_POST[ $id ] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
				continue;
			}
			$raw = isset( $_POST[ $id ] ) ? wp_unslash( $_POST[ $id ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
			$product->update_meta_data( $id, 'textarea' === $f[0] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw ) );
		}
	}
);

/* ---------- Roasted / Raw ---------- */

/**
 * Valid roast value from request.
 *
 * @param mixed $v Raw value.
 */
function dn_clean_roast( $v ) {
	$v = sanitize_text_field( (string) $v );
	return in_array( $v, array( 'Roasted', 'Raw' ), true ) ? $v : '';
}

add_filter(
	'woocommerce_add_cart_item_data',
	function ( $data, $product_id ) {
		$p = wc_get_product( $product_id );
		if ( $p && 'yes' === $p->get_meta( '_dn_roast' ) ) {
			$roast = isset( $_REQUEST['dn_roast'] ) ? dn_clean_roast( wp_unslash( $_REQUEST['dn_roast'] ) ) : ''; // phpcs:ignore
			$data['dn_roast'] = $roast ? $roast : 'Roasted';
		}
		return $data;
	},
	10,
	2
);

add_filter(
	'woocommerce_get_item_data',
	function ( $rows, $item ) {
		// The theme's cart/checkout show it inline ("10 kg bucket · Raw"); elsewhere list it.
		if ( ! empty( $item['dn_roast'] ) && empty( $GLOBALS['dn_inline_roast'] ) ) {
			$rows[] = array( 'key' => __( 'Pistachio', 'dotnut' ), 'value' => $item['dn_roast'] );
		}
		return $rows;
	},
	10,
	2
);

add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $item, $key, $values ) {
		if ( ! empty( $values['dn_roast'] ) ) {
			$item->add_meta_data( __( 'Pistachio', 'dotnut' ), $values['dn_roast'], true );
		}
	},
	10,
	3
);
