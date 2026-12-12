<?php
/**
 * Shop & product category archive - reuses the theme's shop grid.
 *
 * @package DotNut
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$term = is_product_category() ? get_queried_object() : null;
$desc = $term ? term_description( $term ) : '';
?>
<section class="container sp-head">
	<div>
		<p class="eyebrow"><?php echo esc_html( $term ? __( 'Category', 'dotnut' ) : __( 'Our range', 'dotnut' ) ); ?></p>
		<h1 class="sp-title"><?php echo esc_html( $term ? $term->name : __( 'The', 'dotnut' ) ); ?><span><?php echo esc_html( $term ? '' : __( 'shop.', 'dotnut' ) ); ?></span></h1>
		<?php if ( $desc ) : ?><div class="ab-sub"><?php echo wp_kses_post( $desc ); ?></div><?php endif; ?>
	</div>
</section>
<?php
dn_section(
	'product-grid',
	array(
		'anchor'   => 'range',
		'eyebrow'  => '',
		'title'    => '',
		'title_2'  => '',
		'category' => $term ? $term->slug : '',
		'limit'    => 60,
	)
);
echo '<section class="ribbon-band">' . dn_ribbons() . '</section>'; // phpcs:ignore
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
