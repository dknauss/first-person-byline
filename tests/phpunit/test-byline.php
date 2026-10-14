<?php
/**
 * Tests for the per-post setting, the stored count, and hiding byline blocks.
 *
 * These describe First Person on its own, so they skip when Byline Feed is
 * loaded; test-byline-feed.php covers that pairing.
 *
 * @package FirstPersonByline
 */

class Test_First_Person_Byline extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();

		if ( first_person_byline_has_byline_feed() ) {
			$this->markTestSkipped( 'Byline Feed is active; see test-byline-feed.php.' );
		}
	}

	/**
	 * Create a post with content.
	 *
	 * @param string $content Post content.
	 * @param string $type    Post type.
	 * @return int
	 */
	private function post( $content, $type = 'post' ) {
		return self::factory()->post->create(
			array(
				'post_type'    => $type,
				'post_status'  => 'publish',
				'post_content' => "<!-- wp:paragraph -->\n<p>{$content}</p>\n<!-- /wp:paragraph -->",
			)
		);
	}

	public function test_count_is_stored_on_save(): void {
		$post_id = $this->post( 'I wrote this, and my notes show it.' );

		$this->assertSame( '2', get_post_meta( $post_id, 'first_person_byline_count', true ) );
	}

	public function test_byline_follows_the_writing(): void {
		$this->assertTrue( first_person_byline_should_show( $this->post( 'I went to the archive.' ) ) );
		$this->assertFalse( first_person_byline_should_show( $this->post( 'The archive opens at nine.' ) ) );
	}

	public function test_per_post_setting_overrides_the_count(): void {
		$first  = $this->post( 'I went to the archive.' );
		$second = $this->post( 'The archive opens at nine.' );

		update_post_meta( $first, 'first_person_byline', 'hide' );
		update_post_meta( $second, 'first_person_byline', 'show' );

		$this->assertFalse( first_person_byline_should_show( $first ) );
		$this->assertTrue( first_person_byline_should_show( $second ) );
	}

	public function test_missing_count_is_computed_and_kept(): void {
		$post_id = $this->post( 'My view.' );
		delete_post_meta( $post_id, 'first_person_byline_count' );

		$this->assertTrue( first_person_byline_should_show( $post_id ) );
		$this->assertSame( '1', get_post_meta( $post_id, 'first_person_byline_count', true ) );
	}

	public function test_other_post_types_always_show(): void {
		$this->assertTrue( first_person_byline_should_show( $this->post( 'The archive opens at nine.', 'page' ) ) );
	}

	public function test_byline_blocks_are_emptied_when_hidden(): void {
		$post_id = $this->post( 'The archive opens at nine.' );
		$this->go_to( get_permalink( $post_id ) );

		$author = render_block( array( 'blockName' => 'core/post-author-name', 'attrs' => array(), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ) );
		$named  = first_person_byline_render_block(
			'<div class="byline">By Dan</div>',
			array(
				'blockName' => 'core/group',
				'attrs'     => array( 'metadata' => array( 'name' => 'Byline' ) ),
			)
		);

		$this->assertSame( '', $author );
		$this->assertSame( '', $named );
	}

	public function test_byline_blocks_render_when_shown(): void {
		$post_id = $this->post( 'I went to the archive.' );
		$this->go_to( get_permalink( $post_id ) );

		$this->assertSame(
			'<div class="byline">By Dan</div>',
			first_person_byline_render_block(
				'<div class="byline">By Dan</div>',
				array(
					'blockName' => 'core/group',
					'attrs'     => array( 'metadata' => array( 'name' => 'Byline' ) ),
				)
			)
		);
	}

	public function test_post_context_decides_inside_query_loops(): void {
		$hidden = $this->post( 'The archive opens at nine.' );
		$shown  = $this->post( 'I went to the archive.' );
		$this->go_to( get_permalink( $shown ) );

		$block = new WP_Block(
			array(
				'blockName'    => 'core/post-author-name',
				'attrs'        => array(),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			),
			array( 'postId' => $hidden )
		);

		$this->assertSame( '', first_person_byline_render_block( '<p>Dan</p>', array( 'blockName' => 'core/post-author-name' ), $block ) );
	}
}
