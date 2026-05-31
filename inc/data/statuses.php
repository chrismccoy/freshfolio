<?php
/**
 * Project status map.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pure status definitions used by the project metabox and the front-end pill.
 */
function freshfolio_project_status_definitions() {
	return [
		''            => [ 'pill' => null,         'option_key' => null ],
		'live'        => [ 'pill' => 'pill-green', 'option_key' => 'status_live_label' ],
		'in-progress' => [ 'pill' => 'pill-blue',  'option_key' => 'status_in_progress_label' ],
		'archived'    => [ 'pill' => 'pill-gray',  'option_key' => 'status_archived_label' ],
		'client'      => [ 'pill' => 'pill-red',   'option_key' => 'status_client_label' ],
	];
}

/**
 * Project-status slug full display metadata.
 */
function freshfolio_project_statuses() {
	$statuses = [];

	foreach ( freshfolio_project_status_definitions() as $slug => $def ) {
		if ( '' === $slug ) {
			$label  = __( 'None', FRESHFOLIO_TEXTDOMAIN );
			$choice = __( '- Select -', FRESHFOLIO_TEXTDOMAIN );
		} else {
			$label  = (string) freshfolio_get_option( $def['option_key'], null );
			$choice = $label;
		}

		$statuses[ $slug ] = [
			'label'  => $label,
			'pill'   => $def['pill'],
			'choice' => $choice,
		];
	}

	return $statuses;
}

/**
 * Allow-list of valid status slugs.
 */
function freshfolio_project_status_slugs() {
	return array_keys( freshfolio_project_status_definitions() );
}

/**
 * Slug metabox `<select>` choice label map.
 */
function freshfolio_project_status_choices() {
	$choices = [];
	foreach ( freshfolio_project_statuses() as $slug => $data ) {
		$choices[ $slug ] = $data['choice'];
	}
	return $choices;
}
