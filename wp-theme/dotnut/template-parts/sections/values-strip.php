<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="values-strip" aria-label="<?php esc_attr_e( 'Our promise', 'dotnut' ); ?>">
	<div class="container">
		<ul class="values-grid" data-stagger>
			<?php foreach ( $s['items'] as $it ) : ?>
			<li class="value value--<?php echo esc_attr( $it['color'] ); ?>">
				<span class="value-badge"><?php echo dn_icon( 'check' ); // phpcs:ignore ?></span>
				<h3 class="value-title"><?php echo esc_html( $it['title'] ); ?></h3>
				<p class="value-sub"><?php echo esc_html( $it['text'] ); ?></p>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
