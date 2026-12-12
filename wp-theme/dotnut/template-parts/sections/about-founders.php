<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<div class="ab-founders reveal">
		<div class="ab-photos">
			<figure class="polaroid polaroid--main"><?php echo dn_img( $s['photo'], $s['photo_alt'] ); // phpcs:ignore ?><figcaption><?php echo esc_html( $s['photo_cap'] ); ?></figcaption></figure>
			<?php if ( $s['side'] ) : ?>
			<figure class="polaroid polaroid--side"><?php echo dn_img( $s['side'], $s['side_cap'] ); // phpcs:ignore ?><figcaption><?php echo esc_html( $s['side_cap'] ); ?></figcaption></figure>
			<?php endif; ?>
		</div>
		<div class="ab-founders-copy">
			<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			<?php echo dn_richtext( $s['text'] ); // phpcs:ignore ?>
		</div>
	</div>
</section>
