<?php
/**
 * Small helper functions used by the templates.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn a setting URL into a full URL. "/shop/" becomes https://site/shop/.
 *
 * @param string $url URL or site-relative path.
 * @return string
 */
function vh_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * WhatsApp chat link.
 *
 * @param string $message Optional pre-filled message.
 * @return string
 */
function vh_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D+/', '', (string) vh_opt( 'vh_whatsapp' ) );
	if ( '' === $message ) {
		$message = vh_opt( 'vh_whatsapp_message' );
	}
	$url = 'https://wa.me/' . $number;
	if ( $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * Phone link (tel:).
 *
 * @return string
 */
function vh_phone_href() {
	return 'tel:' . preg_replace( '/[^\d+]/', '', (string) vh_opt( 'vh_phone' ) );
}

/**
 * Google Maps link for directions.
 *
 * @return string
 */
function vh_map_link() {
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( vh_opt( 'vh_map_query' ) );
}

/**
 * Escape multi-line text and keep line breaks.
 *
 * @param string $text Text.
 * @return string
 */
function vh_lines( $text ) {
	return nl2br( esc_html( (string) $text ) );
}

/**
 * Inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param int    $size  Size in px.
 * @param string $class Extra class.
 * @return string
 */
function vh_icon( $name, $size = 20, $class = '' ) {
	$p = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'cart'      => '<path d="M5 7h14l-1.2 11.1a2 2 0 0 1-2 1.9H8.2a2 2 0 0 1-2-1.9L5 7Z"/><path d="M9 7V6a3 3 0 0 1 6 0v1"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>',
		'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'phone'     => '<path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5l1.5-2 4 1.5V19a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
		'whatsapp'  => '<path d="M4 20l1.3-3.9A8.5 8.5 0 1 1 8.1 19L4 20Z"/><path d="M9 8.5c0 3.2 2.3 6 5.5 6.5l1-1.4-1.7-.9-.8.8c-1.2-.5-2.2-1.5-2.7-2.7l.8-.8-.9-1.7-1.2.2Z" fill="currentColor" stroke="none"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'truck'     => '<path d="M3 6h11v10H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
		'shield'    => '<path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		'cash'      => '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9v.01M18 15v.01"/>',
		'chat'      => '<path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 10h8M8 13h5"/>',
		'star'      => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>',
		'box'       => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/>',
		'tag'       => '<path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8.5" r="1.5"/>',
		'gift'      => '<rect x="3" y="8" width="18" height="5" rx="1"/><path d="M5 13v8h14v-8M12 8v13M12 8S10 3 7.5 4.5 9 8 12 8Zm0 0s2-5 4.5-3.5S15 8 12 8Z"/>',
		'down'      => '<path d="m6 9 6 6 6-6"/>',
		'left'      => '<path d="m15 6-6 6 6 6"/>',
		'right'     => '<path d="m9 6 6 6-6 6"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'home'      => '<path d="M4 11 12 4l8 7v9h-5v-6H9v6H4v-9Z"/>',
		'grid'      => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
		'filter'    => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'check'     => '<path d="m5 12 4.5 4.5L19 7"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".9" fill="currentColor"/>',
		'facebook'  => '<path d="M14 8.5h2.5V5H14a3.5 3.5 0 0 0-3.5 3.5V11H8v3.5h2.5V21H14v-6.5h2.5L17 11h-3V9a.5.5 0 0 1 .5-.5Z"/>',
		'tiktok'    => '<path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 4c.4 2.6 2.2 4.3 5 4.5"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20"/>',
		'youtube'   => '<rect x="3" y="6" width="18" height="12" rx="3.5"/><path d="m10.5 9.5 4 2.5-4 2.5v-5Z" fill="currentColor"/>',
		'snapchat'  => '<path d="M12 4c3 0 5 2.2 5 5v2.5l2 .8-1.6 1.2c.4 1.5 1.6 2.6 3 3-1 .8-2.4.8-3 1.2-.3.8-.4 1.3-1.4 1.3-1.2 0-2 .9-4 .9s-2.8-.9-4-.9c-1 0-1.1-.5-1.4-1.3-.6-.4-2-.4-3-1.2 1.4-.4 2.6-1.5 3-3L5 12.3l2-.8V9c0-2.8 2-5 5-5Z"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="vh-icon %1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $class ),
		(int) $size,
		$p[ $name ]
	);
}

/**
 * Social links list.
 *
 * @return string
 */
function vh_social_links() {
	$networks = array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'tiktok'    => 'TikTok',
		'x'         => 'X',
		'youtube'   => 'YouTube',
		'snapchat'  => 'Snapchat',
	);
	$out = '';
	foreach ( $networks as $key => $label ) {
		$url = vh_opt( 'vh_' . $key );
		if ( ! $url ) {
			continue;
		}
		$out .= sprintf(
			'<a class="vh-social__link" href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s</a>',
			esc_url( $url ),
			esc_attr( $label ),
			vh_icon( $key, 18 )
		);
	}
	return $out ? '<div class="vh-social">' . $out . '</div>' : '';
}

/**
 * Accepted payment method chips (text badges, no third-party logos).
 *
 * @return string
 */
function vh_payment_chips() {
	$methods = array(
		'vh_pay_cod'        => __( 'Cash on Delivery', 'vaporhub' ),
		'vh_pay_visa'       => 'VISA',
		'vh_pay_mastercard' => 'Mastercard',
		'vh_pay_applepay'   => 'Apple Pay',
	);
	$out = '';
	foreach ( $methods as $key => $label ) {
		if ( vh_opt( $key ) ) {
			$out .= '<span class="vh-pay-chip">' . esc_html( $label ) . '</span>';
		}
	}
	return $out ? '<div class="vh-pay-chips">' . $out . '</div>' : '';
}

/**
 * Logo markup: the Customizer logo, or the bundled Vapor Hub logo.
 *
 * @param string $class Extra class.
 * @return string
 */
function vh_logo( $class = '' ) {
	$name = get_bloginfo( 'name' );
	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$img     = wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'   => 'vh-logo__img',
				'alt'     => $name,
				'loading' => 'eager',
			)
		);
	} else {
		$img = sprintf(
			'<img class="vh-logo__img" src="%1$s" alt="%2$s" width="1200" height="360" loading="eager">',
			esc_url( VH_URI . '/assets/images/logo.png' ),
			esc_attr( $name )
		);
	}
	return sprintf(
		'<a class="vh-logo %1$s" href="%2$s" rel="home">%3$s</a>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		$img
	);
}

/**
 * Replace {year} in a text.
 *
 * @param string $text Text.
 * @return string
 */
function vh_year( $text ) {
	return str_replace( '{year}', gmdate( 'Y' ), (string) $text );
}

/**
 * Section heading with optional "View all" link.
 *
 * @param string $title Title.
 * @param string $link  Link URL.
 * @param string $label Link label.
 */
function vh_section_head( $title, $link = '', $label = '' ) {
	echo '<div class="vh-section__head">';
	echo '<h2 class="vh-section__title">' . esc_html( $title ) . '</h2>';
	if ( $link ) {
		printf(
			'<a class="vh-section__link" href="%1$s">%2$s %3$s</a>',
			esc_url( $link ),
			esc_html( $label ? $label : __( 'View all', 'vaporhub' ) ),
			vh_icon( 'arrow', 16 ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo '</div>';
}
