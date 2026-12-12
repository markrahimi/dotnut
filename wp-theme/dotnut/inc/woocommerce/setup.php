<?php
/**
 * WooCommerce: product data helpers and the theme's product cards.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/* Theme owns the wrappers, breadcrumbs and sidebar. */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Products in a category (slug, includes children), in menu order.
 *
 * @param string $cat   Category slug ('' = all).
 * @param int    $limit Max.
 * @return WC_Product[]
 */
function dn_get_products( $cat = '', $limit = 24 ) {
	$args = array(
		'status'  => 'publish',
		'limit'   => $limit > 0 ? $limit : -1,
		'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'visibility' => 'catalog',
	);
	if ( $cat ) {
		$args['category'] = array( $cat );
	}
	return wc_get_products( $args );
}

/**
 * Product by slug.
 *
 * @param string $slug Slug.
 * @return WC_Product|null
 */
function dn_product_by_slug( $slug ) {
	$post = get_page_by_path( (string) $slug, OBJECT, 'product' );
	return $post ? wc_get_product( $post ) : null;
}

/**
 * Child categories (of $parent) used by these products: slug => name, in term order.
 *
 * @param string       $parent   Parent slug.
 * @param WC_Product[] $products Products.
 */
function dn_subcats_of( $parent, $products ) {
	$parent_term = $parent ? get_term_by( 'slug', $parent, 'product_cat' ) : null;
	$args        = array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'orderby' => 'term_order' );
	$args['parent'] = $parent_term ? $parent_term->term_id : 0;
	$terms = get_terms( $args );
	$out   = array();
	if ( is_wp_error( $terms ) ) {
		return $out;
	}
	$ids = array();
	foreach ( $products as $p ) {
		$ids = array_merge( $ids, $p->get_category_ids() );
	}
	usort( $terms, fn( $a, $b ) => (int) get_term_meta( $a->term_id, 'order', true ) <=> (int) get_term_meta( $b->term_id, 'order', true ) );
	foreach ( $terms as $t ) {
		if ( in_array( $t->term_id, $ids, true ) ) {
			$out[ $t->slug ] = $t->name;
		}
	}
	return $out;
}

/**
 * Dot Nut product data (with sensible fallbacks).
 *
 * @param WC_Product $p Product.
 */
