<?php
/**
 * My Account wrapper.
 *
 * @package DotNut
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="dash">
	<aside class="dash-side"><?php do_action( 'woocommerce_account_navigation' ); ?></aside>
	<div class="dash-main dash-view woocommerce-MyAccount-content"><?php do_action( 'woocommerce_account_content' ); ?></div>
</div>
