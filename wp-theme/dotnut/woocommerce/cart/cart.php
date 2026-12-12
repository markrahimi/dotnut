<?php
/**
 * Cart page - Dot Nut layout.
 *
 * @package DotNut
 * @version 11.3.0
 */

defined( 'ABSPATH' ) || exit;

dn_shop_head( __( 'Your order', 'dotnut' ), __( 'Your ', 'dotnut' ), __( 'cart.', 'dotnut' ), 1 );

do_action( 'woocommerce_before_cart' );
?>
<section class="container woocommerce-cart">
<div class="ct-layout">
	<form class="cart-main woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>
		<div class="cart-table shop_table cart woocommerce-cart-form__contents" role="table" aria-label="<?php esc_attr_e( 'Products in your cart', 'dotnut' ); ?>">
			<div class="cart-row cart-row--head" role="row"><span role="columnheader"><?php esc_html_e( 'Product', 'dotnut' ); ?></span><span role="columnheader"><?php esc_html_e( 'Price', 'dotnut' ); ?></span><span role="columnheader"><?php esc_html_e( 'Quantity', 'dotnut' ); ?></span><span role="columnheader"><span class="sr-only"><?php esc_html_e( 'Remove', 'dotnut' ); ?></span></span></div>
			<?php do_action( 'woocommerce_before_cart_contents' ); ?>
			<?php
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
				$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
					continue;
				}
				$parent = wc_get_product( $cart_item['product_id'] );
				$d      = dn_pdata( $parent );
				$name   = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$link   = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				?>
			<div class="cart-row woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>" role="row">
				<div class="cart-prod" role="cell">
					<a class="cart-img" href="<?php echo esc_url( $link ); ?>" style="--tint:<?php echo esc_attr( dn_product_tint( $parent ) ); ?>"><?php echo $_product->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ); // phpcs:ignore ?></a>
					<div>
						<a class="cart-name" href="<?php echo esc_url( $link ); ?>"><?php echo wp_kses_post( $name ); ?></a>
						<?php dn_cart_item_variant( $cart_item, $d, 'p.cart-var' ); ?>
						<?php do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key ); ?>
					</div>
				</div>
				<div class="cart-price" role="cell"><span class="cart-lbl"><?php esc_html_e( 'Price', 'dotnut' ); ?></span><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore ?></div>
				<div role="cell">
					<div class="qty" data-qty>
						<button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Less', 'dotnut' ); ?>">−</button>
						<input type="number" name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]" value="<?php echo (int) $cart_item['quantity']; ?>" min="0" max="<?php echo esc_attr( $_product->get_max_purchase_quantity() > 0 ? $_product->get_max_purchase_quantity() : 999 ); ?>" aria-label="<?php esc_attr_e( 'Quantity', 'dotnut' ); ?>" data-autosubmit>
						<button type="button" data-step="1" aria-label="<?php esc_attr_e( 'More', 'dotnut' ); ?>">+</button>
					</div>
				</div>
				<div role="cell"><a class="cart-rm remove" href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Remove %s', 'dotnut' ), wp_strip_all_tags( $name ) ) ); ?>"><?php echo dn_icon( 'trash' ); // phpcs:ignore ?></a></div>
			</div>
			<?php endforeach; ?>
			<?php do_action( 'woocommerce_cart_contents' ); ?>
		</div>
		<div class="cart-tools">
			<?php if ( wc_coupons_enabled() ) : ?>
			<div class="cart-coupon"><label class="sr-only" for="coupon_code"><?php esc_html_e( 'Coupon code', 'dotnut' ); ?></label><input name="coupon_code" id="coupon_code" placeholder="<?php esc_attr_e( 'Coupon code', 'dotnut' ); ?>" autocomplete="off"><button class="btn btn--outline btn--sm" type="submit" name="apply_coupon" value="1"><?php esc_html_e( 'Apply', 'dotnut' ); ?></button></div>
			<?php endif; ?>
			<button type="submit" class="btn btn--outline btn--sm dn-update" name="update_cart" value="1"><?php esc_html_e( 'Update cart', 'dotnut' ); ?></button>
			<a class="link-arrow" href="<?php echo esc_url( dn_page_url( 'retail' ) ); ?>#range"><?php esc_html_e( 'Continue shopping', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
			<?php do_action( 'woocommerce_cart_actions' ); ?>
			<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
		</div>
		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>

	<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
	<div class="cart-collaterals">
		<?php do_action( 'woocommerce_cart_collaterals' ); ?>
	</div>
</div>
</section>

<?php
$cross = array_filter( array_map( 'wc_get_product', WC()->cart->get_cross_sells() ) );
if ( count( $cross ) < 4 ) {
	foreach ( WC()->cart->get_cart() as $it ) {
		$pp = wc_get_product( $it['product_id'] );
		foreach ( $pp ? dn_related_products( $pp, 4 ) : array() as $rp ) {
			$cross[ $rp->get_id() ] = $rp;
		}
	}
}
$in_cart = wp_list_pluck( WC()->cart->get_cart(), 'product_id' );
$cross   = array_slice( array_filter( $cross, fn( $c ) => $c && ! in_array( $c->get_id(), $in_cart, true ) ), 0, 4 );
if ( $cross ) :
	?>
<section class="container">
	<div class="pd-sec-head reveal"><p class="eyebrow"><?php esc_html_e( 'Add something extra', 'dotnut' ); ?></p><h2 class="grunge-title"><?php esc_html_e( 'You may', 'dotnut' ); ?><br><span><?php esc_html_e( 'also like.', 'dotnut' ); ?></span></h2></div>
	<div class="pcards" data-stagger><?php foreach ( $cross as $cp ) { dn_product_card( $cp, 'mini' ); } ?></div>
</section>
<?php endif; ?>
<?php do_action( 'woocommerce_after_cart' ); ?>
