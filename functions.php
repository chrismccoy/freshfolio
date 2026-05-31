<?php
/**
 * Freshfolio theme
 */

defined( 'ABSPATH' ) || exit;

const FRESHFOLIO_VERSION = '1.0.0';

define( 'FRESHFOLIO_DIR', get_template_directory() );

define( 'FRESHFOLIO_URI', get_template_directory_uri() );

const FRESHFOLIO_TEXTDOMAIN = 'freshfolio';

const FRESHFOLIO_FEATURED_WORK_COUNT     = 4;
const FRESHFOLIO_RELATED_POSTS_COUNT     = 2;
const FRESHFOLIO_PROJECTS_PER_PAGE       = 9;
const FRESHFOLIO_PAGINATION_RANGE        = 2;
const FRESHFOLIO_CARD_EXCERPT_WORDS      = 22;
const FRESHFOLIO_TAG_ROW_BLUE_MAX        = 2;
const FRESHFOLIO_SEARCH_MIN_QUERY_LENGTH = 2;
const FRESHFOLIO_SEARCH_MAX_LIMIT        = 20;
const FRESHFOLIO_SEARCH_DEFAULT_LIMIT    = 8;

if ( ! isset( $content_width ) ) {
	$content_width = 1120;
}

require FRESHFOLIO_DIR . '/inc/data/options-keys.php';
require FRESHFOLIO_DIR . '/inc/data/colors.php';
require FRESHFOLIO_DIR . '/inc/data/skills.php';
require FRESHFOLIO_DIR . '/inc/data/services.php';
require FRESHFOLIO_DIR . '/inc/data/faq.php';
require FRESHFOLIO_DIR . '/inc/data/statuses.php';
require FRESHFOLIO_DIR . '/inc/data/image-sizes.php';

require FRESHFOLIO_DIR . '/inc/cache/transients.php';
require FRESHFOLIO_DIR . '/inc/cache/rate-limit.php';

require FRESHFOLIO_DIR . '/inc/data/options-access.php';
require FRESHFOLIO_DIR . '/inc/data/project-meta.php';
require FRESHFOLIO_DIR . '/inc/data/queries.php';
require FRESHFOLIO_DIR . '/inc/data/breadcrumbs.php';
require FRESHFOLIO_DIR . '/inc/data/social.php';
require FRESHFOLIO_DIR . '/inc/data/stats-stacks.php';
require FRESHFOLIO_DIR . '/inc/data/section-context.php';

require FRESHFOLIO_DIR . '/inc/render/icon.php';
require FRESHFOLIO_DIR . '/inc/render/pagination.php';
require FRESHFOLIO_DIR . '/inc/render/breadcrumbs.php';
require FRESHFOLIO_DIR . '/inc/render/cards.php';
require FRESHFOLIO_DIR . '/inc/render/nav.php';
require FRESHFOLIO_DIR . '/inc/render/archive-filter.php';
require FRESHFOLIO_DIR . '/inc/render/archive-base.php';

require FRESHFOLIO_DIR . '/inc/admin/disable-comments.php';

require FRESHFOLIO_DIR . '/inc/options/schema.php';
require FRESHFOLIO_DIR . '/inc/options/sanitize.php';

require FRESHFOLIO_DIR . '/inc/seo/schema.php';

require FRESHFOLIO_DIR . '/inc/rest/envelope.php';

require FRESHFOLIO_DIR . '/inc/rest/contact.php';

$freshfolio_is_rest_request = ( defined( 'REST_REQUEST' ) && REST_REQUEST );

if ( ! $freshfolio_is_rest_request && isset( $_SERVER['REQUEST_URI'] ) ) {
	$freshfolio_req_uri = (string) wp_unslash( $_SERVER['REQUEST_URI'] );
	$freshfolio_is_rest_request = false !== strpos( $freshfolio_req_uri, '/wp-json/' )
		|| false !== strpos( $freshfolio_req_uri, 'rest_route=' );
	unset( $freshfolio_req_uri );
}

if ( is_admin() || $freshfolio_is_rest_request ) {
	require FRESHFOLIO_DIR . '/inc/admin/i18n.php';

	require FRESHFOLIO_DIR . '/inc/admin/metabox/register.php';
	require FRESHFOLIO_DIR . '/inc/admin/metabox/enqueue.php';
	require FRESHFOLIO_DIR . '/inc/admin/metabox/render.php';
	require FRESHFOLIO_DIR . '/inc/admin/metabox/sanitize.php';
	require FRESHFOLIO_DIR . '/inc/admin/metabox/save.php';

	require FRESHFOLIO_DIR . '/inc/admin/demo-content.php';

	require FRESHFOLIO_DIR . '/inc/rest/search.php';
	require FRESHFOLIO_DIR . '/inc/rest/options.php';
}

if ( is_admin() ) {
	require FRESHFOLIO_DIR . '/inc/options/admin-page.php';
}

unset( $freshfolio_is_rest_request );

require FRESHFOLIO_DIR . '/inc/setup/supports.php';
require FRESHFOLIO_DIR . '/inc/setup/classic-editor.php';
require FRESHFOLIO_DIR . '/inc/setup/cleanup.php';
require FRESHFOLIO_DIR . '/inc/enqueue.php';

// require FRESHFOLIO_DIR . '/inc/minify.php';
