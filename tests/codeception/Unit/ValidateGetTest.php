<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Exception;
use Lumiere\Config\Get_Options;
use Lumiere\Tools\Validate_Get;

/**
 * Unit tests for {@see \Lumiere\Tools\Validate_Get}.
 */
class ValidateGetTest extends \Codeception\Test\Unit {

	/**
	 * Test sanitize_url() throws an Exception for unknown query keys.
	 */
	public function test_sanitize_url_throws_exception_on_unknown_key(): void {
		$this->expectException( Exception::class );
		Validate_Get::sanitize_url( 'unknown_malicious_key' );
	}

	/**
	 * Test sanitize_url() returns null for all allowed keys when no GET input is present in CLI.
	 */
	public function test_sanitize_url_returns_null_when_input_missing_for_valid_keys(): void {
		$valid_keys = [
			'film',
			'mid',
			'info',
			'info_person',
			'tag_lang',
			'submit_lang',
			Get_Options::LUM_SEARCH_ITEMS_QUERY_STRING,
		];

		foreach ( $valid_keys as $key ) {
			$this->assertNull( Validate_Get::sanitize_url( $key ) );
		}
	}
}
