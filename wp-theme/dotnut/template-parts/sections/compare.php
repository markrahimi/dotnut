<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
if ( ! function_exists( 'dn_product_by_slug' ) ) {
	return;
}
?>
<section class="compare" aria-labelledby="compareTitle">
	<div class="container">
		<div class="reveal">
			<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="grunge-title" id="compareTitle"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
		</div>
		<div class="cmp-grid" data-stagger>
			<?php
			foreach ( $s['items'] as $it ) :
				$p = dn_product_by_slug( $it['product'] );
				if ( ! $p ) {
					continue;
				}
				?>
			<article class="cmp-card">
				<div class="cmp-media" style="--tint:<?php echo esc_attr( dn_product_tint( $p ) ); ?>"><?php echo dn_product_image( $p ); // phpcs:ignore ?></div>
				<div class="cmp-body">
					<h3 class="cmp-name"><a href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $p->get_name() ); ?></a></h3>
					<dl class="cmp-table">
						<?php
						foreach ( dn_lines( $it['rows'] ) as $row ) {
							$parts = array_map( 'trim', explode( '|', $row, 2 ) );
							echo '<div class="cmp-row"><dt>' . esc_html( $parts[0] ) . '</dt><dd>' . esc_html( isset( $parts[1] ) ? $parts[1] : '' ) . '</dd></div>';
						}
						?>
					</dl>
					<?php dn_add_button( $p, 'btn btn--primary btn--sm' ); ?>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
