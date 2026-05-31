<?php
/**
 * Theme Options Home Skills section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Home - Skills', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-portfolio',
	'fields' => array_merge(
		[
			'skills_card_count'    => [ 'label' => __( 'Number of skill cards', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'number', 'default' => 4, 'min' => 1, 'max' => 12, 'description' => __( 'Saved values for cards beyond this count are kept but not rendered.', FRESHFOLIO_TEXTDOMAIN ) ],
			'skills_section_label' => [ 'label' => __( 'Section label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Core Competencies', FRESHFOLIO_TEXTDOMAIN ) ],
			'skills_section_title' => [ 'label' => __( 'Section title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'A focused toolkit across the full stack.', FRESHFOLIO_TEXTDOMAIN ) ],
			'skills_page_eyebrow'  => [ 'label' => __( 'Skills page eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Skills', FRESHFOLIO_TEXTDOMAIN ), 'description' => __( 'Shown above the page title on the standalone Skills page template.', FRESHFOLIO_TEXTDOMAIN ) ],
			'skills_page_lead'     => [ 'label' => __( 'Skills page lead', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'A focused toolkit for shipping end-to-end products - frontend, backend, databases, and the tooling that holds it all together.', FRESHFOLIO_TEXTDOMAIN ) ],
		],
		freshfolio_options_skill_fields()
	),
];
