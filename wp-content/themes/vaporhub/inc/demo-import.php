<?php
/**
 * One-click demo setup: Appearance > Vapor Hub Setup.
 *
 * Imports demo categories, brands, products, pages, menus, shop filters,
 * delivery zones and theme images, and sets WooCommerce up for the UAE.
 * It runs in small steps so it also works on shared hosting with short
 * time limits. Running it again skips anything that already exists.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin menu.
 */
function vh_demo_menu() {
	add_theme_page( __( 'Vapor Hub Setup', 'vaporhub' ), __( 'Vapor Hub Setup', 'vaporhub' ), 'manage_options', 'vaporhub-setup', 'vh_demo_page' );
}
add_action( 'admin_menu', 'vh_demo_menu' );

/**
 * Notice after the theme is activated.
 */
function vh_demo_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_option( 'vh_show_setup_notice' ) || get_option( 'vh_demo_imported' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_vaporhub-setup' === $screen->id ) {
		return;
	}
	printf(
		'<div class="notice notice-success"><p><strong>%1$s</strong> %2$s</p><p><a class="button button-primary" href="%3$s">%4$s</a></p></div>',
		esc_html__( 'Vapor Hub theme is active.', 'vaporhub' ),
		esc_html__( 'Next step: set up the demo shop (products, pages, menus and settings) in one click.', 'vaporhub' ),
		esc_url( admin_url( 'themes.php?page=vaporhub-setup' ) ),
		esc_html__( 'Open Vapor Hub Setup', 'vaporhub' )
	);
}
add_action( 'admin_notices', 'vh_demo_notice' );

/**
 * Read the demo data file.
 *
 * @return array
 */
