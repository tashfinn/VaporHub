<?php
/**
 * Homepage. Every section is switched on/off and edited in
 * Appearance > Customize > Vapor Hub Theme.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
get_header();
$has_wc = class_exists( 'WooCommerce' );
?>
<main id="main" class="vh-home">
	<?php
	if ( vh_opt( 'vh_hero_enable' ) ) {
		get_template_part( 'template-parts/home/hero' );
	}
	if ( vh_opt( 'vh_intro_enable' ) ) {
		get_template_part( 'template-parts/home/intro' );
	}
	if ( $has_wc && vh_opt( 'vh_home_cats_enable' ) ) {
		get_template_part( 'template-parts/home/categories' );
	}
	if ( $has_wc && vh_opt( 'vh_home_featured_enable' ) ) {
		vh_product_carousel( array( 'featured' => true ), vh_opt( 'vh_home_featured_title' ), wc_get_page_permalink( 'shop' ), 'vh-section--hot' );
	}
	if ( vh_opt( 'vh_home_banners_enable' ) ) {
		get_template_part( 'template-parts/home/banners' );
	}
	if ( $has_wc ) {
		$rows = array( vh_opt( 'vh_home_catrow1' ), vh_opt( 'vh_home_catrow2' ) );
		foreach ( $rows as $slug ) {
			$term = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
			if ( $term ) {
				vh_product_carousel( array( 'category' => array( $slug ) ), $term->name, get_term_link( $term ) );
			}
		}
		if ( vh_opt( 'vh_home_new_enable' ) ) {
			vh_product_carousel(
				array(
					'orderby' => 'date',
					'order'   => 'DESC',
				),
				vh_opt( 'vh_home_new_title' ),
				add_query_arg( 'orderby', 'date', wc_get_page_permalink( 'shop' ) ),
				'vh-section--mint'
			);
		}
		if ( vh_opt( 'vh_home_sale_enable' ) ) {
			$sale_ids = wc_get_product_ids_on_sale();
			if ( $sale_ids ) {
				$offers = get_page_by_path( 'offers' );
				vh_product_carousel( array( 'include' => $sale_ids ), vh_opt( 'vh_home_sale_title' ), $offers ? get_permalink( $offers ) : '' );
			}
		}
		$slug = vh_opt( 'vh_home_catrow3' );
		$term = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
		if ( $term ) {
			vh_product_carousel( array( 'category' => array( $slug ) ), $term->name, get_term_link( $term ) );
		}
	}
	if ( vh_opt( 'vh_home_brands_enable' ) && taxonomy_exists( 'product_brand' ) ) {
		get_template_part( 'template-parts/home/brands' );
	}
	if ( vh_opt( 'vh_home_content_enable' ) && 'page' === get_option( 'show_on_front' ) ) {
		while ( have_posts() ) {
			the_post();
			if ( '' !== trim( get_the_content() ) ) {
				echo '<section class="vh-section vh-home-content"><div class="vh-container vh-prose">';
				the_content();
				echo '</div></section>';
			}
		}
	}
	if ( vh_opt( 'vh_home_faq_enable' ) ) {
		get_template_part( 'template-parts/home/faq' );
	}
	if ( vh_opt( 'vh_home_cta_enable' ) ) {
		get_template_part( 'template-parts/home/cta' );
	}
	?>
</main>
<?php
get_footer();
