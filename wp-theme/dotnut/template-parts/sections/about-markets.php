<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<?php if ( $s['awning'] ) : ?><div class="awning" aria-hidden="true"></div><?php endif; ?>
<section class="container ab-markets">
	<div class="ab-center reveal">
		<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
		<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'] ); // phpcs:ignore ?></h2>
		<p class="ab-sub"><?php echo esc_html( $s['sub'] ); ?></p>
	</div>
	<div class="mk-row" data-stagger>
		<?php foreach ( $s['photos'] as $ph ) : ?>
		<figure class="mk-polaroid">
			<div class="mk-photo"><?php echo dn_img( $ph['image'], $ph['alt'] ); // phpcs:ignore ?></div>
			<figcaption><?php echo esc_html( $ph['caption'] ); ?></figcaption>
		</figure>
		<?php endforeach; ?>
		<?php if ( $s['sign_1'] ) : ?><span class="mk-sign" aria-hidden="true"><?php echo esc_html( $s['sign_1'] ); ?><b><?php echo esc_html( $s['sign_2'] ); ?></b></span><?php endif; ?>
	</div>
</section>