function vh_demo_data() {
	static $data = null;
	if ( null === $data ) {
		$json = file_get_contents( VH_DIR . '/demo/data.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$data = json_decode( $json, true );
	}
	return $data;
}

/**
 * Pages created by the importer.
 *
 * @return array slug => [title, file]
 */
function vh_demo_pages() {
	return array(
		'home'                 => array( __( 'Home', 'vaporhub' ), 'home' ),
		'about-us'             => array( __( 'About Us', 'vaporhub' ), 'about-us' ),
		'contact-us'           => array( __( 'Contact Us', 'vaporhub' ), 'contact-us' ),
		'store-location'       => array( __( 'Store Location', 'vaporhub' ), 'store-location' ),
		'faq'                  => array( __( 'FAQ', 'vaporhub' ), 'faq' ),
		'shipping-returns'     => array( __( 'Shipping & Returns', 'vaporhub' ), 'shipping-returns' ),
		'privacy-policy'       => array( __( 'Privacy Policy', 'vaporhub' ), 'privacy-policy' ),
		'terms-and-conditions' => array( __( 'Terms & Conditions', 'vaporhub' ), 'terms-and-conditions' ),
		'offers'               => array( __( 'Offers', 'vaporhub' ), 'offers' ),
		'brands'               => array( __( 'Brands', 'vaporhub' ), 'brands' ),
		'blog'                 => array( __( 'Blog', 'vaporhub' ), '' ),
	);
}

/**
 * Setup page.
 */
function vh_demo_page() {
	$has_wc   = class_exists( 'WooCommerce' );
	$imported = get_option( 'vh_demo_imported' );
	$count    = count( vh_demo_product_ids() );
	?>
	<div class="wrap vh-setup">
		<h1><?php esc_html_e( 'Vapor Hub Setup', 'vaporhub' ); ?></h1>
		<style>
			.vh-setup .card{max-width:760px;padding:20px 24px;border-radius:10px}
			.vh-setup ol li{margin-bottom:6px}
			.vh-progress{height:14px;background:#e4efe8;border-radius:99px;overflow:hidden;margin:14px 0 8px}
			.vh-progress span{display:block;height:100%;width:0;background:#338861;transition:width .3s}
			.vh-log{font-family:monospace;background:#f6f7f7;padding:10px 12px;max-height:200px;overflow:auto;border-radius:6px}
			.vh-setup .button-hero{background:#338861;border-color:#2a7050}
			.vh-danger{border-left:4px solid #d63638}
		</style>

		<?php if ( ! $has_wc ) : ?>
			<div class="card vh-danger">
				<h2><?php esc_html_e( 'Step 1: Install WooCommerce first', 'vaporhub' ); ?></h2>
				<p><?php esc_html_e( 'The shop needs the free WooCommerce plugin. Click the button, then click "Install Now" and "Activate" on the WooCommerce card. Come back to this page afterwards.', 'vaporhub' ); ?></p>
				<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ); ?>"><?php esc_html_e( 'Install WooCommerce', 'vaporhub' ); ?></a></p>
			</div>
		<?php else : ?>
			<div class="card">
				<h2><?php esc_html_e( 'Import the demo shop', 'vaporhub' ); ?></h2>
				<p><?php esc_html_e( 'This adds everything you need to see the finished design. All of it can be edited or deleted later.', 'vaporhub' ); ?></p>
				<ol>
					<li><?php esc_html_e( 'Shop settings for the UAE: AED currency, emirate dropdown, Cash on Delivery, delivery zones and fees.', 'vaporhub' ); ?></li>
					<li><?php esc_html_e( '9 product categories, 6 demo brands with logos and 24 demo products with images.', 'vaporhub' ); ?></li>
					<li><?php esc_html_e( 'Pages: Home, About Us, Contact Us, Store Location, FAQ, Shipping & Returns, Privacy Policy, Terms & Conditions, Offers, Brands and Blog.', 'vaporhub' ); ?></li>
					<li><?php esc_html_e( 'Header and footer menus, shop filters, slider and banner images, logo and site icon.', 'vaporhub' ); ?></li>
				</ol>
				<?php if ( $imported ) : ?>
					<p><strong><?php esc_html_e( 'The demo has already been imported.', 'vaporhub' ); ?></strong> <?php esc_html_e( 'Running it again only adds anything that is missing.', 'vaporhub' ); ?></p>
				<?php endif; ?>
				<p><button type="button" class="button button-primary button-hero" id="vh-import"><?php echo $imported ? esc_html__( 'Run setup again', 'vaporhub' ) : esc_html__( 'Import demo shop', 'vaporhub' ); ?></button></p>
				<div id="vh-import-status" hidden>
					<div class="vh-progress"><span></span></div>
					<p id="vh-import-msg"></p>
					<div class="vh-log" id="vh-import-log"></div>
				</div>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'After importing', 'vaporhub' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=vh_panel' ) ); ?>"><?php esc_html_e( 'Appearance > Customize > Vapor Hub Theme', 'vaporhub' ); ?></a> — <?php esc_html_e( 'phone, WhatsApp, address, slider, banners, colours, age popup.', 'vaporhub' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><?php esc_html_e( 'Products', 'vaporhub' ); ?></a> — <?php esc_html_e( 'replace demo products with real ones.', 'vaporhub' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Pages', 'vaporhub' ); ?></a> — <?php esc_html_e( 'edit About, FAQ, Shipping & Returns, Privacy and Terms.', 'vaporhub' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Appearance > Menus', 'vaporhub' ); ?></a> — <?php esc_html_e( 'change the header and footer links.', 'vaporhub' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) ); ?>"><?php esc_html_e( 'WooCommerce > Settings > Site visibility', 'vaporhub' ); ?></a> — <?php esc_html_e( 'visitors see a "Coming soon" page until you choose "Live". You see the full site while logged in.', 'vaporhub' ); ?></li>
				</ul>
			</div>

			<div class="card vh-danger">
				<h2><?php esc_html_e( 'Remove demo products', 'vaporhub' ); ?></h2>
				<?php /* translators: %d: number of products */ ?>
				<p><?php echo esc_html( sprintf( __( 'Demo products found: %d. Removing them also deletes their demo images. Your own products are never touched. Pages, menus and settings stay.', 'vaporhub' ), $count ) ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all demo products? This cannot be undone.', 'vaporhub' ) ); ?>');">
					<input type="hidden" name="action" value="vh_remove_demo">
					<?php wp_nonce_field( 'vh_remove_demo' ); ?>
					<p><label><input type="checkbox" name="vh_terms" value="1"> <?php esc_html_e( 'Also delete the demo brands and any demo category that has no products left', 'vaporhub' ); ?></label></p>
					<p><button type="submit" class="button" <?php disabled( 0 === $count ); ?>><?php esc_html_e( 'Remove demo products', 'vaporhub' ); ?></button></p>
				</form>
				<?php if ( isset( $_GET['vh_removed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
					<p><strong><?php esc_html_e( 'Demo products removed.', 'vaporhub' ); ?></strong></p>
				<?php endif; ?>
			</div>

			<script>
			(function(){
				var btn = document.getElementById('vh-import');
				if (!btn) { return; }
				var box = document.getElementById('vh-import-status');
				var bar = box.querySelector('.vh-progress span');
				var msg = document.getElementById('vh-import-msg');
				var log = document.getElementById('vh-import-log');
				var nonce = <?php echo wp_json_encode( wp_create_nonce( 'vh_demo_import' ) ); ?>;
				function run(step, offset) {
					var body = new FormData();
					body.append('action', 'vh_demo_step');
					body.append('nonce', nonce);
					body.append('step', step);
					body.append('offset', offset);
					fetch(ajaxurl, { method: 'POST', body: body, credentials: 'same-origin' })
						.then(function (r) { return r.json(); })
						.then(function (res) {
							if (!res || !res.success) {
								msg.textContent = 'Error: ' + (res && res.data ? res.data : 'unknown error') + '. Click the button to try again; finished steps are skipped.';
								btn.disabled = false;
								return;
							}
							var d = res.data;
							log.innerHTML += d.message + '<br>';
							log.scrollTop = log.scrollHeight;
							bar.style.width = d.progress + '%';
							if (d.next) {
								msg.textContent = 'Working… ' + d.progress + '%';
								run(d.next, d.offset || 0);
							} else {
								msg.innerHTML = '<strong>Done!</strong> <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">View the website</a>';
								btn.disabled = false;
							}
						})
						.catch(function (e) {
							msg.textContent = 'The server took too long or stopped. Click the button again to continue. (' + e + ')';
							btn.disabled = false;
						});
				}
				btn.addEventListener('click', function () {
					btn.disabled = true;
					box.hidden = false;
					msg.textContent = 'Starting…';
					run('settings', 0);
				});
			})();
			</script>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * IDs of demo products.
 *
 * @return int[]
 */
function vh_demo_product_ids() {
	if ( ! post_type_exists( 'product' ) ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_vh_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
		)
	);
}

/**
 * AJAX step runner.
 */
function vh_demo_ajax_step() {
	check_ajax_referer( 'vh_demo_import', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'Permission denied' );
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( 'WooCommerce is not active' );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}
	wp_raise_memory_limit( 'admin' );
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$step   = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$data   = vh_demo_data();
	$chunk  = 3;
	$total  = count( $data['products'] );

	try {
		switch ( $step ) {
			case 'settings':
				vh_demo_settings();
				wp_send_json_success( array( 'message' => 'Shop settings, delivery zones and Cash on Delivery set up.', 'next' => 'terms', 'progress' => 8 ) );
				break;
			case 'terms':
				vh_demo_terms();
				wp_send_json_success( array( 'message' => 'Categories, brands and product options created.', 'next' => 'products', 'offset' => 0, 'progress' => 22 ) );
				break;
			case 'products':
				$done = vh_demo_products( $offset, $chunk );
				$next = $offset + $chunk;
				$pct  = 22 + (int) round( min( $next, $total ) / $total * 55 );
				wp_send_json_success(
					array(
						'message'  => $done,
						'next'     => $next < $total ? 'products' : 'pages',
						'offset'   => $next,
						'progress' => $pct,
					)
				);
				break;
			case 'pages':
				vh_demo_create_pages();
				wp_send_json_success( array( 'message' => 'Pages created and homepage set.', 'next' => 'menus', 'progress' => 84 ) );
				break;
			case 'menus':
				vh_demo_menus();
				vh_demo_widgets();
				wp_send_json_success( array( 'message' => 'Menus and shop filters added.', 'next' => 'customizer', 'progress' => 90 ) );
				break;
			case 'customizer':
				vh_demo_customizer();
				wp_send_json_success( array( 'message' => 'Logo, site icon, slider and banner images added.', 'next' => 'finish', 'progress' => 97 ) );
				break;
			case 'finish':
				flush_rewrite_rules();
				update_option( 'vh_demo_imported', time() );
				delete_option( 'vh_show_setup_notice' );
				wc_delete_product_transients();
				wp_send_json_success( array( 'message' => 'All done.', 'next' => '', 'progress' => 100 ) );
				break;
			default:
				wp_send_json_error( 'Unknown step' );
		}
	} catch ( Exception $e ) {
		wp_send_json_error( $e->getMessage() );
	}
}
add_action( 'wp_ajax_vh_demo_step', 'vh_demo_ajax_step' );

/**
 * Add an image from the theme to the Media Library (once).
 *
 * @param string $path  Absolute file path inside the theme.
 * @param string $title Title / alt text.
 * @param string $kind  "product" (removed with demo products), "term" (removed with demo terms) or "site".
 * @return int Attachment ID.
 */
function vh_demo_media( $path, $title, $kind = 'product' ) {
	$map = get_option( 'vh_demo_media', array() );
	$key = basename( $path );
	if ( isset( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
		return (int) $map[ $key ];
	}
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$tmp = wp_tempnam( $key );
	copy( $path, $tmp );
	$file = array(
		'name'     => $key,
		'tmp_name' => $tmp,
	);
	$id = media_handle_sideload( $file, 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		throw new Exception( 'Image upload failed for ' . esc_html( $key ) . ': ' . esc_html( $id->get_error_message() ) );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_vh_demo', $kind );
	$map[ $key ] = $id;
	update_option( 'vh_demo_media', $map, false );
	return (int) $id;
}

/**
 * WordPress and WooCommerce settings for a UAE shop.
 */
function vh_demo_settings() {
	// WordPress.
	update_option( 'blogname', 'Vapor Hub' );
	update_option( 'blogdescription', 'Vape Shop in Dubai with Fast UAE Delivery' );
	update_option( 'timezone_string', 'Asia/Dubai' );
	update_option( 'date_format', 'j F Y' );
	update_option( 'start_of_week', 1 );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'permalink_structure', '/%postname%/' );

	// WooCommerce: store and currency.
	update_option( 'woocommerce_default_country', 'AE:DXB' );
	update_option( 'woocommerce_store_address', 'Shop 00, Example Building' );
	update_option( 'woocommerce_store_address_2', 'Al Example Street' );
	update_option( 'woocommerce_store_city', 'Dubai' );
	update_option( 'woocommerce_store_postcode', '' );
	update_option( 'woocommerce_currency', 'AED' );
	update_option( 'woocommerce_currency_pos', 'left_space' );
	update_option( 'woocommerce_price_thousand_sep', ',' );
	update_option( 'woocommerce_price_decimal_sep', '.' );
	update_option( 'woocommerce_price_num_decimals', 2 );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'AE' ) );
	update_option( 'woocommerce_ship_to_countries', '' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_weight_unit', 'kg' );
	update_option( 'woocommerce_dimension_unit', 'cm' );

	// Shopping experience.
	update_option( 'woocommerce_enable_ajax_add_to_cart', 'yes' );
	update_option( 'woocommerce_cart_redirect_after_add', 'no' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_checkout_company_field', 'hidden' );
	update_option( 'woocommerce_checkout_address_2_field', 'optional' );
	update_option( 'woocommerce_checkout_phone_field', 'required' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_manage_stock', 'yes' );
	update_option( 'woocommerce_notify_low_stock_amount', 5 );
	update_option( 'woocommerce_hide_out_of_stock_items', 'no' );
	update_option( 'woocommerce_email_from_name', 'Vapor Hub' );

	// While the store is not live yet, hide the whole site (not only the shop pages) behind
	// WooCommerce's "Coming soon" page, so visitors and Google never see the demo content.
	// Logged-in admins still see everything. Switch to Live in WooCommerce > Settings > Site visibility.
	if ( 'yes' === get_option( 'woocommerce_coming_soon' ) ) {
		update_option( 'woocommerce_store_pages_only', 'no' );
	}

	// Cash on Delivery on, other offline methods off.
	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'            => 'yes',
			'title'              => 'Cash on delivery',
			'description'        => 'Pay in cash when your order is delivered.',
			'instructions'       => 'Please keep the exact amount ready. Our courier will contact you before delivery.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'no',
		)
	);

	// Product attributes (Flavour, Nicotine strength, Colour).
	$data = vh_demo_data();
	foreach ( $data['attributes'] as $attr ) {
		if ( ! wc_attribute_taxonomy_id_by_name( $attr['slug'] ) ) {
			$res = wc_create_attribute(
				array(
					'name'         => $attr['name'],
					'slug'         => $attr['slug'],
					'type'         => 'select',
					'order_by'     => 'menu_order',
					'has_archives' => false,
				)
			);
			if ( is_wp_error( $res ) ) {
				throw new Exception( esc_html( $res->get_error_message() ) );
			}
		}
	}

	// Delivery zones (only once).
	if ( ! get_option( 'vh_demo_zones' ) ) {
		$dubai = new WC_Shipping_Zone();
		$dubai->set_zone_name( 'Dubai' );
		$dubai->set_zone_order( 1 );
		$dubai->add_location( 'AE:DXB', 'state' );
		$dubai->save();
		$id = $dubai->add_shipping_method( 'flat_rate' );
		update_option( "woocommerce_flat_rate_{$id}_settings", array( 'title' => 'Same-day delivery (Dubai)', 'tax_status' => 'none', 'cost' => '15' ) );
		$id = $dubai->add_shipping_method( 'free_shipping' );
		update_option( "woocommerce_free_shipping_{$id}_settings", array( 'title' => 'Free delivery', 'requires' => 'min_amount', 'min_amount' => '200', 'ignore_discounts' => 'no' ) );
		$id = $dubai->add_shipping_method( 'local_pickup' );
		update_option( "woocommerce_local_pickup_{$id}_settings", array( 'title' => 'Pick up from our Dubai store', 'tax_status' => 'none', 'cost' => '' ) );

		$uae = new WC_Shipping_Zone();
		$uae->set_zone_name( 'Rest of UAE' );
		$uae->set_zone_order( 2 );
		$uae->add_location( 'AE', 'country' );
		$uae->save();
		$id = $uae->add_shipping_method( 'flat_rate' );
		update_option( "woocommerce_flat_rate_{$id}_settings", array( 'title' => 'Standard delivery (1-2 working days)', 'tax_status' => 'none', 'cost' => '25' ) );
		$id = $uae->add_shipping_method( 'free_shipping' );
		update_option( "woocommerce_free_shipping_{$id}_settings", array( 'title' => 'Free delivery', 'requires' => 'min_amount', 'min_amount' => '200', 'ignore_discounts' => 'no' ) );

		update_option( 'vh_demo_zones', 1 );
		WC_Cache_Helper::invalidate_cache_group( 'shipping_zones' );
	}
}

/**
 * Categories, brands and attribute terms.
 */
function vh_demo_terms() {
	$data  = vh_demo_data();
	$order = 0;
	foreach ( $data['categories'] as $cat ) {
		$parent = 0;
		if ( $cat['parent'] ) {
			$p      = get_term_by( 'slug', $cat['parent'], 'product_cat' );
			$parent = $p ? (int) $p->term_id : 0;
		}
		$term = get_term_by( 'slug', $cat['slug'], 'product_cat' );
		if ( $term ) {
			$term_id = (int) $term->term_id;
		} else {
			$res = wp_insert_term(
				$cat['name'],
				'product_cat',
				array(
					'slug'        => $cat['slug'],
					'parent'      => $parent,
					'description' => $cat['desc'],
				)
			);
			if ( is_wp_error( $res ) ) {
				throw new Exception( esc_html( $res->get_error_message() ) );
			}
			$term_id = (int) $res['term_id'];
			update_term_meta( $term_id, '_vh_demo', 1 );
		}
		if ( ! get_term_meta( $term_id, 'thumbnail_id', true ) ) {
			$img = vh_demo_media( VH_DIR . '/demo/images/category-' . $cat['slug'] . '.jpg', $cat['name'], 'term' );
			update_term_meta( $term_id, 'thumbnail_id', $img );
		}
		update_term_meta( $term_id, 'order', $order++ );
	}

	if ( taxonomy_exists( 'product_brand' ) ) {
		foreach ( $data['brands'] as $brand ) {
			$term = get_term_by( 'slug', $brand['slug'], 'product_brand' );
			if ( $term ) {
				$term_id = (int) $term->term_id;
			} else {
				$res = wp_insert_term(
					$brand['name'],
					'product_brand',
					array(
						'slug'        => $brand['slug'],
						'description' => $brand['desc'],
					)
				);
				if ( is_wp_error( $res ) ) {
					throw new Exception( esc_html( $res->get_error_message() ) );
				}
				$term_id = (int) $res['term_id'];
				update_term_meta( $term_id, '_vh_demo', 1 );
			}
			if ( ! get_term_meta( $term_id, 'thumbnail_id', true ) ) {
				$img = vh_demo_media( VH_DIR . '/demo/images/brand-' . $brand['slug'] . '.png', $brand['name'] . ' logo', 'term' );
				update_term_meta( $term_id, 'thumbnail_id', $img );
			}
		}
	}

	// Attribute terms used by the products.
	foreach ( $data['products'] as $p ) {
		foreach ( $p['attributes'] as $a ) {
			$tax = vh_demo_attr_tax( $a['tax'] );
			foreach ( $a['options'] as $opt ) {
				if ( ! term_exists( $opt, $tax ) ) {
					wp_insert_term( $opt, $tax );
				}
			}
		}
	}
}

/**
 * Make sure an attribute taxonomy is registered in this request.
 *
 * @param string $slug Attribute slug.
 * @return string Taxonomy name.
 */
function vh_demo_attr_tax( $slug ) {
	$tax = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy(
			$tax,
			array( 'product' ),
			array(
				'hierarchical' => false,
				'show_ui'      => false,
				'query_var'    => true,
				'rewrite'      => false,
			)
		);
	}
	return $tax;
}

/**
 * Build the product description HTML.
 *
 * @param array $p Product data.
 * @return string
 */
function vh_demo_description( $p ) {
	$html  = '<p>' . esc_html( $p['intro'] ) . '</p>';
	$html .= '<h3>Highlights</h3><ul>';
	foreach ( $p['features'] as $f ) {
		$html .= '<li>' . esc_html( $f ) . '</li>';
	}
	$html .= '</ul><h3>Specifications</h3><table><tbody>';
	foreach ( $p['specs'] as $k => $v ) {
		$html .= '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
	}
	$html .= '</tbody></table>';
	return $html;
}

/**
 * Create a chunk of products.
 *
 * @param int $offset Start.
 * @param int $chunk  How many.
 * @return string Log message.
 */
function vh_demo_products( $offset, $chunk ) {
	$data  = vh_demo_data();
	$items = array_slice( $data['products'], $offset, $chunk );
	$names = array();

	foreach ( $items as $p ) {
		$existing = get_page_by_path( $p['slug'], OBJECT, 'product' );
		if ( $existing ) {
			$names[] = $p['name'] . ' (already there)';
			continue;
		}

		$cat_ids = array();
		foreach ( $p['cats'] as $slug ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $t ) {
				$cat_ids[] = (int) $t->term_id;
			}
		}

		$image   = vh_demo_media( VH_DIR . '/demo/images/product-' . $p['slug'] . '.jpg', $p['name'] );
		$gallery = array();
		foreach ( $p['gallery'] as $i => $g ) {
			$gallery[] = vh_demo_media( VH_DIR . '/demo/images/product-' . $p['slug'] . '-' . ( $i + 2 ) . '.jpg', $p['name'] );
		}

		$variable = 'variable' === $p['type'] && ! empty( $p['attributes'] );
		$product  = $variable ? new WC_Product_Variable() : new WC_Product_Simple();
		$product->set_name( $p['name'] );
		$product->set_slug( $p['slug'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_description( vh_demo_description( $p ) );
		$product->set_short_description( $p['short'] );
		$product->set_sku( $p['sku'] );
		$product->set_category_ids( $cat_ids );
		$product->set_image_id( $image );
		$product->set_gallery_image_ids( $gallery );
		$product->set_featured( ! empty( $p['featured'] ) );
		$product->set_reviews_allowed( true );

		if ( ! $variable ) {
			$product->set_regular_price( $p['price'] );
			if ( '' !== $p['sale'] ) {
				$product->set_sale_price( $p['sale'] );
			}
			$product->set_manage_stock( true );
			$product->set_stock_quantity( (int) $p['stock'] );
		}

		$attrs    = array();
		$defaults = array();
		foreach ( $p['attributes'] as $a ) {
			$tax      = vh_demo_attr_tax( $a['tax'] );
			$term_ids = array();
			foreach ( $a['options'] as $opt ) {
				$t = term_exists( $opt, $tax );
				if ( ! $t ) {
					$t = wp_insert_term( $opt, $tax );
				}
				if ( ! is_wp_error( $t ) ) {
					$term_ids[] = (int) $t['term_id'];
				}
			}
			$attr = new WC_Product_Attribute();
			$attr->set_id( wc_attribute_taxonomy_id_by_name( $tax ) );
			$attr->set_name( $tax );
			$attr->set_options( $term_ids );
			$attr->set_visible( true );
			$attr->set_variation( ! empty( $a['variation'] ) );
			$attrs[] = $attr;
			if ( $term_ids ) {
				$first            = get_term( $term_ids[0], $tax );
				$defaults[ $tax ] = $first->slug;
			}
		}
		if ( $attrs ) {
			$product->set_attributes( $attrs );
		}
		if ( $variable ) {
			$product->set_default_attributes( $defaults );
		}
		$product->update_meta_data( '_vh_demo', '1' );
		if ( ! empty( $p['badge'] ) ) {
			$product->update_meta_data( '_vh_badge', $p['badge'] );
		}
		$id = $product->save();

		if ( $variable ) {
			$a     = $p['attributes'][0];
			$tax   = vh_demo_attr_tax( $a['tax'] );
			$stock = max( 1, (int) floor( $p['stock'] / max( 1, count( $a['options'] ) ) ) );
			foreach ( $a['options'] as $opt ) {
				$term = get_term_by( 'name', $opt, $tax );
				if ( ! $term ) {
					continue;
				}
				$v = new WC_Product_Variation();
				$v->set_parent_id( $id );
				$v->set_attributes( array( $tax => $term->slug ) );
				$v->set_regular_price( $p['price'] );
				if ( '' !== $p['sale'] ) {
					$v->set_sale_price( $p['sale'] );
				}
				$v->set_manage_stock( true );
				$v->set_stock_quantity( $stock );
				$v->set_sku( $p['sku'] . '-' . strtoupper( $term->slug ) );
				$v->update_meta_data( '_vh_demo', '1' );
				$v->save();
			}
			WC_Product_Variable::sync( $id );
		}

		if ( ! empty( $p['brand'] ) && taxonomy_exists( 'product_brand' ) ) {
			$b = get_term_by( 'slug', $p['brand'], 'product_brand' );
			if ( $b ) {
				wp_set_object_terms( $id, array( (int) $b->term_id ), 'product_brand' );
			}
		}
		if ( ! empty( $p['tags'] ) ) {
			wp_set_object_terms( $id, $p['tags'], 'product_tag' );
		}
		$names[] = $p['name'];
	}
	return 'Products: ' . implode( ', ', $names );
}

/**
 * Pages, homepage and WooCommerce pages.
 */
function vh_demo_create_pages() {
	$ids = array();
	foreach ( vh_demo_pages() as $slug => $def ) {
		$content = '';
		if ( $def[1] ) {
			$content = file_get_contents( VH_DIR . '/demo/pages/' . $def[1] . '.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$content = str_replace( 'href="/', 'href="' . trailingslashit( home_url() ), $content );
		}
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$ids[ $slug ] = $page->ID;
			continue;
		}
		$args = array(
			'post_title'   => $def[0],
			'post_name'    => $slug,
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		);
		if ( $page ) {
			$args['ID'] = $page->ID;
			$id         = wp_update_post( wp_slash( $args ), true );
		} else {
			$id = wp_insert_post( wp_slash( $args ), true );
		}
		if ( is_wp_error( $id ) ) {
			throw new Exception( esc_html( $id->get_error_message() ) );
		}
		update_post_meta( $id, '_vh_demo_page', 1 );
		$ids[ $slug ] = $id;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['blog'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	update_option( 'woocommerce_terms_page_id', $ids['terms-and-conditions'] );

	// WooCommerce pages: classic cart and checkout work with every UAE payment plugin.
	WC_Install::create_pages();
	$cart     = wc_get_page_id( 'cart' );
	$checkout = wc_get_page_id( 'checkout' );
	if ( $cart > 0 ) {
		wp_update_post( array( 'ID' => $cart, 'post_content' => '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->' ) );
	}
	if ( $checkout > 0 ) {
		wp_update_post( array( 'ID' => $checkout, 'post_content' => '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->' ) );
	}

	// Remove the WordPress sample content if it is untouched.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && strtotime( $hello->post_modified_gmt ) - strtotime( $hello->post_date_gmt ) < 60 ) {
		wp_delete_post( $hello->ID, true );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && strtotime( $sample->post_modified_gmt ) - strtotime( $sample->post_date_gmt ) < 60 ) {
		wp_delete_post( $sample->ID, true );
	}
}

/**
 * Create a menu if missing and return its ID.
 *
 * @param string $name  Menu name.
 * @param array  $items Items: [type, title, ref, children, classes].
 * @return int
 */
function vh_demo_menu_build( $name, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return (int) $menu->term_id;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return 0;
	}
	$add = function ( $item, $parent = 0 ) use ( &$add, $menu_id ) {
		$args = array(
			'menu-item-title'     => $item[1],
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
			'menu-item-classes'   => isset( $item[4] ) ? $item[4] : '',
		);
		if ( 'cat' === $item[0] ) {
			$t = get_term_by( 'slug', $item[2], 'product_cat' );
			if ( ! $t ) {
				return;
			}
			$args['menu-item-type']      = 'taxonomy';
			$args['menu-item-object']    = 'product_cat';
			$args['menu-item-object-id'] = $t->term_id;
		} elseif ( 'page' === $item[0] ) {
			$id = is_numeric( $item[2] ) ? (int) $item[2] : ( get_page_by_path( $item[2] ) ? get_page_by_path( $item[2] )->ID : 0 );
			if ( ! $id ) {
				return;
			}
			$args['menu-item-type']      = 'post_type';
			$args['menu-item-object']    = 'page';
			$args['menu-item-object-id'] = $id;
		} else {
			$args['menu-item-type'] = 'custom';
			$args['menu-item-url']  = $item[2];
		}
		$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );
		if ( ! is_wp_error( $item_id ) && ! empty( $item[3] ) ) {
			foreach ( $item[3] as $child ) {
				$add( $child, $item_id );
			}
		}
	};
	foreach ( $items as $item ) {
		$add( $item );
	}
	return (int) $menu_id;
}

/**
 * Header and footer menus.
 */
function vh_demo_menus() {
	$main = vh_demo_menu_build(
		'Main Menu',
		array(
			array( 'custom', 'Home', home_url( '/' ) ),
			array( 'cat', 'Disposables', 'disposables' ),
			array( 'cat', 'Pod Systems', 'pod-systems' ),
			array( 'cat', 'E-Liquids', 'e-liquids', array( array( 'cat', 'Nic Salts', 'nic-salts' ), array( 'cat', 'Freebase E-Liquids', 'freebase' ) ) ),
			array( 'cat', 'Devices & Mods', 'devices-mods' ),
			array( 'cat', 'Accessories', 'accessories', array( array( 'cat', 'Coils & Pods', 'coils-pods' ), array( 'cat', 'Batteries & Chargers', 'batteries-chargers' ) ) ),
			array( 'page', 'Brands', 'brands' ),
			array( 'page', 'Offers', 'offers', array(), 'vh-menu-highlight' ),
			array( 'page', 'Contact', 'contact-us' ),
		)
	);
	$shop = vh_demo_menu_build(
		'Footer Shop',
		array(
			array( 'cat', 'Disposable Vapes', 'disposables' ),
			array( 'cat', 'Pod Systems', 'pod-systems' ),
			array( 'cat', 'E-Liquids', 'e-liquids' ),
			array( 'cat', 'Devices & Mods', 'devices-mods' ),
			array( 'cat', 'Accessories', 'accessories' ),
			array( 'page', 'Offers', 'offers' ),
		)
	);
	$help = vh_demo_menu_build(
		'Footer Help',
		array(
			array( 'page', 'About Us', 'about-us' ),
			array( 'page', 'Contact Us', 'contact-us' ),
			array( 'page', 'Store Location', 'store-location' ),
			array( 'page', 'FAQ', 'faq' ),
			array( 'page', 'Shipping & Returns', 'shipping-returns' ),
			array( 'page', 'My Account', wc_get_page_id( 'myaccount' ) ),
		)
	);
	$legal = vh_demo_menu_build(
		'Footer Legal',
		array(
			array( 'page', 'Privacy Policy', 'privacy-policy' ),
			array( 'page', 'Terms & Conditions', 'terms-and-conditions' ),
			array( 'page', 'Shipping & Returns', 'shipping-returns' ),
		)
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = array_merge(
		(array) $locations,
		array(
			'primary'      => $main,
			'footer_shop'  => $shop,
			'footer_help'  => $help,
			'footer_legal' => $legal,
		)
	);
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Shop filter widgets.
 */
function vh_demo_widgets() {
	$sidebars = wp_get_sidebars_widgets();
	$current  = isset( $sidebars['shop-sidebar'] ) ? (array) $sidebars['shop-sidebar'] : array();
	foreach ( $current as $widget_id ) {
		if ( 0 === strpos( $widget_id, 'woocommerce_' ) ) {
			return; // Shop filters are already set up.
		}
	}
	// WordPress may have dropped its default blog widgets here: move them to "Inactive widgets".
	if ( $current ) {
		$sidebars['wp_inactive_widgets'] = array_merge( isset( $sidebars['wp_inactive_widgets'] ) ? (array) $sidebars['wp_inactive_widgets'] : array(), $current );
	}
	$set = function ( $base, $settings ) {
		$all = get_option( 'widget_' . $base, array() );
		$all = is_array( $all ) ? $all : array();
		$n   = 2;
		while ( isset( $all[ $n ] ) ) {
			$n++;
		}
		$all[ $n ]           = $settings;
		$all['_multiwidget'] = 1;
		update_option( 'widget_' . $base, $all );
		return $base . '-' . $n;
	};
	$ids   = array();
	$ids[] = $set(
		'woocommerce_product_categories',
		array(
			'title'              => 'Categories',
			'orderby'            => 'order',
			'dropdown'           => 0,
			'count'              => 1,
			'hierarchical'       => 1,
			'show_children_only' => 0,
			'hide_empty'         => 1,
			'max_depth'          => '',
		)
	);
	$ids[] = $set( 'woocommerce_price_filter', array( 'title' => 'Price' ) );
	if ( taxonomy_exists( 'product_brand' ) ) {
		$ids[] = $set(
			'woocommerce_brand_nav',
			array(
				'title'        => 'Brands',
				'display_type' => 'list',
			)
		);
	}
	$ids[] = $set(
		'woocommerce_layered_nav',
		array(
			'title'        => 'Flavour',
			'attribute'    => 'flavor',
			'display_type' => 'list',
			'query_type'   => 'or',
		)
	);
	$ids[] = $set(
		'woocommerce_layered_nav',
		array(
			'title'        => 'Nicotine Strength',
			'attribute'    => 'nicotine-strength',
			'display_type' => 'list',
			'query_type'   => 'or',
		)
	);
	$sidebars['shop-sidebar'] = $ids;
	wp_set_sidebars_widgets( $sidebars );
}

/**
 * Logo, site icon, slider and banner images.
 */
function vh_demo_customizer() {
	$logo = vh_demo_media( VH_DIR . '/assets/images/logo.png', 'Vapor Hub logo', 'site' );
	if ( $logo && ! get_theme_mod( 'custom_logo' ) ) {
		set_theme_mod( 'custom_logo', $logo );
	}
	if ( $logo ) {
		set_theme_mod( 'vh_footer_logo', wp_get_attachment_url( $logo ) );
	}
	$icon = vh_demo_media( VH_DIR . '/demo/images/site-icon.png', 'Vapor Hub icon', 'site' );
	if ( $icon && ! get_option( 'site_icon' ) ) {
		update_option( 'site_icon', $icon );
	}
	for ( $i = 1; $i <= 3; $i++ ) {
		$id = vh_demo_media( VH_DIR . "/demo/images/hero-{$i}.jpg", 'Slide ' . $i, 'site' );
		if ( $id ) {
			set_theme_mod( "vh_hero{$i}_image", wp_get_attachment_url( $id ) );
		}
	}
	for ( $i = 1; $i <= 2; $i++ ) {
		$id = vh_demo_media( VH_DIR . "/demo/images/banner-{$i}.jpg", 'Banner ' . $i, 'site' );
		if ( $id ) {
			set_theme_mod( "vh_banner{$i}_image", wp_get_attachment_url( $id ) );
		}
	}
}

/**
 * Remove demo products (and optionally demo brands/categories).
 */
function vh_demo_remove() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Permission denied.', 'vaporhub' ) );
	}
	check_admin_referer( 'vh_remove_demo' );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	foreach ( vh_demo_product_ids() as $id ) {
		$product = wc_get_product( $id );
		if ( ! $product ) {
			continue;
		}
		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $child ) {
				wp_delete_post( $child, true );
			}
		}
		wp_delete_post( $id, true );
	}

	// Demo product images.
	$map = get_option( 'vh_demo_media', array() );
	foreach ( $map as $key => $att ) {
		if ( 'product' === get_post_meta( $att, '_vh_demo', true ) ) {
			wp_delete_attachment( $att, true );
			unset( $map[ $key ] );
		}
	}
	update_option( 'vh_demo_media', $map, false );

	if ( ! empty( $_POST['vh_terms'] ) ) {
		foreach ( array( 'product_brand', 'product_cat' ) as $tax ) {
			if ( ! taxonomy_exists( $tax ) ) {
				continue;
			}
			$terms = get_terms(
				array(
					'taxonomy'   => $tax,
					'hide_empty' => false,
					'meta_key'   => '_vh_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
					'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
				)
			);
			if ( is_wp_error( $terms ) ) {
				continue;
			}
			foreach ( $terms as $t ) {
				$t = get_term( $t->term_id, $tax );
				if ( 'product_brand' === $tax || 0 === (int) $t->count ) {
					$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
					if ( $thumb && 'term' === get_post_meta( $thumb, '_vh_demo', true ) ) {
						wp_delete_attachment( $thumb, true );
					}
					wp_delete_term( $t->term_id, $tax );
				}
			}
		}
	}
	wc_delete_product_transients();
	wp_safe_redirect( admin_url( 'themes.php?page=vaporhub-setup&vh_removed=1' ) );
	exit;
}
add_action( 'admin_post_vh_remove_demo', 'vh_demo_remove' );
