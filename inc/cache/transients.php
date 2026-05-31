<?php
/**
 * Transient cache helpers
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option name holding the per-group version counters.
 */
const FRESHFOLIO_CACHE_VERSIONS_OPTION = 'freshfolio_cache_versions';

/**
 * Legacy option name retired in favour of version-stamped keys.
 */
const FRESHFOLIO_TRANSIENT_INDEX_OPTION = 'freshfolio_transient_index';

/**
 * Read-through transient cache.
 */
function freshfolio_cache_remember( $key, $callback, $ttl = HOUR_IN_SECONDS ) {
	$bare  = sanitize_key( $key );
	$group = freshfolio_cache_group_for_key( $bare );

	if ( '' !== $group && ! freshfolio_cache_should_persist( $group ) ) {
		return call_user_func( $callback );
	}

	$full  = freshfolio_cache_key( $bare, $group );
	$value = get_transient( $full );

	if ( false !== $value ) {
		return $value;
	}

	$value = call_user_func( $callback );

	set_transient( $full, $value, (int) $ttl );

	return $value;
}

/**
 * Build the version-stamped transient name for a bare key.
 */
function freshfolio_cache_key( $bare, $group ) {
	if ( '' === $group ) {
		return 'freshfolio_' . $bare;
	}

	return 'freshfolio_v' . freshfolio_cache_group_version( $group ) . '_' . $bare;
}

/**
 * Per-request read of the group version map.
 */
function freshfolio_cache_versions( $force_reload = false ) {
	static $versions = null;

	if ( $force_reload || null === $versions ) {
		$versions = get_option( FRESHFOLIO_CACHE_VERSIONS_OPTION, [] );
		if ( ! is_array( $versions ) ) {
			$versions = [];
		}
	}

	return $versions;
}

/**
 * Current version counter for a group. Groups start at 1.
 */
function freshfolio_cache_group_version( $group ) {
	$versions = freshfolio_cache_versions();
	return isset( $versions[ $group ] ) ? max( 1, (int) $versions[ $group ] ) : 1;
}

/**
 * Decide whether a cache group should write to the persistent store.
 */
function freshfolio_cache_should_persist( $group ) {
	/**
	 * Filters the list of cache groups treated as high-cardinality.
	 */
	$unbounded = apply_filters( 'freshfolio_cache_unbounded_groups', [
		'search_index_',
		'schema_view_path_',
		'schema_view_post_',
		'related_',
	] );

	if ( in_array( $group, $unbounded, true ) ) {
		return wp_using_ext_object_cache();
	}

	return true;
}

/**
 * List of cache-key prefixes
 */
function freshfolio_cache_registered_groups() {
	$groups = [
		'search_index_',
		'page_url_',
		'related_',
		'schema_view_path_',
		'schema_view_post_',
		'schema_person_',
		'schema_website',
		'schema_',
		'stats_',
		'terms_',
	];

	/**
	 * Filters the list of registered cache-key prefixes.
	 */
	return apply_filters( 'freshfolio_cache_groups', $groups );
}

/**
 * Derive the group bucket for a key by matching its registered prefix.
 */
function freshfolio_cache_group_for_key( $bare ) {
	foreach ( freshfolio_cache_registered_groups() as $prefix ) {
		if ( 0 === strpos( $bare, $prefix ) ) {
			return $prefix;
		}
	}

	return '';
}

/**
 * Invalidate a group by bumping its version counter.
 */
function freshfolio_cache_flush_group( $suffix ) {
	freshfolio_cache_flush_groups( [ $suffix ] );
}

/**
 * Bump several group versions in one read-modify-write.
 */
function freshfolio_cache_flush_groups( array $suffixes ) {
	$versions = freshfolio_cache_versions( true );
	$changed  = false;

	foreach ( $suffixes as $suffix ) {
		$suffix = sanitize_key( $suffix );
		if ( '' === $suffix ) {
			continue;
		}
		$current             = isset( $versions[ $suffix ] ) ? max( 1, (int) $versions[ $suffix ] ) : 1;
		$versions[ $suffix ] = $current + 1;
		$changed             = true;
	}

	if ( ! $changed ) {
		return;
	}

	update_option( FRESHFOLIO_CACHE_VERSIONS_OPTION, $versions, true );

	freshfolio_cache_versions( true );
}

/**
 * Shared reference to the per-request deferred-flush set.
 */
function &freshfolio_cache_flush_deferred_ref() {
	static $groups = [];
	return $groups;
}

/**
 * Stage a group for flush at request shutdown.
 */
function freshfolio_cache_flush_group_deferred( $suffix ) {
	$suffix = sanitize_key( $suffix );
	if ( '' === $suffix ) {
		return;
	}
	$groups            =& freshfolio_cache_flush_deferred_ref();
	$groups[ $suffix ] = true;
}

/**
 * `shutdown` handler: apply every deferred group flush as one option write.
 */
function freshfolio_cache_flush_deferred_run() {
	$groups =& freshfolio_cache_flush_deferred_ref();
	if ( empty( $groups ) ) {
		return;
	}
	$suffixes = array_keys( $groups );
	$groups   = [];
	freshfolio_cache_flush_groups( $suffixes );
}

