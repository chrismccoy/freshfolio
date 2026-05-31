<?php
/**
 * Single Project Details partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_single_project_details_context();
}

if ( null === $context ) {
	return;
}

$label             = (string) ( $context['label'] ?? '' );
$title             = (string) ( $context['title'] ?? '' );
$techstack_heading = (string) ( $context['techstack_heading'] ?? '' );
$info_heading      = (string) ( $context['info_heading'] ?? '' );
$role_label        = (string) ( $context['role_label'] ?? '' );
$timeline_label    = (string) ( $context['timeline_label'] ?? '' );
$client_label      = (string) ( $context['client_label'] ?? '' );
$status_label      = (string) ( $context['status_label'] ?? '' );

$stack       = isset( $context['stack'] ) && is_array( $context['stack'] ) ? $context['stack'] : [];
$role        = (string) ( $context['role'] ?? '' );
$year        = (string) ( $context['year'] ?? '' );
$client      = (string) ( $context['client'] ?? '' );
$status_pill = isset( $context['status_pill'] ) && is_array( $context['status_pill'] ) ? $context['status_pill'] : [];

$has_stack = ! empty( $stack );
$has_info  = ! empty( $context['info_populated'] );
?>
<section class="section-tight">
	<div class="container-bento">
		<?php if ( '' !== $label ) : ?>
			<span class="section-label"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h2 class="headline h-section mb-7 max-w-[720px]">
				<?php echo esc_html( $title ); ?>
			</h2>
		<?php endif; ?>

		<div class="details-bento">
			<?php if ( $has_stack ) : ?>
				<div class="card-static details-card">
					<div class="icon-box sm blue">
						<?php freshfolio_render_icon( 'fa-solid fa-layer-group' ); ?>
					</div>
					<?php if ( '' !== $techstack_heading ) : ?>
						<h3 class="details-card-heading"><?php echo esc_html( $techstack_heading ); ?></h3>
					<?php endif; ?>
					<ul class="tech-list">
						<?php foreach ( $stack as $row ) :
							$icon_class       = $row['icon'];
							$icon_color_slug  = $row['icon_color'];
							$icon_color_class = 'tech-icon' . ( '' !== $icon_color_slug ? ' ' . $icon_color_slug : '' );
							?>
							<li class="tech-row">
								<span class="<?php echo esc_attr( $icon_color_class ); ?>">
									<?php freshfolio_render_icon( $icon_class ); ?>
								</span>
								<span class="tech-name"><?php echo esc_html( $row['name'] ); ?></span>
								<?php if ( '' !== $row['label'] ) : ?>
									<span class="tech-label"><?php echo esc_html( $row['label'] ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( $has_info ) : ?>
				<div class="card-static details-card">
					<div class="icon-box sm green">
						<?php freshfolio_render_icon( 'fa-solid fa-circle-info' ); ?>
					</div>
					<?php if ( '' !== $info_heading ) : ?>
						<h3 class="details-card-heading"><?php echo esc_html( $info_heading ); ?></h3>
					<?php endif; ?>
					<div class="info-fields">
						<?php if ( '' !== $role ) : ?>
							<div class="info-field">
								<div class="info-field-label"><?php echo esc_html( $role_label ); ?></div>
								<div class="info-field-value"><?php echo esc_html( $role ); ?></div>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $year ) : ?>
							<div class="info-field">
								<div class="info-field-label"><?php echo esc_html( $timeline_label ); ?></div>
								<div class="info-field-value"><?php echo esc_html( $year ); ?></div>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $client ) : ?>
							<div class="info-field">
								<div class="info-field-label"><?php echo esc_html( $client_label ); ?></div>
								<div class="info-field-value"><?php echo esc_html( $client ); ?></div>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $status_pill['label'] ) ) : ?>
							<div class="info-field">
								<div class="info-field-label"><?php echo esc_html( $status_label ); ?></div>
								<div class="info-field-value">
									<?php echo freshfolio_render_pill( $status_pill['class'], $status_pill['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes attrs. ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
