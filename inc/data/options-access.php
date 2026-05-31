<?php
/**
 * Theme Options read access layer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a single theme option, falling back to the schema default.
 */
function freshfolio_get_option( $key, $default = '' ) {
	$options = freshfolio_get_options_array();

	freshfolio_warn_unknown_option_key( $key );

	if ( array_key_exists( $key, $options ) ) {
		$value = $options[ $key ];
		if ( '' !== $value && null !== $value ) {
			return $value;
		}
	}

	return null === $default ? freshfolio_option_default( $key ) : $default;
}

/**
 * Adds a `_doing_it_wrong` notice when an unknown option key is requested.
 */
function freshfolio_warn_unknown_option_key( $key ) {
	if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
		return;
	}
	if ( ! function_exists( 'freshfolio_options_schema' ) ) {
		return;
	}

	static $known = null;
	if ( null === $known ) {
		$known = [];
		foreach ( freshfolio_options_schema() as $section ) {
			foreach ( $section['fields'] as $field_key => $_field ) {
				$known[ $field_key ] = true;
			}
		}
	}

	if ( isset( $known[ $key ] ) ) {
		return;
	}

	_doing_it_wrong(
		'freshfolio_get_option',
		sprintf(
			esc_html__( 'Unknown freshfolio option key "%s". Either add it to freshfolio_options_schema() or fix the call site.', FRESHFOLIO_TEXTDOMAIN ),
			esc_html( $key )
		),
		'1.0.0'
	);
}

/**
 * Per-request cached read of the full theme options array.
 */
function freshfolio_get_options_array( $force_reload = false ) {
	static $options = null;
	if ( $force_reload || null === $options ) {
		$options = get_option( FRESHFOLIO_OPTIONS_KEY, [] );
		if ( ! is_array( $options ) ) {
			$options = [];
		}
	}
	return $options;
}

/**
 * Invalidate the per-request options cache.
 */
function freshfolio_reset_options_cache() {
	freshfolio_get_options_array( true );
}
add_action( 'update_option_' . FRESHFOLIO_OPTIONS_KEY, 'freshfolio_reset_options_cache' );
add_action( 'add_option_' . FRESHFOLIO_OPTIONS_KEY, 'freshfolio_reset_options_cache' );
add_action( 'delete_option_' . FRESHFOLIO_OPTIONS_KEY, 'freshfolio_reset_options_cache' );

/**
 * Look up the schema-declared default for an option key.
 */
function freshfolio_option_default( $key ) {
	$defaults = freshfolio_option_defaults();
	return array_key_exists( $key, $defaults ) ? $defaults[ $key ] : '';
}

/**
 * Flat `key => default` map for every schema field.
 */
function freshfolio_option_defaults() {
	static $flat = null;
	if ( null !== $flat ) {
		return $flat;
	}

	$debug = defined( 'WP_DEBUG' ) && WP_DEBUG;

	if ( ! $debug ) {
		$cached = get_transient( freshfolio_option_defaults_cache_key() );
		if ( is_array( $cached ) ) {
			$flat = $cached;
			return $flat;
		}
	}

	$flat = [];
	if ( function_exists( 'freshfolio_options_schema' ) ) {
		foreach ( freshfolio_options_schema() as $section ) {
			foreach ( $section['fields'] as $field_key => $field ) {
				$flat[ $field_key ] = isset( $field['default'] ) ? $field['default'] : '';
			}
		}
	}

	if ( ! $debug ) {
		set_transient( freshfolio_option_defaults_cache_key(), $flat, WEEK_IN_SECONDS );
	}

	return $flat;
}

/**
 * Cache key for the flat defaults map.
 */
function freshfolio_option_defaults_cache_key() {
	$options = freshfolio_get_options_array();

	$shape = [];
	foreach (
		[
			'skills_card_count',
			'faq_count',
			'services_card_count',
			'services_step_count',
			'stats_meta_count',
		] as $count_key
	) {
		$shape[] = isset( $options[ $count_key ] ) ? (int) $options[ $count_key ] : 'd';
	}

	return 'freshfolio_defaults_' . md5(
		FRESHFOLIO_VERSION . '|' . get_locale() . '|' . implode( ',', $shape )
	);
}

/**
 * Parse a "slug|label" textarea option into an associative array.
 */
function freshfolio_parse_kv_lines( $raw ) {
	$pairs = [];
	foreach ( preg_split( "/\r\n|\r|\n/", (string) $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( false !== strpos( $line, '|' ) ) {
			list( $val, $lbl ) = array_map( 'trim', explode( '|', $line, 2 ) );
		} else {
			$val = sanitize_title( $line );
			$lbl = $line;
		}
		if ( '' === $val || '' === $lbl ) {
			continue;
		}
		$pairs[ $val ] = $lbl;
	}
	return $pairs;
}
