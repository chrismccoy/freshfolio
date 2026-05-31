<?php
/**
 * Services page process-steps partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_services_process_context();

if ( null === $context ) {
	return;
}

$label = (string) ( $context['label'] ?? '' );
$title = (string) ( $context['title'] ?? '' );
$steps = isset( $context['steps'] ) && is_array( $context['steps'] ) ? $context['steps'] : [];

if ( empty( $steps ) ) {
	return;
}
?>
<section class="section-tight">
	<div class="container-bento">
		<div class="card-static process-card">
			<?php if ( '' !== $label ) : ?>
				<span class="section-label"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>

			<?php if ( '' !== $title ) : ?>
				<h2 class="headline h-section process-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<div class="process-grid" data-steps="<?php echo esc_attr( (string) count( $steps ) ); ?>">
				<?php foreach ( $steps as $step ) :
					$num   = (string) ( $step['number'] ?? '' );
					$st    = (string) ( $step['title'] ?? '' );
					$body  = (string) ( $step['body'] ?? '' );
					?>
					<div class="process-step">
						<?php if ( '' !== $num ) : ?>
							<div class="process-step-num"><?php echo esc_html( $num ); ?></div>
						<?php endif; ?>
						<?php if ( '' !== $st ) : ?>
							<h3 class="process-step-title"><?php echo esc_html( $st ); ?></h3>
						<?php endif; ?>
						<?php if ( '' !== $body ) : ?>
							<p class="process-step-body"><?php echo esc_html( $body ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
