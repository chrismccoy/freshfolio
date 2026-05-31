<?php
/**
 * Theme Options Social links section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Social Links', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-share',
	'fields' => [
		'social_github'   => [ 'label' => __( 'GitHub URL', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'url', 'default' => '' ],
		'social_linkedin' => [ 'label' => __( 'LinkedIn URL', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'url', 'default' => '' ],
		'social_codester' => [ 'label' => __( 'Codester URL', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'url', 'default' => '' ],
	],
];
