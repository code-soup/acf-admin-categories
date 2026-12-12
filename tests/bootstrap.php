<?php
/**
 * PHPUnit bootstrap.
 *
 * @package CodeSoup\ACFAdminCategories\Tests
 */

declare(strict_types=1);

$root = dirname( __DIR__ );

require_once $root . '/vendor/autoload.php';

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/tmp/wordpress/' );
}

if ( ! defined( 'WPINC' ) ) {
	define( 'WPINC', 'wp-includes' );
}

if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}

if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

require_once $root . '/tests/stubs/wp-functions.php';
require_once $root . '/includes/class-autoloader.php';