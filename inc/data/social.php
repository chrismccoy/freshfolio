<?php
/**
 * Social link registry and contact email resolver.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Configured social links, keyed by network slug.
 */
function freshfolio_get_social_links() {
	$networks = [
		'github'   => [ 'icon' => 'fa-brands fa-github',      'label' => __( 'GitHub', FRESHFOLIO_TEXTDOMAIN ) ],
		'linkedin' => [ 'icon' => 'fa-brands fa-linkedin-in', 'label' => __( 'LinkedIn', FRESHFOLIO_TEXTDOMAIN ) ],
		'codester' => [ 'icon' => 'fa-solid fa-code',         'label' => __( 'Codester', FRESHFOLIO_TEXTDOMAIN ) ],
	];

	$links = [];

	foreach ( $networks as $key => $data ) {
		$url = freshfolio_get_option( 'social_' . $key, '' );
		if ( '' === $url ) {
			continue;
		}
		$links[ $key ] = array_merge( $data, [ 'url' => $url ] );
	}

	return $links;
}

/**
 * Resolve the contact form's destination email address.
 */
function freshfolio_get_contact_email() {
	$email = (string) freshfolio_get_option( 'contact_email', null );
	$email = sanitize_email( $email );

	if ( '' === $email ) {
		$email = get_option( 'admin_email' );
	}

	return $email;
}
