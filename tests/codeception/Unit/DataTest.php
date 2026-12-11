<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Tools\Data;

/**
 * Unit tests for {@see \Lumiere\Tools\Data}.
 */
class DataTest extends \Codeception\Test\Unit {

	/**
	 * Test lumiere_name_htmlize() converts spaces, escapes ampersands, and truncates long strings.
	 */
	public function test_lumiere_name_htmlize(): void {
		$this->assertSame( 'Star+Wars', Data::lumiere_name_htmlize( 'Star Wars' ) );
		$this->assertSame( 'Tom+&amp;+Jerry', Data::lumiere_name_htmlize( 'Tom & Jerry' ) );
		$this->assertSame( '&#123;Test', Data::lumiere_name_htmlize( '&#123;Test' ) );

		$long_title = str_repeat( 'a', 150 );
		$this->assertSame( 100, strlen( Data::lumiere_name_htmlize( $long_title ) ) );
	}

	/**
	 * Test lumiere_array_key_exists_wildcard() with key list and key-value modes.
	 */
	public function test_lumiere_array_key_exists_wildcard(): void {
		$input = [
			'imdbtaxonomyactor'    => '1',
			'imdbtaxonomydirector' => '0',
			'imdbwidgetplot'       => '1',
		];

		$keys = Data::lumiere_array_key_exists_wildcard( $input, 'imdbtaxonomy*' );
		$this->assertSame( [ 'imdbtaxonomyactor', 'imdbtaxonomydirector' ], array_values( $keys ) );

		$key_values = Data::lumiere_array_key_exists_wildcard( $input, 'IMDBTAXONOMY*', 'key-value' );
		$this->assertSame(
			[
				'imdbtaxonomyactor'    => '1',
				'imdbtaxonomydirector' => '0',
			],
			$key_values
		);

		$this->assertSame( [], Data::lumiere_array_key_exists_wildcard( $input, 'nonexistent*' ) );
	}

	/**
	 * Test get_current_classname() extracts short class name or returns fallback.
	 */
	public function test_get_current_classname(): void {
		$this->assertSame( 'Data', Data::get_current_classname( Data::class ) );
		/** @phpstan-ignore argument.type (intentionally testing non-namespaced fallback) */
		$this->assertSame( 'unknowClass', Data::get_current_classname( 'PlainClass' ) );
	}

	/**
	 * Test array_contains_term() matches terms including URL special characters.
	 */
	public function test_array_contains_term(): void {
		$patterns = [ 'movie?id=', 'person&tab=' ];

		$this->assertTrue( Data::array_contains_term( $patterns, 'https://example.org/movie?id=123' ) );
		$this->assertTrue( Data::array_contains_term( $patterns, 'https://example.org/?person&tab=bio' ) );
		$this->assertFalse( Data::array_contains_term( $patterns, 'https://example.org/about' ) );
	}

	/**
	 * Test array_multiassoc_swap_values() swaps two existing keys and preserves others.
	 */
	public function test_array_multiassoc_swap_values(): void {
		$input = [
			'first'  => 'one',
			'second' => 'two',
			'third'  => 'three',
		];

		$swapped = Data::array_multiassoc_swap_values( $input, 'first', 'third' );
		$this->assertSame(
			[
				'third'  => 'one',
				'second' => 'two',
				'first'  => 'three',
			],
			$swapped
		);

		// Missing key returns original array unchanged.
		$this->assertSame( $input, Data::array_multiassoc_swap_values( $input, 'first', 'missing' ) );
	}

	/**
	 * Test mb_ucfirst() uppercases multibyte first character.
	 */
	public function test_mb_ucfirst(): void {
		$this->assertSame( 'Été', Data::mb_ucfirst( 'été' ) );
		$this->assertSame( 'Lumiere', Data::mb_ucfirst( 'lumiere' ) );
		$this->assertSame( '', Data::mb_ucfirst( '' ) );
	}
}
