<?php
/**
 * Product search with optional category dropdown.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
$has_wc  = class_exists( 'WooCommerce' );
$current = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$uid     = wp_unique_id( 'vh-search-' );
?>
<form role="search" method="get" class="vh-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php if ( $has_wc && vh_opt( 'vh_search_categories' ) ) : ?>
		<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>-cat"><?php esc_html_e( 'Category', 'vaporhub' ); ?></label>
		<select class="vh-search__cat" name="product_cat" id="<?php echo esc_attr( $uid ); ?>-cat">
			<option value=""><?php esc_html_e( 'All categories', 'vaporhub' ); ?></option>
			<?php
			$cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => 0,
					'hide_empty' => true,
					'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				)
			);
			if ( ! is_wp_error( $cats ) ) {
				foreach ( $cats as $cat ) {
					printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $cat->slug ), selected( $current, $cat->slug, false ), esc_html( $cat->name ) );
				}
			}
			?>
		</select>
	<?php endif; ?>
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Search products', 'vaporhub' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" class="vh-search__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search for products…', 'vaporhub' ); ?>">
	<?php if ( $has_wc ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" class="vh-search__btn" aria-label="<?php esc_attr_e( 'Search', 'vaporhub' ); ?>"><?php echo vh_icon( 'search', 20 ); // phpcs:ignore ?></button>
</form>
