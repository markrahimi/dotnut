<?php
defined( 'ABSPATH' ) || exit;
$s    = $args['s'];
$last = count( $s['items'] ) - 1;
?>
<section class="steps" aria-labelledby="stepsTitle">
	<div class="container">
		<div class="reveal">
			<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="grunge-title" id="stepsTitle"><?php echo esc_html( $s['title'] ); ?></h2>
		</div>
		<ol class="steps-grid" data-stagger>
			<?php foreach ( $s['items'] as $i => $it ) : ?>
			<li class="step">
				<div class="step-head"><span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><h3 class="step-title"><?php echo esc_html( $it['title'] ); ?></h3></div>
				<p class="step-text"><?php echo esc_html( $it['text'] ); ?></p>
				<?php if ( $i !== $last ) : ?><span class="step-arrow" aria-hidden="true"><?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></span><?php endif; ?>
			</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
