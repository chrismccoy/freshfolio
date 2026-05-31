<?php
/**
 * Primary navigation rendering and wp_nav_menu integration hooks.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'freshfolio_primary_nav_items' ) ) :
	/**
	 * Build the canonical primary-nav item set.
	 */
	function freshfolio_primary_nav_items() {
		$services_url = freshfolio_get_services_url();
		$skills_url   = freshfolio_get_skills_url();
		$projects_url = freshfolio_get_projects_url();
		$stats_url    = freshfolio_get_stats_url();

		$home_active     = is_front_page();
		$services_active = ! $home_active && is_page_template( 'template-pages/template-services.php' );
		$skills_active   = ! $home_active && is_page_template( 'template-pages/template-skills.php' );
		$stats_active    = ! $home_active && is_page_template( 'template-pages/template-stats.php' );
		$work_active     = ! $home_active && (
			is_page_template( 'template-pages/template-projects.php' )
			|| is_singular( 'post' )
			|| is_category()
			|| is_tag()
			|| is_date()
			|| is_author()
			|| is_post_type_archive()
		);

		$items = [
			[ 'url' => home_url( '/' ), 'label' => __( 'Home', FRESHFOLIO_TEXTDOMAIN ),     'active' => $home_active ],
			[ 'url' => $services_url,   'label' => __( 'Services', FRESHFOLIO_TEXTDOMAIN ), 'active' => $services_active ],
			[ 'url' => $skills_url,     'label' => __( 'Skills', FRESHFOLIO_TEXTDOMAIN ),   'active' => $skills_active ],
		];

		if ( $home_active ) {
			$items[] = [ 'url' => '#work', 'label' => __( 'Recent', FRESHFOLIO_TEXTDOMAIN ), 'active' => false ];
		}

		$items[] = [ 'url' => $projects_url, 'label' => __( 'Projects', FRESHFOLIO_TEXTDOMAIN ), 'active' => $work_active ];
		$items[] = [ 'url' => $stats_url,    'label' => __( 'Stats', FRESHFOLIO_TEXTDOMAIN ),    'active' => $stats_active ];

		return $items;
	}
endif;

if ( ! function_exists( 'freshfolio_render_primary_nav_link' ) ) :
	/**
	 * Build a single primary-nav anchor as an escaped HTML string.
	 */
	function freshfolio_render_primary_nav_link( array $item ) {
		$active     = ! empty( $item['active'] );
		$link_class = 'nav-pill' . ( $active ? ' is-active' : '' );
		$aria       = $active ? ' aria-current="page"' : '';

		return sprintf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
			esc_attr( $link_class ),
			esc_url( $item['url'] ),
			$aria,
			esc_html( $item['label'] )
		);
	}
endif;

if ( ! function_exists( 'freshfolio_render_primary_nav_as_list_items' ) ) :
	/**
	 * Render primary-nav items wrapped in `<li class="menu-item ...">`.
	 */
	function freshfolio_render_primary_nav_as_list_items() {
		$rendered = '';
		foreach ( freshfolio_primary_nav_items() as $item ) {
			$active   = ! empty( $item['active'] );
			$li_class = 'menu-item freshfolio-fallback-item' . ( $active ? ' current-menu-item' : '' );
			$rendered .= sprintf(
				'<li class="%1$s">%2$s</li>',
				esc_attr( $li_class ),
				freshfolio_render_primary_nav_link( $item )
			);
		}
		return $rendered;
	}
endif;

if ( ! function_exists( 'freshfolio_render_primary_nav_as_inline_links' ) ) :
	/**
	 * Render primary-nav items as a flat sequence of `<a>` anchors.
	 */
	function freshfolio_render_primary_nav_as_inline_links() {
		$rendered = '';
		foreach ( freshfolio_primary_nav_items() as $item ) {
			$rendered .= freshfolio_render_primary_nav_link( $item );
		}
		return $rendered;
	}
endif;

if ( ! function_exists( 'freshfolio_render_primary_nav_fallback' ) ) :
	/**
	 * Render the desktop fallback Primary navigation block.
	 */
	function freshfolio_render_primary_nav_fallback() {
		printf(
			'<nav aria-label="%1$s" class="order-1 mx-auto flex items-center gap-2">%2$s</nav>',
			esc_attr__( 'Primary', FRESHFOLIO_TEXTDOMAIN ),
			freshfolio_render_primary_nav_as_inline_links()
		);
	}
endif;

if ( ! function_exists( 'freshfolio_render_primary_nav_mobile_fallback' ) ) :
	/**
	 * Render the mobile-panel fallback Primary navigation block.
	 */
	function freshfolio_render_primary_nav_mobile_fallback() {
		printf(
			'<ul id="primary-menu-mobile" class="flex flex-col gap-2">%s</ul>',
			freshfolio_render_primary_nav_as_list_items()
		);
	}
endif;

/**
 * `nav_menu_link_attributes` filter: append `nav-pill` to Primary menu links.
 */
function freshfolio_nav_link_classes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$existing      = isset( $atts['class'] ) ? $atts['class'] : '';
		$atts['class'] = trim( $existing . ' nav-pill' );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'freshfolio_nav_link_classes', 10, 3 );

if ( ! function_exists( 'freshfolio_render_skip_link' ) ) :
	/**
	 * Add the accessibility "Skip to main content" anchor.
	 */
	function freshfolio_render_skip_link() {
		printf(
			'<a class="screen-reader-text" href="#primary">%s</a>',
			esc_html__( 'Skip to main content', FRESHFOLIO_TEXTDOMAIN )
		);
	}
endif;
