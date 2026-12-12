<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container ab-journey" id="<?php echo esc_attr( $s['anchor'] ? $s['anchor'] : 'journey' ); ?>">
	<div class="reveal">
		<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
		<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'] ); // phpcs:ignore ?></h2>
	</div>
	<ol class="jr-list" data-stagger>
		<?php foreach ( $s['items'] as $i => $it ) : ?>
		<li class="jr-step">
			<span class="jr-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
			<div class="jr-card"><h3><?php echo esc_html( $it['title'] ); ?></h3><p><?php echo esc_html( $it['text'] ); ?></p></div>
		</li>
		<?php endforeach; ?>
	</ol>
</section>
