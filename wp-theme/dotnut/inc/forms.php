<?php
/**
 * Contact + wholesale enquiry forms: AJAX submit, saved as "Enquiries" in the admin and emailed.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'dn_enquiry',
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'dotnut' ),
					'singular_name' => __( 'Enquiry', 'dotnut' ),
					'menu_name'     => __( 'Enquiries', 'dotnut' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Who receives the form emails.
 */
function dn_enquiry_recipient() {
	foreach ( array( dn_opt( 'enquiry_to' ), dn_opt( 'email' ), get_option( 'admin_email' ) ) as $to ) {
		if ( is_email( $to ) ) {
			return $to;
		}
	}
	return '';
}

/**
 * Email an enquiry to the manager and remember whether it was sent.
 *
 * @param int $id Enquiry ID.
 * @return bool
 */
function dn_email_enquiry( $id ) {
	$fields = (array) get_post_meta( $id, '_dn_fields', true );
	$email  = get_post_meta( $id, '_dn_email', true );
	$name   = str_replace( array( '"', '<', '>', ',' ), '', (string) reset( $fields ) );
	$title  = html_entity_decode( get_post_field( 'post_title', $id ), ENT_QUOTES, 'UTF-8' );
	$rows   = '';
	foreach ( $fields as $k => $v ) {
		$rows .= '<tr><td style="padding:10px 14px;border-bottom:1px solid #e9dcc7;font-weight:bold;color:#2c2149;vertical-align:top;width:140px">' . esc_html( $k ) . '</td><td style="padding:10px 14px;border-bottom:1px solid #e9dcc7;color:#241c33">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	$html = '<div style="background:#fbf1e3;padding:28px 12px;font-family:Arial,sans-serif;font-size:15px;line-height:1.5"><div style="max-width:600px;margin:auto;background:#fff;border-radius:18px;overflow:hidden"><div style="background:#74931e;color:#fff;padding:20px 24px;font-size:20px;font-weight:bold">' . esc_html( $title ) . '</div><table style="width:100%;border-collapse:collapse">' . $rows . '</table><p style="padding:6px 24px 20px"><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '" style="display:inline-block;background:#584189;color:#fff;text-decoration:none;padding:12px 22px;border-radius:99px;font-weight:bold">' . esc_html__( 'Open in the website', 'dotnut' ) . '</a></p><p style="padding:0 24px 22px;color:#5c5470;font-size:13px">' . esc_html__( 'Press Reply to answer the customer directly.', 'dotnut' ) . '</p></div></div>';

	$error = '';
	$catch = function ( $e ) use ( &$error ) {
		$error = $e->get_error_message();
	};
	add_action( 'wp_mail_failed', $catch );
	$to = dn_enquiry_recipient();
	$ok = wp_mail( $to, '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $title, $html, array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	remove_action( 'wp_mail_failed', $catch );

	update_post_meta( $id, '_dn_mail', array( 'ok' => (bool) $ok, 'to' => $to, 'error' => $error, 'time' => time() ) );
	return (bool) $ok;
}

/**
 * Handle a form post.
 */
function dn_handle_form() {
	check_ajax_referer( 'dn', 'nonce' );
	// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$post = wp_unslash( $_POST );
	// phpcs:enable
	if ( ! empty( $post['website'] ) ) { // Honeypot.
		wp_send_json_success();
	}
	$type  = isset( $post['form'] ) && 'wholesale' === $post['form'] ? 'wholesale' : 'contact';
	$name  = sanitize_text_field( isset( $post['name'] ) ? $post['name'] : '' );
	$email = sanitize_email( isset( $post['email'] ) ? $post['email'] : '' );
	$msg   = sanitize_textarea_field( isset( $post['message'] ) ? $post['message'] : '' );
	$biz   = sanitize_text_field( isset( $post['business'] ) ? $post['business'] : '' );

	if ( ! $name || ! is_email( $email ) || ( 'contact' === $type && ! $msg ) || ( 'wholesale' === $type && ! $biz ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in the required fields.', 'dotnut' ) ), 422 );
	}

	// Simple rate limit: 5 per 10 minutes per IP.
	$ip_key = 'dn_form_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$hits   = (int) get_transient( $ip_key );
	if ( $hits >= 5 ) {
		wp_send_json_error( array( 'message' => __( 'Too many messages — please try again in a few minutes or email us directly.', 'dotnut' ) ), 429 );
	}
	set_transient( $ip_key, $hits + 1, 10 * MINUTE_IN_SECONDS );

	$fields = array(
		__( 'Name', 'dotnut' )  => $name,
		__( 'Email', 'dotnut' ) => $email,
		__( 'Phone', 'dotnut' ) => sanitize_text_field( isset( $post['phone'] ) ? $post['phone'] : '' ),
	);
	if ( 'wholesale' === $type ) {
		$products = array();
		foreach ( (array) ( isset( $post['products'] ) ? $post['products'] : array() ) as $slug ) {
			$p          = function_exists( 'dn_product_by_slug' ) ? dn_product_by_slug( sanitize_title( $slug ) ) : null;
			$products[] = $p ? $p->get_name() : sanitize_text_field( $slug );
		}
		$fields += array(
			__( 'Business', 'dotnut' )        => $biz,
			__( 'Business type', 'dotnut' )   => sanitize_text_field( isset( $post['type'] ) ? $post['type'] : '' ),
			__( 'Monthly volume', 'dotnut' )  => sanitize_text_field( isset( $post['volume'] ) ? $post['volume'] : '' ),
			__( 'Products', 'dotnut' )        => implode( ', ', $products ),
			__( 'Pistachio type', 'dotnut' )  => sanitize_text_field( isset( $post['roast'] ) ? $post['roast'] : '' ),
		);
	} else {
		$fields += array(
			__( 'Topic', 'dotnut' )   => sanitize_text_field( isset( $post['topic'] ) ? $post['topic'] : '' ),
			__( 'Company', 'dotnut' ) => sanitize_text_field( isset( $post['company'] ) ? $post['company'] : '' ),
		);
	}
	$fields[ __( 'Message', 'dotnut' ) ] = $msg;
	$fields                              = array_filter( $fields, fn( $v ) => '' !== $v );

	$title = ( 'wholesale' === $type ? __( 'Wholesale', 'dotnut' ) : __( 'Contact', 'dotnut' ) ) . ' — ' . ( $biz ? $biz : $name );
	$id    = wp_insert_post( // Saved first, so nothing is lost if the email fails.
		array(
			'post_type'   => 'dn_enquiry',
			'post_status' => 'private',
			'post_title'  => $title,
			'meta_input'  => array(
				'_dn_type'   => $type,
				'_dn_fields' => $fields,
				'_dn_email'  => $email,
				'_dn_unread' => 1,
			),
		)
	);

	if ( ! $id ) {
		wp_send_json_error( array( 'message' => __( 'Something went wrong — please email us directly.', 'dotnut' ) ), 500 );
	}
	dn_email_enquiry( (int) $id );

	wp_send_json_success( array( 'message' => __( 'Thanks! Your message is on its way — we’ll reply soon.', 'dotnut' ) ) );
}
add_action( 'wp_ajax_dn_form', 'dn_handle_form' );
add_action( 'wp_ajax_nopriv_dn_form', 'dn_handle_form' );

/* Admin: show the enquiry details. */
add_action(
	'add_meta_boxes_dn_enquiry',
	function () {
		add_meta_box(
			'dn_enquiry_fields',
			__( 'Details', 'dotnut' ),
			function ( $post ) {
				delete_post_meta( $post->ID, '_dn_unread' );
				$fields = (array) get_post_meta( $post->ID, '_dn_fields', true );
				echo '<table class="widefat striped"><tbody>';
				foreach ( $fields as $k => $v ) {
					echo '<tr><th style="width:180px">' . esc_html( $k ) . '</th><td>' . nl2br( esc_html( $v ) ) . '</td></tr>';
				}
				echo '</tbody></table>';
				$email = get_post_meta( $post->ID, '_dn_email', true );
				if ( $email ) {
					echo '<p><a class="button button-primary" href="mailto:' . esc_attr( $email ) . '?subject=' . rawurlencode( 'Re: ' . $post->post_title ) . '">' . esc_html__( 'Reply by email', 'dotnut' ) . '</a> <a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dn_enquiry_resend&id=' . $post->ID ), 'dn_enquiry_resend' ) ) . '">' . esc_html__( 'Send the email again', 'dotnut' ) . '</a></p>';
				}
				echo '<p>' . wp_kses_post( dn_enquiry_mail_status( $post->ID, true ) ) . '</p>';
			},
			'dn_enquiry',
			'normal',
			'high'
		);
	}
);
/**
 * "Emailed" / "Email failed" label.
 *
 * @param int  $id   Enquiry ID.
 * @param bool $long Include address and error.
 */
