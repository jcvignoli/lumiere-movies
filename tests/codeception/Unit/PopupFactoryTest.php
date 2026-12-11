<?php declare( strict_types = 1 );

namespace Tests\Unit;

use Lumiere\Config\Get_Options;
use Lumiere\Config\Settings_Service;
use Lumiere\Frontend\Link_Maker\No_Links;
use Lumiere\Frontend\Popups\Popup_Factory;
use Lumiere\Frontend\Popups\Popup_Film;
use Lumiere\Frontend\Popups\Popup_Movie_Search;
use Lumiere\Frontend\Popups\Popup_Person;
use ReflectionMethod;

/**
 * Unit tests for {@see \Lumiere\Frontend\Popups\Popup_Factory}.
 */
class PopupFactoryTest extends \Codeception\Test\Unit {

	/**
	 * Reset query vars before each test.
	 */
	protected function _before(): void {
		$GLOBALS['wp_options'] = [];
		$GLOBALS['wp_query_vars'] = [];
	}

	/**
	 * Test maybe_find_template() returns original path when popup query var is empty.
	 */
	public function test_maybe_find_template_returns_original_when_query_var_empty(): void {
		$factory = new Popup_Factory( new Settings_Service(), new No_Links() );
		$template_path = '/themes/twentytwentyfive/single.php';

		$this->assertSame( $template_path, $factory->maybe_find_template( $template_path ) );
	}

	/**
	 * Test maybe_find_template() returns original path when popup query var is invalid.
	 */
	public function test_maybe_find_template_returns_original_when_query_var_invalid(): void {
		$GLOBALS['wp_query_vars'][ Get_Options::LUM_POPUP_STRING ] = 'invalid_popup';
		$factory = new Popup_Factory( new Settings_Service(), new No_Links() );
		$template_path = '/themes/twentytwentyfive/single.php';

		$this->assertSame( $template_path, $factory->maybe_find_template( $template_path ) );
	}

	/**
	 * Test resolve_popup_class() maps valid Popup_Type values and returns null for invalid ones.
	 */
	public function test_resolve_popup_class_maps_enum_values(): void {
		$factory = new Popup_Factory( new Settings_Service(), new No_Links() );
		$method = new ReflectionMethod( Popup_Factory::class, 'resolve_popup_class' );

		$this->assertSame( Popup_Film::class, $method->invoke( $factory, 'film' ) );
		$this->assertSame( Popup_Movie_Search::class, $method->invoke( $factory, 'movie_search' ) );
		$this->assertSame( Popup_Person::class, $method->invoke( $factory, 'person' ) );
		$this->assertNull( $method->invoke( $factory, 'nonexistent' ) );
	}
}
