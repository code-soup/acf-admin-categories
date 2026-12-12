<?php
/**
 * Taxonomy registration integration.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Integration;

use CodeSoup\ACFAdminCategories\Admin\Init;
use PHPUnit\Framework\TestCase;

final class TaxonomyRegistrationTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		codesoup_aac_test_reset();
	}

	public function test_registers_admin_taxonomy_with_manage_options_caps(): void {
		$admin = new Init();
		$admin->register_custom_taxonomy();

		self::assertArrayHasKey( 'codesoup_acf_admin_tax', $GLOBALS['codesoup_aac_taxonomies'] );

		$args = $GLOBALS['codesoup_aac_taxonomies']['codesoup_acf_admin_tax']['args'];
		self::assertFalse( $args['public'] );
		self::assertSame( 'manage_options', $args['capabilities']['manage_terms'] );
		self::assertSame( array(), $GLOBALS['codesoup_aac_taxonomies']['codesoup_acf_admin_tax']['object_type'] );
	}

	public function test_settings_tab_label_added(): void {
		$admin = new Init();
		$tabs  = $admin->additional_group_settings_tabs( array( 'presentation' => 'Presentation' ) );
		self::assertArrayHasKey( 'codesoup_acf_field_taxonomy', $tabs );
		self::assertSame( 'Field Category', $tabs['codesoup_acf_field_taxonomy'] );
	}
}