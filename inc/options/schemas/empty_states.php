<?php
/**
 * Theme Options Empty states section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Empty States', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-marker',
	'fields' => [
		'empty_no_results_title'  => [ 'label' => __( 'Search - no results title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'No results.', FRESHFOLIO_TEXTDOMAIN ) ],
		'empty_nothing_title'     => [ 'label' => __( 'Archive - nothing here title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Nothing here yet.', FRESHFOLIO_TEXTDOMAIN ) ],
		'empty_search_hint'       => [ 'label' => __( 'Search - hint body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'Try a different search term, or browse the work below.', FRESHFOLIO_TEXTDOMAIN ) ],
		'empty_archive_hint'      => [ 'label' => __( 'Archive - hint body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'Check back soon - new projects are added regularly.', FRESHFOLIO_TEXTDOMAIN ) ],
		'empty_browse_all_label'  => [ 'label' => __( '"Browse all work" button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Browse all work', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
