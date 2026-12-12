<?php
/**
 * My Account navigation.
 *
 * @package DotNut
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$user     = wp_get_current_user();
$initials = strtoupper( mb_substr( $user->first_name, 0, 1 ) . mb_substr( $user->last_name, 0, 1 ) );
$initials = $initials ? $initials : strtoupper( mb_substr( $user->user_email, 0, 1 ) );
do_action( 'woocommerce_before_account_navigation' );
?>
<div class="dash-user">
	<span class="dash-avatar"><?php echo esc_html( $initials ); ?></span>
	<div><b><?php echo esc_html( trim( $user->first_name . ' ' . $user->last_name ) ? trim( $user->first_name . ' ' . $user->last_name ) : $user->display_name ); ?></b><small><?php echo esc_html( $user->user_email ); ?></small></div>
</div>
<nav class="dash-nav woocommerce-MyAccount-navigation" aria-label="<?php esc_attr_e( 'Account pages', 'dotnut' ); ?>">
	<ul>
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : $on = wc_is_current_account_menu_item( $endpoint ); ?>
		<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
			<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"<?php echo $on ? ' class="is-on" aria-current="page"' : ''; ?>><?php echo dn_account_icon( $endpoint ); // phpcs:ignore ?><span><?php echo esc_html( $label ); ?></span></a>
		</li>
		<?php endforeach; ?>
	</ul>
</nav>
<?php do_action( 'woocommerce_after_account_navigation' ); ?>
