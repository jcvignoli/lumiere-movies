<?php declare( strict_types=1 );

namespace Tests\Support;

use Tests\Support\Helper\AcceptanceSettings;

# Class meant to test activation/deactivation of Data details (a WebDriver is needed for JS execution)

class DataDetailsCest {

	public function _before( AcceptanceTester $I ) {
		$I->comment( Helper\Color::set( '#Code _before#', 'italic+bold+cyan' ) );

	}

	public function _after( AcceptanceTester $I ) {
		$I->comment( Helper\Color::set( '#Code _after#', 'italic+bold+cyan' ) );
	}

	/**
	 * Login to Wordpress
	 * Trait function to keep the cookie active
	 */
	private function login( AcceptanceTester $I ) {
		$I->login_universal( $I );
	}

	/**
	 * Select Highslide
	 * Make sure that Highslide modal window is selected
	 *
	 * @before login
	 */
	private function highslide( AcceptanceTester $I ) {
		// Make sure Highslide is active, following tests are run with Highslide
		$I->SwitchModalWindow( 'Highslide' );
	}
	
	/**
	 * Disable debug if enabled
	 *
	 * @before login
	 */
	private function disableDebug( AcceptanceTester $I ) {
		$I->amOnPage( AcceptanceSettings::LUMIERE_ADVANCED_OPTIONS_URL );
		$I->scrollTo( '#imdb_imdbdebug_yes', 0, -100 );
		$I->CustomDisableCheckbox( '#imdb_imdbdebug_yes', '#lumiere_update_main_settings' );
		$I->waitPageLoad();
	}

