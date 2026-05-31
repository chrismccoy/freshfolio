<?php
/**
 * Search results template.
 */

defined( 'ABSPATH' ) || exit;

freshfolio_render_archive(
	'template-parts/search-hero',
	static function ( $found ) {
		return sprintf(
			/* translators: %s: search query */
			_n( 'match for "%s"', 'matches for "%s"', $found, FRESHFOLIO_TEXTDOMAIN ),
			get_search_query()
		);
	}
);
