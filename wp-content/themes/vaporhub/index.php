<?php
/**
 * Blog index, archives and fallback.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
get_header();

if ( is_home() && ! is_front_page() ) {
	$vh_head = array( 'title' => single_post_title( '', false ) );
} elseif ( is_search() ) {
	/* translators: %s: search query */
	$vh_head = array( 'title' => sprintf( __( 'Search results for "%s"', 'vaporhub' ), get_search_query() ) );
} elseif ( is_archive() ) {
	$vh_head = array(
		'title' => wp_strip_all_tags( get_the_archive_title() ),
		'desc'  => get_the_archive_description(),
	);
} else {
	$vh_head = array( 'title' => __( 'Blog', 'vaporhub' ) );
}
get_template_part( 'template-parts/page-head', null, $vh_head );
?>
<main id="main" class="vh-container vh-page vh-with-sidebar">
	<div>
		<?php if ( have_posts() ) : ?>
			<div class="vh-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'vh-post-card' ); ?>>
						<a class="vh-post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'vh-card' );
							}
							?>
						</a>
						<div class="vh-post-card__body">
							<p class="vh-post-meta"><?php echo esc_html( get_the_date() ); ?></p>
							<h2 class="vh-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="vh-empty">
				<p><?php esc_html_e( 'Nothing found. Try a different search.', 'vaporhub' ); ?></p>
				<?php get_template_part( 'template-parts/header/search' ); ?>
			</div>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</main>
<?php
get_footer();
