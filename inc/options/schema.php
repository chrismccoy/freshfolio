<?php
/**
 * Theme Options field schema loader.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tab-display order for the options page.
 */
function freshfolio_options_schema_section_slugs() {
	return [
		'hero',
		'skills',
		'work',
		'cta',
		'single',
		'projects',
		'stats',
		'services',
		'contact',
		'archive_filters',
		'faq',
		'statuses',
		'errors',
		'empty_states',
		'archive_pages',
		'search',
		'header',
		'social',
		'footer',
	];
}

/**
 * Build the complete options schema.
 */
function freshfolio_options_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	$schema = [];
	foreach ( freshfolio_options_schema_section_slugs() as $slug ) {
		$path = FRESHFOLIO_DIR . '/inc/options/schemas/' . $slug . '.php';
		if ( ! is_readable( $path ) ) {
			continue;
		}
		$schema[ $slug ] = require $path;
	}

	return $schema;
}

/**
 * Build a schema field set by mapping over a source iterable.
 */
function freshfolio_build_repeating_fields( iterable $source, callable $builder ) {
	$fields = [];
	foreach ( $source as $key => $item ) {
		$fields = array_merge( $fields, $builder( $key, $item ) );
	}
	return $fields;
}

/**
 * Build the per-card field set for the Home Skills section.
 */
function freshfolio_options_skill_fields() {
	return freshfolio_build_repeating_fields(
		freshfolio_default_skill_cards(),
		static function ( $n, $data ) {
			return [
				"skill_{$n}_icon"  => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Card %d - icon', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'text', 'default' => $data['icon'], 'description' => __( 'Font Awesome class.', FRESHFOLIO_TEXTDOMAIN ) ],
				"skill_{$n}_title" => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Card %d - title', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'text', 'default' => $data['title'] ],
				"skill_{$n}_body"  => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Card %d - body', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'html', 'default' => $data['body'] ],
				"skill_{$n}_list"  => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Card %d - bullets (one per line)', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'textarea', 'default' => $data['list'] ],
			];
		}
	);
}

/**
 * Build the per-pair field set for the Contact FAQ section.
 */
