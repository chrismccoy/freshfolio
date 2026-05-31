<?php
/**
 * Theme Options Search section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Search', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-search',
	'fields' => [
		'search_placeholder'   => [ 'label' => __( 'Search input placeholder', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Search projects, posts...', FRESHFOLIO_TEXTDOMAIN ), 'description' => __( 'Used in header, palette, and search hero.', FRESHFOLIO_TEXTDOMAIN ) ],
		'search_palette_title' => [ 'label' => __( 'Search palette heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Search the site', FRESHFOLIO_TEXTDOMAIN ) ],
		'search_palette_hint'  => [ 'label' => __( 'Search palette hint', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Type to search posts, or press ESC to close.', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
