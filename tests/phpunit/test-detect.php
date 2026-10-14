<?php
/**
 * Tests for first-person detection.
 *
 * @package FirstPersonByline
 */

class Test_First_Person_Detect extends WP_UnitTestCase {

	/**
	 * Wrap text in a paragraph block.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private function paragraph( $text ) {
		return "<!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph -->";
	}

	public function test_counts_first_person_singular_words(): void {
		$this->assertSame( 6, first_person_byline_count( $this->paragraph( "I think my reading, which I've kept to myself, gives me pause; I'm sure." ) ) );
	}

	public function test_collective_voice_counts_nothing(): void {
		$this->assertSame( 0, first_person_byline_count( $this->paragraph( 'We catalogue tools. Our method weighs each one against its limits.' ) ) );
	}

	public function test_mine_is_not_counted(): void {
		$this->assertSame( 0, first_person_byline_count( $this->paragraph( 'The coal mine closed in 1958.' ) ) );
	}

	public function test_quotation_marks_hide_other_peoples_words(): void {
		$this->assertSame( 0, first_person_byline_count( $this->paragraph( 'Illich wrote, "I call this counterfoil research," and the phrase stuck.' ) ) );
		$this->assertSame( 0, first_person_byline_count( $this->paragraph( "He said \u{201C}my tools are convivial\u{201D} often." ) ) );
	}

	public function test_quote_and_bibliography_blocks_are_skipped(): void {
		$content = "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><p>I am large, I contain multitudes.</p></blockquote>\n<!-- /wp:quote -->"
			. "<!-- wp:bibliography-builder/bibliography -->\n<section><p>Me, Myself. My Book.</p></section>\n<!-- /wp:bibliography-builder/bibliography -->";

		$this->assertSame( 0, first_person_byline_count( $content ) );
	}

	public function test_roman_numerals_are_not_first_person(): void {
		$this->assertSame( 0, first_person_byline_count( $this->paragraph( 'See Chapter I and Part I, written after World War I.' ) ) );
	}

	public function test_nested_blocks_are_read(): void {
		$content = "<!-- wp:group -->\n<div class=\"wp-block-group\">" . $this->paragraph( 'I went.' ) . "</div>\n<!-- /wp:group -->";

		$this->assertSame( 1, first_person_byline_count( $content ) );
	}

	public function test_skipped_blocks_filter_extends_the_list(): void {
		$content = "<!-- wp:group -->\n<div class=\"wp-block-group\">" . $this->paragraph( 'I went.' ) . "</div>\n<!-- /wp:group -->";

		add_filter(
			'first_person_byline_skipped_blocks',
			static function ( $blocks ) {
				$blocks[] = 'core/group';
				return $blocks;
			}
		);

		$this->assertSame( 0, first_person_byline_count( $content ) );
	}
}
