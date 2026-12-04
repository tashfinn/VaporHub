<?php
/**
 * WooCommerce integration.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme support.
 */
function vh_wc_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 5,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'vh_wc_setup' );

/**
 * Use the theme's own layout CSS instead of WooCommerce's float layout.
 *
 * @param array $styles Styles.
 * @return array
 */
function vh_wc_styles( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'vh_wc_styles' );

/**
 * Cart fragments so the header cart count updates after "Add to cart".
 */
function vh_wc_scripts() {
	wp_enqueue_script( 'wc-cart-fragments' );
}
add_action( 'wp_enqueue_scripts', 'vh_wc_scripts', 20 );

/* ---------------------------------------------------------------------------
 * Store basics for the UAE.
 * ------------------------------------------------------------------------ */

/**
 * Show "AED" instead of the Arabic dirham sign.
 *
 * @param string $symbol   Symbol.
 * @param string $currency Currency.
 * @return string
 */
function vh_currency_symbol( $symbol, $currency ) {
	return 'AED' === $currency ? 'AED' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'vh_currency_symbol', 10, 2 );

/**
 * Add the 7 emirates as a dropdown on checkout (WooCommerce has none for the UAE).
 *
 * @param array $states States.
 * @return array
 */
function vh_uae_states( $states ) {
	$states['AE'] = array(
		'DXB' => __( 'Dubai', 'vaporhub' ),
		'AUH' => __( 'Abu Dhabi', 'vaporhub' ),
		'SHJ' => __( 'Sharjah', 'vaporhub' ),
		'AJM' => __( 'Ajman', 'vaporhub' ),
		'UAQ' => __( 'Umm Al Quwain', 'vaporhub' ),
		'RAK' => __( 'Ras Al Khaimah', 'vaporhub' ),
		'FUJ' => __( 'Fujairah', 'vaporhub' ),
	);
	return $states;
}
add_filter( 'woocommerce_states', 'vh_uae_states' );

/**
 * Label the state field "Emirate" and make it required for the UAE.
 *
 * @param array $locale Locale.
 * @return array
 */
function vh_uae_locale( $locale ) {
	$locale['AE']['state'] = array(
		'label'    => __( 'Emirate', 'vaporhub' ),
		'required' => true,
	);
	$locale['AE']['postcode'] = array(
		'required' => false,
		'hidden'   => true,
	);
	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'vh_uae_locale' );

/**
 * When free delivery is unlocked, hide the paid delivery options (keep pickup).
 *
 * @param array $rates Rates.
 * @return array
 */
function vh_hide_paid_when_free( $rates ) {
	$free = array();
	foreach ( $rates as $id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			$free[ $id ] = $rate;
		}
	}
	if ( ! $free ) {
		return $rates;
	}
	foreach ( $rates as $id => $rate ) {
		if ( in_array( $rate->method_id, array( 'local_pickup', 'pickup_location' ), true ) ) {
			$free[ $id ] = $rate;
		}
	}
	return $free;
}
add_filter( 'woocommerce_package_rates', 'vh_hide_paid_when_free', 100 );

/**
 * Lowest "free shipping" minimum amount set in WooCommerce > Settings > Shipping.
 *
 * @return float 0 when not set.
 */
function vh_free_shipping_min() {
	static $min = null;
	if ( null !== $min ) {
		return $min;
	}
	$min = 0.0;
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return $min;
	}
	$zones   = WC_Shipping_Zones::get_zones();
	$amounts = array();
	foreach ( $zones as $zone ) {
		foreach ( $zone['shipping_methods'] as $method ) {
			if ( 'free_shipping' === $method->id && 'yes' === $method->enabled && in_array( $method->requires, array( 'min_amount', 'either' ), true ) && (float) $method->min_amount > 0 ) {
				$amounts[] = (float) $method->min_amount;
			}
		}
	}
	if ( $amounts ) {
		$min = min( $amounts );
	}
	return $min;
}

/**
 * "Add AED X more for free delivery" bar.
 *
 * @return string
 */
