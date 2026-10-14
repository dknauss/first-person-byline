<?php
/**
 * Detection: does a post speak in the first person?
 *
 * Counts first-person singular words (I, I'm, I've, I'd, I'll, me, my,
 * myself) in the post's own prose. Left out, because they are other
 * people's words or not prose at all:
 *   - quotation, pull quote, verse, preformatted, and code blocks, plus
 *     footnotes and bibliography blocks (see first_person_byline_skipped_blocks());
 *   - anything inside double quotation marks, straight or curly;
 *   - a capital I used as a Roman numeral after words like "chapter",
 *     "part", or "volume" (see first_person_byline_numeral_words()).
 *
 * "mine" is not counted: as a noun ("a coal mine") it is too common.
 *
 * @package FirstPersonByline
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block types whose text is never the author speaking.
 *
 * @return string[]
 */
function first_person_byline_skipped_blocks() {
	/**
	 * Filters the block types left out of first-person detection.
	 *
	 * @param string[] $blocks Block names.
	 */
	return apply_filters(
		'first_person_byline_skipped_blocks',
		array(
			'core/quote',
			'core/pullquote',
			'core/verse',
			'core/preformatted',
			'core/code',
			'core/footnotes',
			'bibliography-builder/bibliography',
		)
	);
}

/**
 * Words that, followed by a capital I, make it a Roman numeral.
 *
 * @return string[]
 */
function first_person_byline_numeral_words() {
	/**
	 * Filters the words after which "I" is read as the numeral one.
	 *
	 * @param string[] $words Lower-case words; "ch." style abbreviations allowed.
	 */
	return apply_filters(
		'first_person_byline_numeral_words',
		array( 'chapter', 'ch.', 'part', 'pt.', 'book', 'volume', 'vol.', 'section', 'act', 'appendix', 'phase', 'stage', 'type', 'class', 'title', 'war', 'figure', 'table' )
	);
}

/**
 * Collects the text of blocks, skipping the ones that aren't the author's words.
 *
 * @param array[] $blocks Parsed blocks.
 * @return string
 */
function first_person_byline_block_text( $blocks ) {
	$skipped = first_person_byline_skipped_blocks();
	$text    = '';

	foreach ( $blocks as $block ) {
		if ( ! empty( $block['blockName'] ) && in_array( $block['blockName'], $skipped, true ) ) {
			continue;
		}

		$inner = 0;
		foreach ( $block['innerContent'] as $chunk ) {
			if ( is_string( $chunk ) ) {
				$text .= ' ' . $chunk;
			} elseif ( isset( $block['innerBlocks'][ $inner ] ) ) {
				$text .= ' ' . first_person_byline_block_text( array( $block['innerBlocks'][ $inner ] ) );
				++$inner;
			}
		}
	}

	return $text;
}

/**
 * Counts first-person singular words in post content.
 *
 * @param string $content Post content (block markup or classic HTML).
 * @return int
 */
function first_person_byline_count( $content ) {
	$text = first_person_byline_block_text( parse_blocks( (string) $content ) );
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = str_replace( "\u{2019}", "'", $text );

	// Other people's words: anything inside double quotation marks.
	$text = preg_replace( '/\x{201C}[^\x{201D}]*\x{201D}/u', ' ', $text );
	$text = preg_replace( '/"[^"]*"/u', ' ', $text );

	// Roman numerals, as in chapter I, Part I, or World War I.
	$words = array_map(
		static function ( $word ) {
			return preg_quote( $word, '/' );
		},
		first_person_byline_numeral_words()
	);
	$text  = preg_replace( '/(?<![\p{L}])(' . implode( '|', $words ) . ')\s+I\b/iu', ' ', $text );

	$count = preg_match_all( "/\\b(?:I(?:'(?:m|ve|d|ll))?|[Mm]e|[Mm]y|[Mm]yself)\\b/u", $text );

	/**
	 * Filters the first-person count for a piece of content.
	 *
	 * @param int    $count   Words found.
	 * @param string $content The content checked.
	 */
	return (int) apply_filters( 'first_person_byline_count', (int) $count, $content );
}
