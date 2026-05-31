<?php
/**
 * Project Details metabox
 */

defined( 'ABSPATH' ) || exit;

/**
 * Persist Project Details metabox values when a post is saved.
 */
function freshfolio_save_metaboxes( $post_id ) {
	if ( ! isset( $_POST[ FRESHFOLIO_METABOX_NONCE ] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ FRESHFOLIO_METABOX_NONCE ] ) ), 'freshfolio_save_metabox' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = [ 'year', 'role', 'type', 'client' ];
	foreach ( $text_fields as $key ) {
		$raw = isset( $_POST[ 'freshfolio_' . $key ] ) ? wp_unslash( $_POST[ 'freshfolio_' . $key ] ) : '';
		update_post_meta( $post_id, '_freshfolio_' . $key, sanitize_text_field( $raw ) );
	}

	$status_allowed = freshfolio_project_status_slugs();
	$status_raw     = isset( $_POST['freshfolio_status'] ) ? sanitize_key( wp_unslash( $_POST['freshfolio_status'] ) ) : '';
	update_post_meta( $post_id, '_freshfolio_status', in_array( $status_raw, $status_allowed, true ) ? $status_raw : '' );

	foreach ( [ 'live_url', 'github_url' ] as $key ) {
		$raw = isset( $_POST[ 'freshfolio_' . $key ] ) ? wp_unslash( $_POST[ 'freshfolio_' . $key ] ) : '';
		update_post_meta( $post_id, '_freshfolio_' . $key, esc_url_raw( $raw ) );
	}

	$overview_raw = isset( $_POST['freshfolio_overview'] ) ? wp_unslash( $_POST['freshfolio_overview'] ) : '';
	update_post_meta( $post_id, '_freshfolio_overview', wp_kses_post( $overview_raw ) );

	$shots_raw = isset( $_POST['freshfolio_screenshots'] ) ? (array) wp_unslash( $_POST['freshfolio_screenshots'] ) : [];
	$shots     = array_values( array_filter( array_map( 'absint', $shots_raw ) ) );
	update_post_meta( $post_id, '_freshfolio_screenshots', $shots );

	$blocks_raw     = isset( $_POST['freshfolio_blocks'] ) ? (array) wp_unslash( $_POST['freshfolio_blocks'] ) : [];
	$allowed_colors = freshfolio_block_accent_color_allowlist();

	$blocks = [];
	foreach ( $blocks_raw as $block ) {
		$clean = freshfolio_sanitize_feature_block( $block, $allowed_colors );
		if ( null !== $clean ) {
			$blocks[] = $clean;
		}
	}

	update_post_meta( $post_id, '_freshfolio_feature_blocks', $blocks );

	$stack_raw = isset( $_POST['freshfolio_tech_stack'] ) ? (array) wp_unslash( $_POST['freshfolio_tech_stack'] ) : [];
	$stack = [];
	foreach ( $stack_raw as $row ) {
		$clean = freshfolio_sanitize_tech_stack_item( $row, $allowed_colors );
		if ( null !== $clean ) {
			$stack[] = $clean;
		}
	}
	update_post_meta( $post_id, '_freshfolio_tech_stack', $stack );

	$keyfeatures_raw = isset( $_POST['freshfolio_key_features'] ) ? (array) wp_unslash( $_POST['freshfolio_key_features'] ) : [];
	$keyfeatures = [];
	foreach ( $keyfeatures_raw as $row ) {
		$clean = freshfolio_sanitize_key_feature( $row, $allowed_colors );
		if ( null !== $clean ) {
			$keyfeatures[] = $clean;
		}
	}
	update_post_meta( $post_id, '_freshfolio_key_features', $keyfeatures );
}
add_action( 'save_post', 'freshfolio_save_metaboxes' );