function dn_enquiry_mail_status( $id, $long = false ) {
	$m = get_post_meta( $id, '_dn_mail', true );
	if ( ! is_array( $m ) ) {
		return '—';
	}
	$out = $m['ok'] ? '<span style="color:#2e7d32">✓ ' . esc_html__( 'Emailed', 'dotnut' ) . '</span>' : '<strong style="color:#b32d2e">✕ ' . esc_html__( 'Email failed', 'dotnut' ) . '</strong>';
	return $long ? $out . ' — ' . esc_html( $m['to'] ) . ( $m['error'] ? ' (' . esc_html( $m['error'] ) . ')' : '' ) : $out;
}

add_filter(
	'manage_dn_enquiry_posts_columns',
	fn( $c ) => array(
		'cb'       => $c['cb'],
		'title'    => __( 'Enquiry', 'dotnut' ),
		'dn_email' => __( 'Contact', 'dotnut' ),
		'dn_msg'   => __( 'Message', 'dotnut' ),
		'dn_mail'  => __( 'Email to manager', 'dotnut' ),
		'date'     => $c['date'],
	)
);
add_action(
	'manage_dn_enquiry_posts_custom_column',
	function ( $col, $id ) {
		$f = (array) get_post_meta( $id, '_dn_fields', true );
		if ( 'dn_email' === $col ) {
			$e     = get_post_meta( $id, '_dn_email', true );
			$phone = __( 'Phone', 'dotnut' );
			echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>' . ( ! empty( $f[ $phone ] ) ? '<br>' . esc_html( $f[ $phone ] ) : '' );
		} elseif ( 'dn_msg' === $col ) {
			$msg = __( 'Message', 'dotnut' );
			echo esc_html( wp_trim_words( isset( $f[ $msg ] ) ? $f[ $msg ] : '', 16 ) );
		} elseif ( 'dn_mail' === $col ) {
			echo wp_kses_post( dn_enquiry_mail_status( $id ) );
		}
	},
	10,
	2
);
add_filter(
	'display_post_states',
	function ( $states, $post ) {
		if ( 'dn_enquiry' !== $post->post_type ) {
			return $states;
		}
		return get_post_meta( $post->ID, '_dn_unread', true ) ? array( 'dn_new' => __( 'New', 'dotnut' ) ) : array();
	},
	10,
	2
);

