<?php
/**
 * "Need help?" call to action.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="vh-section vh-cta-section">
	<div class="vh-container">
		<div class="vh-cta">
			<div class="vh-cta__text">
				<h2 class="vh-cta__title"><?php echo esc_html( vh_opt( 'vh_home_cta_title' ) ); ?></h2>
				<p><?php echo esc_html( vh_opt( 'vh_home_cta_text' ) ); ?></p>
			</div>
			<div class="vh-cta__actions">
				<a class="vh-btn vh-btn--lg vh-btn--whatsapp" href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vh_icon( 'whatsapp', 20 ); // phpcs:ignore ?><span><?php esc_html_e( 'Chat on WhatsApp', 'vaporhub' ); ?></span></a>
				<a class="vh-btn vh-btn--lg vh-btn--light" href="<?php echo esc_url( vh_phone_href() ); ?>"><?php echo vh_icon( 'phone', 20 ); // phpcs:ignore ?><span><?php echo esc_html( vh_opt( 'vh_phone' ) ); ?></span></a>
			</div>
		</div>
	</div>
</section>
