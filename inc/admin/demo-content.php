<?php
/**
 * Demo content tools apply Theme Options preset + import sample WXR.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Demo Content submenu page and wire its asset enqueue.
 */
function freshfolio_register_demo_content_page() {
	$hook = add_submenu_page(
		FRESHFOLIO_OPTIONS_PAGE,
		__( 'Demo Content', FRESHFOLIO_TEXTDOMAIN ),
		__( 'Demo Content', FRESHFOLIO_TEXTDOMAIN ),
		'manage_options',
		'freshfolio-demo-content',
		'freshfolio_render_demo_content_page'
	);

	add_action( 'admin_enqueue_scripts', function ( $hook_suffix ) use ( $hook ) {
		if ( $hook_suffix === $hook ) {
			freshfolio_enqueue_demo_content_assets();
		}
	} );
}
add_action( 'admin_menu', 'freshfolio_register_demo_content_page', 20 );

/**
 * Enqueue the modal lib, demo-content JS, and the shared options stylesheet.
 */
function freshfolio_enqueue_demo_content_assets() {
	wp_enqueue_style(
		'freshfolio-options-admin',
		FRESHFOLIO_URI . '/assets/admin/css/options.css',
		[],
		freshfolio_asset_version( 'assets/admin/css/options.css' )
	);

	wp_enqueue_script(
		'freshfolio-modal',
		FRESHFOLIO_URI . '/assets/admin/js/modal.js',
		[],
		freshfolio_asset_version( 'assets/admin/js/modal.js' ),
		true
	);

	wp_enqueue_script(
		'freshfolio-demo-content',
		FRESHFOLIO_URI . '/assets/admin/js/demo-content.js',
		[ 'freshfolio-modal' ],
		freshfolio_asset_version( 'assets/admin/js/demo-content.js' ),
		true
	);

	wp_localize_script( 'freshfolio-demo-content', 'freshfolioDemo', [
		'restApplyUrl'  => esc_url_raw( rest_url( 'freshfolio/v1/demo/apply-options' ) ),
		'restImportUrl' => esc_url_raw( rest_url( 'freshfolio/v1/demo/import-content' ) ),
		'nonce'         => wp_create_nonce( 'wp_rest' ),
		'i18n'          => array_merge( freshfolio_admin_i18n_base(), [
			'applyTitle'   => __( 'Apply demo options?', FRESHFOLIO_TEXTDOMAIN ),
			'applyBody'    => __( 'This will overwrite Theme Options with the preset values. Continue?', FRESHFOLIO_TEXTDOMAIN ),
			'applyConfirm' => __( 'Apply options', FRESHFOLIO_TEXTDOMAIN ),
			'importTitle'  => __( 'Import demo content?', FRESHFOLIO_TEXTDOMAIN ),
			'importBody'   => __( 'This will create sample posts, pages, categories, and tags. Re-running creates duplicates. Continue?', FRESHFOLIO_TEXTDOMAIN ),
			'importConfirm'=> __( 'Import content', FRESHFOLIO_TEXTDOMAIN ),
			'applied'      => __( 'Demo options applied.', FRESHFOLIO_TEXTDOMAIN ),
			'imported'     => __( 'Demo content imported.', FRESHFOLIO_TEXTDOMAIN ),
		] ),
	] );
}

/**
 * Register the two demo-content REST endpoints.
 */
function freshfolio_register_demo_rest() {
	$preset_arg = [
		'preset' => [
			'type'              => 'string',
			'required'          => true,
			'sanitize_callback' => 'sanitize_key',
		],
	];

	freshfolio_register_rest_route( '/demo/apply-options', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'freshfolio_rest_apply_demo_options',
		'permission_callback' => function () {
			return current_user_can( 'manage_options' );
		},
		'args'                => $preset_arg,
	] );

	freshfolio_register_rest_route( '/demo/import-content', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'freshfolio_rest_import_demo_content',
		'permission_callback' => function () {
			return current_user_can( 'import' );
		},
		'args'                => $preset_arg,
	] );
}
add_action( 'rest_api_init', 'freshfolio_register_demo_rest' );

/**
 * REST callback: apply a curated Theme Options preset.
 */
