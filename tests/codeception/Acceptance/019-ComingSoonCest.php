<?php

declare( strict_types = 1 );

namespace Tests\Support;

/**
 * Class meant to test the Coming Soon Gutenberg block and calendar rendering
 */
class ComingSoonCest {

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
	 * Create a post containing the lumiere/coming-soon block and verify it renders properly on the frontend
	 *
	 * @before login
	 */
	public function checkComingSoonBlockRenders( AcceptanceTester $I ): void {
		$I->wantTo( 'Verify that the lumiere/coming-soon block renders upcoming movies without errors' );

		$I->dontHavePostInDatabase( [ 'post_name' => 'codeception-coming-soon-test' ] );

		$post_id = $I->havePostInDatabase(
			[
				'post_title'   => 'Codeception Coming Soon Test',
				'post_name'    => 'codeception-coming-soon-test',
				'post_status'  => 'publish',
				'post_type'    => 'post',
				'post_content' => '<!-- wp:lumiere/coming-soon {"region":"us","type":"MOVIE","startDateOverride":0,"endDateOverride":30} /-->',
			]
		);

		$I->amOnPage( '/?p=' . (string) $post_id );
		$I->wait( 2 );
		$I->see( 'Codeception Coming Soon Test' );
		$I->seeElement( '.lum_calendar_date' );
		$I->seeElement( '.lum_calendar_container' );
		$I->seeElement( '.lum_calendar_contained_title' );
		$I->seeElement( '.lum_calendar_contained_title a[data-modal_window_filmid]' );
		$I->dontSee( 'Unable to load upcoming movies' );

		// Clean up test post.
		$I->dontHavePostInDatabase( [ 'ID' => $post_id ] );
	}
}
