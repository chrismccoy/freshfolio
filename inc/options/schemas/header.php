<?php
/**
 * Theme Options Header section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Header', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-align-pull-left',
	'fields' => [
		'header_cta_label' => [ 'label' => __( 'Header CTA button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Get in touch', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
