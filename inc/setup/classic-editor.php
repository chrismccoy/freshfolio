<?php
/**
 * Force the classic editor for every post type.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Always return `false` so the block editor never loads.
 */
function freshfolio_disable_block_editor() {
	return false;
}

add_filter( 'use_block_editor_for_post', 'freshfolio_disable_block_editor', 100 );
add_filter( 'use_block_editor_for_post_type', 'freshfolio_disable_block_editor', 100 );
