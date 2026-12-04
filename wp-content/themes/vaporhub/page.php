<?php
/**
 * Default page.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head' );
	?>
	<main id="main" class="vh-container vh-page">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'vh-prose' ); ?>>
			<?php
			the_content();
			wp_link_pages();
			?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</main>
	<?php
endwhile;
get_footer();
