<?php
/**
 * Full-screen menu.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

$dn_dubai = dn_opt( 'phone_dubai' );
$dn_ig    = dn_opt( 'instagram' );
?>
<div class="site-menu" id="siteMenu" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site menu', 'dotnut' ); ?>" hidden>
	<div class="menu-inner">
		<div class="menu-top">
			<a href="<?php echo esc_url( dn_is_home_layout() ? '#top' : home_url( '/' ) ); ?>" class="menu-logo" data-menu-close aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'home', 'dotnut' ); ?>">
				<img src="<?php echo esc_url( dn_asset( 'images/logo-mark.svg' ) ); ?>" alt="" width="140" height="38">
			</a>
			<button class="menu-close" type="button" data-menu-close aria-label="<?php esc_attr_e( 'Close menu', 'dotnut' ); ?>">
				<span><?php esc_html_e( 'Close', 'dotnut' ); ?></span>
				<?php echo dn_icon( 'close' ); // phpcs:ignore ?>
			</button>
		</div>
		<div class="menu-body">
			<nav class="menu-nav" aria-label="<?php esc_attr_e( 'Primary', 'dotnut' ); ?>"><?php dn_overlay_nav(); ?></nav>
			<aside class="menu-aside">
				<div class="menu-friends" aria-hidden="true">
					<?php
					echo dn_img( 'images/friends/almond.webp', '', array( 'class' => 'mf mf--almond' ) ); // phpcs:ignore
					echo dn_img( 'images/friends/cta-pistachio.webp', '', array( 'class' => 'mf mf--pistachio' ) ); // phpcs:ignore
					echo dn_img( 'images/friends/fig.webp', '', array( 'class' => 'mf mf--fig' ) ); // phpcs:ignore
					?>
				</div>
				<div class="menu-contact">
					<p class="menu-label"><?php echo esc_html( dn_opt( 'menu_label' ) ); ?></p>
					<a href="mailto:<?php echo esc_attr( dn_opt( 'email' ) ); ?>"><?php echo esc_html( dn_opt( 'email' ) ); ?></a>
					<?php if ( dn_opt( 'phone_au' ) ) : ?>
						<a href="<?php echo esc_attr( dn_tel( dn_opt( 'phone_au' ) ) ); ?>"><span class="mc-tag">AU</span> <?php echo esc_html( dn_opt( 'phone_au' ) ); ?></a>
					<?php endif; ?>
					<?php if ( $dn_dubai ) : ?>
						<a href="<?php echo esc_attr( dn_tel( $dn_dubai ) ); ?>"><span class="mc-tag">Dubai</span> <?php echo esc_html( $dn_dubai ); ?></a>
					<?php endif; ?>
					<?php if ( $dn_ig ) : ?>
						<a href="<?php echo esc_url( dn_instagram_url() ); ?>" target="_blank" rel="noopener"><span class="mc-tag">IG</span> @<?php echo esc_html( $dn_ig ); ?></a>
					<?php endif; ?>
					<p><?php echo esc_html( dn_opt( 'address' ) ); ?></p>
				</div>
			</aside>
		</div>
	</div>
</div>
