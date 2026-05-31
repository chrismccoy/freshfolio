<?php
/**
 * Default skill-card content for the Home Skills section.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolved skill-card count, clamped to the supported range.
 */
function freshfolio_skills_card_count() {
	$opts  = freshfolio_get_options_array();
	$count = isset( $opts['skills_card_count'] ) ? (int) $opts['skills_card_count'] : 4;
	return max( 1, min( 12, $count ) );
}

/**
 * Default skill-card content
 */
function freshfolio_default_skill_cards() {
	$seed = [
		1 => [
			'icon'  => 'fa-solid fa-code',
			'title' => __( 'Frontend Engineering', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'Component-driven interfaces, accessibility, and performance. Modern frameworks and design systems shipped to production.', FRESHFOLIO_TEXTDOMAIN ),
			'list'  => "Framework of choice\nAccessibility & semantics\nDesign system integration\nPerformance budgets",
		],
		2 => [
			'icon'  => 'fa-solid fa-server',
			'title' => __( 'Backend & APIs', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'Service architecture, API design, and reliable integrations. Language-agnostic patterns for maintainable backends.', FRESHFOLIO_TEXTDOMAIN ),
			'list'  => "REST & GraphQL\nAuthentication & authorization\nQueues & background jobs\nThird-party integrations",
		],
		3 => [
			'icon'  => 'fa-solid fa-database',
			'title' => __( 'Data & Storage', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'Modeling data for the long haul. Relational and document stores chosen on fit, with caching where it earns its keep.', FRESHFOLIO_TEXTDOMAIN ),
			'list'  => "Schema design\nMigrations & versioning\nCaching strategies\nBackups & recovery",
		],
		4 => [
			'icon'  => 'fa-solid fa-screwdriver-wrench',
			'title' => __( 'Tooling & DevOps', FRESHFOLIO_TEXTDOMAIN ),
			'body'  => __( 'Reproducible environments and automation. Faster feedback loops, safer deploys, and less manual toil.', FRESHFOLIO_TEXTDOMAIN ),
			'list'  => "Containers & orchestration\nCI/CD pipelines\nObservability & logging\nInfrastructure as code",
		],
	];

	$count = freshfolio_skills_card_count();
	$cards = [];
	for ( $n = 1; $n <= $count; $n++ ) {
		$cards[ $n ] = isset( $seed[ $n ] ) ? $seed[ $n ] : [
			'icon'  => 'fa-solid fa-circle',
			/* translators: %d: card number */
			'title' => sprintf( __( 'Card %d', FRESHFOLIO_TEXTDOMAIN ), $n ),
			'body'  => '',
			'list'  => '',
		];
	}
	return $cards;
}
