<?php
/**
 * Small helpers used across templates.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of a bundled asset.
 *
 * @param string $path Relative to /assets.
 */
function dn_asset( $path ) {
	return DN_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Theme option (Customizer) with its registered default.
 *
 * @param string $key Option key without prefix.
 */
function dn_opt( $key ) {
	$defaults = dn_option_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'dn_' . $key, $default );
}

/**
 * Resolve a link that may contain a page token: {retail}, {wholesale}, {about},
 * {contact}, {shop}, {cart}, {checkout}, {account}, {home}, {legal}.
 *
 * @param string $url Raw URL or token.
 */
function dn_link( $url ) {
	if ( is_array( $url ) ) {
		$url = isset( $url['url'] ) ? $url['url'] : '';
	}
	$url = (string) $url;
	if ( '' === $url ) {
		return '';
	}
	return preg_replace_callback(
		'/\{([a-z-]+)\}/',
		function ( $m ) {
			return dn_page_url( $m[1] );
		},
		$url
	);
}

/**
 * Permalink of one of the theme's core pages.
 *
 * @param string $key Page key.
 */
function dn_page_url( $key ) {
	if ( 'home' === $key ) {
		return home_url( '/' );
	}
	if ( 'blog' === $key ) {
		$id = (int) get_option( 'page_for_posts' );
		return $id ? get_permalink( $id ) : home_url( '/' );
	}
	if ( function_exists( 'wc_get_page_id' ) && in_array( $key, array( 'shop', 'cart', 'checkout', 'myaccount', 'account' ), true ) ) {
		$id = wc_get_page_id( 'account' === $key ? 'myaccount' : $key );
		if ( $id > 0 ) {
			return get_permalink( $id );
		}
	}
	$pages = get_option( 'dn_pages', array() );
	if ( ! empty( $pages[ $key ] ) && get_post_status( $pages[ $key ] ) ) {
		return get_permalink( $pages[ $key ] );
	}
	$page = get_page_by_path( $key );
	return $page ? get_permalink( $page ) : home_url( '/' . $key . '/' );
}

/**
 * Image URL from an attachment ID, an Elementor media array, a full URL or a bundled path.
 *
 * @param mixed  $img  Image reference.
 * @param string $size Attachment size.
 */
function dn_img_url( $img, $size = 'large' ) {
	if ( is_array( $img ) ) {
		if ( ! empty( $img['id'] ) ) {
			$src = wp_get_attachment_image_url( (int) $img['id'], $size );
			if ( $src ) {
				return $src;
			}
		}
		$img = isset( $img['url'] ) ? $img['url'] : '';
	}
	if ( is_numeric( $img ) ) {
		return (string) wp_get_attachment_image_url( (int) $img, $size );
	}
	$img = (string) $img;
	if ( '' === $img || preg_match( '#^(https?:)?//#', $img ) || 0 === strpos( $img, 'data:' ) ) {
		return $img;
	}
	return dn_asset( $img );
}

/**
 * <img> tag with intrinsic size for bundled images or attachments.
 *
 * @param mixed  $img   Image reference.
 * @param string $alt   Alt text.
 * @param array  $attrs Extra attributes (class, loading, …).
 * @param string $size  Attachment size.
 */
