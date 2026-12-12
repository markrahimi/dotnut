<?php
/**
 * Site header. The front page gets the animated logo header,
 * every other view gets the compact page header with account + cart.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'dotnut' ); ?></a>
<?php if ( dn_is_home_layout() ) : ?>
	<div class="intro-cover" id="introCover" aria-hidden="true"></div>
	<header class="site-header" id="siteHeader">
		<div class="header-bar">
			<span class="header-logo-slot" id="headerSlot" aria-hidden="true"></span>
			<button class="menu-toggle" id="menuToggle" type="button" aria-expanded="false" aria-controls="siteMenu" aria-label="<?php esc_attr_e( 'Open menu', 'dotnut' ); ?>">
				<span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'dotnut' ); ?></span>
				<span class="menu-toggle-lines" aria-hidden="true"><span></span><span></span><span></span></span>
			</button>
		</div>
	</header>
	<?php get_template_part( 'template-parts/brand-intro' ); ?>
<?php else : ?>
	<header class="page-header" id="pageHeader">
		<div class="ph-bar">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ph-logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'home', 'dotnut' ); ?>">
				<?php
				if ( has_custom_logo() ) {
					echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'class' => 'ph-logo-img' ) );
				} else {
					echo dn_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</a>
			<nav class="ph-nav" aria-label="<?php esc_attr_e( 'Primary', 'dotnut' ); ?>"><?php dn_header_nav(); ?></nav>
			<div class="ph-actions">
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a class="ph-account" href="<?php echo esc_url( dn_page_url( 'account' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'dotnut' ); ?>"><?php echo dn_icon( 'user' ); // phpcs:ignore ?></a>
					<?php $dn_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0; ?>
					<button class="ph-cart" id="cartToggle" type="button" aria-controls="cartDrawer" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %d items */ __( 'Your order, %d items', 'dotnut' ), $dn_count ) ); ?>">
						<?php echo dn_icon( 'cart' ); // phpcs:ignore ?>
						<span class="ph-cart-count" id="cartCount"><?php echo (int) $dn_count; ?></span>
					</button>
				<?php endif; ?>
				<button class="menu-toggle ph-burger" id="menuToggle" type="button" aria-expanded="false" aria-controls="siteMenu" aria-label="<?php esc_attr_e( 'Open menu', 'dotnut' ); ?>">
					<span class="menu-toggle-lines" aria-hidden="true"><span></span><span></span><span></span></span>
				</button>
			</div>
		</div>
	</header>
<?php endif; ?>
<?php get_template_part( 'template-parts/menu-overlay' ); ?>
<main id="main">
<?php
if ( ! dn_is_home_layout() && ! is_404() && apply_filters( 'dn_show_breadcrumbs', true ) ) {
	dn_breadcrumbs();
}
