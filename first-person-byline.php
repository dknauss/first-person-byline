<?php
/**
 * Plugin Name:       First Person
 * Description:       Shows a post's byline only when the post speaks in the first person (I, me, my). Quotations, sources, and citations like "chapter I" don't count. A per-post setting can always show or always hide it. Works with Byline Feed, so structured data and link previews credit the same people the byline does.
 * Plugin URI:        https://github.com/dknauss/first-person-byline
 * Version:           0.2.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Dan Knauss
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       first-person-byline
 *
 * @package FirstPersonByline
 */

defined( 'ABSPATH' ) || exit;

define( 'FIRST_PERSON_BYLINE_VERSION', '0.2.0' );
define( 'FIRST_PERSON_BYLINE_URL', plugin_dir_url( __FILE__ ) );

require_once __DIR__ . '/includes/detect.php';
require_once __DIR__ . '/includes/meta.php';
require_once __DIR__ . '/includes/render.php';
require_once __DIR__ . '/includes/editor.php';
require_once __DIR__ . '/includes/byline-feed.php';
