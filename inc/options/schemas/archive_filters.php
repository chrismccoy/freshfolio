<?php
/**
 * Theme Options Archive filters section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Archive Filters', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-filter',
	'fields' => [
		'archive_filter_taxonomy'    => [
			'label'   => __( 'Filter pills use', FRESHFOLIO_TEXTDOMAIN ),
			'type'    => 'select',
			'default' => 'category',
			'choices' => [
				'category' => __( 'Categories', FRESHFOLIO_TEXTDOMAIN ),
				'post_tag' => __( 'Tags', FRESHFOLIO_TEXTDOMAIN ),
			],
		],
		'archive_filter_on_category' => [ 'label' => __( 'Show filter on Category archives', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '' ],
		'archive_filter_on_tag'      => [ 'label' => __( 'Show filter on Tag archives', FRESHFOLIO_TEXTDOMAIN ),      'type' => 'checkbox', 'default' => '' ],
		'archive_filter_on_search'   => [ 'label' => __( 'Show filter on Search results', FRESHFOLIO_TEXTDOMAIN ),    'type' => 'checkbox', 'default' => '' ],
		'archive_filter_on_date'     => [ 'label' => __( 'Show filter on Date / Author archives', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '' ],
	],
];