	/**
	 * Check if data details deactivation works
	 *
	 * @before login
	 * @before highslide
	 * @before disableDebug
	 */
	public function checkDataDeactivation( AcceptanceTester $I ) {

		$I->comment( Helper\Color::set( 'Check that deactivated data details are not seen', 'italic+bold+cyan' ) );

		// Activate $item in 'what to display'
		# first row
		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_DATA_MOVIE_URL );
		$I->scrollTo( '#taxodetails' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetactor_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#taxodetails' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetalsoknow_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#taxodetails' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetcinematographer_yes', '#lumiere_update_data_movie_settings' );
		# second row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetcomposer_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetcountry_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetdirector_yes', '#lumiere_update_data_movie_settings' );
		# third row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetgenre_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetgoof_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetkeyword_yes', '#lumiere_update_data_movie_settings' );
		# fourth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetdirector_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetlanguage_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetdirector_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetextSites_yes', '#lumiere_update_data_movie_settings' );
		# fifth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetkeyword_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetplot_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetkeyword_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetproducer_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetkeyword_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetprodCompany_yes', '#lumiere_update_data_movie_settings' );
		# sixth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetquote_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetrating_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetconnection_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		# seventh row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetquote_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetruntime_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetquote_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetsoundtrack_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetquote_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetsource_yes', '#lumiere_update_data_movie_settings' );
		# eighth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetruntime_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgettagline_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetruntime_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgettrailer_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetruntime_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgettrivia_yes', '#lumiere_update_data_movie_settings' );
		# ninth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgettagline_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetwriter_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgettagline_yes' );
		$I->CustomDisableCheckbox( '#imdb_imdbwidgetyear_yes', '#lumiere_update_data_movie_settings' );

		// See if data is not available
		$I->comment( Helper\Color::set( 'Check if data is available', 'italic+bold+cyan' ) );
		$I->waitPageLoad();
		$I->amOnPage( AcceptanceSettings::TESTING_PAGE_BASE_URL );
		$I->waitPageLoad();
		$I->dontSee( 'Directors' );
		$I->dontSee( 'Countries' );
		$I->dontSee( 'Actors' );
		$I->dontSee( 'Cinematographers' );
		$I->dontSee( 'Rating' );
		$I->dontSee( 'Language' );
		$I->dontSee( 'Genre' );
		$I->dontsee( 'Runtime' );
		$I->dontsee( 'minutes' );
		$I->dontSee( 'Writers' );
		$I->dontSee( 'Production company' );
		$I->dontSee( 'Trivia', '.entry-content' );
		$I->dontSee( 'Producers' );
		$I->dontSee( 'Keywords' );
		$I->dontSee( 'sword and fantasy' );
		$I->dontSee( 'Production companies' );
		$I->dontSee( 'Plots' );
		$I->dontSee( 'continent of Westeros' );
		$I->dontSee( 'where yet another monolith is found' );
		$I->dontSee( 'Taglines' );
		$I->dontSee( 'Winter is coming' );
		$I->dontSee( 'Barry Lyndon (Argentina)' );
		$I->dontSee( 'Also known as' );
		$I->dontSee( 'Game of Thrones (Argentina)' );
		$I->dontSee( 'Composer' );
		$I->dontSee( 'Stanley Kubrick Tribute (A clip is shown.)' ); // connected movies
		$I->dontSee( 'uncategorized: For the car wreck, director Tony Zarindast ' ); // trivias
		$I->dontSee( 'factual error: The full moon is shown occurring for' ); // goofs
		$I->dontSee( 'Ramin Djawadi' );
		$I->dontSee( 'Soundtracks' );
		$I->dontSeeInSource( 'György Ligeti</a>, Lux aeterna (1966) Music by' );
		$I->dontSeeInSource( 'data-modal_window_people="0509893" data-target="#theModal0509893" id="link-0509893" title="Open a new window with IMDb informations for György Ligeti">György Ligeti</a>' );
		$I->dontSee( 'Trailers' );
		$I->dontSee( 'Main title (uncredited) Written and Performed by Ramin Djawadi' );
		$I->dontSee( 'Official websites' );
		$I->dontSee( 'Official Facebook, Official Instagram, Official Site' );
		$I->dontSee( 'Bighead Littlehead' );
		$I->dontSee( 'Grok! Television' );
		$I->dontSee( '1 episode in 2011' );
		$I->dontSee( 'Jane Espenson' );
		$I->dontSee( 'Seven Kingdoms' );
		$I->dontSee( 'votes' );
		$I->dontSee( 'D.B. Weiss' );
		$I->dontSee( 'Theon Greyjoy' );
		$I->dontSee( 'Alfie Allen' );
		$I->dontSee( 'United Kingdom' );
		$I->dontSee( 'Matt Shakman' );
		$I->dontSee( 'Goofs' );
		$I->dontSee( 'throughout the film' );
		$I->dontSee( 'Barry joins the British Army to fight in the' );

		// Titles are displayed even if everything is deactivated.
		$I->see( 'Werewolf' );
		$I->see( 'Game of Thrones' );
		$I->see( '2001: A Space Odyssey' );
	}

