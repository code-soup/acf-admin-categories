<?php
/**
 * Core bootstrap behaviour with ACF dependency.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Unit;

use CodeSoup\ACFAdminCategories\Core\Init;
use PHPUnit\Framework\TestCase;

final class CoreInitTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		codesoup_aac_test_reset();
	}

	public function test_singleton_returns_same_instance(): void {
		$a = Init::get_instance();
		$b = Init::get_instance();
		self::assertSame( $a, $b );
	}

	public function test_init_without_acf_registers_notice_only(): void {
		$init = Init::get_instance();
		$init->set_constants(
			array(
				'PLUGIN_NAME'    => 'CodeSoup ACF Admin Categories',
				'PLUGIN_VERSION' => '1.1.0',
				'PLUGIN_PREFIX'  => 'codesoup_aac',
			)
		);

		$init->init();

		self::assertArrayHasKey( 'admin_notices', $GLOBALS['codesoup_aac_actions'] );
		self::assertArrayNotHasKey( 'init', $GLOBALS['codesoup_aac_actions'] );
	}
}