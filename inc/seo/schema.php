<?php
/**
 * Schema.org JSON-LD output.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the JSON-LD `<script>` for the current view.
 */
function freshfolio_output_schema() {
	$key = freshfolio_schema_view_cache_key();

	if ( '' === $key ) {
		$graph = freshfolio_build_schema_graph();
	} else {
		$graph = freshfolio_cache_remember( $key, 'freshfolio_build_schema_graph', 12 * HOUR_IN_SECONDS );
	}

	if ( empty( $graph ) ) {
		return;
	}

	$payload = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	echo "\n<script type=\"application/ld+json\">\n";
	echo wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	echo "\n</script>\n";
}
add_action( 'wp_head', 'freshfolio_output_schema', 5 );

/**
 * Build the cache key for the current view's schema graph.
 */
function freshfolio_schema_view_cache_key() {
	if ( is_search() ) {
		return '';
	}

	if ( is_singular() ) {
		return 'schema_view_post_' . (int) get_queried_object_id();
	}

	$request = isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '';
	$paged   = max( 1, (int) get_query_var( 'paged' ) );

	return 'schema_view_path_' . md5( $request . '|p' . $paged );
}

/**
 * Build the full `@graph` array for the current view.
 */
function freshfolio_build_schema_graph() {
	$graph = [];

	$graph[] = freshfolio_schema_website_node();
	$graph[] = freshfolio_schema_breadcrumb_node();

	if ( is_singular( 'post' ) ) {
		$graph[] = freshfolio_schema_article_node();
		$person = freshfolio_schema_person_node( (int) get_the_author_meta( 'ID' ) );
		if ( null !== $person ) {
			$graph[] = $person;
		}
	} elseif ( is_singular( 'page' ) ) {
		$graph[] = freshfolio_schema_webpage_node();
	} elseif ( is_category() || is_tag() || is_archive() || is_search() ) {
		$graph[] = freshfolio_schema_collection_node();
	}

	return array_values( array_filter( $graph ) );
}

/**
 * Build the global WebSite node with the sitelinks SearchAction.
 */
function freshfolio_schema_website_node() {
	return freshfolio_cache_remember(
		'schema_website',
		static function () {
			return [
				'@type'           => 'WebSite',
				'@id'             => trailingslashit( home_url( '/' ) ) . '#website',
				'url'             => home_url( '/' ),
				'name'            => get_bloginfo( 'name' ),
				'description'     => get_bloginfo( 'description' ),
				'inLanguage'      => get_bloginfo( 'language' ),
				'potentialAction' => [
					'@type'       => 'SearchAction',
					'target'      => [
						'@type'       => 'EntryPoint',
						'urlTemplate' => trailingslashit( home_url( '/' ) ) . '?s={search_term_string}',
					],
					'query-input' => 'required name=search_term_string',
				],
			];
		},
		DAY_IN_SECONDS
	);
}

/**
 * Build the Article node for the current single post.
 */
function freshfolio_schema_article_node() {
	$post = get_post();
	if ( ! $post ) {
		return null;
	}

	$node = [
		'@type'         => 'Article',
		'@id'           => get_permalink( $post ) . '#article',
		'url'           => get_permalink( $post ),
		'headline'      => get_the_title( $post ),
		'datePublished' => get_the_date( 'c', $post ),
		'dateModified'  => get_the_modified_date( 'c', $post ),
		'author'        => [
			'@id' => home_url( '/' ) . '#person-' . (int) $post->post_author,
		],
		'publisher'     => [
			'@id' => trailingslashit( home_url( '/' ) ) . '#website',
		],
		'mainEntityOfPage' => get_permalink( $post ),
		'breadcrumb'    => [ '@id' => freshfolio_schema_canonical_url() . '#breadcrumbs' ],
		'inLanguage'    => get_bloginfo( 'language' ),
	];

	if ( has_excerpt( $post ) ) {
		$node['description'] = wp_strip_all_tags( get_the_excerpt( $post ) );
	}

	if ( has_post_thumbnail( $post ) ) {
		$img_id = (int) get_post_thumbnail_id( $post );
		$src    = wp_get_attachment_image_src( $img_id, 'freshfolio-hero' );
		if ( $src ) {
			$node['image'] = [
				'@type'  => 'ImageObject',
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			];
		}
	}

	return $node;
}

/**
 * Build the Person node for a post author.
 */
function freshfolio_schema_person_node( $user_id ) {
	$user_id = (int) $user_id;
	if ( $user_id < 1 ) {
		return null;
	}

	return freshfolio_cache_remember(
		'schema_person_' . $user_id,
		static function () use ( $user_id ) {
			$user = get_userdata( $user_id );
			if ( ! $user ) {
				return null;
			}

			$same_as = [];
			foreach ( freshfolio_get_social_links() as $link ) {
				$same_as[] = $link['url'];
			}

			$node = [
				'@type' => 'Person',
				'@id'   => home_url( '/' ) . '#person-' . $user_id,
				'name'  => $user->display_name,
				'url'   => get_author_posts_url( $user_id ),
				'image' => get_avatar_url( $user_id, [ 'size' => 256 ] ),
			];

			$bio = (string) get_the_author_meta( 'description', $user_id );
			if ( '' !== $bio ) {
				$node['description'] = $bio;
			}

			if ( ! empty( $same_as ) ) {
				$node['sameAs'] = array_values( $same_as );
			}

			return $node;
		},
		DAY_IN_SECONDS
	);
}

/**
 * Build the WebPage node for a static page.
 */
function freshfolio_schema_webpage_node() {
	$post = get_post();
	if ( ! $post ) {
		return null;
	}

	return [
		'@type'      => 'WebPage',
		'@id'        => get_permalink( $post ) . '#webpage',
		'url'        => get_permalink( $post ),
		'name'       => get_the_title( $post ),
		'isPartOf'   => [ '@id' => trailingslashit( home_url( '/' ) ) . '#website' ],
		'breadcrumb' => [ '@id' => freshfolio_schema_canonical_url() . '#breadcrumbs' ],
		'inLanguage' => get_bloginfo( 'language' ),
	];
}

/**
 * Build the CollectionPage node used for category / tag / archive / search.
 */
function freshfolio_schema_collection_node() {
	$canonical = freshfolio_schema_canonical_url();

	return [
		'@type'      => 'CollectionPage',
		'@id'        => $canonical . '#collection',
		'url'        => $canonical,
		'name'       => wp_get_document_title(),
		'isPartOf'   => [ '@id' => trailingslashit( home_url( '/' ) ) . '#website' ],
		'inLanguage' => get_bloginfo( 'language' ),
	];
}

/**
 * Build the BreadcrumbList node
 */
function freshfolio_schema_breadcrumb_node() {
	$crumbs = freshfolio_get_breadcrumbs();
	if ( count( $crumbs ) < 2 ) {
		return null;
	}

	$items = [];
	foreach ( $crumbs as $i => $crumb ) {
		$item = [
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $crumb['label'],
		];
		if ( '' !== $crumb['url'] ) {
			$item['item'] = $crumb['url'];
		}
		$items[] = $item;
	}

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => freshfolio_schema_canonical_url() . '#breadcrumbs',
		'itemListElement' => $items,
	];
}

/**
 * Derive a canonical URL for the current view that strips query strings.
 */
function freshfolio_schema_canonical_url() {
	if ( is_singular() ) {
		$permalink = get_permalink();
		return $permalink ? $permalink : home_url( '/' );
	}

	$request = isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '';
	if ( '' === $request ) {
		return home_url( '/' );
	}

	return home_url( '/' . trailingslashit( ltrim( $request, '/' ) ) );
}