function freshfolio_rest_apply_demo_options( WP_REST_Request $request ) {
	$preset  = sanitize_key( (string) $request->get_param( 'preset' ) );
	$presets = freshfolio_demo_presets();

	if ( ! isset( $presets[ $preset ] ) ) {
		return freshfolio_rest_fail( 'freshfolio_unknown_preset', __( 'Unknown demo preset.', FRESHFOLIO_TEXTDOMAIN ), 400 );
	}

	$path = $presets[ $preset ]['options_file'];
	if ( ! is_readable( $path ) ) {
		return freshfolio_rest_fail( 'freshfolio_missing_file', __( 'Demo options file missing or unreadable.', FRESHFOLIO_TEXTDOMAIN ), 500 );
	}

	$payload = json_decode( file_get_contents( $path ), true );
	if ( ! is_array( $payload ) ) {
		return freshfolio_rest_fail( 'freshfolio_invalid_json', __( 'Demo options file contains invalid JSON.', FRESHFOLIO_TEXTDOMAIN ), 500 );
	}

	$clean = [];
	foreach ( freshfolio_options_schema() as $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			if ( array_key_exists( $key, $payload ) ) {
				$clean[ $key ] = freshfolio_sanitize_options_field( $payload[ $key ], $field );
			}
		}
	}

	$existing = freshfolio_get_options_array( true );
	update_option( FRESHFOLIO_OPTIONS_KEY, array_merge( $existing, $clean ), true );

	return freshfolio_rest_ok( [
		'message' => __( 'Demo options applied.', FRESHFOLIO_TEXTDOMAIN ),
		'count'   => count( $clean ),
	] );
}

/**
 * REST callback: parse a preset WXR file and insert content directly.
 */
function freshfolio_rest_import_demo_content( WP_REST_Request $request ) {
	$preset  = sanitize_key( (string) $request->get_param( 'preset' ) );
	$presets = freshfolio_demo_presets();

	if ( ! isset( $presets[ $preset ] ) ) {
		return freshfolio_rest_fail( 'freshfolio_unknown_preset', __( 'Unknown demo preset.', FRESHFOLIO_TEXTDOMAIN ), 400 );
	}

	$path = $presets[ $preset ]['content_file'];
	if ( ! is_readable( $path ) ) {
		return freshfolio_rest_fail( 'freshfolio_missing_file', __( 'Content file missing or unreadable.', FRESHFOLIO_TEXTDOMAIN ), 500 );
	}

	$result = freshfolio_import_wxr( $path );
	if ( is_wp_error( $result ) ) {
		return freshfolio_rest_fail(
			$result->get_error_code(),
			$result->get_error_message(),
			(int) ( $result->get_error_data()['status'] ?? 500 )
		);
	}

	return freshfolio_rest_ok( [
		'message' => sprintf(
			/* translators: 1: posts count, 2: pages count, 3: categories count, 4: tags count */
			__( 'Imported %1$d posts, %2$d pages, %3$d categories, %4$d tags.', FRESHFOLIO_TEXTDOMAIN ),
			$result['posts'],
			$result['pages'],
			$result['categories'],
			$result['tags']
		),
		'counts'  => $result,
	] );
}

/**
 * Parse a WXR file via SimpleXML and insert WP entities directly.
 */
