<?php
/**
 * Homepage intro (H1) and trust points.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="vh-section vh-intro">
	<div class="vh-container">
		<div class="vh-intro__text">
			<h1 class="vh-intro__title"><?php echo esc_html( vh_opt( 'vh_intro_title' ) ); ?></h1>
			<p><?php echo esc_html( vh_opt( 'vh_intro_text' ) ); ?></p>
			<div class="vh-intro__actions">
				<?php if ( vh_opt( 'vh_intro_btn' ) ) : ?>
					<a class="vh-btn vh-btn--lg" href="<?php echo esc_url( vh_url( vh_opt( 'vh_intro_url' ) ) ); ?>"><?php echo esc_html( vh_opt( 'vh_intro_btn' ) ); ?></a>
				<?php endif; ?>
				<?php if ( vh_opt( 'vh_intro_btn2' ) ) : ?>
					<a class="vh-btn vh-btn--lg vh-btn--whatsapp" href="<?php echo esc_url( vh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vh_icon( 'whatsapp', 20 ); // phpcs:ignore ?><span><?php echo esc_html( vh_opt( 'vh_intro_btn2' ) ); ?></span></a>
				<?php endif; ?>
			</div>
		</div>
		<ul class="vh-usps">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<?php
				$title = vh_opt( "vh_usp{$i}_title" );
				if ( ! $title ) {
					continue;
				}
				?>
				<li class="vh-usp">
					<span class="vh-usp__icon"><?php echo vh_icon( vh_opt( "vh_usp{$i}_icon" ), 26 ); // phpcs:ignore ?></span>
					<span class="vh-usp__body"><strong><?php echo esc_html( $title ); ?></strong><span><?php echo esc_html( vh_opt( "vh_usp{$i}_text" ) ); ?></span></span>
				</li>
			<?php endfor; ?>
		</ul>
	</div>
</section>
