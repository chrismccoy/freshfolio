<?php
/**
 * Theme Options sanitization layer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the options row with the WordPress Settings API.
 */
function freshfolio_register_options_setting() {
	register_setting( FRESHFOLIO_OPTIONS_GROUP, FRESHFOLIO_OPTIONS_KEY, [
		'type'              => 'array',
		'sanitize_callback' => 'freshfolio_sanitize_options',
		'default'           => [],
	] );
}
add_action( 'admin_init', 'freshfolio_register_options_setting' );

/**
 * Sanitize a submitted options array against the schema.
 */
function freshfolio_sanitize_options( $input ) {
	if ( ! is_array( $input ) ) {
		$input = [];
	}

	$existing = freshfolio_get_options_array( true );

	$clean = $existing;

	foreach ( freshfolio_options_schema() as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$clean[ $key ] = freshfolio_sanitize_options_field( wp_unslash( $input[ $key ] ), $field );
		}
	}

	return $clean;
}

/**
 * Sanitize a single field value by its declared type.
 */
function freshfolio_sanitize_options_field( $value, $field ) {
	$type = isset( $field['type'] ) ? $field['type'] : 'text';

	switch ( $type ) {
		case 'html':
			return wp_kses_post( (string) $value );
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'url':
			return freshfolio_sanitize_url_lenient( (string) $value );
		case 'email':
			return freshfolio_sanitize_email_lenient( (string) $value );
		case 'number':
			$n   = (int) $value;
			$min = isset( $field['min'] ) ? (int) $field['min'] : PHP_INT_MIN;
			$max = isset( $field['max'] ) ? (int) $field['max'] : PHP_INT_MAX;
			return max( $min, min( $max, $n ) );
		case 'checkbox':
			return '1' === (string) $value ? '1' : '0';
		case 'select':
			$choices = isset( $field['choices'] ) && is_array( $field['choices'] ) ? $field['choices'] : [];
			$value   = sanitize_key( (string) $value );
			if ( array_key_exists( $value, $choices ) ) {
				return $value;
			}
			return isset( $field['default'] ) ? (string) $field['default'] : '';
		case 'text':
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Sanitize a textarea value allowing the same HTML as a post body.
 */
function freshfolio_sanitize_html_textarea( $value ) {
	return wp_kses_post( (string) $value );
}

/**
 * Sanitize an integer to a closed range with a default fallback.
 */
function freshfolio_sanitize_int_range( $value, $min, $max, $default ) {
	$value = (int) $value;
	if ( $value < $min || $value > $max ) {
		return $default;
	}
	return $value;
}

/**
 * Sanitize a URL, auto-prepending `https://` when no scheme is present.
 */
function freshfolio_sanitize_url_lenient( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( ! preg_match( '#^(https?:|mailto:|tel:|/)#i', $value ) ) {
		$value = 'https://' . ltrim( $value, '/' );
	}
	return esc_url_raw( $value );
}

/**
 * Sanitize an email but keep the raw value when sanitize_email rejects it.
 */
function freshfolio_sanitize_email_lenient( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	$clean = sanitize_email( $value );
	return '' !== $clean ? $clean : sanitize_text_field( $value );
}
