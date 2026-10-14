<?php
/**
 * Loads the Byline panel in the editor sidebar.
 *
 * @package FirstPersonByline
 */

defined( 'ABSPATH' ) || exit;

add_action( 'enqueue_block_editor_assets', 'first_person_byline_enqueue_editor' );

/**
 * Enqueues the panel for post types the rule applies to.
 */
function first_person_byline_enqueue_editor() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->post_type, first_person_byline_post_types(), true ) ) {
		return;
	}

	wp_enqueue_script(
		'first-person-byline-panel',
		FIRST_PERSON_BYLINE_URL . 'editor/panel.js',
		array( 'wp-plugins', 'wp-editor', 'wp-components', 'wp-data', 'wp-element', 'wp-i18n' ),
		FIRST_PERSON_BYLINE_VERSION,
		true
	);

	wp_add_inline_script(
		'first-person-byline-panel',
		'window.firstPersonByline = ' . wp_json_encode( array( 'bylineFeed' => first_person_byline_has_byline_feed() ) ) . ';',
		'before'
	);
}
