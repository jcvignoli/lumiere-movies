<?php

declare( strict_types = 1 );

namespace Tests\Support;

/**
 * Class meant to test Metabox / Post Sidebar Meta persistence and frontend widget rendering
 */
class MetaboxCest {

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
	 * Create a post with Lumière post meta, verify it renders the movie widget on the frontend and loads in editor
	 *
	 * @before login
	 */
	public function checkMetaboxMetaAndFrontendWidget( AcceptanceTester $I ): void {
		$I->wantTo( 'Verify Lumiere post meta renders the movie widget on frontend and appears in Gutenberg sidebar' );

		$I->dontHavePostInDatabase( [ 'post_name' => 'codeception-metabox-test' ] );

		$post_id = $I->havePostInDatabase(
			[
				'post_title'   => 'Codeception Metabox Test',
				'post_name'    => 'codeception-metabox-test',
				'post_status'  => 'publish',
				'post_type'    => 'post',
				'post_content' => 'Testing metabox persistence.',
				'meta_input'   => [
					'_lum_form_type_query'  => 'lum_movie_id',
					'_lum_movie_id_widget'  => '0816692',
					'_lum_autotitle_perpost' => '0',
				],
			]
		);

		// Verify meta is persisted in the database.
		$I->seePostMetaInDatabase(
			[
				'post_id'    => $post_id,
				'meta_key'   => '_lum_movie_id_widget',
				'meta_value' => '0816692',
			]
		);
		$I->seePostMetaInDatabase(
			[
				'post_id'    => $post_id,
				'meta_key'   => '_lum_form_type_query',
				'meta_value' => 'lum_movie_id',
			]
		);

		// Verify the frontend post renders the movie widget for Interstellar (0816692).
		$I->amOnPage( '/?p=' . (string) $post_id );
		$I->wait( 2 );
		$I->see( 'Codeception Metabox Test' );
		$I->see( 'Interstellar' );

		// Verify in edit page that the Lumière sidebar meta is loaded.
		$I->amOnPage( '/wp-admin/post.php?post=' . (string) $post_id . '&action=edit' );
		$I->waitForElement( '#wpbody, #poststuff', 10 );
		$I->seeInSource( '_lum_movie_id_widget' );
		$I->seeInSource( '0816692' );

		// Clean up test post.
		$I->dontHavePostInDatabase( [ 'ID' => $post_id ] );
	}
}
