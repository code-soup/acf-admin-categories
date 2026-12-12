<?php
/**
 * Autoloader tests.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Unit;

use CodeSoup\ACFAdminCategories\Autoloader;
use PHPUnit\Framework\TestCase;

final class AutoloaderTest extends TestCase {

	public function test_resolves_core_and_trait_classes(): void {
		$loader = new Autoloader( dirname( __DIR__, 2 ) . '/includes' );
		$loader->register();

		self::assertTrue( class_exists( 'CodeSoup\ACFAdminCategories\Core\Init', false ) === false );

		$loader->load_class( 'CodeSoup\ACFAdminCategories\Core\Init' );
		self::assertTrue( class_exists( 'CodeSoup\ACFAdminCategories\Core\Init', false ) );

		$loader->load_class( 'CodeSoup\ACFAdminCategories\Traits\HelpersTrait' );
		self::assertTrue( trait_exists( 'CodeSoup\ACFAdminCategories\Traits\HelpersTrait', false ) );
	}

	public function test_ignores_foreign_namespace(): void {
		$loader = new Autoloader( dirname( __DIR__, 2 ) . '/includes' );

		$loader->load_class( 'Other\\Plugin\\Init' );
		self::assertFalse( class_exists( 'Other\\Plugin\\Init', false ) );
	}
}