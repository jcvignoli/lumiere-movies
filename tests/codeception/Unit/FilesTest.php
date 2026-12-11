<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Exception;
use Lumiere\Tools\Files;
use ReflectionMethod;

/**
 * Unit tests for {@see \Lumiere\Tools\Files}.
 */
class FilesTest extends \Codeception\Test\Unit {

	/**
	 * Reset filesystem mock before each test.
	 */
	protected function _before(): void {
		$GLOBALS['wp_filesystem'] = new class {
			/** @var list<string> */
			public array $deleted = [];
			public bool $dir_exists = true;
			/** @var array<int, array{name: string}> */
			public array $entries = [];

			public function is_dir( $path ) {
				if ( $path === '/tmp/lumiere-test-dir/' ) {
					return $this->dir_exists;
				}
				return str_ends_with( (string) $path, 'subdir' );
			}
			public function dirlist( $path ) {
				return $this->entries;
			}
			public function delete( $file, $recursive = false ) {
				$this->deleted[] = $file . ( $recursive ? ':recursive' : '' );
				return true;
			}
		};
	}

	/**
	 * Test find_template_file() throws Exception when template does not exist.
	 */
	public function test_find_template_file_throws_when_missing(): void {
		$files_user = new class {
			use Files;
		};

		$method = new ReflectionMethod( $files_user, 'find_template_file' );

		$this->expectException( Exception::class );
		$method->invoke( $files_user, 'definitely-nonexistent-template-xyz' );
	}

	/**
	 * Test dir_unlink_recursive() skips when target is not a directory and deletes files/subdirs otherwise.
	 */
	public function test_dir_unlink_recursive(): void {
		$files_user = new class {
			use Files;
		};

		$GLOBALS['wp_filesystem']->dir_exists = false;
		$files_user->dir_unlink_recursive( '/tmp/lumiere-test-dir/' );
		$this->assertSame( [], $GLOBALS['wp_filesystem']->deleted );

		$GLOBALS['wp_filesystem']->dir_exists = true;
		$GLOBALS['wp_filesystem']->entries = [
			[ 'name' => 'cache-1.tmp' ],
			[ 'name' => 'subdir' ],
		];

		$files_user->dir_unlink_recursive( '/tmp/lumiere-test-dir/' );
		$this->assertSame(
			[
				'/tmp/lumiere-test-dir/cache-1.tmp',
				'/tmp/lumiere-test-dir/subdir:recursive',
			],
			$GLOBALS['wp_filesystem']->deleted
		);
	}
}
