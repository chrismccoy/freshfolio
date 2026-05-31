<?php
/**
 * Pagination + results-meta template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'freshfolio_render_pagination' ) ) :
	/**
	 * Numeric pagination as a row of pill buttons.
	 */
	function freshfolio_render_pagination( $query = null, $args = [] ) {
		global $wp_query;

		if ( ! ( $query instanceof WP_Query ) ) {
			$query = $wp_query;
		}

		$total = (int) $query->max_num_pages;
		if ( $total < 2 ) {
			return;
		}

		$args = wp_parse_args( $args, [
			'range'      => FRESHFOLIO_PAGINATION_RANGE,
			'aria_label' => __( 'Pagination', FRESHFOLIO_TEXTDOMAIN ),
			'prev_label' => __( 'Previous page', FRESHFOLIO_TEXTDOMAIN ),
			'next_label' => __( 'Next page', FRESHFOLIO_TEXTDOMAIN ),
		] );

		$current = max( 1, (int) $query->get( 'paged' ) );
		$range   = max( 0, (int) $args['range'] );

		$pages = [ 1, $total ];
		for ( $i = $current - $range; $i <= $current + $range; $i++ ) {
			if ( $i >= 1 && $i <= $total ) {
				$pages[] = $i;
			}
		}
		$pages = array_values( array_unique( $pages ) );
		sort( $pages, SORT_NUMERIC );

		echo '<nav class="pagination" aria-label="' . esc_attr( $args['aria_label'] ) . '">';

		$prev_icon = freshfolio_icon( 'fa-solid fa-chevron-left' );
		$next_icon = freshfolio_icon( 'fa-solid fa-chevron-right' );

		if ( $current > 1 ) {
			printf(
				'<a class="page-btn page-arrow" href="%1$s" aria-label="%2$s">%3$s</a>',
				esc_url( get_pagenum_link( $current - 1 ) ),
				esc_attr( $args['prev_label'] ),
				$prev_icon
			);
		} else {
			printf(
				'<span class="page-btn page-arrow" aria-disabled="true" aria-label="%1$s">%2$s</span>',
				esc_attr( $args['prev_label'] ),
				$prev_icon
			);
		}

		$prev_page = 0;
		foreach ( $pages as $page ) {
			if ( $page - $prev_page > 1 ) {
				echo '<span class="page-ellipsis" aria-hidden="true">&hellip;</span>';
			}

			if ( $page === $current ) {
				printf(
					'<span class="page-btn is-active" aria-current="page">%1$s</span>',
					esc_html( number_format_i18n( $page ) )
				);
			} else {
				printf(
					'<a class="page-btn" href="%1$s">%2$s</a>',
					esc_url( get_pagenum_link( $page ) ),
					esc_html( number_format_i18n( $page ) )
				);
			}

			$prev_page = $page;
		}

		if ( $current < $total ) {
			printf(
				'<a class="page-btn page-arrow" href="%1$s" aria-label="%2$s">%3$s</a>',
				esc_url( get_pagenum_link( $current + 1 ) ),
				esc_attr( $args['next_label'] ),
				$next_icon
			);
		} else {
			printf(
				'<span class="page-btn page-arrow" aria-disabled="true" aria-label="%1$s">%2$s</span>',
				esc_attr( $args['next_label'] ),
				$next_icon
			);
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'freshfolio_render_results_meta' ) ) :
	/**
	 * Add the "Showing X-Y of N" meta line below an archive grid.
	 */
	function freshfolio_render_results_meta( $query = null, $noun = '' ) {
		global $wp_query;

		if ( ! ( $query instanceof WP_Query ) ) {
			$query = $wp_query;
		}

		$total = (int) $query->found_posts;
		if ( 0 === $total ) {
			return;
		}

		$per_page = (int) $query->get( 'posts_per_page' );
		$current  = max( 1, (int) $query->get( 'paged' ) );
		$from     = ( ( $current - 1 ) * $per_page ) + 1;
		$to       = min( $total, $current * $per_page );
		$noun     = '' === $noun ? _n( 'post', 'posts', $total, FRESHFOLIO_TEXTDOMAIN ) : $noun;

		echo '<p class="results-meta">';
		printf(
			esc_html__( 'Showing %1$s-%2$s of %3$s %4$s', FRESHFOLIO_TEXTDOMAIN ),
			'<strong>' . esc_html( number_format_i18n( $from ) ) . '</strong>',
			'<strong>' . esc_html( number_format_i18n( $to ) ) . '</strong>',
			'<strong>' . esc_html( number_format_i18n( $total ) ) . '</strong>',
			esc_html( $noun )
		);
		echo '</p>';
	}
endif;
