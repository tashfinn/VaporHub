<?php
/**
 * 18+ age verification popup.
 *
 * The popup is hidden in the HTML and shown by JavaScript only for visitors who
 * have not confirmed yet. This keeps the page readable for search engines and
 * works with page caching.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

if ( ! vh_opt( 'vh_age_enable' ) || is_customize_preview() ) {
	return;
}
?>
<div class="vh-age" id="vh-age" hidden>
	<div class="vh-age__box" role="dialog" aria-modal="true" aria-labelledby="vh-age-title" aria-describedby="vh-age-text">
		<div class="vh-age__logo"><?php echo vh_logo(); // phpcs:ignore ?></div>
		<span class="vh-age__badge">18+</span>
		<h2 class="vh-age__title" id="vh-age-title"><?php echo esc_html( vh_opt( 'vh_age_title' ) ); ?></h2>
		<p class="vh-age__text" id="vh-age-text"><?php echo esc_html( vh_opt( 'vh_age_text' ) ); ?></p>
		<div class="vh-age__actions">
			<button type="button" class="vh-btn vh-btn--lg" data-vh-age="yes"><?php echo esc_html( vh_opt( 'vh_age_yes' ) ); ?></button>
			<button type="button" class="vh-btn vh-btn--outline vh-btn--lg" data-vh-age="no"><?php echo esc_html( vh_opt( 'vh_age_no' ) ); ?></button>
		</div>
		<p class="vh-age__denied" hidden><?php echo esc_html( vh_opt( 'vh_age_denied' ) ); ?></p>
	</div>
</div>
