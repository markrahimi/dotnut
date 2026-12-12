<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<?php if ( $s['image'] ) : ?>
<section class="container">
	<a class="end-banner reveal" href="<?php echo esc_url( dn_link( $s['url'] ) ); ?>" aria-label="<?php echo esc_attr( $s['label'] ); ?>"><?php echo dn_img( $s['image'], '', array(), 'full' ); // phpcs:ignore ?></a>
</section>
<?php endif; ?>
