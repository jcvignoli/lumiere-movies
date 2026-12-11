<?php

declare( strict_types=1 );

namespace Tests\Support;

use Tests\Support\Helper\AcceptanceSettings;

# Class meant to test AMP (a WebDriver is needed for JS execution)

class AMPCest {

	public function _before( AcceptanceTester $I ) {
		$I->comment( Helper\Color::set( '#Code _before#', 'italic+bold+cyan' ) );
	}

	public function _after( AcceptanceTester $I ) {
		$I->comment( Helper\Color::set( '#Code _after#', 'italic+bold+cyan' ) );
	}

	/**
	 *  Login to Wordpress
	 *  Trait function to keep the cookie active
	 */
	private function login( AcceptanceTester $I ) {
		$I->login_universal( $I );
	}

	/**
	 * Helper: Select AMP plugin
	 * Make sure that AMP plugin is active
	 *
	 * @before login
	 */
	private function prepareForAmp( AcceptanceTester $I ) {
		// Activate AMP
		$I->amOnPluginsPage();
		$I->maybeActivatePlugin( 'amp' );

		// Make sure actor data is enabled
		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_DATA_MOVIE_URL );
		$I->scrollTo( '#taxodetails' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetactor_yes', '#lumiere_update_data_movie_settings' );

		// Make sure Bootstrap is active, the test is run with Bootstrap.
		$I->SwitchModalWindow( 'Bootstrap' );
		$I->waitPageLoad();
	}

	/**
	 * Helper: Make sure that Polylang plugin is active
	 * @before login
	 */
	private function prepareForPolylang( AcceptanceTester $I ) {

		// Activate Polylang.
		$I->amOnPluginsPage();
		$I->maybeActivatePlugin( 'polylang' );

		// Activate taxonomy.
		$I->amOnPage( AcceptanceSettings::LUMIERE_ADVANCED_OPTIONS_URL );
		$I->scrollTo( '#imdbwordpress_tooladminmenu' );
		$I->CustomActivateCheckbox( '#imdb_imdbtaxonomy_yes', '#update_imdbSettings' );

		// Activate director data detail.
		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_DATA_MOVIE_URL );
		$I->scrollTo( '#imdb_imdbwidgetcomposer_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbwidgetdirector_yes', '#lumiere_update_data_movie_settings' );

		// Activate director taxonomy.
		$I->amOnPage( AcceptanceSettings::LUMIERE_DATA_OPTIONS_TAXO_URL );
		$I->scrollTo( '#imdb_imdbtaxonomycomposer_yes' );
		$I->CustomActivateCheckbox( '#imdb_imdbtaxonomydirector_yes', '#lumiere_update_data_movie_settings' );
	}

	/**
	 * Check if taxonomy works with AMP
	 *
	 * @before prepareForAmp
	 */
	public function checkIfAMPworks( AcceptanceTester $I ) {

		$I->comment( 'Check if AMP page differenciation works' );

		// Check if AMP is functional and remove links -- Splitted up, since the nonce can't be detected
		$I->amOnPage( $I->getCustomBaseUrl() . AcceptanceSettings::TESTING_PAGE_BASE_URL . '?amp' );
		$I->wait( 2 );
		$I->seeElement( 'a#link-0227759.lum_link_no_popup[data-modal_window_people="0227759"][data-target="#theModal0227759"][href*="mid=0227759"][href*="&amp"]' );

		// Check if without AMP it is functional
		$I->amOnPage( $I->getCustomBaseUrl() . AcceptanceSettings::TESTING_PAGE_BASE_URL );
		$I->seeElement( 'a#link-0227759.lum_link_make_popup.lum_link_with_people[data-modal_window_people="0227759"][data-target="#theModal0227759"]' );
	}

	/**
	 * Check if AMP works with Polylang
	 *
	 * @before prepareForPolylang
	 */
	public function checkIfAMPworksWithPolylang( AcceptanceTester $I ) {

		$I->comment( 'Check if AMP page works with Polylang' );

		// Check if polylang form in taxonomy page is available
		$I->amOnPage( AcceptanceSettings::TESTING_PAGE_BASE_URL );
		$I->scrollTo( [ 'id' => 'title_Werewolf1995' ] );
		$I->waitPageLoad();
		$I->click( [ 'id' => 'link_taxo_werewolf_en_lumiere_director_tony_zarindast' ] );
		$I->waitPageLoad();
		$I->scrollTo( '.imdbelementPIC' );
		$I->seeElement( 'form#lang_form[method="get"][name="lang_form"]' );
		$I->seeInPageSource( 'Español' );
		$I->seeInPageSource( 'English' );
		$I->seeInPageSource( 'Français' );
	}
}
