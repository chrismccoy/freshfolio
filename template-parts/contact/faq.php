<?php
/**
 * Contact FAQ section partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_contact_faq_context();
}

if ( null === $context ) {
	return;
}

$section_label = (string) ( $context['section_label'] ?? '' );
$section_title = (string) ( $context['section_title'] ?? '' );
$pairs         = isset( $context['pairs'] ) && is_array( $context['pairs'] ) ? $context['pairs'] : [];
?>
<section class="section-bento">
	<div class="container-bento">
		<?php if ( '' !== $section_label ) : ?>
			<span class="section-label"><?php echo esc_html( $section_label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $section_title ) : ?>
			<h2 class="headline h-faq">
				<?php echo esc_html( $section_title ); ?>
			</h2>
		<?php endif; ?>

		<div class="faq-grid">
			<?php foreach ( $pairs as $item ) :
				if ( empty( $item['q'] ) || empty( $item['a'] ) ) {
					continue;
				}
				?>
				<div class="faq-item">
					<div class="q">
						<?php freshfolio_render_icon( 'fa-solid fa-circle-question' ); ?>
						<?php echo esc_html( $item['q'] ); ?>
					</div>
					<div class="a"><?php echo esc_html( $item['a'] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
