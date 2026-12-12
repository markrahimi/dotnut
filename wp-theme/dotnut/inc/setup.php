<?php
/**
 * Theme setup, supports, body classes and front-end clean-up.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'dotnut', DN_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 400, 'flex-height' => true, 'flex-width' => true ) );

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 1000,
				'product_grid'          => array(
					'default_rows'    => 3,
					'min_rows'        => 1,
					'default_columns' => 4,
					'min_columns'     => 2,
					'max_columns'     => 4,
				),
			)
		);

		register_nav_menus(
			array(
				'primary' => __( 'Header & overlay menu', 'dotnut' ),
				'footer'  => __( 'Footer links', 'dotnut' ),
			)
		);

		add_image_size( 'dn-card', 800, 640, false );
		add_image_size( 'dn-wide', 2400, 1200, false );

		$GLOBALS['content_width'] = 1320;
	}
);

/**
 * Elementor: let the theme own the canvas width and typography.
 */
add_action(
	'after_switch_theme',
	function () {
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		update_option( 'elementor_container_width', 1320 );
	}
);

/**
 * Body classes: per-page style keys set in the "Dot Nut page" box (or by the importer).
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_front_page() ) {
			$classes[] = 'dn-home';
			if ( dn_opt( 'intro' ) ) {
				$classes[] = 'is-intro';
			}
			return $classes;
		}
		$classes[] = 'inner-page';
		if ( is_404() ) {
			$classes[] = 'nf-page';
			$classes[] = 'shop-page';
		}
		if ( is_singular() ) {
			$style = get_post_meta( get_queried_object_id(), '_dn_page_style', true );
			if ( $style ) {
				$classes[] = sanitize_html_class( $style ) . '-page';
				if ( 'legal' === $style ) {
					$classes[] = 'shop-page';
				}
			}
		}
		if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
			$classes[] = 'shop-page';
		}
		if ( function_exists( 'is_product' ) && is_product() ) {
			$classes[] = 'single-product';
		}
		return $classes;
	}
);

/**
 * Lean front end: no emoji script, no oEmbed discovery, no generator tag.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
);

/**
 * Excerpt tweaks for the blog.
 */
add_filter( 'excerpt_length', fn() => 26 );
add_filter( 'excerpt_more', fn() => '…' );

/**
 * Breadcrumbs (theme-styled, WooCommerce aware).
 */
function dn_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$items = array( array( home_url( '/' ), __( 'Home', 'dotnut' ) ) );
	if ( function_exists( 'is_product' ) && is_product() ) {
		$terms = get_the_terms( get_the_ID(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$term   = $terms[0];
			$page   = in_array( $term->slug, array( 'retail', 'wholesale' ), true ) ? dn_page_url( $term->slug ) : get_term_link( $term );
			$parent = $term->parent ? get_term( $term->parent ) : null;
			if ( $parent && in_array( $parent->slug, array( 'retail', 'wholesale' ), true ) ) {
				$items[] = array( dn_page_url( $parent->slug ), $parent->name );
			} else {
				$items[] = array( $page, $term->name );
			}
		}
		$items[] = array( '', get_the_title() );
	} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$items[] = array( get_permalink( wc_get_page_id( 'shop' ) ), __( 'Shop', 'dotnut' ) );
		$items[] = array( '', single_term_title( '', false ) );
	} elseif ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = array( get_permalink( $blog ), get_the_title( $blog ) );
		}
		$items[] = array( '', get_the_title() );
	} elseif ( is_page() ) {
		$items[] = array( '', get_the_title() );
	} elseif ( is_home() ) {
		$items[] = array( '', get_the_title( get_option( 'page_for_posts' ) ) ?: __( 'Blog', 'dotnut' ) );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$items[] = array( '', __( 'Shop', 'dotnut' ) );
	} elseif ( is_search() ) {
		$items[] = array( '', __( 'Search', 'dotnut' ) );
	} elseif ( is_archive() ) {
		$items[] = array( '', wp_strip_all_tags( get_the_archive_title() ) );
	} elseif ( is_404() ) {
		return;
	}
	echo '<div class="container crumbs-wrap"><nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'dotnut' ) . '">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $it ) {
		if ( $i ) {
			echo '<span aria-hidden="true">/</span>';
		}
		if ( $i === $last || '' === $it[0] ) {
			echo '<span aria-current="page">' . esc_html( $it[1] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $it[0] ) . '">' . esc_html( $it[1] ) . '</a>';
		}
	}
	echo '</nav></div>';
}

/* Client rule: no long dashes on the site, including the browser tab title. */
add_filter( 'document_title_separator', fn() => '|' );
