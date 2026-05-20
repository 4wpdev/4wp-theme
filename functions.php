<?php
/**
 * 4WP Theme bootstrap.
 *
 * @package ForWP\Theme
 */

defined( 'ABSPATH' ) || exit;

$autoload = __DIR__ . '/vendor/autoload.php';
if ( is_readable( $autoload ) ) {
	require_once $autoload;
}

if ( class_exists( \ForWP\Theme\Bootstrap::class ) ) {
	\ForWP\Theme\Bootstrap::init();
}
