<?php
/**
 * Color and pill allow-lists used across the theme.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Non-default accent-color slugs for the single-post feature blocks.
 */
function freshfolio_block_accent_color_options() {
	return [ 'blue', 'green', 'red', 'purple', 'orange' ];
}

/**
 * Default accent-color slug.
 */
function freshfolio_block_accent_default() {
	return '';
}

/**
 * Full allow-list for feature-block accent color validation.
 */
function freshfolio_block_accent_color_allowlist() {
	return array_merge( [ freshfolio_block_accent_default() ], freshfolio_block_accent_color_options() );
}

/**
 * Accent-color slug -> human-readable admin select label.
 */
function freshfolio_block_accent_color_labels() {
	return [
		''       => __( 'Default (blue)', FRESHFOLIO_TEXTDOMAIN ),
		'blue'   => __( 'Blue', FRESHFOLIO_TEXTDOMAIN ),
		'green'  => __( 'Green', FRESHFOLIO_TEXTDOMAIN ),
		'red'    => __( 'Red', FRESHFOLIO_TEXTDOMAIN ),
		'purple' => __( 'Purple', FRESHFOLIO_TEXTDOMAIN ),
		'orange' => __( 'Orange', FRESHFOLIO_TEXTDOMAIN ),
	];
}

/**
 * Allowed pill-class color slugs for term-level coloring.
 */
function freshfolio_term_pill_colors() {
	return [ 'blue', 'green', 'red', 'gray', 'purple' ];
}

/**
 * Compose the full pill class string from a bare color slug.
 */
function freshfolio_pill_class( $color ) {
	return 'pill pill-' . sanitize_html_class( (string) $color );
}

/**
 * Build a normalized `{ class, text }` pill entry.
 */
function freshfolio_pill_entry( $color, $text ) {
	return [
		'class' => freshfolio_pill_class( $color ),
		'text'  => (string) $text,
	];
}
