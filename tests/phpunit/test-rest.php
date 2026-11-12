<?php
/**
 * Tests for the count in the REST API, which the block editor saves through.
 *
 * The count is worked out by the plugin on every save. The editor shows it but
 * must never send it back, or a save that follows a change made elsewhere
 * (another tab, the REST API, WP-CLI) fails with a 403.
 *
 * These run with or without Byline Feed.
 *
 * @package FirstPersonByline
 */

class Test_First_Person_Byline_REST extends WP_UnitTestCase {

	/**
	 * An editor who can edit the post.
	 *
	 * @var int
	 */
	private static $editor;

	public static function wpSetUpBeforeClass( WP_UnitTest_Factory $factory ): void {
		self::$editor = $factory->user->create( array( 'role' => 'editor' ) );
	}

	public function set_up(): void {
		parent::set_up();

		// The test suite unregisters all meta after each test, and the REST
		// server keeps its fields, so register both again.
		first_person_byline_register_meta();
		$GLOBALS['wp_rest_server'] = null;

		wp_set_current_user( self::$editor );
	}

	public function tear_down(): void {
		$GLOBALS['wp_rest_server'] = null;
		parent::tear_down();
	}

	/**
	 * Paragraph block markup.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private function paragraph( $text ) {
		return "<!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph -->";
	}

	/**
	 * Create a post with content.
	 *
	 * @param string $text Paragraph text.
	 * @return int
	 */
	private function post( $text ) {
		return self::factory()->post->create(
			array(
				'post_status'  => 'draft',
				'post_author'  => self::$editor,
				'post_content' => $this->paragraph( $text ),
			)
		);
	}

	/**
	 * Send a REST update for a post.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $params  Body parameters.
	 * @return WP_REST_Response
	 */
	private function update( $post_id, array $params ) {
		$request = new WP_REST_Request( 'POST', '/wp/v2/posts/' . $post_id );
		$request->set_body_params( $params );
		return rest_get_server()->dispatch( $request );
	}

	public function test_post_response_includes_the_count(): void {
		$post_id = $this->post( 'I wrote this, and my notes show it.' );

		$request = new WP_REST_Request( 'GET', '/wp/v2/posts/' . $post_id );
		$request->set_param( 'context', 'edit' );
		$data = rest_get_server()->dispatch( $request )->get_data();

		$this->assertSame( 2, $data['first_person_byline_count'] );
	}

	public function test_count_is_not_editable_post_meta(): void {
		$post_id = $this->post( 'I wrote this.' );

		$request = new WP_REST_Request( 'GET', '/wp/v2/posts/' . $post_id );
		$request->set_param( 'context', 'edit' );
		$data = rest_get_server()->dispatch( $request )->get_data();

		$this->assertArrayNotHasKey( 'first_person_byline_count', $data['meta'] );
		$this->assertArrayHasKey( 'first_person_byline', $data['meta'] );
	}

	/**
	 * The bug: the editor loaded a count, the post was changed elsewhere, and
	 * the editor's save sent the old count back with its other meta.
	 */
	public function test_save_with_a_stale_count_in_meta_succeeds(): void {
		$post_id = $this->post( 'The archive opens at nine.' );

		$response = $this->update(
			$post_id,
			array(
				'content' => $this->paragraph( 'I went to the archive, and my notes show it.' ),
				'meta'    => array(
					'first_person_byline'       => 'auto',
					// Stored is 0; the editor still holds a count from before.
					'first_person_byline_count' => 7,
				),
			)
		);

		$this->assertSame( 200, $response->get_status(), wp_json_encode( $response->get_data() ) );
		$this->assertSame( '2', get_post_meta( $post_id, 'first_person_byline_count', true ) );
		$this->assertSame( 2, $response->get_data()['first_person_byline_count'] );
	}

	public function test_count_sent_as_a_field_is_ignored(): void {
		$post_id = $this->post( 'I went to the archive.' );

		$response = $this->update(
			$post_id,
			array(
				'title'                     => 'Archive',
				'first_person_byline_count' => 40,
			)
		);

		$this->assertSame( 200, $response->get_status(), wp_json_encode( $response->get_data() ) );
		$this->assertSame( '1', get_post_meta( $post_id, 'first_person_byline_count', true ) );
	}

	public function test_setting_stays_editable(): void {
		$post_id = $this->post( 'I went to the archive.' );

		$response = $this->update( $post_id, array( 'meta' => array( 'first_person_byline' => 'hide' ) ) );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'hide', get_post_meta( $post_id, 'first_person_byline', true ) );
	}

	public function test_other_post_types_have_no_count_field(): void {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$request = new WP_REST_Request( 'GET', '/wp/v2/pages/' . $page_id );
		$request->set_param( 'context', 'edit' );
		$data = rest_get_server()->dispatch( $request )->get_data();

		$this->assertArrayNotHasKey( 'first_person_byline_count', $data );
	}
}
