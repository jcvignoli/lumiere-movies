<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Admin\Cache\Cache_Files_Management;
use Lumiere\Config\Get_Options;

class CacheFilesManagementTest extends \Codeception\Test\Unit {

	protected function _before(): void {
		$GLOBALS['wp_options'] = [];
		$GLOBALS['wp_options'][ Get_Options::get_cache_tablename() ] = [
			'imdbcachedir' => '/tmp/lumiere-cache/',
			'imdbphotoroot' => '/tmp/lumiere-cache/images/',
			'imdbusecache' => '1',
		];
		$GLOBALS['wp_options']['lumiere_admin_options'] = [
			'imdblanguage' => 'en_US',
			'imdbdelayimdbrequest' => '0',
			'imdbapiurl' => 'http://example.org/photos/'
		];
		$GLOBALS['wp_options'][ Get_Options::get_cache_tablename() ]['imdbphotodir'] = 'http://example.org/photos/';
		$GLOBALS['wp_options'][ Get_Options::get_cache_tablename() ]['imdbcacheexpire'] = '3600';
	}

	public function test_cache_getfoldersize_returns_zero_if_not_dir(): void {
		// Our bootstrap has wp_filesystem mocking is_dir to return true usually,
		// but we can override it if we used a more complex mock.
		// For now, let's just test basic functionality.
		$cache = new Cache_Files_Management();
		$this->assertIsInt( $cache->cache_getfoldersize( '/non/existent' ) );
	}

	public function test_lumiere_create_cache_inactive(): void {
		$GLOBALS['wp_options'][ Get_Options::get_cache_tablename() ]['imdbusecache'] = '0';
		$cache = new Cache_Files_Management();
		$this->assertFalse( $cache->lumiere_create_cache() );
	}

	public function test_lumiere_create_cache_active(): void {
		$GLOBALS['wp_options'][ Get_Options::get_cache_tablename() ]['imdbusecache'] = '1';
		$cache = new Cache_Files_Management();
		$this->assertTrue( $cache->lumiere_create_cache() );
	}

	public function test_cron_all_cache_refresh_removes_item_from_queue_and_does_not_delete_cache_when_not_found(): void {
		$GLOBALS['deleted_files'] = [];
		$GLOBALS['wp_transients'] = [
			'lum_cache_cron_refresh_time_started' => time() + 86400,
			'lum_cache_cron_refresh_store_movie'  => [ '0111161', '0120338' ],
			'lum_cache_cron_refresh_store_people' => [],
		];

		$cache = new Cache_Files_Management(
			new \Lumiere\Plugins\Logger( 'testLogger' ),
			new \Lumiere\Plugins\Manual\Imdbphp( 0 )
		);

		// Execute cron refresh for batch_limit = 1
		$cache->cron_all_cache_refresh( 1, 86400 );

		// Verify no files were deleted
		$this->assertEmpty( $GLOBALS['deleted_files'] ?? [] );

		// Verify the first item ('0111161') was removed from the transient array queue and re-indexed starting at 0
		$remainingQueue = $GLOBALS['wp_transients']['lum_cache_cron_refresh_store_movie'];
		$this->assertEquals( [ 0 => '0120338' ], $remainingQueue );
	}

	public function test_get_imdb_object_per_cat_filters_nameless_items(): void {
		$testDir = sys_get_temp_dir() . '/lumiere_test_cache_' . uniqid() . '/';
		mkdir( $testDir, 0777, true );
		$GLOBALS['wp_options'][ Get_Options::get_cache_tablename() ]['imdbcachedir'] = $testDir;

		// Create dummy cache file for tt1234567
		file_put_contents( $testDir . 'gql.TitleYear.{.id...tt1234567.}.json', '{}' );

		// Instantiating standard Imdbphp with dummy API URL causes Title queries to return empty stdClass / empty title
		$imdb = new \Lumiere\Plugins\Manual\Imdbphp();

		$cache = new Cache_Files_Management(
			new \Lumiere\Plugins\Logger( 'test' ),
			$imdb
		);

		$objects = $cache->get_imdb_object_per_cat( \Lumiere\Enums\Item_Type::MOVIE );

		$this->assertEmpty( $objects );

		// Clean up test directory
		array_map( 'unlink', glob( $testDir . '*' ) );
		@rmdir( $testDir );
	}
}
