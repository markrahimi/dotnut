<?php
defined( 'ABSPATH' ) || exit;
$s      = $args['s'];
$topics = dn_lines( $s['topics'] );
$au     = dn_opt( 'phone_au' );
$dubai  = dn_opt( 'phone_dubai' );
$ig     = dn_opt( 'instagram' );
?>
<section class="container" id="<?php echo esc_attr( $s['anchor'] ? $s['anchor'] : 'write' ); ?>">
	<div class="ct-main reveal">
		<form class="ct-form dn-form" id="contactForm" data-form="contact" novalidate>
			<div class="ct-form-head">
				<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
				<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			</div>
			<?php if ( $topics ) : ?>
			<fieldset class="field field--full">
				<legend><?php esc_html_e( 'What’s it about?', 'dotnut' ); ?></legend>
				<div class="pill-checks ct-topics">
					<?php foreach ( $topics as $i => $t ) : ?>
					<label class="pill-check"><input type="radio" name="topic" value="<?php echo esc_attr( $t ); ?>"<?php checked( 0, $i ); ?>><span><?php echo esc_html( $t ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<p class="ct-wholesale-tip" id="ctWsTip" hidden><?php echo wp_kses_post( sprintf( /* translators: %s link */ __( 'Buying in bulk? Our <a href="%s">wholesale form</a> lets you pick products and pistachio type for a faster quote.', 'dotnut' ), esc_url( dn_page_url( 'wholesale' ) . '#enquiry' ) ) ); ?></p>
			<?php endif; ?>
			<div class="field"><label for="cName"><?php esc_html_e( 'Your name *', 'dotnut' ); ?></label><input id="cName" name="name" required placeholder="<?php esc_attr_e( 'First and last name', 'dotnut' ); ?>" autocomplete="name"></div>
			<div class="field"><label for="cEmail"><?php esc_html_e( 'Email *', 'dotnut' ); ?></label><input id="cEmail" name="email" type="email" required placeholder="you@example.com" autocomplete="email"></div>
			<div class="field"><label for="cPhone"><?php esc_html_e( 'Phone', 'dotnut' ); ?></label><input id="cPhone" name="phone" type="tel" placeholder="+61" autocomplete="tel"></div>
			<div class="field"><label for="cCompany"><?php esc_html_e( 'Company', 'dotnut' ); ?></label><input id="cCompany" name="company" placeholder="<?php esc_attr_e( 'Optional', 'dotnut' ); ?>" autocomplete="organization"></div>
			<div class="field field--full"><label for="cMsg"><?php esc_html_e( 'Message *', 'dotnut' ); ?></label>
				<textarea id="cMsg" name="message" rows="5" maxlength="1200" required placeholder="<?php esc_attr_e( 'Tell us what you’re looking for…', 'dotnut' ); ?>"></textarea>
				<span class="ct-count"><span id="cCount">0</span> / 1200</span>
			</div>
			<p class="dn-hp" aria-hidden="true"><input aria-label="Leave empty" type="text" name="website" tabindex="-1" autocomplete="off"></p>
			<div class="enq-submit field--full">
				<button class="btn btn--primary ct-send" type="submit"><span><?php echo esc_html( $s['button'] ); ?></span> <?php echo dn_icon( 'send' ); // phpcs:ignore ?></button>
				<p class="enq-note" id="ctNote" data-default="<?php echo esc_attr( $s['note'] ); ?>"><?php echo esc_html( $s['note'] ); ?></p>
			</div>
		</form>

		<aside class="ct-side">
			<p class="ct-side-eyebrow"><?php echo esc_html( $s['side_eb'] ); ?></p>
			<p class="ct-side-title"><?php echo esc_html( $s['side_t'] ); ?></p>
			<div class="ct-addr">
				<span class="ct-addr-ico" aria-hidden="true"><?php echo dn_icon( 'pin' ); // phpcs:ignore ?></span>
				<div><p class="ct-addr-label"><span class="mc-tag">AU</span> <?php esc_html_e( 'Head office', 'dotnut' ); ?></p>
				<address><?php echo esc_html( dn_opt( 'company' ) ); ?><br><?php echo nl2br( esc_html( dn_opt( 'address_full' ) ) ); ?></address></div>
			</div>
			<div class="ct-addr">
				<span class="ct-addr-ico" aria-hidden="true"><?php echo dn_icon( 'mail' ); // phpcs:ignore ?></span>
				<div><p class="ct-addr-label"><?php esc_html_e( 'Email', 'dotnut' ); ?></p>
				<address><a href="mailto:<?php echo esc_attr( dn_opt( 'email' ) ); ?>"><?php echo esc_html( dn_opt( 'email' ) ); ?></a></address></div>
			</div>
			<div class="ct-addr">
				<span class="ct-addr-ico" aria-hidden="true"><?php echo dn_icon( 'phone' ); // phpcs:ignore ?></span>
				<div><p class="ct-addr-label"><?php esc_html_e( 'Phone', 'dotnut' ); ?></p>
				<address>
					<?php if ( $au ) : ?><span class="ct-ph"><span class="mc-tag">AU</span><a href="<?php echo esc_attr( dn_tel( $au ) ); ?>"><?php echo esc_html( $au ); ?></a></span><?php endif; ?>
					<?php if ( $dubai ) : ?><span class="ct-ph"><span class="mc-tag">Dubai</span><a href="<?php echo esc_attr( dn_tel( $dubai ) ); ?>"><?php echo esc_html( $dubai ); ?></a></span><?php endif; ?>
				</address></div>
			</div>
			<?php if ( $ig ) : ?>
			<div class="ct-addr">
				<span class="ct-addr-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg></span>
				<div><p class="ct-addr-label">Instagram</p>
				<address><a href="<?php echo esc_url( dn_instagram_url() ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( ltrim( $ig, '@' ) ); ?></a></address></div>
			</div>
			<?php endif; ?>
			<ul class="ct-promises">
				<?php if ( $s['promise1'] ) : ?><li><b><?php echo esc_html( $s['promise1'] ); ?></b><span><?php echo esc_html( $s['promise1s'] ); ?></span></li><?php endif; ?>
				<?php if ( $s['promise2'] ) : ?><li><b><?php echo esc_html( $s['promise2'] ); ?></b><span><?php echo esc_html( $s['promise2s'] ); ?></span></li><?php endif; ?>
			</ul>
			<?php echo dn_img( $s['friend'], '', array( 'class' => 'ct-side-friend', 'aria-hidden' => 'true' ) ); // phpcs:ignore ?>
		</aside>
	</div>
</section>
