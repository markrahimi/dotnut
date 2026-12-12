<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="cta-section">
	<div class="container">
		<div class="cta reveal">
			<div class="cta-inner">
				<div>
					<h2 class="cta-title"><?php echo nl2br( esc_html( $s['title'] ) ); ?></h2>
					<p class="cta-text"><?php echo esc_html( $s['text'] ); ?></p>
					<?php echo dn_btn( $s['btn'], $s['btn_url'] ); // phpcs:ignore ?>
				</div>
				<div class="cta-media" aria-hidden="true">
					<?php
					foreach ( array( 'img1', 'img2', 'img3' ) as $k ) {
						echo dn_img( $s[ $k ] ); // phpcs:ignore
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>
