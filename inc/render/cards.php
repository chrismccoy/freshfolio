<?php
/**
 * Card render helpers.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'freshfolio_render_post_thumbnail_or_placeholder' ) ) :
	/**
	 * Render a work-grid card image, or a transparent placeholder.
	 */
	function freshfolio_render_post_thumbnail_or_placeholder( $post = null ) {
		if ( has_post_thumbnail( $post ) ) {
			if ( null === $post ) {
				freshfolio_render_post_thumbnail( 'freshfolio-card' );
				return;
			}
			echo get_the_post_thumbnail(
				$post,
				'freshfolio-card',
				[
					'class'   => 'work-image',
					'loading' => 'lazy',
					'sizes'   => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
				]
			);
			return;
		}

		echo '<div class="work-image work-image-placeholder" aria-hidden="true"></div>';
	}
endif;

if ( ! function_exists( 'freshfolio_render_post_thumbnail' ) ) :
	/**
	 * Render the current post's featured image at a given size.
	 */
	function freshfolio_render_post_thumbnail( $size = 'freshfolio-card', $attr = [] ) {
		if ( ! has_post_thumbnail() || post_password_required() ) {
			return;
		}

		$defaults = [
			'class'   => 'work-image',
			'loading' => 'lazy',
			'sizes'   => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw',
		];

		if ( 'freshfolio-hero' === $size ) {
			$defaults['class']         = 'hero-image';
			$defaults['fetchpriority'] = 'high';
			$defaults['sizes']         = '(min-width: 1120px) 1120px, 100vw';
			unset( $defaults['loading'] );
		}

		the_post_thumbnail( $size, wp_parse_args( $attr, $defaults ) );
	}
endif;

if ( ! function_exists( 'freshfolio_render_pill' ) ) :
	/**
	 * Build the canonical pill-with-dot HTML.
	 */
	function freshfolio_render_pill( $color_class, $label, $modifier = '' ) {
		$classes = 'pill ' . $color_class;
		if ( '' !== $modifier ) {
			$classes .= ' ' . $modifier;
		}
		return sprintf(
			'<span class="%1$s">%2$s%3$s</span>',
			esc_attr( $classes ),
			freshfolio_icon( 'fa-solid fa-circle', [ 'class' => 'pill-dot' ] ),
			esc_html( $label )
		);
	}
endif;

if ( ! function_exists( 'freshfolio_render_card_meta_pill' ) ) :
	/**
	 * Add the small badge above the title on a work-grid card.
	 */
	function freshfolio_render_card_meta_pill( $post_id ) {
		$status = freshfolio_get_project_meta( $post_id, 'status' );
		$pill   = freshfolio_get_status_pill( $status );

		if ( '' !== $pill['class'] ) {
			echo freshfolio_render_pill( $pill['class'], $pill['label'], 'card-pill' );
			return;
		}

		$term = freshfolio_get_primary_category( $post_id );
		if ( null === $term ) {
			return;
		}

		echo freshfolio_render_pill( freshfolio_get_pill_class_for_term( $term ), $term->name, 'card-pill' );
	}
endif;

if ( ! function_exists( 'freshfolio_render_tag_row' ) ) :
	/**
	 * Add the small pill tag row used on work cards.
	 */
	function freshfolio_render_tag_row( $post_id, $blue_max = FRESHFOLIO_TAG_ROW_BLUE_MAX ) {
		$tags = get_the_tags( (int) $post_id );
		if ( empty( $tags ) ) {
			return;
		}

		echo '<div class="tag-row">';
		foreach ( $tags as $i => $tag ) {
			$class = $i < (int) $blue_max ? 'pill-blue' : 'pill-gray';
			echo freshfolio_anchor(
				get_tag_link( $tag->term_id ),
				esc_html( $tag->name ),
				'pill ' . $class
			);
		}
		echo '</div>';
	}
endif;

if ( ! function_exists( 'freshfolio_render_view_link' ) ) :
	/**
	 * Add the "View project" ghost link below cards.
	 */
	function freshfolio_render_view_link() {
		echo freshfolio_anchor(
			get_permalink(),
			esc_html__( 'View project', FRESHFOLIO_TEXTDOMAIN ) . ' ' . freshfolio_icon( 'fa-solid fa-arrow-right' ),
			'btn-ghost'
		);
	}
endif;

if ( ! function_exists( 'freshfolio_render_post_meta_row' ) ) :
	/**
	 * Add the inline meta row used on single posts.
	 */
	function freshfolio_render_post_meta_row( $post_id = null ) {
		$post_id = $post_id ? (int) $post_id : get_the_ID();
		if ( ! $post_id ) {
			return;
		}

		$cats = get_the_category( $post_id );
		$tags = get_the_tags( $post_id );

		echo '<div class="post-meta-row">';

		printf(
			'<span class="post-meta-item">%1$s<time datetime="%2$s">%3$s</time></span>',
			freshfolio_icon( 'fa-regular fa-calendar' ),
			esc_attr( get_the_date( 'c', $post_id ) ),
			esc_html( get_the_date( '', $post_id ) )
		);

		if ( ! empty( $cats ) ) {
			$links = [];
			foreach ( $cats as $cat ) {
				$links[] = freshfolio_anchor( get_category_link( $cat->term_id ), esc_html( $cat->name ) );
			}
			printf(
				'<span class="post-meta-item">%1$s%2$s</span>',
				freshfolio_icon( 'fa-solid fa-folder' ),
				implode( ', ', $links )
			);
		}

		if ( ! empty( $tags ) ) {
			$links = [];
			foreach ( $tags as $tag ) {
				$links[] = freshfolio_anchor( get_tag_link( $tag->term_id ), esc_html( $tag->name ) );
			}
			printf(
				'<span class="post-meta-item">%1$s%2$s</span>',
				freshfolio_icon( 'fa-solid fa-tag' ),
				implode( ', ', $links )
			);
		}

		echo '</div>';
	}
endif;
