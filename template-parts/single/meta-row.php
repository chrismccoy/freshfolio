<?php
/**
 * Single-project meta row partial.
 */

defined( 'ABSPATH' ) || exit;

if ( isset( $args['context'] ) ) {
	$context = is_array( $args['context'] ) ? $args['context'] : null;
} else {
	$context = freshfolio_single_meta_row_context();
}

if ( null === $context ) {
	return;
}

$year         = (string) ( $context['year'] ?? '' );
$role         = (string) ( $context['role'] ?? '' );
$type         = (string) ( $context['type'] ?? '' );
$status_pill  = isset( $context['status_pill'] ) && is_array( $context['status_pill'] ) ? $context['status_pill'] : [ 'class' => '', 'label' => '' ];
$year_label   = (string) ( $context['year_label'] ?? '' );
$role_label   = (string) ( $context['role_label'] ?? '' );
$type_label   = (string) ( $context['type_label'] ?? '' );
$status_label = (string) ( $context['status_label'] ?? '' );
?>
<div class="meta-row">
	<?php if ( '' !== $year ) : ?>
		<div class="meta-item">
			<span class="meta-label"><?php echo esc_html( $year_label ); ?></span>
			<span class="meta-value"><?php echo esc_html( $year ); ?></span>
		</div>
	<?php endif; ?>
	<?php if ( '' !== $role ) : ?>
		<div class="meta-item">
			<span class="meta-label"><?php echo esc_html( $role_label ); ?></span>
			<span class="meta-value"><?php echo esc_html( $role ); ?></span>
		</div>
	<?php endif; ?>
	<?php if ( '' !== $type ) : ?>
		<div class="meta-item">
			<span class="meta-label"><?php echo esc_html( $type_label ); ?></span>
			<span class="meta-value"><?php echo esc_html( $type ); ?></span>
		</div>
	<?php endif; ?>
	<?php if ( '' !== $status_pill['class'] ) : ?>
		<div class="meta-item">
			<span class="meta-label"><?php echo esc_html( $status_label ); ?></span>
			<?php echo freshfolio_render_pill( $status_pill['class'], $status_pill['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes attrs. ?>
		</div>
	<?php endif; ?>
</div>
