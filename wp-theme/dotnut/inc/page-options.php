<?php
/**
 * "Dot Nut page" box: picks the page style (body class) used by the design.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page style options.
 */
function dn_page_styles() {
	return array(
		''          => __( 'Default', 'dotnut' ),
		'about'     => __( 'About (cream, story)', 'dotnut' ),
		'contact'   => __( 'Contact', 'dotnut' ),
		'retail'    => __( 'Retail shop', 'dotnut' ),
		'wholesale' => __( 'Wholesale', 'dotnut' ),
		'legal'     => __( 'Policies', 'dotnut' ),
	);
}

add_action(
	'add_meta_boxes_page',
	function () {
		add_meta_box(
			'dn_page_style',
			__( 'Dot Nut page', 'dotnut' ),
			function ( $post ) {
				wp_nonce_field( 'dn_page_style', 'dn_page_style_nonce' );
				$cur = get_post_meta( $post->ID, '_dn_page_style', true );
				echo '<p><label for="dn_page_style_f">' . esc_html__( 'Page style', 'dotnut' ) . '</label></p><select id="dn_page_style_f" name="dn_page_style" style="width:100%">';
				foreach ( dn_page_styles() as $k => $v ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $cur, $k, false ) . '>' . esc_html( $v ) . '</option>';
				}
				echo '</select><p class="description">' . esc_html__( 'Background and spacing that match the section widgets. Build the page with the “Dot Nut” widgets in Elementor.', 'dotnut' ) . '</p>';
			},
			'page',
			'side'
		);
	}
);

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! isset( $_POST['dn_page_style_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dn_page_style_nonce'] ) ), 'dn_page_style' ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		$v = isset( $_POST['dn_page_style'] ) ? sanitize_key( wp_unslash( $_POST['dn_page_style'] ) ) : '';
		if ( array_key_exists( $v, dn_page_styles() ) ) {
			update_post_meta( $post_id, '_dn_page_style', $v );
		}
	}
);
