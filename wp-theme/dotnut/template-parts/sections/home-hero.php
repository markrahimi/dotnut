<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="hero" id="top">
	<div class="hero-stage">
		<div class="hero-logo-slot" id="heroSlot" aria-hidden="true"></div>
		<p class="hero-tagline"><?php echo esc_html( $s['tagline'] ); ?></p>
	</div>
	<?php if ( $s['cue'] ) : ?>
	<a href="<?php echo esc_url( dn_link( $s['cue_url'] ) ); ?>" class="scroll-cue" aria-label="<?php esc_attr_e( 'Scroll to content', 'dotnut' ); ?>">
		<span class="scroll-mouse" aria-hidden="true"><span class="scroll-wheel"></span></span>
		<span><?php echo esc_html( $s['cue'] ); ?></span>
	</a>
	<?php endif; ?>
</section>
