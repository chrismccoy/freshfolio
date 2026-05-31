<?php
/**
 * Wizard hero
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_contact_wizard_hero_context();

$eyebrow      = (string) ( $context['eyebrow'] ?? '' );
$eyebrow_icon = (string) ( $context['eyebrow_icon'] ?? '' );
$title_pre    = (string) ( $context['title_pre'] ?? '' );
$title_accent = (string) ( $context['title_accent'] ?? '' );
$title_post   = (string) ( $context['title_post'] ?? '' );
$lead         = (string) ( $context['lead'] ?? '' );
$trust_cards  = isset( $context['trust_cards'] ) && is_array( $context['trust_cards'] ) ? $context['trust_cards'] : [];

$has_title = '' !== $title_pre || '' !== $title_accent || '' !== $title_post;
?>
<section class="wizard-hero">
	<div class="container-narrow">
		<?php if ( '' !== $eyebrow ) : ?>
			<div class="wizard-hero-eyebrow section-label">
				<?php if ( '' !== $eyebrow_icon ) : ?>
					<?php freshfolio_render_icon( $eyebrow_icon ); ?>
				<?php endif; ?>
				<?php echo esc_html( $eyebrow ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_title ) : ?>
			<h1 class="wizard-hero-title">
				<?php if ( '' !== $title_pre ) : ?>
					<?php echo esc_html( $title_pre ); ?>
				<?php endif; ?>
				<?php if ( '' !== $title_accent ) : ?>
					<?php echo '' !== $title_pre ? ' ' : ''; ?><span class="wizard-hero-title-accent"><?php echo esc_html( $title_accent ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $title_post ) : ?>
					<?php echo ( '' !== $title_pre || '' !== $title_accent ) ? ' ' : ''; ?><?php echo esc_html( $title_post ); ?>
				<?php endif; ?>
			</h1>
		<?php endif; ?>

		<?php if ( '' !== $lead ) : ?>
			<p class="wizard-hero-lead"><?php echo esc_html( $lead ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $trust_cards ) ) : ?>
		<div class="container-bento">
			<div class="wizard-trust-grid">
				<?php foreach ( $trust_cards as $card ) : ?>
					<div class="wizard-trust-card" data-tone="<?php echo esc_attr( $card['tone'] ); ?>">
						<?php if ( '' !== $card['icon'] ) : ?>
							<div class="wizard-trust-icon">
								<?php freshfolio_render_icon( $card['icon'] ); ?>
							</div>
						<?php endif; ?>
						<div class="wizard-trust-title"><?php echo esc_html( $card['title'] ); ?></div>
						<?php if ( '' !== $card['body'] ) : ?>
							<div class="wizard-trust-body"><?php echo esc_html( $card['body'] ); ?></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
