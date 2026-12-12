<?php
/**
 * Field group category save behaviour.
 *
 * @package CodeSoup\ACFAdminCategories\Tests\Unit
 */

declare(strict_types=1);

namespace CodeSoup\ACFAdminCategories\Tests\Unit;

use CodeSoup\ACFAdminCategories\Admin\Init;
use PHPUnit\Framework\TestCase;

final class SaveFieldGroupCategoriesTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		codesoup_aac_test_reset();
		$_POST = array();
	}

	public function test_skips_when_capability_missing(): void {
		$GLOBALS['codesoup_aac_user_caps']['edit_post'] = false;

		$admin = new Init();
		$admin->save_field_group_categories( array( 'ID' => 10 ) );

		self::assertArrayNotHasKey( 10, $GLOBALS['codesoup_aac_post_meta'] );
	}

	public function test_skips_when_nonce_invalid(): void {
		$GLOBALS['codesoup_aac_nonce_valid']           = false;
		$GLOBALS['codesoup_aac_post_meta'][ 10 ]['_acf_field_categories'] = array( 1 );

		$admin = new Init();
		$admin->save_field_group_categories( array( 'ID' => 10 ) );

		self::assertSame( array( 1 ), $GLOBALS['codesoup_aac_post_meta'][10]['_acf_field_categories'] );
	}

	public function test_persists_valid_categories_and_primary(): void {
		$GLOBALS['codesoup_aac_terms'][] = (object) array(
			'term_id'  => 5,
			'taxonomy' => 'codesoup_acf_admin_tax',
			'name'     => 'Header',
		);
		$GLOBALS['codesoup_aac_terms'][] = (object) array(
			'term_id'  => 7,
			'taxonomy' => 'codesoup_acf_admin_tax',
			'name'     => 'Footer',
		);

		$_POST['acf_field_categories_nonce'] = 'valid';
		$_POST['acf_field_categories']       = array( '5', '7' );

		$admin = new Init();
		$admin->save_field_group_categories( array( 'ID' => 42 ) );

		self::assertSame( array( 5, 7 ), $GLOBALS['codesoup_aac_post_meta'][42]['_acf_field_categories'] );
		self::assertSame( 5, $GLOBALS['codesoup_aac_post_meta'][42]['_acf_primary_category'] );
	}

	public function test_deletes_meta_when_selection_empty(): void {
		$GLOBALS['codesoup_aac_post_meta'][ 42 ] = array(
			'_acf_field_categories'  => array( 1 ),
			'_acf_primary_category'  => 1,
		);

		$_POST['acf_field_categories_nonce'] = 'valid';
		$_POST['acf_field_categories']       = array();

		$admin = new Init();
		$admin->save_field_group_categories( array( 'ID' => 42 ) );

		self::assertArrayNotHasKey( '_acf_field_categories', $GLOBALS['codesoup_aac_post_meta'][42] );
		self::assertArrayNotHasKey( '_acf_primary_category', $GLOBALS['codesoup_aac_post_meta'][42] );
	}
}