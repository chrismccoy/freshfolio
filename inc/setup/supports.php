<?php
/**
 * Theme setup - text domain, theme supports, image sizes, nav menus.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare the theme's supports, register image sizes, register nav menus.
 */
function freshfolio_setup() {
	load_theme_textdomain( FRESHFOLIO_TEXTDOMAIN, FRESHFOLIO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', [
		'height'      => 40,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'html5', [
		'search-form',
		'gallery',
		'caption',
		'style',
		'script',
	] );
	add_theme_support( 'responsive-embeds' );

	remove_theme_support( 'core-block-patterns' );

	foreach ( freshfolio_image_sizes() as $slug => $dims ) {
		add_image_size( $slug, (int) $dims[0], (int) $dims[1], (bool) $dims[2] );
	}

	register_nav_menus( [
		'primary' => esc_html__( 'Primary Menu', FRESHFOLIO_TEXTDOMAIN ),
		'footer'  => esc_html__( 'Footer Menu', FRESHFOLIO_TEXTDOMAIN ),
	] );
}
add_action( 'after_setup_theme', 'freshfolio_setup' );
