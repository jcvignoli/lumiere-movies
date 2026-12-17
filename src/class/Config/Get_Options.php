<?php
/**
 * Getting Settings and database options
 *
 * @copyright (c) 2024, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Config;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Admin\Widget_Selection;
use Lumiere\Config\Get_Options_Movie;
use Lumiere\Config\Get_Options_Person;
use Lumiere\Config\Options\Admin_Options;
use Lumiere\Config\Options\Cache_Options;
use Lumiere\Config\Settings_Helper;
use Lumiere\Config\Settings_Service;
use Lumiere\Enums\Item_Type;
use Lumiere\Enums\Modal_Type;
use Lumiere\Enums\Popup_Type;
use Lumiere\Enums\Search_Category;
use Lumiere\Tools\Data;

// Needed vars for uninstall, fails otherwise.
// Use of defined() condition for PHPStan.
if ( ! defined( 'LUMIERE_WP_PATH' ) ) {
	require_once plugin_dir_path( dirname( __DIR__ ) ) . 'vars.php';
}

/**
 * Main plugin settings, constants, database initialization, and option helpers.
 * Helper class meant to be called anywhere, so all methods are static and public.
 *
 * @since 4.0 Moved cache folder creation to class cache tools
 * @since 4.4 Options are created only when installing/activating the plugin
 * @since 4.8.2 Consolidated Settings and Get_Options into a single class; added imdbapiurl option
 *
 * @see \Lumiere\Config\Get_Options_Movie
 * @see \Lumiere\Config\Get_Options_Person
 * @see \Lumiere\Config\Settings_Popup
 */
final class Get_Options {

	/**
	 * Name of the databases as stored in WordPress wp_options
	 */
	private const LUM_ADMIN_OPTIONS = 'lumiere_admin_options';
	private const LUM_CACHE_OPTIONS = 'lumiere_cache_options';

	/**
	 * Lumière related website URLs
	 */
	public const LUM_BLOG_PLUGIN       = 'https://www.jcvignoli.com/blog/en/lumiere-movies-wordpress-plugin';
	public const LUM_BLOG_PLUGIN_ABOUT = 'https://www.jcvignoli.com/blog/en/presentation-of-jean-claude-vignoli';
	public const LUM_WORDPRESS_URL     = 'https://wordpress.org/plugins/lumiere-movies/';
	public const LUM_GIT_URL           = 'https://github.com/jcvignoli/lumiere-movies';

	/**
	 * Admin search
	 */
	public const LUM_SEARCH_ITEMS_FILE         = 'class/admin/Search_Items.php';
	public const LUM_SEARCH_ITEMS_URL_ADMIN    = '/wp-admin/lumiere/search-items/';
	public const LUM_SEARCH_ITEMS_QUERY_STRING = 'itemsearched';

	/**
	 * Blocks manifest file (WP >= 6.8)
	 *
	 * @see \Lumiere\Core
	 * @since 4.7
	 */
	public const LUM_BLOCKS_MANIFEST = LUMIERE_WP_PATH . 'assets/blocks/blocks-manifest.php';

	/**
	 * List of active blocks (compatibility WP < 6.8)
	 *
	 * @see \Lumiere\Core
	 * @since 4.8
	 */
	public const LUM_BLOCKS_LIST = [ 'post', 'addlink', 'coming-soon', 'opensearch', 'widget-sidebar-options' ];

	/**
	 * Name of the var to look for in URL
	 *
	 * @see \Lumiere\Alteration\Rewrite_Rules
	 */
	public const LUM_POPUP_STRING = 'popup';

	/**
	 * Rules to be added in add_rewrite_rule()
	 * @see \Lumiere\Alteration\Rewrite_Rules
	 */
	public const LUM_REWRITE_RULES = [
		// Popups.
		'lumiere/([^/]+)/?'                    => 'index.php?' . self::LUM_POPUP_STRING . '=$matches[1]',
		// Popups with Polylang.
		'([a-zA-Z]{2}\|?+)/?lumiere/([^/]+)/?' => 'index.php?lang=$matches[1]&' . self::LUM_POPUP_STRING . '=$matches[2]',
	];

	/**
	 * URLs for pictures and menu images
	 */
	public const LUM_PICS_URL           = LUMIERE_WP_URL . 'assets/pics/';
	public const LUM_NOPICS_URL         = self::LUM_PICS_URL . 'no_pics.png';
	public const LUM_PICS_SHOWTIMES_URL = self::LUM_PICS_URL . 'showtimes/';

