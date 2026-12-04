<?php
/**
 * Single blog post.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	?>
	<main id="main" class="vh-container vh-page vh-with-sidebar">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'vh-prose' ); ?>>
			<p class="vh-post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></p>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="vh-post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<?php
			the_content();
			wp_link_pages();
			the_tags( '<p class="vh-post-tags">', ' ', '</p>' );
			the_post_navigation();
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
		<?php get_sidebar(); ?>
	</main>
	<?php
endwhile;
get_footer();
