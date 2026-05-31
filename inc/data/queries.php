<?php
/**
 * Curated query helpers and theme-page URL resolvers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fetch the latest published posts of the featured post type.
 */
function freshfolio_get_featured_work_posts( $count = FRESHFOLIO_FEATURED_WORK_COUNT, $post_type = null ) {
	$post_type = (string) ( null === $post_type
		? apply_filters( 'freshfolio_featured_post_type', 'post' )
		: $post_type );

	$query = new WP_Query( [
		'post_type'           => $post_type,
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, (int) $count ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	] );

	update_post_thumbnail_cache( $query );

	return $query->posts ? array_values( $query->posts ) : [];
}

/**
 * Compute related-post IDs by shared category and cache for 12 hours.
 */
function freshfolio_get_related_post_ids( $post_id, $count = FRESHFOLIO_RELATED_POSTS_COUNT ) {
	$post_id = (int) $post_id;
	$count   = max( 1, (int) $count );

	$cache_key = 'related_' . $post_id . '_' . $count;

	return freshfolio_cache_remember(
		$cache_key,
		static function () use ( $post_id, $count ) {
			$categories = wp_get_post_categories( $post_id, [ 'fields' => 'ids' ] );

			if ( empty( $categories ) ) {
				return [];
			}

			$query = new WP_Query( [
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $count,
				'post__not_in'        => [ $post_id ],
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'category__in'        => $categories,
				'fields'              => 'ids',
			] );

			return array_map( 'intval', $query->posts );
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Hydrate the cached related-post IDs into full WP_Post objects.
 */
function freshfolio_get_related_posts( $post_id, $count = FRESHFOLIO_RELATED_POSTS_COUNT ) {
	$ids = freshfolio_get_related_post_ids( $post_id, $count );

	if ( empty( $ids ) ) {
		return [];
	}

	$posts = get_posts( [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	] );

	$thumb_ids = [];
	foreach ( $posts as $p ) {
		$tid = (int) get_post_thumbnail_id( $p );
		if ( $tid > 0 ) {
			$thumb_ids[] = $tid;
		}
	}
	if ( ! empty( $thumb_ids ) ) {
		_prime_post_caches( $thumb_ids, false, true );
	}

	return $posts;
}

/**
 * Resolve the current pagination index for a secondary WP_Query.
 */
function freshfolio_get_current_page() {
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( 1 === $paged ) {
		$paged = max( 1, (int) get_query_var( 'page' ) );
	}
	return $paged;
}

/**
 * Resolve the URL of a post's featured image at a given size.
 */
function freshfolio_get_thumb_url( $post, $size = 'freshfolio-thumb' ) {
	$thumb_id = (int) get_post_thumbnail_id( $post );
	if ( $thumb_id < 1 ) {
		return '';
	}

	$src = wp_get_attachment_image_src( $thumb_id, $size );
	return $src ? (string) $src[0] : '';
}

if ( ! function_exists( 'freshfolio_get_contact_url' ) ) :
	/**
	 * URL of the page that uses the Contact page template.
	 */
	function freshfolio_get_contact_url() {
		$url = freshfolio_get_template_page_url( 'template-pages/template-contact.php', 'contact' );
		return (string) apply_filters( 'freshfolio_contact_url', $url );
	}
endif;

if ( ! function_exists( 'freshfolio_get_skills_url' ) ) :
	/**
	 * URL of the Skills section.
	 */
	function freshfolio_get_skills_url() {
		if ( is_front_page() ) {
			return home_url( '/#skills' );
		}
		$url = freshfolio_get_template_page_url( 'template-pages/template-skills.php', 'skills' );
		return (string) apply_filters( 'freshfolio_skills_url', $url );
	}
endif;

if ( ! function_exists( 'freshfolio_get_projects_url' ) ) :
	/**
	 * URL of the page that uses the Projects index template.
	 */
	function freshfolio_get_projects_url() {
		$url = freshfolio_get_template_page_url( 'template-pages/template-projects.php', 'projects' );
		return (string) apply_filters( 'freshfolio_projects_url', $url );
	}
endif;

if ( ! function_exists( 'freshfolio_get_services_url' ) ) :
	/**
	 * URL of the page that uses the Services page template.
	 */
	function freshfolio_get_services_url() {
		$url = freshfolio_get_template_page_url( 'template-pages/template-services.php', 'services' );
		return (string) apply_filters( 'freshfolio_services_url', $url );
	}
endif;

if ( ! function_exists( 'freshfolio_get_stats_url' ) ) :
	/**
	 * URL of the page that uses the Stats page template.
	 */
	function freshfolio_get_stats_url() {
		$url = freshfolio_get_template_page_url( 'template-pages/template-stats.php', 'stats' );
		return (string) apply_filters( 'freshfolio_stats_url', $url );
	}
endif;

/**
 * Registry of theme page templates keyed by their canonical slug.
 */
function freshfolio_template_pages() {
	/**
	 * Filters the registry of theme page templates.
	 */
	return (array) apply_filters( 'freshfolio_template_pages', [
		'contact'  => 'template-pages/template-contact.php',
		'skills'   => 'template-pages/template-skills.php',
		'projects' => 'template-pages/template-projects.php',
		'services' => 'template-pages/template-services.php',
		'stats'    => 'template-pages/template-stats.php',
	] );
}

/**
 * Resolved URLs for every registered template page.
 */
function freshfolio_template_page_urls() {
	static $map = null;

	if ( null === $map ) {
		$map = freshfolio_cache_remember(
			'page_url_all',
			'freshfolio_build_template_page_urls',
			DAY_IN_SECONDS
		);
		if ( ! is_array( $map ) ) {
			$map = [];
		}
	}

	return $map;
}

/**
 * Resolve every registered template page's URL.
 */
function freshfolio_build_template_page_urls() {
	$templates = freshfolio_template_pages();
	if ( empty( $templates ) ) {
		return [];
	}

	$slug_for = [];
	foreach ( $templates as $slug => $template ) {
		$slug_for[ (string) $template ] = $slug;
	}

	$pages = get_posts( [
		'post_type'              => 'page',
		'post_status'            => 'publish',
		'posts_per_page'         => 100,
		'orderby'                => 'menu_order',
		'order'                  => 'ASC',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		'meta_query'             => [
			[
				'key'     => '_wp_page_template',
				'value'   => array_values( $templates ),
				'compare' => 'IN',
			],
		],
	] );

	$urls = [];

	foreach ( $pages as $page ) {
		$template = (string) get_post_meta( $page->ID, '_wp_page_template', true );
		if ( isset( $slug_for[ $template ] ) && ! isset( $urls[ $slug_for[ $template ] ] ) ) {
			$urls[ $slug_for[ $template ] ] = get_permalink( $page );
		}
	}

	foreach ( $templates as $slug => $template ) {
		if ( ! isset( $urls[ $slug ] ) ) {
			$urls[ $slug ] = freshfolio_resolve_page_url_by_slug( $slug, $template );
		}
	}

	return $urls;
}

/**
 * Resolve a theme page URL from its slug alone.
 */
function freshfolio_resolve_page_url_by_slug( $slug, $template ) {
	/**
	 * Filters the fallback slug used when resolving a theme template page.
	 */
	$slug = (string) apply_filters( 'freshfolio_template_page_slug', $slug, $template );

	$by_path = get_page_by_path( $slug );
	if ( $by_path instanceof WP_Post ) {
		return get_permalink( $by_path );
	}

	return home_url( '/' . $slug . '/' );
}

/**
 * Find the URL of the first page that uses a given page-template file.
 */
function freshfolio_get_template_page_url( $template, $slug ) {
	$urls = freshfolio_template_page_urls();

	if ( isset( $urls[ $slug ] ) ) {
		return $urls[ $slug ];
	}

	return freshfolio_resolve_page_url_by_slug( $slug, $template );
}
