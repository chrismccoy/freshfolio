<?php
/**
 * Contact form card partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_contact_form_context();

$status   = isset( $_GET['freshfolio_contact'] ) ? sanitize_key( wp_unslash( $_GET['freshfolio_contact'] ) ) : '';
$messages = freshfolio_contact_status_meta();

$eyebrow         = (string) ( $context['eyebrow'] ?? '' );
$heading         = (string) ( $context['heading'] ?? '' );
$ph_name         = (string) ( $context['ph_name'] ?? '' );
$ph_email        = (string) ( $context['ph_email'] ?? '' );
$ph_company      = (string) ( $context['ph_company'] ?? '' );
$msg_placeholder = (string) ( $context['msg_placeholder'] ?? '' );
$project_types   = isset( $context['project_types'] ) && is_array( $context['project_types'] ) ? $context['project_types'] : [];
$budgets         = isset( $context['budgets'] ) && is_array( $context['budgets'] ) ? $context['budgets'] : [];
?>
<article class="card form-card" id="contact-form">
	<span class="section-label"><?php echo esc_html( $eyebrow ); ?></span>
	<h2 class="headline h-form-card">
		<?php echo esc_html( $heading ); ?>
	</h2>

	<?php if ( '' !== $status && isset( $messages[ $status ] ) ) : ?>
		<p
			class="<?php echo esc_attr( $messages[ $status ]['class'] ); ?> contact-notice"
			role="status"
		>
			<?php echo esc_html( $messages[ $status ]['text'] ); ?>
		</p>
	<?php endif; ?>

	<form
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		aria-label="<?php esc_attr_e( 'Contact form', FRESHFOLIO_TEXTDOMAIN ); ?>"
		novalidate
	>
		<input type="hidden" name="action" value="<?php echo esc_attr( FRESHFOLIO_CONTACT_ACTION ); ?>" />
		<?php wp_nonce_field( FRESHFOLIO_CONTACT_ACTION, FRESHFOLIO_CONTACT_NONCE ); ?>

		<div class="honeypot" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
			<label for="freshfolio-url-check"><?php esc_html_e( 'Leave this field empty', FRESHFOLIO_TEXTDOMAIN ); ?></label>
			<input type="text" id="freshfolio-url-check" name="freshfolio_url_check" tabindex="-1" autocomplete="off" />
		</div>

		<div class="form-row">
			<div class="form-field">
				<label for="contact-name">
					<?php esc_html_e( 'Name', FRESHFOLIO_TEXTDOMAIN ); ?>
					<span class="required" aria-hidden="true">*</span>
				</label>
				<input type="text" id="contact-name" name="name" required aria-required="true" autocomplete="name" placeholder="<?php echo esc_attr( $ph_name ); ?>" />
			</div>
			<div class="form-field">
				<label for="contact-email">
					<?php esc_html_e( 'Email', FRESHFOLIO_TEXTDOMAIN ); ?>
					<span class="required" aria-hidden="true">*</span>
				</label>
				<input type="email" id="contact-email" name="email" required aria-required="true" autocomplete="email" placeholder="<?php echo esc_attr( $ph_email ); ?>" />
			</div>
		</div>

		<div class="form-row">
			<div class="form-field">
				<label for="contact-company">
					<?php esc_html_e( 'Company', FRESHFOLIO_TEXTDOMAIN ); ?>
					<span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span>
				</label>
				<input type="text" id="contact-company" name="company" autocomplete="organization" placeholder="<?php echo esc_attr( $ph_company ); ?>" />
			</div>
			<?php if ( ! empty( $project_types ) ) : ?>
				<div class="form-field">
					<label for="contact-type"><?php esc_html_e( 'Project type', FRESHFOLIO_TEXTDOMAIN ); ?></label>
					<select id="contact-type" name="project_type">
						<option value=""><?php esc_html_e( 'Select...', FRESHFOLIO_TEXTDOMAIN ); ?></option>
						<?php foreach ( $project_types as $val => $lbl ) : ?>
							<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $lbl ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $budgets ) ) : ?>
			<div class="form-field">
				<label><?php esc_html_e( 'Budget range', FRESHFOLIO_TEXTDOMAIN ); ?> <span class="optional"><?php esc_html_e( 'optional', FRESHFOLIO_TEXTDOMAIN ); ?></span></label>
				<div class="form-budget" role="radiogroup" aria-label="<?php esc_attr_e( 'Budget range', FRESHFOLIO_TEXTDOMAIN ); ?>">
					<?php foreach ( $budgets as $val => $lbl ) :
						$id = 'budget-' . sanitize_html_class( $val );
						?>
						<input type="radio" id="<?php echo esc_attr( $id ); ?>" name="budget" value="<?php echo esc_attr( $val ); ?>" />
						<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $lbl ); ?></label>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="form-field">
			<label for="contact-message">
				<?php esc_html_e( 'What are you building?', FRESHFOLIO_TEXTDOMAIN ); ?>
				<span class="required" aria-hidden="true">*</span>
			</label>
			<textarea id="contact-message" name="message" required aria-required="true" placeholder="<?php echo esc_attr( $msg_placeholder ); ?>"></textarea>
			<span class="hint">
				<?php esc_html_e( 'Sharing more context up front makes for a more useful first reply.', FRESHFOLIO_TEXTDOMAIN ); ?>
			</span>
		</div>

		<div class="form-consent">
			<input type="checkbox" id="contact-consent" name="consent" required aria-required="true" />
			<label for="contact-consent">
				<?php esc_html_e( "I'm OK with the site owner storing this message for the purpose of replying.", FRESHFOLIO_TEXTDOMAIN ); ?>
			</label>
		</div>

		<div class="form-footer">
			<button type="submit" class="btn-blue">
				<?php esc_html_e( 'Send message', FRESHFOLIO_TEXTDOMAIN ); ?>
				<?php freshfolio_render_icon( 'fa-solid fa-paper-plane' ); ?>
			</button>
			<span class="meta">
				<?php freshfolio_render_icon( 'fa-solid fa-shield-halved' ); ?>
				<?php esc_html_e( 'Replies within 1 business day', FRESHFOLIO_TEXTDOMAIN ); ?>
			</span>
		</div>
	</form>
</article>
