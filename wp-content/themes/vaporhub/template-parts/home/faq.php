<?php
/**
 * Homepage FAQ, taken from the "Details" blocks on the FAQ page.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

$faq_page = get_page_by_path( 'faq' );
if ( ! $faq_page || 'publish' !== $faq_page->post_status ) {
	return;
}

$items = array();
$walk  = function ( $blocks ) use ( &$walk, &$items ) {
	foreach ( $blocks as $block ) {
		if ( 'core/details' === $block['blockName'] ) {
			$items[] = render_block( $block );
		} elseif ( ! empty( $block['innerBlocks'] ) ) {
			$walk( $block['innerBlocks'] );
		}
	}
};
$walk( parse_blocks( $faq_page->post_content ) );

$items = array_slice( $items, 0, max( 1, absint( vh_opt( 'vh_home_faq_count' ) ) ) );
if ( ! $items ) {
	return;
}
?>
<section class="vh-section vh-section--mint vh-faq">
	<div class="vh-container vh-faq__inner">
		<?php vh_section_head( vh_opt( 'vh_home_faq_title' ), get_permalink( $faq_page ), __( 'All questions', 'vaporhub' ) ); ?>
		<div class="vh-faq__list">
			<?php echo implode( '', $items ); // phpcs:ignore ?>
		</div>
	</div>
</section>
