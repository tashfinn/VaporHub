<?php
/**
 * Template Name: Full width (no title)
 *
 * Use for landing pages built with blocks.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="vh-page vh-page--full">
	<?php
	while ( have_posts() ) :
		the_post();
		echo '<div class="vh-container vh-prose vh-prose--wide">';
		the_content();
		echo '</div>';
	endwhile;
	?>
</main>
<?php
get_footer();
