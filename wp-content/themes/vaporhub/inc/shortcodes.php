<?php
/**
 * Shortcodes that pull contact details from the Customizer, so they are
 * typed once (Appearance > Customize > Vapor Hub Theme) and update everywhere.
 *
 * [vh_business_name] [vh_legal_name] [vh_trade_license] [vh_phone] [vh_whatsapp]
 * [vh_email] [vh_address] [vh_hours] [vh_contact_details] [vh_map]
 * [vh_whatsapp_button] [vh_brands] [vh_contact_form]
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'vh_business_name',
	function () {
		return esc_html( vh_opt( 'vh_business_name' ) );
	}
);

add_shortcode(
	'vh_legal_name',
	function () {
		return esc_html( vh_opt( 'vh_legal_name' ) );
	}
);

add_shortcode(
	'vh_trade_license',
	function () {
		return esc_html( vh_opt( 'vh_trade_license' ) );
	}
);

add_shortcode(
	'vh_phone',
	function () {
		return '<a href="' . esc_url( vh_phone_href() ) . '">' . esc_html( vh_opt( 'vh_phone' ) ) . '</a>';
	}
);

add_shortcode(
	'vh_whatsapp',
	function () {
		$digits = vh_opt( 'vh_whatsapp' );
		return '<a href="' . esc_url( vh_whatsapp_url() ) . '" target="_blank" rel="noopener">+' . esc_html( $digits ) . '</a>';
	}
);

add_shortcode(
	'vh_email',
	function () {
		$email = vh_opt( 'vh_email' );
		return '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>';
	}
);

add_shortcode(
	'vh_address',
	function () {
		return vh_lines( vh_opt( 'vh_address' ) );
	}
);

add_shortcode(
	'vh_hours',
	function () {
		return vh_lines( vh_opt( 'vh_hours' ) );
	}
);

/**
 * WhatsApp button.
 *
 * @param array $atts Attributes: text, message.
 * @return string
 */
function vh_sc_whatsapp_button( $atts ) {
	$atts = shortcode_atts(
		array(
			'text'    => __( 'Chat on WhatsApp', 'vaporhub' ),
			'message' => '',
		),
		$atts
	);
	return sprintf(
		'<a class="vh-btn vh-btn--whatsapp" href="%1$s" target="_blank" rel="noopener">%2$s<span>%3$s</span></a>',
		esc_url( vh_whatsapp_url( $atts['message'] ) ),
		vh_icon( 'whatsapp', 20 ),
		esc_html( $atts['text'] )
	);
}
add_shortcode( 'vh_whatsapp_button', 'vh_sc_whatsapp_button' );

/**
 * Contact cards.
 *
 * @return string
 */
function vh_sc_contact_details() {
	$cards = array(
		array( 'phone', __( 'Call us', 'vaporhub' ), '<a href="' . esc_url( vh_phone_href() ) . '">' . esc_html( vh_opt( 'vh_phone' ) ) . '</a>' ),
		array( 'whatsapp', __( 'WhatsApp', 'vaporhub' ), '<a href="' . esc_url( vh_whatsapp_url() ) . '" target="_blank" rel="noopener">' . esc_html__( 'Chat with us', 'vaporhub' ) . '</a>' ),
		array( 'mail', __( 'Email', 'vaporhub' ), '<a href="' . esc_url( 'mailto:' . vh_opt( 'vh_email' ) ) . '">' . esc_html( vh_opt( 'vh_email' ) ) . '</a>' ),
		array( 'pin', __( 'Visit us', 'vaporhub' ), vh_lines( vh_opt( 'vh_address' ) ) ),
		array( 'clock', __( 'Opening hours', 'vaporhub' ), vh_lines( vh_opt( 'vh_hours' ) ) ),
	);
	$out = '<div class="vh-contact-cards">';
	foreach ( $cards as $c ) {
		$out .= '<div class="vh-contact-card"><span class="vh-contact-card__icon">' . vh_icon( $c[0], 22 ) . '</span><div><h3 class="vh-contact-card__title">' . esc_html( $c[1] ) . '</h3><p>' . $c[2] . '</p></div></div>';
	}
	$out .= '</div>';
	return $out;
}
add_shortcode( 'vh_contact_details', 'vh_sc_contact_details' );

/**
 * Google Map (no API key needed).
 *
 * @param array $atts Attributes: height.
 * @return string
 */
function vh_sc_map( $atts ) {
	$atts  = shortcode_atts( array( 'height' => 420 ), $atts );
	$query = vh_opt( 'vh_map_query' );
	if ( ! $query ) {
		return '';
	}
	$src = 'https://www.google.com/maps?q=' . rawurlencode( $query ) . '&output=embed';
	return sprintf(
		'<div class="vh-map"><iframe src="%1$s" height="%2$d" style="border:0;width:100%%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="%3$s" allowfullscreen></iframe><a class="vh-btn vh-btn--outline" href="%4$s" target="_blank" rel="noopener">%5$s</a></div>',
		esc_url( $src ),
		absint( $atts['height'] ),
		esc_attr__( 'Map showing the shop location', 'vaporhub' ),
		esc_url( vh_map_link() ),
		esc_html__( 'Get directions', 'vaporhub' )
	);
}
add_shortcode( 'vh_map', 'vh_sc_map' );

/**
 * Brand logo grid (WooCommerce Brands).
 *
 * @param array $atts Attributes: style (grid|strip).
 * @return string
 */
function vh_sc_brands( $atts ) {
	$atts = shortcode_atts( array( 'style' => 'grid' ), $atts );
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return '';
	}
	$brands = get_terms(
		array(
			'taxonomy'   => 'product_brand',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $brands ) || ! $brands ) {
		return '';
	}
	$out = '<div class="vh-brands vh-brands--' . esc_attr( $atts['style'] ) . '">';
	foreach ( $brands as $brand ) {
		$thumb = (int) get_term_meta( $brand->term_id, 'thumbnail_id', true );
		$inner = $thumb ? wp_get_attachment_image( $thumb, 'medium', false, array( 'alt' => $brand->name ) ) : '<span class="vh-brand__name">' . esc_html( $brand->name ) . '</span>';
		$out  .= '<a class="vh-brand" href="' . esc_url( get_term_link( $brand ) ) . '">' . $inner;
		if ( 'grid' === $atts['style'] ) {
			/* translators: %d: number of products */
			$out .= '<span class="vh-brand__count">' . esc_html( sprintf( _n( '%d product', '%d products', $brand->count, 'vaporhub' ), $brand->count ) ) . '</span>';
		}
		$out .= '</a>';
	}
	$out .= '</div>';
	return $out;
}
add_shortcode( 'vh_brands', 'vh_sc_brands' );
