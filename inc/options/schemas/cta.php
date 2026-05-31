<?php
/**
 * Theme Options Home Contact CTA section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Home - Contact CTA', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-megaphone',
	'fields' => [
		'cta_enabled'         => [ 'label' => __( 'Show global CTA section', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '1', 'description' => __( 'Appears on home, skills, and stats pages.', FRESHFOLIO_TEXTDOMAIN ) ],
		'cta_headline'        => [ 'label' => __( 'Headline', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Start a project.', FRESHFOLIO_TEXTDOMAIN ) ],
		'cta_body'            => [ 'label' => __( 'Body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'Have a project in mind? Get in touch.', FRESHFOLIO_TEXTDOMAIN ) ],
		'cta_primary_label'   => [ 'label' => __( 'Primary button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Contact', FRESHFOLIO_TEXTDOMAIN ) ],
		'cta_primary_url'     => [ 'label' => __( 'Primary button URL', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'url', 'default' => '' ],
		'cta_secondary_label' => [ 'label' => __( 'Secondary button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'See work', FRESHFOLIO_TEXTDOMAIN ) ],
		'cta_secondary_url'   => [ 'label' => __( 'Secondary button URL', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'url', 'default' => '' ],
	],
];
