<?php
/**
 * Comments.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="vh-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="vh-comments__title"><?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d comment', '%d comments', get_comments_number(), 'vaporhub' ), get_comments_number() ) ); ?></h2>
		<ol class="vh-comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</div>
