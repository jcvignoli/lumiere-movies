<?php
/**
 * Admin class for displaying all Admin sections.
 *
 * @copyright (c) 2024, Lost Highway
 *
 * @version       2.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Admin;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Get_Options;
use Lumiere\Config\Settings_Service;
use Lumiere\Plugins\Logger;
use Lumiere\Admin\Cache\Cache_Files_Management;
use Lumiere\Admin\Admin_General;
use Lumiere\Admin\Copy_Templates\Detect_New_Theme;
use Lumiere\Admin\Save\Save_Options;
use Lumiere\Admin\Submenu\Cache;
use Lumiere\Admin\Submenu\Datamovie;
use Lumiere\Admin\Submenu\Dataperson;
use Lumiere\Admin\Submenu\Help;
use Lumiere\Admin\Submenu\Main;

/**
 * Display Admin Menus: Top, Left and default menus
 * Taxonomy theme pages copy class is called here
 * It is checked priorly if the user can manage options
 *
 * @see \Lumiere\Admin\Copy_Templates\Copy_Theme to copy new page template
 * @see \Lumiere\Admin\Save\Save_Options Check the $_GET to know if we need to save the submitted data
 * @see \Lumiere\Admin\Admin_Notifications
 */
class Admin_Menu {

	/**
	 * Traits
	 */
	use Admin_General;

	/**
	 * Store directories, pages
	 */
	protected string $page_cache_manage;
	protected string $page_cache_option;
	public string $page_data_movie;     /** public visibility  because utilized by templates */
	public string $page_data_movie_order;   /** public visibility  because utilized by templates */
	public string $page_data_movie_taxo;    /** public visibility  because utilized by templates */
	public string $page_data_person;    /** public visibility  because utilized by templates */
	public string $page_data_person_order;  /** public visibility  because utilized by templates */
	protected string $page_main_base;
	protected string $page_main_advanced;
	protected string $page_help;
	protected string $page_help_support;
	protected string $page_help_filters;
	protected string $page_help_faqs;
	protected string $page_help_changelog;
	protected string $page_help_compatibility;

	/**
	 * Id utilised to build functions and menu titles
	 *
	 * @var non-falsy-string
	 */
	protected string $menu_id;

	/**
	 * Used to define name of methods
	 */
	const LUMIERE_ADMIN_ID = 'lumiere';

	/**
	 * Transient name that will be used in templates to get the values passed
	 */
	const TRANSIENT_ADMIN = 'admin_template_pass_vars';

