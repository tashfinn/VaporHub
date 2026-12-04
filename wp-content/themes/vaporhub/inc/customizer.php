<?php
/**
 * Customizer settings: Appearance > Customize > Vapor Hub Theme.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a checkbox.
 *
 * @param mixed $v Value.
 * @return bool
 */
function vh_sanitize_checkbox( $v ) {
	return (bool) $v;
}

/**
 * Sanitize a WhatsApp number to digits only.
 *
 * @param string $v Value.
 * @return string
 */
function vh_sanitize_digits( $v ) {
	return preg_replace( '/\D+/', '', (string) $v );
}

/**
 * Sanitize a select against the control choices.
 *
 * @param string               $v       Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function vh_sanitize_select( $v, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();
	return array_key_exists( $v, $choices ) ? $v : $setting->default;
}

/**
 * Register everything.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function vh_customize_register( $wp_customize ) {
	$d = vh_defaults();

	$add = function ( $section, $key, $label, $type = 'text', $args = array() ) use ( $wp_customize, $d ) {
		$sanitize = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'html'     => 'wp_kses_post',
			'url'      => 'esc_url_raw',
			'email'    => 'sanitize_email',
			'checkbox' => 'vh_sanitize_checkbox',
			'number'   => 'absint',
			'color'    => 'sanitize_hex_color',
			'image'    => 'esc_url_raw',
			'select'   => 'vh_sanitize_select',
			'digits'   => 'vh_sanitize_digits',
			'page'     => 'absint',
		);
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
				'sanitize_callback' => isset( $args['sanitize'] ) ? $args['sanitize'] : $sanitize[ $type ],
				'transport'         => 'refresh',
			)
		);
		$control = array(
			'label'       => $label,
			'section'     => $section,
			'description' => isset( $args['desc'] ) ? $args['desc'] : '',
		);
		if ( 'color' === $type ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, $control ) );
			return;
		}
		if ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, $control ) );
			return;
		}
		$map = array(
			'html'   => 'textarea',
			'digits' => 'text',
			'page'   => 'dropdown-pages',
		);
		$control['type'] = isset( $map[ $type ] ) ? $map[ $type ] : $type;
		if ( isset( $args['choices'] ) ) {
			$control['choices'] = $args['choices'];
		}
		if ( 'number' === $type ) {
			$control['input_attrs'] = isset( $args['attrs'] ) ? $args['attrs'] : array( 'min' => 0 );
		}
		$wp_customize->add_control( $key, $control );
	};

	$wp_customize->add_panel(
		'vh_panel',
		array(
			'title'       => __( 'Vapor Hub Theme', 'vaporhub' ),
			'priority'    => 25,
			'description' => __( 'Change the shop details, homepage, colours and age popup here. Click "Publish" to save.', 'vaporhub' ),
		)
	);

	$sections = array(
		'vh_contact'  => __( '1. Business & Contact Details', 'vaporhub' ),
		'vh_header'   => __( '2. Top Bar & Header', 'vaporhub' ),
		'vh_hero'     => __( '3. Homepage: Slider', 'vaporhub' ),
		'vh_intro'    => __( '4. Homepage: Intro & Trust Points', 'vaporhub' ),
		'vh_home'     => __( '5. Homepage: Sections', 'vaporhub' ),
		'vh_banners'  => __( '6. Homepage: Promo Banners', 'vaporhub' ),
		'vh_shop'     => __( '7. Shop & Product Pages', 'vaporhub' ),
		'vh_age'      => __( '8. Age Verification (18+)', 'vaporhub' ),
		'vh_footer'   => __( '9. Footer & Floating Buttons', 'vaporhub' ),
		'vh_colors'   => __( '10. Colours', 'vaporhub' ),
	);
	$priority = 1;
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title'    => $title,
				'panel'    => 'vh_panel',
				'priority' => $priority++,
			)
		);
	}

	// 1. Contact.
	$s = 'vh_contact';
	$add( $s, 'vh_business_name', __( 'Shop name', 'vaporhub' ) );
	$add( $s, 'vh_legal_name', __( 'Legal company name (used in Terms and Privacy pages)', 'vaporhub' ) );
	$add( $s, 'vh_trade_license', __( 'Trade licence number', 'vaporhub' ) );
	$add( $s, 'vh_phone', __( 'Phone number (as shown)', 'vaporhub' ), 'text', array( 'desc' => __( 'Example: +971 4 123 4567', 'vaporhub' ) ) );
	$add( $s, 'vh_whatsapp', __( 'WhatsApp number', 'vaporhub' ), 'digits', array( 'desc' => __( 'Digits only with country code, no + or spaces. Example: 971501234567', 'vaporhub' ) ) );
	$add( $s, 'vh_whatsapp_message', __( 'WhatsApp pre-filled message', 'vaporhub' ) );
	$add( $s, 'vh_email', __( 'Email address (as shown)', 'vaporhub' ), 'email' );
	$add( $s, 'vh_contact_form_email', __( 'Send contact form messages to', 'vaporhub' ), 'email', array( 'desc' => __( 'Leave empty to use the email above.', 'vaporhub' ) ) );
	$add( $s, 'vh_address', __( 'Shop address', 'vaporhub' ), 'textarea' );
	$add( $s, 'vh_map_query', __( 'Google Maps location', 'vaporhub' ), 'text', array( 'desc' => __( 'Type the shop address or business name exactly as it appears on Google Maps.', 'vaporhub' ) ) );
	$add( $s, 'vh_hours', __( 'Opening hours', 'vaporhub' ), 'textarea' );
	$add( $s, 'vh_instagram', __( 'Instagram link', 'vaporhub' ), 'url' );
	$add( $s, 'vh_facebook', __( 'Facebook link', 'vaporhub' ), 'url' );
	$add( $s, 'vh_tiktok', __( 'TikTok link', 'vaporhub' ), 'url' );
	$add( $s, 'vh_x', __( 'X (Twitter) link', 'vaporhub' ), 'url' );
	$add( $s, 'vh_youtube', __( 'YouTube link', 'vaporhub' ), 'url' );
	$add( $s, 'vh_snapchat', __( 'Snapchat link', 'vaporhub' ), 'url', array( 'desc' => __( 'Leave a link empty to hide its icon.', 'vaporhub' ) ) );

	// 2. Header.
	$s = 'vh_header';
	$add( $s, 'vh_topbar_enable', __( 'Show the top announcement bar', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_topbar_text', __( 'Announcement text', 'vaporhub' ) );
	$add( $s, 'vh_header_cta', __( 'WhatsApp button text in header', 'vaporhub' ), 'text', array( 'desc' => __( 'Leave empty to hide the button.', 'vaporhub' ) ) );
	$add( $s, 'vh_search_categories', __( 'Show category dropdown in search', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_sticky_header', __( 'Keep header visible when scrolling', 'vaporhub' ), 'checkbox' );

	// 3. Hero slider.
	$s = 'vh_hero';
	$add( $s, 'vh_hero_enable', __( 'Show the slider', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_hero_autoplay', __( 'Change slides automatically', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_hero_speed', __( 'Seconds per slide', 'vaporhub' ), 'number', array( 'attrs' => array( 'min' => 3, 'max' => 20 ) ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: slide number */
		$n = sprintf( __( 'Slide %d', 'vaporhub' ), $i );
		$add( $s, "vh_hero{$i}_image", $n . ': ' . __( 'image (1920 x 760 px)', 'vaporhub' ), 'image', array( 'desc' => __( 'Remove the image to hide this slide.', 'vaporhub' ) ) );
		$add( $s, "vh_hero{$i}_image_mobile", $n . ': ' . __( 'phone image (optional, 800 x 1000 px)', 'vaporhub' ), 'image', array( 'desc' => __( 'Leave empty to use the main image, cropped to fit phones. Add one only if the main picture crops badly on a phone.', 'vaporhub' ) ) );
		$add( $s, "vh_hero{$i}_kicker", $n . ': ' . __( 'small label', 'vaporhub' ) );
		$add( $s, "vh_hero{$i}_title", $n . ': ' . __( 'headline', 'vaporhub' ) );
		$add( $s, "vh_hero{$i}_text", $n . ': ' . __( 'text', 'vaporhub' ), 'textarea' );
		$add( $s, "vh_hero{$i}_btn", $n . ': ' . __( 'button text', 'vaporhub' ) );
		$add( $s, "vh_hero{$i}_url", $n . ': ' . __( 'button link', 'vaporhub' ), 'text', array( 'desc' => __( 'A full link, or a path like /shop/', 'vaporhub' ) ) );
	}

	// 4. Intro.
	$s = 'vh_intro';
	$add( $s, 'vh_intro_enable', __( 'Show the intro block', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_intro_title', __( 'Main heading (H1, important for Google)', 'vaporhub' ) );
	$add( $s, 'vh_intro_text', __( 'Intro text', 'vaporhub' ), 'textarea' );
	$add( $s, 'vh_intro_btn', __( 'Button text', 'vaporhub' ) );
	$add( $s, 'vh_intro_url', __( 'Button link', 'vaporhub' ) );
	$add( $s, 'vh_intro_btn2', __( 'WhatsApp button text', 'vaporhub' ), 'text', array( 'desc' => __( 'Leave empty to hide.', 'vaporhub' ) ) );
	$icons = array(
		'truck'  => __( 'Delivery truck', 'vaporhub' ),
		'shield' => __( 'Shield / authentic', 'vaporhub' ),
		'cash'   => __( 'Cash', 'vaporhub' ),
		'chat'   => __( 'Chat', 'vaporhub' ),
		'clock'  => __( 'Clock', 'vaporhub' ),
		'star'   => __( 'Star', 'vaporhub' ),
		'box'    => __( 'Box', 'vaporhub' ),
		'tag'    => __( 'Price tag', 'vaporhub' ),
		'gift'   => __( 'Gift', 'vaporhub' ),
		'pin'    => __( 'Location pin', 'vaporhub' ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: number */
		$n = sprintf( __( 'Trust point %d', 'vaporhub' ), $i );
		$add( $s, "vh_usp{$i}_icon", $n . ': ' . __( 'icon', 'vaporhub' ), 'select', array( 'choices' => $icons ) );
		$add( $s, "vh_usp{$i}_title", $n . ': ' . __( 'title', 'vaporhub' ) );
		$add( $s, "vh_usp{$i}_text", $n . ': ' . __( 'text', 'vaporhub' ) );
	}

	// 5. Homepage sections.
	$s    = 'vh_home';
	$cats = array( '' => __( '(Hide this row)', 'vaporhub' ) );
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$cats[ $t->slug ] = $t->name;
			}
		}
	}
	foreach ( array( 'disposables', 'e-liquids', 'pod-systems' ) as $slug ) {
		if ( ! isset( $cats[ $slug ] ) ) {
			$cats[ $slug ] = $slug;
		}
	}
	$add( $s, 'vh_home_cats_enable', __( 'Show "Shop by Category"', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Shows top-level product categories. Add a category image in Products > Categories.', 'vaporhub' ) ) );
	$add( $s, 'vh_home_cats_title', __( 'Category section title', 'vaporhub' ) );
	$add( $s, 'vh_home_featured_enable', __( 'Show featured products', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Shows products marked with the star in Products > All Products.', 'vaporhub' ) ) );
	$add( $s, 'vh_home_featured_title', __( 'Featured products title', 'vaporhub' ) );
	$add( $s, 'vh_home_catrow1', __( 'Category row 1', 'vaporhub' ), 'select', array( 'choices' => $cats ) );
	$add( $s, 'vh_home_catrow2', __( 'Category row 2', 'vaporhub' ), 'select', array( 'choices' => $cats ) );
	$add( $s, 'vh_home_catrow3', __( 'Category row 3', 'vaporhub' ), 'select', array( 'choices' => $cats ) );
	$add( $s, 'vh_home_new_enable', __( 'Show newest products', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_home_new_title', __( 'Newest products title', 'vaporhub' ) );
	$add( $s, 'vh_home_sale_enable', __( 'Show products on sale', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_home_sale_title', __( 'On sale title', 'vaporhub' ) );
	$add( $s, 'vh_home_products_count', __( 'Products per row (carousel)', 'vaporhub' ), 'number', array( 'attrs' => array( 'min' => 4, 'max' => 20 ) ) );
	$add( $s, 'vh_home_brands_enable', __( 'Show brand logos', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Add brand logos in Products > Brands.', 'vaporhub' ) ) );
	$add( $s, 'vh_home_brands_title', __( 'Brands title', 'vaporhub' ) );
	$add( $s, 'vh_home_content_enable', __( 'Show the Home page text', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Shows the text you write in Pages > Home. Good place for SEO text about the shop.', 'vaporhub' ) ) );
	$add( $s, 'vh_home_faq_enable', __( 'Show FAQ', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Questions are taken from the FAQ page (the "Details" blocks), so you only edit them in one place.', 'vaporhub' ) ) );
	$add( $s, 'vh_home_faq_title', __( 'FAQ title', 'vaporhub' ) );
	$add( $s, 'vh_home_faq_count', __( 'Number of questions to show', 'vaporhub' ), 'number', array( 'attrs' => array( 'min' => 1, 'max' => 20 ) ) );
	$add( $s, 'vh_home_cta_enable', __( 'Show the "Need help" box', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_home_cta_title', __( '"Need help" title', 'vaporhub' ) );
	$add( $s, 'vh_home_cta_text', __( '"Need help" text', 'vaporhub' ), 'textarea' );

	// 6. Banners.
	$s = 'vh_banners';
	$add( $s, 'vh_home_banners_enable', __( 'Show promo banners', 'vaporhub' ), 'checkbox' );
	for ( $i = 1; $i <= 2; $i++ ) {
		/* translators: %d: number */
		$n = sprintf( __( 'Banner %d', 'vaporhub' ), $i );
		$add( $s, "vh_banner{$i}_image", $n . ': ' . __( 'image (960 x 440 px)', 'vaporhub' ), 'image' );
		$add(
			$s,
			"vh_banner{$i}_style",
			$n . ': ' . __( 'text colour', 'vaporhub' ),
			'select',
			array(
				'choices' => array(
					'light' => __( 'Dark text (for light images)', 'vaporhub' ),
					'dark'  => __( 'White text (for dark images)', 'vaporhub' ),
				),
			)
		);
		$add( $s, "vh_banner{$i}_kicker", $n . ': ' . __( 'small label', 'vaporhub' ) );
		$add( $s, "vh_banner{$i}_title", $n . ': ' . __( 'title', 'vaporhub' ) );
		$add( $s, "vh_banner{$i}_text", $n . ': ' . __( 'text', 'vaporhub' ) );
		$add( $s, "vh_banner{$i}_btn", $n . ': ' . __( 'button text', 'vaporhub' ) );
		$add( $s, "vh_banner{$i}_url", $n . ': ' . __( 'link', 'vaporhub' ) );
	}

	// 7. Shop.
	$s = 'vh_shop';
	$add( $s, 'vh_shop_columns', __( 'Products per row on desktop', 'vaporhub' ), 'number', array( 'attrs' => array( 'min' => 2, 'max' => 5 ) ) );
	$add( $s, 'vh_shop_per_page', __( 'Products per page', 'vaporhub' ), 'number', array( 'attrs' => array( 'min' => 4, 'max' => 60 ) ) );
	$add( $s, 'vh_free_ship_bar', __( 'Show "free delivery" progress bar', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Uses the minimum amount of the "Free shipping" method in WooCommerce > Settings > Shipping.', 'vaporhub' ) ) );
	$add( $s, 'vh_product_whatsapp', __( 'Show "Order on WhatsApp" button on products', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_product_whatsapp_label', __( 'WhatsApp button text', 'vaporhub' ) );
	$add( $s, 'vh_trust1', __( 'Product page trust line 1', 'vaporhub' ) );
	$add( $s, 'vh_trust2', __( 'Product page trust line 2', 'vaporhub' ) );
	$add( $s, 'vh_trust3', __( 'Product page trust line 3', 'vaporhub' ) );
	$add( $s, 'vh_delivery_tab_enable', __( 'Show "Delivery & Returns" tab', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_delivery_tab_title', __( 'Tab title', 'vaporhub' ) );
	$add( $s, 'vh_delivery_tab_text', __( 'Tab text (simple HTML allowed)', 'vaporhub' ), 'html' );
	$add( $s, 'vh_nicotine_warning', __( 'Nicotine warning under "Add to cart"', 'vaporhub' ), 'textarea', array( 'desc' => __( 'Leave empty to hide.', 'vaporhub' ) ) );
	$add( $s, 'vh_checkout_age_check', __( 'Require an 18+ tick box at checkout', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_checkout_age_label', __( 'Tick box text', 'vaporhub' ) );

	// 8. Age gate.
	$s = 'vh_age';
	$add( $s, 'vh_age_enable', __( 'Show the 18+ popup to new visitors', 'vaporhub' ), 'checkbox', array( 'desc' => __( 'Tip: to see it again after you clicked "Yes", open the site in a private/incognito window.', 'vaporhub' ) ) );
	$add( $s, 'vh_age_title', __( 'Popup title', 'vaporhub' ) );
	$add( $s, 'vh_age_text', __( 'Popup text', 'vaporhub' ), 'textarea' );
	$add( $s, 'vh_age_yes', __( '"Yes" button text', 'vaporhub' ) );
	$add( $s, 'vh_age_no', __( '"No" button text', 'vaporhub' ) );
	$add( $s, 'vh_age_denied', __( 'Message for under-18 visitors', 'vaporhub' ) );
	$add( $s, 'vh_age_days', __( 'Remember the answer for (days)', 'vaporhub' ), 'number', array( 'attrs' => array( 'min' => 0, 'max' => 365 ) ) );
	$add( $s, 'vh_age_exit_url', __( 'Send under-18 visitors to this link', 'vaporhub' ), 'url' );

	// 9. Footer.
	$s = 'vh_footer';
	$add( $s, 'vh_footer_logo', __( 'Footer logo', 'vaporhub' ), 'image' );
	$add( $s, 'vh_footer_about', __( 'Short text about the shop', 'vaporhub' ), 'textarea' );
	$add( $s, 'vh_footer_warning', __( '18+ / nicotine warning', 'vaporhub' ), 'textarea' );
	$add( $s, 'vh_copyright', __( 'Copyright line', 'vaporhub' ), 'text', array( 'desc' => __( '{year} is replaced with the current year.', 'vaporhub' ) ) );
	$add( $s, 'vh_pay_cod', __( 'Show "Cash on Delivery" badge', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_pay_visa', __( 'Show "VISA" badge (only when card payment is live)', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_pay_mastercard', __( 'Show "Mastercard" badge (only when card payment is live)', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_pay_applepay', __( 'Show "Apple Pay" badge (only when it is live)', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_float_whatsapp', __( 'Show floating WhatsApp button', 'vaporhub' ), 'checkbox' );
	$add( $s, 'vh_mobile_bar', __( 'Show bottom navigation bar on phones', 'vaporhub' ), 'checkbox' );

	// 10. Colours.
	$s = 'vh_colors';
	$add( $s, 'vh_color_primary', __( 'Main green (buttons, links)', 'vaporhub' ), 'color' );
	$add( $s, 'vh_color_dark', __( 'Dark green (menu bar, hover)', 'vaporhub' ), 'color' );
	$add( $s, 'vh_color_deep', __( 'Deepest green (top bar, footer)', 'vaporhub' ), 'color' );
	$add( $s, 'vh_color_mint', __( 'Light mint (section backgrounds)', 'vaporhub' ), 'color' );
	$add( $s, 'vh_color_accent', __( 'Accent (sale badges)', 'vaporhub' ), 'color' );
}
add_action( 'customize_register', 'vh_customize_register' );
