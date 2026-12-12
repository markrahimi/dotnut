<?php
/**
 * One-click demo import: pages (as Elementor layouts), products, menus and settings.
 * Safe to run more than once — existing items are reused; pass $force to rebuild page layouts.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Core pages: key => [ title, slug, style ].
 */
function dn_demo_pages() {
	return array(
		'home'      => array( __( 'Home', 'dotnut' ), 'home', '' ),
		'about'     => array( __( 'About Us', 'dotnut' ), 'about', 'about' ),
		'wholesale' => array( __( 'Wholesale', 'dotnut' ), 'wholesale', 'wholesale' ),
		'retail'    => array( __( 'Retail', 'dotnut' ), 'retail', 'retail' ),
		'contact'   => array( __( 'Contact', 'dotnut' ), 'contact', 'contact' ),
		'legal'     => array( __( 'Policies', 'dotnut' ), 'policies', 'legal' ),
	);
}

/**
 * Import a bundled theme image into the media library (once).
 *
 * @param string $rel Path relative to /assets.
 * @param string $alt Alt text.
 * @return int Attachment ID (0 on failure).
 */
function dn_import_image( $rel, $alt = '' ) {
	$map = (array) get_option( 'dn_media_map', array() );
	if ( ! empty( $map[ $rel ] ) && get_post( $map[ $rel ] ) ) {
		return (int) $map[ $rel ];
	}
	$src = DN_DIR . '/assets/' . $rel;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_bits( basename( $src ), null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $alt ? $alt : sanitize_title( pathinfo( $src, PATHINFO_FILENAME ) ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$map[ $rel ] = $id;
	update_option( 'dn_media_map', $map, false );
	return (int) $id;
}

/**
 * Create or update a page.
 *
 * @param string $key   Page key.
 * @param array  $def   [ title, slug, style ].
 * @param bool   $force Rebuild the layout of existing pages.
 * @return int Page ID.
 */
function dn_import_page( $key, $def, $force = false ) {
	$pages = (array) get_option( 'dn_pages', array() );
	$id    = ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] ) ? (int) $pages[ $key ] : 0;
	if ( ! $id ) {
		$existing = get_page_by_path( $def[1] );
		$id       = $existing ? (int) $existing->ID : 0;
	}
	$fresh = ! $id;
	if ( $fresh ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $def[1],
				'post_content' => '',
			)
		);
	}
	if ( $fresh || $force ) {
		$layouts   = dn_page_layouts();
		$overrides = dn_page_overrides();
		$slugs     = $layouts[ $key ];
		$over      = isset( $overrides[ $key ] ) ? $overrides[ $key ] : array();
		$sections  = array();
		foreach ( $slugs as $slug ) {
			$sections[] = array( 'slug' => $slug, 'settings' => isset( $over[ $slug ] ) ? $over[ $slug ] : array() );
		}
		wp_update_post( array( 'ID' => $id, 'post_content' => '' ) );
		update_post_meta( $id, '_dn_sections', $sections );
		update_post_meta( $id, '_dn_page_style', $def[2] );
		update_post_meta( $id, '_wp_page_template', 'default' );
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.30.0' );
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( dn_elementor_page_data( $slugs, $over ) ) ) );
		delete_post_meta( $id, '_elementor_css' );
		delete_post_meta( $id, '_elementor_element_cache' );
	}
	$pages[ $key ] = $id;
	update_option( 'dn_pages', $pages );
	return $id;
}

/**
 * Product categories.
 *
 * @return array slug => term_id
 */
