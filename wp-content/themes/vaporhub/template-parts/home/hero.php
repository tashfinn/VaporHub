<?php
/**
 * Homepage slider.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

$slides = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$image = vh_opt( "vh_hero{$i}_image" );
	if ( ! $image ) {
		continue;
	}
	$slides[] = array(
		'image'  => $image,
		'mobile' => vh_opt( "vh_hero{$i}_image_mobile" ),
		'kicker' => vh_opt( "vh_hero{$i}_kicker" ),
		'title'  => vh_opt( "vh_hero{$i}_title" ),
		'text'   => vh_opt( "vh_hero{$i}_text" ),
		'btn'    => vh_opt( "vh_hero{$i}_btn" ),
		'url'    => vh_url( vh_opt( "vh_hero{$i}_url" ) ),
	);
}
if ( ! $slides ) {
	return;
}
?>
<section class="vh-hero" data-vh-hero aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights', 'vaporhub' ); ?>">
	<div class="vh-hero__track">
		<?php foreach ( $slides as $n => $slide ) : ?>
			<?php
			$img_id = attachment_url_to_postid( $slide['image'] );
			?>
			<div class="vh-hero__slide<?php echo 0 === $n ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $n + 1 ) . ' / ' . count( $slides ) ); ?>">
				<?php
				$has_mobile = ! empty( $slide['mobile'] );
				if ( $has_mobile ) {
					$mobile_id  = attachment_url_to_postid( $slide['mobile'] );
					$mobile_src = ( $mobile_id ? wp_get_attachment_image_url( $mobile_id, 'vh-hero-mobile' ) : '' ) ?: $slide['mobile'];
					printf( '<picture class="vh-hero__pic"><source media="(max-width: 768px)" srcset="%s">', esc_url( $mobile_src ) );
				}
				if ( $img_id ) {
					echo wp_get_attachment_image(
						$img_id,
						'vh-hero',
						false,
						array(
							'class'         => 'vh-hero__img',
							'alt'           => '',
							'loading'       => 0 === $n ? 'eager' : 'lazy',
							'fetchpriority' => 0 === $n ? 'high' : 'auto',
							'sizes'         => '100vw',
						)
					);
				} else {
					printf(
						'<img class="vh-hero__img" src="%1$s" alt="" width="1920" height="760" loading="%2$s"%3$s>',
						esc_url( $slide['image'] ),
						0 === $n ? 'eager' : 'lazy',
						0 === $n ? ' fetchpriority="high"' : ''
					);
				}
				if ( $has_mobile ) {
					echo '</picture>';
				}
				?>
				<div class="vh-container vh-hero__content">
					<?php if ( $slide['kicker'] ) : ?>
						<span class="vh-kicker"><?php echo esc_html( $slide['kicker'] ); ?></span>
					<?php endif; ?>
					<?php if ( $slide['title'] ) : ?>
						<p class="vh-hero__title"><?php echo esc_html( $slide['title'] ); ?></p>
					<?php endif; ?>
					<?php if ( $slide['text'] ) : ?>
						<p class="vh-hero__text"><?php echo esc_html( $slide['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $slide['btn'] && $slide['url'] ) : ?>
						<a class="vh-btn vh-btn--lg vh-btn--light" href="<?php echo esc_url( $slide['url'] ); ?>"><?php echo esc_html( $slide['btn'] ); ?> <?php echo vh_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( count( $slides ) > 1 ) : ?>
		<button type="button" class="vh-hero__nav vh-hero__prev" aria-label="<?php esc_attr_e( 'Previous slide', 'vaporhub' ); ?>"><?php echo vh_icon( 'left', 24 ); // phpcs:ignore ?></button>
		<button type="button" class="vh-hero__nav vh-hero__next" aria-label="<?php esc_attr_e( 'Next slide', 'vaporhub' ); ?>"><?php echo vh_icon( 'right', 24 ); // phpcs:ignore ?></button>
		<div class="vh-hero__dots">
			<?php foreach ( $slides as $n => $slide ) : ?>
				<button type="button" class="vh-hero__dot<?php echo 0 === $n ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Go to slide %d', 'vaporhub' ), $n + 1 ) ); ?>"></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
