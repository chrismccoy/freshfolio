<?php
/**
 * Theme Options Projects page section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Projects Page', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-screenoptions',
	'fields' => [
		'projects_eyebrow' => [ 'label' => __( 'Eyebrow label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'All Projects', FRESHFOLIO_TEXTDOMAIN ) ],
		'projects_lead'    => [ 'label' => __( 'Lead paragraph', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'A catalog of shipped work across stacks and disciplines. Filter by category or browse the full list below.', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
