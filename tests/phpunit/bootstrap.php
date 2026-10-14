<?php
/**
 * PHPUnit bootstrap for First Person.
 *
 * Needs the WordPress test suite: run bin/install-wp-tests.sh, or set
 * WP_TESTS_DIR. Set BYLINE_FEED_PLUGIN to the path of Byline Feed's main
 * file (byline-feed/byline-feed.php in dknauss/author-identity) to run the
 * integration tests with it active; without it they are skipped.
 *
 * @package FirstPersonByline
 */

$_composer_autoload = dirname( __DIR__, 2 ) . '/vendor/autoload.php';
if ( file_exists( $_composer_autoload ) ) {
	require_once $_composer_autoload;
}

$_tests_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $_tests_dir ) {
	$_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $_tests_dir . '/includes/functions.php' ) ) {
	echo "Could not find the WordPress test suite at {$_tests_dir}. Run bin/install-wp-tests.sh.\n";
	exit( 1 );
}

require_once $_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () {
		$byline_feed = getenv( 'BYLINE_FEED_PLUGIN' );
		if ( $byline_feed && file_exists( $byline_feed ) ) {
			require_once $byline_feed;
		}

		require dirname( __DIR__, 2 ) . '/first-person-byline.php';
	}
);

require $_tests_dir . '/includes/bootstrap.php';
