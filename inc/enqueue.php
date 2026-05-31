<?php
/**
 * Front-end asset enqueue and resource hints.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve a cache-busting version string for a theme asset.
 */
function freshfolio_asset_version( $relative_path ) {
	static $cache = [];

	if ( isset( $cache[ $relative_path ] ) ) {
		return $cache[ $relative_path ];
	}

	$path                    = FRESHFOLIO_DIR . '/' . ltrim( $relative_path, '/' );
	$cache[ $relative_path ] = file_exists( $path ) ? (string) filemtime( $path ) : FRESHFOLIO_VERSION;

	return $cache[ $relative_path ];
}

/**
 * Resolve a script to its minified build when `npm run build:js` is used
 */
function freshfolio_script_path( $relative_path ) {
	static $cache = [];

	if ( isset( $cache[ $relative_path ] ) ) {
		return $cache[ $relative_path ];
	}

	$resolved = $relative_path;

	if ( ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
		$minified = preg_replace( '/\.js$/', '.min.js', $relative_path );
		if ( $minified !== $relative_path && file_exists( FRESHFOLIO_DIR . '/' . $minified ) ) {
			$resolved = $minified;
		}
	}

	$cache[ $relative_path ] = $resolved;

	return $resolved;
}

/**
 * Emit a `<link rel="preload">` for the theme stylesheet
 */
function freshfolio_preload_critical_assets() {
	printf(
		'<link rel="preload" as="style" href="%s">' . "\n",
		esc_url( FRESHFOLIO_URI . '/assets/css/theme.css?ver=' . freshfolio_asset_version( 'assets/css/theme.css' ) )
	);
}
add_action( 'wp_head', 'freshfolio_preload_critical_assets', 1 );

/**
 * `wp_resource_hints` filter: preconnect to the Google Fonts hosts.
 */
function freshfolio_resource_hints( $hints, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $hints;
	}

	$fonts_url = (string) apply_filters(
		'freshfolio_fonts_url',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional'
	);

	if ( '' !== $fonts_url && false !== strpos( $fonts_url, 'fonts.googleapis.com' ) ) {
		$hints[] = [ 'href' => 'https://fonts.googleapis.com', 'crossorigin' => '' ];
		$hints[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' => '' ];
	}

	return $hints;
}
add_filter( 'wp_resource_hints', 'freshfolio_resource_hints', 10, 2 );

/**
 * `wp_enqueue_scripts` handler: enqueue every front-end asset.
 */
function freshfolio_scripts() {
	freshfolio_enqueue_styles();
	freshfolio_enqueue_navigation_script();
	freshfolio_enqueue_search_palette_script();
	freshfolio_maybe_enqueue_lightbox_script();
	freshfolio_maybe_enqueue_contact_form_script();
	freshfolio_maybe_enqueue_contact_wizard_assets();
	freshfolio_maybe_enqueue_scroll_top_script();
}

/**
 * Enqueue the scroll-to-top button script when the Theme Option toggle is on.
 */
