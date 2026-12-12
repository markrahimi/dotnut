<?php
/**
 * Client's product details for Iranian Pistachio Granules (from products.json).
 * Run: docker compose run --rm cli wp eval-file <this file>
 */
$rows = json_decode( (string) file_get_contents( get_template_directory() . '/inc/demo/products.json' ), true );
foreach ( $rows as $row ) {
	if ( 'granules' !== $row['slug'] ) {
		continue;
	}
	$post = get_page_by_path( 'granules', OBJECT, 'product' );
	$p    = $post ? wc_get_product( $post->ID ) : null;
	if ( ! $p ) {
		echo "granules product not found\n";
		break;
	}
	$p->set_name( $row['name'] );
	$p->set_short_description( $row['short'] );
	$p->set_description( implode( "\n\n", $row['desc'] ) );
	foreach ( array( 'home', 'badges', 'uses', 'specs', 'ingredients', 'allergens' ) as $m ) {
		$p->update_meta_data( '_dn_' . $m, $row[ $m ] );
	}
	$p->save();
	echo 'Updated: ', $p->get_name(), "\n";
}
