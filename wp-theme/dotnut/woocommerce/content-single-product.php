<?php
/**
 * Single product — Dot Nut layout.
 *
 * @package DotNut
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore
	return;
}

$p        = $product;
$d        = dn_pdata( $p );
$shop_url = dn_page_url( 'wholesale' === $d['type'] ? 'wholesale' : 'retail' );
$life     = dn_product_lifestyle( $p );
$gallery  = array();
if ( $p->get_image_id() ) {
	$gallery[] = array( 'id' => $p->get_image_id(), 'fit' => 'contain', 'alt' => $p->get_name() );
}
foreach ( array_slice( $p->get_gallery_image_ids(), 1 ) as $gid ) {
	$gallery[] = array( 'id' => $gid, 'fit' => 'cover', 'alt' => get_post_meta( $gid, '_wp_attachment_image_alt', true ) );
}
$gallery[] = array( 'src' => $life[0], 'fit' => 'cover', 'alt' => $life[1] );
$group     = dn_group_products( $d['group'] );
$purchasable = $p->is_purchasable() && $p->is_in_stock();
$review_count = $p->get_review_count();
$avg          = (float) $p->get_average_rating();
$stars = function ( $n ) {
	$s = '';
	for ( $i = 1; $i <= 5; $i++ ) {
		$s .= '<i class="' . ( $i <= round( $n ) ? 'on' : '' ) . '">★</i>';
	}
	/* translators: %s rating */
	return '<span class="stars" aria-label="' . esc_attr( sprintf( __( '%s out of 5', 'dotnut' ), number_format( $n, 1 ) ) ) . '">' . $s . '</span>';
};
?>
<article id="product-<?php the_ID(); ?>" <?php wc_product_class( 'container pd product pd--' . sanitize_html_class( $d['accent'] ), $p ); ?> data-product="<?php echo (int) $p->get_id(); ?>">
	<div class="pd-gallery woocommerce-product-gallery">
		<div class="pd-stage" id="pdStage" style="--tint:<?php echo esc_attr( dn_product_tint( $p ) ); ?>">
			<div class="pd-stage-bg" aria-hidden="true"></div>
			<div class="pd-slides" id="pdSlides">
				<?php foreach ( $gallery as $i => $g ) : ?>
				<figure class="pd-slide pd-slide--<?php echo esc_attr( $g['fit'] ); ?><?php echo $i ? '' : ' is-active'; ?>" data-i="<?php echo (int) $i; ?>">
					<?php
					$attrs = $i ? array( 'loading' => 'lazy' ) : array( 'loading' => 'eager', 'fetchpriority' => 'high' );
					echo isset( $g['id'] ) ? wp_get_attachment_image( $g['id'], 'woocommerce_single', false, $attrs + array( 'alt' => $g['alt'] ) ) : dn_img( $g['src'], $g['alt'], $attrs ); // phpcs:ignore
					?>
				</figure>
				<?php endforeach; ?>
			</div>
			<span class="pd-lens" id="pdLens" aria-hidden="true"></span>
			<div class="pd-flags">
				<span class="pd-flag"><?php echo esc_html( 'wholesale' === $d['type'] ? __( 'Wholesale', 'dotnut' ) : __( 'Retail', 'dotnut' ) ); ?></span>
				<?php if ( $d['size'] ) : ?><span class="pd-flag pd-flag--light"><?php echo esc_html( $d['size'] ); ?></span><?php endif; ?>
			</div>
			<?php dn_wish_button( $p, 'pd-wish' ); ?>
			<?php if ( count( $gallery ) > 1 ) : ?>
			<button class="pd-nav pd-nav--prev" type="button" data-gal="-1" aria-label="<?php esc_attr_e( 'Previous image', 'dotnut' ); ?>"><svg viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
			<button class="pd-nav pd-nav--next" type="button" data-gal="1" aria-label="<?php esc_attr_e( 'Next image', 'dotnut' ); ?>"><svg viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
			<?php endif; ?>
			<span class="pd-hint" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5M11 8v6M8 11h6"/></svg><?php esc_html_e( 'Hover to zoom', 'dotnut' ); ?></span>
		</div>
		<?php if ( count( $gallery ) > 1 ) : ?>
		<div class="pd-thumbs" id="pdThumbs" role="tablist" aria-label="<?php esc_attr_e( 'Product images', 'dotnut' ); ?>">
			<?php foreach ( $gallery as $i => $g ) : ?>
			<button type="button" role="tab" class="pd-thumb pd-thumb--<?php echo esc_attr( $g['fit'] ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" data-thumb="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d n */ __( 'Image %d', 'dotnut' ), $i + 1 ) ); ?>">
				<?php echo isset( $g['id'] ) ? wp_get_attachment_image( $g['id'], 'woocommerce_thumbnail', false, array( 'alt' => '' ) ) : dn_img( $g['src'] ); // phpcs:ignore ?>
			</button>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>

	<div class="pd-summary summary entry-summary">
		<div class="pd-top">
			<?php if ( $d['cat'] ) : ?><a class="pd-cat" href="<?php echo esc_url( $shop_url ); ?>#range"><?php echo esc_html( $d['cat'] ); ?></a><?php endif; ?>
			<?php if ( wc_review_ratings_enabled() ) : ?>
			<a class="pd-rating" href="#reviews" data-open-tab="tReviews"><?php echo $stars( $avg ); // phpcs:ignore ?><span><?php echo $review_count ? esc_html( sprintf( /* translators: %d reviews */ _n( '%d review', '%d reviews', $review_count, 'dotnut' ), $review_count ) ) : esc_html__( 'Be the first to review', 'dotnut' ); ?></span></a>
			<?php endif; ?>
		</div>
		<h1 class="pd-title product_title"><?php echo esc_html( $d['title'] ); ?></h1>
		<?php if ( $d['variant'] ) : ?><p class="pd-variant-label"><?php echo esc_html( $d['variant'] ); ?></p><?php endif; ?>
		<div class="pd-short woocommerce-product-details__short-description"><?php echo wp_kses_post( wp_strip_all_tags( $p->get_short_description() ) ); ?></div>
		<?php if ( $d['badges'] ) : ?><div class="product-chips pd-chips"><?php echo dn_chips( $d['badges'] ); // phpcs:ignore ?></div><?php endif; ?>

		<div class="pd-price price">
			<div>
				<span class="pd-price-label"><?php esc_html_e( 'Price', 'dotnut' ); ?></span>
				<span class="pd-price-value"><?php echo ( dn_quote_mode() || '' === $p->get_price() ) ? esc_html( dn_opt( 'price_short' ) ) : wp_kses_post( $p->get_price_html() ); ?></span>
			</div>
			<?php if ( dn_opt( 'phone_au' ) ) : ?>
			<a class="pd-call" href="<?php echo esc_attr( dn_tel( dn_opt( 'phone_au' ) ) ); ?>"><?php echo dn_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( dn_opt( 'call_label' ) ); ?><small><?php echo esc_html( dn_opt( 'phone_au' ) ); ?></small></span></a>
			<?php endif; ?>
		</div>

		<form class="pd-form cart" id="pdForm" action="<?php echo esc_url( $p->get_permalink() ); ?>" method="post" data-product="<?php echo (int) $p->get_id(); ?>">
			<?php if ( count( $group ) > 1 ) : ?>
			<div class="pd-opt">
				<p class="pd-opt-label"><?php esc_html_e( 'Pack size', 'dotnut' ); ?></p>
				<div class="pd-swatches">
					<?php
					foreach ( $group as $g ) :
						$on = $g->get_id() === $p->get_id();
						$gd = dn_pdata( $g );
						?>
					<a class="pd-size<?php echo $on ? ' is-on' : ''; ?>" href="<?php echo esc_url( $g->get_permalink() ); ?>"<?php echo $on ? ' aria-current="true"' : ''; ?>><?php echo dn_product_image( $g, 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?><span><?php echo esc_html( $gd['variant'] ? $gd['variant'] : $g->get_name() ); ?></span></a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>
			<?php if ( $d['roast'] ) : ?>
			<div class="pd-opt">
				<p class="pd-opt-label"><?php esc_html_e( 'Pistachio type', 'dotnut' ); ?> <span id="pdRoastVal"><?php esc_html_e( 'Roasted', 'dotnut' ); ?></span></p>
				<div class="pd-swatches">
					<label class="pd-swatch"><input type="radio" name="dn_roast" value="Roasted" checked><span><i class="dot dot--roasted"></i><?php esc_html_e( 'Roasted', 'dotnut' ); ?></span></label>
					<label class="pd-swatch"><input type="radio" name="dn_roast" value="Raw"><span><i class="dot dot--raw"></i><?php esc_html_e( 'Raw', 'dotnut' ); ?></span></label>
				</div>
			</div>
			<?php endif; ?>
			<?php if ( $purchasable ) : ?>
			<div class="pd-buy">
				<div class="qty pd-qty" data-qty>
					<button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Less', 'dotnut' ); ?>">–</button>
					<input type="number" name="quantity" value="1" min="1" max="99" aria-label="<?php esc_attr_e( 'Quantity', 'dotnut' ); ?>" id="pdQty">
					<button type="button" data-step="1" aria-label="<?php esc_attr_e( 'More', 'dotnut' ); ?>">+</button>
				</div>
				<button class="btn btn--primary pd-add single_add_to_cart_button" type="submit" name="add-to-cart" value="<?php echo (int) $p->get_id(); ?>" id="pdAdd"><span><?php echo esc_html( dn_opt( 'pd_add_label' ) ); ?></span> <?php echo dn_icon( 'cart-add' ); // phpcs:ignore ?></button>
			</div>
			<?php else : ?>
			<p class="pd-out"><?php echo $p->is_in_stock() ? esc_html__( 'Not available online yet — call or message us to order.', 'dotnut' ) : esc_html__( 'Out of stock right now — ask us when the next batch lands.', 'dotnut' ); ?></p>
			<?php endif; ?>
			<div class="pd-alt">
				<?php if ( 'wholesale' === $d['type'] ) : ?>
				<a class="pd-alt-link" href="<?php echo esc_url( dn_quote_url( $p ) ); ?>"><?php esc_html_e( 'Request a quote', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
				<?php endif; ?>
				<a class="pd-alt-link" href="<?php echo esc_url( 'mailto:' . dn_opt( 'email' ) . '?subject=' . rawurlencode( sprintf( /* translators: %s product */ __( 'Question about %s', 'dotnut' ), $p->get_name() ) ) ); ?>"><?php esc_html_e( 'Ask a question', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
			</div>
		</form>

		<ul class="pd-trust">
			<li><span><?php echo dn_icon( 'pin' ); // phpcs:ignore ?></span><b><?php esc_html_e( 'From Kerman', 'dotnut' ); ?></b><small><?php esc_html_e( 'Product of Iran', 'dotnut' ); ?></small></li>
			<li><span><?php echo dn_icon( 'check' ); // phpcs:ignore ?></span><b><?php esc_html_e( '100% natural', 'dotnut' ); ?></b><small><?php esc_html_e( 'Nothing fake', 'dotnut' ); ?></small></li>
			<li><span><?php echo dn_icon( 'heart-sm' ); // phpcs:ignore ?></span><b><?php esc_html_e( 'Canberra based', 'dotnut' ); ?></b><small><?php esc_html_e( 'Family business', 'dotnut' ); ?></small></li>
		</ul>

		<div class="pd-acc">
			<?php
			$acc = array();
			if ( $d['ingredients'] ) {
				$acc[] = array( __( 'Ingredients', 'dotnut' ), '<p>' . esc_html( $d['ingredients'] ) . '</p>' );
			}
			if ( $d['allergens'] ) {
				$acc[] = array( __( 'Allergens', 'dotnut' ), '<p>' . esc_html( $d['allergens'] ) . '</p>' );
			}
			$acc[] = array( __( 'Storage', 'dotnut' ), '<p>' . esc_html__( 'Store in a cool, dry place away from direct sunlight. Reseal after opening.', 'dotnut' ) . '</p>' );
			$acc[] = array(
				__( 'Delivery & payment', 'dotnut' ),
				'<p>' . esc_html( dn_quote_mode() ? __( 'Order online and we’ll email you a confirmed price and delivery cost. No payment is taken until you approve it.', 'dotnut' ) : __( 'Secure card payment at checkout. Delivery options and costs are shown before you pay.', 'dotnut' ) ) . ' <a href="' . esc_url( dn_page_url( 'legal' ) ) . '#shipping">' . esc_html__( 'Shipping & returns', 'dotnut' ) . '</a></p>',
			);
			foreach ( $acc as $i => $a ) {
				echo '<details' . ( $i ? '' : ' open' ) . '><summary>' . esc_html( $a[0] ) . '</summary><div>' . $a[1] . '</div></details>'; // phpcs:ignore
			}
			?>
		</div>
		<dl class="pd-meta product_meta">
			<?php if ( $p->get_sku() ) : ?><div><dt><?php esc_html_e( 'SKU', 'dotnut' ); ?></dt><dd><?php echo esc_html( $p->get_sku() ); ?></dd></div><?php endif; ?>
			<?php if ( $d['cat'] ) : ?><div><dt><?php esc_html_e( 'Category', 'dotnut' ); ?></dt><dd><a href="<?php echo esc_url( $shop_url ); ?>#range"><?php echo esc_html( $d['cat'] ); ?></a></dd></div><?php endif; ?>
			<?php
			foreach ( $d['specs'] as $dn_sp ) {
				if ( 'Origin' === $dn_sp[0] ) {
					echo '<div><dt>' . esc_html__( 'Origin', 'dotnut' ) . '</dt><dd>' . esc_html( $dn_sp[1] ) . '</dd></div>';
					break;
				}
			}
			?>
		</dl>
	</div>
</article>

<?php if ( $d['uses'] ) : ?>
<section class="container pd-uses-wrap">
	<div class="pd-uses reveal">
		<p class="pd-uses-title"><?php esc_html_e( 'Made for', 'dotnut' ); ?></p>
		<?php
		$use_icons = array( '<path d="M4 14h16l-1.5 6h-13L4 14Z"/><path d="M8 14c0-3 1.8-5 4-5s4 2 4 5"/>', '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>', '<path d="M5 20h14M7 16l2-9h6l2 9"/><path d="M10 7V4h4v3"/>', '<path d="M12 21c-4-3-7-6-7-10a7 7 0 0 1 14 0c0 4-3 7-7 10Z"/>' );
		foreach ( $d['uses'] as $i => $u ) {
			echo '<span class="pd-use"><svg viewBox="0 0 24 24" aria-hidden="true">' . $use_icons[ $i % 4 ] . '</svg>' . esc_html( $u ) . '</span>'; // phpcs:ignore
		}
		?>
	</div>
</section>
<?php endif; ?>

<section class="container pd-tabs-wrap woocommerce-tabs">
	<div class="pd-tabs reveal" data-tabs>
		<div class="pd-tablist" role="tablist" aria-label="<?php esc_attr_e( 'Product information', 'dotnut' ); ?>">
			<button role="tab" aria-selected="true" aria-controls="tabDesc" id="tDesc" type="button"><?php esc_html_e( 'Description', 'dotnut' ); ?></button>
			<button role="tab" aria-selected="false" aria-controls="tabSpecs" id="tSpecs" type="button" tabindex="-1"><?php esc_html_e( 'Details', 'dotnut' ); ?></button>
			<?php if ( comments_open() ) : ?>
			<button role="tab" aria-selected="false" aria-controls="tabReviews" id="tReviews" type="button" tabindex="-1"><?php esc_html_e( 'Reviews', 'dotnut' ); ?> <span class="pd-tabcount"><?php echo (int) $review_count; ?></span></button>
			<?php endif; ?>
			<span class="pd-tab-ink" aria-hidden="true"></span>
		</div>
		<div class="pd-panel" role="tabpanel" id="tabDesc" aria-labelledby="tDesc">
			<div class="pd-desc">
				<div><?php the_content(); ?></div>
				<?php $shot = dn_product_shot_id( $p ); ?>
				<?php if ( $shot && $shot !== (int) $p->get_image_id() ) : ?>
				<figure class="pd-desc-fig" style="--tint:<?php echo esc_attr( dn_product_tint( $p ) ); ?>"><?php echo wp_get_attachment_image( $shot, 'dn-card', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?></figure>
				<?php endif; ?>
			</div>
		</div>
		<div class="pd-panel" role="tabpanel" id="tabSpecs" aria-labelledby="tSpecs" hidden>
			<table class="pd-specs shop_attributes"><tbody>
				<?php foreach ( $d['specs'] as $sp ) : ?>
				<tr><th scope="row"><?php echo esc_html( $sp[0] ); ?></th><td><?php echo esc_html( $sp[1] ); ?></td></tr>
				<?php endforeach; ?>
				<?php if ( $d['ingredients'] ) : ?><tr><th scope="row"><?php esc_html_e( 'Ingredients', 'dotnut' ); ?></th><td><?php echo esc_html( $d['ingredients'] ); ?></td></tr><?php endif; ?>
			</tbody></table>
		</div>
		<?php if ( comments_open() ) : ?>
		<div class="pd-panel" role="tabpanel" id="tabReviews" aria-labelledby="tReviews" hidden>
			<?php comments_template(); ?>
		</div>
		<?php endif; ?>
	</div>
</section>

<section class="container">
	<div class="pd-story reveal">
		<?php echo dn_img( 'images/story/01-kerman.webp', __( 'Sketch of the pistachio orchards of Kerman', 'dotnut' ) ); // phpcs:ignore ?>
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Why Dot Nut', 'dotnut' ); ?></p>
			<h2 class="grunge-title"><?php esc_html_e( 'Picked by someone', 'dotnut' ); ?><br><span><?php esc_html_e( 'from Kerman.', 'dotnut' ); ?></span></h2>
			<p><?php esc_html_e( 'Our founder grew up among the pistachio orchards of Kerman, so he knows exactly what a great pistachio looks, smells and tastes like. Every product we bring to Australia passes that test.', 'dotnut' ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( dn_page_url( 'about' ) ); ?>"><?php esc_html_e( 'Read our story', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
	</div>
</section>

<?php $related = dn_related_products( $p, 4 ); ?>
<?php if ( $related ) : ?>
<section class="container related products">
	<div class="pd-sec-head reveal"><p class="eyebrow"><?php esc_html_e( 'You might also like', 'dotnut' ); ?></p><h2 class="grunge-title"><?php esc_html_e( 'Goes well', 'dotnut' ); ?><br><span><?php esc_html_e( 'with this.', 'dotnut' ); ?></span></h2></div>
	<div class="pcards" data-stagger><?php foreach ( $related as $rp ) { dn_product_card( $rp, 'mini' ); } ?></div>
</section>
<?php endif; ?>

<?php
$recent = array_filter( array_map( 'wc_get_product', isset( $GLOBALS['dn_recent'] ) ? $GLOBALS['dn_recent'] : array() ) );
if ( $recent ) :
	?>
<section class="container">
	<div class="pd-sec-head pd-sec-head--sm"><p class="eyebrow"><?php esc_html_e( 'Recently viewed', 'dotnut' ); ?></p></div>
	<div class="pcards pcards--mini"><?php foreach ( $recent as $rp ) { dn_product_card( $rp, 'mini' ); } ?></div>
</section>
<?php endif; ?>

<?php if ( $purchasable ) : ?>
<div class="pd-sticky" id="pdSticky" aria-hidden="true">
	<div class="container pd-sticky-in">
		<?php echo dn_product_image( $p, 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?>
		<div class="pd-sticky-txt"><b><?php echo esc_html( $d['title'] ); ?></b><small id="pdStickyVar" data-base="<?php echo esc_attr( $d['variant'] ? $d['variant'] : $d['size'] ); ?>"><?php echo esc_html( $d['variant'] ? $d['variant'] : $d['size'] ); ?></small></div>
		<span class="pd-sticky-price"><?php echo wp_kses_post( dn_card_price( $p ) ); ?></span>
		<button class="btn btn--primary btn--sm" type="button" id="pdStickyAdd" tabindex="-1"><?php echo esc_html( dn_opt( 'pd_add_label' ) ); ?></button>
	</div>
</div>
<?php endif; ?>

<?php
echo '<section class="ribbon-band">' . dn_ribbons() . '</section>'; // phpcs:ignore
do_action( 'woocommerce_after_single_product' );
