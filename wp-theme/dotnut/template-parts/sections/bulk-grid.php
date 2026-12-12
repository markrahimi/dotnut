<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
if ( ! function_exists( 'dn_product_card' ) ) {
	return;
}
$products = dn_get_products( $s['category'], (int) $s['limit'] );
$subcats  = $s['filters'] ? dn_subcats_of( $s['category'], $products ) : array();
?>
<section class="shop" id="<?php echo esc_attr( $s['anchor'] ? $s['anchor'] : 'range' ); ?>" aria-labelledby="bulkTitle">
	<div class="container">
		<div class="shop-head reveal">
			<div>
				<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
				<h2 class="grunge-title" id="bulkTitle"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			</div>
			<?php if ( count( $subcats ) > 1 ) : ?>
			<div class="filter" role="tablist" aria-label="<?php esc_attr_e( 'Filter products', 'dotnut' ); ?>" data-filter>
				<span class="filter-indicator" aria-hidden="true"></span>
				<button type="button" role="tab" aria-selected="true" data-filter-value="all"><?php echo esc_html( sprintf( /* translators: %d count */ __( 'All (%d)', 'dotnut' ), count( $products ) ) ); ?></button>
				<?php foreach ( $subcats as $slug => $name ) : ?>
				<button type="button" role="tab" aria-selected="false" data-filter-value="<?php echo esc_attr( $slug ); ?>" tabindex="-1"><?php echo esc_html( $name ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
		<ul class="bulk-grid" data-grid>
			<?php
			foreach ( $products as $i => $p ) {
				dn_product_card( $p, 'bulk', array( 'order' => $i, 'cats' => $subcats, 'quote_url' => $s['quote_url'] ) );
			}
			?>
			<?php if ( $s['custom'] ) : ?>
			<li class="bulk-custom" data-cat="always">
				<span class="bc-blob bc-blob--1" aria-hidden="true"></span>
				<span class="bc-blob bc-blob--2" aria-hidden="true"></span>
				<img class="bc-logo" src="<?php echo esc_url( dn_asset( 'images/logo-mark.svg' ) ); ?>" alt="" width="160" height="44" loading="lazy">
				<h3 class="bc-title"><?php echo esc_html( $s['c_title'] ); ?><span><?php echo esc_html( $s['c_title2'] ); ?></span></h3>
				<p class="bc-text"><?php echo esc_html( $s['c_text'] ); ?></p>
				<?php echo dn_btn( $s['c_btn'], $s['c_url'], 'btn--light' ); // phpcs:ignore ?>
			</li>
			<?php endif; ?>
		</ul>
	</div>
</section>
