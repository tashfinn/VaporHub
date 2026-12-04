<?php
/**
 * Brand logo strip.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

$brands_html = vh_sc_brands( array( 'style' => 'strip' ) );
if ( ! $brands_html ) {
	return;
}
$brands_page = get_page_by_path( 'brands' );
?>
<section class="vh-section vh-section--mint vh-brands-section">
	<div class="vh-container">
		<?php vh_section_head( vh_opt( 'vh_home_brands_title' ), $brands_page ? get_permalink( $brands_page ) : '', __( 'All brands', 'vaporhub' ) ); ?>
		<?php echo $brands_html; // phpcs:ignore ?>
	</div>
</section>
