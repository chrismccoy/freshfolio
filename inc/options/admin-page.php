<?php
/**
 * Theme Options admin page.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the top-level admin menu entry and hook its asset enqueue.
 */
function freshfolio_register_options_page() {
	$hook = add_menu_page(
		__( 'Fresh Folio Options', FRESHFOLIO_TEXTDOMAIN ),
		__( 'Fresh Folio', FRESHFOLIO_TEXTDOMAIN ),
		'edit_theme_options',
		FRESHFOLIO_OPTIONS_PAGE,
		'freshfolio_render_options_page',
		'dashicons-media-code',
		61
	);

	add_action( 'admin_enqueue_scripts', function ( $hook_suffix ) use ( $hook ) {
		if ( $hook_suffix === $hook ) {
			freshfolio_enqueue_options_assets();
		}
	} );
}
add_action( 'admin_menu', 'freshfolio_register_options_page' );

/**
 * Enqueue the options-page stylesheet, modal lib, and AJAX save script.
 */
function freshfolio_enqueue_options_assets() {
	wp_enqueue_style(
		'freshfolio-options-admin',
		FRESHFOLIO_URI . '/assets/admin/css/options.css',
		[],
		freshfolio_asset_version( 'assets/admin/css/options.css' )
	);

	wp_enqueue_script(
		'freshfolio-modal',
		FRESHFOLIO_URI . '/assets/admin/js/modal.js',
		[],
		freshfolio_asset_version( 'assets/admin/js/modal.js' ),
		true
	);

	wp_enqueue_script(
		'freshfolio-options-admin',
		FRESHFOLIO_URI . '/assets/admin/js/options.js',
		[ 'freshfolio-modal' ],
		freshfolio_asset_version( 'assets/admin/js/options.js' ),
		true
	);

	wp_localize_script( 'freshfolio-options-admin', 'freshfolioOptions', [
		'restUrl'      => esc_url_raw( rest_url( 'freshfolio/v1/options' ) ),
		'restResetUrl' => esc_url_raw( rest_url( 'freshfolio/v1/options/reset' ) ),
		'nonce'        => wp_create_nonce( 'wp_rest' ),
		'i18n'         => array_merge( freshfolio_admin_i18n_base(), [
			'save'         => __( 'Save changes', FRESHFOLIO_TEXTDOMAIN ),
			'saving'       => __( 'Saving...', FRESHFOLIO_TEXTDOMAIN ),
			'saved'        => __( 'Saved', FRESHFOLIO_TEXTDOMAIN ),
			'saveFailed'   => __( 'Save failed', FRESHFOLIO_TEXTDOMAIN ),
			'unsavedTab'   => __( 'You have unsaved changes on this tab. Switch anyway?', FRESHFOLIO_TEXTDOMAIN ),
			'unsavedLeave' => __( 'You have unsaved changes. Leave anyway?', FRESHFOLIO_TEXTDOMAIN ),
			'modalTitle'   => __( 'Unsaved changes', FRESHFOLIO_TEXTDOMAIN ),
			'modalConfirm' => __( 'Switch tab', FRESHFOLIO_TEXTDOMAIN ),
			'modalCancel'  => __( 'Cancel', FRESHFOLIO_TEXTDOMAIN ),
			'reset'        => __( 'Reset to defaults', FRESHFOLIO_TEXTDOMAIN ),
			'resetting'    => __( 'Resetting...', FRESHFOLIO_TEXTDOMAIN ),
			'resetTitle'   => __( 'Reset this tab?', FRESHFOLIO_TEXTDOMAIN ),
			'resetBody'    => __( 'All fields in this tab will be reset to their original default values and saved immediately. This cannot be undone.', FRESHFOLIO_TEXTDOMAIN ),
			'resetConfirm' => __( 'Reset and save', FRESHFOLIO_TEXTDOMAIN ),
			'resetDone'    => __( 'Tab reset to defaults.', FRESHFOLIO_TEXTDOMAIN ),
			'resetFailed'  => __( 'Reset failed.', FRESHFOLIO_TEXTDOMAIN ),
		] ),
	] );
}

/**
 * Render the options page markup.
 */
function freshfolio_render_options_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$schema = freshfolio_options_schema();
	$values = freshfolio_get_options_with_defaults();
	?>
	<div class="wrap freshfolio-options-wrap">
		<h1><?php esc_html_e( 'Fresh Folio Options', FRESHFOLIO_TEXTDOMAIN ); ?></h1>

		<div class="freshfolio-tabs">
			<nav class="freshfolio-tabs-nav" aria-label="<?php esc_attr_e( 'Sections', FRESHFOLIO_TEXTDOMAIN ); ?>" role="tablist">
				<?php $first = true; foreach ( $schema as $slug => $section ) : ?>
					<button
						type="button"
						class="freshfolio-tab-btn <?php echo $first ? 'is-active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo $first ? 'true' : 'false'; ?>"
						aria-controls="freshfolio-panel-<?php echo esc_attr( $slug ); ?>"
						id="freshfolio-tab-<?php echo esc_attr( $slug ); ?>"
						data-target="freshfolio-panel-<?php echo esc_attr( $slug ); ?>"
					>
						<span class="dashicons <?php echo esc_attr( $section['icon'] ); ?>" aria-hidden="true"></span>
						<?php echo esc_html( $section['label'] ); ?>
						<span class="freshfolio-tab-dirty" aria-hidden="true" hidden></span>
					</button>
				<?php $first = false; endforeach; ?>
			</nav>

			<div class="freshfolio-tabs-panels">
				<?php $first = true; foreach ( $schema as $slug => $section ) : ?>
					<section
						class="freshfolio-tab-panel <?php echo $first ? 'is-active' : ''; ?>"
						id="freshfolio-panel-<?php echo esc_attr( $slug ); ?>"
						role="tabpanel"
						aria-labelledby="freshfolio-tab-<?php echo esc_attr( $slug ); ?>"
						<?php echo $first ? '' : 'hidden'; ?>
					>
						<form class="freshfolio-tab-form" data-tab="<?php echo esc_attr( $slug ); ?>" novalidate>
							<h2><?php echo esc_html( $section['label'] ); ?></h2>
							<table class="form-table" role="presentation">
								<tbody>
									<?php foreach ( $section['fields'] as $key => $field ) :
										$value = isset( $values[ $key ] ) ? $values[ $key ] : '';
										freshfolio_render_options_row( $key, $field, $value );
									endforeach; ?>
								</tbody>
							</table>
							<div class="freshfolio-tab-footer">
								<button type="submit" class="button button-primary freshfolio-tab-save">
									<?php esc_html_e( 'Save changes', FRESHFOLIO_TEXTDOMAIN ); ?>
								</button>
								<button type="button" class="button button-link-delete freshfolio-tab-reset">
									<?php esc_html_e( 'Reset to defaults', FRESHFOLIO_TEXTDOMAIN ); ?>
								</button>
							</div>
						</form>
					</section>
				<?php $first = false; endforeach; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render a single `<tr>` row inside a section's form-table.
 */
