<?php
/**
 * Homepage category tiles (top-level product categories).
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

$cats = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
if ( is_wp_error( $cats ) || ! $cats ) {
	return;
}
?>
<section class="vh-section vh-cats">
	<div class="vh-container">
		<?php vh_section_head( vh_opt( 'vh_home_cats_title' ), wc_get_page_permalink( 'shop' ), __( 'All products', 'vaporhub' ) ); ?>
		<div class="vh-cats__grid">
			<?php foreach ( $cats as $cat ) : ?>
				<?php
				$thumb = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
				$min   = '';
				$ids   = wc_get_products(
					array(
						'status'   => 'publish',
						'limit'    => 1,
						'category' => array( $cat->slug ),
						'orderby'  => 'price',
						'order'    => 'ASC',
						'return'   => 'objects',
					)
				);
				if ( $ids ) {
					$min = $ids[0]->get_price();
				}
				?>
				<a class="vh-cat" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
					<span class="vh-cat__img">
						<?php
						if ( $thumb ) {
							echo wp_get_attachment_image( $thumb, 'vh-card', false, array( 'alt' => '' ) );
						} else {
							echo wc_placeholder_img( 'vh-card' ); // phpcs:ignore
						}
						?>
					</span>
					<span class="vh-cat__name"><?php echo esc_html( $cat->name ); ?></span>
					<span class="vh-cat__meta">
						<?php
						/* translators: %d: count */
						echo esc_html( sprintf( _n( '%d product', '%d products', $cat->count, 'vaporhub' ), $cat->count ) );
						if ( '' !== $min && null !== $min ) {
							echo ' · ' . esc_html__( 'from', 'vaporhub' ) . ' ' . wp_kses_post( wc_price( $min ) );
						}
						?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
