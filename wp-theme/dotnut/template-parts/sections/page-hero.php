<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container">
	<div class="phero phero--retail">
		<?php if ( $s['ghost'] ) : ?><span class="phero-ghost" aria-hidden="true"><?php echo esc_html( $s['ghost'] ); ?></span><?php endif; ?>
		<svg class="phero-swoosh" viewBox="0 0 800 160" preserveAspectRatio="none" aria-hidden="true"><path d="M0,160 C260,150 520,120 800,10 L800,160 Z"/><path class="phero-swoosh-line" d="M60,146 C320,132 560,100 790,22"/></svg>
		<div class="phero-copy">
			<?php if ( $s['chip'] ) : ?><span class="range-chip"><?php echo esc_html( $s['chip'] ); ?></span><?php endif; ?>
			<h1 class="phero-title"><?php echo esc_html( $s['title'] ); ?></h1>
			<p class="phero-sub phero-sub--green"><?php echo nl2br( esc_html( $s['sub'] ) ); ?></p>
			<div class="phero-actions">
				<?php echo dn_btn( $s['btn1'], $s['btn1_url'], 'btn--light' ) . dn_btn( $s['btn2'], $s['btn2_url'], 'btn--lime', false ); // phpcs:ignore ?>
			</div>
		</div>
		<div class="phero-art phero-art--jars" aria-hidden="true">
			<?php
			echo dn_img( $s['img_back'], '', array( 'class' => 'pa pa--back', 'loading' => 'eager' ) ); // phpcs:ignore
			echo dn_img( $s['img_left'], '', array( 'class' => 'pa pa--left', 'loading' => 'eager' ) ); // phpcs:ignore
			echo dn_img( $s['img_right'], '', array( 'class' => 'pa pa--right', 'loading' => 'eager' ) ); // phpcs:ignore
			?>
		</div>
		<?php if ( $s['badge_2'] ) : ?>
		<div class="badge-star badge--lime phero-badge" aria-hidden="true">
			<svg class="badge-star-shape" viewBox="0 0 100 100"><polygon points="99.57,58.69 92.08,63.77 95.07,72.22 86.46,74.95 86.95,83.97 77.93,84.16 75.84,92.95 67.10,90.65 62.63,98.42 54.94,93.75 48.41,100.00 42.31,93.39 34.29,97.53 30.31,89.44 21.48,91.20 19.95,82.38 10.95,81.57 12.00,72.60 3.59,69.35 7.16,61.05 -0.00,55.56 5.72,48.63 0.43,41.31 7.92,36.23 4.93,27.78 13.54,25.05 13.05,16.04 22.07,15.84 24.16,7.05 32.90,9.35 37.37,1.58 45.06,6.25 51.59,-0.00 57.69,6.61 65.71,2.47 69.69,10.56 78.52,8.80 80.05,17.62 89.05,18.43 88.00,27.40 96.41,30.65 92.84,38.95 100.00,44.44 94.28,51.37 99.57,58.69"/></svg>
			<svg class="badge-star-ring" viewBox="0 0 100 100"><circle cx="50" cy="50" r="38"/></svg>
			<span class="badge-star-text"><small><?php echo esc_html( $s['badge_1'] ); ?></small><b><?php echo esc_html( $s['badge_2'] ); ?></b><small><?php echo esc_html( $s['badge_3'] ); ?></small></span>
		</div>
		<?php endif; ?>
	</div>
</section>
