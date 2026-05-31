<?php
/**
 * Theme Options Archive pages section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Archive Pages', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-archive',
	'fields' => [
		'archive_eyebrow_default'       => [ 'label' => __( 'Default archive eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Archive', FRESHFOLIO_TEXTDOMAIN ) ],
		'archive_eyebrow_category'      => [ 'label' => __( 'Category archive eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Category', FRESHFOLIO_TEXTDOMAIN ) ],
		'archive_eyebrow_tag'           => [ 'label' => __( 'Tag archive eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Tag', FRESHFOLIO_TEXTDOMAIN ) ],
		'archive_eyebrow_search'        => [ 'label' => __( 'Search results eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Search results', FRESHFOLIO_TEXTDOMAIN ) ],
		'archive_related_tags_label'    => [ 'label' => __( 'Tag archive - "Related tags" label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Related tags', FRESHFOLIO_TEXTDOMAIN ) ],
		'archive_search_hero_body'      => [ 'label' => __( 'Search hero body text', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'Matches across project case studies and posts. Refine your query below.', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