	/**
	 * URL and Path for javascripts and stylesheets
	 */
	public const LUM_JS_PATH  = LUMIERE_WP_PATH . 'assets/js/';
	public const LUM_JS_URL   = LUMIERE_WP_URL . 'assets/js/';
	public const LUM_CSS_PATH = LUMIERE_WP_PATH . 'assets/css/';
	public const LUM_CSS_URL  = LUMIERE_WP_URL . 'assets/css/';

	/**
	 * Internal taxonomy template path
	 */
	public const LUM_TAXO_ITEMS_THEME = 'class/Theme/Taxonomy_Items_Standard.php';

	/**
	 * The name of the custom meta data field used for movie auto title widget
	 * @see \Lumiere\Frontend\Widget\Widget_Frontpage::lum_get_widget()
	 * @see \Lumiere\Admin\Metabox_Selection::register_post_meta_sidebar()
	 */
	public const LUM_AUTOTITLE_METADATA_FIELD_NAME = '_lum_autotitle_perpost';

	/**
	 * URL string for taxonomy
	 */
	public const URL_STRING_TAXO = 'lumiere-';

	/**
	 * Word starting the file name of taxonomy theme
	 * @see \Lumiere\Uninstall
	 * @see \Lumiere\Admin\Copy_Templates\Copy_Theme
	 * @see \Lumiere\Admin\Copy_Templates\Detect_New_Theme
	 */
	public const LUM_THEME_TAXO_FILENAME_START = 'taxonomy-';

	/**
	 * Updates folder path.
	 */
	public const LUM_UPDATES_PATH = 'class/Updates/';

	/**
	 * Cache folder path.
	 */
	public const LUM_FOLDER_CACHE = '/cache/lumiere/';

	/**
	 * Get Admin options row name as in wp_options
	 *
	 * @return string
	 */
	public static function get_admin_tablename(): string {
		return self::LUM_ADMIN_OPTIONS;
	}

	/**
	 * Get Cache options row name as in wp_options
	 *
	 * @return string
	 */
	public static function get_cache_tablename(): string {
		return self::LUM_CACHE_OPTIONS;
	}

	/**
	 * Create database options if they don't exist
	 *
	 * @see \Lumiere\Core::lumiere_on_activation() On first plugin activation, create the options
	 * @see \Lumiere\Admin\Save\Save_Options On every reset, calling this method
	 *
	 * @since 4.4 method updated, simplifying the process
	 */
	public static function create_database_options(): void {

		// Using raw get_option() intentionally: Settings_Service wraps missing rows as empty DTOs,
		// whereas activation/reset must test whether the wp_options row itself is absent (not an array).
		$lum_admin_option = get_option( self::LUM_ADMIN_OPTIONS );
		if ( is_array( $lum_admin_option ) === false ) {
			update_option( self::LUM_ADMIN_OPTIONS, self::get_default_admin_option() );
		}

		$lum_data_movie_option = get_option( Get_Options_Movie::get_data_tablename() );
		if ( is_array( $lum_data_movie_option ) === false ) {
			update_option( Get_Options_Movie::get_data_tablename(), self::get_default_data_movie_option() );
		}

		$lum_data_person_option = get_option( Get_Options_Person::get_data_person_tablename() );
		if ( is_array( $lum_data_person_option ) === false ) {
			update_option( Get_Options_Person::get_data_person_tablename(), self::get_default_data_person_option() );
		}

		$lum_cache_option = get_option( self::LUM_CACHE_OPTIONS );
		if ( is_array( $lum_cache_option ) === false ) {
			update_option( self::LUM_CACHE_OPTIONS, self::get_default_cache_option() );
		}
	}

	/**
	 * Define all the pages of Lumiere
	 *
	 * @see \Lumiere\Admin\Admin::lumiere_execute_admin_assets()
	 *
	 * @param Settings_Service|null $settings Optional settings service instance.
	 * @return array<string>
	 */
	public static function get_admin_lum_pages( ?Settings_Service $settings = null ): array {
		$settings_service = $settings ?? new Settings_Service();
		$url_string_taxo = $settings_service->is_installed()
			? (string) $settings_service->get_admin_option( 'imdburlstringtaxo', self::URL_STRING_TAXO )
			: self::URL_STRING_TAXO;
		return [
			$url_string_taxo,
			self::LUM_SEARCH_ITEMS_FILE, // For accessing the search in clicking a link (ie gutenberg).
			self::LUM_SEARCH_ITEMS_URL_ADMIN, // For accessing the search in URL lumiere/search.
		];
	}

