<?php
/**
 * Main options class
 * Child of Admin_Menu
 *
 * @copyright (c) 2022, Lost Highway
 *
 * @version       2.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Admin\Submenu;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Admin\Cache\Cache_Files_Management;
use Lumiere\Admin\Admin_Menu;
use Lumiere\Tools\Debug;
use Lumiere\Config\Get_Options;

/**
 * Display Main options menu
 * @since 4.0 Using templates instead of having templates here
 */
final class Main extends Admin_Menu {

	/**
	 * Pages name
	 */
	private const PAGES_NAMES = [
		'menu_first'        => 'admin-menu-first-part',
		'menu_submenu'      => 'main/admin-main-submenu',
		'main_options'      => 'main/admin-main-layout',
		'advanced_options'  => 'main/admin-main-advanced',
	];

	/**
	 * Display the options
	 *
	 * @param Cache_Files_Management $cache_mngmt_class To create cache folder if it doesn't exists
	 * @param string $nonce_token nonce created in Admin_Menu::get_admin_submenu()
	 * @see \Lumiere\Admin\Admin_Menu::call_admin_subclass() Calls this method
	 */
	protected function lum_submenu_start( Cache_Files_Management $cache_mngmt_class, string $nonce_token ): void {

		// Check the nonce, die() otherwise. In Admin_General trait.
		if ( $this->is_valid_nonce( nonce_token: $nonce_token, nonce_action: 'check_display_page' ) === false ) {
			wp_die( esc_html__( 'Invalid or missing nonce.', 'lumiere-movies' ), 'Lumière Movies', [ 'response' => 403 ] );
		}

		// First part of the menu.
		$this->include_with_vars(
			self::PAGES_NAMES['menu_first'],
			[ 'lumiere_that' => $this ], /** Add an array with vars to send in the template */
		);

		// Make sure cache folder exists and is writable
		echo '<div class="lumiere_wrap">';
		$cache_mngmt_class->lumiere_create_cache( true );
		echo '</div>';

		// Show the vars if debug is activated.
		if ( $this->settings->get_admin_option( 'imdbdebug' ) !== null && $this->settings->get_admin_option( 'imdbdebug' ) === '1' ) {
			Debug::display_lum_vars( $this->settings->get_admin_options()->to_array(), 'no_var_dump', null );
		}

		// Submenu.
		$this->include_with_vars(
			self::PAGES_NAMES['menu_submenu'],
			[
				'lum_pics_url'             => Get_Options::LUM_PICS_URL,
				'page_main_base'           => $this->page_main_base,
				'page_main_advanced'       => $this->page_main_advanced,
			],
		);

		$current_page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['page'] ) ) : '';
		$subsection = isset( $_GET['subsection'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['subsection'] ) ) : '';

		// The body.
		if (
			// Main options.
			strlen( $current_page ) > 0 && str_contains( $this->page_main_base, $current_page ) === true
			&& strlen( $subsection ) === 0

		) {
			$this->include_with_vars(
				self::PAGES_NAMES['main_options'],
				[ 'lum_pics_url' => Get_Options::LUM_PICS_URL ],
			);

		} elseif (
			// Advanced options.
			strlen( $current_page ) > 0 && str_contains( $this->page_main_advanced, $current_page ) === true
			&& $subsection === 'advanced'
		) {
			$this->include_with_vars(
				self::PAGES_NAMES['advanced_options'],
				[],
			);
		}
	}
}
