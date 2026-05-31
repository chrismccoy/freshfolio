<?php
/**
 * Icon and anchor helpers.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'freshfolio_icon' ) ) :
	/**
	 * Build an icon `<i>` element as an escaped HTML string.
	 */
	function freshfolio_icon( $name, array $attrs = [] ) {
		$name = trim( (string) $name );
		if ( '' === $name ) {
			return '';
		}

		$extra_class = isset( $attrs['class'] ) ? trim( (string) $attrs['class'] ) : '';
		$classes     = trim( $name . ( '' !== $extra_class ? ' ' . $extra_class : '' ) );

		$defaults = [ 'aria-hidden' => 'true' ];
		$attrs    = array_merge( $defaults, $attrs );
		$attrs['class'] = $classes;

		$out = '<i';
		foreach ( $attrs as $key => $value ) {
			if ( null === $value || false === $value ) {
				continue;
			}
			$out .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
		}
		return $out . '></i>';
	}
endif;

if ( ! function_exists( 'freshfolio_anchor' ) ) :
	/**
	 * Build an `<a>` element as an escaped HTML string.
	 */
	function freshfolio_anchor( $href, $inner, $class = '', array $attrs = [] ) {
		$out = '<a';
		if ( '' !== $class ) {
			$out .= sprintf( ' class="%s"', esc_attr( $class ) );
		}
		$out .= sprintf( ' href="%s"', esc_url( $href ) );
		foreach ( $attrs as $key => $value ) {
			if ( null === $value || false === $value ) {
				continue;
			}
			$out .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
		}
		return $out . '>' . $inner . '</a>';
	}
endif;

if ( ! function_exists( 'freshfolio_render_icon' ) ) :
	/**
	 * Echo wrapper around freshfolio_icon().
	 */
	function freshfolio_render_icon( $name, array $attrs = [] ) {
		echo freshfolio_icon( $name, $attrs );
	}
endif;
