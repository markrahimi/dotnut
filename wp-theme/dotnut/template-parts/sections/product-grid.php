<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
if ( ! function_exists( 'dn_product_card' ) ) {
	return;
}
$products = dn_get_products( $s['category'], (int) $s['limit'] );
$subcats  = $s['filters'] ? dn_subcats_of( $s['category'], $products ) : array();
$count    = count( $products );
?>
<section class="shop" id="<?php echo esc_attr( $s['anchor'] ? $s['anchor'] : 'range' ); ?>" <?php echo $s['title'] ? 'aria-labelledby="rangeTitle"' : 'aria-label="' . esc_attr__( 'Products', 'dotnut' ) . '"'; ?>>
	<div class="container">
		<div class="shop-head reveal">
			<?php if ( $s['title'] || $s['eyebrow'] ) : ?>
			<div>
				<?php if ( $s['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
				<?php if ( $s['title'] ) : ?><h2 class="grunge-title" id="rangeTitle"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2><?php endif; ?>
			</div>
			<?php endif; ?>
			<?php if ( count( $subcats ) > 1 ) : ?>
			<div class="filter" role="tablist" aria-label="<?php esc_attr_e( 'Filter products', 'dotnut' ); ?>" data-filter>
				<span class="filter-indicator" aria-hidden="true"></span>
				<button type="button" role="tab" aria-selected="true" data-filter-value="all"><?php echo esc_html( sprintf( /* translators: %d count */ __( 'All (%d)', 'dotnut' ), $count ) ); ?></button>
				<?php foreach ( $subcats as $slug => $name ) : ?>
				<button type="button" role="tab" aria-selected="false" data-filter-value="<?php echo esc_attr( $slug ); ?>" tabindex="-1"><?php echo esc_html( $name ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php if ( $s['sort'] ) : ?>
		<div class="shop-bar">
			<p class="shop-count" data-count><?php echo esc_html( sprintf( /* translators: %d count */ _n( 'Showing %d product', 'Showing %d products', $count, 'dotnut' ), $count ) ); ?></p>
			<label class="shop-sort"><?php esc_html_e( 'Sort by:', 'dotnut' ); ?>
				<select data-sort>
					<option value="featured"><?php esc_html_e( 'Featured', 'dotnut' ); ?></option>
					<option value="az"><?php esc_html_e( 'Name: A–Z', 'dotnut' ); ?></option>
					<option value="za"><?php esc_html_e( 'Name: Z–A', 'dotnut' ); ?></option>
				</select>
			</label>
		</div>
		<?php endif; ?>
		<ul class="shop-grid" data-grid>
			<?php
			foreach ( $products as $i => $p ) {
				dn_product_card( $p, 'shop', array( 'order' => $i, 'cats' => $subcats ) );
			}
			?>
		</ul>
	</div>
</section>
