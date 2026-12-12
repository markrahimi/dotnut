<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<div class="ab-two reveal">
		<div class="ab-two-copy">
			<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			<?php echo dn_richtext( $s['text'] ); // phpcs:ignore ?>
		</div>
		<figure class="ab-couple">
			<div class="ab-couple-photo"><?php echo dn_img( $s['photo'], $s['alt'] ); // phpcs:ignore ?></div>
			<figcaption>
				<span class="ab-couple-name"><b><?php echo esc_html( $s['name1'] ); ?></b><small><?php echo esc_html( $s['role1'] ); ?></small></span>
				<span class="ab-heart" aria-hidden="true"><?php echo dn_icon( 'heart-sm' ); // phpcs:ignore ?></span>
				<span class="ab-couple-name ab-couple-name--green"><b><?php echo esc_html( $s['name2'] ); ?></b><small><?php echo esc_html( $s['role2'] ); ?></small></span>
			</figcaption>
		</figure>
	</div>
</section>
