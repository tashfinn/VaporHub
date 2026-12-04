<?php
/**
 * Default values for every theme setting.
 *
 * Everything here can be changed in Appearance > Customize. The values below are
 * DEMO PLACEHOLDERS and must be replaced with the client's real details.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * All theme setting defaults.
 *
 * @return array
 */
function vh_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}

	$img = VH_URI . '/demo/images/';

	$defaults = array(
		// Business and contact details (placeholders).
		'vh_business_name'      => 'Vapor Hub',
		'vh_legal_name'         => '[Legal company name]',
		'vh_trade_license'      => '[Trade licence number]',
		'vh_phone'              => '+971 4 000 0000',
		'vh_whatsapp'           => '971500000000',
		'vh_whatsapp_message'   => "Hi Vapor Hub, I'd like to place an order.",
		'vh_email'              => 'info@vaporhub.ae',
		'vh_contact_form_email' => '',
		'vh_address'            => "Shop 00, Example Building\nAl Example Street, Dubai, UAE",
		'vh_map_query'          => 'Dubai Marina, Dubai, United Arab Emirates',
		'vh_hours'              => "Every day: 10:00 AM - 12:00 AM\nDelivery: 10:00 AM - 11:00 PM",
		'vh_instagram'          => '#',
		'vh_facebook'           => '#',
		'vh_tiktok'             => '#',
		'vh_x'                  => '',
		'vh_youtube'            => '',
		'vh_snapchat'           => '',

		// Colours.
		'vh_color_primary'      => '#338861',
		'vh_color_dark'         => '#1F5C40',
		'vh_color_deep'         => '#133D2B',
		'vh_color_accent'       => '#E8553D',
		'vh_color_mint'         => '#EAF6EF',

		// Top bar and header.
		'vh_topbar_enable'      => true,
		'vh_topbar_text'        => 'Free delivery on orders over AED 200 · Same-day delivery in Dubai · Cash on delivery',
		'vh_header_cta'         => 'Quick Order',
		'vh_sticky_header'      => true,
		'vh_search_categories'  => true,

		// Homepage: hero slider.
		'vh_hero_enable'        => true,
		'vh_hero_autoplay'      => true,
		'vh_hero_speed'         => 6,
		'vh_hero1_image'        => $img . 'hero-1.jpg',
		'vh_hero1_kicker'       => 'New season flavours',
		'vh_hero1_title'        => 'Big flavour. Zero hassle.',
		'vh_hero1_text'         => 'Shop the latest disposable vapes with up to 15,000 puffs, delivered to your door across the UAE.',
		'vh_hero1_btn'          => 'Shop Disposables',
		'vh_hero1_url'          => '/product-category/disposables/',
		'vh_hero2_image'        => $img . 'hero-2.jpg',
		'vh_hero2_kicker'       => 'Refillable pod kits',
		'vh_hero2_title'        => 'Pod systems made simple',
		'vh_hero2_text'         => 'Compact, refillable and easy to use. Find a pod kit that suits the way you vape.',
		'vh_hero2_btn'          => 'Explore Pod Kits',
		'vh_hero2_url'          => '/product-category/pod-systems/',
		'vh_hero3_image'        => $img . 'hero-3.jpg',
		'vh_hero3_kicker'       => 'E-liquids',
		'vh_hero3_title'        => 'Nic salts & freebase favourites',
		'vh_hero3_text'         => 'Fruity, menthol, dessert and tobacco blends in the strength you prefer.',
		'vh_hero3_btn'          => 'Shop E-Liquids',
		'vh_hero3_url'          => '/product-category/e-liquids/',

		// Homepage: intro and trust points.
		'vh_intro_enable'       => true,
		'vh_intro_title'        => 'Vape Shop in Dubai with Fast Delivery Across the UAE',
		'vh_intro_text'         => 'Vapor Hub stocks disposable vapes, pod systems, e-liquids and accessories from trusted brands. Order online or on WhatsApp and get your order delivered fast, with cash on delivery available.',
		'vh_intro_btn'          => 'Shop All Products',
		'vh_intro_url'          => '/shop/',
		'vh_intro_btn2'         => 'Order on WhatsApp',
		'vh_usp1_icon'          => 'truck',
		'vh_usp1_title'         => 'Fast Delivery',
		'vh_usp1_text'          => 'Same-day delivery in Dubai',
		'vh_usp2_icon'          => 'shield',
		'vh_usp2_title'         => 'Authentic Products',
		'vh_usp2_text'          => 'Sourced from trusted suppliers',
		'vh_usp3_icon'          => 'cash',
		'vh_usp3_title'         => 'Cash on Delivery',
		'vh_usp3_text'          => 'Pay when your order arrives',
		'vh_usp4_icon'          => 'chat',
		'vh_usp4_title'         => 'WhatsApp Support',
		'vh_usp4_text'          => 'Quick help before and after you buy',

		// Homepage: sections.
		'vh_home_cats_enable'     => true,
		'vh_home_cats_title'      => 'Shop by Category',
		'vh_home_featured_enable' => true,
		'vh_home_featured_title'  => 'Hot Right Now',
		'vh_home_banners_enable'  => true,
		'vh_banner1_image'        => $img . 'banner-1.jpg',
		'vh_banner1_style'        => 'light',
		'vh_banner1_kicker'       => 'Starter kits',
		'vh_banner1_title'        => 'New to vaping?',
		'vh_banner1_text'         => 'Simple starter kits picked for beginners.',
		'vh_banner1_btn'          => 'Shop Starter Kits',
		'vh_banner1_url'          => '/product-category/devices-mods/',
		'vh_banner2_image'        => $img . 'banner-2.jpg',
		'vh_banner2_style'        => 'dark',
		'vh_banner2_kicker'       => 'Bundle & save',
		'vh_banner2_title'        => 'Party Pack deals',
		'vh_banner2_text'         => 'Three disposables, three flavours, one lower price.',
		'vh_banner2_btn'          => 'View Offers',
		'vh_banner2_url'          => '/offers/',
		'vh_home_catrow1'         => 'disposables',
		'vh_home_catrow2'         => 'e-liquids',
		'vh_home_catrow3'         => 'pod-systems',
		'vh_home_new_enable'      => true,
		'vh_home_new_title'       => 'New Arrivals',
		'vh_home_sale_enable'     => true,
		'vh_home_sale_title'      => 'Deals & Offers',
		'vh_home_brands_enable'   => true,
		'vh_home_brands_title'    => 'Shop by Brand',
		'vh_home_content_enable'  => true,
		'vh_home_faq_enable'      => true,
		'vh_home_faq_title'       => 'Frequently Asked Questions',
		'vh_home_faq_count'       => 6,
		'vh_home_cta_enable'      => true,
		'vh_home_cta_title'       => 'Not sure what to choose?',
		'vh_home_cta_text'        => "Message our team on WhatsApp or give us a call. We'll help you find the right device and flavour.",
		'vh_home_products_count'  => 10,

		// Shop and product pages.
		'vh_shop_columns'        => 4,
		'vh_shop_per_page'       => 16,
		'vh_free_ship_bar'       => true,
		'vh_product_whatsapp'    => true,
		'vh_product_whatsapp_label' => 'Order on WhatsApp',
		'vh_trust1'              => 'Same-day delivery in Dubai',
		'vh_trust2'              => 'Cash on delivery available',
		'vh_trust3'              => 'Authentic products',
		'vh_delivery_tab_enable' => true,
		'vh_delivery_tab_title'  => 'Delivery & Returns',
		'vh_delivery_tab_text'   => '<p><strong>Dubai:</strong> same-day delivery for orders placed before 6 PM.</p><p><strong>Other emirates:</strong> delivery in 1 to 2 working days.</p><p><strong>Returns:</strong> unopened products can be returned within 7 days. See our Shipping &amp; Returns page for full details.</p>',
		'vh_nicotine_warning'    => 'WARNING: This product contains nicotine. Nicotine is an addictive chemical. For adults 18+ only.',
		'vh_checkout_age_check'  => true,
		'vh_checkout_age_label'  => 'I confirm that I am 18 years of age or older.',

		// Age verification popup.
		'vh_age_enable'          => true,
		'vh_age_title'           => 'Are you 18 or older?',
		'vh_age_text'            => 'This website sells nicotine products and is for adults only. Please confirm your age to continue.',
		'vh_age_yes'             => "Yes, I'm 18+",
		'vh_age_no'              => 'No, exit',
		'vh_age_denied'          => 'Sorry, you must be 18 or older to visit this website.',
		'vh_age_days'            => 30,
		'vh_age_exit_url'        => 'https://www.google.com/',

		// Footer and site-wide extras.
		'vh_footer_logo'         => VH_URI . '/assets/images/logo.png',
		'vh_footer_about'        => 'Vapor Hub is a Dubai-based online vape shop with disposables, pod kits, e-liquids and accessories, delivered fast across the UAE.',
		'vh_footer_warning'      => 'This website is intended for adults aged 18 and over. Products sold on this website contain nicotine, which is an addictive chemical.',
		'vh_copyright'           => '© {year} Vapor Hub. All rights reserved.',
		'vh_pay_cod'             => true,
		'vh_pay_visa'            => false,
		'vh_pay_mastercard'      => false,
		'vh_pay_applepay'        => false,
		'vh_float_whatsapp'      => true,
		'vh_mobile_bar'          => true,
	);

	return $defaults;
}

/**
 * Get a theme setting, falling back to its default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function vh_opt( $key ) {
	$defaults = vh_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}
