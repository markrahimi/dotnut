<?php
/**
 * Client rule, part 2: no "–" either. Ranges become "1-2", and the trust bar reads "4.5 to 20 kg".
 * Run: docker compose run --rm cli wp eval-file <this file>
 */
function dnm2_fix( $s ) {
	if ( ! is_string( $s ) || false === strpos( $s, '–' ) ) {
		return $s;
	}
	$s = str_replace( '4.5 kg – 20 kg', '4.5 to 20 kg', $s );
	return str_replace( array( ' – ', '–' ), array( ', ', '-' ), $s );
}
function dnm2_walk( $v ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = dnm2_walk( $x );
		}
		return $v;
	}
	return dnm2_fix( $v );
}
global $wpdb;
$n = 0;
foreach ( $wpdb->get_results( "SELECT ID, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE CONCAT(post_title, post_content, post_excerpt) LIKE '%–%'" ) as $p ) {
	$wpdb->update( $wpdb->posts, array( 'post_title' => dnm2_fix( $p->post_title ), 'post_content' => dnm2_fix( $p->post_content ), 'post_excerpt' => dnm2_fix( $p->post_excerpt ) ), array( 'ID' => $p->ID ) );
	clean_post_cache( $p->ID );
	++$n;
}
foreach ( $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' OR meta_value LIKE '%–%'" ) as $m ) {
	if ( '_elementor_data' === $m->meta_key ) {
		$data = json_decode( $m->meta_value, true );
		if ( is_array( $data ) && dnm2_walk( $data ) !== $data ) {
			update_post_meta( $m->post_id, '_elementor_data', wp_slash( wp_json_encode( dnm2_walk( $data ) ) ) );
			delete_post_meta( $m->post_id, '_elementor_element_cache' );
			++$n;
		}
		continue;
	}
	$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( dnm2_walk( maybe_unserialize( $m->meta_value ) ) ) ), array( 'post_id' => $m->post_id, 'meta_key' => $m->meta_key, 'meta_value' => $m->meta_value ) ); // phpcs:ignore
	wp_cache_delete( $m->post_id, 'post_meta' );
	++$n;
}
$v = get_option( 'theme_mods_dotnut' );
if ( dnm2_walk( $v ) !== $v ) {
	update_option( 'theme_mods_dotnut', dnm2_walk( $v ) );
	++$n;
}
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "Updated $n items.\n";
