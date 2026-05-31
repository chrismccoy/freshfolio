<?php
/**
 * Theme Options Footer section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Footer', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-editor-insertmore',
	'fields' => [
		'footer_brand'           => [ 'label' => __( 'Footer brand headline', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '', 'description' => __( 'Blank = falls back to Site Title.', FRESHFOLIO_TEXTDOMAIN ) ],
		'footer_nav_label'       => [ 'label' => __( 'Footer nav column heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Navigate', FRESHFOLIO_TEXTDOMAIN ) ],
		'footer_elsewhere_label' => [ 'label' => __( 'Footer social column heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Elsewhere', FRESHFOLIO_TEXTDOMAIN ) ],
		'footer_description'     => [ 'label' => __( 'Brand description', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'A short tagline describing what you build and who you build it for. Replace this in Theme Options.', FRESHFOLIO_TEXTDOMAIN ) ],
		'footer_copyright'       => [ 'label' => __( 'Copyright line', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '' ],

		'scroll_top_enabled'   => [
			'label'   => __( 'Show floating "scroll to top" button', FRESHFOLIO_TEXTDOMAIN ),
			'type'    => 'checkbox',
			'default' => '1',
		],
		'scroll_top_label'     => [
			'label'   => __( 'Scroll-to-top button - accessible label', FRESHFOLIO_TEXTDOMAIN ),
			'type'    => 'text',
			'default' => __( 'Back to top', FRESHFOLIO_TEXTDOMAIN ),
		],
		'scroll_top_reveal_at' => [
			'label'       => __( 'Scroll-to-top reveal threshold (pixels)', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'number',
			'default'     => 400,
			'min'         => 0,
			'max'         => 5000,
			'description' => __( 'Button appears after scrolling past this many pixels from the top.', FRESHFOLIO_TEXTDOMAIN ),
		],
	],
];
