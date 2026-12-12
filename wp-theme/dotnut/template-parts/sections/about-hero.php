<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container ab-hero">
	<div class="ab-hero-copy reveal">
		<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
		<h1 class="ab-title"><?php echo esc_html( $s['title'] ); ?><span><?php echo esc_html( $s['title_2'] ); ?></span></h1>
		<p class="ab-lead"><?php echo esc_html( $s['lead'] ); ?></p>
		<div class="phero-actions"><?php echo dn_btn( $s['btn1'], $s['btn1_url'] ) . dn_btn( $s['btn2'], $s['btn2_url'], 'btn--outline', false ); // phpcs:ignore ?></div>
	</div>
	<div class="ab-map" aria-hidden="true">
		<svg class="ab-route" viewBox="0 0 560 420">
			<path id="abRoute" d="M150,120 C250,40 330,60 400,70 C470,80 500,120 480,190 C470,230 455,250 445,270"/>
			<path class="ab-arrow" d="M432,258 L445,276 L458,258"/>
		</svg>
		<?php echo dn_img( $s['traveller'], '', array( 'class' => 'ab-traveller', 'loading' => 'eager' ) ); // phpcs:ignore ?>
		<div class="ab-stamp ab-stamp--kerman"><span class="ab-stamp-ring"></span><small><?php echo esc_html( $s['from_1'] ); ?></small><b><?php echo esc_html( $s['from_2'] ); ?></b><small><?php echo esc_html( $s['from_3'] ); ?></small></div>
		<div class="ab-stamp ab-stamp--canberra"><span class="ab-stamp-ring"></span><small><?php echo esc_html( $s['to_1'] ); ?></small><b><?php echo esc_html( $s['to_2'] ); ?></b><small><?php echo esc_html( $s['to_3'] ); ?></small></div>
		<i class="ab-spark" style="--x:30%;--y:58%"></i><i class="ab-spark" style="--x:64%;--y:60%"></i><i class="ab-spark" style="--x:96%;--y:20%"></i><i class="ab-spark" style="--x:52%;--y:96%"></i>
	</div>
</section>
