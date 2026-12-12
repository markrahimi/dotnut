<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<ul class="trust-bar reveal">
		<?php foreach ( $s['items'] as $it ) : ?>
		<li class="trust-item"><span class="trust-check"><?php echo dn_icon( 'check' ); // phpcs:ignore ?></span><div><p class="trust-title"><?php echo esc_html( $it['title'] ); ?></p><p class="trust-sub"><?php echo esc_html( $it['text'] ); ?></p></div></li>
		<?php endforeach; ?>
	</ul>
</section>
