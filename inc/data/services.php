<?php
/**
 * Default service-card and process-step content for the Services page.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Maximum supported service-card count.
 */
const FRESHFOLIO_SERVICES_CARD_MAX = 6;

/**
 * Maximum supported process-step count.
 */
const FRESHFOLIO_SERVICES_STEP_MAX = 6;

/**
 * Resolved service-card count, clamped to the supported range.
 */
function freshfolio_services_card_count() {
	$opts  = freshfolio_get_options_array();
	$count = isset( $opts['services_card_count'] ) ? (int) $opts['services_card_count'] : 3;
	return max( 1, min( FRESHFOLIO_SERVICES_CARD_MAX, $count ) );
}

/**
 * Resolved process-step count, clamped to the supported range.
 */
function freshfolio_services_step_count() {
	$opts  = freshfolio_get_options_array();
	$count = isset( $opts['services_step_count'] ) ? (int) $opts['services_step_count'] : 4;
	return max( 1, min( FRESHFOLIO_SERVICES_STEP_MAX, $count ) );
}

/**
 * Seed values for every service-card slot.
 */
function freshfolio_default_service_cards() {
	$seed = [
		1 => [
			'icon'        => 'fa-brands fa-js',
			'pill'        => __( 'JavaScript Applications', FRESHFOLIO_TEXTDOMAIN ),
			'tone'        => 'blue',
			'title'       => __( 'JavaScript Applications', FRESHFOLIO_TEXTDOMAIN ),
			'intro'       => __( 'Interactive front-end interfaces and full-stack Node.js builds.', FRESHFOLIO_TEXTDOMAIN ),
			'bullets'     => "Custom UI components\nSPA and SSR builds\nREST & GraphQL integration\nVanilla JS and React\nPerformance optimisation",
			'cta_label'   => __( 'Get a quote ->', FRESHFOLIO_TEXTDOMAIN ),
			'cta_url'     => '',
		],
		2 => [
			'icon'        => 'fa-brands fa-php',
			'pill'        => __( 'PHP & Backend Systems', FRESHFOLIO_TEXTDOMAIN ),
			'tone'        => 'purple',
			'title'       => __( 'PHP & Backend Systems', FRESHFOLIO_TEXTDOMAIN ),
			'intro'       => __( 'Robust server-side logic, API design, and database architecture.', FRESHFOLIO_TEXTDOMAIN ),
			'bullets'     => "REST API development\nDatabase schema design\nAuthentication systems\nThird-party integrations\nServer-side rendering",
			'cta_label'   => __( 'Get a quote ->', FRESHFOLIO_TEXTDOMAIN ),
			'cta_url'     => '',
		],
		3 => [
			'icon'        => 'fa-brands fa-wordpress',
			'pill'        => __( 'WordPress Builds', FRESHFOLIO_TEXTDOMAIN ),
			'tone'        => 'green',
			'title'       => __( 'WordPress Builds', FRESHFOLIO_TEXTDOMAIN ),
			'intro'       => __( 'Custom themes and plugins built without page builders or bloat.', FRESHFOLIO_TEXTDOMAIN ),
			'bullets'     => "Custom theme development\nPlugin development\nWooCommerce builds\nHeadless WordPress\nPerformance and SEO",
			'cta_label'   => __( 'Get a quote ->', FRESHFOLIO_TEXTDOMAIN ),
			'cta_url'     => '',
		],
	];

	$out = [];
	for ( $n = 1; $n <= FRESHFOLIO_SERVICES_CARD_MAX; $n++ ) {
		if ( isset( $seed[ $n ] ) ) {
			$out[ $n ] = $seed[ $n ];
			continue;
		}
		$out[ $n ] = [
			'icon'        => 'fa-solid fa-circle-nodes',
			'pill'        => sprintf( /* translators: %d: card number */ __( 'Service %d', FRESHFOLIO_TEXTDOMAIN ), $n ),
			'tone'        => 'blue',
			'title'       => sprintf( /* translators: %d: card number */ __( 'Service %d', FRESHFOLIO_TEXTDOMAIN ), $n ),
			'intro'       => '',
			'bullets'     => '',
			'cta_label'   => __( 'Get a quote ->', FRESHFOLIO_TEXTDOMAIN ),
			'cta_url'     => '',
		];
	}
	return $out;
}

/**
 * Seed values for every process-step slot.
 */
function freshfolio_default_service_steps() {
	$seed = [
		1 => [
			'title' => __( 'Scoping', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'We discuss the project in detail - goals, constraints, budget, and timeline. No surprises.', FRESHFOLIO_TEXTDOMAIN ),
		],
		2 => [
			'title' => __( 'Proposal', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'I send a clear written proposal with scope, milestones, and cost. You review, ask questions, adjust.', FRESHFOLIO_TEXTDOMAIN ),
		],
		3 => [
			'title' => __( 'Build', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'Iterative delivery with regular check-ins. You see progress early and often.', FRESHFOLIO_TEXTDOMAIN ),
		],
		4 => [
			'title' => __( 'Handoff', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'Clean code, documentation, and a smooth transition to your team or hosting environment.', FRESHFOLIO_TEXTDOMAIN ),
		],
	];

	$out = [];
	for ( $n = 1; $n <= FRESHFOLIO_SERVICES_STEP_MAX; $n++ ) {
		if ( isset( $seed[ $n ] ) ) {
			$out[ $n ] = $seed[ $n ];
			continue;
		}
		$out[ $n ] = [
			'title' => sprintf( /* translators: %d: step number */ __( 'Step %d', FRESHFOLIO_TEXTDOMAIN ), $n ),
			'body'  => '',
		];
	}
	return $out;
}

/**
 * Allow-list of color tones for service cards.
 */
function freshfolio_service_card_tones() {
	return [
		'blue'   => __( 'Blue', FRESHFOLIO_TEXTDOMAIN ),
		'purple' => __( 'Purple', FRESHFOLIO_TEXTDOMAIN ),
		'green'  => __( 'Green', FRESHFOLIO_TEXTDOMAIN ),
		'orange' => __( 'Orange', FRESHFOLIO_TEXTDOMAIN ),
		'red'    => __( 'Red', FRESHFOLIO_TEXTDOMAIN ),
	];
}
