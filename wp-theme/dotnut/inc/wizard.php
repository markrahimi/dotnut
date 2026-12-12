<?php
/**
 * Appearance → Dot Nut Setup: install/activate WooCommerce + Elementor and import the site in one click.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Required plugins: slug => [ name, main file, optional? ].
 */
function dn_required_plugins() {
	return array(
		'woocommerce' => array( 'WooCommerce', 'woocommerce/woocommerce.php' ),
		'elementor'   => array( 'Elementor', 'elementor/elementor.php' ),
		// Optional: the import runs without it.
		'fluent-smtp' => array( 'FluentSMTP — reliable email delivery + email log', 'fluent-smtp/fluent-smtp.php', true ),
	);
}

/**
 * Plugin state: active | installed | missing.
 *
 * @param string $file Main file.
 */
function dn_plugin_state( $file ) {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( is_plugin_active( $file ) ) {
		return 'active';
	}
	return file_exists( WP_PLUGIN_DIR . '/' . $file ) ? 'installed' : 'missing';
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Dot Nut Setup', 'dotnut' ), __( 'Dot Nut Setup', 'dotnut' ), 'manage_options', 'dotnut-setup', 'dn_setup_page' );
	}
);

/* After activation: go straight to setup. */
add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'dn_imported' ) ) {
			set_transient( 'dn_go_setup', 1, 60 );
		}
	}
);
add_action(
	'admin_init',
	function () {
		if ( get_transient( 'dn_go_setup' ) && current_user_can( 'manage_options' ) && ! wp_doing_ajax() && ! defined( 'WP_CLI' ) ) {
			delete_transient( 'dn_go_setup' );
			wp_safe_redirect( admin_url( 'themes.php?page=dotnut-setup' ) );
			exit;
		}
	}
);
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( get_option( 'dn_imported' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'appearance_page_dotnut-setup' === $screen->id ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>Dot Nut:</strong> ' . esc_html__( 'Finish setting up your site — install the plugins and import the pages and products in one click.', 'dotnut' ) . ' <a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=dotnut-setup' ) ) . '">' . esc_html__( 'Run setup', 'dotnut' ) . '</a></p></div>';
	}
);

/**
 * Install (from wordpress.org) and activate a plugin.
 *
 * @param string $slug Slug.
 * @param string $file Main file.
 * @return true|WP_Error
 */
function dn_install_plugin( $slug, $file ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	if ( 'missing' === dn_plugin_state( $file ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$api = plugins_api( 'plugin_information', array( 'slug' => $slug, 'fields' => array( 'sections' => false ) ) );
		if ( is_wp_error( $api ) ) {
			return $api;
		}
		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$result   = $upgrader->install( $api->download_link );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		if ( ! $result ) {
			return new WP_Error( 'dn_install', __( 'Could not install the plugin. Check folder permissions.', 'dotnut' ) );
		}
	}
	if ( 'active' !== dn_plugin_state( $file ) ) {
		$r = activate_plugin( $file );
		if ( is_wp_error( $r ) ) {
			return $r;
		}
	}
	return true;
}

/**
 * WooCommerce and Elementor send the admin to their own welcome wizards after
 * activation, which would interrupt our setup. The importer configures both.
 */
function dn_stop_plugin_redirects() {
	delete_transient( '_wc_activation_redirect' );
	delete_transient( 'elementor_activation_redirect' ); // Elementor up to 3.x.
	delete_option( 'elementor_onboarding_pending' ); // Elementor 4.x.
}
add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );
add_filter( 'woocommerce_enable_setup_wizard', '__return_false' );
add_action( 'admin_init', 'dn_stop_plugin_redirects', 0 );

/* Step handlers (one request per step keeps each one short). */
add_action(
	'admin_post_dn_setup',
	function () {
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'dotnut' ) );
		}
		check_admin_referer( 'dn_setup' );
		$step = isset( $_POST['step'] ) ? sanitize_key( $_POST['step'] ) : '';
		$msgs = array();
		// Plugins may print notices while they activate; that must not break the redirect.
		$level = ob_get_level();
		ob_start();
		$go = function ( $url ) use ( $level ) {
			while ( ob_get_level() > $level ) {
				ob_end_clean();
			}
			wp_safe_redirect( $url );
			exit;
		};
		if ( 'plugins' === $step ) {
			foreach ( dn_required_plugins() as $slug => $p ) {
				$r      = dn_install_plugin( $slug, $p[1] );
				$msgs[] = is_wp_error( $r ) ? $p[0] . ': ' . $r->get_error_message() : $p[0] . ': ' . __( 'ready', 'dotnut' );
			}
			dn_stop_plugin_redirects();
			// WooCommerce must boot once before the import.
			set_transient( 'dn_setup_msgs', $msgs, 120 );
			$go( admin_url( 'themes.php?page=dotnut-setup&step=import' ) );
		}
		if ( 'import' === $step ) {
			$msgs = dn_run_import( ! empty( $_POST['force'] ) );
			set_transient( 'dn_setup_msgs', $msgs, 120 );
			$go( admin_url( 'themes.php?page=dotnut-setup&step=done' ) );
		}
		$go( admin_url( 'themes.php?page=dotnut-setup' ) );
	}
);

/**
 * Setup screen.
 */
