<?php
/**
 * Project Details metabox registration
 */

defined( 'ABSPATH' ) || exit;

const FRESHFOLIO_METABOX_NONCE = 'freshfolio_metabox_nonce';

/**
 * Register the Project Details metabox on the post-edit screen.
 */
function freshfolio_register_metaboxes() {
	add_meta_box(
		'freshfolio_project_details',
		__( 'Project Details', FRESHFOLIO_TEXTDOMAIN ),
		'freshfolio_render_metabox',
		[ 'post' ],
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'freshfolio_register_metaboxes' );
