<?php
/**
 * Page title band with breadcrumb.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
$vh_title = isset( $args['title'] ) ? $args['title'] : get_the_title();
$vh_desc  = isset( $args['desc'] ) ? $args['desc'] : '';
?>
<div class="vh-page-head">
	<div class="vh-container">
		<nav class="vh-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vaporhub' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'vaporhub' ); ?></a>
			<span class="vh-bc-sep" aria-hidden="true">/</span>
			<span><?php echo esc_html( wp_strip_all_tags( $vh_title ) ); ?></span>
		</nav>
		<h1 class="vh-page-head__title"><?php echo esc_html( wp_strip_all_tags( $vh_title ) ); ?></h1>
		<?php if ( $vh_desc ) : ?>
			<div class="vh-page-head__desc"><?php echo wp_kses_post( $vh_desc ); ?></div>
		<?php endif; ?>
	</div>
</div>
