<?php
/**
 * Template-section context builders.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve every option needed by template-parts/home/hero.php.
 */
function freshfolio_home_hero_context() {
	return [
		'label'    => (string) freshfolio_get_option( 'hero_section_label', null ),
		'headline' => (string) freshfolio_get_option( 'hero_headline', null ),
		'lead'     => (string) freshfolio_get_option( 'hero_lead', null ),
	];
}

/**
 * Resolve every option needed by template-parts/home/cta.php.
 */
function freshfolio_home_cta_context() {
	if ( ! freshfolio_get_option( 'cta_enabled', null ) ) {
		return null;
	}

	$primary_url   = (string) freshfolio_get_option( 'cta_primary_url', null );
	$secondary_url = (string) freshfolio_get_option( 'cta_secondary_url', null );

	if ( '' === $primary_url ) {
		$contact_email = freshfolio_get_contact_email();
		$primary_url   = '' !== $contact_email ? 'mailto:' . $contact_email : freshfolio_get_contact_url();
	}

	if ( '' === $secondary_url ) {
		$secondary_url = freshfolio_get_projects_url();
	}

	return [
		'headline'        => (string) freshfolio_get_option( 'cta_headline', null ),
		'body'            => (string) freshfolio_get_option( 'cta_body', null ),
		'primary_label'   => (string) freshfolio_get_option( 'cta_primary_label', null ),
		'primary_url'     => $primary_url,
		'secondary_label' => (string) freshfolio_get_option( 'cta_secondary_label', null ),
		'secondary_url'   => $secondary_url,
	];
}

/**
 * Resolve every option needed by template-parts/home/work-grid.php.
 */
function freshfolio_home_work_grid_context() {
	$count = max( 1, min( 12, (int) freshfolio_get_option( 'work_count', null ) ) );
	$posts = freshfolio_get_featured_work_posts( $count );

	if ( empty( $posts ) ) {
		return null;
	}

	return [
		'label'         => (string) freshfolio_get_option( 'work_section_label', null ),
		'title'         => (string) freshfolio_get_option( 'work_section_title', null ),
		'see_all_label' => (string) freshfolio_get_option( 'work_see_all_label', null ),
		'projects_url'  => freshfolio_get_projects_url(),
		'posts'         => $posts,
	];
}

/**
 * Resolve every option needed by template-parts/contact/info-stack.php.
 */
function freshfolio_contact_info_stack_context() {
	return [
		'email'           => (string) freshfolio_get_option( 'contact_email', null ),
		'email_label'     => (string) freshfolio_get_option( 'contact_email_label', null ),
		'calendar_url'    => (string) freshfolio_get_option( 'contact_calendar_url', null ),
		'calendar_label'  => (string) freshfolio_get_option( 'contact_calendar_label', null ),
		'calendar_body'   => (string) freshfolio_get_option( 'contact_calendar_body', null ),
		'calendar_cta'    => (string) freshfolio_get_option( 'contact_calendar_cta', null ),
		'timezone'        => (string) freshfolio_get_option( 'contact_timezone', null ),
		'tz_label'        => (string) freshfolio_get_option( 'contact_tz_label', null ),
		'elsewhere_label' => (string) freshfolio_get_option( 'contact_elsewhere_label', null ),
		'elsewhere_body'  => (string) freshfolio_get_option( 'contact_elsewhere_body', null ),
		'socials'         => freshfolio_get_social_links(),
	];
}

/**
 * Resolve every option needed by template-parts/search-hero.php.
 */
function freshfolio_search_hero_context() {
	return [
		'eyebrow'      => (string) freshfolio_get_option( 'archive_eyebrow_search', null ),
		'body'         => (string) freshfolio_get_option( 'archive_search_hero_body', null ),
		'placeholder'  => (string) freshfolio_get_option( 'search_placeholder', null ),
		'query'        => get_search_query(),
		'total'        => (int) $GLOBALS['wp_query']->found_posts,
	];
}

/**
 * Resolve every option needed by template-parts/content-none.php.
 */
