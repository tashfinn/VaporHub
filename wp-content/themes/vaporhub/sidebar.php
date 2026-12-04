<?php
/**
 * Blog sidebar.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
if ( ! is_active_sidebar( 'blog-sidebar' ) ) {
	return;
}
?>
<aside class="vh-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'vaporhub' ); ?>">
	<?php dynamic_sidebar( 'blog-sidebar' ); ?>
</aside>
