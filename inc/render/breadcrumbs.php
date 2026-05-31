<?php
/**
 * Breadcrumb template tag.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'freshfolio_render_breadcrumbs' ) ) :
	/**
	 * Add the breadcrumb navigation block for the current view.
	 */
	function freshfolio_render_breadcrumbs() {
		$crumbs = freshfolio_get_breadcrumbs();
		if ( count( $crumbs ) < 2 ) {
			return;
		}

		echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', FRESHFOLIO_TEXTDOMAIN ) . '">';

		$last = count( $crumbs ) - 1;
		foreach ( $crumbs as $i => $crumb ) {
			if ( $i > 0 ) {
				echo '<span class="sep" aria-hidden="true">/</span>';
			}

			if ( $i === $last || '' === $crumb['url'] ) {
				printf( '<span class="current">%s</span>', esc_html( $crumb['label'] ) );
			} else {
				printf(
					'<a href="%1$s">%2$s</a>',
					esc_url( $crumb['url'] ),
					esc_html( $crumb['label'] )
				);
			}
		}

		echo '</nav>';
	}
endif;
