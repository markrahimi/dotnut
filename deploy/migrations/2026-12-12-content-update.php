<?php
/**
 * One-off for theme 1.0.2, on sites imported before it:
 * 1. no "—" anywhere on the site (client request), 2. new home wholesale banner,
 * 3. new "Pistachio Granules" product, placed after the slivered pistachios. Run: docker compose run --rm cli wp eval-file <this file>
 */
function dnm_fix( $s ) {
	if ( ! is_string( $s ) || false === strpos( $s, '—' ) ) {
		return $s;
	}
	$s = strtr(
		$s,
		array(
			'— the Dot Nut team'                       => 'The Dot Nut team',
			'built for professional kitchens — gelato' => 'built for professional kitchens: gelato',
			'from the very first shipment — tasting'   => 'from the very first shipment: tasting',
			'Iranian Parak figs — soft,'               => 'Iranian Parak figs: soft,',
			'nothing added — great for'                => 'nothing added. Great for',
			'Let’s fix that — our'                     => 'Let’s fix that: our',
			'Dot Nut — Main'                           => 'Dot Nut: Main',
			'Dot Nut — Footer'                         => 'Dot Nut: Footer',
		)
	);
	return str_replace( array( ' — ', '—' ), array( ', ', '-' ), $s );
}
function dnm_walk( $v ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $x ) {
			$v[ $k ] = dnm_walk( $x );
		}
		return $v;
	}
	return dnm_fix( $v );
}
global $wpdb;
$n = 0;
foreach ( $wpdb->get_results( "SELECT ID, post_title, post_content, post_excerpt FROM {$wpdb->posts} WHERE CONCAT(post_title, post_content, post_excerpt) LIKE '%—%'" ) as $p ) {
	$wpdb->update( $wpdb->posts, array( 'post_title' => dnm_fix( $p->post_title ), 'post_content' => dnm_fix( $p->post_content ), 'post_excerpt' => dnm_fix( $p->post_excerpt ) ), array( 'ID' => $p->ID ) );
	clean_post_cache( $p->ID );
	++$n;
}
foreach ( $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' OR meta_value LIKE '%—%'" ) as $m ) {
	if ( '_elementor_data' === $m->meta_key ) {
		$data = json_decode( $m->meta_value, true );
		if ( ! is_array( $data ) ) {
			continue;
		}
		$new = dnm_walk( $data );
		$new = json_decode( str_replace( 'range-wholesale.webp', 'wholesale-banner.webp', wp_json_encode( $new ) ), true );
		if ( $new !== $data ) {
			update_post_meta( $m->post_id, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
			delete_post_meta( $m->post_id, '_elementor_element_cache' );
			++$n;
		}
		continue;
	}
	$v = maybe_unserialize( $m->meta_value );
	$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( dnm_walk( $v ) ) ), array( 'post_id' => $m->post_id, 'meta_key' => $m->meta_key, 'meta_value' => $m->meta_value ) ); // phpcs:ignore
	wp_cache_delete( $m->post_id, 'post_meta' );
	++$n;
}
foreach ( $wpdb->get_results( "SELECT term_id, name FROM {$wpdb->terms} WHERE name LIKE '%—%'" ) as $t ) {
	$wpdb->update( $wpdb->terms, array( 'name' => dnm_fix( $t->name ) ), array( 'term_id' => $t->term_id ) );
	clean_term_cache( $t->term_id );
	++$n;
}
if ( $wpdb->get_var( "SHOW TABLES LIKE '{$wpdb->prefix}woocommerce_order_items'" ) ) {
	$n += (int) $wpdb->query( "UPDATE {$wpdb->prefix}woocommerce_order_items SET order_item_name = REPLACE(order_item_name, ' — ', ', ') WHERE order_item_name LIKE '%—%'" );
}
foreach ( array( 'theme_mods_dotnut', 'blogdescription' ) as $o ) {
	$v = get_option( $o );
	if ( dnm_walk( $v ) !== $v ) {
		update_option( $o, dnm_walk( $v ) );
		++$n;
	}
}
echo "Updated $n items. Left with a dash: " . (int) $wpdb->get_var( "SELECT (SELECT COUNT(*) FROM {$wpdb->posts} WHERE CONCAT(post_title, post_content, post_excerpt) LIKE '%—%') + (SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_value LIKE '%—%') + (SELECT COUNT(*) FROM {$wpdb->terms} WHERE name LIKE '%—%')" ) . "\n";

foreach ( dn_run_import( false ) as $line ) {
	echo $line, "\n";
}
foreach ( array( 'parak-figs' => 11, 'bud-figs' => 12 ) as $slug => $order ) {
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'menu_order' => $order ) );
	}
}
if ( class_exists( '\\Elementor\\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