function freshfolio_content_none_context() {
	$is_search = is_search();
	return [
		'is_search'         => $is_search,
		'title'             => $is_search
			? (string) freshfolio_get_option( 'empty_no_results_title', null )
			: (string) freshfolio_get_option( 'empty_nothing_title', null ),
		'hint'              => $is_search
			? (string) freshfolio_get_option( 'empty_search_hint', null )
			: (string) freshfolio_get_option( 'empty_archive_hint', null ),
		'browse_label'      => (string) freshfolio_get_option( 'empty_browse_all_label', null ),
		'projects_url'      => freshfolio_get_projects_url(),
	];
}

/**
 * Resolve every option needed by template-parts/search-palette.php.
 */
function freshfolio_search_palette_context() {
	return [
		'title'       => (string) freshfolio_get_option( 'search_palette_title', null ),
		'placeholder' => (string) freshfolio_get_option( 'search_placeholder', null ),
		'hint'        => (string) freshfolio_get_option( 'search_palette_hint', null ),
	];
}

/**
 * Resolve every option needed by template-parts/contact/faq.php.
 */
function freshfolio_contact_faq_context() {
	$pairs = [];
	foreach ( freshfolio_default_faq_pairs() as $n => $_defaults ) {
		$q = (string) freshfolio_get_option( 'faq_q' . $n, null );
		$a = (string) freshfolio_get_option( 'faq_a' . $n, null );
		if ( '' === $q || '' === $a ) {
			continue;
		}
		$pairs[] = [ 'q' => $q, 'a' => $a ];
	}

	$pairs = apply_filters( 'freshfolio_contact_faq', $pairs );

	if ( empty( $pairs ) || ! is_array( $pairs ) ) {
		return null;
	}

	return [
		'section_label' => (string) freshfolio_get_option( 'faq_section_label', null ),
		'section_title' => (string) freshfolio_get_option( 'faq_section_title', null ),
		'pairs'         => $pairs,
	];
}

/**
 * Resolve every option + post-meta needed by template-parts/single/meta-row.php.
 */
function freshfolio_single_meta_row_context() {
	$post_id = get_the_ID();
	$year    = freshfolio_get_project_meta( $post_id, 'year' );
	$role    = freshfolio_get_project_meta( $post_id, 'role' );
	$type    = freshfolio_get_project_meta( $post_id, 'type' );
	$status  = freshfolio_get_project_meta( $post_id, 'status' );

	if ( '' === $year && '' === $role && '' === $type && '' === $status ) {
		return null;
	}

	return [
		'year'         => $year,
		'role'         => $role,
		'type'         => $type,
		'status_pill'  => freshfolio_get_status_pill( $status ),
		'year_label'   => (string) freshfolio_get_option( 'single_meta_year_label', null ),
		'role_label'   => (string) freshfolio_get_option( 'single_meta_role_label', null ),
		'type_label'   => (string) freshfolio_get_option( 'single_meta_type_label', null ),
		'status_label' => (string) freshfolio_get_option( 'single_meta_status_label', null ),
	];
}

/**
 * Resolve every option needed by template-parts/single/prev-next.php.
 */
function freshfolio_single_prev_next_context() {
	$prev = get_previous_post();
	$next = get_next_post();

	if ( ! $prev && ! $next ) {
		return null;
	}

	return [
		'label' => (string) freshfolio_get_option( 'single_morework_label', null ),
		'title' => (string) freshfolio_get_option( 'single_morework_title', null ),
		'prev'  => $prev ?: null,
		'next'  => $next ?: null,
	];
}

/**
 * Resolve every option needed by template-parts/single/feature-blocks.php.
 */
function freshfolio_single_feature_blocks_context() {
	$blocks = freshfolio_get_feature_blocks( get_the_ID() );

	if ( empty( $blocks ) ) {
		return null;
	}

	return [
		'label'  => (string) freshfolio_get_option( 'single_features_label', null ),
		'title'  => (string) freshfolio_get_option( 'single_features_title', null ),
		'blocks' => $blocks,
	];
}