function vh_free_shipping_bar() {
	if ( ! vh_opt( 'vh_free_ship_bar' ) || ! WC()->cart ) {
		return '';
	}
	$min = vh_free_shipping_min();
	if ( $min <= 0 ) {
		return '';
	}
	$total = (float) WC()->cart->get_displayed_subtotal();
	$pct   = min( 100, round( $total / $min * 100 ) );
	if ( $total >= $min ) {
		$msg = esc_html__( 'You have unlocked free delivery!', 'vaporhub' );
	} else {
		/* translators: %s: amount */
		$msg = sprintf( esc_html__( 'Add %s more to get free delivery.', 'vaporhub' ), wp_kses_post( wc_price( $min - $total ) ) );
	}
	return '<div class="vh-freeship"><p class="vh-freeship__text">' . vh_icon( 'truck', 18 ) . '<span>' . $msg . '</span></p><div class="vh-freeship__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></div></div>';
}

/* ---------------------------------------------------------------------------
 * Header cart.
 * ------------------------------------------------------------------------ */

/**
 * Header cart button.
 *
 * @return string
 */
function vh_header_cart_button() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$total = WC()->cart ? WC()->cart->get_cart_subtotal() : '';
	return sprintf(
		'<a class="vh-cart-btn" href="%1$s" data-vh-open="cart" aria-label="%2$s">%3$s<span class="vh-cart-btn__count">%4$d</span><span class="vh-cart-btn__total">%5$s</span></a>',
		esc_url( wc_get_cart_url() ),
		esc_attr__( 'Cart', 'vaporhub' ),
		vh_icon( 'cart', 24 ),
		(int) $count,
		wp_kses_post( $total )
	);
}

/**
 * Refresh header cart via fragments.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function vh_cart_fragments( $fragments ) {
	$fragments['a.vh-cart-btn']        = vh_header_cart_button();
	$count                             = WC()->cart->get_cart_contents_count();
	$fragments['span.vh-mbar__count']  = '<span class="vh-mbar__count">' . (int) $count . '</span>';
	$fragments['div.vh-drawer-freeship'] = '<div class="vh-drawer-freeship">' . vh_free_shipping_bar() . '</div>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'vh_cart_fragments' );

/* ---------------------------------------------------------------------------
 * Page wrappers and shop layout.
 * ------------------------------------------------------------------------ */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Open wrapper.
 */
function vh_wc_wrapper_start() {
	$is_archive = is_shop() || is_product_taxonomy();
	if ( $is_archive ) {
		echo '<div class="vh-page-head"><div class="vh-container">';
		woocommerce_breadcrumb();
		echo '<h1 class="vh-page-head__title">' . esc_html( woocommerce_page_title( false ) ) . '</h1>';
		echo '<div class="vh-page-head__desc">';
		woocommerce_taxonomy_archive_description();
		woocommerce_product_archive_description();
		echo '</div>';
		echo '</div></div>';
	}
	$has_filters = $is_archive && is_active_sidebar( 'shop-sidebar' );
	echo '<div class="vh-container vh-shop-wrap' . ( $has_filters ? ' vh-has-filters' : '' ) . '">';
	if ( $has_filters ) {
		echo '<aside class="vh-shop-sidebar" id="vh-filters" aria-label="' . esc_attr__( 'Filters', 'vaporhub' ) . '">';
		echo '<div class="vh-shop-sidebar__head"><strong>' . esc_html__( 'Filters', 'vaporhub' ) . '</strong><button type="button" class="vh-icon-btn" data-vh-close aria-label="' . esc_attr__( 'Close filters', 'vaporhub' ) . '">' . vh_icon( 'close', 22 ) . '</button></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		dynamic_sidebar( 'shop-sidebar' );
		echo '</aside>';
	}
	echo '<main id="main" class="vh-shop-main">';
	if ( is_product() ) {
		woocommerce_breadcrumb();
	}
}
add_action( 'woocommerce_before_main_content', 'vh_wc_wrapper_start', 10 );

/**
 * Close wrapper.
 */
function vh_wc_wrapper_end() {
	echo '</main></div>';
}
add_action( 'woocommerce_after_main_content', 'vh_wc_wrapper_end', 10 );

/**
 * Breadcrumb markup.
 *
 * @param array $args Args.
 * @return array
 */
