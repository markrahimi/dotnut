<?php
/**
 * Undo 2026-12-12-no-en-dash: the client is fine with "–", only "—" must go.
 * Run: docker compose run --rm cli wp eval-file <this file>
 */
function dnm3_fix( $s ) {
	if ( ! is_string( $s ) ) {
		return $s;
	}
	return strtr(
		$s,
		array(
			'4.5 to 20 kg'      => '4.5 kg – 20 kg',
			'1-2 business days' => '1–2 business days',
			'1-2 days'          => '1–2 days',
			'20-100 kg'         => '20–100 kg',
			'100-500 kg'        => '100–500 kg',
		)
	);
}
function dnm3_walk( $v ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = dnm3_walk( $x );
		}
		return $v;
	}
	return dnm3_fix( $v );
}
global $wpdb;
$n = 0;
foreach ( $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data'" ) as $m ) {
	$data = json_decode( $m->meta_value, true );
	if ( is_array( $data ) && dnm3_walk( $data ) !== $data ) {
		update_post_meta( $m->post_id, '_elementor_data', wp_slash( wp_json_encode( dnm3_walk( $data ) ) ) );
		delete_post_meta( $m->post_id, '_elementor_element_cache' );
		++$n;
	}
}
$v = get_option( 'theme_mods_dotnut' );
if ( dnm3_walk( $v ) !== $v ) {
	update_option( 'theme_mods_dotnut', dnm3_walk( $v ) );
	++$n;
}
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "Restored $n items.\n";
