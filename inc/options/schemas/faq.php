<?php
/**
 * Theme Options Contact FAQ section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Contact Page - FAQ', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-editor-help',
	'fields' => array_merge(
		[
			'faq_enabled'       => [ 'label' => __( 'Show FAQ section below the contact form', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '1', 'description' => __( 'Applies to both contact templates - classic and the quote wizard.', FRESHFOLIO_TEXTDOMAIN ) ],
			'faq_count'         => [ 'label' => __( 'Number of FAQ pairs', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'number', 'default' => 4, 'min' => 1, 'max' => 20, 'description' => __( 'Saved Q/A beyond this count is kept but not rendered.', FRESHFOLIO_TEXTDOMAIN ) ],
			'faq_section_label' => [ 'label' => __( 'Section eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'FAQ', FRESHFOLIO_TEXTDOMAIN ) ],
			'faq_section_title' => [ 'label' => __( 'Section heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'A few things people ask first.', FRESHFOLIO_TEXTDOMAIN ) ],
		],
		freshfolio_options_faq_fields()
	),
];
