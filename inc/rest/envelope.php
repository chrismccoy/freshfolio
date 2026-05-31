<?php
/**
 * Shared REST namespace response
 */

defined( 'ABSPATH' ) || exit;

/**
 * REST namespace used by every freshfolio endpoint.
 */
const FRESHFOLIO_REST_NAMESPACE = 'freshfolio/v1';

/**
 * Register a REST route under the freshfolio namespace.
 */
function freshfolio_register_rest_route( $route, array $args ) {
	register_rest_route( FRESHFOLIO_REST_NAMESPACE, $route, $args );
}

/**
 * Build a successful REST response.
 */
function freshfolio_rest_ok( array $data = [], $status = 200 ) {
	return new WP_REST_Response(
		[
			'success' => true,
			'data'    => $data,
			'error'   => null,
		],
		(int) $status
	);
}

/**
 * Build a failed REST response.
 */
function freshfolio_rest_fail( $code, $message, $status = 400, array $data = [] ) {
	return new WP_REST_Response(
		[
			'success' => false,
			'data'    => $data,
			'error'   => [
				'code'    => (string) $code,
				'message' => (string) $message,
			],
		],
		(int) $status
	);
}