/**
 * Resolve every option + post-meta needed by template-parts/single/key-features.php.
 */
function freshfolio_single_key_features_context() {
	$cards = freshfolio_get_key_features( get_the_ID() );

	if ( empty( $cards ) ) {
		return null;
	}

	return [
		'label' => (string) freshfolio_get_option( 'single_keyfeatures_label', null ),
		'title' => (string) freshfolio_get_option( 'single_keyfeatures_title', null ),
		'cards' => $cards,
		'count' => count( $cards ),
	];
}

/**
 * Resolve every option + post-meta needed by template-parts/single/project-details.php.
 */
function freshfolio_single_project_details_context() {
	$post_id = get_the_ID();

	$stack    = freshfolio_get_tech_stack( $post_id );
	$role     = freshfolio_get_project_meta( $post_id, 'role' );
	$year     = freshfolio_get_project_meta( $post_id, 'year' );
	$client   = freshfolio_get_project_meta( $post_id, 'client' );
	$status   = freshfolio_get_project_meta( $post_id, 'status' );

	$info_populated = ( '' !== $role || '' !== $year || '' !== $client || '' !== $status );

	if ( empty( $stack ) && ! $info_populated ) {
		return null;
	}

	return [
		'label'             => (string) freshfolio_get_option( 'single_details_label', null ),
		'title'             => (string) freshfolio_get_option( 'single_details_title', null ),
		'techstack_heading' => (string) freshfolio_get_option( 'single_details_techstack_heading', null ),
		'info_heading'      => (string) freshfolio_get_option( 'single_details_info_heading', null ),
		'role_label'        => (string) freshfolio_get_option( 'single_details_role_label', null ),
		'timeline_label'    => (string) freshfolio_get_option( 'single_details_timeline_label', null ),
		'client_label'      => (string) freshfolio_get_option( 'single_details_client_label', null ),
		'status_label'      => (string) freshfolio_get_option( 'single_details_status_label', null ),
		'stack'             => $stack,
		'role'              => $role,
		'year'              => $year,
		'client'            => $client,
		'status_pill'       => freshfolio_get_status_pill( $status ),
		'info_populated'    => $info_populated,
	];
}

/**
 * Resolve every option needed by template-parts/single/screenshots.php.
 */
function freshfolio_single_screenshots_context() {
	$screenshot_ids = freshfolio_get_screenshots( get_the_ID() );

	if ( ! empty( $screenshot_ids ) ) {
		_prime_post_caches( $screenshot_ids, false, true );
	}

	$screenshots = [];
	foreach ( $screenshot_ids as $shot_id ) {
		$shot_id  = (int) $shot_id;
		$full_src = wp_get_attachment_image_url( $shot_id, 'full' );
		if ( ! $full_src ) {
			continue;
		}
		$screenshots[] = [ 'id' => $shot_id, 'full' => $full_src ];
	}

	if ( empty( $screenshots ) ) {
		return null;
	}

	return [
		'label'        => (string) freshfolio_get_option( 'single_screens_label', null ),
		'title'        => (string) freshfolio_get_option( 'single_screens_title', null ),
		'use_lightbox' => '1' === (string) freshfolio_get_option( 'single_screens_lightbox', null ),
		'screenshots'  => $screenshots,
	];
}

/**
 * Resolve every option needed by template-parts/related-posts.php.
 */
function freshfolio_related_posts_context() {
	$count   = (int) freshfolio_get_option( 'single_related_count', null );
	$related = freshfolio_get_related_posts( get_the_ID(), $count );

	if ( empty( $related ) ) {
		return null;
	}

	return [
		'label'     => (string) freshfolio_get_option( 'single_related_label', null ),
		'title'     => (string) freshfolio_get_option( 'single_related_title', null ),
		'cta_label' => (string) freshfolio_get_option( 'single_related_cta_label', null ),
		'posts'     => $related,
	];
}

/**
 * Resolve every option needed by template-parts/archive/hero.php
 */
