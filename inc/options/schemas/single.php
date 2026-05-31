<?php
/**
 * Theme Options Single Post labels & headings section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Single Post - Labels & Headings', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-text-page',
	'fields' => [
		'single_show_meta_row'    => [ 'label' => __( 'Show post meta row (date / categories / tags)', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '1' ],
		'single_meta_year_label'  => [ 'label' => __( 'Meta row - Year label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Year', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_meta_role_label'  => [ 'label' => __( 'Meta row - Role label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Role', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_meta_type_label'  => [ 'label' => __( 'Meta row - Type label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Type', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_meta_status_label'=> [ 'label' => __( 'Meta row - Status label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Status', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_related_cta_label'=> [ 'label' => __( 'Related - "View project" button label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'View project', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_back_label'       => [ 'label' => __( 'Back-to-work button', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Back to projects', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_eyebrow'          => [ 'label' => __( 'Eyebrow label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Project', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_live_label'       => [ 'label' => __( 'View-live button', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'View live demo', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_github_label'     => [ 'label' => __( 'GitHub button', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Source on GitHub', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_overview_label'   => [ 'label' => __( 'Overview eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Overview', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_overview_title'   => [ 'label' => __( 'Overview heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'About this project.', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_screens_label'    => [ 'label' => __( 'Screenshots eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Screens', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_screens_title'    => [ 'label' => __( 'Screenshots heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Selected screens from the build.', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_screens_lightbox' => [ 'label' => __( 'Open screenshots in lightbox (uncheck to open full image in new tab)', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '1' ],
		'single_features_label'   => [ 'label' => __( 'Feature blocks eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Highlights', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_features_title'   => [ 'label' => __( 'Feature blocks heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Feature set', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_keyfeatures_label'        => [ 'label' => __( 'Key Features eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Features', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_keyfeatures_title'        => [ 'label' => __( 'Key Features heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Key Features', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_details_label'            => [ 'label' => __( 'Project Details eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '' ],
		'single_details_title'            => [ 'label' => __( 'Project Details heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '' ],
		'single_details_techstack_heading'=> [ 'label' => __( 'Tech Stack card heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Tech Stack', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_details_info_heading'     => [ 'label' => __( 'Project Info card heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Project Info', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_details_role_label'       => [ 'label' => __( 'Project Info - Role label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Role', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_details_timeline_label'   => [ 'label' => __( 'Project Info - Timeline label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Timeline', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_details_client_label'     => [ 'label' => __( 'Project Info - Client label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Client', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_details_status_label'     => [ 'label' => __( 'Project Info - Status label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Status', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_morework_label'   => [ 'label' => __( 'Prev/next eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'More projects', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_morework_title'   => [ 'label' => __( 'Prev/next heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Other recent projects.', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_related_label'    => [ 'label' => __( 'Related eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Related', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_related_title'    => [ 'label' => __( 'Related heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'You might also like.', FRESHFOLIO_TEXTDOMAIN ) ],
		'single_related_count'    => [ 'label' => __( 'Related - number of posts shown', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'number', 'default' => FRESHFOLIO_RELATED_POSTS_COUNT, 'min' => 1, 'max' => 12, 'description' => __( 'Maximum number of related projects to render on a single project page. Section is hidden when no related posts are found.', FRESHFOLIO_TEXTDOMAIN ) ],
	],
];
