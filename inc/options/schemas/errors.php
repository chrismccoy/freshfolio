<?php
/**
 * Theme Options 404 / error pages section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( '404 / Error Pages', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-warning',
	'fields' => [
		'error_404_heading'         => [ 'label' => __( '404 page heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Page not found.', FRESHFOLIO_TEXTDOMAIN ) ],
		'error_404_body'            => [ 'label' => __( '404 page body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'The page you were looking for has moved, expired, or never existed. Try the search or head back home.', FRESHFOLIO_TEXTDOMAIN ) ],
		'error_404_primary_label'   => [ 'label' => __( '404 primary button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Back to home', FRESHFOLIO_TEXTDOMAIN ) ],
		'error_404_secondary_label' => [ 'label' => __( '404 secondary button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Browse work', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
