<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container ct-hero">
	<div class="ct-hero-copy" data-stagger>
		<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
		<h1 class="ct-title"><?php echo esc_html( $s['title'] ); ?><span><?php echo esc_html( $s['title_2'] ); ?></span></h1>
		<p class="ct-lead"><?php echo esc_html( $s['lead'] ); ?></p>
		<div class="ct-status" id="ctStatus" aria-live="polite">
			<span class="ct-pulse" aria-hidden="true"></span>
			<span><?php esc_html_e( 'It’s', 'dotnut' ); ?> <b id="ctTime">--:--</b> <?php esc_html_e( 'in Canberra', 'dotnut' ); ?> · <span id="ctMood"><?php echo esc_html( sprintf( /* translators: %s reply time */ __( 'we reply within %s', 'dotnut' ), dn_opt( 'reply_time' ) ) ); ?></span></span>
		</div>
		<div class="phero-actions">
			<?php
			echo dn_btn( $s['btn1'], $s['btn1_url'] ); // phpcs:ignore
			if ( $s['btn2'] && dn_opt( 'phone_au' ) ) {
				echo '<a href="' . esc_attr( dn_tel( dn_opt( 'phone_au' ) ) ) . '" class="btn btn--outline">' . esc_html( $s['btn2'] ) . '</a>';
			}
			?>
		</div>
	</div>
	<div class="ct-hero-art" aria-hidden="true">
		<div class="ct-postcard">
			<div class="ct-pc-left">
				<p class="ct-pc-hi"><?php echo nl2br( esc_html( $s['card_hi'] ) ); ?></p>
				<p class="ct-pc-lines"><span></span><span></span><span></span></p>
				<p class="ct-pc-sign"><?php echo esc_html( $s['card_sign'] ); ?></p>
			</div>
			<div class="ct-pc-right">
				<div class="ct-pc-stamp"><img src="<?php echo esc_url( dn_asset( 'images/logo-mark.svg' ) ); ?>" alt="" width="96" height="26"><small><?php echo esc_html( $s['stamp'] ); ?></small></div>
				<div class="ct-pc-postmark"><span><?php echo esc_html( $s['pm_1'] ); ?></span><b><?php echo esc_html( $s['pm_2'] ); ?></b></div>
				<p class="ct-pc-lines ct-pc-lines--addr"><span></span><span></span><span></span></p>
			</div>
		</div>
		<?php echo dn_img( $s['friend'], '', array( 'class' => 'ct-friend', 'loading' => 'eager' ) ); // phpcs:ignore ?>
		<span class="ct-plane"><svg viewBox="0 0 48 48"><path d="M4 22 44 6 34 42 22 30 4 22Z"/><path d="M22 30 44 6"/></svg></span>
		<svg class="ct-trail" viewBox="0 0 300 160" preserveAspectRatio="none"><path d="M10 150 C 80 150, 90 40, 170 70 S 260 60, 290 10"/></svg>
		<span class="ab-spark" style="--x:12%;--y:18%"></span>
		<span class="ab-spark" style="--x:88%;--y:72%"></span>
		<span class="ab-spark" style="--x:70%;--y:6%"></span>
	</div>
</section>
