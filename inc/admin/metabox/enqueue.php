<?php
/**
 * Project Details metabox admin asset enqueue.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the metabox assets on relevant edit screens.
 */
function freshfolio_admin_enqueue( $hook ) {
	if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_style(
		'freshfolio-metabox-admin',
		FRESHFOLIO_URI . '/assets/admin/css/metabox.css',
		[],
		freshfolio_asset_version( 'assets/admin/css/metabox.css' )
	);

	wp_enqueue_script(
		'freshfolio-metabox-admin',
		FRESHFOLIO_URI . '/assets/admin/js/metabox.js',
		[ 'jquery' ],
		freshfolio_asset_version( 'assets/admin/js/metabox.js' ),
		[ 'in_footer' => true ]
	);

	wp_localize_script( 'freshfolio-metabox-admin', 'freshfolioMetabox', [
		'i18n' => [
			'chooseImages' => esc_html__( 'Choose screenshots', FRESHFOLIO_TEXTDOMAIN ),
			'useImages'    => esc_html__( 'Use selected', FRESHFOLIO_TEXTDOMAIN ),
		],
	] );
}
add_action( 'admin_enqueue_scripts', 'freshfolio_admin_enqueue' );
