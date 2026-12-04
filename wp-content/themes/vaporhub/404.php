<?php
/**
 * Page not found.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/page-head', null, array( 'title' => __( 'Page not found', 'vaporhub' ) ) );
?>
<main id="main" class="vh-container vh-page vh-empty">
	<p><?php esc_html_e( 'Sorry, we could not find that page. Try searching for a product instead:', 'vaporhub' ); ?></p>
	<?php get_template_part( 'template-parts/header/search' ); ?>
	<p><a class="vh-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'vaporhub' ); ?></a></p>
</main>
<?php
get_footer();