add_action( 'shutdown', 'freshfolio_cache_flush_deferred_run', 5 );

/**
 * `save_post` handler: flush every view-level cache that may reference post content.
 */
function freshfolio_cache_invalidate_on_save( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	freshfolio_cache_flush_group_deferred( 'related_' );
	freshfolio_cache_flush_group_deferred( 'search_index_' );
	freshfolio_cache_flush_group_deferred( 'schema_view_post_' );
	freshfolio_cache_flush_group_deferred( 'schema_view_path_' );

	if ( 'page' === get_post_type( $post_id ) ) {
		freshfolio_cache_flush_group_deferred( 'page_url_' );
	}
}
add_action( 'save_post', 'freshfolio_cache_invalidate_on_save' );

/**
 * Flush JSON-LD schema and computed stats caches whenever Theme Options save.
 */
function freshfolio_cache_invalidate_on_options_save() {
	freshfolio_cache_flush_group_deferred( 'schema_person_' );
	freshfolio_cache_flush_group_deferred( 'schema_view_post_' );
	freshfolio_cache_flush_group_deferred( 'schema_view_path_' );
	freshfolio_cache_flush_group_deferred( 'stats_' );
}
add_action( 'update_option_' . FRESHFOLIO_OPTIONS_KEY, 'freshfolio_cache_invalidate_on_options_save' );
add_action( 'add_option_' . FRESHFOLIO_OPTIONS_KEY, 'freshfolio_cache_invalidate_on_options_save' );

/**
 * User-meta keys that feed the cached Person schema node.
 */
function freshfolio_cache_person_meta_keys() {
	/**
	 * Filters the user-meta keys that invalidate cached Person schema nodes.
	 */
	return (array) apply_filters( 'freshfolio_cache_person_meta_keys', [
		'description',
		'nickname',
		'first_name',
		'last_name',
	] );
}

/**
 * Flush cached Person schema nodes when an author's profile changes.
 */
function freshfolio_cache_invalidate_on_profile_change() {
	freshfolio_cache_flush_group_deferred( 'schema_person_' );
}
add_action( 'profile_update', 'freshfolio_cache_invalidate_on_profile_change' );

function freshfolio_cache_invalidate_on_user_meta( $meta_id, $object_id, $meta_key ) {
	unset( $meta_id, $object_id );

	if ( in_array( (string) $meta_key, freshfolio_cache_person_meta_keys(), true ) ) {
		freshfolio_cache_flush_group_deferred( 'schema_person_' );
	}
}
add_action( 'updated_user_meta', 'freshfolio_cache_invalidate_on_user_meta', 10, 3 );
add_action( 'added_user_meta', 'freshfolio_cache_invalidate_on_user_meta', 10, 3 );

/**
 * Flush the cached WebSite schema node when core site identity changes.
 */
function freshfolio_cache_invalidate_website_node() {
	freshfolio_cache_flush_group_deferred( 'schema_website' );
	freshfolio_cache_flush_group_deferred( 'schema_view_post_' );
	freshfolio_cache_flush_group_deferred( 'schema_view_path_' );
}
add_action( 'update_option_blogname', 'freshfolio_cache_invalidate_website_node' );
add_action( 'update_option_blogdescription', 'freshfolio_cache_invalidate_website_node' );
add_action( 'update_option_WPLANG', 'freshfolio_cache_invalidate_website_node' );
add_action( 'update_option_home', 'freshfolio_cache_invalidate_website_node' );
add_action( 'update_option_siteurl', 'freshfolio_cache_invalidate_website_node' );

/**
 * `set_object_terms` handler: flush related-posts and cached term lists.
 */
function freshfolio_cache_invalidate_on_term_change( $object_id ) {
	unset( $object_id );
	freshfolio_cache_flush_group_deferred( 'related_' );
	freshfolio_cache_flush_group_deferred( 'terms_' );
}
add_action( 'set_object_terms', 'freshfolio_cache_invalidate_on_term_change' );

/**
 * `created_term` / `edited_term` / `delete_term` handler: flush cached term lists when the taxonomy itself changes.
 */
function freshfolio_cache_invalidate_on_term_crud( $term_id, $tt_id, $taxonomy ) {
	unset( $term_id, $tt_id, $taxonomy );
	freshfolio_cache_flush_group_deferred( 'terms_' );
}
add_action( 'created_term', 'freshfolio_cache_invalidate_on_term_crud', 10, 3 );
add_action( 'edited_term', 'freshfolio_cache_invalidate_on_term_crud', 10, 3 );
add_action( 'delete_term', 'freshfolio_cache_invalidate_on_term_crud', 10, 3 );

/**
 * `after_switch_theme` handler: drop the retired transient index option.
 */
function freshfolio_cache_cleanup_legacy_index() {
	delete_option( FRESHFOLIO_TRANSIENT_INDEX_OPTION );
}
add_action( 'after_switch_theme', 'freshfolio_cache_cleanup_legacy_index' );
