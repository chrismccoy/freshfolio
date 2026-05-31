<?php
/**
 * Global contact CTA partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_home_cta_context();
}

if ( null === $context ) {
	return;
}

$headline   = (string) ( $context['headline'] ?? '' );
$body       = (string) ( $context['body'] ?? '' );
$p_label    = (string) ( $context['primary_label'] ?? '' );
$p_url      = (string) ( $context['primary_url'] ?? '' );
$s_label    = (string) ( $context['secondary_label'] ?? '' );
$s_url      = (string) ( $context['secondary_url'] ?? '' );
?>
<section id="contact-cta" class="section-bento">
	<div class="container-bento">
		<div class="cta-purchase">
			<div class="inner">
				<?php if ( '' !== $headline ) : ?>
					<h2><?php echo esc_html( $headline ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $body ) : ?>
					<p><?php echo wp_kses_post( $body ); ?></p>
				<?php endif; ?>
				<div class="cta-actions">
					<?php if ( '' !== $p_label && '' !== $p_url ) : ?>
						<a href="<?php echo esc_url( $p_url ); ?>" class="btn-white">
							<?php freshfolio_render_icon( 'fa-solid fa-envelope' ); ?>
							<?php echo esc_html( $p_label ); ?>
						</a>
					<?php endif; ?>
					<?php if ( '' !== $s_label && '' !== $s_url ) : ?>
						<a href="<?php echo esc_url( $s_url ); ?>" class="btn-outline-white">
							<?php echo esc_html( $s_label ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