	/**
	 * Get an array of the taxonomy in use in the form of taxonomy
	 *
	 * @see \Lumiere\Tools\Data::lumiere_array_key_exists_wildcard() Check if a string exists in array using a wildcard
	 *
	 * @param Settings_Service|null $settings Optional settings service instance.
	 * @return array<int, string>
	 * @phpstan-return array<array-key, string>
	 */
	public static function get_taxonomy_activated( ?Settings_Service $settings = null ): array {
		$settings_service = $settings ?? new Settings_Service();
		$imdb_data_values = $settings_service->get_movie_options()->to_array();
		$url_string_taxo = (string) $settings_service->get_admin_option( 'imdburlstringtaxo', self::URL_STRING_TAXO );
		$all_tax_array = Data::lumiere_array_key_exists_wildcard( $imdb_data_values, 'imdbtaxonomy*', 'key-value' );
		$taxonomy_full_name = [];
		foreach ( $all_tax_array as $option => $activated ) {
			if ( $activated !== '1' ) {
				continue;
			}
			$taxonomy_item = is_string( $option ) ? str_replace( 'imdbtaxonomy', '', $option ) : '';
			$taxonomy_full_name[] = $url_string_taxo . $taxonomy_item;
		}
		return $taxonomy_full_name;
	}

	/**
	 * Get the current Lumière version
	 * @return string
	 */
	public static function get_lumiere_version(): string {
		return lumiere_get_version();
	}

	/**
	 * Get an array of available selection for type of search
	 * The 'value' column must include either movie or person in _X_, and end with 'id' if it is id related.
	 * Used for the inner posts, ie 'By movie id' => 'lum_movie_id'
	 *
	 * @since 4.6.1
	 * @return array<array<string, string>>
	 */
	public static function get_lum_all_type_search(): array {
		return [
			[
				'label' => ucwords( __( 'By movie ID', 'lumiere-movies' ) ),
				'value' => 'lum_movie_id',
			],
			[
				'label' => ucwords( __( 'By movie title', 'lumiere-movies' ) ),
				'value' => 'lum_movie_title',
			],
			[
				'label' => ucwords( __( 'By person name', 'lumiere-movies' ) ),
				'value' => 'lum_person_name',
			],
			[
				'label' => ucwords( __( 'By person ID', 'lumiere-movies' ) ),
				'value' => 'lum_person_id',
			],
		];
	}

	/**
	 * Get an array of available selection for type of search => for widget
	 * Adds '_widget' to the name of the 'value' in first column
	 * Used for the widgets, => ie '_lum_movie_id_widget' => [ 'movie', 'bymid' ]
	 *
	 * @since 4.6.1
	 * @see \Lumiere\Frontend\Widget\Widget_Frontpage::lum_get_widget()
	 * @return array<string, array<int, string>>
	 */
	public static function get_lum_all_type_search_widget(): array {
		$array = [];
		foreach ( self::get_lum_all_type_search() as $value ) {
			$value_array = explode( '_', $value['value'] );
			$col1 = isset( $value_array[1] ) ? Item_Type::from_string( $value_array[1] )->value : '';
			$col2 = isset( $value_array[2] ) && str_contains( $value_array[2], 'id' ) ? 'bymid' : 'byname';
			$array[ '_' . $value['value'] . '_widget' ] = [ $col1, $col2 ];
		}
		return $array;
	}

	/**
	 * Get an array of available selection for type of search => for metabox
	 * Adds '_widget' to the name of the 'value' in the second column
	 * Used for the metaboxes (blocks and metabox) widgets => ie 'By movie id' => '_lum_movie_id_widget'
	 *
	 * @since 4.6.1
	 * @see \Lumiere\Admin\Metabox_Selection::register_post_meta_sidebar()
	 * @return array<string,string>
	 */
	public static function get_lum_all_type_search_metabox(): array {
		$array = [];
		foreach ( self::get_lum_all_type_search() as $value ) {
			$array[ $value['label'] ] = '_' . $value['value'] . '_widget';
		}
		return $array;
	}

