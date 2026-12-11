<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Config\Settings_Helper;

/**
 * Unit tests for {@see \Lumiere\Config\Settings_Helper}.
 */
class SettingsHelperTest extends \Codeception\Test\Unit {

	/**
	 * Test get_nb_updates() returns a numeric string greater than 1 matching update files.
	 */
	public function test_get_nb_updates_returns_next_update_number(): void {
		$next_update = Settings_Helper::get_nb_updates();

		$this->assertMatchesRegularExpression( '/^\d+$/', $next_update );
		$this->assertGreaterThan( 1, (int) $next_update );
	}

	/**
	 * Test get_data_rows_taxo() activates only requested taxonomy keys.
	 */
	public function test_get_data_rows_taxo_sets_activated_and_inactive_keys(): void {
		$helper = new class extends Settings_Helper {
			/** @param list<string>|null $activated */
			public function call_get_data_rows_taxo( ?array $activated ): array {
				return $this->get_data_rows_taxo( $activated );
			}
		};

		$rows = $helper->call_get_data_rows_taxo( [ 'director', 'genre' ] );

		$this->assertSame( '1', $rows['imdbtaxonomydirector'] );
		$this->assertSame( '1', $rows['imdbtaxonomygenre'] );
		$this->assertSame( '0', $rows['imdbtaxonomyactor'] );
	}

	/**
	 * Test get_data_rows_widget() activates only requested widget keys.
	 */
	public function test_get_data_rows_widget_sets_activated_and_inactive_keys(): void {
		$helper = new class extends Settings_Helper {
			/** @param list<string>|null $activated */
			public function call_get_data_rows_widget( ?array $activated ): array {
				return $this->get_data_rows_widget( $activated );
			}
		};

		$rows = $helper->call_get_data_rows_widget( [ 'title', 'actor' ] );

		$this->assertSame( '1', $rows['imdbwidgettitle'] );
		$this->assertSame( '1', $rows['imdbwidgetactor'] );
		$this->assertSame( '0', $rows['imdbwidgetplot'] );
	}

	/**
	 * Test get_data_person_order(), get_data_person_activated(), and get_data_person_number().
	 */
	public function test_person_data_helpers(): void {
		$helper = new class extends Settings_Helper {
			public function call_order(): array {
				return $this->get_data_person_order();
			}
			public function call_activated(): array {
				return $this->get_data_person_activated();
			}
			public function call_number(): array {
				return $this->get_data_person_number();
			}
		};

		$order = $helper->call_order();
		$this->assertArrayHasKey( 'order', $order );
		$this->assertSame( '1', reset( $order['order'] ) );

		$activated = $helper->call_activated();
		$this->assertArrayHasKey( 'activated', $activated );
		$this->assertSame( '1', $activated['activated']['title_active'] );

		$number = $helper->call_number();
		$this->assertArrayHasKey( 'number', $number );
	}
}
