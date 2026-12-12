<?php
/**
 * Category filter and list-hook scope tests.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Unit;

use CodeSoup\ACFAdminCategories\Admin\Init;
use PHPUnit\Framework\TestCase;
use WP_Query;
use WP_Screen;

final class CategoryFilterTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		codesoup_aac_test_reset();
		$_GET = array();
	}

	public function test_filters_field_groups_by_category_in_php(): void {
		global $wpdb;

		$wpdb->mock_results = array(
			(object) array(
				'post_id'    => 100,
				'meta_value' => serialize( array( 2, 9 ) ),
			),
			(object) array(
				'post_id'    => 101,
				'meta_value' => serialize( array( 3 ) ),
			),
			(object) array(
				'post_id'    => 102,
				// False-positive style serialized fragment must not match term 2.
				'meta_value' => serialize( array( 22 ) ),
			),
		);

		$admin  = new Init();
		$method = new \ReflectionMethod( Init::class, 'get_field_group_ids_by_category' );
		$method->setAccessible( true );

		$ids = $method->invoke( $admin, 2 );
		sort( $ids );
		self::assertSame( array( 100 ), $ids );
	}

	public function test_pre_get_posts_ignored_off_field_group_list_screen(): void {
		$GLOBALS['codesoup_aac_current_screen'] = new WP_Screen( 'dashboard' );
		$_GET['post_type']                        = 'acf-field-group';
		$_GET['field_category']                   = '9';

		$query = new WP_Query();
		$admin = new Init();
		$admin->filter_field_groups_by_category( $query );

		self::assertNull( $query->get( 'post__in' ) );
	}

	public function test_pre_get_posts_sets_post_in_on_list_screen(): void {
		global $wpdb;

		$wpdb->mock_results = array(
			(object) array(
				'post_id'    => 50,
				'meta_value' => serialize( array( 9 ) ),
			),
		);

		$GLOBALS['codesoup_aac_current_screen'] = new WP_Screen( 'edit-acf-field-group' );
		$_GET['field_category']                   = '9';

		$query = new WP_Query();
		$admin = new Init();
		$admin->filter_field_groups_by_category( $query );

		self::assertSame( array( 50 ), $query->get( 'post__in' ) );
	}

	public function test_pre_get_posts_empty_category_yields_zero_post_in(): void {
		global $wpdb;

		$wpdb->mock_results = array();

		$GLOBALS['codesoup_aac_current_screen'] = new WP_Screen( 'edit-acf-field-group' );
		$_GET['field_category']                   = '99';

		$query = new WP_Query();
		$admin = new Init();
		$admin->filter_field_groups_by_category( $query );

		self::assertSame( array( 0 ), $query->get( 'post__in' ) );
	}
}