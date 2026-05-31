<?php
/**
 * Custom REST search endpoint for the command palette.
 */

defined( 'ABSPATH' ) || exit;

const FRESHFOLIO_SEARCH_RATE_LIMIT_WINDOW = 60;
const FRESHFOLIO_SEARCH_RATE_LIMIT_MAX    = 30;

/**
 * Register the `/freshfolio/v1/search` route.
 */
function freshfolio_register_search_route() {
	freshfolio_register_rest_route( '/search', [
		'methods'             => WP_REST_Server::READABLE,
		'permission_callback' => '__return_true',
		'args'                => [
			'q' => [
				'description'       => __( 'Search query string.', FRESHFOLIO_TEXTDOMAIN ),
				'type'              => 'string',
				'required'          => true,
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => static function ( $value ) {
					return is_string( $value ) && strlen( trim( $value ) ) >= FRESHFOLIO_SEARCH_MIN_QUERY_LENGTH;
				},
			],
			'limit' => [
				'description'       => __( 'Max results.', FRESHFOLIO_TEXTDOMAIN ),
				'type'              => 'integer',
				'default'           => FRESHFOLIO_SEARCH_DEFAULT_LIMIT,
				'sanitize_callback' => 'absint',
			],
		],
		'callback'            => 'freshfolio_rest_search',
	] );
}
add_action( 'rest_api_init', 'freshfolio_register_search_route' );

/**
 * REST callback for the search endpoint.
 */
function freshfolio_rest_search( WP_REST_Request $request ) {
	if ( ! freshfolio_rate_limit_hit(
		'search_rl_',
		FRESHFOLIO_SEARCH_RATE_LIMIT_WINDOW,
		FRESHFOLIO_SEARCH_RATE_LIMIT_MAX
	) ) {
		return freshfolio_rest_fail(
			'rate_limited',
			__( 'Too many search requests. Please slow down and try again.', FRESHFOLIO_TEXTDOMAIN ),
			429
		);
	}

	$query = trim( (string) $request->get_param( 'q' ) );
	$limit = max( 1, min( FRESHFOLIO_SEARCH_MAX_LIMIT, (int) $request->get_param( 'limit' ) ) );

	$cache_key = 'search_index_' . md5( $query . '|' . $limit );

	$results = freshfolio_cache_remember(
		$cache_key,
		static function () use ( $query, $limit ) {
			$wp_query = new WP_Query( [
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $limit,
				's'                   => $query,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'relevance',
			] );

			$thumb_ids = [];
			foreach ( $wp_query->posts as $post ) {
				$tid = (int) get_post_thumbnail_id( $post );
				if ( $tid > 0 ) {
					$thumb_ids[] = $tid;
				}
			}
			if ( ! empty( $thumb_ids ) ) {
				_prime_post_caches( $thumb_ids, false, true );
			}

			$hits = [];
			foreach ( $wp_query->posts as $post ) {
				$hits[] = [
					'id'      => (int) $post->ID,
					'title'   => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
					'url'     => get_permalink( $post ),
					'excerpt' => wp_strip_all_tags( get_the_excerpt( $post ) ),
					'date'    => get_the_date( '', $post ),
					'thumb'   => freshfolio_get_thumb_url( $post ),
				];
			}

			return $hits;
		},
		HOUR_IN_SECONDS
	);

	return freshfolio_rest_ok( [
		'results' => $results,
		'query'   => $query,
	] );
}