function dn_setup_page() {
	$msgs = get_transient( 'dn_setup_msgs' );
	delete_transient( 'dn_setup_msgs' );
	$all_active = true; // Everything, including the optional plugin.
	$can_import = true; // Only what the import needs.
	?>
	<div class="wrap dn-setup" style="max-width:820px">
		<h1 style="display:flex;align-items:center;gap:12px"><img src="<?php echo esc_url( dn_asset( 'images/logo-mark.svg' ) ); ?>" alt="" width="110" style="background:#74931e;padding:8px 12px;border-radius:10px"> <?php esc_html_e( 'Setup', 'dotnut' ); ?></h1>
		<?php if ( $msgs ) : ?>
		<div class="notice notice-success"><ul style="margin:.6em 0"><?php foreach ( (array) $msgs as $m ) { echo '<li>✓ ' . esc_html( $m ) . '</li>'; } ?></ul></div>
		<?php endif; ?>

		<div class="card" style="max-width:none;padding:18px 22px">
			<h2 style="margin-top:0">1. <?php esc_html_e( 'Plugins', 'dotnut' ); ?></h2>
			<table class="widefat striped"><tbody>
			<?php
			foreach ( dn_required_plugins() as $slug => $p ) :
				$state      = dn_plugin_state( $p[1] );
				$all_active = $all_active && 'active' === $state;
				$can_import = $can_import && ( 'active' === $state || ! empty( $p[2] ) );
				$labels     = array( 'active' => __( 'Active', 'dotnut' ), 'installed' => __( 'Installed, not active', 'dotnut' ), 'missing' => __( 'Not installed', 'dotnut' ) );
				?>
				<tr><td><strong><?php echo esc_html( $p[0] ); ?></strong> <span class="description">(<?php esc_html_e( 'free', 'dotnut' ); ?>)</span></td><td style="color:<?php echo 'active' === $state ? '#2e7d32' : '#b26a00'; ?>"><?php echo esc_html( $labels[ $state ] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody></table>
			<?php if ( ! $all_active ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:14px">
				<?php wp_nonce_field( 'dn_setup' ); ?>
				<input type="hidden" name="action" value="dn_setup"><input type="hidden" name="step" value="plugins">
				<button class="button button-primary button-hero"><?php esc_html_e( 'Install & activate plugins', 'dotnut' ); ?></button>
			</form>
			<?php endif; ?>
		</div>

		<div class="card" style="max-width:none;padding:18px 22px">
			<h2 style="margin-top:0">2. <?php esc_html_e( 'Import pages, products & menus', 'dotnut' ); ?></h2>
			<p><?php esc_html_e( 'Creates Home, About, Wholesale, Retail, Contact and Policies as Elementor pages (every section is an editable “Dot Nut” widget), imports the 12 products with photos, sets up the shop (AUD, Australia, price on request), menus and the front page.', 'dotnut' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'dn_setup' ); ?>
				<input type="hidden" name="action" value="dn_setup"><input type="hidden" name="step" value="import">
				<?php if ( get_option( 'dn_imported' ) ) : ?>
				<p><label><input type="checkbox" name="force" value="1"> <?php esc_html_e( 'Reset the page layouts to the original design (your Elementor edits on those pages will be replaced).', 'dotnut' ); ?></label></p>
				<?php endif; ?>
				<button class="button button-primary button-hero" <?php disabled( ! $can_import ); ?>><?php echo esc_html( get_option( 'dn_imported' ) ? __( 'Run import again', 'dotnut' ) : __( 'Import everything', 'dotnut' ) ); ?></button>
				<?php if ( ! $can_import ) : ?><p class="description"><?php esc_html_e( 'Install the plugins first.', 'dotnut' ); ?></p><?php endif; ?>
			</form>
		</div>

		<?php if ( get_option( 'dn_imported' ) ) : ?>
		<div class="card" style="max-width:none;padding:18px 22px">
			<h2 style="margin-top:0">3. <?php esc_html_e( 'You’re live — next steps', 'dotnut' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View the site', 'dotnut' ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=dn_panel' ) ); ?>"><?php esc_html_e( 'Contact details, price labels & brand text', 'dotnut' ); ?></a> (<?php esc_html_e( 'Customize → Dot Nut', 'dotnut' ); ?>)</li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Edit pages with Elementor', 'dotnut' ); ?></a> — <?php esc_html_e( 'drag “Dot Nut” widgets to add sections.', 'dotnut' ); ?></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><?php esc_html_e( 'Products', 'dotnut' ); ?></a> — <?php esc_html_e( 'extra fields are in the “Dot Nut” tab of each product.', 'dotnut' ); ?></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=dn_enquiry' ) ); ?>"><?php esc_html_e( 'Enquiries', 'dotnut' ); ?></a> — <?php esc_html_e( 'contact and wholesale messages.', 'dotnut' ); ?></li>
				<li><strong><?php esc_html_e( 'Emails:', 'dotnut' ); ?></strong> <?php esc_html_e( 'open Settings → FluentSMTP and connect your mailbox once, so form and order emails reach the inbox and not spam. Form messages are always kept under “Enquiries” as well.', 'dotnut' ); ?></li>
				<li><strong><?php esc_html_e( 'Going live with prices & Stripe:', 'dotnut' ); ?></strong> <?php esc_html_e( 'enter product prices, install “WooCommerce Stripe Gateway” (free) and connect it, then untick “Price on request mode” in Customize → Dot Nut → Shop & prices.', 'dotnut' ); ?></li>
			</ul>
		</div>
		<?php endif; ?>
	</div>
	<?php
}