	/**
	 * Constructor
	 */
	public function __construct(
		protected readonly Logger $logger = new Logger( 'adminClass' ),
		public readonly Settings_Service $settings = new Settings_Service(),    /** public visibility because utilized by templates */
	) {

		// Build vars.
		$this->menu_id = $this->get_id() . '_options';

		// Build pages vars.
		$this->page_main_base = add_query_arg( 'page', $this->menu_id, admin_url( 'admin.php' ) );
		$this->page_main_advanced = add_query_arg(
			[
				'page' => $this->menu_id,
				'subsection' => 'advanced',
			],
			admin_url( 'admin.php' )
		);

		$page_data_movie = $this->menu_id . '_data_movie';
		$this->page_data_movie = add_query_arg( 'page', $page_data_movie, admin_url( 'admin.php' ) );
		$this->page_data_movie_order = add_query_arg(
			[
				'page' => $page_data_movie,
				'subsection' => 'order',
			],
			admin_url( 'admin.php' )
		);
		$this->page_data_movie_taxo = add_query_arg(
			[
				'page' => $page_data_movie,
				'subsection' => 'taxo',
			],
			admin_url( 'admin.php' )
		);

		$page_data_person = $this->menu_id . '_data_person';
		$this->page_data_person = add_query_arg( 'page', $page_data_person, admin_url( 'admin.php' ) );
		$this->page_data_person_order = add_query_arg(
			[
				'page' => $page_data_person,
				'subsection' => 'order',
			],
			admin_url( 'admin.php' )
		);

		$page_cache = $this->menu_id . '_cache';
		$this->page_cache_option = add_query_arg( 'page', $page_cache, admin_url( 'admin.php' ) );
		$this->page_cache_manage = add_query_arg(
			[
				'page' => $page_cache,
				'subsection' => 'manage',
			],
			admin_url( 'admin.php' )
		);

		$page_help = $this->menu_id . '_help';
		$this->page_help = add_query_arg( 'page', $page_help, admin_url( 'admin.php' ) );
		$this->page_help_support = add_query_arg(
			[
				'page' => $page_help,
				'subsection' => 'support',
			],
			admin_url( 'admin.php' )
		);
		$this->page_help_filters = add_query_arg(
			[
				'page' => $page_help,
				'subsection' => 'filters',
			],
			admin_url( 'admin.php' )
		);
		$this->page_help_faqs = add_query_arg(
			[
				'page' => $page_help,
				'subsection' => 'faqs',
			],
			admin_url( 'admin.php' )
		);
		$this->page_help_compatibility = add_query_arg(
			[
				'page' => $page_help,
				'subsection' => 'compatibility',
			],
			admin_url( 'admin.php' )
		);
		$this->page_help_changelog = add_query_arg(
			[
				'page' => $page_help,
				'subsection' => 'changelog',
			],
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Register hooks
	 * @see \Lumiere\Admin
	 */
	public function register_hooks(): void {

		/**
		 * Display notices based on
		 * (1) only in Lumiere Admin options pages
		 * (2) template checking in Detect_New_Theme class
		 * (3) any 'notice_lumiere_msg' transient is found in Admin_Notifications class
		 */
		$is_lum_admin_menu = str_contains( $this->get_current_admin_url(), $this->page_main_base );
		if ( $is_lum_admin_menu === true ) {
			add_action( 'admin_notices', fn() => Detect_New_Theme::get_notif_templates( $this->page_data_movie_taxo ), 10, 1 );
			add_action( 'admin_notices', [ '\Lumiere\Admin\Admin_Notifications', 'start' ] );
		}

		/**
		 * Update the rewrite rules if needed (automatically done if checking permalinks option page, but that's an extra)
		 */
		if ( $is_lum_admin_menu === true ) {
			apply_filters( 'lumiere_add_rewrite_rules_if_admin', '' );
		}

		/**
		 * Settings saved/reset, files deleted/refreshed
		 * Based on the $_GET and $_POSTS, the methods refreshing/saving/deleting will be processed
		 * @see Save_Options::process_headers()
		 * @since 4.0
		 */
		add_action( 'wp_loaded', fn() => ( new Save_Options( $this->page_data_movie_taxo ) )->register_hooks() );
		// if new taxo was entered and checkbox update terms is selected, run special taxo process.
		if (
			isset( $_POST['imdb_imdburlstringtaxo'] ) && strlen( sanitize_key( wp_unslash( (string) $_POST['imdb_imdburlstringtaxo'] ) ) ) > 0
			&& isset( $_POST['imdb_imdburlstringtaxo_terms'] ) && sanitize_key( wp_unslash( (string) $_POST['imdb_imdburlstringtaxo_terms'] ) ) === '1'
			&& $this->is_valid_nonce( '_nonce_main_settings', 'lumiere_nonce_main_settings' )
		) {
			add_action( 'init', fn() => ( new Save_Options( $this->page_main_advanced ) )->init_taxonomy(), 11 );
		}

		/**
		 * Copying taxonomy templates in Lumière! data taxonomy options
		 */
		if ( isset( $_GET['taxotype'] ) && isset( $_GET['_wpnonce_linkcopytaxo'] ) ) {
			check_admin_referer( 'linkcopytaxo', '_wpnonce_linkcopytaxo' );

			add_action( 'admin_init', fn() => Copy_Templates\Copy_Theme::start_copy_theme( $this->page_data_movie_taxo ) );
		}

		/**
		 * Build the menus
		 * (a) on the left, can be the WP standard (inside settings) or a bigger one if that option was selected in the admin options
		 * (b) on the top, option selected by default but can be removed in admin options
		 */
		$menu_method = $this->get_id() . '_add_left_menu';
		// @phpstan-ignore-next-line (Parameter #2 $callback of function add_action expects callable(): mixed, array{$this(Lumiere\Admin), non-falsy-string} given)
		add_action( 'admin_menu', [ $this, $menu_method ] );

		// Add Lumiere menu in WordPress top menu
		if ( $this->settings->get_admin_option( 'imdbwordpress_tooladminmenu' ) === '1' ) {
			$bar_menu_method = $this->get_id() . '_admin_add_top_menu';
			// @phpstan-ignore-next-line (Parameter #2 $callback of function add_action expects callable(): mixed, array{$this(Lumiere\Admin), non-falsy-string} given)
			add_action( 'admin_bar_menu', [ $this, $bar_menu_method ], 70 );
		}
	}

	/**
	 * Get ID
	 */
	private function get_id(): string {
		return self::LUMIERE_ADMIN_ID;
	}

	/**
	 * Get the current $GET['page'] of the current page
	 * @return string
	 */
	private function get_current_page(): string {

		$get_page = filter_input( INPUT_GET, 'page', FILTER_SANITIZE_URL );
		$current_step = $get_page !== false ? $get_page : '';
		// @phpstan-ignore argument.type (Parameter #3 $subject of function str_replace expects array<string>|string, string|null given => it can't be null, not using FILTER_NULL_ON_FAILURE flag)
		return str_replace( $this->get_id() . '_options', '', $current_step );
	}

	/**
	 * Add left admin menu
	 */
	public function lumiere_add_left_menu(): void {

		$menu_id = $this->menu_id;

		// Menu inside settings
		if (
			$this->settings->get_admin_option( 'imdbwordpress_bigmenu' ) !== null
			&& $this->settings->get_admin_option( 'imdbwordpress_bigmenu' ) === '0'
		) {

			add_options_page(
				'Lumière Options',
				'<img src="' . Get_Options::LUM_PICS_URL . 'lumiere-ico13x13.png" align="absmiddle"> Lumière',
				'manage_options',
				$menu_id,
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Data management for movies', 'lumiere-movies' ),
				esc_html__( 'Data movies', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_data_movie',
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Data management for persons', 'lumiere-movies' ),
				esc_html__( 'Data persons', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_data_person',
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Cache management options page', 'lumiere-movies' ),
				esc_html__( 'Cache', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_cache',
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Help page', 'lumiere-movies' ),
				esc_html__( 'Help', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_help',
				[ $this, 'get_admin_submenu' ],
			);

			// Left menu
		} elseif ( $this->settings->get_admin_option( 'imdbwordpress_bigmenu' ) !== null && $this->settings->get_admin_option( 'imdbwordpress_bigmenu' ) === '1' ) {

			add_menu_page(
				esc_html__( 'Lumière options page', 'lumiere-movies' ),
				esc_html__( 'Lumière', 'lumiere-movies' ),
				'manage_options',
				$menu_id,
				[ $this, 'get_admin_submenu' ],
				Get_Options::LUM_PICS_URL . 'lumiere-ico13x13.png',
				65
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Lumière main page', 'lumiere-movies' ),
				esc_html__( 'Main', 'lumiere-movies' ),
				'manage_options',
				$menu_id,
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Data management for movies', 'lumiere-movies' ),
				esc_html__( 'Data movies', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_data_movie',
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Data management for persons', 'lumiere-movies' ),
				esc_html__( 'Data persons', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_data_person',
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Cache management options page', 'lumiere-movies' ),
				esc_html__( 'Cache', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_cache',
				[ $this, 'get_admin_submenu' ],
			);
			add_submenu_page(
				$menu_id,
				esc_html__( 'Help page', 'lumiere-movies' ),
				esc_html__( 'Help', 'lumiere-movies' ),
				'manage_options',
				$menu_id . '_help',
				[ $this, 'get_admin_submenu' ],
			);
		}
	}

	/**
	 * Add top Admin menu
	 */
	public function lumiere_admin_add_top_menu( \WP_Admin_Bar $admin_bar ): void {

		$id = $this->get_id() . '_top_menu';

		$admin_bar->add_node(
			[
				'parent' => '',
				'id' => $id,
				'title' => "<img src='" . Get_Options::LUM_PICS_URL . "lumiere-ico13x13.png' width='16' height='16' />&nbsp;&nbsp;" . 'Lumière',
				'href' => $this->page_main_base,
				'meta' => [
					'title' => esc_html__( 'Lumière Menu', 'lumiere-movies' ),
				],
			]
		);

		$admin_bar->add_node(
			[
				'parent' => $id,
				'id' => $id . '_main',
				'title' => "<img src='" . Get_Options::LUM_PICS_URL . "menu/admin-main.png' width='16px' />&nbsp;&nbsp;" . esc_html__( 'Main', 'lumiere-movies' ),
				'href' => $this->page_main_base,
				'meta' => [
					'title' => esc_html__( 'Main and advanced options', 'lumiere-movies' ),
				],
			]
		);
		$admin_bar->add_node(
			[
				'parent' => $id,
				'id' => $id . '_data_movie',
				'title' => "<img src='" . Get_Options::LUM_PICS_URL . "menu/admin-data-inside-movie-items.png' width='16px' />&nbsp;&nbsp;" . esc_html__( 'Data movie', 'lumiere-movies' ),
				'href' => $this->page_data_movie,
				'meta' => [
					'title' => esc_html__( 'Data option and taxonomy for movies', 'lumiere-movies' ),
				],
			]
		);
		$admin_bar->add_node(
			[
				'parent' => $id,
				'id' => $id . '_data_person',
				'title' => "<img src='" . Get_Options::LUM_PICS_URL . "menu/admin-data-inside-person-items.png' width='16px' />&nbsp;&nbsp;" . esc_html__( 'Data person', 'lumiere-movies' ),
				'href' => $this->page_data_person,
				'meta' => [
					'title' => esc_html__( 'Data option and taxonomy for persons', 'lumiere-movies' ),
				],
			]
		);
		$admin_bar->add_node(
			[
				'parent' => $id,
				'id' => $id . '_cache',
				'title' => "<img src='" . Get_Options::LUM_PICS_URL . "menu/admin-cache.png' width='16px' />&nbsp;&nbsp;" . esc_html__( 'Cache', 'lumiere-movies' ),
				'href' => $this->page_cache_option,
				'meta' => [
					'title' => esc_html__( 'Cache options', 'lumiere-movies' ),
				],
			]
		);

		$admin_bar->add_node(
			[
				'parent' => $id,
				'id' => $id . '_help',
				'title' => "<img src='" . Get_Options::LUM_PICS_URL . "menu/admin-help.png' width='16px' />&nbsp;&nbsp;" . esc_html__( 'Help', 'lumiere-movies' ),
				'href' => $this->page_help,
				'meta' => [
					'title' => esc_html__( 'Get support and support plugin development', 'lumiere-movies' ),

				],
			]
		);
	}

	/**
	 * Get admin subclass according to the current view
	 * Classes listed in $class_need_cache need to start a cache class
	 *
	 * @return void
	 */
	public function get_admin_submenu(): void {

		$current_page = $this->get_current_page();
		$instance = match ( $current_page ) {
			'', '_main'    => new Main(),
			'_data_movie'  => new Datamovie(),
			'_data_person' => new Dataperson(),
			'_cache'       => new Cache(),
			'_help'        => new Help(),
			default        => null,
		};

		if ( $instance !== null ) {

			$instance->lum_submenu_start( new Cache_Files_Management(), wp_create_nonce( 'check_display_page' ) );

			// Signature.
			$this->include_with_vars(
				'admin-menu-signature',
				[ 'page_help_support' => $this->page_help_support ],
			);
		}
	}
}
