<?php
defined( 'ABSPATH' ) || exit;
$s        = $args['s'];
$products = function_exists( 'dn_get_products' ) ? dn_get_products( $s['category'], 40 ) : array();
$has_roast = false;
?>
<section class="container" id="<?php echo esc_attr( $s['anchor'] ? $s['anchor'] : 'enquiry' ); ?>">
	<div class="enquiry reveal">
		<div class="enq-side">
			<p class="enq-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="enq-title"><?php echo esc_html( $s['title'] ); ?><span><?php echo esc_html( $s['title_2'] ); ?></span></h2>
			<p class="enq-text"><?php echo esc_html( $s['text'] ); ?></p>
			<dl class="enq-contact">
				<div><dt><?php esc_html_e( 'Email', 'dotnut' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( dn_opt( 'email' ) ); ?>"><?php echo esc_html( dn_opt( 'email' ) ); ?></a></dd></div>
				<?php if ( dn_opt( 'phone_au' ) ) : ?>
				<div><dt><?php esc_html_e( 'Phone', 'dotnut' ); ?></dt><dd><a href="<?php echo esc_attr( dn_tel( dn_opt( 'phone_au' ) ) ); ?>"><?php echo esc_html( dn_opt( 'phone_au' ) ); ?></a></dd></div>
				<?php endif; ?>
				<?php if ( $s['based'] ) : ?>
				<div><dt><?php esc_html_e( 'Based in', 'dotnut' ); ?></dt><dd><?php echo esc_html( $s['based'] ); ?></dd></div>
				<?php endif; ?>
			</dl>
		</div>
		<form class="enq-form dn-form" id="enquiryForm" data-form="wholesale" novalidate>
			<div class="field"><label for="fBiz"><?php esc_html_e( 'Business name *', 'dotnut' ); ?></label><input id="fBiz" name="business" required placeholder="<?php esc_attr_e( 'e.g. Sweet Corner Bakery', 'dotnut' ); ?>" autocomplete="organization"></div>
			<div class="field"><label for="fName"><?php esc_html_e( 'Your name *', 'dotnut' ); ?></label><input id="fName" name="name" required placeholder="<?php esc_attr_e( 'First and last name', 'dotnut' ); ?>" autocomplete="name"></div>
			<div class="field"><label for="fEmail"><?php esc_html_e( 'Email *', 'dotnut' ); ?></label><input id="fEmail" name="email" type="email" required placeholder="you@business.com.au" autocomplete="email"></div>
			<div class="field"><label for="fPhone"><?php esc_html_e( 'Phone', 'dotnut' ); ?></label><input id="fPhone" name="phone" type="tel" placeholder="+61" autocomplete="tel"></div>
			<div class="field"><label for="fType"><?php esc_html_e( 'Business type', 'dotnut' ); ?></label>
				<select id="fType" name="type"><option value=""><?php esc_html_e( 'Select…', 'dotnut' ); ?></option><?php foreach ( dn_lines( $s['types'] ) as $o ) { echo '<option>' . esc_html( $o ) . '</option>'; } ?></select></div>
			<div class="field"><label for="fVol"><?php esc_html_e( 'Monthly volume', 'dotnut' ); ?></label>
				<select id="fVol" name="volume"><option value=""><?php esc_html_e( 'Select…', 'dotnut' ); ?></option><?php foreach ( dn_lines( $s['volumes'] ) as $o ) { echo '<option>' . esc_html( $o ) . '</option>'; } ?></select></div>
			<?php if ( $products ) : ?>
			<fieldset class="field field--full">
				<legend><?php esc_html_e( 'Products of interest', 'dotnut' ); ?></legend>
				<div class="pill-checks">
					<?php
					foreach ( $products as $p ) :
						$has_roast = $has_roast || 'yes' === $p->get_meta( '_dn_roast' );
						$label     = $p->get_meta( '_dn_pill' ) ? $p->get_meta( '_dn_pill' ) : $p->get_name();
						?>
					<label class="pill-check"><input type="checkbox" name="products[]" value="<?php echo esc_attr( $p->get_slug() ); ?>" data-label="<?php echo esc_attr( $p->get_name() ); ?>"><span><?php echo esc_html( $label ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<?php endif; ?>
			<?php if ( $has_roast || ! $products ) : ?>
			<fieldset class="field field--full">
				<legend><?php esc_html_e( 'Pistachio type', 'dotnut' ); ?></legend>
				<div class="pill-checks">
					<label class="pill-check"><input type="radio" name="roast" value="Roasted"><span><?php esc_html_e( 'Roasted', 'dotnut' ); ?></span></label>
					<label class="pill-check"><input type="radio" name="roast" value="Raw"><span><?php esc_html_e( 'Raw', 'dotnut' ); ?></span></label>
					<label class="pill-check"><input type="radio" name="roast" value="Both"><span><?php esc_html_e( 'Both', 'dotnut' ); ?></span></label>
				</div>
			</fieldset>
			<?php endif; ?>
			<div class="field field--full"><label for="fMsg"><?php esc_html_e( 'Message', 'dotnut' ); ?></label><textarea id="fMsg" name="message" rows="3" placeholder="<?php esc_attr_e( 'Tell us about your needs…', 'dotnut' ); ?>"></textarea></div>
			<p class="dn-hp" aria-hidden="true"><input aria-label="Leave empty" type="text" name="website" tabindex="-1" autocomplete="off"></p>
			<div class="enq-submit field--full">
				<button class="btn btn--primary" type="submit"><span><?php echo esc_html( $s['button'] ); ?></span> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></button>
				<p class="enq-note" id="enqNote" data-default="<?php echo esc_attr( $s['note'] ); ?>"><?php echo esc_html( $s['note'] ); ?></p>
			</div>
		</form>
	</div>
</section>