	/**
	 * Retrieve selected type of search in admin
	 *
	 * @since 4.8 using enum instead of parent constant
	 *
	 * @param Settings_Service|null $settings Optional settings service instance.
	 * @return string
	 * @see \Lumiere\Vendor\Imdb\TitleSearch For the options
	 */
	public static function get_type_search( ?Settings_Service $settings = null ): string {
		$settings_service = $settings ?? new Settings_Service();
		$category_key = (string) $settings_service->get_admin_option( 'imdbseriemovies' );
		$search_cat = Search_Category::from_key( $category_key );
		return $search_cat->value;
	}

	/**
	 * Build the URLs for popups
	 *
	 * @since 4.4 method added
	 *
	 * @param string|Popup_Type|Item_Type $type_url
	 * @phpstan-param string|Popup_Type|Item_Type $type_url Type of URL we want to get
	 * @param string $domain_url OPTIONAL: Full URL of the domain, usually passed with site_url()
	 * @param Settings_Service|null $settings Optional settings service instance.
	 * @return string
	 */
	public static function get_popup_url( string|Popup_Type|Item_Type $type_url, string $domain_url = '', ?Settings_Service $settings = null ): string {
		$settings_service = $settings ?? new Settings_Service();
		$popup_slug = (string) $settings_service->get_admin_option( 'imdburlpopups' );
		if ( $type_url instanceof Popup_Type ) {
			$popup_type_val = $type_url->value;
		} elseif ( $type_url instanceof Item_Type ) {
			$popup_type_val = $type_url === Item_Type::MOVIE ? Popup_Type::FILM->value : Popup_Type::PERSON->value;
		} else {
			$popup_type_val = Popup_Type::from_key( $type_url )->value;
		}
		return $domain_url . $popup_slug . $popup_type_val . '/';
	}

	/**
	 * Get ADMIN vars for javascript
	 * Used in wp_add_inline_script() function
	 *
	 * @see \Lumiere\Admin\Admin::lumiere_execute_admin_assets() Include the vars
	 * @since 4.8 added is_widget_block_active which detects if Lumière block widget is added (used in sidebar.js block)
	 *
	 * @param Settings_Service|null $settings Optional settings service instance.
	 * @return string The full javascript piece to be included
	 */
	public static function get_scripts_admin_vars( ?Settings_Service $settings = null ): string {
		$settings_service = $settings ?? new Settings_Service();
		$scripts_admin_vars = wp_json_encode(
			[
				'lum_path'                   => LUMIERE_WP_URL,
				'wordpress_path'             => site_url(),
				'admin_movie_search_url'     => self::LUM_SEARCH_ITEMS_URL_ADMIN,
				'admin_movie_search_qstring' => self::LUM_SEARCH_ITEMS_QUERY_STRING,
				'ico80'                      => LUMIERE_WP_URL . 'assets/pics/lumiere-ico-noir80x80.png',
				'popupLarg'                  => $settings_service->get_admin_option( 'imdbpopuplarg' ),
				'popupLong'                  => $settings_service->get_admin_option( 'imdbpopuplong' ),
				'select_type_search'         => self::get_lum_all_type_search(),
				'auto_title_field_name'      => self::LUM_AUTOTITLE_METADATA_FIELD_NAME,
				'auto_title_activated'       => $settings_service->get_admin_option( 'imdbautopostwidget' ),
				'is_widget_block_active'     => Widget_Selection::lumiere_block_widget_isactive( Widget_Selection::BLOCK_WIDGET_NAME ),
			]
		);
		return $scripts_admin_vars !== false ? 'const lumiere_admin_vars = ' . $scripts_admin_vars : '';
	}

	/**
	 * Get FRONTEND vars for javascript
	 * @see \Lumiere\Frontend\Frontend::frontpage_execute_assets() Include the vars
	 * Used in wp_add_inline_script() function
	 * @since 4.6.2 added polylang filter, that ensure the links take into account Polylang /lang if Polylang is active
	 *
	 * @param Settings_Service|null $settings Optional settings service instance.
	 * @return string The full javascript piece to be included
	 */
	public static function get_scripts_frontend_vars( ?Settings_Service $settings = null ): string {
		$settings_service = $settings ?? new Settings_Service();
		$urlpopup_film = apply_filters( 'lumiere_polylang_rewrite_url_with_lang', self::get_popup_url( Popup_Type::FILM, site_url(), $settings_service ) );
		$urlpopup_person = apply_filters( 'lumiere_polylang_rewrite_url_with_lang', self::get_popup_url( Popup_Type::PERSON, site_url(), $settings_service ) );
		$scripts_vars = wp_json_encode(
			[
				'lum_path'            => LUMIERE_WP_URL,
				'urlpopup_film'       => $urlpopup_film,
				'urlpopup_person'     => $urlpopup_person,
				'popup_border_colour' => $settings_service->get_admin_option( 'imdbpopuptheme' ),
				'popupLarg'           => $settings_service->get_admin_option( 'imdbpopuplarg' ),
				'popupLong'           => $settings_service->get_admin_option( 'imdbpopuplong' ),
			]
		);
		return $scripts_vars !== false ? 'const lumiere_vars = ' . $scripts_vars : '';
	}

