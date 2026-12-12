<?php
/**
 * My Account dashboard.
 *
 * @package DotNut
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$uid    = get_current_user_id();
$user   = wp_get_current_user();
$orders = wc_get_orders( array( 'customer_id' => $uid, 'limit' => 3, 'orderby' => 'date', 'order' => 'DESC' ) );
$count  = count( wc_get_orders( array( 'customer_id' => $uid, 'limit' => -1, 'return' => 'ids' ) ) );
$wishes = count( array_filter( (array) get_user_meta( $uid, '_dn_wishlist', true ) ) );
$hour   = (int) wp_date( 'G' );
$greet  = $hour < 12 ? __( 'Good morning', 'dotnut' ) : ( $hour < 18 ? __( 'Good afternoon', 'dotnut' ) : __( 'Good evening', 'dotnut' ) );
?>
<div class="dash-hello">
	<div>
		<p class="eyebrow"><?php echo esc_html( $greet ); ?></p>
		<h1 class="sp-title"><?php esc_html_e( 'Hello,', 'dotnut' ); ?> <span><?php echo esc_html( $user->first_name ? $user->first_name : __( 'friend', 'dotnut' ) ); ?></span>.</h1>
		<p class="dash-lead"><?php esc_html_e( 'From here you can track orders, manage your addresses and update your details.', 'dotnut' ); ?></p>
	</div>
	<?php echo dn_img( 'images/friends/cta-pistachio.webp' ); // phpcs:ignore ?>
</div>
<div class="dash-stats">
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="dash-stat"><b><?php echo (int) $count; ?></b><span><?php esc_html_e( 'Orders', 'dotnut' ); ?></span></a>
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'favourites' ) ); ?>" class="dash-stat dash-stat--green"><b data-wish-count><?php echo (int) $wishes; ?></b><span><?php esc_html_e( 'Favourites', 'dotnut' ); ?></span></a>
	<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="dash-stat dash-stat--cream"><b><?php echo (int) ( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></b><span><?php esc_html_e( 'In your cart', 'dotnut' ); ?></span></a>
</div>
<div class="dash-block">
	<div class="dash-block-head"><p class="dash-h"><?php esc_html_e( 'Recent orders', 'dotnut' ); ?></p><a class="link-arrow" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View all', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a></div>
	<?php dn_orders_table( $orders ); ?>
</div>
<div class="dash-quick">
	<a href="<?php echo esc_url( dn_page_url( 'retail' ) ); ?>#range"><?php echo dn_img( 'images/cutouts/jar-pistachio-spread.webp' ); // phpcs:ignore ?><span><b><?php esc_html_e( 'Shop retail', 'dotnut' ); ?></b><small><?php esc_html_e( 'Jars & spreads', 'dotnut' ); ?></small></span></a>
	<a href="<?php echo esc_url( dn_page_url( 'wholesale' ) ); ?>#range"><?php echo dn_img( 'images/cutouts/bulk-roasted-pail.webp' ); // phpcs:ignore ?><span><b><?php esc_html_e( 'Wholesale', 'dotnut' ); ?></b><small><?php esc_html_e( 'Bulk packs', 'dotnut' ); ?></small></span></a>
	<a href="<?php echo esc_url( dn_page_url( 'contact' ) ); ?>"><?php echo dn_img( 'images/friends/cta-fig.webp' ); // phpcs:ignore ?><span><b><?php esc_html_e( 'Need help?', 'dotnut' ); ?></b><small><?php esc_html_e( 'Talk to us', 'dotnut' ); ?></small></span></a>
</div>
<?php
do_action( 'woocommerce_account_dashboard' );