function freshfolio_archive_hero_context() {
	return [
		'eyebrow' => (string) freshfolio_get_option( 'archive_eyebrow_default', null ),
		'title'   => wp_strip_all_tags( get_the_archive_title() ),
		'desc'    => get_the_archive_description(),
		'total'   => (int) $GLOBALS['wp_query']->found_posts,
	];
}

/**
 * Resolve every option needed by template-parts/archive/hero-category.php.
 */
function freshfolio_archive_hero_category_context() {
	$term = get_queried_object();
	return [
		'eyebrow' => (string) freshfolio_get_option( 'archive_eyebrow_category', null ),
		'name'    => $term instanceof WP_Term ? $term->name : single_cat_title( '', false ),
		'desc'    => $term instanceof WP_Term ? term_description( $term ) : '',
		'total'   => (int) $GLOBALS['wp_query']->found_posts,
	];
}

/**
 * Resolve every option needed by template-parts/archive/hero-tag.php.
 */
function freshfolio_archive_hero_tag_context() {
	$term   = get_queried_object();
	$tag_id = $term instanceof WP_Term ? $term->term_id : 0;

	$related_tags = freshfolio_cache_remember(
		'terms_related_tags_' . $tag_id,
		static function () use ( $tag_id ) {
			$result = get_terms( [
				'taxonomy'   => 'post_tag',
				'exclude'    => [ $tag_id ],
				'number'     => 6,
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
			] );
			return is_wp_error( $result ) ? [] : $result;
		},
		12 * HOUR_IN_SECONDS
	);

	return [
		'eyebrow'            => (string) freshfolio_get_option( 'archive_eyebrow_tag', null ),
		'related_tags_label' => (string) freshfolio_get_option( 'archive_related_tags_label', null ),
		'name'               => $term instanceof WP_Term ? $term->name : single_tag_title( '', false ),
		'desc'               => $term instanceof WP_Term ? term_description( $term ) : '',
		'total'              => (int) $GLOBALS['wp_query']->found_posts,
		'related_tags'       => $related_tags,
	];
}

/**
 * Resolve every option needed by template-parts/archive/projects-filter.php.
 */
function freshfolio_projects_filter_context() {
	$taxonomy = (string) freshfolio_get_option( 'archive_filter_taxonomy', null );
	if ( ! in_array( $taxonomy, [ 'category', 'post_tag' ], true ) ) {
		$taxonomy = 'category';
	}

	/**
	 * Filters how many filter pills an archive renders.
	 */
	$limit = max( 1, (int) apply_filters( 'freshfolio_archive_filter_term_limit', 20, $taxonomy ) );

	$terms = freshfolio_cache_remember(
		'terms_projects_filter_' . sanitize_key( $taxonomy ) . '_' . $limit,
		static function () use ( $taxonomy, $limit ) {
			$result = get_terms( [
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => $limit,
			] );
			return is_wp_error( $result ) ? [] : $result;
		},
		12 * HOUR_IN_SECONDS
	);

	if ( empty( $terms ) ) {
		return null;
	}

	$base_url = get_permalink();
	if ( ! $base_url ) {
		$base_url = home_url( '/' );
	}

	$current_term_id = 0;
	if ( 'category' === $taxonomy && is_category() ) {
		$current_term_id = (int) get_queried_object_id();
	} elseif ( 'post_tag' === $taxonomy && is_tag() ) {
		$current_term_id = (int) get_queried_object_id();
	}

	return [
		'taxonomy'        => $taxonomy,
		'terms'           => $terms,
		'base_url'        => $base_url,
		'current_term_id' => $current_term_id,
	];
}

/**
 * Resolve every option needed by template-parts/stats/hero.php.
 */
function freshfolio_stats_hero_context() {
	return [
		'eyebrow'  => (string) freshfolio_get_option( 'stats_eyebrow', null ),
		'headline' => (string) freshfolio_get_option( 'stats_headline', null ),
		'lead'     => (string) freshfolio_get_option( 'stats_lead', null ),
	];
}

