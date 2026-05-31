<?php
/**
 * Wizard sidebar availability + quick-contact + tech pills.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_contact_wizard_sidebar_context();

if ( null === $context ) {
	return;
}

$avail_title   = (string) ( $context['avail_title'] ?? '' );
$avail_body    = (string) ( $context['avail_body'] ?? '' );
$avail_next    = (string) ( $context['avail_next'] ?? '' );
$quick_eyebrow = (string) ( $context['quick_eyebrow'] ?? '' );
$quick_body    = (string) ( $context['quick_body'] ?? '' );
$quick_links   = isset( $context['quick_links'] ) && is_array( $context['quick_links'] ) ? $context['quick_links'] : [];
$tech_eyebrow  = (string) ( $context['tech_eyebrow'] ?? '' );
$pills         = isset( $context['pills'] ) && is_array( $context['pills'] ) ? $context['pills'] : [];
?>
<aside class="wizard-sidebar" aria-label="<?php esc_attr_e( 'Project info', FRESHFOLIO_TEXTDOMAIN ); ?>">

	<?php if ( '' !== $avail_title || '' !== $avail_body || '' !== $avail_next ) : ?>
		<div class="wizard-availability">
			<div class="wizard-availability-glow" aria-hidden="true"></div>
			<div class="wizard-availability-inner">
				<?php if ( '' !== $avail_title ) : ?>
					<div class="wizard-availability-head">
						<span class="wizard-availability-dot" aria-hidden="true"></span>
						<span class="wizard-availability-title"><?php echo esc_html( $avail_title ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $avail_body ) : ?>
					<p class="wizard-availability-body"><?php echo esc_html( $avail_body ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $avail_next ) : ?>
					<div class="wizard-availability-next">
						<?php freshfolio_render_icon( 'fa-solid fa-calendar' ); ?>
						<span><?php echo esc_html( $avail_next ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $quick_links ) ) : ?>
		<div class="card wizard-quick">
			<?php if ( '' !== $quick_eyebrow ) : ?>
				<div class="wizard-quick-eyebrow">
					<?php freshfolio_render_icon( 'fa-solid fa-bolt' ); ?>
					<?php echo esc_html( $quick_eyebrow ); ?>
				</div>
			<?php endif; ?>
			<?php if ( '' !== $quick_body ) : ?>
				<p class="wizard-quick-body"><?php echo esc_html( $quick_body ); ?></p>
			<?php endif; ?>
			<div class="wizard-quick-list">
				<?php foreach ( $quick_links as $link ) :
					$rel    = $link['is_external'] ? ' rel="noopener noreferrer"' : '';
					$target = $link['is_external'] ? ' target="_blank"' : '';
					?>
					<a
						href="<?php echo esc_url( $link['href'] ); ?>"
						class="wizard-quick-link"
						<?php echo $target . $rel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?>
					>
						<span class="wizard-quick-icon" aria-hidden="true">
							<?php freshfolio_render_icon( $link['icon'] ); ?>
						</span>
						<span class="wizard-quick-text">
							<span class="wizard-quick-label"><?php echo esc_html( $link['label'] ); ?></span>
							<span class="wizard-quick-value"><?php echo esc_html( $link['value'] ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $pills ) ) : ?>
		<div class="card wizard-tech">
			<?php if ( '' !== $tech_eyebrow ) : ?>
				<div class="wizard-tech-eyebrow">
					<?php freshfolio_render_icon( 'fa-solid fa-layer-group' ); ?>
					<?php echo esc_html( $tech_eyebrow ); ?>
				</div>
			<?php endif; ?>
			<div class="wizard-tech-pills">
				<?php foreach ( $pills as $pill ) : ?>
					<span class="wizard-tech-pill pill-<?php echo esc_attr( $pill['tone'] ); ?>">
						<?php echo esc_html( $pill['label'] ); ?>
					</span>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

</aside>
