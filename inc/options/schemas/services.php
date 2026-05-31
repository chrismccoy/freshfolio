<?php
/**
 * Theme Options Services page.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Services', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-businessperson',
	'fields' => array_merge(
		[
			'services_eyebrow' => [
				'label'   => __( 'Hero eyebrow', FRESHFOLIO_TEXTDOMAIN ),
				'type'    => 'text',
				'default' => __( 'Services | What I Build | How I Work', FRESHFOLIO_TEXTDOMAIN ),
			],
			'services_headline' => [
				'label'       => __( 'Hero headline (HTML allowed)', FRESHFOLIO_TEXTDOMAIN ),
				'type'        => 'html',
				'default'     => __( 'What I<br><span class="text-accent">build and ship</span>', FRESHFOLIO_TEXTDOMAIN ),
				'description' => __( 'Use a &lt;br&gt; for line breaks and &lt;span class="text-accent"&gt;...&lt;/span&gt; to colorize part of the headline.', FRESHFOLIO_TEXTDOMAIN ),
			],
			'services_lead' => [
				'label'   => __( 'Hero lead paragraph', FRESHFOLIO_TEXTDOMAIN ),
				'type'    => 'html',
				'default' => __( 'Focused on three disciplines - JavaScript, PHP, and WordPress - with a consistent standard across all of them.', FRESHFOLIO_TEXTDOMAIN ),
			],
			'services_card_count' => [
				'label'       => __( 'Number of service cards', FRESHFOLIO_TEXTDOMAIN ),
				'type'        => 'number',
				'default'     => 3,
				'min'         => 1,
				'max'         => FRESHFOLIO_SERVICES_CARD_MAX,
				'description' => __( 'Saved values for cards beyond this count are kept but not rendered.', FRESHFOLIO_TEXTDOMAIN ),
			],
		],
		freshfolio_options_service_card_fields(),
		[
			'services_process_enabled' => [
				'label'   => __( 'Show process section', FRESHFOLIO_TEXTDOMAIN ),
				'type'    => 'checkbox',
				'default' => '1',
			],
			'services_process_label' => [
				'label'   => __( 'Process section label', FRESHFOLIO_TEXTDOMAIN ),
				'type'    => 'text',
				'default' => __( 'Process', FRESHFOLIO_TEXTDOMAIN ),
			],
			'services_process_title' => [
				'label'   => __( 'Process section title', FRESHFOLIO_TEXTDOMAIN ),
				'type'    => 'text',
				'default' => __( 'How I work', FRESHFOLIO_TEXTDOMAIN ),
			],
			'services_step_count' => [
				'label'       => __( 'Number of process steps', FRESHFOLIO_TEXTDOMAIN ),
				'type'        => 'number',
				'default'     => 4,
				'min'         => 1,
				'max'         => FRESHFOLIO_SERVICES_STEP_MAX,
				'description' => __( 'Saved values for steps beyond this count are kept but not rendered.', FRESHFOLIO_TEXTDOMAIN ),
			],
		],
		freshfolio_options_service_step_fields()
	),
];
