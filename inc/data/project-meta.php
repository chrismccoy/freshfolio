<?php
/**
 * Project-meta accessors.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a sanitized single-value project meta string.
 */
function freshfolio_get_project_meta( $post_id, $key ) {
	$value = get_post_meta( (int) $post_id, '_freshfolio_' . sanitize_key( $key ), true );
	return is_string( $value ) ? $value : '';
}

/**
 * Read the screenshot gallery as a clean list of attachment IDs.
 */
function freshfolio_get_screenshots( $post_id ) {
	$ids = get_post_meta( (int) $post_id, '_freshfolio_screenshots', true );

	if ( ! is_array( $ids ) ) {
		return [];
	}

	return array_values( array_filter( array_map( 'absint', $ids ) ) );
}

/**
 * Read and normalize the saved feature-block rows.
 */
function freshfolio_get_feature_blocks( $post_id ) {
	$blocks = get_post_meta( (int) $post_id, '_freshfolio_feature_blocks', true );

	if ( ! is_array( $blocks ) ) {
		return [];
	}

	$normalized = [];

	foreach ( $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		$icon  = isset( $block['icon'] ) ? sanitize_text_field( $block['icon'] ) : 'fa-solid fa-check';
		$title = isset( $block['title'] ) ? sanitize_text_field( $block['title'] ) : '';
		$color = isset( $block['color'] ) ? sanitize_html_class( $block['color'] ) : '';
		if ( ! in_array( $color, freshfolio_block_accent_color_allowlist(), true ) ) {
			$color = '';
		}

		$features = [];
		if ( isset( $block['features'] ) && is_array( $block['features'] ) ) {
			foreach ( $block['features'] as $feature ) {
				$f = sanitize_text_field( (string) $feature );
				if ( '' !== $f ) {
					$features[] = $f;
				}
			}
		}

		if ( '' === $title && empty( $features ) ) {
			continue;
		}

		$normalized[] = [
			'icon'     => $icon,
			'title'    => $title,
			'features' => $features,
			'color'    => $color,
		];
	}

	return $normalized;
}

/**
 * Read and normalize the saved tech-stack rows.
 */
function freshfolio_get_tech_stack( $post_id ) {
	$rows = get_post_meta( (int) $post_id, '_freshfolio_tech_stack', true );

	if ( ! is_array( $rows ) ) {
		return [];
	}

	$allowed = freshfolio_block_accent_color_allowlist();
	$normalized = [];

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$icon       = isset( $row['icon'] ) ? sanitize_text_field( $row['icon'] ) : '';
		$icon_color = isset( $row['icon_color'] ) ? sanitize_html_class( $row['icon_color'] ) : '';
		$name       = isset( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '';
		$label      = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';

		if ( ! in_array( $icon_color, $allowed, true ) ) {
			$icon_color = '';
		}

		if ( '' === $name ) {
			continue;
		}

		$normalized[] = [
			'icon'       => $icon,
			'icon_color' => $icon_color,
			'name'       => $name,
			'label'      => $label,
		];
	}

	return $normalized;
}

/**
 * Read and normalize the saved key-feature cards.
 */
function freshfolio_get_key_features( $post_id ) {
	$rows = get_post_meta( (int) $post_id, '_freshfolio_key_features', true );

	if ( ! is_array( $rows ) ) {
		return [];
	}

	$allowed = freshfolio_block_accent_color_allowlist();
	$normalized = [];

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$icon        = isset( $row['icon'] ) ? sanitize_text_field( $row['icon'] ) : '';
		$title       = isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '';
		$description = isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '';
		$color       = isset( $row['color'] ) ? sanitize_html_class( $row['color'] ) : '';

		if ( ! in_array( $color, $allowed, true ) ) {
			$color = '';
		}

		if ( '' === $title && '' === $description ) {
			continue;
		}

		$normalized[] = [
			'icon'        => $icon,
			'title'       => $title,
			'description' => $description,
			'color'       => $color,
		];
	}

	return $normalized;
}

/**
 * Resolve a status slug into a renderable pill payload.
 */
function freshfolio_get_status_pill( $status ) {
	$empty = [ 'class' => '', 'label' => '' ];

	$status   = sanitize_key( $status );
	$statuses = freshfolio_project_statuses();

	if ( ! isset( $statuses[ $status ] ) ) {
		return $empty;
	}

	$data = $statuses[ $status ];
	if ( null === $data['pill'] ) {
		return $empty;
	}

	return [ 'class' => $data['pill'], 'label' => $data['label'] ];
}

/**
 * Resolve the pill color class to use for a taxonomy term.
 */
function freshfolio_get_pill_class_for_term( $term ) {
	$term_id = ( $term instanceof WP_Term ) ? $term->term_id : (int) $term;
	$color   = sanitize_html_class( (string) get_term_meta( $term_id, '_freshfolio_pill_color', true ) );

	if ( in_array( $color, freshfolio_term_pill_colors(), true ) ) {
		return 'pill-' . $color;
	}

	return 'pill-gray';
}

/**
 * Return the first category attached to a post.
 */
function freshfolio_get_primary_category( $post_id ) {
	$cats = get_the_category( (int) $post_id );

	if ( empty( $cats ) || ! ( $cats[0] instanceof WP_Term ) ) {
		return null;
	}

	return $cats[0];
}