function dn_import_categories() {
	$tree = array(
		'retail'    => array( __( 'Retail', 'dotnut' ), '', 1 ),
		'retail-spreads'    => array( __( 'Spreads', 'dotnut' ), 'retail', 1 ),
		'retail-pistachios' => array( __( 'Pistachios', 'dotnut' ), 'retail', 2 ),
		'wholesale' => array( __( 'Wholesale', 'dotnut' ), '', 2 ),
		'wholesale-paste'   => array( __( 'Paste', 'dotnut' ), 'wholesale', 1 ),
		'wholesale-kernels' => array( __( 'Kernels & slivers', 'dotnut' ), 'wholesale', 2 ),
		'wholesale-fruit'   => array( __( 'Dried fruit', 'dotnut' ), 'wholesale', 3 ),
	);
	$ids = array();
	foreach ( $tree as $slug => $t ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res  = wp_insert_term( $t[0], 'product_cat', array( 'slug' => $slug, 'parent' => $t[1] ? $ids[ $t[1] ] : 0 ) );
			$tid  = is_wp_error( $res ) ? 0 : (int) $res['term_id'];
		} else {
			$tid = (int) $term->term_id;
		}
		if ( $tid ) {
			update_term_meta( $tid, 'order', $t[2] );
			$ids[ $slug ] = $tid;
		}
	}
	// Tidy the default "Uncategorized" category name.
	$unc = (int) get_option( 'default_product_cat' );
	if ( $unc ) {
		wp_update_term( $unc, 'product_cat', array( 'name' => __( 'Other', 'dotnut' ), 'slug' => 'other' ) );
	}
	return $ids;
}

/**
 * Products from inc/demo/products.json.
 */