function freshfolio_maybe_enqueue_scroll_top_script() {
	if ( '1' !== (string) freshfolio_get_option( 'scroll_top_enabled', null ) ) {
		return;
	}

	$src = freshfolio_script_path( 'assets/js/scroll-to-top.js' );

	wp_enqueue_script(
		'freshfolio-scroll-top',
		FRESHFOLIO_URI . '/' . $src,
		[],
		freshfolio_asset_version( $src ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);
}
add_action( 'wp_enqueue_scripts', 'freshfolio_scripts' );

/**
 * Enqueue the front-end stylesheet chain.
 */
function freshfolio_enqueue_styles() {
	$deps = [];

	$fonts_url = (string) apply_filters(
		'freshfolio_fonts_url',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional'
	);
	if ( '' !== $fonts_url ) {
		wp_enqueue_style( 'freshfolio-fonts', $fonts_url, [], null );
		$deps[] = 'freshfolio-fonts';
	}

	$fa_url = (string) apply_filters(
		'freshfolio_fontawesome_url',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'
	);
	if ( '' !== $fa_url ) {
		wp_enqueue_style( 'freshfolio-fontawesome', $fa_url, [], '6.5.1' );
		$deps[] = 'freshfolio-fontawesome';
	}

	wp_enqueue_style(
		'freshfolio-style',
		FRESHFOLIO_URI . '/assets/css/theme.css',
		$deps,
		freshfolio_asset_version( 'assets/css/theme.css' )
	);
}

/**
 * Enqueue the deferred mobile-navigation script.
 */
function freshfolio_enqueue_navigation_script() {
	$src = freshfolio_script_path( 'assets/js/navigation.js' );

	wp_enqueue_script(
		'freshfolio-navigation',
		FRESHFOLIO_URI . '/' . $src,
		[],
		freshfolio_asset_version( $src ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);
}

/**
 * Enqueue the command-palette script and its localized REST config.
 */
function freshfolio_enqueue_search_palette_script() {
	$src = freshfolio_script_path( 'assets/js/search-palette.js' );

	wp_enqueue_script(
		'freshfolio-search-palette',
		FRESHFOLIO_URI . '/' . $src,
		[],
		freshfolio_asset_version( $src ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	wp_localize_script( 'freshfolio-search-palette', 'freshfolioSearch', freshfolio_search_palette_localize_data() );
}

/**
 * Build the `freshfolioSearch` JS global payload.
 */
function freshfolio_search_palette_localize_data() {
	return [
		'restUrl' => esc_url_raw( rest_url( 'freshfolio/v1/search' ) ),
		'i18n'    => [
			'placeholder' => esc_html__( 'Search posts...', FRESHFOLIO_TEXTDOMAIN ),
			'empty'       => esc_html__( 'No results found.', FRESHFOLIO_TEXTDOMAIN ),
			'loading'     => esc_html__( 'Searching...', FRESHFOLIO_TEXTDOMAIN ),
			'close'       => esc_html__( 'Close', FRESHFOLIO_TEXTDOMAIN ),
		],
	];
}

/**
 * Enqueue the lightbox script when the relevant view + toggle apply.
 */
function freshfolio_maybe_enqueue_lightbox_script() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	if ( '1' !== (string) freshfolio_get_option( 'single_screens_lightbox', null ) ) {
		return;
	}

	$src = freshfolio_script_path( 'assets/js/lightbox.js' );

	wp_enqueue_script(
		'freshfolio-lightbox',
		FRESHFOLIO_URI . '/' . $src,
		[],
		freshfolio_asset_version( $src ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	wp_localize_script( 'freshfolio-lightbox', 'freshfolioLightbox', [
		'screenshotLabel' => __( 'Screenshot', FRESHFOLIO_TEXTDOMAIN ),
		'imageLabel'      => __( 'Image', FRESHFOLIO_TEXTDOMAIN ),
	] );
}

/**
 * Enqueue the contact-form progressive-enhancement script on the Contact page.
 */
function freshfolio_maybe_enqueue_contact_form_script() {
	if ( ! is_page_template( 'template-pages/template-contact.php' ) ) {
		return;
	}
	if ( 'wizard' === (string) freshfolio_get_option( 'contact_form_style', null ) ) {
		return; // wizard JS handles this template's submission instead.
	}

	$src = freshfolio_script_path( 'assets/js/contact-form.js' );

	wp_enqueue_script(
		'freshfolio-contact-form',
		FRESHFOLIO_URI . '/' . $src,
		[],
		freshfolio_asset_version( $src ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	wp_localize_script( 'freshfolio-contact-form', 'freshfolioContact', freshfolio_contact_form_localize_data() );
}

/**
 * Enqueue the multi-step quote wizard JS on the Contact template when the
 * `contact_form_style` Theme Option resolves to "wizard".
 */
function freshfolio_maybe_enqueue_contact_wizard_assets() {
	if ( ! is_page_template( 'template-pages/template-contact.php' ) ) {
		return;
	}
	if ( 'wizard' !== (string) freshfolio_get_option( 'contact_form_style', null ) ) {
		return;
	}

	$src = freshfolio_script_path( 'assets/js/contact-form-wizard.js' );

	wp_enqueue_script(
		'freshfolio-contact-wizard',
		FRESHFOLIO_URI . '/' . $src,
		[],
		freshfolio_asset_version( $src ),
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	wp_localize_script( 'freshfolio-contact-wizard', 'freshfolioContact', freshfolio_contact_form_localize_data() );
}

/**
 * Build the `freshfolioContact` JS global payload.
 */
function freshfolio_contact_form_localize_data() {
	return [
		'restUrl' => esc_url_raw( rest_url( 'freshfolio/v1/contact' ) ),
		'nonce'   => wp_create_nonce( FRESHFOLIO_CONTACT_REST_NONCE_ACTION ),
		'i18n'    => [
			'sending' => esc_html__( 'Sending...', FRESHFOLIO_TEXTDOMAIN ),
			'send'    => esc_html__( 'Send message', FRESHFOLIO_TEXTDOMAIN ),
			'network' => esc_html__( 'Network error. Try again.', FRESHFOLIO_TEXTDOMAIN ),
		],
	];
}
