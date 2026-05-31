<?php
/**
 * Category archive template.
 */

defined( 'ABSPATH' ) || exit;

freshfolio_render_archive(
	'template-parts/archive/hero-category',
	static function ( $found ) {
		return _n( 'project in this category', 'projects in this category', $found, FRESHFOLIO_TEXTDOMAIN );
	}
);
