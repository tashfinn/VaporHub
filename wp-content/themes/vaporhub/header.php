<?php
/**
 * Header.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
$has_wc = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="vh-skip" href="#main"><?php esc_html_e( 'Skip to content', 'vaporhub' ); ?></a>

<?php if ( vh_opt( 'vh_topbar_enable' ) ) : ?>
<div class="vh-topbar">
	<div class="vh-container vh-topbar__inner">
		<a class="vh-topbar__item vh-topbar__phone" href="<?php echo esc_url( vh_phone_href() ); ?>"><?php echo vh_icon( 'phone', 15 ); // phpcs:ignore ?><span><?php echo esc_html( vh_opt( 'vh_phone' ) ); ?></span></a>
		<p class="vh-topbar__text"><?php echo esc_html( vh_opt( 'vh_topbar_text' ) ); ?></p>
		<a class="vh-topbar__item vh-topbar__wa" href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vh_icon( 'whatsapp', 15 ); // phpcs:ignore ?><span><?php esc_html_e( 'WhatsApp us', 'vaporhub' ); ?></span></a>
	</div>
</div>
<?php endif; ?>

<header class="vh-header" id="vh-header">
	<div class="vh-container vh-header__main">
		<button type="button" class="vh-icon-btn vh-header__burger" data-vh-open="menu" aria-label="<?php esc_attr_e( 'Open menu', 'vaporhub' ); ?>" aria-controls="vh-menu-drawer"><?php echo vh_icon( 'menu', 26 ); // phpcs:ignore ?></button>

		<?php echo vh_logo( 'vh-header__logo' ); // phpcs:ignore ?>

		<div class="vh-header__search">
			<?php get_template_part( 'template-parts/header/search' ); ?>
		</div>

		<div class="vh-header__actions">
			<?php if ( vh_opt( 'vh_header_cta' ) ) : ?>
				<a class="vh-btn vh-btn--whatsapp vh-btn--sm vh-header__cta" href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vh_icon( 'whatsapp', 18 ); // phpcs:ignore ?><span><?php echo esc_html( vh_opt( 'vh_header_cta' ) ); ?></span></a>
			<?php endif; ?>
			<?php if ( $has_wc ) : ?>
				<a class="vh-icon-btn vh-header__account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'vaporhub' ); ?>"><?php echo vh_icon( 'user', 24 ); // phpcs:ignore ?></a>
				<?php echo vh_header_cart_button(); // phpcs:ignore ?>
			<?php endif; ?>
		</div>
	</div>

	<nav class="vh-nav" aria-label="<?php esc_attr_e( 'Main menu', 'vaporhub' ); ?>">
		<div class="vh-container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'vh-menu',
					'depth'          => 3,
					'fallback_cb'    => 'vh_menu_fallback',
				)
			);
			?>
		</div>
	</nav>
</header>

<div class="vh-drawer vh-drawer--left" id="vh-menu-drawer" aria-hidden="true">
	<div class="vh-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'vaporhub' ); ?>">
		<div class="vh-drawer__head">
			<?php echo vh_logo( 'vh-drawer__logo' ); // phpcs:ignore ?>
			<button type="button" class="vh-icon-btn" data-vh-close aria-label="<?php esc_attr_e( 'Close menu', 'vaporhub' ); ?>"><?php echo vh_icon( 'close', 24 ); // phpcs:ignore ?></button>
		</div>
		<div class="vh-drawer__body">
			<?php get_template_part( 'template-parts/header/search' ); ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'vh-mobile-menu',
					'depth'          => 3,
					'fallback_cb'    => 'vh_menu_fallback',
				)
			);
			?>
			<div class="vh-drawer__contact">
				<a href="<?php echo esc_url( vh_phone_href() ); ?>"><?php echo vh_icon( 'phone', 18 ); // phpcs:ignore ?><?php echo esc_html( vh_opt( 'vh_phone' ) ); ?></a>
				<a href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vh_icon( 'whatsapp', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Order on WhatsApp', 'vaporhub' ); ?></a>
				<?php if ( $has_wc ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo vh_icon( 'user', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Login / Register', 'vaporhub' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php if ( $has_wc && ! is_cart() && ! is_checkout() ) : ?>
<div class="vh-drawer vh-drawer--right" id="vh-cart-drawer" aria-hidden="true">
	<div class="vh-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Your cart', 'vaporhub' ); ?>">
		<div class="vh-drawer__head">
			<strong class="vh-drawer__title"><?php esc_html_e( 'Your cart', 'vaporhub' ); ?></strong>
			<button type="button" class="vh-icon-btn" data-vh-close aria-label="<?php esc_attr_e( 'Close cart', 'vaporhub' ); ?>"><?php echo vh_icon( 'close', 24 ); // phpcs:ignore ?></button>
		</div>
		<div class="vh-drawer__body">
			<div class="vh-drawer-freeship"><?php echo vh_free_shipping_bar(); // phpcs:ignore ?></div>
			<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
		</div>
	</div>
</div>
<?php endif; ?>
<div class="vh-overlay" data-vh-close></div>
