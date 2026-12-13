<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Config\Options\Admin_Options;
use Lumiere\Config\Options\Cache_Options;
use Lumiere\Config\Options\Movie_Options;
use Lumiere\Config\Options\Person_Options;

/**
 * Unit tests for typed Option DTO classes.
 *
 * @see \Lumiere\Config\Options\Admin_Options
 * @see \Lumiere\Config\Options\Cache_Options
 * @see \Lumiere\Config\Options\Movie_Options
 * @see \Lumiere\Config\Options\Person_Options
 */
class OptionsDtoTest extends \Codeception\Test\Unit {

	/**
	 * Verify Admin_Options hydration, typed property access, ArrayAccess, and round-trip serialization.
	 */
	public function test_admin_options_round_trip(): void {
		$raw = [
			'imdburlstringtaxo'  => 'lumiere-',
			'imdbdebug'          => '1',
			'imdbHowManyUpdates' => 25,
			'legacy_extra_key'   => 'extra_value',
		];

		$dto = Admin_Options::from_array( $raw );

		$this->assertFalse( $dto->is_empty() );
		$this->assertSame( 'lumiere-', $dto->imdburlstringtaxo );
		$this->assertSame( '1', $dto->imdbdebug );
		$this->assertSame( '25', $dto->imdbHowManyUpdates );
		$this->assertNull( $dto->imdbapiurl );
		$this->assertTrue( $dto->has( 'imdbdebug' ) );
		$this->assertTrue( $dto->has( 'legacy_extra_key' ) );
		$this->assertFalse( $dto->has( 'imdbapiurl' ) );
		$this->assertSame( 'extra_value', $dto->get( 'legacy_extra_key' ) );
		$this->assertEquals(
			[
				'imdburlstringtaxo'  => 'lumiere-',
				'imdbdebug'          => '1',
				'imdbHowManyUpdates' => '25',
				'legacy_extra_key'   => 'extra_value',
			],
			$dto->to_array()
		);

		$dto->remove( 'imdbdebug' );
		$dto->remove( 'imdbHowManyUpdates' );
		$dto->remove( 'legacy_extra_key' );
		$this->assertNull( $dto->imdbdebug );
		$this->assertSame( [ 'imdburlstringtaxo' => 'lumiere-' ], $dto->to_array() );
	}

	/**
	 * Verify Cache_Options empty state and direct property mutation.
	 */
	public function test_cache_options_empty_and_mutation(): void {
		$dto = Cache_Options::from_array( [] );

		$this->assertTrue( $dto->is_empty() );
		$this->assertSame( [], $dto->to_array() );

		$dto->imdbusecache = '1';
		$this->assertFalse( $dto->is_empty() );
		$this->assertSame( [ 'imdbusecache' => '1' ], $dto->to_array() );
	}

	/**
	 * Verify Movie_Options supports both typed properties and dynamic widget/taxonomy keys.
	 */
	public function test_movie_options_typed_and_dynamic_keys(): void {
		$raw = [
			'imdbwidgetdirector' => '1',
			'imdbwidgetorder'    => [ 'title' => '0', 'director' => '1' ],
			'imdbwidgetcustom'   => '1',
		];

		$dto = Movie_Options::from_array( $raw );

		$this->assertSame( '1', $dto->imdbwidgetdirector );
		$this->assertSame( [ 'title' => '0', 'director' => '1' ], $dto->imdbwidgetorder );
		$this->assertSame( '1', $dto->get( 'imdbwidgetcustom' ) );
		$this->assertEquals( $raw, $dto->to_array() );
	}

	/**
	 * Verify Person_Options nested arrays (order, activated, number).
	 */
	public function test_person_options_nested_arrays(): void {
		$raw = [
			'order'     => [ 'title' => '1', 'bio' => '2' ],
			'activated' => [ 'title_active' => '1', 'bio_active' => '1' ],
			'number'    => [ 'award_number' => '5' ],
		];

		$dto = Person_Options::from_array( $raw );

		$this->assertFalse( $dto->is_empty() );
		$this->assertSame( '1', $dto->order['title'] );
		$this->assertSame( '1', $dto->activated['bio_active'] );
		$this->assertSame( '5', $dto->number['award_number'] );
		$this->assertEquals( $raw, $dto->to_array() );
	}
}
