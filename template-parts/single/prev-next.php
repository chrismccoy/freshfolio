<?php
/**
 * Single-project prev / next navigation partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_single_prev_next_context();
}

if ( null === $context ) {
	return;
}

$label = (string) ( $context['label'] ?? '' );
$title = (string) ( $context['title'] ?? '' );
$prev  = $context['prev'] ?? null;
$next  = $context['next'] ?? null;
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

		<div class="prevnext-grid">
			<?php if ( $prev ) : ?>
				<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="next-card prev">
					<span class="next-meta next-meta-inline">
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
						<?php esc_html_e( 'Previous', FRESHFOLIO_TEXTDOMAIN ); ?>
					</span>
					<div class="text-right">
						<h3 class="h-card next-card-title">
							<?php echo esc_html( get_the_title( $prev ) ); ?>
						</h3>
					</div>
				</a>
			<?php else : ?>
				<span aria-hidden="true"></span>
			<?php endif; ?>

			<?php if ( $next ) : ?>
				<a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="next-card">
					<div>
						<h3 class="h-card next-card-title">
							<?php echo esc_html( get_the_title( $next ) ); ?>
						</h3>
					</div>
					<span class="next-meta next-meta-inline">
						<?php esc_html_e( 'Next', FRESHFOLIO_TEXTDOMAIN ); ?>
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
					</span>
				</a>
			<?php else : ?>
				<span aria-hidden="true"></span>
			<?php endif; ?>
		</div>
	</div>
</section>