	/**
	 * Return default ADMIN options
	 *
	 * @return array<string, mixed>
	 */
	private static function get_default_admin_option(): array {
		$wp_debug_log = defined( 'WP_DEBUG_LOG' ) ? constant( 'WP_DEBUG_LOG' ) : false;
		/** @phpstan-ignore function.impossibleType */
		$debug_path = is_string( $wp_debug_log )
			? ( str_starts_with( $wp_debug_log, '/' ) ? $wp_debug_log : ABSPATH . $wp_debug_log )
			: WP_CONTENT_DIR . '/debug.log';

		// Convert the current language to something that can be used later, from "US-EN" to "US_EN".
		$lang = str_replace( '-', '_', get_bloginfo( 'language' ) );

		$imdb_admin_options = array_merge(
			Admin_Options::get_defaults(),
			[
				'imdbpluginpath'         => LUMIERE_WP_PATH,
				'imdburlstringtaxo'      => self::URL_STRING_TAXO,
				'imdblanguage'           => $lang,
				'imdbdebuglogpath'       => $debug_path,
				'imdbpopup_modal_window' => Modal_Type::BOOTSTRAP->value,
				'imdbHowManyUpdates'     => Settings_Helper::get_nb_updates(),
			]
		);

		$imdb_admin_options['imdbplugindirectory'] = get_site_url() . ( Admin_Options::get_defaults()['imdbplugindirectory_partial'] ?? '/wp-content/plugins/lumiere-movies/' );

		return $imdb_admin_options;
	}

	/**
	 * Return default CACHE options
	 *
	 * @return array<string, string>
	 */
	private static function get_default_cache_option(): array {
		return array_merge(
			Cache_Options::get_defaults(),
			[
				'imdbcachedir_partial' => self::LUM_FOLDER_CACHE,
				'imdbcachedir'         => WP_CONTENT_DIR . self::LUM_FOLDER_CACHE,
				'imdbphotoroot'        => WP_CONTENT_DIR . self::LUM_FOLDER_CACHE . 'images/',
				'imdbphotodir'         => content_url() . self::LUM_FOLDER_CACHE . 'images/',
			]
		);
	}

	/**
	 * Return default DATA Movies options
	 *
	 * @since 4.4 Totally rewritten and automatized
	 * @see Settings_Helper::get_data_rows_taxo()
	 * @see Settings_Helper::get_data_rows_withnumbers()
	 * @see Settings_Helper::get_data_rows_widget()
	 * @see Settings_Helper::get_data_rows_imdbwidgetorder()
	 *
	 * @return array<string, string|array<string, string>>
	 */
	private static function get_default_data_movie_option(): array {
		return array_merge(
			Settings_Helper::get_data_rows_widget( Get_Options_Movie::LUM_DATA_DEFAULT_WIDGET_ACTIVE ),
			Settings_Helper::get_data_rows_imdbwidgetorder(),
			Settings_Helper::get_data_rows_taxo( Get_Options_Movie::LUM_DATA_DEFAULT_TAXO_ACTIVE ),
			Settings_Helper::get_data_rows_withnumbers( Get_Options_Movie::LUM_DATA_DEFAULT_WITHNUMBER ),
		);
	}

	/**
	 * Return default DATA Person options
	 *
	 * @since 4.6 new
	 * @see Settings_Helper::get_data_person_order()
	 * @see Settings_Helper::get_data_person_activated()
	 * @see Settings_Helper::get_data_person_number()
	 *
	 * @return array<string, array<string, string>>
	 */
	private static function get_default_data_person_option(): array {
		return [
			...Settings_Helper::get_data_person_order(),
			...Settings_Helper::get_data_person_activated(),
			...Settings_Helper::get_data_person_number(),
		];
	}
}
