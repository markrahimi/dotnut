<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
if ( empty( $s['slides'] ) ) {
	return;
}
?>
<section class="container">
	<div class="hero-slider banner-slider" data-slider data-interval="<?php echo esc_attr( max( 2, (float) $s['interval'] ) * 1000 ); ?>" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights', 'dotnut' ); ?>">
		<div class="hs-track">
			<?php foreach ( $s['slides'] as $i => $sl ) : ?>
			<a class="slide slide--banner" href="<?php echo esc_url( dn_link( $sl['url'] ) ); ?>" style="--slide-bg:<?php echo esc_attr( $sl['bg'] ? $sl['bg'] : '#f3efdc' ); ?>" aria-roledescription="slide" aria-label="<?php echo esc_attr( $sl['label'] ); ?>">
				<?php echo dn_img( $sl['image'], '', array( 'loading' => $i ? 'lazy' : 'eager', 'fetchpriority' => $i ? '' : 'high' ), 'full' ); // phpcs:ignore ?>
			</a>
			<?php endforeach; ?>
		</div>
		<div class="hs-controls" hidden>
			<button class="hs-arrow" type="button" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous slide', 'dotnut' ); ?>"><?php echo dn_icon( 'arrow-l' ); // phpcs:ignore ?></button>
			<div class="hs-dots"></div>
			<button class="hs-arrow" type="button" data-dir="1" aria-label="<?php esc_attr_e( 'Next slide', 'dotnut' ); ?>"><?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></button>
		</div>
	</div>
</section>
