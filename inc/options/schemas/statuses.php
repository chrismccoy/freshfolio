<?php
/**
 * Theme Options Project statuses section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Project Statuses', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-flag',
	'fields' => [
		'status_live_label'        => [ 'label' => __( 'Live - display label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Live', FRESHFOLIO_TEXTDOMAIN ) ],
		'status_in_progress_label' => [ 'label' => __( 'In progress - display label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'In progress', FRESHFOLIO_TEXTDOMAIN ) ],
		'status_archived_label'    => [ 'label' => __( 'Archived - display label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Archived', FRESHFOLIO_TEXTDOMAIN ) ],
		'status_client_label'      => [ 'label' => __( 'Client work - display label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Client work', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
