<?php
/**
 * Archive filter row
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'freshfolio_render_archive_filter' ) ) :
	/**
	 * Conditionally add the Projects filter row.
	 */
	function freshfolio_render_archive_filter() {
		$key = '';
		if ( is_category() ) {
			$key = 'archive_filter_on_category';
		} elseif ( is_tag() ) {
			$key = 'archive_filter_on_tag';
		} elseif ( is_search() ) {
			$key = 'archive_filter_on_search';
		} elseif ( is_archive() ) {
			$key = 'archive_filter_on_date';
		}
		if ( '' === $key ) {
			return;
		}
		if ( '1' !== (string) freshfolio_get_option( $key, null ) ) {
			return;
		}
		get_template_part( 'template-parts/archive/projects-filter', null, [
			'context' => freshfolio_projects_filter_context(),
		] );
	}
endif;
