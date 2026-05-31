<?php
/**
 * Home Skills section partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_skills_section_context();

$section_label = (string) ( $context['section_label'] ?? '' );
$section_title = (string) ( $context['section_title'] ?? '' );
$cards         = isset( $context['cards'] ) && is_array( $context['cards'] ) ? $context['cards'] : [];
?>
<section id="skills" class="section-bento">
	<div class="container-bento">
		<?php if ( '' !== $section_label ) : ?>
			<span class="section-label"><?php echo esc_html( $section_label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $section_title ) : ?>
			<h2 class="headline h-section max-w-[720px]">
				<?php echo esc_html( $section_title ); ?>
			</h2>
		<?php endif; ?>

		<div class="features-grid mt-10">
			<?php foreach ( $cards as $card ) :
				$icon  = (string) ( $card['icon'] ?? '' );
				$title = (string) ( $card['title'] ?? '' );
				$body  = (string) ( $card['body'] ?? '' );
				$items = isset( $card['items'] ) && is_array( $card['items'] ) ? $card['items'] : [];
				?>
				<article class="card">
					<?php if ( '' !== $icon ) : ?>
						<div class="icon-box">
							<?php freshfolio_render_icon( $icon ); ?>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $title ) : ?>
						<h3 class="h-card"><?php echo esc_html( $title ); ?></h3>
					<?php endif; ?>

					<?php if ( '' !== $body ) : ?>
						<p class="body-muted"><?php echo wp_kses_post( $body ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $items ) ) : ?>
						<ul class="feature-list">
							<?php foreach ( $items as $item ) : ?>
								<li>
									<?php freshfolio_render_icon( 'fa-solid fa-check', [ 'class' => 'check' ] ); ?>
									<?php echo esc_html( $item ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
