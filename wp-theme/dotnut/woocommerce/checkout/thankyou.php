<?php
/**
 * Thank you / order received.
 *
 * @package DotNut
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

$quote = $order && ( $order->has_status( 'awaiting-price' ) || 'yes' === $order->get_meta( '_dn_quote' ) );
?>
<section class="container sp-head"><div></div><?php dn_checkout_steps( 3 ); ?></section>
<section class="container woocommerce-order">
<?php
if ( ! $order ) :
	?>
	<div class="or-hero"><p class="eyebrow"><?php esc_html_e( 'Order received', 'dotnut' ); ?></p><h1 class="sp-title"><?php esc_html_e( 'Thank you', 'dotnut' ); ?><span><?php esc_html_e( 'for your order!', 'dotnut' ); ?></span></h1></div>
	<?php
	echo '</section>';
	return;
endif;

do_action( 'woocommerce_before_thankyou', $order->get_id() );

if ( $order->has_status( 'failed' ) ) :
	?>
	<div class="or-hero">
		<h1 class="sp-title"><?php esc_html_e( 'Payment', 'dotnut' ); ?><span><?php esc_html_e( 'didn’t go through.', 'dotnut' ); ?></span></h1>
		<p class="or-lead"><?php echo wp_kses_post( apply_filters( 'woocommerce_thankyou_order_failed_text', __( 'Your bank declined the transaction. Please try again.', 'dotnut' ), $order ) ); ?></p>
		<div class="phero-actions"><a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="btn btn--primary"><?php esc_html_e( 'Try again', 'dotnut' ); ?></a></div>
	</div>
	<?php
else :
	$meta = array(
		array( __( 'Order number', 'dotnut' ), '#' . $order->get_order_number() ),
		array( __( 'Date', 'dotnut' ), wc_format_datetime( $order->get_date_created() ) ),
		array( __( 'Email', 'dotnut' ), $order->get_billing_email() ),
		array( __( 'Payment', 'dotnut' ), $quote ? __( 'Confirm price first', 'dotnut' ) : wp_strip_all_tags( $order->get_payment_method_title() ) ),
	);
	?>
	<div class="or-hero" id="orHero">
		<div class="or-burst" id="orBurst" aria-hidden="true"></div>
		<?php echo dn_img( 'images/friends/cta-pistachio.webp', '', array( 'class' => 'or-friend', 'loading' => 'eager' ) ); // phpcs:ignore ?>
		<p class="eyebrow"><?php esc_html_e( 'Order received', 'dotnut' ); ?></p>
		<h1 class="sp-title"><?php esc_html_e( 'Thank you', 'dotnut' ); ?><span><?php esc_html_e( 'for your order!', 'dotnut' ); ?></span></h1>
		<p class="or-lead"><?php echo esc_html( $quote ? __( 'We’ve got it. Our team will email you a confirmed price and delivery details shortly.', 'dotnut' ) : __( 'Payment received — we’re packing your order. A confirmation email is on its way.', 'dotnut' ) ); ?></p>
		<ul class="or-meta woocommerce-order-overview">
			<?php foreach ( $meta as $m ) : ?>
			<li><span><?php echo esc_html( $m[0] ); ?></span><b><?php echo esc_html( $m[1] ); ?></b></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="ct-layout or-layout">
		<div class="co-card">
			<p class="co-card-title"><?php esc_html_e( 'What happens next', 'dotnut' ); ?></p>
			<ol class="or-steps">
				<li class="is-done"><b><?php esc_html_e( 'Order received', 'dotnut' ); ?></b><span><?php esc_html_e( 'You’re here. A copy is in your inbox.', 'dotnut' ); ?></span></li>
				<?php if ( $quote ) : ?>
				<li><b><?php esc_html_e( 'We confirm your price', 'dotnut' ); ?></b><span><?php echo esc_html( sprintf( /* translators: %s time */ __( 'By email, usually within %s.', 'dotnut' ), dn_opt( 'reply_time' ) ) ); ?></span></li>
				<li><b><?php esc_html_e( 'Secure payment', 'dotnut' ); ?></b><span><?php esc_html_e( 'Pay by card through a secure link.', 'dotnut' ); ?></span></li>
				<?php else : ?>
				<li class="is-done"><b><?php esc_html_e( 'Payment received', 'dotnut' ); ?></b><span><?php esc_html_e( 'Thanks — it’s all paid.', 'dotnut' ); ?></span></li>
				<?php endif; ?>
				<li><b><?php esc_html_e( 'Packed & on its way', 'dotnut' ); ?></b><span><?php esc_html_e( 'Delivery or pickup from Kingston ACT.', 'dotnut' ); ?></span></li>
			</ol>
			<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
			<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
		</div>
		<aside class="sum-card">
			<p class="sum-title"><?php esc_html_e( 'Order details', 'dotnut' ); ?></p>
			<ul class="co-items">
				<?php
				foreach ( $order->get_items() as $item ) :
					$p = $item->get_product();
					?>
				<li>
					<span class="co-thumb"><?php echo $p ? $p->get_image( 'thumbnail', array( 'alt' => '' ) ) : ''; // phpcs:ignore ?><b><?php echo (int) $item->get_quantity(); ?></b></span>
					<span><b><?php echo esc_html( $item->get_name() ); ?></b><?php echo wc_display_item_meta( $item, array( 'echo' => false, 'before' => '<small>', 'after' => '</small>', 'separator' => ' · ', 'label_before' => '', 'label_after' => ': ' ) ); // phpcs:ignore ?></span>
					<em><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></em>
				</li>
				<?php endforeach; ?>
			</ul>
			<div class="sum-total"><span><?php esc_html_e( 'Total', 'dotnut' ); ?></span><b><?php echo $quote && (float) $order->get_total() <= 0 ? esc_html( dn_opt( 'price_label' ) ) : wp_kses_post( $order->get_formatted_order_total() ); ?></b></div>
			<div class="or-addr">
				<p class="dash-h"><?php echo esc_html( $order->get_meta( '_dn_delivery' ) ? $order->get_meta( '_dn_delivery' ) : __( 'Address', 'dotnut' ) ); ?></p>
				<address><?php echo wp_kses_post( $order->get_formatted_shipping_address() ? $order->get_formatted_shipping_address() : $order->get_formatted_billing_address() ); ?></address>
			</div>
			<?php if ( is_user_logged_in() ) : ?>
			<a class="btn btn--primary sum-cta" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'View in my account', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
			<?php endif; ?>
			<a class="btn btn--outline sum-cta" href="<?php echo esc_url( dn_page_url( 'retail' ) ); ?>#range"><?php esc_html_e( 'Keep shopping', 'dotnut' ); ?></a>
		</aside>
	</div>
<?php endif; ?>
</section>
