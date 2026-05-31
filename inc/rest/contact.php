<?php
/**
 * Contact form submission handlers.
 */

defined( 'ABSPATH' ) || exit;

const FRESHFOLIO_CONTACT_NONCE  = 'freshfolio_contact_nonce';
const FRESHFOLIO_CONTACT_ACTION = 'freshfolio_contact_submit';

/**
 * Validate, sanitize, and deliver a contact submission.
 */
function freshfolio_process_contact( array $input ) {
	if ( ! empty( $input['freshfolio_url_check'] ) ) {
		return 'spam';
	}

	$name         = isset( $input['name'] ) ? sanitize_text_field( $input['name'] ) : '';
	$email        = isset( $input['email'] ) ? sanitize_email( $input['email'] ) : '';
	$company      = isset( $input['company'] ) ? sanitize_text_field( $input['company'] ) : '';
	$project_type = isset( $input['project_type'] ) ? sanitize_text_field( $input['project_type'] ) : '';
	$budget       = isset( $input['budget'] ) ? sanitize_text_field( $input['budget'] ) : '';
	$message      = isset( $input['message'] ) ? sanitize_textarea_field( $input['message'] ) : '';
	$consent      = ! empty( $input['consent'] );

	if ( '' === $name || '' === $email || ! is_email( $email ) || '' === $message || ! $consent ) {
		return 'invalid';
	}

	$to      = freshfolio_get_contact_email();
	$subject = sprintf(
		/* translators: 1: site name, 2: submitter name */
		__( '[%1$s] Project enquiry from %2$s', FRESHFOLIO_TEXTDOMAIN ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		$name
	);

	$body  = sprintf( "%s: %s\n",  __( 'Name', FRESHFOLIO_TEXTDOMAIN ), $name );
	$body .= sprintf( "%s: %s\n",  __( 'Email', FRESHFOLIO_TEXTDOMAIN ), $email );
	if ( '' !== $company )      { $body .= sprintf( "%s: %s\n", __( 'Company', FRESHFOLIO_TEXTDOMAIN ), $company ); }
	if ( '' !== $project_type ) { $body .= sprintf( "%s: %s\n", __( 'Project type', FRESHFOLIO_TEXTDOMAIN ), $project_type ); }
	if ( '' !== $budget )       { $body .= sprintf( "%s: %s\n", __( 'Budget', FRESHFOLIO_TEXTDOMAIN ), $budget ); }
	$body .= "\n" . __( 'Message:', FRESHFOLIO_TEXTDOMAIN ) . "\n" . $message . "\n";

	$headers = [
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . sprintf( '%s <%s>', $name, $email ),
	];

	$sent = wp_mail( $to, $subject, $body, $headers );

	return $sent ? 'sent' : 'error';
}

/**
 * Canonical status-slug pill entry map for the contact form.
 */
function freshfolio_contact_status_meta() {
	return [
		'sent'         => freshfolio_pill_entry( 'green', freshfolio_get_option( 'contact_status_sent', null ) ),
		'invalid'      => freshfolio_pill_entry( 'red',   __( 'Please complete the required fields and consent box.', FRESHFOLIO_TEXTDOMAIN ) ),
		'spam'         => freshfolio_pill_entry( 'red',   __( 'Spam check failed.', FRESHFOLIO_TEXTDOMAIN ) ),
		'nonce'        => freshfolio_pill_entry( 'red',   __( 'Security check failed - refresh and try again.', FRESHFOLIO_TEXTDOMAIN ) ),
		'rate_limited' => freshfolio_pill_entry( 'red',   __( 'Too many submissions. Please try again later.', FRESHFOLIO_TEXTDOMAIN ) ),
		'error'        => freshfolio_pill_entry( 'red',   __( 'Mail delivery failed. Try again or email directly.', FRESHFOLIO_TEXTDOMAIN ) ),
	];
}

/**
 * Resolve the user-facing message string for a status slug.
 */
function freshfolio_contact_message( $status ) {
	$map = freshfolio_contact_status_meta();
	return isset( $map[ $status ] )
		? $map[ $status ]['text']
		: $map['error']['text'];
}

/**
 * `admin-post.php` handler for the no-JS contact form submission.
 */
function freshfolio_handle_contact() {
	$referer = wp_get_referer() ?: home_url( '/' );

	if ( ! isset( $_POST[ FRESHFOLIO_CONTACT_NONCE ] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ FRESHFOLIO_CONTACT_NONCE ] ) ), FRESHFOLIO_CONTACT_ACTION )
	) {
		freshfolio_contact_redirect( $referer, 'nonce' ); // exits.
	}

	if ( ! freshfolio_rate_limit_hit(
		'contact_post_rl_',
		FRESHFOLIO_CONTACT_RATE_LIMIT_WINDOW,
		FRESHFOLIO_CONTACT_RATE_LIMIT_MAX
	) ) {
		freshfolio_contact_redirect( $referer, 'rate_limited' ); // exits.
	}

	$status = freshfolio_process_contact( wp_unslash( $_POST ) );
	freshfolio_contact_redirect( $referer, $status ); // exits.
}
add_action( 'admin_post_' . FRESHFOLIO_CONTACT_ACTION, 'freshfolio_handle_contact' );
add_action( 'admin_post_nopriv_' . FRESHFOLIO_CONTACT_ACTION, 'freshfolio_handle_contact' );

