<?php
/**
 * Tests for First Person with Byline Feed.
 *
 * The suggester tests run either way. The integration tests need Byline Feed
 * loaded (set BYLINE_FEED_PLUGIN; see bootstrap.php) and skip without it.
 *
 * @package FirstPersonByline
 */

class Test_First_Person_Byline_Feed extends WP_UnitTestCase {

	/**
	 * Create a post with content.
	 *
	 * @param string $content Post content.
	 * @param string $type    Post type.
	 * @return WP_Post
	 */
	private function post( $content, $type = 'post' ) {
		return get_post(
			self::factory()->post->create(
				array(
					'post_type'    => $type,
					'post_status'  => 'publish',
					'post_content' => "<!-- wp:paragraph -->\n<p>{$content}</p>\n<!-- /wp:paragraph -->",
				)
			)
		);
	}

	private function require_byline_feed(): void {
		if ( ! first_person_byline_has_byline_feed() ) {
			$this->markTestSkipped( 'Byline Feed is not loaded (set BYLINE_FEED_PLUGIN).' );
		}
	}

	// Suggester, independent of Byline Feed being loaded.

	public function test_suggests_from_the_writing(): void {
		$this->assertSame( 'person', first_person_byline_suggest_author_mode( 'person', $this->post( 'I went.' ), '' ) );
		$this->assertSame( 'organization', first_person_byline_suggest_author_mode( 'person', $this->post( 'The archive opens.' ), '' ) );
	}

	public function test_suggestion_follows_the_per_post_setting(): void {
		$post = $this->post( 'The archive opens.' );
		update_post_meta( $post->ID, 'first_person_byline', 'show' );

		$this->assertSame( 'person', first_person_byline_suggest_author_mode( 'person', $post, '' ) );
	}

	public function test_never_overrides_an_attribution_set_by_hand(): void {
		$this->assertSame( 'person', first_person_byline_suggest_author_mode( 'person', $this->post( 'The archive opens.' ), 'person' ) );
	}

	public function test_leaves_other_post_types_alone(): void {
		$this->assertSame( 'person', first_person_byline_suggest_author_mode( 'person', $this->post( 'The archive opens.', 'page' ), '' ) );
	}

	public function test_accepts_two_argument_calls_from_older_byline_feed(): void {
		$this->assertSame( 'organization', first_person_byline_suggest_author_mode( 'person', $this->post( 'The archive opens.' ) ) );
	}

	// Integration with Byline Feed loaded.

	public function test_attribution_follows_first_person(): void {
		$this->require_byline_feed();

		$this->assertSame( 'person', \Byline_Feed\byline_feed_get_author_mode( $this->post( 'I went.' ) ) );
		$this->assertSame( 'organization', \Byline_Feed\byline_feed_get_author_mode( $this->post( 'The archive opens.' ) ) );
	}

	public function test_attribution_set_by_hand_decides_the_visible_byline(): void {
		$this->require_byline_feed();

		$post = $this->post( 'I went.' );
		update_post_meta( $post->ID, '_byline_author_mode', 'organization' );

		$this->assertSame( 'organization', \Byline_Feed\byline_feed_get_author_mode( $post ) );
		$this->assertFalse( first_person_byline_should_show( $post->ID ) );
	}

	public function test_visible_byline_and_attribution_agree_without_a_hand_setting(): void {
		$this->require_byline_feed();

		foreach ( array( 'I went.', 'The archive opens.' ) as $text ) {
			$post = $this->post( $text );

			$this->assertSame(
				'person' === \Byline_Feed\byline_feed_get_author_mode( $post ),
				first_person_byline_should_show( $post->ID ),
				$text
			);
		}
	}

	public function test_opt_out_keeps_first_persons_own_answer(): void {
		$this->require_byline_feed();

		$post = $this->post( 'I went.' );
		update_post_meta( $post->ID, '_byline_author_mode', 'organization' );

		add_filter( 'first_person_byline_use_byline_feed', '__return_false' );

		$this->assertTrue( first_person_byline_should_show( $post->ID ) );
	}
}
