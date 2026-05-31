<?php
/**
 * Default FAQ pair content for the Contact page section.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolved FAQ pair count, clamped to the supported range.
 */
function freshfolio_faq_pair_count() {
	$opts  = freshfolio_get_options_array();
	$count = isset( $opts['faq_count'] ) ? (int) $opts['faq_count'] : 4;
	return max( 1, min( 20, $count ) );
}

/**
 * Default FAQ Q/A pairs
 */
function freshfolio_default_faq_pairs() {
	$seed = [
		1 => [
			'q' => __( 'What kind of projects do you work on?', FRESHFOLIO_TEXTDOMAIN ),
			'a' => __( 'Replace this with a short answer about the kind of projects, problems, or domains you focus on.', FRESHFOLIO_TEXTDOMAIN ),
		],
		2 => [
			'q' => __( 'What does your typical process look like?', FRESHFOLIO_TEXTDOMAIN ),
			'a' => __( 'Replace this with a short answer about how you scope, build, and deliver work.', FRESHFOLIO_TEXTDOMAIN ),
		],
		3 => [
			'q' => __( 'What is the best way to get in touch?', FRESHFOLIO_TEXTDOMAIN ),
			'a' => __( 'Replace this with details about how to reach you, expected response time, and any preferred channel.', FRESHFOLIO_TEXTDOMAIN ),
		],
		4 => [
			'q' => __( 'What is your availability?', FRESHFOLIO_TEXTDOMAIN ),
			'a' => __( 'Replace this with current availability, lead time, or how to find out when the next slot opens up.', FRESHFOLIO_TEXTDOMAIN ),
		],
	];

	$count = freshfolio_faq_pair_count();
	$pairs = [];
	for ( $n = 1; $n <= $count; $n++ ) {
		$pairs[ $n ] = isset( $seed[ $n ] ) ? $seed[ $n ] : [
			/* translators: %d: pair number */
			'q' => sprintf( __( 'Question %d', FRESHFOLIO_TEXTDOMAIN ), $n ),
			'a' => '',
		];
	}
	return $pairs;
}
