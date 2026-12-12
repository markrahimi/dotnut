<?php
/**
 * Dot Nut theme bootstrap.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

define( 'DN_VERSION', '1.0.3' );
define( 'DN_DIR', get_template_directory() );
define( 'DN_URI', get_template_directory_uri() );

$dn_includes = array(
	'inc/helpers.php',
	'inc/setup.php',
	'inc/assets.php',
	'inc/customizer.php',
	'inc/menus.php',
	'inc/sections.php',
	'inc/forms.php',
	'inc/page-options.php',
	'inc/wizard.php',
	'inc/importer.php',
	'inc/elementor/loader.php',
);
foreach ( $dn_includes as $dn_file ) {
	require_once DN_DIR . '/' . $dn_file;
}

if ( class_exists( 'WooCommerce' ) ) {
	require_once DN_DIR . '/inc/woocommerce/setup.php';
	require_once DN_DIR . '/inc/woocommerce/quote-mode.php';
	require_once DN_DIR . '/inc/woocommerce/product-fields.php';
	require_once DN_DIR . '/inc/woocommerce/cart.php';
	require_once DN_DIR . '/inc/woocommerce/account.php';
	require_once DN_DIR . '/inc/woocommerce/template-hooks.php';
}