/**
 * Resolve every option + computed dataset needed by template-parts/stats/bento.php.
 */
function freshfolio_stats_bento_context() {
	$data = freshfolio_get_stats_data();

	$meta_cards = [];
	$meta_count = freshfolio_stats_meta_count();
	for ( $i = 1; $i <= $meta_count; $i++ ) {
		$meta_cards[] = [
			'num'   => (string) freshfolio_get_option( "stats_meta_{$i}_num", null ),
			'label' => (string) freshfolio_get_option( "stats_meta_{$i}_label", null ),
			'icon'  => (string) freshfolio_get_option( "stats_meta_{$i}_icon", null ),
			'tone'  => (string) freshfolio_get_option( "stats_meta_{$i}_tone", null ),
		];
	}

	return [
		'data'             => $data,
		'total_eyebrow'    => (string) freshfolio_get_option( 'stats_total_eyebrow', null ),
		'total_sub'        => (string) freshfolio_get_option( 'stats_total_sub', null ),
		'bk_disc_lbl'      => (string) freshfolio_get_option( 'stats_breakdown_disciplines_label', null ),
		'bk_fe_lbl'        => (string) freshfolio_get_option( 'stats_breakdown_frontend_label', null ),
		'bk_be_lbl'        => (string) freshfolio_get_option( 'stats_breakdown_backend_label', null ),
		'distrib_title'    => (string) freshfolio_get_option( 'stats_distrib_title', null ),
		'facts_title'      => (string) freshfolio_get_option( 'stats_facts_title', null ),
		'fact_active_lbl'  => (string) freshfolio_get_option( 'stats_fact_active_label', null ),
		'fact_disc_lbl'    => (string) freshfolio_get_option( 'stats_fact_disciplines_label', null ),
		'fact_total_lbl'   => (string) freshfolio_get_option( 'stats_fact_total_label', null ),
		'fact_be_lbl'      => (string) freshfolio_get_option( 'stats_fact_backend_label', null ),
		'fact_fe_lbl'      => (string) freshfolio_get_option( 'stats_fact_frontend_label', null ),
		'meta_cards'       => $meta_cards,
		'most_active'      => isset( $data['stacks'][ $data['most_active'] ] ) ? $data['stacks'][ $data['most_active'] ] : null,
	];
}

/**
 * Resolve every option needed by template-parts/contact/wizard-hero.php.
 */
function freshfolio_contact_wizard_hero_context() {
	$allowed = [ 'blue', 'green', 'purple', 'red', 'orange', 'yellow', 'gray' ];

	$trust_enabled = '1' === (string) freshfolio_get_option( 'contact_wizard_trust_enabled', null );
	$trust_raw     = (string) freshfolio_get_option( 'contact_wizard_trust_cards', null );
	$trust_cards   = [];
	if ( $trust_enabled && '' !== trim( $trust_raw ) ) {
		foreach ( preg_split( "/\r\n|\r|\n/", $trust_raw ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line, 4 ) );
			$icon  = $parts[0] ?? '';
			$tone  = $parts[1] ?? 'blue';
			$title = $parts[2] ?? '';
			$body  = $parts[3] ?? '';
			if ( '' === $title ) {
				continue;
			}
			$trust_cards[] = [
				'icon'  => $icon,
				'tone'  => in_array( $tone, $allowed, true ) ? $tone : 'blue',
				'title' => $title,
				'body'  => $body,
			];
		}
	}

	$saved = freshfolio_get_options_array();
	$strict = static function ( $key ) use ( $saved ) {
		return array_key_exists( $key, $saved )
			? (string) $saved[ $key ]
			: (string) freshfolio_option_default( $key );
	};

	return [
		'eyebrow'      => (string) freshfolio_get_option( 'contact_wizard_hero_eyebrow', null ),
		'eyebrow_icon' => (string) freshfolio_get_option( 'contact_wizard_hero_eyebrow_icon', null ),
		'title_pre'    => $strict( 'contact_wizard_hero_title_pre' ),
		'title_accent' => $strict( 'contact_wizard_hero_title_accent' ),
		'title_post'   => $strict( 'contact_wizard_hero_title_post' ),
		'lead'         => (string) freshfolio_get_option( 'contact_wizard_hero_lead', null ),
		'trust_cards'  => $trust_cards,
	];
}

