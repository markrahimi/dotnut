<?php
/**
 * Client request: every pistachio paste card also shows "Raw" and "Roasted".
 * Run: docker compose run --rm cli wp eval-file <this file>
 */
foreach ( array( 'paste-case', 'paste-tin', 'bucket-10', 'bucket-20' ) as $slug ) {
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $p ) {
		continue;
	}
	$chips = (string) get_post_meta( $p->ID, '_dn_chips', true );
	foreach ( array( 'Raw', 'Roasted' ) as $c ) {
		if ( ! preg_match( '/(^|,)\s*' . $c . '\s*(,|$)/i', $chips ) ) {
			$chips = trim( $chips . ', ' . $c, ', ' );
		}
	}
	update_post_meta( $p->ID, '_dn_chips', $chips );
	wc_delete_product_transients( $p->ID );
	echo $slug, ': ', $chips, "\n";
}
