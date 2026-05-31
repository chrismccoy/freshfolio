<?php
/**
 * Multi-step contact/quote wizard partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_contact_form_context();

$status   = isset( $_GET['freshfolio_contact'] ) ? sanitize_key( wp_unslash( $_GET['freshfolio_contact'] ) ) : '';
$messages = freshfolio_contact_status_meta();

$eyebrow         = (string) ( $context['eyebrow'] ?? '' );
$heading         = (string) ( $context['heading'] ?? '' );
$msg_placeholder = (string) ( $context['msg_placeholder'] ?? '' );

$services         = isset( $context['services'] ) && is_array( $context['services'] ) ? $context['services'] : [];
$tech_options     = isset( $context['tech_options'] ) && is_array( $context['tech_options'] ) ? $context['tech_options'] : [];
$timelines        = isset( $context['timelines'] ) && is_array( $context['timelines'] ) ? $context['timelines'] : [];
$timeline_default = (string) ( $context['timeline_default'] ?? '' );
$budget_min       = (int) ( $context['budget_min'] ?? 1000 );
$budget_max       = (int) ( $context['budget_max'] ?? 50000 );
$budget_step      = (int) ( $context['budget_step'] ?? 1000 );
$budget_default   = (int) ( $context['budget_default'] ?? 10000 );
$budget_prefix    = (string) ( $context['budget_prefix'] ?? '$' );

$budget_min_fmt = $budget_prefix . number_format( $budget_min );
$budget_max_fmt = $budget_prefix . number_format( $budget_max ) . '+';
$budget_def_fmt = $budget_prefix . number_format( $budget_default );

$referrals = [
	'google'    => __( 'Google Search', FRESHFOLIO_TEXTDOMAIN ),
	'social'    => __( 'Social Media (Twitter / X)', FRESHFOLIO_TEXTDOMAIN ),
	'github'    => __( 'GitHub', FRESHFOLIO_TEXTDOMAIN ),
	'blog'      => __( 'Blog Article', FRESHFOLIO_TEXTDOMAIN ),
	'referral'  => __( 'Referral / Word of Mouth', FRESHFOLIO_TEXTDOMAIN ),
	'other'     => __( 'Other', FRESHFOLIO_TEXTDOMAIN ),
];
?>
<article class="wizard" id="contact-form" data-wizard>

	<?php if ( '' !== $status && isset( $messages[ $status ] ) ) : ?>
		<p
			class="<?php echo esc_attr( $messages[ $status ]['class'] ); ?> contact-notice"
			role="status"
		>
			<?php echo esc_html( $messages[ $status ]['text'] ); ?>
		</p>
	<?php endif; ?>

	<div class="wizard-stepper" aria-hidden="true">
		<div class="wizard-stepper-track">
			<div class="step-dot active" data-step-dot="1">1</div>
			<div class="step-line" data-step-line="1"></div>
			<div class="step-dot inactive" data-step-dot="2">2</div>
			<div class="step-line" data-step-line="2"></div>
			<div class="step-dot inactive" data-step-dot="3">3</div>
			<div class="step-line" data-step-line="3"></div>
			<div class="step-dot inactive" data-step-dot="4">4</div>
		</div>
		<div class="wizard-stepper-labels">
			<span class="is-current"><?php esc_html_e( 'Services', FRESHFOLIO_TEXTDOMAIN ); ?></span>
			<span><?php esc_html_e( 'Details', FRESHFOLIO_TEXTDOMAIN ); ?></span>
			<span><?php esc_html_e( 'About You', FRESHFOLIO_TEXTDOMAIN ); ?></span>
			<span><?php esc_html_e( 'Review', FRESHFOLIO_TEXTDOMAIN ); ?></span>
		</div>
	</div>

	<form
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		aria-label="<?php esc_attr_e( 'Quote wizard', FRESHFOLIO_TEXTDOMAIN ); ?>"
		class="wizard-form"
		novalidate
	>
		<input type="hidden" name="action" value="<?php echo esc_attr( FRESHFOLIO_CONTACT_ACTION ); ?>" />
		<?php wp_nonce_field( FRESHFOLIO_CONTACT_ACTION, FRESHFOLIO_CONTACT_NONCE ); ?>

		<div class="honeypot" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
			<label for="freshfolio-wz-url"><?php esc_html_e( 'Leave this field empty', FRESHFOLIO_TEXTDOMAIN ); ?></label>
			<input type="text" id="freshfolio-wz-url" name="freshfolio_url_check" tabindex="-1" autocomplete="off" />
		</div>

		<input type="hidden" name="name" value="" data-agg="name" />
		<input type="hidden" name="project_type" value="" data-agg="project_type" />
		<input type="hidden" name="budget" value="" data-agg="budget" />

		<section class="wizard-step is-active" data-step="1">
			<div class="card form-card wizard-card">
				<span class="section-label"><?php esc_html_e( 'Step 1 of 4', FRESHFOLIO_TEXTDOMAIN ); ?></span>
				<h2 class="headline h-form-card"><?php esc_html_e( 'What do you need?', FRESHFOLIO_TEXTDOMAIN ); ?></h2>
				<p class="wizard-lede"><?php esc_html_e( 'Select all services that apply to your project.', FRESHFOLIO_TEXTDOMAIN ); ?></p>

				<?php if ( ! empty( $services ) ) : ?>
					<div class="service-grid" role="group" aria-label="<?php esc_attr_e( 'Services needed', FRESHFOLIO_TEXTDOMAIN ); ?>">
						<?php foreach ( $services as $slug => $svc ) :
							$id = 'svc-' . sanitize_html_class( $slug );
							?>
							<label class="service-card" for="<?php echo esc_attr( $id ); ?>" data-tone="<?php echo esc_attr( $svc['tone'] ); ?>">
								<input
									type="checkbox"
									id="<?php echo esc_attr( $id ); ?>"
									name="services[]"
									value="<?php echo esc_attr( $slug ); ?>"
									data-label="<?php echo esc_attr( $svc['label'] ); ?>"
									class="service-input"
								/>
								<span class="check-icon" aria-hidden="true">
									<?php freshfolio_render_icon( 'fa-solid fa-check' ); ?>
								</span>
								<span class="service-icon">
									<?php freshfolio_render_icon( $svc['icon'] ); ?>
								</span>
								<span class="service-title"><?php echo esc_html( $svc['label'] ); ?></span>
								<?php if ( '' !== $svc['blurb'] ) : ?>
									<span class="service-blurb"><?php echo esc_html( $svc['blurb'] ); ?></span>
								<?php endif; ?>
							</label>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="wizard-actions wizard-actions--end">
					<button type="button" class="btn-blue" data-next="2">
						<?php esc_html_e( 'Continue', FRESHFOLIO_TEXTDOMAIN ); ?>
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
					</button>
				</div>
			</div>
		</section>

		<section class="wizard-step" data-step="2">
			<div class="card form-card wizard-card">
				<span class="section-label"><?php esc_html_e( 'Step 2 of 4', FRESHFOLIO_TEXTDOMAIN ); ?></span>
				<h2 class="headline h-form-card"><?php esc_html_e( 'Project details', FRESHFOLIO_TEXTDOMAIN ); ?></h2>
				<p class="wizard-lede"><?php esc_html_e( 'The more detail you share, the more accurate the estimate.', FRESHFOLIO_TEXTDOMAIN ); ?></p>

				<div class="form-field">
					<label for="wz-description">
						<?php esc_html_e( 'Project description', FRESHFOLIO_TEXTDOMAIN ); ?>
						<span class="required" aria-hidden="true">*</span>
					</label>
					<textarea id="wz-description" name="message" rows="5" required aria-required="true" placeholder="<?php echo esc_attr( $msg_placeholder ); ?>"></textarea>
				</div>

				<?php if ( ! empty( $tech_options ) ) : ?>
					<div class="form-field">
						<label for="wz-tech">
							<?php esc_html_e( 'Tech preference', FRESHFOLIO_TEXTDOMAIN ); ?>
							<span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span>
						</label>
						<select id="wz-tech" name="tech_pref">
							<option value=""><?php esc_html_e( 'Any preference on tech stack?', FRESHFOLIO_TEXTDOMAIN ); ?></option>
							<?php foreach ( $tech_options as $val => $lbl ) : ?>
								<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $lbl ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>

				<div class="form-field">
					<label for="wz-references">
						<?php esc_html_e( 'Reference sites', FRESHFOLIO_TEXTDOMAIN ); ?>
						<span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span>
					</label>
					<input type="text" id="wz-references" name="references" placeholder="https://example.com, https://inspiration.dev" />
					<span class="hint"><?php esc_html_e( 'Comma-separated URLs of sites you like or want to emulate.', FRESHFOLIO_TEXTDOMAIN ); ?></span>
				</div>

				<div class="form-field">
					<label for="wz-budget"><?php esc_html_e( 'Estimated budget', FRESHFOLIO_TEXTDOMAIN ); ?></label>
					<div class="budget-card">
						<div class="budget-head">
							<span class="budget-min"><?php echo esc_html( $budget_min_fmt ); ?></span>
							<div class="budget-display">
								<div class="budget-amount" data-budget-display><?php echo esc_html( $budget_def_fmt ); ?></div>
								<div class="budget-caption"><?php esc_html_e( 'Selected budget', FRESHFOLIO_TEXTDOMAIN ); ?></div>
							</div>
							<span class="budget-max"><?php echo esc_html( $budget_max_fmt ); ?></span>
						</div>
						<input
							type="range"
							id="wz-budget"
							name="budget_raw"
							min="<?php echo esc_attr( $budget_min ); ?>"
							max="<?php echo esc_attr( $budget_max ); ?>"
							value="<?php echo esc_attr( $budget_default ); ?>"
							step="<?php echo esc_attr( $budget_step ); ?>"
							class="budget-slider"
							data-budget-slider
							data-budget-prefix="<?php echo esc_attr( $budget_prefix ); ?>"
						/>
					</div>
				</div>

				<?php if ( ! empty( $timelines ) ) : ?>
					<div class="form-field">
						<label><?php esc_html_e( 'Timeline', FRESHFOLIO_TEXTDOMAIN ); ?></label>
						<input type="hidden" name="timeline" value="<?php echo esc_attr( $timeline_default ); ?>" data-timeline-value />
						<div class="timeline-pills" role="radiogroup" aria-label="<?php esc_attr_e( 'Project timeline', FRESHFOLIO_TEXTDOMAIN ); ?>">
							<?php foreach ( $timelines as $val => $lbl ) :
								$is_default = '' !== $timeline_default && $val === $timeline_default;
								?>
								<button
									type="button"
									class="timeline-pill<?php echo $is_default ? ' selected' : ''; ?>"
									data-timeline="<?php echo esc_attr( $val ); ?>"
									data-label="<?php echo esc_attr( $lbl ); ?>"
								>
									<?php echo esc_html( $lbl ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="wizard-actions">
					<button type="button" class="wizard-back" data-prev="1">
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
						<?php esc_html_e( 'Back', FRESHFOLIO_TEXTDOMAIN ); ?>
					</button>
					<button type="button" class="btn-blue" data-next="3">
						<?php esc_html_e( 'Continue', FRESHFOLIO_TEXTDOMAIN ); ?>
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
					</button>
				</div>
			</div>
		</section>

		<section class="wizard-step" data-step="3">
			<div class="card form-card wizard-card">
				<span class="section-label"><?php esc_html_e( 'Step 3 of 4', FRESHFOLIO_TEXTDOMAIN ); ?></span>
				<h2 class="headline h-form-card"><?php esc_html_e( 'About you', FRESHFOLIO_TEXTDOMAIN ); ?></h2>
				<p class="wizard-lede"><?php esc_html_e( "Let me know who I'll be working with.", FRESHFOLIO_TEXTDOMAIN ); ?></p>

				<div class="form-row">
					<div class="form-field">
						<label for="wz-first">
							<?php esc_html_e( 'First name', FRESHFOLIO_TEXTDOMAIN ); ?>
							<span class="required" aria-hidden="true">*</span>
						</label>
						<input type="text" id="wz-first" name="first_name" required aria-required="true" autocomplete="given-name" placeholder="Jane" />
					</div>
					<div class="form-field">
						<label for="wz-last">
							<?php esc_html_e( 'Last name', FRESHFOLIO_TEXTDOMAIN ); ?>
							<span class="required" aria-hidden="true">*</span>
						</label>
						<input type="text" id="wz-last" name="last_name" required aria-required="true" autocomplete="family-name" placeholder="Smith" />
					</div>
				</div>

				<div class="form-field">
					<label for="wz-email">
						<?php esc_html_e( 'Email', FRESHFOLIO_TEXTDOMAIN ); ?>
						<span class="required" aria-hidden="true">*</span>
					</label>
					<input type="email" id="wz-email" name="email" required aria-required="true" autocomplete="email" placeholder="jane@company.com" />
				</div>

				<div class="form-row">
					<div class="form-field">
						<label for="wz-phone">
							<?php esc_html_e( 'Phone', FRESHFOLIO_TEXTDOMAIN ); ?>
							<span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span>
						</label>
						<input type="tel" id="wz-phone" name="phone" autocomplete="tel" placeholder="+1 (555) 000-0000" />
					</div>
					<div class="form-field">
						<label for="wz-company">
							<?php esc_html_e( 'Company', FRESHFOLIO_TEXTDOMAIN ); ?>
							<span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span>
						</label>
						<input type="text" id="wz-company" name="company" autocomplete="organization" placeholder="Acme Inc." />
					</div>
				</div>

				<div class="form-field">
					<label for="wz-website">
						<?php esc_html_e( 'Company website', FRESHFOLIO_TEXTDOMAIN ); ?>
						<span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span>
					</label>
					<input type="url" id="wz-website" name="website" autocomplete="url" placeholder="https://yourcompany.com" />
				</div>

				<div class="form-field">
					<label for="wz-referral"><?php esc_html_e( 'How did you find me?', FRESHFOLIO_TEXTDOMAIN ); ?></label>
					<select id="wz-referral" name="referral">
						<option value=""><?php esc_html_e( 'Select one...', FRESHFOLIO_TEXTDOMAIN ); ?></option>
						<?php foreach ( $referrals as $val => $lbl ) : ?>
							<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $lbl ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="wizard-actions">
					<button type="button" class="wizard-back" data-prev="2">
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
						<?php esc_html_e( 'Back', FRESHFOLIO_TEXTDOMAIN ); ?>
					</button>
					<button type="button" class="btn-blue" data-next="4">
						<?php esc_html_e( 'Review', FRESHFOLIO_TEXTDOMAIN ); ?>
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-right' ); ?>
					</button>
				</div>
			</div>
		</section>

		<section class="wizard-step wizard-success-wrap" data-step="success" hidden>
			<div class="card form-card wizard-card wizard-success">
				<div class="wizard-success-icon">
					<?php freshfolio_render_icon( 'fa-solid fa-check' ); ?>
				</div>
				<h2><?php esc_html_e( 'Request sent!', FRESHFOLIO_TEXTDOMAIN ); ?></h2>
				<p data-success-message>
					<?php esc_html_e( "Thanks for reaching out. I'll review your project and get back within 24 hours.", FRESHFOLIO_TEXTDOMAIN ); ?>
				</p>
				<div class="wizard-actions wizard-actions--end" style="justify-content:center;">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-blue">
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
						<?php esc_html_e( 'Back to home', FRESHFOLIO_TEXTDOMAIN ); ?>
					</a>
				</div>
			</div>
		</section>

		<section class="wizard-step" data-step="4">
			<div class="card form-card wizard-card">
				<span class="section-label"><?php esc_html_e( 'Step 4 of 4', FRESHFOLIO_TEXTDOMAIN ); ?></span>
				<h2 class="headline h-form-card"><?php esc_html_e( 'Review & submit', FRESHFOLIO_TEXTDOMAIN ); ?></h2>
				<p class="wizard-lede"><?php esc_html_e( 'Double-check everything looks good before sending.', FRESHFOLIO_TEXTDOMAIN ); ?></p>

				<div class="review-grid">
					<div class="review-cell">
						<div class="review-label"><?php esc_html_e( 'Services', FRESHFOLIO_TEXTDOMAIN ); ?></div>
						<div class="review-value" data-review="services">
							<span class="review-empty"><?php esc_html_e( 'None selected', FRESHFOLIO_TEXTDOMAIN ); ?></span>
						</div>
					</div>
					<div class="review-cell">
						<div class="review-label"><?php esc_html_e( 'Budget', FRESHFOLIO_TEXTDOMAIN ); ?></div>
						<div class="review-value review-budget" data-review="budget"><?php echo esc_html( $budget_def_fmt ); ?></div>
					</div>
					<div class="review-cell">
						<div class="review-label"><?php esc_html_e( 'Timeline', FRESHFOLIO_TEXTDOMAIN ); ?></div>
						<div class="review-value" data-review="timeline">
							<?php echo esc_html( '' !== $timeline_default && isset( $timelines[ $timeline_default ] ) ? $timelines[ $timeline_default ] : '-' ); ?>
						</div>
					</div>
					<div class="review-cell">
						<div class="review-label"><?php esc_html_e( 'Contact', FRESHFOLIO_TEXTDOMAIN ); ?></div>
						<div class="review-value" data-review="name">-</div>
						<div class="review-sub" data-review="email">-</div>
					</div>
				</div>

				<div class="review-cell review-cell--full">
					<div class="review-label"><?php esc_html_e( 'Project description', FRESHFOLIO_TEXTDOMAIN ); ?></div>
					<p class="review-description" data-review="description">
						<span class="review-empty"><?php esc_html_e( 'No description yet...', FRESHFOLIO_TEXTDOMAIN ); ?></span>
					</p>
				</div>

				<div class="review-cell review-cell--full" data-review-row="tech" hidden>
					<div class="review-label"><?php esc_html_e( 'Tech preference', FRESHFOLIO_TEXTDOMAIN ); ?></div>
					<div class="review-value" data-review="tech">-</div>
				</div>

				<div class="review-cell review-cell--full" data-review-row="references" hidden>
					<div class="review-label"><?php esc_html_e( 'Reference sites', FRESHFOLIO_TEXTDOMAIN ); ?></div>
					<div class="review-value review-references" data-review="references">-</div>
				</div>

				<div class="form-consent">
					<input type="checkbox" id="wz-consent" name="consent" required aria-required="true" />
					<label for="wz-consent">
						<?php esc_html_e( "I'm OK with the site owner storing this message for the purpose of replying.", FRESHFOLIO_TEXTDOMAIN ); ?>
					</label>
				</div>

				<div class="wizard-actions">
					<button type="button" class="wizard-back" data-prev="3">
						<?php freshfolio_render_icon( 'fa-solid fa-arrow-left' ); ?>
						<?php esc_html_e( 'Back', FRESHFOLIO_TEXTDOMAIN ); ?>
					</button>
					<button type="submit" class="btn-blue wizard-submit">
						<?php freshfolio_render_icon( 'fa-solid fa-paper-plane' ); ?>
						<?php esc_html_e( 'Send request', FRESHFOLIO_TEXTDOMAIN ); ?>
					</button>
				</div>
			</div>
		</section>
	</form>
</article>
