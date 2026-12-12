const { test, expect } = require( '@playwright/test' );

const ADMIN_USER = process.env.WP_ADMIN_USER || 'admin';
const ADMIN_PASS = process.env.WP_ADMIN_PASS || 'password';

async function wpLogin( page ) {
	await page.goto( '/wp-login.php' );
	await page.getByLabel( 'Username or Email Address' ).fill( ADMIN_USER );
	await page.getByLabel( 'Password', { exact: true } ).fill( ADMIN_PASS );
	await page.getByRole( 'button', { name: 'Log In' } ).click();
	await expect( page ).toHaveURL( /wp-admin/ );
}

test.describe( 'ACF field group categories (admin)', () => {
	test.beforeEach( async ( { page } ) => {
		await page.setViewportSize( { width: 1600, height: 900 } );
		await wpLogin( page );
	} );

	test( 'field groups list exposes category filter UI', async ( { page } ) => {
		await page.goto( '/wp-admin/edit.php?post_type=acf-field-group' );
		await page.waitForLoadState( 'networkidle' );
		await expect( page.locator( '#field-category-filter' ) ).toBeVisible();
		await expect( page.locator( 'thead th.column-category' ) ).toBeVisible();
	} );

	test( 'can create a field category term', async ( { page } ) => {
		const termName = `E2E Category ${ Date.now() }`;

		await page.goto(
			'/wp-admin/edit-tags.php?taxonomy=codesoup_acf_admin_tax&post_type=acf-field-group'
		);
		await page.locator( '#tag-name' ).fill( termName );
		await page.getByRole( 'button', { name: 'Add New Category' } ).click();
		await expect( page.getByRole( 'cell', { name: termName } ) ).toBeVisible();
	} );
} );