function vh_breadcrumb_args( $args ) {
	$args['delimiter']   = '<span class="vh-bc-sep" aria-hidden="true">/</span>';
	$args['wrap_before'] = '<nav class="woocommerce-breadcrumb vh-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'vaporhub' ) . '">';
	return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'vh_breadcrumb_args' );

/**
 * Toolbar above the product grid: Filters button, result count, sorting.
 */
function vh_toolbar_open() {
	echo '<div class="vh-toolbar">';
	if ( is_active_sidebar( 'shop-sidebar' ) ) {
		echo '<button type="button" class="vh-btn vh-btn--outline vh-btn--sm vh-toolbar__filters" data-vh-open="filters">' . vh_icon( 'filter', 18 ) . esc_html__( 'Filters', 'vaporhub' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_before_shop_loop', 'vh_toolbar_open', 15 );

/**
 * Close toolbar.
 */
function vh_toolbar_close() {
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'vh_toolbar_close', 35 );

/**
 * Products per row.
 *
 * @return int
 */
function vh_loop_columns() {
	return max( 2, min( 5, absint( vh_opt( 'vh_shop_columns' ) ) ) );
}
add_filter( 'loop_shop_columns', 'vh_loop_columns', 20 );

/**
 * Products per page.
 *
 * @return int
 */
function vh_loop_per_page() {
	return max( 4, absint( vh_opt( 'vh_shop_per_page' ) ) );
}
add_filter( 'loop_shop_per_page', 'vh_loop_per_page', 20 );

/**
 * Related products: 4.
 *
 * @param array $args Args.
 * @return array
 */
function vh_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'vh_related_args' );

/* ---------------------------------------------------------------------------
 * Product cards.
 * ------------------------------------------------------------------------ */

remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );

/**
 * Badges for a product.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function vh_product_badges( $product ) {
	$out = '';
	if ( ! $product->is_in_stock() ) {
		$out .= '<span class="vh-badge vh-badge--muted">' . esc_html__( 'Sold out', 'vaporhub' ) . '</span>';
	} elseif ( $product->is_on_sale() ) {
		$pct = 0;
		if ( $product->is_type( 'variable' ) ) {
			$regular = (float) $product->get_variation_regular_price( 'max' );
			$sale    = (float) $product->get_variation_sale_price( 'min' );
		} else {
			$regular = (float) $product->get_regular_price();
			$sale    = (float) $product->get_sale_price();
		}
		if ( $regular > 0 && $sale > 0 ) {
			$pct = round( ( $regular - $sale ) / $regular * 100 );
		}
		$out .= '<span class="vh-badge vh-badge--sale">' . ( $pct > 0 ? '-' . (int) $pct . '%' : esc_html__( 'Sale', 'vaporhub' ) ) . '</span>';
	}
	$custom = $product->get_meta( '_vh_badge' );
	if ( $custom ) {
		$out .= '<span class="vh-badge">' . esc_html( $custom ) . '</span>';
	}
	return $out ? '<div class="vh-badges">' . $out . '</div>' : '';
}

/**
 * First brand name for a product.
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function vh_product_brand( $product_id ) {
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return null;
	}
	$terms = get_the_terms( $product_id, 'product_brand' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/**
 * Card image, badges and start of the card body.
 */
function vh_loop_media() {
	global $product;
	$link = get_permalink( $product->get_id() );
	echo '<div class="vh-card__media"><a href="' . esc_url( $link ) . '" class="vh-card__img" tabindex="-1" aria-hidden="true">';
	echo woocommerce_get_product_thumbnail( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</a>' . vh_product_badges( $product ) . '</div><div class="vh-card__body">'; // phpcs:ignore WordPress.Security.EscapeOutput
	$brand = vh_product_brand( $product->get_id() );
	if ( $brand ) {
		echo '<span class="vh-card__brand">' . esc_html( $brand->name ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'vh_loop_media', 10 );

/**
 * Card title.
 */
function vh_loop_title() {
	global $product;
	echo '<h3 class="woocommerce-loop-product__title vh-card__title"><a href="' . esc_url( get_permalink( $product->get_id() ) ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
}
add_action( 'woocommerce_shop_loop_item_title', 'vh_loop_title', 10 );

/**
 * Close card body after the button.
 */
function vh_loop_body_close() {
	echo '</div>';
}
add_action( 'woocommerce_after_shop_loop_item', 'vh_loop_body_close', 20 );

/* ---------------------------------------------------------------------------
 * Single product page.
 * ------------------------------------------------------------------------ */

/**
 * Brand above the title.
 */
function vh_single_brand() {
	global $product;
	$brand = vh_product_brand( $product->get_id() );
	if ( $brand ) {
		echo '<a class="vh-single-brand" href="' . esc_url( get_term_link( $brand ) ) . '">' . esc_html( $brand->name ) . '</a>';
	}
}
add_action( 'woocommerce_single_product_summary', 'vh_single_brand', 4 );

/**
 * Badges on the main image.
 */
function vh_single_badges() {
	global $product;
	echo vh_product_badges( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
}
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
add_action( 'woocommerce_before_single_product_summary', 'vh_single_badges', 10 );

/**
 * WhatsApp order button, trust points, free delivery bar and nicotine warning.
 */
function vh_single_extras() {
	global $product;
	if ( vh_opt( 'vh_product_whatsapp' ) && vh_opt( 'vh_whatsapp' ) ) {
		/* translators: 1: product name, 2: product link */
		$msg = sprintf( __( "Hi, I'd like to order: %1\$s\n%2\$s", 'vaporhub' ), $product->get_name(), get_permalink( $product->get_id() ) );
		printf(
			'<a class="vh-btn vh-btn--whatsapp vh-btn--block" href="%1$s" target="_blank" rel="noopener">%2$s<span>%3$s</span></a>',
			esc_url( vh_whatsapp_url( $msg ) ),
			vh_icon( 'whatsapp', 20 ), // phpcs:ignore WordPress.Security.EscapeOutput
			esc_html( vh_opt( 'vh_product_whatsapp_label' ) )
		);
	}
	$trust = array_filter( array( vh_opt( 'vh_trust1' ), vh_opt( 'vh_trust2' ), vh_opt( 'vh_trust3' ) ) );
	if ( $trust ) {
		$icons = array( 'truck', 'cash', 'shield' );
		echo '<ul class="vh-trust">';
		$i = 0;
		foreach ( $trust as $t ) {
			echo '<li>' . vh_icon( $icons[ $i % 3 ], 18 ) . '<span>' . esc_html( $t ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			$i++;
		}
		echo '</ul>';
	}
	echo vh_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput
	$warning = vh_opt( 'vh_nicotine_warning' );
	if ( $warning ) {
		echo '<p class="vh-nicotine">' . esc_html( $warning ) . '</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'vh_single_extras', 35 );

/**
 * "Delivery & Returns" tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function vh_product_tabs( $tabs ) {
	if ( vh_opt( 'vh_delivery_tab_enable' ) ) {
		$tabs['vh_delivery'] = array(
			'title'    => vh_opt( 'vh_delivery_tab_title' ),
			'priority' => 40,
			'callback' => function () {
				echo '<h2>' . esc_html( vh_opt( 'vh_delivery_tab_title' ) ) . '</h2>';
				echo wp_kses_post( wpautop( vh_opt( 'vh_delivery_tab_text' ) ) );
			},
		);
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'vh_product_tabs' );

/* ---------------------------------------------------------------------------
 * Cart and checkout.
 * ------------------------------------------------------------------------ */

/**
 * Free delivery bar on the cart page.
 */
function vh_cart_freeship() {
	echo vh_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_before_cart', 'vh_cart_freeship', 5 );
add_action( 'woocommerce_before_checkout_form', 'vh_cart_freeship', 5 );

/**
 * 18+ tick box at checkout.
 */
function vh_checkout_age_field() {
	if ( ! vh_opt( 'vh_checkout_age_check' ) ) {
		return;
	}
	$checked = ! empty( $_POST['vh_age_confirm'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	echo '<p class="form-row vh-age-confirm validate-required"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="vh_age_confirm" value="1" ' . checked( $checked, true, false ) . '> <span>' . esc_html( vh_opt( 'vh_checkout_age_label' ) ) . '&nbsp;<abbr class="required" title="' . esc_attr__( 'required', 'vaporhub' ) . '">*</abbr></span></label></p>';
}
add_action( 'woocommerce_review_order_before_submit', 'vh_checkout_age_field', 9 );

/**
 * Validate the 18+ tick box.
 */
function vh_checkout_age_validate() {
	if ( vh_opt( 'vh_checkout_age_check' ) && empty( $_POST['vh_age_confirm'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		wc_add_notice( esc_html__( 'Please confirm that you are 18 years of age or older.', 'vaporhub' ), 'error' );
	}
}
add_action( 'woocommerce_checkout_process', 'vh_checkout_age_validate' );

/**
 * Save the confirmation on the order.
 *
 * @param WC_Order $order Order.
 */
function vh_checkout_age_save( $order ) {
	if ( ! empty( $_POST['vh_age_confirm'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->update_meta_data( '_vh_age_confirmed', 'yes' );
	}
}
add_action( 'woocommerce_checkout_create_order', 'vh_checkout_age_save' );

/**
 * Show the confirmation in the admin order screen.
 *
 * @param WC_Order $order Order.
 */
function vh_admin_order_age( $order ) {
	if ( 'yes' === $order->get_meta( '_vh_age_confirmed' ) ) {
		echo '<p><strong>' . esc_html__( '18+ confirmed at checkout:', 'vaporhub' ) . '</strong> ' . esc_html__( 'Yes', 'vaporhub' ) . '</p>';
	}
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'vh_admin_order_age' );

/* ---------------------------------------------------------------------------
 * Admin: "Badge" field on products.
 * ------------------------------------------------------------------------ */

/**
 * Field.
 */
function vh_badge_field() {
	woocommerce_wp_text_input(
		array(
			'id'          => '_vh_badge',
			'label'       => __( 'Badge label', 'vaporhub' ),
			'placeholder' => __( 'e.g. Hot, New, Limited', 'vaporhub' ),
			'desc_tip'    => true,
			'description' => __( 'Optional label shown on the product image. Sale percentages are added automatically.', 'vaporhub' ),
		)
	);
}
add_action( 'woocommerce_product_options_general_product_data', 'vh_badge_field' );

/**
 * Save field.
 *
 * @param WC_Product $product Product.
 */
function vh_badge_save( $product ) {
	if ( isset( $_POST['_vh_badge'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$product->update_meta_data( '_vh_badge', sanitize_text_field( wp_unslash( $_POST['_vh_badge'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
}
add_action( 'woocommerce_admin_process_product_object', 'vh_badge_save' );

/* ---------------------------------------------------------------------------
 * Product query helper for homepage carousels.
 * ------------------------------------------------------------------------ */

/**
 * Render a product carousel.
 *
 * @param array  $query_args wc_get_products() args.
 * @param string $title      Title.
 * @param string $link       "View all" link.
 * @param string $class      Extra section class.
 */
function vh_product_carousel( $query_args, $title, $link = '', $class = '' ) {
	$defaults = array(
		'status'     => 'publish',
		'limit'      => max( 4, absint( vh_opt( 'vh_home_products_count' ) ) ),
		'visibility' => 'catalog',
		'return'     => 'ids',
	);
	$ids      = wc_get_products( array_merge( $defaults, $query_args ) );
	if ( ! $ids ) {
		return;
	}
	$GLOBALS['vh_carousel_ids'] = $ids;
	echo '<section class="vh-section vh-products-section ' . esc_attr( $class ) . '"><div class="vh-container">';
	vh_section_head( $title, $link );
	echo '<div class="vh-carousel" data-vh-carousel>';
	echo '<button type="button" class="vh-carousel__nav vh-carousel__prev" aria-label="' . esc_attr__( 'Previous', 'vaporhub' ) . '">' . vh_icon( 'left', 22 ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<ul class="products vh-carousel__track">';
	foreach ( $ids as $id ) {
		$post_object = get_post( $id );
		setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
		wc_get_template_part( 'content', 'product' );
	}
	wp_reset_postdata();
	echo '</ul>';
	echo '<button type="button" class="vh-carousel__nav vh-carousel__next" aria-label="' . esc_attr__( 'Next', 'vaporhub' ) . '">' . vh_icon( 'right', 22 ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div></div></section>';
}
