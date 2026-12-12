<?php
/**
 * Menus: header bar, numbered overlay menu and footer links.
 * Add the CSS class "is-soon" to a menu item (Screen Options → CSS Classes)
 * to show it disabled with a "Coming soon" badge.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Flat list of menu items for a location (top level only), with a sensible fallback.
 *
 * @param string $location Menu location.
 * @return array[] { title, url, soon, current }
 */
function dn_menu_items( $location = 'primary' ) {
	$items     = array();
	$locations = get_nav_menu_locations();
	$current   = trailingslashit( strtok( ( is_ssl() ? 'https://' : 'http://' ) . ( isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '' ) . ( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '' ), '?' ) );

	if ( ! empty( $locations[ $location ] ) ) {
		$menu = wp_get_nav_menu_items( $locations[ $location ] );
		if ( $menu ) {
			_wp_menu_item_classes_by_context( $menu );
			foreach ( $menu as $m ) {
				if ( (int) $m->menu_item_parent ) {
					continue;
				}
				$classes = array_filter( (array) $m->classes );
				$items[] = array(
					'title'   => $m->title,
					'url'     => $m->url,
					'soon'    => in_array( 'is-soon', $classes, true ),
					'current' => in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true ),
					'target'  => $m->target,
				);
			}
			return $items;
		}
	}

	if ( 'footer' === $location ) {
		$fallback = array(
			array( __( 'About Us', 'dotnut' ), '{about}' ),
			array( __( 'Our Values', 'dotnut' ), '{home}#values' ),
			array( __( 'Products', 'dotnut' ), '{shop}' ),
			array( __( 'Blog', 'dotnut' ), '{blog}' ),
			array( __( 'Recipes', 'dotnut' ), '#' ),
			array( __( 'Conditions', 'dotnut' ), '{legal}#terms' ),
			array( __( 'FAQ', 'dotnut' ), '{contact}#faq' ),
			array( __( 'Shipping & Returns', 'dotnut' ), '{legal}#shipping' ),
		);
	} else {
		$fallback = array(
			array( __( 'Home', 'dotnut' ), '{home}' ),
			array( __( 'About Us', 'dotnut' ), '{about}' ),
			array( __( 'Wholesale', 'dotnut' ), '{wholesale}' ),
			array( __( 'Retail', 'dotnut' ), '{retail}' ),
			array( __( 'Our Story', 'dotnut' ), '{home}#story' ),
			array( __( 'Recipes', 'dotnut' ), '#', true ),
			array( __( 'Contact', 'dotnut' ), '{contact}' ),
		);
	}
	foreach ( $fallback as $f ) {
		$url     = dn_link( $f[1] );
		$items[] = array(
			'title'   => $f[0],
			'url'     => $url,
			'soon'    => ! empty( $f[2] ),
			'current' => trailingslashit( strtok( $url, '#' ) ) === $current && false === strpos( $url, '#' ),
			'target'  => '',
		);
	}
	return $items;
}

/**
 * Header bar navigation (inner pages).
 */
function dn_header_nav() {
	foreach ( dn_menu_items( 'primary' ) as $it ) {
		if ( $it['soon'] ) {
			echo '<a class="is-soon" aria-disabled="true" title="' . esc_attr__( 'Coming soon', 'dotnut' ) . '">' . esc_html( $it['title'] ) . '<span class="ph-soon">' . esc_html__( 'Soon', 'dotnut' ) . '</span></a>';
			continue;
		}
		printf(
			'<a href="%s"%s%s>%s</a>',
			esc_url( $it['url'] ),
			$it['current'] ? ' aria-current="page"' : '',
			$it['target'] ? ' target="' . esc_attr( $it['target'] ) . '" rel="noopener"' : '',
			esc_html( $it['title'] )
		);
	}
}

/**
 * Overlay menu list (numbered).
 */
function dn_overlay_nav() {
	$i = 0;
	echo '<ol>';
	foreach ( dn_menu_items( 'primary' ) as $it ) {
		++$i;
		$num = '<span class="mn-num">' . sprintf( '%02d', $i ) . '</span>';
		if ( $it['soon'] ) {
			echo '<li><a class="is-soon" aria-disabled="true" title="' . esc_attr__( 'Coming soon', 'dotnut' ) . '">' . $num . '<span class="mn-label">' . esc_html( $it['title'] ) . '</span><span class="mn-soon">' . esc_html__( 'Coming soon', 'dotnut' ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			continue;
		}
		echo '<li><a href="' . esc_url( $it['url'] ) . '" data-menu-close>' . $num . '<span class="mn-label">' . esc_html( $it['title'] ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ol>';
}

/**
 * Footer link columns (pairs).
 */
function dn_footer_nav() {
	$items = dn_menu_items( 'footer' );
	foreach ( array_chunk( $items, 2 ) as $pair ) {
		echo '<ul class="footer-links">';
		foreach ( $pair as $it ) {
			if ( $it['soon'] ) {
				echo '<li><span class="is-soon">' . esc_html( $it['title'] ) . '</span></li>';
			} else {
				echo '<li><a href="' . esc_url( $it['url'] ) . '">' . esc_html( $it['title'] ) . '</a></li>';
			}
		}
		echo '</ul>';
	}
}
