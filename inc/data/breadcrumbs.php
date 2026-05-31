<?php
/**
 * Breadcrumb trail builder.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the breadcrumb trail for the current view.
 */
function freshfolio_get_breadcrumbs() {
	$crumbs = [ [ 'label' => __( 'Home', FRESHFOLIO_TEXTDOMAIN ), 'url' => home_url( '/' ) ] ];

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$cat      = $cats[0];
			$crumbs[] = [ 'label' => $cat->name, 'url' => get_category_link( $cat->term_id ) ];
		}
		$crumbs[] = [ 'label' => get_the_title(), 'url' => '' ];
	} elseif ( is_page() ) {
		$crumbs[] = [ 'label' => get_the_title(), 'url' => '' ];
	} elseif ( is_category() ) {
		$crumbs[] = [ 'label' => __( 'Work', FRESHFOLIO_TEXTDOMAIN ), 'url' => freshfolio_get_projects_url() ];
		$crumbs[] = [ 'label' => single_cat_title( '', false ), 'url' => '' ];
	} elseif ( is_tag() ) {
		$crumbs[] = [ 'label' => __( 'Work', FRESHFOLIO_TEXTDOMAIN ), 'url' => freshfolio_get_projects_url() ];
		$crumbs[] = [ 'label' => single_tag_title( '', false ), 'url' => '' ];
	} elseif ( is_search() ) {
		$crumbs[] = [ 'label' => __( 'Search', FRESHFOLIO_TEXTDOMAIN ), 'url' => '' ];
	} elseif ( is_404() ) {
		$crumbs[] = [ 'label' => __( '404', FRESHFOLIO_TEXTDOMAIN ), 'url' => '' ];
	}

	return $crumbs;
}
