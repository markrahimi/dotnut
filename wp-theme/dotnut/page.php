<?php
/**
 * Pages: Elementor content, the theme's section layout, or regular content.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$dn_sections = get_post_meta( get_the_ID(), '_dn_sections', true );

	if ( function_exists( 'dn_is_built_with_elementor' ) && dn_is_built_with_elementor() ) {
		the_content();
	} elseif ( is_array( $dn_sections ) && $dn_sections && '' === trim( get_the_content() ) ) {
		foreach ( $dn_sections as $dn_s ) {
			dn_section( $dn_s['slug'], isset( $dn_s['settings'] ) ? $dn_s['settings'] : array() );
		}
	} elseif ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		if ( is_account_page() ) {
			echo '<section class="container acc woocommerce-account dn-woo" id="acc">';
			the_content();
			echo '</section>';
		} else {
			echo '<div class="dn-woo">';
			the_content();
			echo '</div>';
		}
		// Same as the design: ribbons close the cart and the order-received page only.
		if ( is_cart() || is_order_received_page() ) {
			echo '<section class="ribbon-band">' . dn_ribbons() . '</section>'; // phpcs:ignore
		}
	} else {
		get_template_part( 'template-parts/content', 'page' );
	}
endwhile;

get_footer();
