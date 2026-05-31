<?php
/**
 * Shared i18n strings used by every admin script.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Base i18n map shared by every admin script's `i18n` block.
 */
function freshfolio_admin_i18n_base() {
	return [
		'cancel'       => __( 'Cancel', FRESHFOLIO_TEXTDOMAIN ),
		'dismiss'      => __( 'Dismiss', FRESHFOLIO_TEXTDOMAIN ),
		'failed'       => __( 'Action failed.', FRESHFOLIO_TEXTDOMAIN ),
		'networkError' => __( 'Network error. Try again.', FRESHFOLIO_TEXTDOMAIN ),
		'working'      => __( 'Working...', FRESHFOLIO_TEXTDOMAIN ),
	];
}
