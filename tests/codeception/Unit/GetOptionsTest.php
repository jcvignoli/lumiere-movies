<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Config\Get_Options;
use Lumiere\Config\Settings_Service;
use Lumiere\Enums\Popup_Type;

/**
 * Unit tests for {@see \Lumiere\Config\Get_Options}.
 */
class GetOptionsTest extends \Codeception\Test\Unit {

	protected function _before(): void {
		$GLOBALS['wp_options'] = [];
	}

	public function test_get_admin_lum_pages_returns_active_admin_routes(): void {
		$GLOBALS['wp_options'][ Get_Options::get_admin_tablename() ] = [
			'imdburlstringtaxo' => 'custom-taxo-',
		];

		$pages = Get_Options::get_admin_lum_pages( new Settings_Service() );

		$this->assertSame(
			[
				'custom-taxo-',
				Get_Options::LUM_SEARCH_ITEMS_FILE,
				Get_Options::LUM_SEARCH_ITEMS_URL_ADMIN,
			],
			$pages
		);
	}

	public function test_get_taxonomy_activated_uses_settings_service(): void {
		$GLOBALS['wp_options'][ Get_Options::get_admin_tablename() ] = [
			'imdburlstringtaxo' => 'lum-',
		];
		$GLOBALS['wp_options'][ \Lumiere\Config\Get_Options_Movie::get_data_tablename() ] = [
			'imdbtaxonomydirector' => '1',
			'imdbtaxonomygenre'    => '1',
			'imdbtaxonomyactor'    => '0',
		];

		$taxos = Get_Options::get_taxonomy_activated( new Settings_Service() );

		$this->assertSame( [ 'lum-director', 'lum-genre' ], $taxos );
	}

	public function test_get_popup_url_and_type_search_use_defaults_when_uninstalled(): void {
		$settings = new Settings_Service();

		$this->assertSame(
			'https://example.org/lumiere/film/',
			Get_Options::get_popup_url( Popup_Type::FILM, 'https://example.org', $settings )
		);
		$this->assertSame( 'MOVIE,TV', Get_Options::get_type_search( $settings ) );
	}

	public function test_showtimes_url_has_no_double_slash_after_pics(): void {
		$this->assertStringEndsWith( 'assets/pics/showtimes/', Get_Options::LUM_PICS_SHOWTIMES_URL );
		$this->assertStringNotContainsString( 'pics//showtimes', Get_Options::LUM_PICS_SHOWTIMES_URL );
	}
}
