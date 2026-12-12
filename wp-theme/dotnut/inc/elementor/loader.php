<?php
/**
 * Elementor integration: one widget per section, all under the "Dot Nut" category.
 * Controls are generated from the section registry (inc/sections.php), so every
 * widget starts with the original site content as its defaults.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'elementor/elements/categories_registered',
	function ( $manager ) {
		$manager->add_category(
			'dotnut',
			array(
				'title' => __( 'Dot Nut', 'dotnut' ),
				'icon'  => 'eicon-favorite',
			)
		);
	}
);

add_action(
	'elementor/widgets/register',
	function ( $widgets_manager ) {
		require_once __DIR__ . '/class-dn-widget.php';
		require_once __DIR__ . '/widgets.php';
		foreach ( dn_sections() as $slug => $def ) {
			$class = dn_widget_class( $slug );
			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}
);

/**
 * Class name for a section widget.
 *
 * @param string $slug Section slug.
 */
function dn_widget_class( $slug ) {
	return 'DN_W_' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $slug ) ) );
}

/**
 * Convert plain section values into Elementor's stored settings format.
 *
 * @param string $slug   Section slug.
 * @param array  $values Values (missing keys use defaults).
 */
function dn_to_elementor_settings( $slug, $values = array() ) {
	$all = dn_sections();
	$out = array();
	if ( empty( $all[ $slug ] ) ) {
		return $out;
	}
	$conv = function ( $type, $v ) {
		switch ( $type ) {
			case 'url':
				return array( 'url' => (string) $v, 'is_external' => '', 'nofollow' => '' );
			case 'image':
				if ( is_array( $v ) ) {
					return $v;
				}
				return array( 'url' => dn_img_url( $v ), 'id' => '' );
			case 'switch':
				return $v && 'no' !== $v ? 'yes' : '';
			default:
				return $v;
		}
	};
	foreach ( $all[ $slug ]['fields'] as $key => $f ) {
		$v = array_key_exists( $key, $values ) ? $values[ $key ] : ( isset( $f[2] ) ? $f[2] : '' );
		if ( 'repeater' === $f[0] ) {
			$rows = array();
			foreach ( (array) $v as $row ) {
				$r = array( '_id' => substr( md5( wp_json_encode( $row ) . wp_rand() ), 0, 7 ) );
				foreach ( $f[3] as $sk => $sf ) {
					$r[ $sk ] = $conv( $sf[0], isset( $row[ $sk ] ) ? $row[ $sk ] : '' );
				}
				$rows[] = $r;
			}
			$out[ $key ] = $rows;
		} else {
			$out[ $key ] = $conv( $f[0], $v );
		}
	}
	return $out;
}

/**
 * Elementor page data for a list of sections (one full-width, zero-padding container per widget).
 *
 * @param string[] $slugs     Section slugs.
 * @param array    $overrides slug => values.
 */
function dn_section_label( $slug ) {
	$all = function_exists( 'dn_sections' ) ? dn_sections() : array();
	return isset( $all[ $slug ]['title'] ) ? $all[ $slug ]['title'] : ucwords( str_replace( '-', ' ', $slug ) );
}

/**
 * Elementor JSON for a page: one full-width container per section widget.
 *
 * @param string[] $slugs     Section slugs.
 * @param array    $overrides Per-slug settings.
 * @return array
 */
function dn_elementor_page_data( $slugs, $overrides = array() ) {
	$data = array();
	foreach ( $slugs as $slug ) {
		$id     = substr( md5( $slug . wp_rand() ), 0, 7 );
		$data[] = array(
			'id'       => $id,
			'elType'   => 'container',
			'isInner'  => false,
			'settings' => array(
				'content_width' => 'full',
				'css_classes'   => 'dn-con',
				'_title'        => dn_section_label( $slug ),
				'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'flex_gap'      => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
			),
			'elements' => array(
				array(
					'id'         => substr( md5( $id . 'w' ), 0, 7 ),
					'elType'     => 'widget',
					'widgetType' => 'dn-' . $slug,
					'isInner'    => false,
					'settings'   => dn_to_elementor_settings( $slug, isset( $overrides[ $slug ] ) ? $overrides[ $slug ] : array() ),
					'elements'   => array(),
				),
			),
		);
	}
	return $data;
}

/**
 * Elementor defaults that suit the theme (run on theme switch and by the importer).
 */
function dn_elementor_defaults() {
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_container_width', 1320 );
	update_option( 'elementor_experiment-container', 'active' );
	update_option( 'elementor_experiment-e_optimized_markup', 'active' );
	update_option( 'elementor_load_fa4_shim', '' );
	update_option( 'elementor_font_display', 'swap' );
	update_option( 'elementor_google_font', '0' );
	update_option( 'elementor_unfiltered_files_upload', '' );
	$cpt = (array) get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	update_option( 'elementor_cpt_support', array_values( array_unique( array_merge( $cpt, array( 'page' ) ) ) ) );
	// Kit: inherit the theme's fonts and colours instead of Elementor globals.
	$kit = (int) get_option( 'elementor_active_kit' );
	if ( $kit ) {
		$settings = (array) get_post_meta( $kit, '_elementor_page_settings', true );
		$settings['container_width'] = array( 'unit' => 'px', 'size' => 1320 );
		$settings['space_between_widgets'] = array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0' );
		$settings['viewport_md']  = 768;
		$settings['viewport_lg']  = 1100;
		update_post_meta( $kit, '_elementor_page_settings', $settings );
	}
}
add_action( 'after_switch_theme', 'dn_elementor_defaults' );

/**
 * Front end: drop Elementor's Google Fonts and icon fonts (the theme ships its own).
 */
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
add_action(
	'elementor/frontend/after_enqueue_styles',
	function () {
		if ( ! is_admin() && ! ( isset( $_GET['elementor-preview'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_dequeue_style( 'elementor-icons' );
			wp_dequeue_style( 'font-awesome' );
		}
	},
	20
);

/**
 * Editor: re-run theme behaviours (reveal, sliders, tabs…) when a widget re-renders.
 */
add_action(
	'elementor/preview/enqueue_scripts',
	function () {
		wp_add_inline_script(
			'dn-theme',
			'window.addEventListener("elementor/frontend/init",function(){elementorFrontend.hooks.addAction("frontend/element_ready/widget",function($s){if(window.DNInit){window.DNInit($s[0]);}});});'
		);
	}
);

/**
 * Pages built with Elementor still get the theme header/footer; the theme provides
 * a full-width canvas so sections control their own width.
 */
function dn_is_built_with_elementor( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return did_action( 'elementor/loaded' ) && $post_id && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}
