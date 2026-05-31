<?php
/**
 * Project Details metabox feature-block sanitization.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a single submitted feature-block row.
 */
function freshfolio_sanitize_feature_block( $block, array $allowed_colors ) {
	if ( ! is_array( $block ) ) {
		return null;
	}

	$icon  = isset( $block['icon'] ) ? sanitize_text_field( $block['icon'] ) : '';
	$title = isset( $block['title'] ) ? sanitize_text_field( $block['title'] ) : '';
	$color = isset( $block['color'] ) ? sanitize_key( $block['color'] ) : '';

	if ( ! in_array( $color, $allowed_colors, true ) ) {
		$color = '';
	}

	$features_raw = isset( $block['features'] ) && is_array( $block['features'] )
		? $block['features']
		: [];

	$features = [];
	foreach ( $features_raw as $feature ) {
		$clean = sanitize_text_field( (string) $feature );
		if ( '' !== $clean ) {
			$features[] = $clean;
		}
	}

	if ( '' === $title && empty( $features ) ) {
		return null;
	}

	return [
		'icon'     => $icon,
		'title'    => $title,
		'color'    => $color,
		'features' => $features,
	];
}

/**
 * Sanitize a single submitted tech-stack row.
 */
function freshfolio_sanitize_tech_stack_item( $row, array $allowed_colors ) {
	if ( ! is_array( $row ) ) {
		return null;
	}

	$icon       = isset( $row['icon'] ) ? sanitize_text_field( $row['icon'] ) : '';
	$icon_color = isset( $row['icon_color'] ) ? sanitize_key( $row['icon_color'] ) : '';
	$name       = isset( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '';
	$label      = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';

	if ( ! in_array( $icon_color, $allowed_colors, true ) ) {
		$icon_color = '';
	}

	if ( '' === $name ) {
		return null;
	}

	return [
		'icon'       => $icon,
		'icon_color' => $icon_color,
		'name'       => $name,
		'label'      => $label,
	];
}

/**
 * Sanitize a single submitted key-feature card row.
 */
function freshfolio_sanitize_key_feature( $row, array $allowed_colors ) {
	if ( ! is_array( $row ) ) {
		return null;
	}

	$icon        = isset( $row['icon'] ) ? sanitize_text_field( $row['icon'] ) : '';
	$title       = isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '';
	$description = isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '';
	$color       = isset( $row['color'] ) ? sanitize_key( $row['color'] ) : '';

	if ( ! in_array( $color, $allowed_colors, true ) ) {
		$color = '';
	}

	if ( '' === $title && '' === $description ) {
		return null;
	}

	return [
		'icon'        => $icon,
		'title'       => $title,
		'description' => $description,
		'color'       => $color,
	];
}
