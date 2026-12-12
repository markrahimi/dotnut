<?php
/**
 * Theme settings (Appearance → Customize → Dot Nut).
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every theme option.
 */
function dn_option_defaults() {
	return array(
		// Contact.
		'email'           => 'info@dotnut.com.au',
		'phone_au'        => '+61 478 841 767',
		'phone_dubai'     => '+971 XX XXX XXXX',
		'company'         => 'Azardokht Pty Ltd',
		'address'         => '21 Wentworth Ave, Kingston ACT 2604',
		'address_full'    => "21 Wentworth Ave\nKingston ACT 2604, Australia",
		'instagram'       => 'dotnut.au',
		'facebook'        => '',
		'pinterest'       => '',
		'reply_time'      => '1–2 business days',
		'hours_start'     => 9,
		'hours_end'       => 18,
		// Shop.
		'quote_mode'      => 1,
		'price_label'     => 'Price on request',
		'price_short'     => 'On request',
		'call_label'      => 'Call for price',
		'add_label'       => 'Add to cart',
		'pd_add_label'    => 'Add to order',
		'shop_note'       => 'Prices aren’t live online yet. Place your order and we’ll email you a confirmed price and delivery cost before any payment is taken.',
		'checkout_note'   => 'Nothing is charged today. We confirm the price, stock and delivery with you first.',
		'enquiry_to'      => '',
		// Brand.
		'intro'           => 1,
		'tagline'         => 'Taste it once, nothing else will ever compare!',
		'ribbon_back'     => "Just natural\nJust nut\nFrom Kerman with love",
		'ribbon_front'    => "100% Natural\nNo Additives\nRich in Nutrients\nMade with Love",
		'copyright'       => '© {year} DOT NUT. All rights reserved.',
		'menu_label'      => 'Say hello',
	);
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$d = dn_option_defaults();

		$wp->add_panel(
			'dn_panel',
			array(
				'title'    => __( 'Dot Nut', 'dotnut' ),
				'priority' => 20,
			)
		);

		$sections = array(
			'dn_contact' => array(
				__( 'Contact details', 'dotnut' ),
				array(
					'email'        => array( 'email', __( 'Email', 'dotnut' ) ),
					'phone_au'     => array( 'text', __( 'Phone — Australia', 'dotnut' ) ),
					'phone_dubai'  => array( 'text', __( 'Phone — Dubai (leave XX to hide)', 'dotnut' ) ),
					'company'      => array( 'text', __( 'Company name', 'dotnut' ) ),
					'address'      => array( 'text', __( 'Address (one line)', 'dotnut' ) ),
					'address_full' => array( 'textarea', __( 'Address (multi-line)', 'dotnut' ) ),
					'instagram'    => array( 'text', __( 'Instagram handle (without @)', 'dotnut' ) ),
					'facebook'     => array( 'url', __( 'Facebook URL', 'dotnut' ) ),
					'pinterest'    => array( 'url', __( 'Pinterest URL', 'dotnut' ) ),
					'reply_time'   => array( 'text', __( 'Usual reply time', 'dotnut' ) ),
					'hours_start'  => array( 'number', __( 'Office hours start (24h, Canberra)', 'dotnut' ) ),
					'hours_end'    => array( 'number', __( 'Office hours end (24h, Canberra)', 'dotnut' ) ),
					'enquiry_to'   => array( 'email', __( 'Send form enquiries to (empty = email above)', 'dotnut' ) ),
				),
			),
			'dn_shop'    => array(
				__( 'Shop & prices', 'dotnut' ),
				array(
					'quote_mode'    => array( 'checkbox', __( 'Price on request mode — hide prices, orders are confirmed by email (turn off when prices and Stripe are live)', 'dotnut' ) ),
					'price_label'   => array( 'text', __( 'Price label', 'dotnut' ) ),
					'price_short'   => array( 'text', __( 'Short price label (cart rows)', 'dotnut' ) ),
					'call_label'    => array( 'text', __( 'Call-for-price button', 'dotnut' ) ),
					'add_label'     => array( 'text', __( 'Add to cart label (cards)', 'dotnut' ) ),
					'pd_add_label'  => array( 'text', __( 'Add to cart label (product page)', 'dotnut' ) ),
					'shop_note'     => array( 'textarea', __( 'Cart notice', 'dotnut' ) ),
					'checkout_note' => array( 'textarea', __( 'Checkout notice', 'dotnut' ) ),
				),
			),
			'dn_brand'   => array(
				__( 'Brand & layout', 'dotnut' ),
				array(
					'intro'        => array( 'checkbox', __( 'Animated logo intro on the home page', 'dotnut' ) ),
					'tagline'      => array( 'text', __( 'Home tagline', 'dotnut' ) ),
					'ribbon_back'  => array( 'textarea', __( 'Ribbon (back) — one phrase per line', 'dotnut' ) ),
					'ribbon_front' => array( 'textarea', __( 'Ribbon (front) — one phrase per line', 'dotnut' ) ),
					'menu_label'   => array( 'text', __( 'Overlay menu contact title', 'dotnut' ) ),
					'copyright'    => array( 'text', __( 'Copyright ({year} = current year)', 'dotnut' ) ),
				),
			),
		);

		foreach ( $sections as $sid => $sec ) {
			$wp->add_section(
				$sid,
				array(
					'title' => $sec[0],
					'panel' => 'dn_panel',
				)
			);
			foreach ( $sec[1] as $key => $f ) {
				$sanitize = array(
					'email'    => 'sanitize_email',
					'url'      => 'esc_url_raw',
					'checkbox' => 'absint',
					'number'   => 'absint',
					'textarea' => 'sanitize_textarea_field',
				);
				$wp->add_setting(
					'dn_' . $key,
					array(
						'default'           => $d[ $key ],
						'sanitize_callback' => isset( $sanitize[ $f[0] ] ) ? $sanitize[ $f[0] ] : 'sanitize_text_field',
						'transport'         => 'refresh',
					)
				);
				$wp->add_control(
					'dn_' . $key,
					array(
						'label'   => $f[1],
						'section' => $sid,
						'type'    => $f[0],
					)
				);
			}
		}
	}
);

/**
 * Convenience accessors.
 */
function dn_instagram_url() {
	$h = ltrim( (string) dn_opt( 'instagram' ), '@' );
	return $h ? 'https://www.instagram.com/' . rawurlencode( $h ) . '/' : '';
}

/**
 * Footer / copyright line.
 */
function dn_copyright() {
	return str_replace( '{year}', gmdate( 'Y' ), (string) dn_opt( 'copyright' ) );
}

/**
 * Is "price on request" mode active?
 */
function dn_quote_mode() {
	return (bool) dn_opt( 'quote_mode' );
}
