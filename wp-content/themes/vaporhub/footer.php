<?php
/**
 * Footer.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
$has_wc = class_exists( 'WooCommerce' );
?>
<footer class="vh-footer">
	<div class="vh-container vh-footer__grid">
		<div class="vh-footer__brand">
			<?php $footer_logo = vh_opt( 'vh_footer_logo' ); ?>
			<?php if ( $footer_logo ) : ?>
				<a class="vh-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( $footer_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="240" height="72" loading="lazy"></a>
			<?php endif; ?>
			<p><?php echo esc_html( vh_opt( 'vh_footer_about' ) ); ?></p>
			<?php echo vh_social_links(); // phpcs:ignore ?>
			<?php echo vh_payment_chips(); // phpcs:ignore ?>
		</div>

		<div class="vh-footer__col">
			<h2 class="vh-footer__title"><?php esc_html_e( 'Shop', 'vaporhub' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_shop',
					'container'      => false,
					'menu_class'     => 'vh-footer__menu',
					'depth'          => 1,
					'fallback_cb'    => 'vh_menu_fallback',
				)
			);
			?>
		</div>

		<div class="vh-footer__col">
			<h2 class="vh-footer__title"><?php esc_html_e( 'Help', 'vaporhub' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_help',
					'container'      => false,
					'menu_class'     => 'vh-footer__menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>

		<div class="vh-footer__col vh-footer__contact">
			<h2 class="vh-footer__title"><?php esc_html_e( 'Contact', 'vaporhub' ); ?></h2>
			<ul>
				<li><?php echo vh_icon( 'phone', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( vh_phone_href() ); ?>"><?php echo esc_html( vh_opt( 'vh_phone' ) ); ?></a></li>
				<li><?php echo vh_icon( 'whatsapp', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'vaporhub' ); ?></a></li>
				<li><?php echo vh_icon( 'mail', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( 'mailto:' . vh_opt( 'vh_email' ) ); ?>"><?php echo esc_html( vh_opt( 'vh_email' ) ); ?></a></li>
				<li><?php echo vh_icon( 'pin', 18 ); // phpcs:ignore ?><span><?php echo vh_lines( vh_opt( 'vh_address' ) ); // phpcs:ignore ?></span></li>
				<li><?php echo vh_icon( 'clock', 18 ); // phpcs:ignore ?><span><?php echo vh_lines( vh_opt( 'vh_hours' ) ); // phpcs:ignore ?></span></li>
			</ul>
		</div>
	</div>

	<div class="vh-footer__bottom">
		<div class="vh-container">
			<?php if ( vh_opt( 'vh_footer_warning' ) ) : ?>
				<p class="vh-footer__warning"><strong>18+</strong> <?php echo esc_html( vh_opt( 'vh_footer_warning' ) ); ?></p>
			<?php endif; ?>
			<div class="vh-footer__legal">
				<p><?php echo esc_html( vh_year( vh_opt( 'vh_copyright' ) ) ); ?></p>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_legal',
						'container'      => false,
						'menu_class'     => 'vh-footer__legal-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
		</div>
	</div>
</footer>

<?php if ( vh_opt( 'vh_float_whatsapp' ) ) : ?>
	<a class="vh-float-wa" href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'vaporhub' ); ?>"><?php echo vh_icon( 'whatsapp', 30 ); // phpcs:ignore ?></a>
<?php endif; ?>

<?php if ( vh_opt( 'vh_mobile_bar' ) ) : ?>
	<nav class="vh-mbar" aria-label="<?php esc_attr_e( 'Quick links', 'vaporhub' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo vh_icon( 'home', 22 ); // phpcs:ignore ?><span><?php esc_html_e( 'Home', 'vaporhub' ); ?></span></a>
		<?php if ( $has_wc ) : ?>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo vh_icon( 'grid', 22 ); // phpcs:ignore ?><span><?php esc_html_e( 'Shop', 'vaporhub' ); ?></span></a>
		<?php endif; ?>
		<a href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vh_icon( 'whatsapp', 22 ); // phpcs:ignore ?><span><?php esc_html_e( 'WhatsApp', 'vaporhub' ); ?></span></a>
		<?php if ( $has_wc ) : ?>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo vh_icon( 'user', 22 ); // phpcs:ignore ?><span><?php esc_html_e( 'Account', 'vaporhub' ); ?></span></a>
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-vh-open="cart"><span class="vh-mbar__icon"><?php echo vh_icon( 'cart', 22 ); // phpcs:ignore ?><span class="vh-mbar__count"><?php echo (int) ( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span></span><span><?php esc_html_e( 'Cart', 'vaporhub' ); ?></span></a>
		<?php endif; ?>
	</nav>
<?php endif; ?>

<?php get_template_part( 'template-parts/age-gate' ); ?>

<?php wp_footer(); ?>
</body>
</html>