/**
 * Redirect helper used by the admin-post handler.
 */
function freshfolio_contact_redirect( $url, $status ) {
	$status = sanitize_key( $status );
	wp_safe_redirect( add_query_arg( 'freshfolio_contact', $status, $url ) . '#contact-form' );
	exit;
}

const FRESHFOLIO_CONTACT_RATE_LIMIT_WINDOW = 600;
const FRESHFOLIO_CONTACT_RATE_LIMIT_MAX    = 5;

const FRESHFOLIO_CONTACT_REST_NONCE_ACTION = 'freshfolio_contact_rest';

/**
 * Register the `/freshfolio/v1/contact` REST endpoint.
 */
function freshfolio_register_contact_rest() {
	freshfolio_register_rest_route( '/contact', [
		'methods'             => WP_REST_Server::CREATABLE,
		'permission_callback' => 'freshfolio_rest_contact_permission',
		'callback'            => 'freshfolio_rest_contact',
	] );
}
add_action( 'rest_api_init', 'freshfolio_register_contact_rest' );

/**
 * Permission callback for the contact REST endpoint.
 */
function freshfolio_rest_contact_permission( WP_REST_Request $request ) {
	$nonce = (string) $request->get_header( 'x-wp-nonce' );
	if ( '' === $nonce ) {
		return new WP_Error(
			'rest_forbidden',
			__( 'Missing security token.', FRESHFOLIO_TEXTDOMAIN ),
			[ 'status' => 401 ]
		);
	}
	if ( ! wp_verify_nonce( $nonce, FRESHFOLIO_CONTACT_REST_NONCE_ACTION ) ) {
		return new WP_Error(
			'rest_forbidden',
			__( 'Invalid security token.', FRESHFOLIO_TEXTDOMAIN ),
			[ 'status' => 403 ]
		);
	}
	return true;
}

/**
 * REST callback for the contact endpoint.
 */
function freshfolio_rest_contact( WP_REST_Request $request ) {
	if ( ! freshfolio_rate_limit_hit(
		'contact_rl_',
		FRESHFOLIO_CONTACT_RATE_LIMIT_WINDOW,
		FRESHFOLIO_CONTACT_RATE_LIMIT_MAX
	) ) {
		return freshfolio_rest_fail(
			'rate_limited',
			freshfolio_contact_message( 'rate_limited' ),
			429,
			[ 'status' => 'rate_limited' ]
		);
	}

	$params = $request->get_params();
	$status = freshfolio_process_contact( is_array( $params ) ? $params : [] );

	if ( 'sent' === $status ) {
		return freshfolio_rest_ok( [
			'status'  => 'sent',
			'message' => freshfolio_contact_message( 'sent' ),
		] );
	}

	return freshfolio_rest_fail(
		$status,
		freshfolio_contact_message( $status ),
		400,
		[ 'status' => $status ]
	);
}