function dn_pdata( $p ) {
	$id   = $p->get_id();
	static $cache = array();
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$m    = fn( $k ) => (string) $p->get_meta( '_dn_' . $k );
	$list = fn( $k ) => dn_lines( str_replace( ',', "\n", $m( $k ) ) );
	$tint = array_filter( array_map( 'trim', explode( ',', $m( 'tint' ) ) ) );
	$type = 'retail';
	foreach ( $p->get_category_ids() as $cid ) {
		$t = get_term( $cid, 'product_cat' );
		while ( $t && ! is_wp_error( $t ) ) {
			if ( in_array( $t->slug, array( 'wholesale', 'retail' ), true ) ) {
				$type = $t->slug;
				break 2;
			}
			$t = $t->parent ? get_term( $t->parent, 'product_cat' ) : null;
		}
	}
	$cat_name = '';
	$cat_slug = '';
	foreach ( $p->get_category_ids() as $cid ) {
		$t = get_term( $cid, 'product_cat' );
		if ( $t && ! is_wp_error( $t ) && $t->parent ) {
			$cat_name = $t->name;
			$cat_slug = $t->slug;
			break;
		}
	}
	$specs = array();
	foreach ( dn_lines( $m( 'specs' ) ) as $row ) {
		$parts   = array_map( 'trim', explode( '|', $row, 2 ) );
		$specs[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}
	$cache[ $id ] = array(
		'title'       => $m( 'title' ) ? $m( 'title' ) : $p->get_name(),
		'variant'     => $m( 'variant' ),
		'size'        => $m( 'size' ),
		'home'        => $m( 'home' ),
		'home_tint'   => $m( 'home_tint' ),
		'chips'       => $list( 'chips' ),
		'badges'      => dn_lines( $m( 'badges' ) ),
		'uses'        => dn_lines( $m( 'uses' ) ),
		'tint'        => count( $tint ) >= 2 ? $tint : array( '#f4f1e6', '#e9e2cc' ),
		'accent'      => $m( 'accent' ) ? $m( 'accent' ) : 'green',
		'roast'       => 'yes' === $m( 'roast' ),
		'group'       => $m( 'group' ),
		'specs'       => $specs,
		'ingredients' => $m( 'ingredients' ),
		'allergens'   => $m( 'allergens' ),
		'type'        => $type,
		'cat'         => $m( 'label' ) ? $m( 'label' ) : $cat_name,
		'cat_slug'    => $cat_slug,
		'small'       => 'yes' === $m( 'small' ),
	);
	return $cache[ $id ];
}

/**
 * Card background gradient.
 *
 * @param WC_Product $p Product.
 */
function dn_product_tint( $p ) {
	$t = dn_pdata( $p )['tint'];
	return 'radial-gradient(75% 75% at 50% 45%, ' . sanitize_hex_color( $t[0] ) . ', ' . sanitize_hex_color( $t[1] ) . ')';
}

/**
 * Main (cut-out) product image.
 *
 * @param WC_Product $p     Product.
 * @param string     $size  Size.
 * @param array      $attrs Attributes.
 */
function dn_product_image( $p, $size = 'woocommerce_single', $attrs = array() ) {
	$id = $p->get_image_id();
	if ( $id ) {
		return wp_get_attachment_image( $id, $size, false, $attrs + array( 'alt' => $p->get_name(), 'loading' => 'lazy', 'decoding' => 'async' ) );
	}
	return wc_placeholder_img( $size, $attrs );
}

/**
 * Lifestyle photo (first gallery image) used on home cards.
 *
 * @param WC_Product $p Product.
 */
function dn_product_shot_id( $p ) {
	$g = $p->get_gallery_image_ids();
	return $g ? (int) $g[0] : (int) $p->get_image_id();
}

/**
 * Price label for cards.
 *
 * @param WC_Product $p Product.
 */
function dn_card_price( $p ) {
	if ( dn_quote_mode() || '' === $p->get_price() ) {
		return esc_html( dn_opt( 'price_label' ) );
	}
	return $p->get_price_html();
}

/**
 * "Add to order" button (AJAX).
 *
 * @param WC_Product $p     Product.
 * @param string     $class Classes.
 * @param string     $label Label override.
 */
function dn_add_button( $p, $class = 'btn btn--primary btn--sm', $label = '' ) {
	if ( ! $p->is_purchasable() || ! $p->is_in_stock() ) {
		echo '<a class="' . esc_attr( $class ) . '" href="' . esc_attr( dn_tel( dn_opt( 'phone_au' ) ) ) . '">' . esc_html( dn_opt( 'call_label' ) ) . '</a>';
		return;
	}
	printf(
		'<button class="%s" type="button" data-add="%d" data-title="%s">%s</button>',
		esc_attr( $class ),
		(int) $p->get_id(),
		esc_attr( $p->get_name() ),
		esc_html( $label ? $label : dn_opt( 'add_label' ) )
	);
}

/**
 * Wishlist heart.
 *
 * @param WC_Product $p     Product.
 * @param string     $class Class.
 */
function dn_wish_button( $p, $class = 'wish' ) {
	printf(
		'<button class="%s" type="button" data-wish="%d" aria-pressed="false" aria-label="%s">%s</button>',
		esc_attr( $class ),
		(int) $p->get_id(),
		/* translators: %s product */
		esc_attr( sprintf( __( 'Save %s', 'dotnut' ), $p->get_name() ) ),
		dn_icon( 'heart' ) // phpcs:ignore
	);
}

/**
 * Chips markup.
 *
 * @param string[] $chips Chips.
 */
function dn_chips( $chips ) {
	$out = '';
	foreach ( $chips as $c ) {
		$out .= '<span class="chip">' . esc_html( $c ) . '</span>';
	}
	return $out;
}

/**
 * Product card in one of the theme's styles.
 *
 * @param WC_Product $p       Product.
 * @param string     $variant home | shop | bulk | mini.
 * @param array      $opts    Options.
 */
function dn_product_card( $p, $variant = 'shop', $opts = array() ) {
	$d    = dn_pdata( $p );
	$url  = $p->get_permalink();
	$name = $p->get_name();
	$cat  = '';
	if ( ! empty( $opts['cats'] ) ) {
		foreach ( $p->get_category_ids() as $cid ) {
			$t = get_term( $cid, 'product_cat' );
			if ( $t && isset( $opts['cats'][ $t->slug ] ) ) {
				$cat = $t->slug;
				break;
			}
		}
	}
	$order = isset( $opts['order'] ) ? (int) $opts['order'] : 0;

	if ( 'home' === $variant ) {
		$tint = $d['home_tint'] ? $d['home_tint'] : $d['tint'][0];
		?>
		<li class="product" style="--tint:<?php echo esc_attr( $tint ); ?>">
			<a href="<?php echo esc_url( $url ); ?>" class="product-link">
				<div class="product-media"><?php echo wp_get_attachment_image( dn_product_shot_id( $p ), 'dn-card', false, array( 'alt' => $name, 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></div>
				<div class="product-info">
					<div class="product-chips"><?php echo dn_chips( $d['chips'] ); // phpcs:ignore ?></div>
					<h3 class="product-name"><?php echo esc_html( $d['title'] ); ?></h3>
					<p class="product-desc"><?php echo esc_html( $d['home'] ? $d['home'] : wp_strip_all_tags( $p->get_short_description() ) ); ?></p>
				</div>
				<span class="product-go" aria-hidden="true"><?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></span>
			</a>
		</li>
		<?php
		return;
	}

	if ( 'bulk' === $variant ) {
		$quote = isset( $opts['quote_url'] ) ? dn_link( $opts['quote_url'] ) : '#enquiry';
		$net    = '';
		$origin = '';
		foreach ( $d['specs'] as $sp ) {
			if ( 'Net weight' === $sp[0] ) {
				$net = preg_replace( '/\s*\(.*\)$/', '', $sp[1] );
			} elseif ( 'Origin' === $sp[0] ) {
				$origin = $sp[1];
			}
		}
		$label = $name;
		?>
		<li class="bulk-card" data-cat="<?php echo esc_attr( $cat ); ?>" data-order="<?php echo (int) $order; ?>" data-name="<?php echo esc_attr( $name ); ?>" style="--tint:<?php echo esc_attr( dn_product_tint( $p ) ); ?>">
			<a class="bulk-media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo dn_product_image( $p, 'woocommerce_single', $d['small'] ? array( 'class' => 'is-small' ) : array() ); // phpcs:ignore ?></a>
			<div class="bulk-body">
				<div class="product-chips"><?php echo dn_chips( $d['chips'] ); // phpcs:ignore ?></div>
				<h3 class="bulk-name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $d['title'] ); ?></a></h3>
				<p class="bulk-desc"><?php echo esc_html( wp_strip_all_tags( $p->get_short_description() ) ); ?></p>
				<dl class="bulk-specs">
					<?php if ( $net ) : ?><div><dt><?php esc_html_e( 'Net weight', 'dotnut' ); ?></dt><dd><?php echo esc_html( $net ); ?></dd></div><?php endif; ?>
					<?php if ( $origin ) : ?><div><dt><?php esc_html_e( 'Origin', 'dotnut' ); ?></dt><dd><?php echo esc_html( $origin ); ?></dd></div><?php endif; ?>
				</dl>
				<?php if ( $d['roast'] ) : ?>
				<div class="roast" role="radiogroup" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Pistachio type for %s', 'dotnut' ), $name ) ); ?>">
					<span class="roast-label"><?php esc_html_e( 'Pistachio', 'dotnut' ); ?></span>
					<label><input type="radio" name="roast-<?php echo (int) $p->get_id(); ?>" value="Roasted" checked><span><?php esc_html_e( 'Roasted', 'dotnut' ); ?></span></label>
					<label><input type="radio" name="roast-<?php echo (int) $p->get_id(); ?>" value="Raw"><span><?php esc_html_e( 'Raw', 'dotnut' ); ?></span></label>
				</div>
				<?php endif; ?>
				<div class="bulk-actions">
					<a href="<?php echo esc_url( $url ); ?>" class="btn btn--outline btn--sm"><?php esc_html_e( 'Details', 'dotnut' ); ?></a>
					<a href="<?php echo esc_url( $quote ); ?>" class="btn btn--primary btn--sm" data-quote="<?php echo esc_attr( $p->get_slug() ); ?>" data-quote-label="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Request a quote', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
				</div>
			</div>
		</li>
		<?php
		return;
	}

	if ( 'mini' === $variant ) {
		?>
		<article class="pcard" data-product="<?php echo (int) $p->get_id(); ?>">
			<a class="pcard-media" href="<?php echo esc_url( $url ); ?>" style="--tint:<?php echo esc_attr( dn_product_tint( $p ) ); ?>"><?php echo dn_product_image( $p, 'woocommerce_thumbnail' ); // phpcs:ignore ?></a>
			<?php dn_wish_button( $p, 'pcard-wish' ); ?>
			<div class="pcard-body">
				<p class="pcard-cat"><?php echo esc_html( $d['cat'] ); ?></p>
				<h3 class="pcard-name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $d['title'] ); ?></a></h3>
				<p class="pcard-var"><?php echo esc_html( $d['variant'] ? $d['variant'] : ( $d['size'] ? $d['size'] : wp_strip_all_tags( $p->get_short_description() ) ) ); ?></p>
				<div class="pcard-foot"><span class="pcard-price"><?php echo wp_kses_post( dn_card_price( $p ) ); ?></span>
				<?php if ( $p->is_purchasable() && $p->is_in_stock() ) : ?>
				<button class="pcard-add" type="button" data-add="<?php echo (int) $p->get_id(); ?>" data-title="<?php echo esc_attr( $name ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Add %s to order', 'dotnut' ), $name ) ); ?>"><?php echo dn_icon( 'plus' ); // phpcs:ignore ?></button>
				<?php endif; ?>
				</div>
			</div>
		</article>
		<?php
		return;
	}

	// Retail shop card.
	$stock = $p->is_in_stock() ? __( 'In stock', 'dotnut' ) : __( 'Out of stock', 'dotnut' );
	?>
	<li class="shop-card" data-cat="<?php echo esc_attr( $cat ); ?>" data-order="<?php echo (int) $order; ?>" data-name="<?php echo esc_attr( $name ); ?>" style="--tint:<?php echo esc_attr( dn_product_tint( $p ) ); ?>">
		<div class="shop-media">
			<a class="shop-media-link" href="<?php echo esc_url( $url ); ?>" aria-hidden="true" tabindex="-1"><?php echo dn_product_image( $p ); // phpcs:ignore ?></a>
			<?php dn_wish_button( $p ); ?>
		</div>
		<div class="shop-body">
			<div class="product-chips"><?php echo dn_chips( $d['chips'] ); // phpcs:ignore ?></div>
			<h3 class="shop-name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a></h3>
			<p class="shop-desc"><?php echo esc_html( wp_strip_all_tags( $p->get_short_description() ) ); ?></p>
			<div class="shop-meta">
				<span class="shop-price" data-price><?php echo wp_kses_post( dn_card_price( $p ) ); ?></span>
				<span class="shop-stock<?php echo $p->is_in_stock() ? '' : ' is-out'; ?>"><?php echo esc_html( $stock ); ?></span>
			</div>
			<div class="shop-buy">
				<?php if ( $p->is_purchasable() && $p->is_in_stock() ) : ?>
				<div class="qty" data-qty>
					<button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Less', 'dotnut' ); ?>">−</button>
					<input type="number" value="1" min="1" max="99" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Quantity of %s', 'dotnut' ), $name ) ); ?>">
					<button type="button" data-step="1" aria-label="<?php esc_attr_e( 'More', 'dotnut' ); ?>">+</button>
				</div>
				<?php endif; ?>
				<?php dn_add_button( $p ); ?>
			</div>
		</div>
	</li>
	<?php
}

/**
 * Lifestyle image for the product gallery (third slide).
 *
 * @param WC_Product $p Product.
 */
function dn_product_lifestyle( $p ) {
	$d = dn_pdata( $p );
	if ( 'paste' === $d['group'] ) {
		return array( 'images/story/05-paste.webp', __( 'Sketch: pistachio paste being made', 'dotnut' ) );
	}
	if ( false !== stripos( $d['cat'], 'fig' ) || false !== stripos( $d['cat'], 'fruit' ) ) {
		return array( 'images/story/04-shipment.webp', __( 'Sketch: a Dot Nut shipment on its way', 'dotnut' ) );
	}
	if ( 'retail' === $d['type'] ) {
		return array( 'images/about/market-tasting.webp', __( 'Customers tasting Dot Nut spreads at the market', 'dotnut' ) );
	}
	return array( 'images/story/01-kerman.webp', __( 'Sketch of the pistachio orchards of Kerman', 'dotnut' ) );
}

/**
 * Related products: upsells first, then same type.
 *
 * @param WC_Product $p   Product.
 * @param int        $max Max.
 * @return WC_Product[]
 */
function dn_related_products( $p, $max = 4 ) {
	// Hand-picked first (Linked products → Upsells / Cross-sells), then the
	// same range (retail / wholesale) in menu order, then anything else.
	$ids  = array_merge( $p->get_upsell_ids(), $p->get_cross_sell_ids() );
	$type = dn_pdata( $p )['type'];
	foreach ( array( $type, '' ) as $cat ) {
		if ( count( array_unique( $ids ) ) > $max ) {
			break;
		}
		foreach ( dn_get_products( $cat, -1 ) as $x ) {
			$ids[] = $x->get_id();
		}
	}
	$ids = array_values( array_unique( array_filter( array_map( 'intval', $ids ), fn( $i ) => $i !== $p->get_id() ) ) );
	$out = array();
	foreach ( $ids as $id ) {
		$rp = wc_get_product( $id );
		if ( $rp && 'publish' === $rp->get_status() && $rp->is_visible() ) {
			$out[] = $rp;
		}
		if ( count( $out ) >= $max ) {
			break;
		}
	}
	return $out;
}

/**
 * Products sharing a pack-size group.
 *
 * @param string $group Group key.
 * @return WC_Product[]
 */
function dn_group_products( $group ) {
	if ( ! $group ) {
		return array();
	}
	return wc_get_products(
		array(
			'status'     => 'publish',
			'limit'      => 12,
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
			'meta_key'   => '_dn_group', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => $group, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Checkout progress steps.
 *
 * @param int $current 1 cart, 2 details, 3 confirmation.
 */
function dn_checkout_steps( $current ) {
	$steps = array(
		1 => array( __( 'Cart', 'dotnut' ), wc_get_cart_url() ),
		2 => array( __( 'Details', 'dotnut' ), wc_get_checkout_url() ),
		3 => array( __( 'Confirmation', 'dotnut' ), '' ),
	);
	echo '<ol class="co-steps" aria-label="' . esc_attr__( 'Checkout progress', 'dotnut' ) . '">';
	foreach ( $steps as $n => $s ) {
		$inner = '<span class="co-step-n">' . $n . '</span><span>' . esc_html( $s[0] ) . '</span>';
		if ( $n < $current ) {
			echo '<li class="is-done"><a href="' . esc_url( $s[1] ) . '">' . $inner . '</a></li>'; // phpcs:ignore
		} elseif ( $n === $current ) {
			echo '<li class="is-current" aria-current="step">' . $inner . '</li>'; // phpcs:ignore
		} else {
			echo '<li>' . $inner . '</li>'; // phpcs:ignore
		}
	}
	echo '</ol>';
}

/**
 * Page head used by shop screens.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $a       Title.
 * @param string $b       Accent.
 * @param int    $step    Checkout step (0 = none).
 */
function dn_shop_head( $eyebrow, $a, $b = '', $step = 0 ) {
	echo '<section class="container sp-head"><div>';
	if ( $eyebrow ) {
		echo '<p class="eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h1 class="sp-title">' . esc_html( $a ) . ( $b ? '<span>' . esc_html( $b ) . '</span>' : '' ) . '</h1></div>';
	if ( $step ) {
		dn_checkout_steps( $step );
	}
	echo '</section>';
}