function freshfolio_render_options_row( $key, $field, $value ) {
	$id   = 'freshfolio-field-' . sanitize_html_class( $key );
	$type = isset( $field['type'] ) ? $field['type'] : 'text';
	$desc = isset( $field['description'] ) ? $field['description'] : '';
	?>
	<tr>
		<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
		<td>
			<?php
			freshfolio_render_options_field( $id, $key, $type, $value, $field );
			if ( '' !== $desc ) {
				printf(
					'<p class="description">%s</p>',
					wp_kses(
						$desc,
						[
							'code'   => [],
							'em'     => [],
							'strong' => [],
							'a'      => [ 'href' => true, 'rel' => true, 'target' => true ],
						]
					)
				);
			}
			?>
		</td>
	</tr>
	<?php
}

/**
 * Dispatch a field render call to the renderer that matches its type.
 */
function freshfolio_render_options_field( $id, $key, $type, $value, array $field ) {
	switch ( $type ) {
		case 'checkbox':
			freshfolio_render_options_field_checkbox( $id, $key, $value );
			return;
		case 'select':
			freshfolio_render_options_field_select( $id, $key, $value, $field );
			return;
		case 'html':
		case 'textarea':
			freshfolio_render_options_field_textarea( $id, $key, $value );
			return;
		case 'number':
			freshfolio_render_options_field_number( $id, $key, $value, $field );
			return;
		default:
			freshfolio_render_options_field_input( $id, $key, $type, $value );
	}
}

/**
 * Render a checkbox input wrapped in an "Enabled" label.
 */
function freshfolio_render_options_field_checkbox( $id, $key, $value ) {
	printf(
		'<label><input type="checkbox" id="%1$s" data-field-key="%2$s" data-field-type="checkbox" value="1" %3$s /> %4$s</label>',
		esc_attr( $id ),
		esc_attr( $key ),
		checked( '1', (string) $value, false ),
		esc_html__( 'Enabled', FRESHFOLIO_TEXTDOMAIN )
	);
}

/**
 * Render a `<select>` from the schema-declared `choices` map.
 */
function freshfolio_render_options_field_select( $id, $key, $value, array $field ) {
	$choices = isset( $field['choices'] ) && is_array( $field['choices'] ) ? $field['choices'] : [];
	printf( '<select id="%1$s" data-field-key="%2$s" data-field-type="select">', esc_attr( $id ), esc_attr( $key ) );
	foreach ( $choices as $opt_val => $opt_label ) {
		printf(
			'<option value="%1$s" %2$s>%3$s</option>',
			esc_attr( $opt_val ),
			selected( (string) $value, (string) $opt_val, false ),
			esc_html( $opt_label )
		);
	}
	echo '</select>';
}

/**
 * Render a `<textarea>` input.
 */
function freshfolio_render_options_field_textarea( $id, $key, $value ) {
	printf(
		'<textarea id="%1$s" data-field-key="%2$s" data-field-type="textarea" rows="4">%3$s</textarea>',
		esc_attr( $id ),
		esc_attr( $key ),
		esc_textarea( (string) $value )
	);
}

/**
 * Render a numeric `<input type="number">` with schema-declared bounds.
 */
function freshfolio_render_options_field_number( $id, $key, $value, array $field ) {
	$min = isset( $field['min'] ) ? (int) $field['min'] : '';
	$max = isset( $field['max'] ) ? (int) $field['max'] : '';
	printf(
		'<input type="number" id="%1$s" data-field-key="%2$s" data-field-type="number" value="%3$s" min="%4$s" max="%5$s" />',
		esc_attr( $id ),
		esc_attr( $key ),
		esc_attr( (string) $value ),
		esc_attr( (string) $min ),
		esc_attr( (string) $max )
	);
}

/**
 * Render a plain text-style input.
 */
function freshfolio_render_options_field_input( $id, $key, $type, $value ) {
	$input_type = in_array( $type, [ 'url', 'email' ], true ) ? $type : 'text';
	printf(
		'<input type="%5$s" id="%1$s" data-field-key="%2$s" data-field-type="%4$s" value="%3$s" />',
		esc_attr( $id ),
		esc_attr( $key ),
		esc_attr( (string) $value ),
		esc_attr( $type ),
		esc_attr( $input_type )
	);
}
