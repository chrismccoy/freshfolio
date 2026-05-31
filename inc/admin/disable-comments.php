<?php
/**
 * Disable comments site-wide
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'comments_open', '__return_false', 20, 2 );
add_filter( 'pings_open', '__return_false', 20, 2 );
add_filter( 'comments_array', '__return_empty_array', 10, 2 );

/**
 * Remove comments and trackbacks support from every registered post type.
 */
function freshfolio_remove_comment_support() {
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}
add_action( 'admin_init', 'freshfolio_remove_comment_support', 100 );

/**
 * Remove the top-level Comments entry from the WP admin menu.
 */
function freshfolio_remove_comments_admin_menu() {
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'freshfolio_remove_comments_admin_menu' );

/**
 * Block direct visits to `/wp-admin/edit-comments.php` and strip comment metaboxes.
 */
function freshfolio_block_comments_admin_access() {
	global $pagenow;

	if ( isset( $pagenow ) && 'edit-comments.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}

	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
	remove_meta_box( 'commentstatusdiv', 'post', 'normal' );
	remove_meta_box( 'commentstatusdiv', 'page', 'normal' );
	remove_meta_box( 'commentsdiv', 'post', 'normal' );
	remove_meta_box( 'commentsdiv', 'page', 'normal' );
}
add_action( 'admin_init', 'freshfolio_block_comments_admin_access' );

/**
 * Remove the Comments node from the admin bar.
 */
function freshfolio_remove_comments_admin_bar( $wp_admin_bar ) {
	$wp_admin_bar->remove_node( 'comments' );
}
add_action( 'admin_bar_menu', 'freshfolio_remove_comments_admin_bar', 999 );

/**
 * Remove the Quick Draft dashboard widget.
 */
function freshfolio_remove_quick_draft_widget() {
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
}
add_action( 'wp_dashboard_setup', 'freshfolio_remove_quick_draft_widget' );