function freshfolio_options_faq_fields() {
	return freshfolio_build_repeating_fields(
		freshfolio_default_faq_pairs(),
		static function ( $n, $pair ) {
			return [
				"faq_q{$n}" => [ 'label' => sprintf( /* translators: %d: pair number */ __( 'Question %d', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'text', 'default' => $pair['q'] ],
				"faq_a{$n}" => [ 'label' => sprintf( /* translators: %d: pair number */ __( 'Answer %d', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'textarea', 'default' => $pair['a'] ],
			];
		}
	);
}

/**
 * Build the per-stack field set for the Stats page section.
 */
function freshfolio_options_stats_stack_fields() {
	return freshfolio_build_repeating_fields(
		freshfolio_stats_stacks(),
		static function ( $slug, $meta ) {
			$name = $meta['default_label'];
			return [
				"stat_{$slug}_label" => [
					'label'   => sprintf( /* translators: %s: stack name */ __( '%s - card title', FRESHFOLIO_TEXTDOMAIN ), $name ),
					'type'    => 'text',
					'default' => $name,
				],
				"stat_{$slug}_icon" => [
					'label'       => sprintf( /* translators: %s: stack name */ __( '%s - Font Awesome icon class', FRESHFOLIO_TEXTDOMAIN ), $name ),
					'type'        => 'text',
					'default'     => $meta['icon'],
					'description' => __( 'Example: "fa-solid fa-code", "fa-brands fa-python".', FRESHFOLIO_TEXTDOMAIN ),
				],
				"stat_{$slug}_count" => [
					'label'   => sprintf( /* translators: %s: stack name */ __( '%s - project count', FRESHFOLIO_TEXTDOMAIN ), $name ),
					'type'    => 'number',
					'default' => (int) $meta['default_count'],
					'min'     => 0,
					'max'     => 9999,
				],
				"stat_{$slug}_subtitle" => [
					'label'   => sprintf( /* translators: %s: stack name */ __( '%s - subtitle', FRESHFOLIO_TEXTDOMAIN ), $name ),
					'type'    => 'text',
					'default' => $meta['default_subtitle'],
				],
			];
		}
	);
}

/**
 * Build the meta-card field set for the Stats page section.
 */
function freshfolio_options_stats_meta_fields() {
	$tone_choices = [
		'blue'   => __( 'Blue', FRESHFOLIO_TEXTDOMAIN ),
		'green'  => __( 'Green', FRESHFOLIO_TEXTDOMAIN ),
		'orange' => __( 'Orange', FRESHFOLIO_TEXTDOMAIN ),
		'pink'   => __( 'Pink', FRESHFOLIO_TEXTDOMAIN ),
		'purple' => __( 'Purple', FRESHFOLIO_TEXTDOMAIN ),
	];

	$seed = [
		1 => [ 'num' => __( 'N yrs', FRESHFOLIO_TEXTDOMAIN ), 'label' => __( 'Years in the industry', FRESHFOLIO_TEXTDOMAIN ), 'icon' => 'fa-solid fa-bolt',  'tone' => 'green' ],
		2 => [ 'num' => __( '100%', FRESHFOLIO_TEXTDOMAIN ),    'label' => __( 'Client satisfaction', FRESHFOLIO_TEXTDOMAIN ),     'icon' => 'fa-solid fa-heart', 'tone' => 'orange' ],
	];

	$count = freshfolio_stats_meta_count();
	$range = range( 1, max( 1, $count ) );
	if ( 0 === $count ) {
		return [];
	}

	return freshfolio_build_repeating_fields(
		array_combine( $range, $range ),
		static function ( $n ) use ( $seed, $tone_choices ) {
			$d = isset( $seed[ $n ] ) ? $seed[ $n ] : [
				'num'   => sprintf( __( '#%d', FRESHFOLIO_TEXTDOMAIN ), $n ),
				'label' => sprintf( __( 'Meta card %d', FRESHFOLIO_TEXTDOMAIN ), $n ),
				'icon'  => 'fa-solid fa-circle',
				'tone'  => 'blue',
			];

			return [
				"stats_meta_{$n}_num"   => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Meta card %d - value', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'text', 'default' => $d['num'] ],
				"stats_meta_{$n}_label" => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Meta card %d - label', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'text', 'default' => $d['label'] ],
				"stats_meta_{$n}_icon"  => [ 'label' => sprintf( /* translators: %d: card number */ __( 'Meta card %d - Font Awesome icon class', FRESHFOLIO_TEXTDOMAIN ), $n ), 'type' => 'text', 'default' => $d['icon'] ],
				"stats_meta_{$n}_tone"  => [
					'label'   => sprintf( /* translators: %d: card number */ __( 'Meta card %d - color tone', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'select',
					'default' => $d['tone'],
					'choices' => $tone_choices,
				],
			];
		}
	);
}

/**
 * Build the per-card field set for the Services page.
 */
function freshfolio_options_service_card_fields() {
	$tones = freshfolio_service_card_tones();

	return freshfolio_build_repeating_fields(
		freshfolio_default_service_cards(),
		static function ( $n, $data ) use ( $tones ) {
			return [
				"service_{$n}_icon" => [
					'label'       => sprintf( /* translators: %d: card number */ __( 'Card %d - Font Awesome icon class', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'        => 'text',
					'default'     => $data['icon'],
					'description' => __( 'Example: "fa-brands fa-js", "fa-solid fa-server".', FRESHFOLIO_TEXTDOMAIN ),
				],
				"service_{$n}_pill" => [
					'label'   => sprintf( /* translators: %d: card number */ __( 'Card %d - pill label', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'text',
					'default' => $data['pill'],
				],
				"service_{$n}_tone" => [
					'label'   => sprintf( /* translators: %d: card number */ __( 'Card %d - color tone', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'select',
					'default' => $data['tone'],
					'choices' => $tones,
				],
				"service_{$n}_title" => [
					'label'   => sprintf( /* translators: %d: card number */ __( 'Card %d - title', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'text',
					'default' => $data['title'],
				],
				"service_{$n}_intro" => [
					'label'   => sprintf( /* translators: %d: card number */ __( 'Card %d - intro paragraph', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'textarea',
					'default' => $data['intro'],
				],
				"service_{$n}_bullets" => [
					'label'       => sprintf( /* translators: %d: card number */ __( 'Card %d - bullets (one per line)', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'        => 'textarea',
					'default'     => $data['bullets'],
					'description' => __( 'Each non-empty line renders as a check-mark bullet.', FRESHFOLIO_TEXTDOMAIN ),
				],
				"service_{$n}_cta_label" => [
					'label'   => sprintf( /* translators: %d: card number */ __( 'Card %d - CTA label', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'text',
					'default' => $data['cta_label'],
				],
				"service_{$n}_cta_url" => [
					'label'       => sprintf( /* translators: %d: card number */ __( 'Card %d - CTA URL', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'        => 'url',
					'default'     => $data['cta_url'],
					'description' => __( 'Leave empty to fall back to the Contact page URL.', FRESHFOLIO_TEXTDOMAIN ),
				],
			];
		}
	);
}

/**
 * Build the per-step field set for the Services page process section.
 */
function freshfolio_options_service_step_fields() {
	return freshfolio_build_repeating_fields(
		freshfolio_default_service_steps(),
		static function ( $n, $data ) {
			return [
				"services_step_{$n}_title" => [
					'label'   => sprintf( /* translators: %d: step number */ __( 'Step %d - title', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'text',
					'default' => $data['title'],
				],
				"services_step_{$n}_body" => [
					'label'   => sprintf( /* translators: %d: step number */ __( 'Step %d - body', FRESHFOLIO_TEXTDOMAIN ), $n ),
					'type'    => 'textarea',
					'default' => $data['body'],
				],
			];
		}
	);
}

/**
 * Resolve the configured stats meta-card count, clamped to [0, 6].
 */
function freshfolio_stats_meta_count() {
	$opts  = freshfolio_get_options_array();
	$count = isset( $opts['stats_meta_count'] ) ? (int) $opts['stats_meta_count'] : 2;
	return max( 0, min( 6, $count ) );
}

/**
 * Get every option value with schema defaults merged in for unset keys.
 */
function freshfolio_get_options_with_defaults() {
	$saved = freshfolio_get_options_array();

	$values = [];
	foreach ( freshfolio_options_schema() as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			$values[ $key ] = array_key_exists( $key, $saved ) ? $saved[ $key ] : $field['default'];
		}
	}
	return $values;
}
