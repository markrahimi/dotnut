<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container ab-values">
	<?php if ( $s['eyebrow'] ) : ?><p class="eyebrow reveal"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
	<ul class="ab-values-grid" data-stagger>
		<?php foreach ( $s['items'] as $it ) : ?>
		<li class="ab-value ab-value--<?php echo esc_attr( $it['color'] ); ?>"><span class="ab-check"><?php echo dn_icon( 'check' ); // phpcs:ignore ?></span><h3><?php echo esc_html( $it['title'] ); ?></h3><p><?php echo esc_html( $it['text'] ); ?></p></li>
		<?php endforeach; ?>
	</ul>
</section>
