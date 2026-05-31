<?php
/**
 * Theme Options Home Featured Work section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Home - Featured Work', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-images-alt2',
	'fields' => [
		'work_section_label' => [ 'label' => __( 'Section label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Featured Work', FRESHFOLIO_TEXTDOMAIN ) ],
		'work_section_title' => [ 'label' => __( 'Section title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'A selection of recent projects.', FRESHFOLIO_TEXTDOMAIN ) ],
		'work_count'         => [ 'label' => __( 'Post count', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'number', 'default' => 4, 'min' => 1, 'max' => 12 ],
		'work_see_all_label' => [ 'label' => __( '"See all" button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'See all work', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
