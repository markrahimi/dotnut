<?php
/**
 * Styles & scripts — only what each page needs, deferred, fonts preloaded.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Does the current view need the shop stylesheet?
 */
function dn_is_shop_view() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}
	return is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_404() || is_search();
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = DN_VERSION;

		wp_enqueue_style( 'dn-main', dn_asset( 'css/main.css' ), array(), $v );
		wp_register_style( 'dn-pages', dn_asset( 'css/pages.css' ), array( 'dn-main' ), $v );
		wp_register_style( 'dn-shop', dn_asset( 'css/shop.css' ), array( 'dn-pages' ), $v );
		// The home page only needs main.css; widgets from other pages pull in the rest.
		if ( ! is_front_page() ) {
			wp_enqueue_style( 'dn-shop' );
		}
		wp_enqueue_style( 'dn-wp', dn_asset( 'css/wp.css' ), array( 'dn-main' ), $v );

		$data = array(
			'ajax'      => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'dn' ),
			'email'     => dn_opt( 'email' ),
			'loggedIn'  => is_user_logged_in(),
			'quoteMode' => dn_quote_mode(),
			'hours'     => array( (int) dn_opt( 'hours_start' ), (int) dn_opt( 'hours_end' ) ),
			'cartUrl'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
			'i18n'      => array(
				'added'    => __( 'Added to your order', 'dotnut' ),
				'saved'    => __( 'Saved to your favourites', 'dotnut' ),
				'unsaved'  => __( 'Removed from favourites', 'dotnut' ),
				'copied'   => __( 'Copied', 'dotnut' ),
				'required' => __( 'Please fill in the required fields.', 'dotnut' ),
				'sent'     => __( 'Thanks! Your message is on its way — we’ll reply soon.', 'dotnut' ),
				'error'    => __( 'Something went wrong. Please email us directly.', 'dotnut' ),
				'open'     => __( 'we’re around — say hi!', 'dotnut' ),
				'closed'   => __( 'we’ll reply next business day', 'dotnut' ),
			),
		);

		if ( is_front_page() && dn_is_home_layout() ) {
			wp_enqueue_script( 'dn-home', dn_asset( 'js/home.js' ), array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
		wp_enqueue_script( 'dn-theme', dn_asset( 'js/theme.js' ), array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_add_inline_script( 'dn-theme', 'window.DN=' . wp_json_encode( $data ) . ';', 'before' );

	},
	20
);

/**
 * Trim third-party front-end weight we don't use.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		// Block library CSS: only needed where block content renders (posts).
		if ( ! is_singular( 'post' ) && ! is_home() && ! is_archive() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'global-styles' );
		}
		if ( class_exists( 'WooCommerce' ) ) {
			wp_dequeue_style( 'wc-blocks-style' );
			wp_dequeue_style( 'woocommerce-general' );
			wp_dequeue_style( 'woocommerce-layout' );
			wp_dequeue_style( 'woocommerce-smallscreen' );
			if ( ! dn_is_shop_view() ) {
				wp_dequeue_script( 'wc-cart-fragments' );
			}
		}
	},
	99
);

/**
 * Preload the two brand fonts used above the fold.
 */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'Misproject-Recife', 'AdventPro-Regular', 'AdventPro-ExtraBold' ) as $f ) {
			echo '<link rel="preload" href="' . esc_url( dn_asset( 'fonts/' . $f . '.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
		echo '<meta name="theme-color" content="#74931e">' . "\n";
		echo '<script>document.documentElement.classList.add("js");</script>' . "\n";
	},
	1
);

/**
 * Favicon fallback when no Site Icon is set.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( dn_asset( 'images/logo-mark.svg' ) ) . '" type="image/svg+xml">' . "\n";
		}
	},
	2
);

/**
 * The animated home layout (logo intro + docking header) is used on the front page.
 */
function dn_is_home_layout() {
	return is_front_page();
}
