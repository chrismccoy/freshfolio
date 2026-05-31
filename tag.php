<?php
/**
 * Tag archive template.
 */

defined( 'ABSPATH' ) || exit;

freshfolio_render_archive(
	'template-parts/archive/hero-tag',
	static function ( $found ) {
		return sprintf(
			/* translators: %s: tag name */
			_n( 'post tagged #%s', 'posts tagged #%s', $found, FRESHFOLIO_TEXTDOMAIN ),
			single_tag_title( '', false )
		);
	}
);
