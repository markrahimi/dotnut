<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<div class="ab-cta reveal">
		<div>
			<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			<div class="phero-actions"><?php echo dn_btn( $s['btn1'], $s['btn1_url'] ) . dn_btn( $s['btn2'], $s['btn2_url'], 'btn--outline' ); // phpcs:ignore ?></div>
		</div>
		<div class="ab-cta-art" aria-hidden="true">
			<?php
			foreach ( $s['images'] as $im ) {
				echo dn_img( $im['image'], '', array( 'class' => 'pa' ) ); // phpcs:ignore
			}
			?>
		</div>
	</div>
</section>
