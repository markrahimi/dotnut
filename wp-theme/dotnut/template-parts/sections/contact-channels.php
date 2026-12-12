<?php
defined( 'ABSPATH' ) || exit;
$s     = $args['s'];
$email = dn_opt( 'email' );
$au    = dn_opt( 'phone_au' );
$dubai = dn_opt( 'phone_dubai' );
$ig    = dn_opt( 'instagram' );
$copy  = function ( $v ) {
	return '<button class="ct-act ct-copy" type="button" data-copy="' . esc_attr( $v ) . '">' . dn_icon( 'copy' ) . esc_html__( 'Copy', 'dotnut' ) . '</button>';
};
$go    = function ( $href, $label, $ext = false ) {
	return '<a class="ct-act" href="' . esc_attr( $href ) . '"' . ( $ext ? ' target="_blank" rel="noopener"' : '' ) . '>' . esc_html( $label ) . ' ' . dn_icon( 'arrow' ) . '</a>';
};
?>
<section class="container ct-channels-wrap">
	<ul class="ct-channels" data-stagger>
		<?php if ( $email ) : ?>
		<li class="ct-card ct-card--purple">
			<span class="ct-ico"><?php echo dn_icon( 'mail' ); // phpcs:ignore ?></span>
			<p class="ct-label"><?php esc_html_e( 'Email us', 'dotnut' ); ?></p>
			<a class="ct-value" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
			<p class="ct-hint"><?php echo esc_html( $s['email_hint'] ); ?></p>
			<div class="ct-actions"><?php echo $go( 'mailto:' . $email, __( 'Write', 'dotnut' ) ) . $copy( $email ); // phpcs:ignore ?></div>
		</li>
		<?php endif; ?>
		<?php if ( $au ) : ?>
		<li class="ct-card ct-card--green">
			<span class="ct-ico"><?php echo dn_icon( 'phone' ); // phpcs:ignore ?></span>
			<p class="ct-label"><span class="mc-tag">AU</span> <?php esc_html_e( 'Australia', 'dotnut' ); ?></p>
			<a class="ct-value" href="<?php echo esc_attr( dn_tel( $au ) ); ?>"><?php echo esc_html( $au ); ?></a>
			<p class="ct-hint"><?php echo esc_html( $s['au_hint'] ); ?></p>
			<div class="ct-actions"><?php echo $go( dn_tel( $au ), __( 'Call', 'dotnut' ) ) . $copy( $au ); // phpcs:ignore ?></div>
		</li>
		<?php endif; ?>
		<?php if ( $dubai ) : ?>
		<li class="ct-card ct-card--cream">
			<span class="ct-ico"><?php echo dn_icon( 'globe' ); // phpcs:ignore ?></span>
			<p class="ct-label"><span class="mc-tag">Dubai</span> <?php esc_html_e( 'International', 'dotnut' ); ?></p>
			<a class="ct-value" href="<?php echo esc_attr( dn_tel( $dubai ) ); ?>"><?php echo esc_html( $dubai ); ?></a>
			<p class="ct-hint"><?php echo esc_html( $s['dubai_hint'] ); ?></p>
			<div class="ct-actions"><?php echo $go( dn_tel( $dubai ), __( 'Call', 'dotnut' ) ) . $copy( $dubai ); // phpcs:ignore ?></div>
		</li>
		<?php endif; ?>
		<?php if ( $ig ) : ?>
		<li class="ct-card ct-card--insta">
			<span class="ct-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6"/></svg></span>
			<p class="ct-label">Instagram</p>
			<a class="ct-value" href="<?php echo esc_url( dn_instagram_url() ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( ltrim( $ig, '@' ) ); ?></a>
			<p class="ct-hint"><?php echo esc_html( $s['ig_hint'] ); ?></p>
			<div class="ct-actions"><?php echo $go( dn_instagram_url(), __( 'Follow', 'dotnut' ), true ); // phpcs:ignore ?></div>
		</li>
		<?php endif; ?>
	</ul>
</section>