/* Number of new enquiries next to the menu item. */
add_action(
	'admin_menu',
	function () {
		global $menu;
		$new = count( get_posts( array( 'post_type' => 'dn_enquiry', 'post_status' => 'private', 'meta_key' => '_dn_unread', 'fields' => 'ids', 'numberposts' => 99 ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $new ) {
			return;
		}
		foreach ( $menu as $i => $item ) {
			if ( 'edit.php?post_type=dn_enquiry' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . (int) $new . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);

/* Filter by form + Excel (CSV) export. */
add_action(
	'restrict_manage_posts',
	function ( $type ) {
		if ( 'dn_enquiry' !== $type ) {
			return;
		}
		$cur = isset( $_GET['dn_type'] ) ? sanitize_key( $_GET['dn_type'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="dn_type"><option value="">' . esc_html__( 'All forms', 'dotnut' ) . '</option><option value="contact"' . selected( $cur, 'contact', false ) . '>' . esc_html__( 'Contact', 'dotnut' ) . '</option><option value="wholesale"' . selected( $cur, 'wholesale', false ) . '>' . esc_html__( 'Wholesale', 'dotnut' ) . '</option></select>';
		echo '<a class="button" style="margin-right:6px" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dn_enquiry_export' ), 'dn_enquiry_export' ) ) . '">' . esc_html__( 'Export to Excel (CSV)', 'dotnut' ) . '</a>';
	}
);
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'dn_enquiry' === $q->get( 'post_type' ) && ! empty( $_GET['dn_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q->set( 'meta_query', array( array( 'key' => '_dn_type', 'value' => sanitize_key( $_GET['dn_type'] ) ) ) ); // phpcs:ignore
		}
	}
);
add_action(
	'admin_post_dn_enquiry_export',
	function () {
		check_admin_referer( 'dn_enquiry_export' );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'dotnut' ) );
		}
		$posts = get_posts( array( 'post_type' => 'dn_enquiry', 'post_status' => 'private', 'numberposts' => -1 ) );
		$cols  = array();
		foreach ( $posts as $p ) {
			$cols += array_flip( array_keys( (array) get_post_meta( $p->ID, '_dn_fields', true ) ) );
		}
		$cols = array_keys( $cols );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="enquiries-' . wp_date( 'Y-m-d' ) . '.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore
		fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore -- Excel needs the BOM for UTF-8.
		fputcsv( $out, array_merge( array( 'Date', 'Form' ), $cols ), ',', '"', '\\' );
		foreach ( $posts as $p ) {
			$f   = (array) get_post_meta( $p->ID, '_dn_fields', true );
			$row = array( get_the_date( 'Y-m-d H:i', $p ), get_post_meta( $p->ID, '_dn_type', true ) );
			foreach ( $cols as $c ) {
				$v     = isset( $f[ $c ] ) ? (string) $f[ $c ] : '';
				$row[] = preg_match( '/^[=+\-@\t\r]/', $v ) ? "'" . $v : $v; // Visitors must not be able to inject spreadsheet formulas.
			}
			fputcsv( $out, $row, ',', '"', '\\' );
		}
		exit;
	}
);
add_action(
	'admin_post_dn_enquiry_resend',
	function () {
		check_admin_referer( 'dn_enquiry_resend' );
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		if ( 'dn_enquiry' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'dotnut' ) );
		}
		dn_email_enquiry( $id );
		wp_safe_redirect( admin_url( 'post.php?post=' . $id . '&action=edit' ) );
		exit;
	}
);
