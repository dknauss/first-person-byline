<?php
/**
 * Works with Byline Feed, when it is active.
 *
 * Byline Feed (https://github.com/dknauss/author-identity) decides who a post
 * is attributed to in structured data, feeds, and link previews: its authors
 * ("person") or the site ("organization"). An editor can set that by hand in
 * Byline Feed's Attribution panel; when they haven't, Byline Feed asks the
 * `byline_feed_author_mode` filter.
 *
 * First Person answers that filter for the post types it handles: a post
 * with a personal byline is attributed to its authors, one without is
 * attributed to the site. It never overrides an Attribution set by hand.
 * The visible byline then follows Byline Feed's final answer
 * (first_person_byline_should_show()), so the two always agree.
 *
 * Nothing here runs or matters without Byline Feed: a filter nobody applies
 * is inert, and the function check keeps First Person from calling into it.
 *
 * @package FirstPersonByline
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Byline Feed's attribution API is available.
 *
 * @return bool
 */
function first_person_byline_has_byline_feed() {
	/**
	 * Filters whether First Person defers to Byline Feed.
	 *
	 * Return false to keep First Person's own answer for the visible byline
	 * even when Byline Feed is active.
	 *
	 * @param bool $available Whether Byline Feed's API was found.
	 */
	return (bool) apply_filters(
		'first_person_byline_use_byline_feed',
		function_exists( 'Byline_Feed\\byline_feed_get_author_mode' )
	);
}

add_filter( 'byline_feed_author_mode', 'first_person_byline_suggest_author_mode', 10, 3 );

/**
 * Suggests Byline Feed's attribution from First Person's answer.
 *
 * @param string  $mode   Byline Feed's mode so far: the stored choice, or 'person'.
 * @param WP_Post $post   The post.
 * @param string  $stored The editor's stored Attribution, or '' if not set.
 *                        Byline Feed versions before the Attribution panel
 *                        pass only two arguments.
 * @return string
 */
function first_person_byline_suggest_author_mode( $mode, $post, $stored = '' ) {
	if ( '' !== $stored || ! $post instanceof WP_Post || ! in_array( $post->post_type, first_person_byline_post_types(), true ) ) {
		return $mode;
	}

	return first_person_byline_own_decision( $post ) ? 'person' : 'organization';
}
