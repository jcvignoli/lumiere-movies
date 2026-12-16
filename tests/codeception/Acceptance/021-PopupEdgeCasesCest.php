<?php

declare( strict_types = 1 );

namespace Tests\Support;

use Tests\Support\Helper\AcceptanceSettings;

/**
 * Class meant to test Popup edge cases and graceful error handling
 */
class PopupEdgeCasesCest {

	/**
	 * Run needed actions BEFORE each function
	 */
	public function _before( AcceptanceTester $I ): void {
		$I->comment( '#Code _before#' );
	}

	/**
	 * Run needed actions AFTER each function
	 */
	public function _after( AcceptanceTester $I ): void {
		$I->comment( '#Code _after#' );
	}

	/**
	 * Navigate to a popup URL with a valid HTTP Referer (required by Ban_Bots when logged out)
	 */
	private function openPopupWithReferer( AcceptanceTester $I, string $relative_path ): void {
		$url = $I->CustomGenerateNonce( $I->getCustomBaseUrl() . $relative_path, 'popup_nonce' );
		$I->amOnPage( AcceptanceSettings::TESTING_PAGE_BASE_URL );
		$I->executeJS( "window.location.href = '" . $url . "';" );
		$I->wait( 2 );
	}

	/**
	 * Verify Popup_Film handles an empty query and an invalid IMDb movie ID gracefully
	 */
	public function checkPopupFilmInvalidMid( AcceptanceTester $I ): void {
		$I->wantTo( 'Verify Popup_Film shows a friendly message for missing query and handles invalid IMDb movie ID gracefully' );

		$this->openPopupWithReferer( $I, '/en/lumiere/film/?mid=&film=' );
		$I->see( 'Could not find any IMDb movie with this query.' );

		$this->openPopupWithReferer( $I, '/en/lumiere/film/?mid=999999999' );
		$I->see( 'Could not find any IMDb movie with this query.' );
		$I->dontSee( 'Fatal error' );
	}

	/**
	 * Verify Popup_Person handles an invalid/nonexistent IMDb person ID gracefully
	 */
	public function checkPopupPersonInvalidMid( AcceptanceTester $I ): void {
		$I->wantTo( 'Verify Popup_Person shows a friendly message for an invalid IMDb person ID' );

		$this->openPopupWithReferer( $I, '/en/lumiere/person/?mid=999999999' );
		$I->see( 'Could not find any IMDb person with this query.' );
	}

	/**
	 * Verify Popup_Movie_Search handles a query with no matching movies gracefully
	 */
	public function checkPopupMovieSearchNoResults( AcceptanceTester $I ): void {
		$I->wantTo( 'Verify Popup_Movie_Search shows No results found for nonexistent movie' );

		$this->openPopupWithReferer( $I, '/en/lumiere/movie_search/?film=xyznonexistentmovie123456789' );
		$I->see( 'No results found.' );
	}
}
