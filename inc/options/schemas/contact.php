<?php
/**
 * Theme Options Contact page section.
 */

defined( 'ABSPATH' ) || exit;

return [
	'label'  => __( 'Contact Page', FRESHFOLIO_TEXTDOMAIN ),
	'icon'   => 'dashicons-email-alt',
	'fields' => [
		'contact_form_style'       => [
			'label'   => __( 'Contact form style', FRESHFOLIO_TEXTDOMAIN ),
			'type'    => 'select',
			'default' => 'classic',
			'choices' => [
				'classic' => __( 'Classic single-card form', FRESHFOLIO_TEXTDOMAIN ),
				'wizard'  => __( 'Multi-step quote wizard', FRESHFOLIO_TEXTDOMAIN ),
			],
			'description' => __( 'Switches the Contact page template between the classic form and the guided quote wizard. Affects every page using the Contact template.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_layout'           => [
			'label'   => __( 'Classic form - page layout', FRESHFOLIO_TEXTDOMAIN ),
			'type'    => 'select',
			'default' => 'sidebar',
			'choices' => [
				'sidebar' => __( 'Form + info sidebar', FRESHFOLIO_TEXTDOMAIN ),
				'full'    => __( 'Full-width form only', FRESHFOLIO_TEXTDOMAIN ),
			],
			'description' => __( 'Sidebar shows email / calendar / timezone / social cards beside the classic form.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_email'            => [ 'label' => __( 'Contact email', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'email', 'default' => '', 'description' => __( 'Form submissions go here. Falls back to admin email.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_calendar_url'     => [ 'label' => __( 'Booking calendar URL', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'url', 'default' => '' ],
		'contact_timezone'         => [ 'label' => __( 'Timezone line', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '', 'description' => __( 'Free-form line shown on the contact page. Example: "Based in EU (UTC+1). Working hours 9:00-18:00."', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_availability'     => [ 'label' => __( 'Availability badge text', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Available for new projects', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_email_label'      => [ 'label' => __( 'Email card title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Email', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_calendar_label'   => [ 'label' => __( 'Calendar card title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Schedule a call', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_calendar_body'    => [ 'label' => __( 'Calendar card body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Book a time that works for you.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_calendar_cta'     => [ 'label' => __( 'Calendar CTA label', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Book a slot', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_tz_label'         => [ 'label' => __( 'Timezone card title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Timezone & hours', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_elsewhere_label'  => [ 'label' => __( 'Social card title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Elsewhere', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_elsewhere_body'   => [ 'label' => __( 'Social card body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Connect on other platforms.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_form_placeholder' => [ 'label' => __( 'Message field placeholder', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'textarea', 'default' => __( "A few sentences about the project, goals, and timeline.", FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_placeholder_name'    => [ 'label' => __( 'Name field placeholder', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => 'Jane Doe' ],
		'contact_placeholder_email'   => [ 'label' => __( 'Email field placeholder', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => 'you@company.com' ],
		'contact_placeholder_company' => [ 'label' => __( 'Company field placeholder', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => 'Acme Co.' ],
		'contact_project_types'    => [ 'label' => __( 'Project type options', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'textarea', 'default' => "new-build|New build\nrescue|Rescue / handover\naudit|Code audit\nongoing|Ongoing support\nother|Other", 'description' => __( 'One option per line. Format: slug|label. Leave blank to hide the field.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_budgets'          => [ 'label' => __( 'Budget options', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'textarea', 'default' => '', 'description' => __( 'One option per line. Format: slug|label. Set your own tiers and currency (e.g. "small|< $5k", "medium|$5k-15k"). Leave blank to hide the budget field.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_form_eyebrow'     => [ 'label' => __( 'Form section eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Project brief', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_form_heading'     => [ 'label' => __( 'Form heading', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Tell me about the project.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_status_sent'      => [ 'label' => __( 'Message-sent confirmation', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Message sent. A reply will follow shortly.', FRESHFOLIO_TEXTDOMAIN ) ],

		// Wizard hero (eyebrow / split headline / lead + trust-bar cards).
		'contact_wizard_hero_eyebrow'      => [ 'label' => __( 'Wizard hero - eyebrow text', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Request a Quote', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_hero_eyebrow_icon' => [ 'label' => __( 'Wizard hero - eyebrow icon', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => 'fa-solid fa-paper-plane', 'description' => __( 'Font Awesome class. Leave blank to hide the icon.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_hero_title_pre'    => [ 'label' => __( 'Wizard hero - headline (before accent)', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( "Let's build something", FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_hero_title_accent' => [ 'label' => __( 'Wizard hero - headline (accent word)', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'great', FRESHFOLIO_TEXTDOMAIN ), 'description' => __( 'Highlighted in accent color. Leave blank to skip the accent span.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_hero_title_post'   => [ 'label' => __( 'Wizard hero - headline (after accent)', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'together.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_hero_lead'         => [ 'label' => __( 'Wizard hero - lead paragraph', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'textarea', 'default' => __( "Tell me about your project and I'll get back to you within 24 hours with a detailed proposal and timeline.", FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_trust_enabled'     => [ 'label' => __( 'Show trust-bar cards under the wizard hero', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'checkbox', 'default' => '1' ],
		'contact_wizard_trust_cards'       => [
			'label'       => __( 'Wizard hero - trust-bar cards', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'textarea',
			'default'     => "fa-solid fa-clock|blue|24h Response|Guaranteed reply time\nfa-solid fa-shield-halved|green|NDA Ready|Your idea stays safe\nfa-solid fa-handshake|purple|No Obligation|Free project estimate\nfa-solid fa-bolt|orange|Fast Turnaround|Agile & milestone-driven",
			'description' => __( 'One card per line. Format: icon|tone|title|body. Tones: blue, green, purple, red, orange, yellow, gray. Leave blank to hide the trust bar entirely.', FRESHFOLIO_TEXTDOMAIN ),
		],

		// Wizard layout + sidebar (used when `contact_form_style` resolves to "wizard").
		'contact_wizard_layout' => [
			'label'   => __( 'Wizard page layout', FRESHFOLIO_TEXTDOMAIN ),
			'type'    => 'select',
			'default' => 'sidebar',
			'choices' => [
				'sidebar' => __( 'Wizard + info sidebar', FRESHFOLIO_TEXTDOMAIN ),
				'full'    => __( 'Full-width wizard only', FRESHFOLIO_TEXTDOMAIN ),
			],
			'description' => __( 'Sidebar shows availability / quick-contact / tech-pill cards beside the wizard.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_wizard_avail_title' => [ 'label' => __( 'Wizard sidebar - availability title', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Currently Available', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_avail_body'  => [ 'label' => __( 'Wizard sidebar - availability body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'textarea', 'default' => __( 'Capacity for 1-2 new projects. Book early to secure your spot.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_avail_next'  => [ 'label' => __( 'Wizard sidebar - next-available line', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '' ],
		'contact_wizard_quick_eyebrow' => [ 'label' => __( 'Wizard sidebar - Quick Contact eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Quick Contact', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_quick_body'    => [ 'label' => __( 'Wizard sidebar - Quick Contact body', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Prefer a direct conversation? Reach out through any of these channels.', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_tech_eyebrow'  => [ 'label' => __( 'Wizard sidebar - Tech eyebrow', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => __( 'Tech I Work With', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_tech_pills'    => [
			'label'       => __( 'Wizard sidebar - tech pills', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'textarea',
			'default'     => "blue|React\nblue|Next.js\nblue|TypeScript\nred|PHP\nred|Laravel\ngreen|WordPress\ngreen|WooCommerce\norange|Docker\npurple|Node.js\ngray|MySQL\ngray|Tailwind\nyellow|REST / GraphQL",
			'description' => __( 'One pill per line. Format: tone|label. Tones: blue, purple, green, red, orange, yellow, gray. Tone is optional (defaults to blue). Leave blank to hide the card.', FRESHFOLIO_TEXTDOMAIN ),
		],

		// Wizard form steps - editable choice lists.
		'contact_wizard_services' => [
			'label'       => __( 'Wizard Step 1 - service cards', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'textarea',
			'default'     => "website|Website|blue|fa-solid fa-globe|Marketing sites, landing pages, portfolios\nwebapp|Web App|purple|fa-solid fa-window-restore|SaaS, dashboards, portals, tools\necommerce|E-Commerce|green|fa-solid fa-cart-shopping|WooCommerce, Shopify, custom stores\nwordpress|WordPress|red|fa-brands fa-wordpress|Custom themes, plugins, headless\napi|API / Backend|orange|fa-solid fa-plug|REST, GraphQL, integrations\nother|Other|yellow|fa-solid fa-ellipsis|Consulting, audits, maintenance",
			'description' => __( 'One card per line. Format: slug|label|tone|icon|blurb. Tones: blue, purple, green, red, orange, yellow. Icon = Font Awesome class.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_wizard_tech_options' => [
			'label'       => __( 'Wizard Step 2 - tech preference choices', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'textarea',
			'default'     => "react|React / Next.js\nwp-classic|WordPress (Classic)\nwp-headless|WordPress (Headless)\nlaravel|Laravel / PHP\nnode|Node.js / Express\nrecommend|Not sure - recommend something",
			'description' => __( 'One option per line. Format: slug|label. Leave blank to hide the select.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_wizard_timelines' => [
			'label'       => __( 'Wizard Step 2 - timeline pills', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'textarea',
			'default'     => "asap|ASAP\n1-2months|1-2 months\n3-6months|3-6 months\nflexible|Flexible",
			'description' => __( 'One pill per line. Format: slug|label.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_wizard_timeline_default' => [
			'label'       => __( 'Wizard Step 2 - default-selected timeline slug', FRESHFOLIO_TEXTDOMAIN ),
			'type'        => 'text',
			'default'     => '1-2months',
			'description' => __( 'Must match one slug from the timeline pills above. Leave blank for no default selection.', FRESHFOLIO_TEXTDOMAIN ),
		],
		'contact_wizard_budget_min'     => [ 'label' => __( 'Wizard budget slider - min', FRESHFOLIO_TEXTDOMAIN ),     'type' => 'number', 'default' => 1000 ],
		'contact_wizard_budget_max'     => [ 'label' => __( 'Wizard budget slider - max', FRESHFOLIO_TEXTDOMAIN ),     'type' => 'number', 'default' => 50000, 'description' => __( 'Values at or above this render as "max+" (e.g. $50,000+).', FRESHFOLIO_TEXTDOMAIN ) ],
		'contact_wizard_budget_step'    => [ 'label' => __( 'Wizard budget slider - step', FRESHFOLIO_TEXTDOMAIN ),    'type' => 'number', 'default' => 1000 ],
		'contact_wizard_budget_default' => [ 'label' => __( 'Wizard budget slider - default', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'number', 'default' => 10000 ],
		'contact_wizard_budget_prefix'  => [ 'label' => __( 'Wizard budget slider - currency prefix', FRESHFOLIO_TEXTDOMAIN ), 'type' => 'text', 'default' => '$' ],
	],
];
