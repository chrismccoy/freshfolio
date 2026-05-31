<?php
/**
 * Theme Options Stats page section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Stats Page', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-chart-bar',
	'fields' => array_merge(
		[
			'stats_eyebrow'  => [ 'label' => __( 'Hero eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Stats', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_headline' => [ 'label' => __( 'Hero headline', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Work by the numbers.', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_lead'     => [ 'label' => __( 'Hero lead', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'A breakdown of every project shipped across stacks - from pixel-perfect designs to production-ready code.', FRESHFOLIO_TEXTDOMAIN ) ],
		],
		freshfolio_options_stats_stack_fields(),
		[
			'stats_total_eyebrow'                => [ 'label' => __( 'Total card - eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Total Projects Shipped', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_total_sub'                    => [ 'label' => __( 'Total card - sub-text', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'html', 'default' => __( 'Project counts across every stack and discipline.', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_breakdown_disciplines_label'  => [ 'label' => __( 'Total card breakdown - disciplines label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Disciplines', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_breakdown_frontend_label'     => [ 'label' => __( 'Total card breakdown - frontend label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Frontend/Design', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_breakdown_backend_label'      => [ 'label' => __( 'Total card breakdown - backend label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Backend', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_distrib_title'                => [ 'label' => __( 'Distribution card - title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Stack Distribution', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_facts_title'                  => [ 'label' => __( 'Quick Facts card - title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Quick Facts', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_fact_active_label'            => [ 'label' => __( 'Quick Facts - most active stack row label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Most active stack', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_fact_disciplines_label'       => [ 'label' => __( 'Quick Facts - disciplines row label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Disciplines', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_fact_total_label'             => [ 'label' => __( 'Quick Facts - total projects row label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Total projects', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_fact_backend_label'           => [ 'label' => __( 'Quick Facts - backend ratio row label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Backend ratio', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_fact_frontend_label'          => [ 'label' => __( 'Quick Facts - frontend ratio row label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Frontend / Design', FRESHFOLIO_TEXTDOMAIN ) ],
			'stats_meta_count'                   => [ 'label' => __( 'Number of meta cards', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'number', 'default' => 2, 'min' => 0, 'max' => 6, 'description' => __( 'Saved values for cards beyond this count are kept but not rendered. Set to 0 to hide meta cards.', FRESHFOLIO_TEXTDOMAIN ) ],
		],
		freshfolio_options_stats_meta_fields()
	),
];
