<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
if ( ! function_exists( 'dn_product_card' ) ) {
	return;
}
$tabs = array(
	array( 'id' => 'Wholesale', 'label' => $s['tab1'], 'sm' => $s['tab1_sm'], 'cat' => $s['cat1'] ),
	array( 'id' => 'Retail', 'label' => $s['tab2'], 'sm' => $s['tab2_sm'], 'cat' => $s['cat2'] ),
);
$tabs = array_values( array_filter( $tabs, fn( $t ) => '' !== $t['label'] ) );
?>
<section class="products" id="products" aria-labelledby="productsTitle">
	<div class="container">
		<div class="products-head reveal">
			<div>
				<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
				<h2 class="products-title" id="productsTitle"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			</div>
			<?php if ( count( $tabs ) > 1 ) : ?>
			<div class="products-switch" role="tablist" aria-label="<?php esc_attr_e( 'Product range', 'dotnut' ); ?>">
				<span class="ps-indicator" aria-hidden="true"></span>
				<?php foreach ( $tabs as $i => $t ) : ?>
				<button type="button" role="tab" class="ps-tab" id="tab<?php echo esc_attr( $t['id'] ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" aria-controls="panel<?php echo esc_attr( $t['id'] ); ?>"<?php echo $i ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $t['label'] ); ?> <small><?php echo esc_html( $t['sm'] ); ?></small></button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php foreach ( $tabs as $i => $t ) : ?>
		<div class="products-panel<?php echo $i ? '' : ' is-active'; ?>" id="panel<?php echo esc_attr( $t['id'] ); ?>" role="tabpanel" aria-labelledby="tab<?php echo esc_attr( $t['id'] ); ?>"<?php echo $i ? ' hidden' : ''; ?>>
			<ul class="products-grid">
				<?php
				foreach ( dn_get_products( $t['cat'], (int) $s['limit'] ) as $p ) {
					dn_product_card( $p, 'home' );
				}
				?>
			</ul>
			<div class="products-foot">
				<?php
				$is_ws = false !== strpos( (string) $t['cat'], 'wholesale' );
				if ( $is_ws ) {
					echo dn_btn( __( 'Wholesale enquiries', 'dotnut' ), '{wholesale}#enquiry' ); // phpcs:ignore
				} else {
					$url = in_array( $t['cat'], array( 'retail', 'wholesale' ), true ) ? '{' . $t['cat'] . '}#range' : '{shop}';
					echo '<a href="' . esc_url( dn_link( $url ) ) . '" class="link-arrow">' . esc_html__( 'Explore the retail range', 'dotnut' ) . ' ' . dn_icon( 'arrow' ) . '</a>'; // phpcs:ignore
				}
				?>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</section>
