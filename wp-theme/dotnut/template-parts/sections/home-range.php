<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="range" id="range" aria-labelledby="rangeTitle">
	<h2 class="sr-only" id="rangeTitle"><?php esc_html_e( 'Our ranges', 'dotnut' ); ?></h2>
	<div class="container range-grid">
		<article class="range-col range-col--wholesale reveal">
			<span class="range-chip"><?php echo esc_html( $s['w_chip'] ); ?></span>
			<h3 class="range-title"><?php echo esc_html( $s['w_title'] ); ?></h3>
			<p class="range-sub"><?php echo esc_html( $s['w_sub'] ); ?></p>
			<?php echo dn_btn( $s['w_btn'], $s['w_url'] ); // phpcs:ignore ?>
			<a href="<?php echo esc_url( dn_link( $s['w_imgurl'] ) ); ?>" class="range-media" tabindex="-1" aria-hidden="true"><?php echo dn_img( $s['w_img'] ); // phpcs:ignore ?></a>
		</article>
		<span class="range-divider" aria-hidden="true"></span>
		<article class="range-col range-col--retail reveal reveal--delay">
			<span class="range-chip"><?php echo esc_html( $s['r_chip'] ); ?></span>
			<h3 class="range-title"><?php echo esc_html( $s['r_title'] ); ?></h3>
			<p class="range-sub"><?php echo esc_html( $s['r_sub'] ); ?></p>
			<?php echo dn_btn( $s['r_btn'], $s['r_url'] ); // phpcs:ignore ?>
			<a href="<?php echo esc_url( dn_link( $s['r_imgurl'] ) ); ?>" class="range-media" tabindex="-1" aria-hidden="true"><?php echo dn_img( $s['r_img'] ); // phpcs:ignore ?></a>
		</article>
	</div>
</section>
