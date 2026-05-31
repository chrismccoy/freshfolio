<?php
/**
 * Services page cards partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_services_cards_context();

$cards = isset( $context['cards'] ) && is_array( $context['cards'] ) ? $context['cards'] : [];

if ( empty( $cards ) ) {
	return;
}
?>
<section class="section-tight">
	<div class="container-bento">
		<div class="services-grid">
			<?php foreach ( $cards as $card ) :
				$tone      = sanitize_html_class( (string) ( $card['tone'] ?? 'blue' ) );
				$icon      = (string) ( $card['icon'] ?? '' );
				$pill      = (string) ( $card['pill'] ?? '' );
				$title     = (string) ( $card['title'] ?? '' );
				$intro     = (string) ( $card['intro'] ?? '' );
				$bullets   = isset( $card['bullets'] ) && is_array( $card['bullets'] ) ? $card['bullets'] : [];
				$cta_label = (string) ( $card['cta_label'] ?? '' );
				$cta_url   = (string) ( $card['cta_url'] ?? '' );
				?>
				<article class="card svc-card tone-<?php echo esc_attr( $tone ); ?>">
					<div class="svc-card-head">
						<?php if ( '' !== $icon ) : ?>
							<div class="svc-icon-box">
								<?php freshfolio_render_icon( $icon ); ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $pill ) : ?>
							<span class="<?php echo esc_attr( freshfolio_pill_class( $tone ) ); ?>"><?php echo esc_html( $pill ); ?></span>
						<?php endif; ?>
					</div>

					<div class="svc-card-body">
						<?php if ( '' !== $title ) : ?>
							<h2 class="h-card"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>

						<?php if ( '' !== $intro ) : ?>
							<p class="body-muted"><?php echo esc_html( $intro ); ?></p>
						<?php endif; ?>

						<?php if ( ! empty( $bullets ) ) : ?>
							<ul class="svc-check-list">
								<?php foreach ( $bullets as $bullet ) : ?>
									<li><?php freshfolio_render_icon( 'fa-solid fa-check', [ 'class' => 'svc-check-icon' ] ); ?><?php echo esc_html( $bullet ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
							<a class="svc-cta" href="<?php echo esc_url( $cta_url ); ?>">
								<?php echo esc_html( $cta_label ); ?>
							</a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