/**
 * Resolve every option needed by template-parts/contact/wizard-sidebar.php.
 */
function freshfolio_contact_wizard_sidebar_context() {
	$pills_raw = (string) freshfolio_get_option( 'contact_wizard_tech_pills', null );
	$pills     = [];
	foreach ( preg_split( "/\r\n|\r|\n/", $pills_raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( false !== strpos( $line, '|' ) ) {
			list( $tone, $label ) = array_map( 'trim', explode( '|', $line, 2 ) );
		} else {
			$tone  = 'blue';
			$label = $line;
		}
		if ( '' === $label ) {
			continue;
		}
		$allowed = [ 'blue', 'purple', 'green', 'red', 'orange', 'yellow', 'gray' ];
		$pills[] = [
			'tone'  => in_array( $tone, $allowed, true ) ? $tone : 'blue',
			'label' => $label,
		];
	}

	$avail_title = (string) freshfolio_get_option( 'contact_wizard_avail_title', null );
	$avail_body  = (string) freshfolio_get_option( 'contact_wizard_avail_body', null );
	$avail_next  = (string) freshfolio_get_option( 'contact_wizard_avail_next', null );

	$quick_eyebrow = (string) freshfolio_get_option( 'contact_wizard_quick_eyebrow', null );
	$quick_body    = (string) freshfolio_get_option( 'contact_wizard_quick_body', null );

	$socials = freshfolio_get_social_links();
	$email   = freshfolio_get_contact_email();

	$quick_links = [];
	if ( '' !== $email ) {
		$quick_links[] = [
			'icon'    => 'fa-solid fa-envelope',
			'label'   => __( 'Email', FRESHFOLIO_TEXTDOMAIN ),
			'value'   => $email,
			'href'    => 'mailto:' . $email,
			'is_external' => false,
		];
	}
	foreach ( $socials as $key => $s ) {
		$quick_links[] = [
			'icon'        => $s['icon'],
			'label'       => $s['label'],
			'value'       => $s['url'],
			'href'        => $s['url'],
			'is_external' => true,
		];
	}

	$tech_eyebrow = (string) freshfolio_get_option( 'contact_wizard_tech_eyebrow', null );

	$has_content = '' !== $avail_title || '' !== $avail_body || '' !== $avail_next
		|| ! empty( $quick_links ) || ! empty( $pills );

	if ( ! $has_content ) {
		return null;
	}

	return [
		'avail_title'    => $avail_title,
		'avail_body'     => $avail_body,
		'avail_next'     => $avail_next,
		'quick_eyebrow'  => $quick_eyebrow,
		'quick_body'     => $quick_body,
		'quick_links'    => $quick_links,
		'tech_eyebrow'   => $tech_eyebrow,
		'pills'          => $pills,
	];
}

/**
 * Resolve every option needed by template-parts/contact/form.php and the
 * wizard partial template-parts/contact/form-wizard.php.
 */
function freshfolio_contact_form_context() {
	$allowed_tones = [ 'blue', 'purple', 'green', 'red', 'orange', 'yellow' ];

	$services = [];
	foreach ( preg_split( "/\r\n|\r|\n/", (string) freshfolio_get_option( 'contact_wizard_services', null ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 5 ) );
		$slug  = $parts[0] ?? '';
		$label = $parts[1] ?? '';
		if ( '' === $slug || '' === $label ) {
			continue;
		}
		$tone  = $parts[2] ?? 'blue';
		$icon  = $parts[3] ?? 'fa-solid fa-star';
		$blurb = $parts[4] ?? '';
		$services[ $slug ] = [
			'label' => $label,
			'tone'  => in_array( $tone, $allowed_tones, true ) ? $tone : 'blue',
			'icon'  => $icon,
			'blurb' => $blurb,
		];
	}

	$budget_min     = (int) freshfolio_get_option( 'contact_wizard_budget_min', null );
	$budget_max     = (int) freshfolio_get_option( 'contact_wizard_budget_max', null );
	$budget_step    = (int) freshfolio_get_option( 'contact_wizard_budget_step', null );
	$budget_default = (int) freshfolio_get_option( 'contact_wizard_budget_default', null );
	$budget_prefix  = (string) freshfolio_get_option( 'contact_wizard_budget_prefix', null );

	if ( $budget_min <= 0 )      { $budget_min     = 1000; }
	if ( $budget_max <= 0 )      { $budget_max     = 50000; }
	if ( $budget_step <= 0 )     { $budget_step    = 1000; }
	if ( $budget_default <= 0 )  { $budget_default = (int) ( ( $budget_min + $budget_max ) / 2 ); }
	if ( $budget_max <= $budget_min ) { $budget_max = $budget_min + $budget_step; }
	$budget_default = max( $budget_min, min( $budget_max, $budget_default ) );

	$timelines        = freshfolio_parse_kv_lines( freshfolio_get_option( 'contact_wizard_timelines', null ) );
	$timeline_default = (string) freshfolio_get_option( 'contact_wizard_timeline_default', null );
	if ( '' !== $timeline_default && ! isset( $timelines[ $timeline_default ] ) ) {
		$timeline_default = '';
	}

	return [
		'eyebrow'           => (string) freshfolio_get_option( 'contact_form_eyebrow', null ),
		'heading'           => (string) freshfolio_get_option( 'contact_form_heading', null ),
		'ph_name'           => (string) freshfolio_get_option( 'contact_placeholder_name', null ),
		'ph_email'          => (string) freshfolio_get_option( 'contact_placeholder_email', null ),
		'ph_company'        => (string) freshfolio_get_option( 'contact_placeholder_company', null ),
		'msg_placeholder'   => (string) freshfolio_get_option( 'contact_form_placeholder', null ),
		'project_types'     => freshfolio_parse_kv_lines( freshfolio_get_option( 'contact_project_types', null ) ),
		'budgets'           => freshfolio_parse_kv_lines( freshfolio_get_option( 'contact_budgets', null ) ),
		// Wizard-only.
		'services'          => $services,
		'tech_options'      => freshfolio_parse_kv_lines( freshfolio_get_option( 'contact_wizard_tech_options', null ) ),
		'timelines'         => $timelines,
		'timeline_default'  => $timeline_default,
		'budget_min'        => $budget_min,
		'budget_max'        => $budget_max,
		'budget_step'       => $budget_step,
		'budget_default'    => $budget_default,
		'budget_prefix'     => '' !== $budget_prefix ? $budget_prefix : '$',
	];
}

/**
 * Resolve every option + project-meta needed by template-parts/content-single.php.
 */
function freshfolio_single_project_context() {
	$post_id = get_the_ID();
	return [
		'post_id'        => $post_id,
		'live_url'       => freshfolio_get_project_meta( $post_id, 'live_url' ),
		'github_url'     => freshfolio_get_project_meta( $post_id, 'github_url' ),
		'overview'       => freshfolio_get_project_meta( $post_id, 'overview' ),
		'back_label'     => (string) freshfolio_get_option( 'single_back_label', null ),
		'eyebrow'        => (string) freshfolio_get_option( 'single_eyebrow', null ),
		'live_label'     => (string) freshfolio_get_option( 'single_live_label', null ),
		'github_label'   => (string) freshfolio_get_option( 'single_github_label', null ),
		'overview_label' => (string) freshfolio_get_option( 'single_overview_label', null ),
		'overview_title' => (string) freshfolio_get_option( 'single_overview_title', null ),
		'show_meta_row'  => '1' === (string) freshfolio_get_option( 'single_show_meta_row', null ),
		'projects_url'   => freshfolio_get_projects_url(),
	];
}

/**
 * Resolve every option needed by template-parts/services/hero.php.
 */
function freshfolio_services_hero_context() {
	return [
		'eyebrow'  => (string) freshfolio_get_option( 'services_eyebrow', null ),
		'headline' => (string) freshfolio_get_option( 'services_headline', null ),
		'lead'     => (string) freshfolio_get_option( 'services_lead', null ),
	];
}

/**
 * Resolve every option needed by template-parts/services/cards.php.
 */
function freshfolio_services_cards_context() {
	$count    = freshfolio_services_card_count();
	$tones    = freshfolio_service_card_tones();
	$fallback = freshfolio_get_contact_url();

	$cards = [];
	for ( $i = 1; $i <= $count; $i++ ) {
		$title = (string) freshfolio_get_option( "service_{$i}_title", null );
		$intro = (string) freshfolio_get_option( "service_{$i}_intro", null );

		// Empty slot - skip rather than render an empty card.
		if ( '' === $title && '' === $intro ) {
			continue;
		}

		$tone = sanitize_key( (string) freshfolio_get_option( "service_{$i}_tone", null ) );
		if ( ! array_key_exists( $tone, $tones ) ) {
			$tone = 'blue';
		}

		$cta_url = (string) freshfolio_get_option( "service_{$i}_cta_url", null );

		$cards[] = [
			'icon'      => (string) freshfolio_get_option( "service_{$i}_icon", null ),
			'pill'      => (string) freshfolio_get_option( "service_{$i}_pill", null ),
			'tone'      => $tone,
			'title'     => $title,
			'intro'     => $intro,
			'bullets'   => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) freshfolio_get_option( "service_{$i}_bullets", null ) ) ) ) ),
			'cta_label' => (string) freshfolio_get_option( "service_{$i}_cta_label", null ),
			'cta_url'   => '' !== $cta_url ? $cta_url : $fallback,
		];
	}

	return [ 'cards' => $cards ];
}

