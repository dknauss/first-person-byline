<?php
/**
 * The per-post setting and the stored detection result.
 *
 * Post meta:
 *   first_person_byline        "auto" (default), "show", or "hide".
 *   first_person_byline_count  First-person words found when the post was last
 *                              saved. Set by the plugin; shown in the editor
 *                              through a read-only REST field of the same name.
 *
 * @package FirstPersonByline
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post types the byline rule applies to.
 *
 * @return string[]
 */
function first_person_byline_post_types() {
	/**
	 * Filters the post types whose bylines follow the first-person rule.
	 *
	 * @param string[] $post_types Post type slugs. Default: posts only.
	 */
	return apply_filters( 'first_person_byline_post_types', array( 'post' ) );
}

add_action( 'init', 'first_person_byline_register_meta' );

/**
 * Registers the two meta fields for each post type, in the REST API.
 */
function first_person_byline_register_meta() {
	foreach ( first_person_byline_post_types() as $post_type ) {
		register_post_meta(
			$post_type,
			'first_person_byline',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => 'auto',
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
						'enum' => array( 'auto', 'show', 'hide' ),
					),
				),
				'sanitize_callback' => static function ( $value ) {
					return in_array( $value, array( 'auto', 'show', 'hide' ), true ) ? $value : 'auto';
				},
				'auth_callback'     => static function ( $allowed, $key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);

		register_post_meta(
			$post_type,
			'first_person_byline_count',
			array(
				'type'          => 'integer',
				'single'        => true,
				'default'       => -1,
				// Not in the REST API as meta. The block editor sends meta back
				// when it saves, and a count that changed after the editor
				// loaded would then fail the save with a 403. The editor reads
				// the count from the read-only field below instead.
				'show_in_rest'  => false,
				// Recomputed on every save; there is nothing for an editor to set.
				'auth_callback' => '__return_false',
			)
		);
	}
}

add_action( 'rest_api_init', 'first_person_byline_register_rest_field' );

/**
 * Adds the count to REST responses for posts, as a read-only field.
 *
 * Read-only fields are never written from a request, so an old value sent
 * back by the editor is ignored instead of refused.
 */
function first_person_byline_register_rest_field() {
	register_rest_field(
		first_person_byline_post_types(),
		'first_person_byline_count',
		array(
			'get_callback' => static function ( $post ) {
				$count = get_post_meta( (int) $post['id'], 'first_person_byline_count', true );
				return '' === $count ? -1 : (int) $count;
			},
			'schema'       => array(
				'description' => __( 'First-person words found when the post was last saved, or -1 if it has not been checked yet.', 'first-person-byline' ),
				'type'        => 'integer',
				'context'     => array( 'edit' ),
				'readonly'    => true,
			),
		)
	);
}

add_action( 'wp_after_insert_post', 'first_person_byline_on_save', 10, 2 );

/**
 * Recounts on save. Runs after the REST API has written meta, so the count
 * always reflects the content that was just saved.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function first_person_byline_on_save( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || ! in_array( $post->post_type, first_person_byline_post_types(), true ) ) {
		return;
	}
	update_post_meta( $post_id, 'first_person_byline_count', first_person_byline_count( $post->post_content ) );
}

/**
 * First Person's own answer for a post: its per-post setting, then the count.
 *
 * Ignores Byline Feed. This is what First Person suggests to Byline Feed,
 * and what it uses on its own when Byline Feed is not active.
 *
 * @param WP_Post $post Post.
 * @return bool Whether the post should carry a personal byline.
 */
function first_person_byline_own_decision( $post ) {
	$mode = get_post_meta( $post->ID, 'first_person_byline', true );

	if ( 'show' === $mode ) {
		return true;
	}
	if ( 'hide' === $mode ) {
		return false;
	}

	$count = get_post_meta( $post->ID, 'first_person_byline_count', true );
	if ( '' === $count || (int) $count < 0 ) {
		// Never saved since the plugin was activated: count now, and keep it.
		$count = first_person_byline_count( $post->post_content );
		update_post_meta( $post->ID, 'first_person_byline_count', $count );
	}

	return (int) $count > 0;
}

/**
 * Whether a post's byline should show.
 *
 * With Byline Feed active, this is Byline Feed's attribution for the post,
 * so the visible byline and the structured data can't disagree. First
 * Person's own answer feeds into that attribution (see byline-feed.php)
 * unless an editor set Attribution by hand. Without Byline Feed, it is
 * First Person's own answer.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function first_person_byline_should_show( $post_id ) {
	$post = get_post( $post_id );

	if ( ! $post || ! in_array( $post->post_type, first_person_byline_post_types(), true ) ) {
		return true;
	}

	$show = first_person_byline_has_byline_feed()
		? 'organization' !== \Byline_Feed\byline_feed_get_author_mode( $post )
		: first_person_byline_own_decision( $post );

	/**
	 * Filters whether a post's byline shows.
	 *
	 * @param bool $show    Whether to show it.
	 * @param int  $post_id Post ID.
	 */
	return (bool) apply_filters( 'first_person_byline_should_show', $show, $post->ID );
}
