<?php
/**
 * Related posts grid partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_related_posts_context();
}

if ( null === $context ) {
	return;
}

$label     = (string) ( $context['label'] ?? '' );
$title     = (string) ( $context['title'] ?? '' );
$cta_label = (string) ( $context['cta_label'] ?? '' );
$related   = isset( $context['posts'] ) && is_array( $context['posts'] ) ? $context['posts'] : [];
?>
<section class="section-tight">
	<div class="container-bento">
		<?php if ( '' !== $label ) : ?>
			<span class="section-label"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h2 class="headline h-section mb-6 max-w-[720px]">
				<?php echo esc_html( $title ); ?>
			</h2>
		<?php endif; ?>

		<div class="work-grid">
			<?php foreach ( $related as $related_post ) : ?>
				<article <?php post_class( 'card-media', $related_post->ID ); ?>>
					<a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $related_post ) ); ?>" class="block">
						<?php freshfolio_render_post_thumbnail_or_placeholder( $related_post ); ?>
					</a>
					<div class="work-body">
						<?php freshfolio_render_card_meta_pill( $related_post->ID ); ?>
						<h3 class="h-card mt-2.5">
							<a href="<?php echo esc_url( get_permalink( $related_post ) ); ?>">
								<?php echo esc_html( get_the_title( $related_post ) ); ?>
							</a>
						</h3>
						<p class="body-muted">
							<?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $related_post ) ), 20, '...' ) ); ?>
						</p>
						<a class="btn-ghost" href="<?php echo esc_url( get_permalink( $related_post ) ); ?>">
							<?php echo esc_html( $cta_label ); ?>
							<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
