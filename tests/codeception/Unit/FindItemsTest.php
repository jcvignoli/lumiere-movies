<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Config\Settings_Service;
use Lumiere\Frontend\Post\Find_Items;

/**
 * Unit tests for {@see \Lumiere\Frontend\Post\Find_Items}.
 */
class FindItemsTest extends \Codeception\Test\Unit {

	/**
	 * Reset globals before each test.
	 */
	protected function _before(): void {
		$GLOBALS['wp_options'] = [
			'lumiere_admin_options' => [
				'imdblinkingkill'    => '1',
				'imdbseriemovies'    => 'movies',
				'imdbdebug'          => '0',
				'imdbdelayimdbrequest' => '0',
				'imdblanguage'       => 'en-US',
				'imdbapiurl'         => 'https://api.graphql.imdb.com/',
			],
			'lumiere_cache_options' => [
				'imdbphotodir' => '/tmp/lumiere/images/',
				'imdbphotoroot' => 'https://example.org/images/',
				'imdbcachedir' => '/tmp/lumiere/cache/',
				'imdbusecache' => '0',
			],
		];
		$GLOBALS['did_actions'] = [];
		$GLOBALS['is_admin'] = false;
		$GLOBALS['amp_is_request'] = false;
	}

	/**
	 * Test find_movie_imdb_id() accepts numeric bymid values and skips invalid entries.
	 */
	public function test_find_movie_imdb_id_with_bymid_and_invalid_entries(): void {
		$find_items = new Find_Items( new Settings_Service() );

		$results = $find_items->find_movie_imdb_id(
			[
				[ 'bymid' => '0133093' ],
				[ 'bymid' => 'not_digits' ],
				[ 'byname' => '' ],
				123, // @phpstan-ignore argument.type (testing invalid non-string item)
			]
		);

		$this->assertSame( [ '0133093' ], $results );
		$this->assertSame( 4, Find_Items::$nb_of_movies );
	}

	/**
	 * Test find_person_imdb_id() accepts numeric bymid values and skips invalid entries.
	 */
	public function test_find_person_imdb_id_with_bymid_and_invalid_entries(): void {
		$find_items = new Find_Items( new Settings_Service() );

		$results = $find_items->find_person_imdb_id(
			[
				[ 'bymid' => '0000206' ],
				[ 'bymid' => 'abc' ],
				[ 'byname' => '' ],
			]
		);

		$this->assertSame( [ '0000206' ], $results );
		$this->assertSame( 3, Find_Items::$nb_of_movies );
	}
}
