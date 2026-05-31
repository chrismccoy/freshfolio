<?php
/**
 * Stats page stack registry and auto-calculation helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registered stack slugs with their visual identity.
 */
function freshfolio_stats_stacks() {
	return [
		'javascript' => [
			'default_label'    => __( 'Frontend', FRESHFOLIO_TEXTDOMAIN ),
			'default_count'    => 0,
			'default_subtitle' => __( 'Frameworks, UI, design systems', FRESHFOLIO_TEXTDOMAIN ),
			'icon'             => 'fa-solid fa-code',
			'icon_tile_class'  => 'js',
			'bar_class'        => 'bar-js',
			'pill_class'       => 'pill-orange',
			'stat_tag'         => __( 'FE', FRESHFOLIO_TEXTDOMAIN ),
			'group'            => 'frontend',
		],
		'php' => [
			'default_label'    => __( 'Backend', FRESHFOLIO_TEXTDOMAIN ),
			'default_count'    => 0,
			'default_subtitle' => __( 'APIs, services, integrations', FRESHFOLIO_TEXTDOMAIN ),
			'icon'             => 'fa-solid fa-server',
			'icon_tile_class'  => 'php',
			'bar_class'        => 'bar-php',
			'pill_class'       => 'pill-purple',
			'stat_tag'         => __( 'BE', FRESHFOLIO_TEXTDOMAIN ),
			'group'            => 'backend',
		],
		'wordpress' => [
			'default_label'    => __( 'Data', FRESHFOLIO_TEXTDOMAIN ),
			'default_count'    => 0,
			'default_subtitle' => __( 'Databases, storage, modeling', FRESHFOLIO_TEXTDOMAIN ),
			'icon'             => 'fa-solid fa-database',
			'icon_tile_class'  => 'wp',
			'bar_class'        => 'bar-wp',
			'pill_class'       => 'pill-blue',
			'stat_tag'         => __( 'DB', FRESHFOLIO_TEXTDOMAIN ),
			'group'            => 'backend',
		],
		'design' => [
			'default_label'    => __( 'Tooling', FRESHFOLIO_TEXTDOMAIN ),
			'default_count'    => 0,
			'default_subtitle' => __( 'DevOps, CI/CD, infrastructure', FRESHFOLIO_TEXTDOMAIN ),
			'icon'             => 'fa-solid fa-screwdriver-wrench',
			'icon_tile_class'  => 'des',
			'bar_class'        => 'bar-des',
			'pill_class'       => 'pill-pink',
			'stat_tag'         => __( 'OPS', FRESHFOLIO_TEXTDOMAIN ),
			'group'            => 'frontend',
		],
	];
}

/**
 * Build the computed stats used by the Stats page partials.
 */
function freshfolio_get_stats_data() {
	return freshfolio_cache_remember(
		'stats_data',
		'freshfolio_compute_stats_data',
		DAY_IN_SECONDS
	);
}

/**
 * Compute the stats data fresh from Theme Options (cache backend).
 */
function freshfolio_compute_stats_data() {
	$registry = freshfolio_stats_stacks();
	$total    = 0;
	$max      = 0;
	$pct_fe   = 0;
	$pct_be   = 0;
	$most     = '';
	$stacks   = [];

	foreach ( $registry as $slug => $meta ) {
		$label    = (string) freshfolio_get_option( "stat_{$slug}_label", null );
		$subtitle = (string) freshfolio_get_option( "stat_{$slug}_subtitle", null );
		$icon     = (string) freshfolio_get_option( "stat_{$slug}_icon", null );
		$count    = (int) freshfolio_get_option( "stat_{$slug}_count", null );
		if ( $count < 0 ) {
			$count = 0;
		}

		$stacks[ $slug ] = array_merge( $meta, [
			'label'    => $label,
			'subtitle' => $subtitle,
			'icon'     => $icon,
			'count'    => $count,
		] );

		$total += $count;
		if ( $count > $max ) {
			$max  = $count;
			$most = $slug;
		}
	}

	foreach ( $stacks as $slug => &$row ) {
		$row['bar_pct'] = $max > 0 ? round( ( $row['count'] / $max ) * 100 ) : 0;
	}
	unset( $row );

	if ( $total > 0 ) {
		$fe = 0;
		$be = 0;
		foreach ( $stacks as $row ) {
			if ( 'frontend' === $row['group'] ) {
				$fe += $row['count'];
			} else {
				$be += $row['count'];
			}
		}
		$pct_fe = (int) round( ( $fe / $total ) * 100 );
		$pct_be = (int) round( ( $be / $total ) * 100 );
	}

	$distribution = $stacks;
	uasort( $distribution, function ( $a, $b ) {
		return $b['count'] <=> $a['count'];
	} );

	return [
		'stacks'        => $stacks,
		'total'         => $total,
		'max_count'     => $max,
		'pct_frontend'  => $pct_fe,
		'pct_backend'   => $pct_be,
		'most_active'   => $most,
		'discipline_n'  => count( $stacks ),
		'distribution'  => $distribution,
	];
}
