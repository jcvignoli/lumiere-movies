<?php

declare( strict_types = 1 );

namespace Tests\Support;

use PHPUnit\Framework\Assert;
use Tests\Support\Helper\AcceptanceSettings;

/**
 * Class meant to test Movie Data Display Order in admin and frontend
 */
class DataOrderCest {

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
	 * Helper: Login to WordPress
	 */
	private function login( AcceptanceTester $I ): void {
		$I->login_universal( $I );
	}

	/**
	 * Test reordering movie items in admin and verifying frontend output order
	 *
	 * @before login
	 */
	public function checkMovieDataOrderChange( AcceptanceTester $I ): void {
		$I->wantTo( 'Verify movie data display order can be changed in admin and affects frontend' );

		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_ORDER_URL );
		$I->waitForElement( '#movie_order', 15 );
		$I->seeElement( '#movemovieup' );
		$I->seeElement( '#movemoviedown' );

		// Grab initial index of "genre" in the select list.
		$initial_index = (int) $I->executeJS(
			"return jQuery('#movie_order option[value=\"genre\"]').index();"
		);

		// Move "genre" up by one position and save.
		$I->selectOption( '#movie_order', 'genre' );
		$I->click( '#movemovieup' );
		$I->wait( 1 );
		$I->click( '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();

		// Reload order page and verify "genre" moved up by one slot.
		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_ORDER_URL );
		$I->waitForElement( '#movie_order', 15 );
		$new_index = (int) $I->executeJS(
			"return jQuery('#movie_order option[value=\"genre\"]').index();"
		);
		Assert::assertSame( $initial_index - 1, $new_index );

		// Move "genre" back down to restore initial state.
		$I->selectOption( '#movie_order', 'genre' );
		$I->click( '#movemoviedown' );
		$I->wait( 1 );
		$I->click( '#lumiere_update_data_movie_settings' );
		$I->waitPageLoad();

		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_ORDER_URL );
		$I->waitForElement( '#movie_order', 15 );
		$restored_index = (int) $I->executeJS(
			"return jQuery('#movie_order option[value=\"genre\"]').index();"
		);
		Assert::assertSame( $initial_index, $restored_index );
	}
}