function dn_import_products() {
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		return 0;
	}
	$cats  = dn_import_categories();
	$data  = json_decode( (string) file_get_contents( DN_DIR . '/inc/demo/products.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$ids   = array();
	$count = 0;
	foreach ( (array) $data as $row ) {
		$existing = get_page_by_path( $row['slug'], OBJECT, 'product' );
		$product  = $existing ? wc_get_product( $existing->ID ) : new WC_Product_Simple();
		if ( ! $product ) {
			continue;
		}
		if ( ! $existing ) {
			$product->set_name( $row['name'] );
			$product->set_slug( $row['slug'] );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_short_description( $row['short'] );
			$product->set_description( implode( "\n\n", (array) $row['desc'] ) );
			$product->set_menu_order( (int) $row['order'] );
			$product->set_regular_price( '' );
			$product->set_sku( $row['sku'] );
			$product->set_stock_status( 'instock' );
			$product->set_reviews_allowed( true );
			$product->set_category_ids( array_values( array_filter( array( $cats[ $row['type'] ] ?? 0, $cats[ $row['cat'] ] ?? 0 ) ) ) );
			$product->set_image_id( dn_import_image( $row['img'], $row['name'] ) );
			$product->set_gallery_image_ids(
				array_values(
					array_filter(
						array(
							dn_import_image( $row['shot'], $row['name'] ),
							dn_import_image( $row['detail'], $row['name'] . ' — ' . __( 'label close-up', 'dotnut' ) ),
						)
					)
				)
			);
			$meta = array( 'title', 'variant', 'size', 'home', 'home_tint', 'label', 'chips', 'badges', 'uses', 'specs', 'ingredients', 'allergens', 'tint', 'accent', 'group', 'pill' );
			foreach ( $meta as $m ) {
				$product->update_meta_data( '_dn_' . $m, (string) ( $row[ $m ] ?? '' ) );
			}
			$product->update_meta_data( '_dn_roast', $row['roast'] ? 'yes' : 'no' );
			$product->update_meta_data( '_dn_small', $row['small'] ? 'yes' : 'no' );
			$product->save();
			++$count;
		} else {
			// Existing product: never overwrite edits, only fill fields added in theme updates.
			$changed = false;
			foreach ( array( 'home', 'home_tint', 'label' ) as $m ) {
				if ( '' === (string) $product->get_meta( '_dn_' . $m ) && ! empty( $row[ $m ] ) ) {
					$product->update_meta_data( '_dn_' . $m, (string) $row[ $m ] );
					$changed = true;
				}
			}
			if ( $changed ) {
				$product->save();
			}
		}
		$ids[ $row['slug'] ] = $product->get_id();
	}
	// Related products (upsells) once all exist.
	foreach ( (array) $data as $row ) {
		if ( empty( $ids[ $row['slug'] ] ) ) {
			continue;
		}
		$p = wc_get_product( $ids[ $row['slug'] ] );
		if ( $p && ! $p->get_upsell_ids() ) {
			$p->set_upsell_ids( array_values( array_filter( array_map( fn( $s ) => $ids[ $s ] ?? 0, (array) $row['related'] ) ) ) );
			$p->save();
		}
	}
	return $count;
}

/**
 * Menus.
 */
function dn_import_menus() {
	$pages = (array) get_option( 'dn_pages', array() );
	$menus = array(
		'primary' => array(
			__( 'Dot Nut — Main', 'dotnut' ),
			array(
				array( __( 'Home', 'dotnut' ), 'page', 'home' ),
				array( __( 'About Us', 'dotnut' ), 'page', 'about' ),
				array( __( 'Wholesale', 'dotnut' ), 'page', 'wholesale' ),
				array( __( 'Retail', 'dotnut' ), 'page', 'retail' ),
				array( __( 'Our Story', 'dotnut' ), 'custom', home_url( '/#story' ) ),
				array( __( 'Recipes', 'dotnut' ), 'custom', '#', 'is-soon' ),
				array( __( 'Contact', 'dotnut' ), 'page', 'contact' ),
			),
		),
		'footer'  => array(
			__( 'Dot Nut — Footer', 'dotnut' ),
			array(
				array( __( 'About Us', 'dotnut' ), 'page', 'about' ),
				array( __( 'Our Values', 'dotnut' ), 'custom', home_url( '/#values' ) ),
				array( __( 'Products', 'dotnut' ), 'custom', home_url( '/#products' ) ),
				array( __( 'Blog', 'dotnut' ), 'page', 'blog' ),
				array( __( 'Recipes', 'dotnut' ), 'custom', '#', 'is-soon' ),
				array( __( 'Conditions', 'dotnut' ), 'custom', '{legal}#terms' ),
				array( __( 'FAQ', 'dotnut' ), 'custom', '{contact}#faq' ),
				array( __( 'Shipping & Returns', 'dotnut' ), 'custom', '{legal}#shipping' ),
			),
		),
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $loc => $m ) {
		$menu = wp_get_nav_menu_object( $m[0] );
		if ( $menu ) {
			$locations[ $loc ] = $menu->term_id;
			continue;
		}
		$menu_id = wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		foreach ( $m[1] as $pos => $it ) {
			$args = array(
				'menu-item-title'    => $it[0],
				'menu-item-status'   => 'publish',
				'menu-item-position' => $pos + 1,
				'menu-item-classes'  => isset( $it[3] ) ? $it[3] : '',
			);
			if ( 'page' === $it[1] && ! empty( $pages[ $it[2] ] ) ) {
				$args['menu-item-type']      = 'post_type';
				$args['menu-item-object']    = 'page';
				$args['menu-item-object-id'] = $pages[ $it[2] ];
			} else {
				$url = 'page' === $it[1] ? home_url( '/' ) : $it[2];
				$args['menu-item-type'] = 'custom';
				$args['menu-item-url']  = preg_match( '/^\{(\w+)\}(.*)$/', $url, $mm ) ? dn_page_url( $mm[1] ) . $mm[2] : $url;
			}
			wp_update_nav_menu_item( $menu_id, 0, $args );
		}
		$locations[ $loc ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * WooCommerce settings for this shop.
 */
function dn_import_woo_settings() {
	update_option( 'woocommerce_checkout_phone_field', 'required' );
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	if ( class_exists( 'WC_Install' ) ) {
		WC_Install::create_pages();
	}
	$opts = array(
		'woocommerce_currency'                      => 'AUD',
		'woocommerce_default_country'               => 'AU:ACT',
		'woocommerce_store_address'                 => '21 Wentworth Ave',
		'woocommerce_store_city'                    => 'Kingston',
		'woocommerce_store_postcode'                => '2604',
		'woocommerce_allowed_countries'             => 'specific',
		'woocommerce_specific_allowed_countries'    => array( 'AU' ),
		'woocommerce_ship_to_countries'             => '',
		'woocommerce_enable_myaccount_registration' => 'yes',
		'woocommerce_registration_generate_username' => 'yes',
		'woocommerce_registration_generate_password' => 'no',
		'woocommerce_enable_guest_checkout'         => 'yes',
		'woocommerce_enable_checkout_login_reminder' => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_reviews'                => 'yes',
		'woocommerce_review_rating_verification_required' => 'no',
		'woocommerce_enable_review_rating'          => 'yes',
		'woocommerce_review_rating_required'        => 'yes',
		'woocommerce_coming_soon'                   => 'no',
		'woocommerce_store_pages_only'              => 'no',
		'woocommerce_weight_unit'                   => 'kg',
		'woocommerce_cart_redirect_after_add'       => 'no',
		'woocommerce_enable_ajax_add_to_cart'       => 'yes',
		'woocommerce_onboarding_profile'            => array( 'skipped' => true ),
		'woocommerce_task_list_hidden'              => 'yes',
		'woocommerce_show_marketplace_suggestions'  => 'no',
		'woocommerce_allow_tracking'                => 'no',
	);
	foreach ( $opts as $k => $v ) {
		update_option( $k, $v );
	}
	// Classic (shortcode) cart & checkout so the theme templates and payment plugins work everywhere.
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]', 'myaccount' => '[woocommerce_my_account]' ) as $page => $code ) {
		$pid = wc_get_page_id( $page );
		if ( $pid > 0 ) {
			wp_update_post( array( 'ID' => $pid, 'post_content' => '<!-- wp:shortcode -->' . $code . '<!-- /wp:shortcode -->' ) );
			delete_post_meta( $pid, '_elementor_edit_mode' );
		}
	}
	$shop = wc_get_page_id( 'shop' );
	if ( $shop > 0 ) {
		wp_update_post( array( 'ID' => $shop, 'post_title' => __( 'Shop', 'dotnut' ) ) );
	}
	$myacc = wc_get_page_id( 'myaccount' );
	if ( $myacc > 0 ) {
		wp_update_post( array( 'ID' => $myacc, 'post_title' => __( 'My account', 'dotnut' ) ) );
	}
	// Terms page for the checkout checkbox.
	$pages = (array) get_option( 'dn_pages', array() );
	if ( ! empty( $pages['legal'] ) ) {
		update_option( 'woocommerce_terms_page_id', $pages['legal'] );
		update_option( 'wp_page_for_privacy_policy', $pages['legal'] );
	}
	// Flat-rate + pickup ready for when quote mode is turned off.
	if ( class_exists( 'WC_Shipping_Zones' ) && ! get_option( 'dn_shipping_done' ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( __( 'Australia', 'dotnut' ) );
		$zone->add_location( 'AU', 'country' );
		$zone->save();
		$zone->add_shipping_method( 'flat_rate' );
		$zone->add_shipping_method( 'local_pickup' );
		update_option( 'dn_shipping_done', 1 );
	}
}

/**
 * Full import.
 *
 * @param bool $force Rebuild page layouts.
 * @return array Report lines.
 */
function dn_run_import( $force = false ) {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore
	}
	$report = array();

	// Elementor needs its default kit before site options change, or it throws.
	$kit = (int) get_option( 'elementor_active_kit' );
	if ( class_exists( '\Elementor\Core\Kits\Manager' ) && ( ! $kit || ! get_post( $kit ) ) ) {
		delete_option( 'elementor_active_kit' );
		\Elementor\Core\Kits\Manager::create_default_kit();
	}

	foreach ( dn_demo_pages() as $key => $def ) {
		dn_import_page( $key, $def, $force );
	}
	$report[] = __( 'Pages created with Elementor layouts.', 'dotnut' );

	// Blog page.
	$pages = (array) get_option( 'dn_pages', array() );
	if ( empty( $pages['blog'] ) || ! get_post( $pages['blog'] ) ) {
		$blog           = get_page_by_path( 'journal' );
		$pages['blog'] = $blog ? $blog->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => __( 'Journal', 'dotnut' ), 'post_name' => 'journal' ) );
		update_option( 'dn_pages', $pages );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home'] );
	update_option( 'page_for_posts', $pages['blog'] );
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	update_option( 'blogdescription', __( 'Premium Iranian pistachios in Australia', 'dotnut' ) );

	if ( class_exists( 'WooCommerce' ) ) {
		dn_import_woo_settings();
		$n        = dn_import_products();
		/* translators: %d count */
		$report[] = sprintf( __( 'Products imported: %d (existing products were kept).', 'dotnut' ), $n );
	} else {
		$report[] = __( 'WooCommerce is not active — products were skipped.', 'dotnut' );
	}

	dn_import_menus();
	$report[] = __( 'Menus created and assigned.', 'dotnut' );

	if ( function_exists( 'dn_elementor_defaults' ) ) {
		dn_elementor_defaults();
	}
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'dn_imported', time() );
	flush_rewrite_rules( false );
	return $report;
}