/**
 * Resolve every option needed by template-parts/services/process.php.
 */
function freshfolio_services_process_context() {
	if ( '1' !== (string) freshfolio_get_option( 'services_process_enabled', null ) ) {
		return null;
	}

	$count = freshfolio_services_step_count();
	$steps = [];
	for ( $i = 1; $i <= $count; $i++ ) {
		$title = (string) freshfolio_get_option( "services_step_{$i}_title", null );
		$body  = (string) freshfolio_get_option( "services_step_{$i}_body", null );
		if ( '' === $title && '' === $body ) {
			continue;
		}
		$steps[] = [
			'number' => str_pad( (string) $i, 2, '0', STR_PAD_LEFT ),
			'title'  => $title,
			'body'   => $body,
		];
	}

	if ( empty( $steps ) ) {
		return null;
	}

	return [
		'label' => (string) freshfolio_get_option( 'services_process_label', null ),
		'title' => (string) freshfolio_get_option( 'services_process_title', null ),
		'steps' => $steps,
	];
}

/**
 * Resolve every option needed by template-parts/home/skills.php.
 */
function freshfolio_skills_section_context() {
	$defaults = freshfolio_default_skill_cards();
	$count    = count( $defaults );

	$cards = [];
	for ( $i = 1; $i <= $count; $i++ ) {
		$icon  = (string) freshfolio_get_option( "skill_{$i}_icon", null );
		$title = (string) freshfolio_get_option( "skill_{$i}_title", null );
		$body  = (string) freshfolio_get_option( "skill_{$i}_body", null );
		$list  = (string) freshfolio_get_option( "skill_{$i}_list", null );

		if ( '' === $title && '' === $body ) {
			continue;
		}

		$cards[] = [
			'icon'  => $icon,
			'title' => $title,
			'body'  => $body,
			'items' => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $list ) ) ) ),
		];
	}

	return [
		'section_label' => (string) freshfolio_get_option( 'skills_section_label', null ),
		'section_title' => (string) freshfolio_get_option( 'skills_section_title', null ),
		'cards'         => $cards,
	];
}
