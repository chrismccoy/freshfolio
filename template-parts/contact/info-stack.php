<?php
/**
 * Contact info-stack sidebar partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_contact_info_stack_context();

$email           = (string) ( $context['email'] ?? '' );
$email_label     = (string) ( $context['email_label'] ?? '' );
$calendar_url    = (string) ( $context['calendar_url'] ?? '' );
$calendar_label  = (string) ( $context['calendar_label'] ?? '' );
$calendar_body   = (string) ( $context['calendar_body'] ?? '' );
$calendar_cta    = (string) ( $context['calendar_cta'] ?? '' );
$timezone        = (string) ( $context['timezone'] ?? '' );
$tz_label        = (string) ( $context['tz_label'] ?? '' );
$elsewhere_label = (string) ( $context['elsewhere_label'] ?? '' );
$elsewhere_body  = (string) ( $context['elsewhere_body'] ?? '' );
$socials         = isset( $context['socials'] ) && is_array( $context['socials'] ) ? $context['socials'] : [];
?>
<aside class="info-stack" aria-label="<?php esc_attr_e( 'Contact information', FRESHFOLIO_TEXTDOMAIN ); ?>">

	<?php if ( '' !== $email ) : ?>
		<div class="info-card">
			<div class="info-icon"><?php freshfolio_render_icon( 'fa-solid fa-envelope' ); ?></div>
			<div>
				<div class="ttl"><?php echo esc_html( $email_label ); ?></div>
				<div class="body">
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( '' !== $calendar_url ) : ?>
		<div class="info-card">
			<div class="info-icon green"><?php freshfolio_render_icon( 'fa-solid fa-calendar-check' ); ?></div>
			<div>
				<div class="ttl"><?php echo esc_html( $calendar_label ); ?></div>
				<div class="body">
					<?php echo esc_html( $calendar_body ); ?>
					<a href="<?php echo esc_url( $calendar_url ); ?>" target="_blank" rel="noopener">
						<?php echo esc_html( $calendar_cta ); ?>
					</a>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( '' !== $timezone ) : ?>
		<div class="info-card">
			<div class="info-icon purple"><?php freshfolio_render_icon( 'fa-solid fa-clock' ); ?></div>
			<div>
				<div class="ttl"><?php echo esc_html( $tz_label ); ?></div>
				<div class="body"><?php echo esc_html( $timezone ); ?></div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $socials ) ) : ?>
		<div class="info-card">
			<div class="info-icon"><?php freshfolio_render_icon( 'fa-solid fa-link' ); ?></div>
			<div>
				<div class="ttl"><?php echo esc_html( $elsewhere_label ); ?></div>
				<div class="body"><?php echo esc_html( $elsewhere_body ); ?></div>
				<nav aria-label="<?php esc_attr_e( 'Social profiles', FRESHFOLIO_TEXTDOMAIN ); ?>" class="social-row">
					<?php foreach ( $socials as $link ) : ?>
						<a href="<?php echo esc_url( $link['url'] ); ?>" aria-label="<?php echo esc_attr( $link['label'] ); ?>" rel="me noopener" target="_blank">
							<?php freshfolio_render_icon( $link['icon'] ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			</div>
		</div>
	<?php endif; ?>

</aside>
