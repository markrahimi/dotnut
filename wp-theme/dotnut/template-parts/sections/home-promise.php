<?php
defined( 'ABSPATH' ) || exit;
$s     = $args['s'];
$icons = array(
	'green'  => '<path pathLength="1" d="M10 38c0-15 10-26 29-27 0 19-11 29-26 29"/><path pathLength="1" d="M10 38l17-17"/><path pathLength="1" d="M20 29h7M24 25v-6"/>',
	'amber'  => '<path pathLength="1" d="M18 7h12M20 7v11L10 35a4 4 0 0 0 3.5 6h21a4 4 0 0 0 3.5-6L28 18V7"/><path pathLength="1" d="M15 29h18"/><path pathLength="1" d="M7 7l34 34"/>',
	'purple' => '<path pathLength="1" d="M24 6c8 0 13 8 13 18s-5 18-13 18-13-8-13-18S16 6 24 6z"/><path pathLength="1" d="M24 13c4 3 6 7 6 11s-2 8-6 11c-4-3-6-7-6-11s2-8 6-11z"/><path pathLength="1" d="M40 8l1.5 3.5L45 13l-3.5 1.5L40 18l-1.5-3.5L35 13l3.5-1.5z"/>',
	'red'    => '<path pathLength="1" d="M24 40S7 30 7 18a9 9 0 0 1 17-4 9 9 0 0 1 17 4c0 12-17 22-17 22z"/><path pathLength="1" d="M14 18a5 5 0 0 1 5-5"/>',
);
?>
<section class="promise" id="values" aria-labelledby="promiseTitle">
	<div class="container">
		<h2 class="sr-only" id="promiseTitle"><?php esc_html_e( 'What goes into every jar', 'dotnut' ); ?></h2>
		<ul class="promise-grid">
			<?php foreach ( $s['items'] as $it ) : $c = isset( $icons[ $it['color'] ] ) ? $it['color'] : 'green'; ?>
			<li class="promise-item promise-item--<?php echo esc_attr( $c ); ?>">
				<span class="promise-badge" aria-hidden="true"><svg viewBox="0 0 48 48"><?php echo $icons[ $c ]; // phpcs:ignore ?></svg></span>
				<h3 class="promise-title"><?php echo esc_html( $it['title'] ); ?></h3>
				<p class="promise-sub"><?php echo esc_html( $it['text'] ); ?></p>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	if ( $s['show_ribbons'] ) {
		echo dn_ribbons( $s['ribbon_back'], $s['ribbon_front'] ); // phpcs:ignore
	}
	?>
</section>
