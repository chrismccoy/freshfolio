<?php
/**
 * Custom image-size dimensions registered with WordPress.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map of registered image size slugs to their dimensions.
 */
function freshfolio_image_sizes() {
	$sizes = [
		'freshfolio-hero'  => [ 1600, 900, true ],
		'freshfolio-card'  => [ 800,  400, true ],
		'freshfolio-thumb' => [ 600,  600, true ],
	];

	/**
	 * Filters the registered image-size dimensions.
	 */
	return (array) apply_filters( 'freshfolio_image_sizes', $sizes );
}
