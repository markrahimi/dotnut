<?php
/**
 * Not found.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="container nf">
	<div class="nf-art" aria-hidden="true"><span class="nf-4">4</span><?php echo dn_img( 'images/friends/cta-pistachio.webp', '', array( 'loading' => 'eager' ) ); // phpcs:ignore ?><span class="nf-4">4</span></div>
	<h1 class="sp-title"><?php esc_html_e( 'This nut has', 'dotnut' ); ?><span><?php esc_html_e( 'rolled away.', 'dotnut' ); ?></span></h1>
	<p class="nf-lead"><?php esc_html_e( 'The page you’re looking for doesn’t exist or has moved.', 'dotnut' ); ?></p>
	<div class="phero-actions"><?php echo dn_btn( __( 'Back home', 'dotnut' ), '{home}' ) . dn_btn( __( 'Shop the range', 'dotnut' ), '{retail}#range', 'btn--outline', false ); // phpcs:ignore ?></div>
</section>
<section class="ribbon-band"><?php echo dn_ribbons(); // phpcs:ignore ?></section>
<?php
get_footer();
