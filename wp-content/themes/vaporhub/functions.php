<?php
/**
 * Vapor Hub theme bootstrap.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

define( 'VH_VERSION', '1.0.4' );
define( 'VH_DIR', get_template_directory() );
define( 'VH_URI', get_template_directory_uri() );

require VH_DIR . '/inc/defaults.php';
require VH_DIR . '/inc/helpers.php';
require VH_DIR . '/inc/setup.php';
require VH_DIR . '/inc/customizer.php';
require VH_DIR . '/inc/shortcodes.php';
require VH_DIR . '/inc/contact-form.php';
require VH_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require VH_DIR . '/inc/woocommerce.php';
}

if ( is_admin() ) {
	require VH_DIR . '/inc/demo-import.php';
}
