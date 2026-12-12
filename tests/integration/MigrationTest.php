<?php
/**
 * Primary category migration.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Integration
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Integration;

use CodeSoup\ACFAdminCategories\Admin\Init;
use PHPUnit\Framework\TestCase;

final class MigrationTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		codesoup_aac_test_reset();
	}

	public function test_migration_sets_primary_meta_once(): void {
		global $wpdb;

		$wpdb->mock_results = array(
			(object) array(
				'post_id'    => 7,
				'meta_value' => serialize( array( 11, 12 ) ),
			),
		);

		$admin = new Init();
		$admin->migrate_primary_categories();

		self::assertSame( 11, $GLOBALS['codesoup_aac_post_meta'][7]['_acf_primary_category'] );
		self::assertTrue( $GLOBALS['codesoup_aac_options']['codesoup_aac_primary_category_migrated'] );

		$wpdb->mock_results = array();
		$admin->migrate_primary_categories();
		self::assertSame( 11, $GLOBALS['codesoup_aac_post_meta'][7]['_acf_primary_category'] );
	}
}