<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<div class="ct-routes" data-stagger>
		<?php foreach ( $s['items'] as $r ) : $mod = 'purple' === $r['style'] ? '' : ' ct-route--' . sanitize_html_class( $r['style'] ); ?>
		<a class="ct-route<?php echo esc_attr( $mod ); ?>" href="<?php echo esc_url( dn_link( $r['url'] ) ); ?>">
			<?php echo dn_img( $r['image'] ); // phpcs:ignore ?>
			<span><b><?php echo esc_html( $r['title'] ); ?></b><small><?php echo esc_html( $r['text'] ); ?></small></span>
			<i><?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></i>
		</a>
		<?php endforeach; ?>
	</div>
</section>
