<?php
/**
 * Head / footer cleanup.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
add_filter( 'wp_speculation_rules_configuration', '__return_null' );
add_filter( 'the_generator', '__return_empty_string' );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'enqueue_block_assets', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_stored_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
remove_action( 'wp_footer', 'wp_print_speculation_rules' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'embed_head', 'print_emoji_detection_script' );
remove_action( 'wp_footer', 'print_emoji_detection_script' );
remove_action( 'wp_print_footer_scripts', 'print_emoji_detection_script' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

/**
 * Dequeue + deregister the block-library and core-styles stylesheets.
 */
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		foreach (
			[
				'wp-block-library',
				'wp-block-library-theme',
				'global-styles',
				'classic-theme-styles',
			] as $handle
		) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
	},
	100
);
