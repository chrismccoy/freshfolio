<?php
/**
 * REST endpoints for the Theme Options admin UI.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the per-tab save endpoint.
 */
function freshfolio_register_options_rest() {
	freshfolio_register_rest_route( '/options', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'freshfolio_rest_save_options_tab',
		'permission_callback' => function () {
			return current_user_can( 'edit_theme_options' );
		},
		'args'                => [
			'tab' => [
				'type'              => 'string',
				'required'          => true,
				'sanitize_callback' => 'sanitize_key',
			],
			'fields' => [
				'type'     => 'object',
				'required' => true,
			],
		],
	] );
}
add_action( 'rest_api_init', 'freshfolio_register_options_rest' );

/**
 * Register the reset-to-defaults endpoint.
 */
function freshfolio_register_options_reset_rest() {
	freshfolio_register_rest_route( '/options/reset', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'freshfolio_rest_reset_options_tab',
		'permission_callback' => function () {
			return current_user_can( 'edit_theme_options' );
		},
		'args' => [
			'tab' => [
				'type'              => 'string',
				'required'          => true,
				'sanitize_callback' => 'sanitize_key',
			],
		],
	] );
}
add_action( 'rest_api_init', 'freshfolio_register_options_reset_rest' );

/**
 * Reset every field in a tab to its schema default and persist immediately.
 */
function freshfolio_rest_reset_options_tab( WP_REST_Request $request ) {
	$tab    = sanitize_key( (string) $request->get_param( 'tab' ) );
	$schema = freshfolio_options_schema();

	if ( ! isset( $schema[ $tab ] ) ) {
		return freshfolio_rest_fail(
			'freshfolio_unknown_tab',
			__( 'Unknown options tab.', FRESHFOLIO_TEXTDOMAIN ),
			400
		);
	}

	$section  = $schema[ $tab ];
	$defaults = [];

	foreach ( $section['fields'] as $key => $field ) {
		$defaults[ $key ] = isset( $field['default'] ) ? $field['default'] : '';
	}

	$existing = freshfolio_get_options_array( true );

	$merged = array_merge( $existing, $defaults );
	update_option( FRESHFOLIO_OPTIONS_KEY, $merged, true );

	return freshfolio_rest_ok( [
		'tab'     => $tab,
		'values'  => $defaults,
		'message' => __( 'Tab reset to defaults.', FRESHFOLIO_TEXTDOMAIN ),
	] );
}

/**
 * Save only the fields the client claims belong to the requested tab.
 */
function freshfolio_rest_save_options_tab( WP_REST_Request $request ) {
	$tab    = sanitize_key( (string) $request->get_param( 'tab' ) );
	$input  = $request->get_param( 'fields' );
	$schema = freshfolio_options_schema();

	if ( ! isset( $schema[ $tab ] ) ) {
		return freshfolio_rest_fail(
			'freshfolio_unknown_tab',
			__( 'Unknown options tab.', FRESHFOLIO_TEXTDOMAIN ),
			400
		);
	}

	if ( ! is_array( $input ) ) {
		$input = [];
	}

	$section = $schema[ $tab ];
	$clean   = [];

	foreach ( $section['fields'] as $key => $field ) {
		if ( ! array_key_exists( $key, $input ) ) {
			continue;
		}
		$clean[ $key ] = freshfolio_sanitize_options_field( $input[ $key ], $field );
	}

	$existing = freshfolio_get_options_array( true );

	$merged = array_merge( $existing, $clean );
	update_option( FRESHFOLIO_OPTIONS_KEY, $merged, true );

	return freshfolio_rest_ok( [
		'tab'     => $tab,
		'saved'   => $clean,
		'message' => __( 'Saved.', FRESHFOLIO_TEXTDOMAIN ),
	] );
}
