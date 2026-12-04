<?php
/**
 * Theme setup: supports, menus, widget areas, scripts and styles.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function vh_setup() {
	load_theme_textdomain( 'vaporhub', VH_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_editor_style( array( 'assets/css/editor.css' ) );

	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Green', 'vaporhub' ), 'slug' => 'vh-green', 'color' => '#338861' ),
			array( 'name' => __( 'Dark green', 'vaporhub' ), 'slug' => 'vh-dark', 'color' => '#1F5C40' ),
			array( 'name' => __( 'Deep green', 'vaporhub' ), 'slug' => 'vh-deep', 'color' => '#133D2B' ),
			array( 'name' => __( 'Mint', 'vaporhub' ), 'slug' => 'vh-mint', 'color' => '#EAF6EF' ),
			array( 'name' => __( 'Coral', 'vaporhub' ), 'slug' => 'vh-coral', 'color' => '#E8553D' ),
			array( 'name' => __( 'Text', 'vaporhub' ), 'slug' => 'vh-text', 'color' => '#18241D' ),
			array( 'name' => __( 'White', 'vaporhub' ), 'slug' => 'white', 'color' => '#FFFFFF' ),
		)
	);

	register_nav_menus(
		array(
			'primary'      => __( 'Main menu (header)', 'vaporhub' ),
			'footer_shop'  => __( 'Footer: Shop column', 'vaporhub' ),
			'footer_help'  => __( 'Footer: Help column', 'vaporhub' ),
			'footer_legal' => __( 'Footer: bottom legal links', 'vaporhub' ),
		)
	);

	add_image_size( 'vh-card', 600, 600, true );
	add_image_size( 'vh-banner', 960, 440, true );
	add_image_size( 'vh-hero', 1920, 760, true );
	add_image_size( 'vh-hero-mobile', 800, 1000, true );
}
add_action( 'after_setup_theme', 'vh_setup' );

/**
 * Content width for embeds.
 */
function vh_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'vh_content_width', 0 );

/**
 * Widget areas.
 */
function vh_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog sidebar', 'vaporhub' ),
			'id'            => 'blog-sidebar',
			'description'   => __( 'Shown next to blog posts.', 'vaporhub' ),
			'before_widget' => '<section id="%1$s" class="vh-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="vh-widget__title">',
			'after_title'   => '</h3>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (shop and category pages)', 'vaporhub' ),
			'id'            => 'shop-sidebar',
			'description'   => __( 'Filters shown next to products. On phones they open from a "Filters" button.', 'vaporhub' ),
			'before_widget' => '<section id="%1$s" class="vh-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="vh-widget__title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'vh_widgets_init' );

/**
 * Styles and scripts.
 */
function vh_assets() {
	$css_ver = VH_VERSION . '.' . filemtime( VH_DIR . '/assets/css/main.css' );
	$js_ver  = VH_VERSION . '.' . filemtime( VH_DIR . '/assets/js/main.js' );

	wp_enqueue_style( 'vaporhub', VH_URI . '/assets/css/main.css', array(), $css_ver );
	wp_add_inline_style( 'vaporhub', vh_inline_css() );

	wp_enqueue_script( 'vaporhub', VH_URI . '/assets/js/main.js', array(), $js_ver, true );
	wp_localize_script(
		'vaporhub',
		'vhSettings',
		array(
			'ageEnabled' => (bool) vh_opt( 'vh_age_enable' ),
			'ageDays'    => absint( vh_opt( 'vh_age_days' ) ),
			'ageExit'    => esc_url_raw( vh_opt( 'vh_age_exit_url' ) ),
			'heroAuto'   => (bool) vh_opt( 'vh_hero_autoplay' ),
			'heroSpeed'  => max( 3, absint( vh_opt( 'vh_hero_speed' ) ) ) * 1000,
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! ( function_exists( 'is_product' ) && is_product() ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'vh_assets' );

/**
 * Preload the two theme fonts.
 */
function vh_preload_fonts() {
	foreach ( array( 'montserrat-latin.woff2', 'inter-latin.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( VH_URI . '/assets/fonts/' . $font )
		);
	}
	printf( '<meta name="theme-color" content="%s">' . "\n", esc_attr( vh_opt( 'vh_color_primary' ) ) );
}
add_action( 'wp_head', 'vh_preload_fonts', 2 );

/**
 * CSS variables from the Customizer colours, plus @font-face with the real theme URL.
 *
 * @return string
 */
function vh_inline_css() {
	$fonts = VH_URI . '/assets/fonts/';
	$css   = '@font-face{font-family:"Montserrat";src:url("' . esc_url( $fonts . 'montserrat-latin.woff2' ) . '") format("woff2");font-weight:100 900;font-display:swap}';
	$css  .= '@font-face{font-family:"Inter";src:url("' . esc_url( $fonts . 'inter-latin.woff2' ) . '") format("woff2");font-weight:100 900;font-display:swap}';
	$css  .= ':root{';
	$css  .= '--vh-primary:' . sanitize_hex_color( vh_opt( 'vh_color_primary' ) ) . ';';
	$css  .= '--vh-dark:' . sanitize_hex_color( vh_opt( 'vh_color_dark' ) ) . ';';
	$css  .= '--vh-deep:' . sanitize_hex_color( vh_opt( 'vh_color_deep' ) ) . ';';
	$css  .= '--vh-accent:' . sanitize_hex_color( vh_opt( 'vh_color_accent' ) ) . ';';
	$css  .= '--vh-mint:' . sanitize_hex_color( vh_opt( 'vh_color_mint' ) ) . ';';
	$css  .= '}';
	return $css;
}

/**
 * Body classes for layout options.
 *
 * @param array $classes Classes.
 * @return array
 */
function vh_body_classes( $classes ) {
	if ( vh_opt( 'vh_sticky_header' ) ) {
		$classes[] = 'vh-sticky';
	}
	if ( vh_opt( 'vh_mobile_bar' ) ) {
		$classes[] = 'vh-has-mobile-bar';
	}
	return $classes;
}
add_filter( 'body_class', 'vh_body_classes' );

/**
 * Shorter excerpts for blog cards.
 *
 * @return int
 */
function vh_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'vh_excerpt_length' );

/**
 * Simple fallback for the main menu when no menu is assigned yet.
 */
function vh_menu_fallback() {
	echo '<ul class="vh-menu">';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vaporhub' ) . '</a></li>';
	if ( taxonomy_exists( 'product_cat' ) ) {
		$cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'number'     => 6,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! is_wp_error( $cats ) ) {
			foreach ( $cats as $cat ) {
				echo '<li class="menu-item"><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
			}
		}
	}
	echo '</ul>';
}

/**
 * Show the "Vapor Hub Setup" notice once after the theme is switched on.
 */
function vh_after_switch_theme() {
	update_option( 'vh_show_setup_notice', 1 );
}
add_action( 'after_switch_theme', 'vh_after_switch_theme' );

/**
 * Remove the WordPress emoji script and styles (modern browsers show emoji natively; saves a request).
 */
function vh_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'vh_disable_emoji' );