function freshfolio_import_wxr( $path ) {
	libxml_use_internal_errors( true );
	$xml = simplexml_load_file( $path );
	if ( false === $xml ) {
		return new WP_Error( 'freshfolio_invalid_xml', __( 'Could not parse WXR XML.', FRESHFOLIO_TEXTDOMAIN ), [ 'status' => 500 ] );
	}

	$ns_wp      = 'http://wordpress.org/export/1.2/';
	$ns_content = 'http://purl.org/rss/1.0/modules/content/';
	$ns_excerpt = 'http://wordpress.org/export/1.2/excerpt/';

	$counts = [
		'categories' => 0,
		'tags'       => 0,
		'posts'      => 0,
		'pages'      => 0,
		'skipped'    => 0,
	];

	$channel = $xml->channel;

	// Categories first.
	foreach ( $channel->children( $ns_wp )->category as $cat ) {
		$slug = (string) $cat->category_nicename;
		$name = (string) $cat->cat_name;
		$desc = (string) $cat->category_description;
		if ( '' === $slug || term_exists( $slug, 'category' ) ) {
			continue;
		}
		$res = wp_insert_term( $name, 'category', [ 'slug' => $slug, 'description' => $desc ] );
		if ( ! is_wp_error( $res ) ) {
			$counts['categories']++;
		}
	}

	// Tags.
	foreach ( $channel->children( $ns_wp )->tag as $tag ) {
		$slug = (string) $tag->tag_slug;
		$name = (string) $tag->tag_name;
		if ( '' === $slug || term_exists( $slug, 'post_tag' ) ) {
			continue;
		}
		$res = wp_insert_term( $name, 'post_tag', [ 'slug' => $slug ] );
		if ( ! is_wp_error( $res ) ) {
			$counts['tags']++;
		}
	}

	$current_user = get_current_user_id();

	// Pre-resolve every referenced category/tag slug into a slug->term_id map.
	$cat_slugs = [];
	$tag_slugs = [];
	foreach ( $channel->item as $item ) {
		foreach ( $item->category as $term_ref ) {
			$domain = (string) $term_ref['domain'];
			$slug_t = (string) $term_ref['nicename'];
			if ( '' === $slug_t ) {
				continue;
			}
			if ( 'category' === $domain ) {
				$cat_slugs[ $slug_t ] = true;
			} elseif ( 'post_tag' === $domain ) {
				$tag_slugs[ $slug_t ] = true;
			}
		}
	}

	$cat_map = [];
	if ( ! empty( $cat_slugs ) ) {
		$terms = get_terms( [
			'taxonomy'   => 'category',
			'slug'       => array_keys( $cat_slugs ),
			'hide_empty' => false,
		] );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$cat_map[ $t->slug ] = (int) $t->term_id;
			}
		}
	}

	$tag_map = [];
	if ( ! empty( $tag_slugs ) ) {
		$terms = get_terms( [
			'taxonomy'   => 'post_tag',
			'slug'       => array_keys( $tag_slugs ),
			'hide_empty' => false,
		] );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$tag_map[ $t->slug ] = (int) $t->term_id;
			}
		}
	}

	// Suspend term/comment count for the duration of the import.
	wp_defer_term_counting( true );
	wp_defer_comment_counting( true );

	try {
		// Items (posts + pages).
		foreach ( $channel->item as $item ) {
			$wp = $item->children( $ns_wp );

			$post_type = (string) $wp->post_type;
			if ( ! in_array( $post_type, [ 'post', 'page' ], true ) ) {
				continue;
			}

			$slug = (string) $wp->post_name;
			if ( '' === $slug ) {
				continue;
			}

			$existing = get_page_by_path( $slug, OBJECT, $post_type );
			if ( $existing ) {
				$counts['skipped']++;
				continue;
			}

			$title    = (string) $item->title;
			$content  = (string) $item->children( $ns_content )->encoded;
			$excerpt  = (string) $item->children( $ns_excerpt )->encoded;
			$status   = (string) $wp->status;
			$date     = (string) $wp->post_date;
			$date_gmt = (string) $wp->post_date_gmt;

			$post_id = wp_insert_post( [
				'post_title'     => $title,
				'post_name'      => $slug,
				'post_content'   => $content,
				'post_excerpt'   => $excerpt,
				'post_status'    => $status ?: 'publish',
				'post_type'      => $post_type,
				'post_author'    => $current_user,
				'post_date'      => $date ?: current_time( 'mysql' ),
				'post_date_gmt'  => $date_gmt ?: current_time( 'mysql', true ),
				'comment_status' => (string) $wp->comment_status ?: 'closed',
				'ping_status'    => (string) $wp->ping_status ?: 'closed',
			], true );

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}

			// Meta. Reject serialized payloads - prevents PHP object injection if
			// the WXR file is ever replaced by an untrusted contributor.
			foreach ( $wp->postmeta as $meta ) {
				$key   = (string) $meta->meta_key;
				$value = (string) $meta->meta_value;
				if ( '' === $key ) {
					continue;
				}
				if ( is_serialized( $value, true ) ) {
					continue;
				}
				update_post_meta( $post_id, $key, wp_kses_post( $value ) );
			}

			// Term assignments resolved via the pre-built slug->ID maps above.
			$cats = [];
			$tags = [];
			foreach ( $item->category as $term_ref ) {
				$domain = (string) $term_ref['domain'];
				$slug_t = (string) $term_ref['nicename'];
				if ( '' === $slug_t ) {
					continue;
				}
				if ( 'category' === $domain && isset( $cat_map[ $slug_t ] ) ) {
					$cats[] = $cat_map[ $slug_t ];
				} elseif ( 'post_tag' === $domain && isset( $tag_map[ $slug_t ] ) ) {
					$tags[] = $tag_map[ $slug_t ];
				}
			}
			if ( ! empty( $cats ) ) {
				wp_set_post_terms( $post_id, $cats, 'category', false );
			}
			if ( ! empty( $tags ) ) {
				wp_set_post_terms( $post_id, $tags, 'post_tag', false );
			}

			if ( 'page' === $post_type ) {
				$counts['pages']++;
			} else {
				$counts['posts']++;
			}
		}
	} finally {
		// Resume counters and trigger a single batched recount.
		wp_defer_term_counting( false );
		wp_defer_comment_counting( false );
	}

	return $counts;
}

/**
 * Registered demo presets.
 */
