<?php
/**
 * Login / register — Dot Nut layout.
 *
 * @package DotNut
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

$can_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$show_reg     = $can_register && isset( $_POST['register'] ); // phpcs:ignore WordPress.Security.NonceVerification
$eye          = '<button class="pw-eye" type="button" aria-label="' . esc_attr__( 'Show password', 'dotnut' ) . '">' . dn_icon( 'eye' ) . '</button>';

do_action( 'woocommerce_before_customer_login_form' );
?>
<div class="auth" id="customer_login">
	<div class="auth-art" aria-hidden="true">
		<div class="auth-art-in">
			<p class="auth-art-eyebrow"><?php esc_html_e( 'Dot Nut club', 'dotnut' ); ?></p>
			<p class="auth-art-title"><?php esc_html_e( 'Your pistachio', 'dotnut' ); ?><br><span><?php esc_html_e( 'HQ.', 'dotnut' ); ?></span></p>
			<ul class="auth-perks">
				<li><?php echo dn_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Track every order in one place', 'dotnut' ); ?></li>
				<li><?php echo dn_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Save favourites & reorder fast', 'dotnut' ); ?></li>
				<li><?php echo dn_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Saved addresses at checkout', 'dotnut' ); ?></li>
				<li><?php echo dn_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'First to hear about new batches', 'dotnut' ); ?></li>
			</ul>
			<div class="auth-friends">
				<?php echo dn_img( 'images/friends/almond.webp' ) . dn_img( 'images/friends/cta-pistachio.webp' ) . dn_img( 'images/friends/fig.webp' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
	<div class="auth-panel">
		<?php if ( $can_register ) : ?>
		<div class="auth-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Sign in or register', 'dotnut' ); ?>">
			<button type="button" role="tab" id="tabLogin" aria-selected="<?php echo $show_reg ? 'false' : 'true'; ?>" aria-controls="loginForm"><?php esc_html_e( 'Log in', 'dotnut' ); ?></button>
			<button type="button" role="tab" id="tabRegister" aria-selected="<?php echo $show_reg ? 'true' : 'false'; ?>" aria-controls="registerForm" tabindex="-1"><?php esc_html_e( 'Register', 'dotnut' ); ?></button>
			<span class="auth-tab-ink" aria-hidden="true"></span>
		</div>
		<?php endif; ?>

		<form class="auth-form woocommerce-form woocommerce-form-login login" id="loginForm" method="post"<?php echo $show_reg ? ' hidden' : ''; ?>>
			<h1 class="auth-title"><?php esc_html_e( 'Welcome', 'dotnut' ); ?> <span><?php esc_html_e( 'back.', 'dotnut' ); ?></span></h1>
			<p class="auth-sub"><?php esc_html_e( 'Log in to see your orders and saved details.', 'dotnut' ); ?></p>
			<?php do_action( 'woocommerce_login_form_start' ); ?>
			<div class="field"><label for="username"><?php esc_html_e( 'Email or username *', 'dotnut' ); ?></label><input type="text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore ?>" required></div>
			<div class="field"><label for="password"><?php esc_html_e( 'Password *', 'dotnut' ); ?></label><div class="pw"><input type="password" name="password" id="password" autocomplete="current-password" required><?php echo $eye; // phpcs:ignore ?></div></div>
			<?php do_action( 'woocommerce_login_form' ); ?>
			<div class="auth-row">
				<label class="co-check"><input name="rememberme" type="checkbox" id="rememberme" value="forever" checked><span><?php esc_html_e( 'Remember me', 'dotnut' ); ?></span></label>
				<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="auth-link"><?php esc_html_e( 'Lost your password?', 'dotnut' ); ?></a>
			</div>
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
			<button type="submit" class="btn btn--primary auth-cta woocommerce-form-login__submit" name="login" value="<?php esc_attr_e( 'Log in', 'dotnut' ); ?>"><?php esc_html_e( 'Log in', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></button>
			<?php do_action( 'woocommerce_login_form_end' ); ?>
		</form>

		<?php if ( $can_register ) : ?>
		<form class="auth-form woocommerce-form woocommerce-form-register register" id="registerForm" method="post" <?php do_action( 'woocommerce_register_form_tag' ); ?><?php echo $show_reg ? '' : ' hidden'; ?>>
			<h1 class="auth-title"><?php esc_html_e( 'Join the', 'dotnut' ); ?> <span><?php esc_html_e( 'club.', 'dotnut' ); ?></span></h1>
			<p class="auth-sub"><?php esc_html_e( 'Create an account in seconds.', 'dotnut' ); ?></p>
			<?php do_action( 'woocommerce_register_form_start' ); ?>
			<div class="auth-2">
				<div class="field"><label for="reg_first"><?php esc_html_e( 'First name *', 'dotnut' ); ?></label><input name="first_name" id="reg_first" autocomplete="given-name" required value="<?php echo ! empty( $_POST['first_name'] ) ? esc_attr( wp_unslash( $_POST['first_name'] ) ) : ''; // phpcs:ignore ?>"></div>
				<div class="field"><label for="reg_last"><?php esc_html_e( 'Last name', 'dotnut' ); ?></label><input name="last_name" id="reg_last" autocomplete="family-name" value="<?php echo ! empty( $_POST['last_name'] ) ? esc_attr( wp_unslash( $_POST['last_name'] ) ) : ''; // phpcs:ignore ?>"></div>
			</div>
			<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
			<div class="field"><label for="reg_username"><?php esc_html_e( 'Username *', 'dotnut' ); ?></label><input type="text" name="username" id="reg_username" autocomplete="username" required></div>
			<?php endif; ?>
			<div class="field"><label for="reg_email"><?php esc_html_e( 'Email *', 'dotnut' ); ?></label><input type="email" name="email" id="reg_email" autocomplete="email" required value="<?php echo ! empty( $_POST['email'] ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore ?>"></div>
			<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
			<div class="field"><label for="reg_password"><?php esc_html_e( 'Password *', 'dotnut' ); ?></label><div class="pw"><input type="password" name="password" id="reg_password" autocomplete="new-password" required minlength="8"><?php echo $eye; // phpcs:ignore ?></div>
				<div class="pw-meter" data-score="0"><span></span><span></span><span></span><span></span></div>
				<small class="pw-hint"><?php esc_html_e( 'Use 8+ characters with a mix of letters, numbers & symbols.', 'dotnut' ); ?></small></div>
			<?php else : ?>
			<p class="auth-sub"><?php esc_html_e( 'A link to set your password will be sent to your email.', 'dotnut' ); ?></p>
			<?php endif; ?>
			<?php do_action( 'woocommerce_register_form' ); ?>
			<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
			<button type="submit" class="btn btn--primary auth-cta woocommerce-form-register__submit" name="register" value="<?php esc_attr_e( 'Register', 'dotnut' ); ?>"><?php esc_html_e( 'Create account', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></button>
			<?php do_action( 'woocommerce_register_form_end' ); ?>
		</form>
		<?php endif; ?>
	</div>
</div>
<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
