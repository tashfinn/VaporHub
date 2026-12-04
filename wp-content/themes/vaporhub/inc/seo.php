<?php
/**
 * SEO-friendly basics. A proper SEO plugin (Rank Math or Yoast) takes over
 * when installed; until then the theme prints a simple meta description.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function vh_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Fallback meta description.
 */
function vh_meta_description() {
	if ( vh_seo_plugin_active() ) {
		return;
	}
	$desc = '';
	if ( is_front_page() ) {
		$desc = vh_opt( 'vh_intro_text' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( '' === $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_trim_words( $desc, 28, '…' ) ) );
	}
}
add_action( 'wp_head', 'vh_meta_description', 1 );
