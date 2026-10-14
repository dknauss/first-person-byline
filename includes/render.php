<?php
/**
 * Hides byline blocks when a post's byline shouldn't show.
 *
 * A byline is any author block (Post Author, Post Author Name, Post Author
 * Biography) or any block whose name in the List View is "Byline", so a
 * theme can wrap "By" and the author's name in a Group called Byline and
 * have the whole line disappear together.
 *
 * Works wherever the post is shown, including Query Loops, because it reads
 * the post from the block's context.
 *
 * @package FirstPersonByline
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'render_block', 'first_person_byline_render_block', 10, 3 );

/**
 * Block names that are bylines.
 *
 * @return string[]
 */
function first_person_byline_blocks() {
	/**
	 * Filters the block types treated as bylines.
	 *
	 * @param string[] $blocks Block names.
	 */
	return apply_filters( 'first_person_byline_blocks', array( 'core/post-author', 'core/post-author-name', 'core/post-author-biography' ) );
}

/**
 * Block names (List View names) that are bylines.
 *
 * @return string[]
 */
function first_person_byline_block_labels() {
	/**
	 * Filters the List View names that mark a block as a byline.
	 *
	 * @param string[] $labels Names, matched exactly.
	 */
	return apply_filters( 'first_person_byline_block_labels', array( 'Byline' ) );
}

/**
 * Empties a byline block when the post shouldn't show one.
 *
 * @param string        $content  Rendered block.
 * @param array         $block    Parsed block.
 * @param WP_Block|null $instance Block instance, with context.
 * @return string
 */
function first_person_byline_render_block( $content, $block, $instance = null ) {
	$is_byline = in_array( $block['blockName'], first_person_byline_blocks(), true )
		|| ( isset( $block['attrs']['metadata']['name'] ) && in_array( $block['attrs']['metadata']['name'], first_person_byline_block_labels(), true ) );

	if ( ! $is_byline ) {
		return $content;
	}

	$post_id = ( $instance instanceof WP_Block && isset( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : get_the_ID();

	return ( $post_id && ! first_person_byline_should_show( $post_id ) ) ? '' : $content;
}
