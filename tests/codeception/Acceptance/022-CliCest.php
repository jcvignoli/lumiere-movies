<?php

declare( strict_types = 1 );

namespace Tests\Support;

use Codeception\Module\Cli;
use Codeception\Scenario;

/**
 * Class meant to test WP-CLI Lumière commands
 */
class CliCest {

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
	 * Verify `wp lum` lists available subcommands
	 */
	public function checkWpCliLumBase( AcceptanceTester $I, Cli $shell, Scenario $scenario ): void {
		$wp_path = $I->getCustomBasePath();
		if ( ! is_dir( $wp_path . '/wp-content' ) ) {
			$scenario->skip( 'Local WP path is not available.' );
		}

		$I->wantTo( 'Verify wp lum command lists available subcommands' );
		$shell->runShellCommand( 'wp --path=' . escapeshellarg( $wp_path ) . ' lum' );
		$shell->seeResultCodeIs( 0 );
		$shell->seeInShellOutput( 'The WP-CLI for Lumière WordPress Plugin is active. Available subcommands:' );
		$shell->seeInShellOutput( 'update_options' );
		$shell->seeInShellOutput( 'copy_taxo' );
	}

	/**
	 * Verify `wp lum update_options` updates an option and restores it
	 */
	public function checkWpCliUpdateOptions( AcceptanceTester $I, Cli $shell, Scenario $scenario ): void {
		$wp_path = $I->getCustomBasePath();
		if ( ! is_dir( $wp_path . '/wp-content' ) ) {
			$scenario->skip( 'Local WP path is not available.' );
		}

		$I->wantTo( 'Verify wp lum update_options updates admin options and restores original value' );

		// Enable imdbdebug via WP-CLI.
		$shell->runShellCommand( 'wp --path=' . escapeshellarg( $wp_path ) . ' lum update_options admin --imdbdebug=1' );
		$shell->seeResultCodeIs( 0 );
		$shell->seeInShellOutput( 'Updated option "imdbdebug" => 1' );
		$shell->seeInShellOutput( 'Lumière options updated successfully.' );

		// Restore imdbdebug back to 0.
		$shell->runShellCommand( 'wp --path=' . escapeshellarg( $wp_path ) . ' lum update_options admin --imdbdebug=0' );
		$shell->seeResultCodeIs( 0 );
		$shell->seeInShellOutput( 'Updated option "imdbdebug" => 0' );
		$shell->seeInShellOutput( 'Lumière options updated successfully.' );
	}

	/**
	 * Verify `wp lum copy_taxo` copies a taxonomy template to the theme directory
	 */
	public function checkWpCliCopyTaxo( AcceptanceTester $I, Cli $shell, Scenario $scenario ): void {
		$wp_path = $I->getCustomBasePath();
		if ( ! is_dir( $wp_path . '/wp-content' ) ) {
			$scenario->skip( 'Local WP path is not available.' );
		}

		$I->wantTo( 'Verify wp lum copy_taxo copies genre template successfully' );
		$shell->runShellCommand( 'wp --path=' . escapeshellarg( $wp_path ) . ' lum copy_taxo movies --template=genre' );
		$shell->seeResultCodeIs( 0 );
		$shell->seeInShellOutput( 'was copied successfully.' );
	}
}