function freshfolio_demo_presets() {
	return [
		'senior-fullstack' => [
			'label'        => __( 'Senior Full Stack Engineer', FRESHFOLIO_TEXTDOMAIN ),
			'description'  => __( 'Twelve years of full-stack experience. Realistic stack counts, generic but credible copy, four discipline cards (Frontend / Backend / Data / Tooling).', FRESHFOLIO_TEXTDOMAIN ),
			'options_file' => FRESHFOLIO_DIR . '/demo/freshfolio-senior-fullstack-options.json',
			'content_file' => FRESHFOLIO_DIR . '/demo/freshfolio-senior-fullstack-content.xml',
		],
	];
}

/**
 * Render the Demo Content admin page UI.
 */
function freshfolio_render_demo_content_page() {
	$presets = freshfolio_demo_presets();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Demo Content', FRESHFOLIO_TEXTDOMAIN ); ?></h1>

		<p>
			<?php esc_html_e( 'Apply a complete demo configuration with one click. Each preset fills every Theme Options field with a coherent persona and seeds sample posts, pages, categories, and tags.', FRESHFOLIO_TEXTDOMAIN ); ?>
		</p>

		<?php foreach ( $presets as $slug => $preset ) :
			$content_path = $preset['content_file'];
			$options_path = $preset['options_file'];
			$content_exists = file_exists( $content_path );
			$options_exists = file_exists( $options_path );
			?>
			<div class="card" style="max-width: 720px; padding: 20px; margin-top: 20px;">
				<h2 style="margin-top: 0;"><?php echo esc_html( $preset['label'] ); ?></h2>
				<p><?php echo esc_html( $preset['description'] ); ?></p>

				<h3><?php esc_html_e( 'Step 1 - Apply theme options', FRESHFOLIO_TEXTDOMAIN ); ?></h3>
				<p><?php esc_html_e( 'Writes preset values into every Theme Options field. Your existing settings will be overwritten where the preset has a value.', FRESHFOLIO_TEXTDOMAIN ); ?></p>
				<?php if ( $options_exists ) : ?>
					<p>
						<button type="button" class="button button-primary freshfolio-demo-apply" data-preset="<?php echo esc_attr( $slug ); ?>">
							<?php
							/* translators: %s: preset name */
							printf( esc_html__( 'Apply %s options', FRESHFOLIO_TEXTDOMAIN ), esc_html( $preset['label'] ) );
							?>
						</button>
					</p>
				<?php else : ?>
					<p><em><?php esc_html_e( 'Options file not found at:', FRESHFOLIO_TEXTDOMAIN ); ?> <code><?php echo esc_html( $options_path ); ?></code></em></p>
				<?php endif; ?>

				<h3><?php esc_html_e( 'Step 2 - Import sample content', FRESHFOLIO_TEXTDOMAIN ); ?></h3>
				<p><?php esc_html_e( 'Creates sample projects, pages (Projects, Skills, Stats, Contact), categories, and tags directly - no manual upload needed. Re-running creates duplicates for any new slugs only; existing slugs are skipped.', FRESHFOLIO_TEXTDOMAIN ); ?></p>
				<?php if ( $content_exists ) : ?>
					<p>
						<button type="button" class="button button-primary freshfolio-demo-import" data-preset="<?php echo esc_attr( $slug ); ?>">
							<?php
							/* translators: %s: preset name */
							printf( esc_html__( 'Import %s content', FRESHFOLIO_TEXTDOMAIN ), esc_html( $preset['label'] ) );
							?>
						</button>
					</p>
				<?php else : ?>
					<p><em><?php esc_html_e( 'Content XML file not found at:', FRESHFOLIO_TEXTDOMAIN ); ?> <code><?php echo esc_html( $content_path ); ?></code></em></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<div class="card" style="max-width: 720px; padding: 20px; margin-top: 20px; background: #fff8e1; border-left: 4px solid #f0b849;">
			<h3 style="margin-top: 0;"><?php esc_html_e( 'Heads up', FRESHFOLIO_TEXTDOMAIN ); ?></h3>
			<ul style="margin: 0; padding-left: 18px;">
				<li><?php esc_html_e( 'Applying a preset will overwrite Theme Options. Save a backup of the current options first if you want to roll back.', FRESHFOLIO_TEXTDOMAIN ); ?></li>
				<li><?php esc_html_e( 'Content import is idempotent on slug - existing posts/pages with matching slugs are skipped, not overwritten.', FRESHFOLIO_TEXTDOMAIN ); ?></li>
				<li><?php esc_html_e( 'The XML does not include images. Featured images on demo projects will be empty until you upload your own.', FRESHFOLIO_TEXTDOMAIN ); ?></li>
			</ul>
		</div>
	</div>
	<?php
}