	/**
	 * Check if data details activation works
	 *
	 * @before login
	 */
	public function checkDataActivation( AcceptanceTester $I ) {

		$I->comment( Helper\Color::set( 'Check that activated data details are seen', 'italic+bold+cyan' ) );

		// Activate $item in 'what to display'
		// FillField have no effect (no submit), just checking that the field actually exists.
		# first row
		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_DATA_MOVIE_URL );
		$I->scrollTo( '#taxodetails' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetactor_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetactornumber', '10' );
		$I->waitPageLoad();
		$I->scrollTo( '#taxodetails' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetalsoknow_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetalsoknownumber', '10' );
		$I->waitPageLoad();
		$I->scrollTo( '#taxodetails' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetcinematographer_yes', '#lumiere_update_data_movie_settings' );
		# second row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetcomposer_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetcountry_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetdirector_yes', '#lumiere_update_data_movie_settings' );
		# third row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetcomposer_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetgenre_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetcomposer_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetgoof_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetkeyword_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetgoofnumber', '2' );
		# fourth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetlanguage_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetactor_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetextSites_yes', '#lumiere_update_data_movie_settings' );
		# fifth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetkeyword_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetplot_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetkeyword_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetproducer_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetplotnumber', '5' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetkeyword_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetprodCompany_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetproducernumber', '3' );
		# sixth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetquote_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetrating_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetquotenumber', '2' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetconnection_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetconnectionnumber', '10' );
		# seventh row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetruntime_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetsoundtrack_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgetsoundtracknumber', '3' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetplot_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetsource_yes', '#lumiere_update_data_movie_settings' );
		# eighth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetquote_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgettagline_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgettaglinenumber', '5' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetquote_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgettrailer_yes', '#lumiere_update_data_movie_settings' );
		$I->fillField( '#imdb_imdbwidgettrailernumber', '2' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgetquote_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgettrivia_yes', '#lumiere_update_data_movie_settings' );
		# ninth row
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgettagline_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetwriter_yes', '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();
		$I->scrollTo( '#imdb_imdbwidgettagline_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetyear_yes', '#lumiere_update_data_movie_settings' );

		// See if data is available
		$I->comment( Helper\Color::set( 'Check if data is available', 'italic+bold+cyan' ) );
		$I->waitPageLoad();
		$I->amOnPage( AcceptanceSettings::TESTING_PAGE_BASE_URL );
		$I->waitPageLoad();
		$I->see( 'Directors' );
		$I->see( 'Countries' );
		$I->see( 'Actors' );
		$I->see( 'Cinematographers' );
		$I->see( 'Game of Thrones' );
		$I->see( '2011' );
		$I->see( 'Rating' );
		$I->see( 'Language' );
		$I->see( 'Genre' );
		$I->see( 'Writers' );
		$I->see( 'Producers' );
		$I->see( 'Production company' );
		$I->see( 'Trivia', '.entry-content' );
		$I->see( 'Keywords' );
		$I->see( 'sword and fantasy' );
		$I->see( 'Production companies' );
		$I->see( 'Plots' );
		$I->see( 'continent of Westeros' );
		$I->see( 'where yet another monolith is found' );
		$I->see( 'Taglines' );
		$I->see( 'Winter is coming' );
		$I->see( 'Also known as' );
		$I->see( 'Game Of Thrones (Argentina)' );
		$I->see( 'Composer' );
		$I->see( 'Stanley Kubrick Tribute (A clip is shown.)' ); // connected movies
		$I->see( 'uncategorized: For the car wreck, director Tony Zarindast ' ); // trivias
		$I->see( 'factual error: The full moon is shown occurring for' ); // goofs
		$I->see( 'Runtime' );
		$I->see( 'minutes' );
		$I->see( 'Barry Lyndon (Argentina)' );
		$I->see( 'Ramin Djawadi' );
		$I->see( 'Soundtracks' );
		$I->seeInSource( 'György Ligeti</a>, Lux aeterna (1966) Music by' );
		$I->seeInSource( 'data-modal_window_people="0509893" data-target="#theModal0509893" id="link-0509893" title="Open a new window with IMDb informations for György Ligeti">György Ligeti</a>' );
		$I->see( 'Trailers' );
		$I->see( 'Main title (uncredited) Written and Performed by Ramin Djawadi' );
		$I->see( 'Official websites' );
		$I->see( 'Official Facebook, Official Instagram, Official Site' );
		$I->see( 'Bighead Littlehead' );
		$I->see( 'Grok! Television' );
		$I->see( '1 episode in 2011' );
		$I->see( 'Jane Espenson' );
		$I->see( 'Seven Kingdoms' );
		$I->see( 'votes' );
		$I->see( 'D.B. Weiss' );
		$I->see( 'Theon Greyjoy' );
		$I->see( 'Alfie Allen' );
		$I->see( 'United Kingdom' );
		$I->see( 'Matt Shakman' );
		$I->see( 'Goofs' );
		$I->see( 'throughout the film' );
		$I->see( 'Barry joins the British Army to fight in the' );
	}
}
