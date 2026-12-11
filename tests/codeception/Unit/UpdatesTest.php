<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Config\Settings_Helper;
use Lumiere\Config\Settings_Service;
use Lumiere\Updates;

/**
 * Unit tests for {@see \Lumiere\Updates}.
 */
class UpdatesTest extends \Codeception\Test\Unit {

	/**
	 * Reset globals before each test.
	 */
	protected function _before(): void {
		$GLOBALS['wp_options'] = [];
		$GLOBALS['wp_transients'] = [];
	}

	/**
	 * Test run_update_options() exits early when update lock transient is active.
	 */
	public function test_run_update_options_exits_when_locked(): void {
		$GLOBALS['wp_transients']['lum_update_started'] = 'locked';
		$GLOBALS['wp_options']['lumiere_admin_options'] = [ 'imdbHowManyUpdates' => '1' ];

		$updates = new Updates();
		$updates->run_update_options();

		$this->assertSame( 'locked', $GLOBALS['wp_transients']['lum_update_started'] );
	}

	/**
	 * Test run_update_options() exits without setting lock when already up-to-date.
	 */
	public function test_run_update_options_exits_when_already_up_to_date(): void {
		$latest = Settings_Helper::get_nb_updates();
		$GLOBALS['wp_options']['lumiere_admin_options'] = [ 'imdbHowManyUpdates' => $latest ];

		$updates = new Updates();
		$updates->run_update_options();

		$this->assertArrayNotHasKey( 'lum_update_started', $GLOBALS['wp_transients'] );
	}

	/**
	 * Test lumiere_add_options() handles missing args, existing keys, and new keys.
	 */
	public function test_lumiere_add_options(): void {
		$updates = new class extends Updates {
			public function call_add_options( ?string $option_array = null, ?string $option_key = null, mixed $option_value = null ): bool {
				return $this->lumiere_add_options( $option_array, $option_key, $option_value );
			}
		};

		$this->assertFalse( $updates->call_add_options( null, 'key', 'val' ) );
		$this->assertFalse( $updates->call_add_options( 'lumiere_admin_options', null, 'val' ) );

		$GLOBALS['wp_options']['lumiere_admin_options'] = [ 'existing_key' => 'old' ];

		$this->assertFalse( $updates->call_add_options( 'lumiere_admin_options', 'existing_key', 'new' ) );
		$this->assertSame( 'old', $GLOBALS['wp_options']['lumiere_admin_options']['existing_key'] );

		$this->assertTrue( $updates->call_add_options( 'lumiere_admin_options', 'new_key', 'new_val' ) );
		$this->assertSame( 'new_val', $GLOBALS['wp_options']['lumiere_admin_options']['new_key'] );
	}
}