function dn_img( $img, $alt = '', $attrs = array(), $size = 'large' ) {
	$src = dn_img_url( $img, $size );
	if ( ! $src ) {
		return '';
	}
	$w = 0;
	$h = 0;
	$id = is_array( $img ) && ! empty( $img['id'] ) ? (int) $img['id'] : ( is_numeric( $img ) ? (int) $img : 0 );
	if ( $id ) {
		$meta = wp_get_attachment_image_src( $id, $size );
		if ( $meta ) {
			$w = $meta[1];
			$h = $meta[2];
		}
	} else {
		static $sizes = null;
		if ( null === $sizes ) {
			$sizes = include DN_DIR . '/inc/image-sizes.php';
		}
		$rel = str_replace( DN_URI . '/assets/', '', $src );
		if ( isset( $sizes[ $rel ] ) ) {
			list( $w, $h ) = $sizes[ $rel ];
		}
	}
	$attrs = wp_parse_args(
		$attrs,
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
	if ( 'eager' === $attrs['loading'] ) {
		unset( $attrs['loading'] );
	}
	$html = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '"';
	if ( $w && $h ) {
		$html .= ' width="' . (int) $w . '" height="' . (int) $h . '"';
	}
	foreach ( $attrs as $k => $v ) {
		if ( '' !== $v && null !== $v ) {
			$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
		}
	}
	return $html . '>';
}

/**
 * Inline SVG icons used by the design.
 *
 * @param string $name Icon key.
 */
function dn_icon( $name ) {
	static $icons = array(
		'arrow'     => '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"/></svg>',
		'arrow-l'   => '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M14 8H2M7 3 2 8l5 5"/></svg>',
		'check'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>',
		'heart'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3S3 15 3 8.7A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 9 2.7C21 15 12 20.3 12 20.3z"/></svg>',
		'cart'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="9" cy="21" r="1.3"/><circle cx="18" cy="21" r="1.3"/></svg>',
		'cart-add'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L21 8H6"/></svg>',
		'user'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8.5" r="4"/><path d="M4 20.5c1.2-4 4.4-6 8-6s6.8 2 8 6"/></svg>',
		'close'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
		'mail'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>',
		'phone'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>',
		'globe'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3"/></svg>',
		'pin'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>',
		'copy'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="12" height="12" rx="3"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></svg>',
		'send'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11 21 3l-6 18-3-7-9-3Z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/></svg>',
		'facebook'  => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14 8.5h2.5V5H14c-2 0-3.5 1.6-3.5 3.5V11H8v3.5h2.5V22H14v-7.5h2.5l.5-3.5h-3V8.5c0-.3.2-.5.5-.5z" fill="currentColor"/></svg>',
		'pinterest' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a9 9 0 0 0-3.3 17.4c0-.8 0-1.8.2-2.6l1.4-6s-.3-.7-.3-1.7c0-1.6.9-2.8 2.1-2.8 1 0 1.5.7 1.5 1.6 0 1-.6 2.5-1 3.9-.3 1.1.6 2 1.7 2 2 0 3.5-2.1 3.5-5.2 0-2.7-2-4.6-4.7-4.6-3.2 0-5.1 2.4-5.1 4.9 0 1 .4 2 .8 2.6.1.1.1.2.1.3l-.3 1.3c0 .2-.2.2-.4.1-1.2-.5-2-2.3-2-3.7 0-3 2.2-5.8 6.3-5.8 3.3 0 5.9 2.4 5.9 5.5 0 3.3-2.1 6-5 6-1 0-1.9-.5-2.2-1.1l-.6 2.3c-.2.8-.8 1.9-1.2 2.5.9.3 1.9.4 2.9.4A9 9 0 0 0 12 3z" fill="currentColor"/></svg>',
		'trash'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13"/></svg>',
		'plus'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>',
		'lock'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>',
		'shield'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6l8-3Z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg>',
		'info'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
		'eye'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',
		'heart-sm'  => '<svg viewBox="0 0 24 24"><path d="M12 20.3S3 15 3 8.7A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 9 2.7C21 15 12 20.3 12 20.3z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Two-tone heading: "First line<span>second line</span>".
 *
 * @param string $a     First part.
 * @param string $b     Accent part.
 * @param bool   $break Insert a <br> before the accent.
 */
function dn_title2( $a, $b, $break = false ) {
	$out = esc_html( $a );
	if ( '' !== (string) $b ) {
		$out .= ( $break ? '<br>' : ' ' ) . '<span>' . esc_html( $b ) . '</span>';
	}
	return $out;
}

/**
 * Text that may contain <br>, <b>, <em>, <strong>, <a>.
 *
 * @param string $text Text.
 */
function dn_kses( $text ) {
	return wp_kses(
		(string) $text,
		array(
			'br'     => array(),
			'b'      => array(),
			'strong' => array(),
			'em'     => array(),
			'span'   => array( 'class' => array() ),
			'a'      => array(
				'href'   => array(),
				'target' => array(),
				'rel'    => array(),
			),
		)
	);
}

/**
 * Button markup.
 *
 * @param string $label Label.
 * @param string $url   URL or token.
 * @param string $class Extra classes (btn--primary, btn--outline…).
 * @param bool   $arrow Show arrow icon.
 */
function dn_btn( $label, $url, $class = 'btn--primary', $arrow = true ) {
	if ( '' === trim( (string) $label ) ) {
		return '';
	}
	return '<a href="' . esc_url( dn_link( $url ) ) . '" class="btn ' . esc_attr( $class ) . '">' . esc_html( $label ) . ( $arrow ? ' ' . dn_icon( 'arrow' ) : '' ) . '</a>';
}

/**
 * Phone number to tel: href.
 *
 * @param string $phone Phone.
 */
function dn_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Is a contact value still a placeholder (e.g. "+971 XX XXX XXXX")?
 *
 * @param string $v Value.
 */
function dn_is_placeholder( $v ) {
	return (bool) preg_match( '/X{2,}/', (string) $v );
}

/**
 * Ribbon markup (two crossing marquee bands).
 *
 * @param string $back  Comma/newline separated phrases for the back ribbon.
 * @param string $front Phrases for the front ribbon.
 */
function dn_ribbons( $back = '', $front = '' ) {
	$back  = '' !== $back ? $back : dn_opt( 'ribbon_back' );
	$front = '' !== $front ? $front : dn_opt( 'ribbon_front' );
	$row   = function ( $list ) {
		$items = array_filter( array_map( 'trim', preg_split( '/[\n,]+/', (string) $list ) ) );
		$html  = '';
		for ( $i = 0; $i < 2; $i++ ) {
			foreach ( $items as $item ) {
				$html .= '<span>' . esc_html( $item ) . '</span><i></i>';
			}
		}
		return $html;
	};
	return '<div class="ribbons" aria-hidden="true"><div class="ribbon ribbon--back"><div class="ribbon-track">' . $row( $back ) . '</div></div><div class="ribbon ribbon--front"><div class="ribbon-track">' . $row( $front ) . '</div></div></div>';
}

/**
 * The brand logo used in inner-page headers (inline SVG keeps it crisp and recolourable).
 */
function dn_logo_svg() {
	return '<svg class="ph-logo-svg" viewBox="230 190 1440 610" aria-hidden="true"><circle cx="316.64" cy="445.02" r="78.64"/><rect x="483.47" y="207.54" width="161.45" height="320.35"/><rect x="729.6" y="170.19" width="20.73" height="275.4" transform="translate(10.68 640.28) rotate(-47.09)"/><rect x="818.3" y="207.54" width="161.45" height="320.35"/><path d="M1205.69,207.55v162.99h-34.87v-162.99h-156.74l-.36,165.56s4.15,155.26,174.36,154.79c178.27-.26,174.36-154.79,174.36-154.79l.36-165.56h-157.11Z"/><rect x="1395.15" y="206.5" width="265.42" height="20.73"/><rect x="1447.13" y="207.54" width="161.45" height="320.35"/><text x="483.47" y="739.09">DOT NUT</text><path class="ph-logo-swoosh" d="M478,782 C600,770 760,768 1010,774"/></svg>';
}

/**
 * Split a textarea into trimmed non-empty lines.
 *
 * @param string $text Text.
 */
function dn_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\n|\r/', (string) $text ) ) ) );
}
