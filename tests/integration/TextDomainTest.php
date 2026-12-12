<?php
/**
 * Text domain loading integration.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Integration;

use CodeSoup\ACFAdminCategories\Core\Init;
use PHPUnit\Framework\TestCase;

final class TextDomainTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		codesoup_aac_test_reset();
	}

	public function test_load_textdomain_uses_plugin_header_domain(): void {
		$init = Init::get_instance();
		$init->set_constants(
			array(
				'PLUGIN_NAME'    => 'CodeSoup ACF Admin Categories',
				'PLUGIN_VERSION' => '1.0.3',
				'PLUGIN_PREFIX'  => 'codesoup_aac',
			)
		);

		$init->load_textdomain();

		self::assertSame(
			'codesoup-acf-admin-categories',
			$GLOBALS['codesoup_aac_textdomain_load']['domain'] ?? ''
		);
	}
}