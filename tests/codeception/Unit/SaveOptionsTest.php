<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Exception;
use Lumiere\Admin\Save\Save_Helper;
use Lumiere\Admin\Save\Save_Options;
use Lumiere\Config\Settings_Service;

/**
 * Unit tests for {@see \Lumiere\Admin\Save\Save_Options} and {@see \Lumiere\Admin\Save\Save_Helper}.
 */
class SaveOptionsTest extends \Codeception\Test\Unit {

	/**
	 * Reset superglobals and WP globals before each test.
	 */
	protected function _before(): void {
		$_GET = [];
		$_POST = [];
		$GLOBALS['wp_options'] = [];
		$GLOBALS['wp_nonces'] = [];
		$GLOBALS['wp_referer'] = 'https://example.org/wp-admin/admin.php?page=lumiere_options';
	}

	/**
	 * Test process_headers() calls wp_die() when main settings nonce is missing or invalid.
	 */
	public function test_process_headers_dies_on_invalid_main_settings_nonce(): void {
		$_POST['lumiere_update_main_settings'] = '1';
		$_POST['_nonce_main_settings'] = 'invalid_nonce';

		$save_options = new Save_Options( null, new Settings_Service() );

		$this->expectException( Exception::class );
		$this->expectExceptionMessage( 'wp_die called:' );

		$save_options->process_headers();
	}

	/**
	 * Test process_headers() calls wp_die() when cache settings nonce is missing or invalid.
	 */
	public function test_process_headers_dies_on_invalid_cache_settings_nonce(): void {
		$_POST['delete_all_cache'] = '1';
		$_POST['_nonce_cache_settings'] = 'bad_nonce';

		$save_options = new Save_Options( null, new Settings_Service() );

		$this->expectException( Exception::class );
		$this->expectExceptionMessage( 'wp_die called:' );

		$save_options->process_headers();
	}

	/**
	 * Test Save_Helper::get_referer() strips forbidden query arguments and preserves allowed ones.
	 */
	public function test_save_helper_get_referer_strips_forbidden_query_args(): void {
		$helper = new class extends Save_Helper {
			public function call_get_referer(): bool|string {
				return $this->get_referer();
			}
		};

		// Empty $_GET falls back to wp_get_referer().
		$this->assertSame( $GLOBALS['wp_referer'], $helper->call_get_referer() );

		$_GET = [
			'page'                         => 'lumiere_options',
			'subsection'                   => 'cache',
			'dothis'                       => 'delete',
			'where'                        => 'movie',
			'type'                         => 'all',
			'_nonce_cache_deleteindividual' => 'abc',
			'_nonce_cache_refreshindividual' => 'def',
		];

		$referer = $helper->call_get_referer();
		$this->assertIsString( $referer );
		$this->assertStringContainsString( 'page=lumiere_options', $referer );
		$this->assertStringContainsString( 'subsection=cache', $referer );
		$this->assertStringNotContainsString( 'dothis=', $referer );
		$this->assertStringNotContainsString( '_nonce_cache_deleteindividual', $referer );
	}
}
