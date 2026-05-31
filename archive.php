<?php
/**
 * Generic archive template - date, author, post-type, taxonomy fallback.
 */

defined( 'ABSPATH' ) || exit;

freshfolio_render_archive(
	'template-parts/archive/hero',
	static function ( $found ) {
		return _n( 'post', 'posts', $found, FRESHFOLIO_TEXTDOMAIN );
	}
);
