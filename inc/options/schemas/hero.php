<?php
/**
 * Theme Options Home Hero section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Home - Hero', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-welcome-write-blog',
	'fields' => [
		'hero_section_label' => [ 'label' => __( 'Section label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Developer', FRESHFOLIO_TEXTDOMAIN ) ],
		'hero_headline'      => [ 'label' => __( 'Headline', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'A short headline goes here.', FRESHFOLIO_TEXTDOMAIN ) ],
		'hero_lead'          => [ 'label' => __( 'Lead paragraph', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'A short intro about you and the kind of work you build. Replace this in Theme Options.', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
