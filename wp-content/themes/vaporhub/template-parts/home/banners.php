<?php
/**
 * Two promo banners.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="vh-section vh-banners">
	<div class="vh-container vh-banners__grid">
		<?php for ( $i = 1; $i <= 2; $i++ ) : ?>
			<?php
			$image = vh_opt( "vh_banner{$i}_image" );
			$title = vh_opt( "vh_banner{$i}_title" );
			if ( ! $image && ! $title ) {
				continue;
			}
			$url    = vh_url( vh_opt( "vh_banner{$i}_url" ) );
			$style  = 'dark' === vh_opt( "vh_banner{$i}_style" ) ? 'vh-banner--dark' : 'vh-banner--light';
			$img_id = $image ? attachment_url_to_postid( $image ) : 0;
			?>
			<a class="vh-banner <?php echo esc_attr( $style ); ?>" href="<?php echo esc_url( $url ? $url : '#' ); ?>">
				<?php
				if ( $img_id ) {
					echo wp_get_attachment_image( $img_id, 'vh-banner', false, array( 'class' => 'vh-banner__img', 'alt' => '', 'loading' => 'lazy' ) );
				} elseif ( $image ) {
					echo '<img class="vh-banner__img" src="' . esc_url( $image ) . '" alt="" width="960" height="440" loading="lazy">';
				}
				?>
				<span class="vh-banner__content">
					<?php if ( vh_opt( "vh_banner{$i}_kicker" ) ) : ?>
						<span class="vh-kicker"><?php echo esc_html( vh_opt( "vh_banner{$i}_kicker" ) ); ?></span>
					<?php endif; ?>
					<span class="vh-banner__title"><?php echo esc_html( $title ); ?></span>
					<span class="vh-banner__text"><?php echo esc_html( vh_opt( "vh_banner{$i}_text" ) ); ?></span>
					<?php if ( vh_opt( "vh_banner{$i}_btn" ) ) : ?>
						<span class="vh-btn vh-btn--sm"><?php echo esc_html( vh_opt( "vh_banner{$i}_btn" ) ); ?> <?php echo vh_icon( 'arrow', 16 ); // phpcs:ignore ?></span>
					<?php endif; ?>
				</span>
			</a>
		<?php endfor; ?>
	</div>
</section>
