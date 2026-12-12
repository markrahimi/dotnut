<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<div class="biz-banner reveal">
		<div>
			<h2 class="biz-title"><?php echo esc_html( $s['title'] ); ?></h2>
			<p class="biz-text"><?php echo esc_html( $s['text'] ); ?></p>
		</div>
		<?php echo dn_btn( $s['btn'], $s['btn_url'], 'btn--light' ); // phpcs:ignore ?>
	</div>
</section>
