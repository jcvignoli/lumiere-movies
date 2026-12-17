<?php
/**
 * Getting Settings and database options for Persons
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

/**
 * Settings and option helpers related to Persons.
 * If a new IMDb field is added here, it will automatically create new fields in the database and admin options.
 * IMDb fields are automatically translated if plural.
 *
 * @since 4.6 Split into Settings_Person
 * @since 4.8.2 Consolidated Settings_Person and Get_Options_Person into a single class
 * @see \Lumiere\Vendor\Imdb\Name Function and constants here are related to data coming from there
 */
final class Get_Options_Person {

	/**
	 * Name of the database option as stored in WordPress wp_options
	 */
	private const LUM_DATA_PERSON_OPTIONS = 'lumiere_data_person_options';

	/**
	 * Partial namespace of modules
	 * Used to build the full person namespace
	 * @see \Lumiere\Frontend\Popups\Popup_Person
	 */
	public const LUM_PERSON_MODULE_CLASS = '\Lumiere\Frontend\Module\Person\Person_';

	/**
	 * Internal taxonomy template path
	 */
	public const LUM_TAXO_PEOPLE_THEME = 'class/Theme/Taxonomy_People_Standard.php';

	/**
	 * Default IMDb fields with numbers selection and active by default
	 * @see \Lumiere\Config\Settings_Helper::get_data_person_activated() use LUM_DATA_PERSON_DEFAULT_ACTIVE when building the database
	 * @see \Lumiere\Config\Settings_Helper::get_data_person_number() use LUM_DATA_PERSON_DEFAULT_WITHNUMBER when building the database
	 */
	public const LUM_DATA_PERSON_DEFAULT_ACTIVE     = [ 'bio', 'nickname', 'child', 'news', 'credit', 'quote', 'title', 'pic' ];
	public const LUM_DATA_PERSON_DEFAULT_WITHNUMBER = [
		'award'        => '5',
		'credit'       => '5',
		'news'         => '5',
		'pubinterview' => '5',
		'pubmovies'    => '3',
		'pubportrayal' => '3',
		'pubprints'    => '3',
		'quotes'       => '5',
		'trivia'       => '3',
		'trademark'    => '5',
	];

	/**
	 * List of modules that have no method in Imdb\Name (but a method exists)
	 * The list removes methods from {@see Get_Options_Person::get_all_person_fields()}
	 *
	 * @see \Lumiere\Admin\Cache\Cache_Files_Management::create_people_file()
	 */
	public const LUM_DATA_PERSON_NO_METHOD = [
		'pic',          /* Never exists in Name (but it does as module), must always stay here */
		'title',        /* Never exists in Name (but it does as module), must always stay here */
		'birthname',    /* No module existing for now, and probably never */
		'name',         /* No module existing for now */
	];

	/**
	 * List of items that are not available as module but are available as methods in Imdb\Name
	 * Gather extra methods to be run when refreshing cache files
	 *
	 * @see \Lumiere\Vendor\Imdb\Name List of methods
	 * @see \Lumiere\Admin\Cache\Cache_Files_Management::create_people_file()
	 */
	public const LUM_DATA_PERSON_EXTRA_GENERATION = [
		'name',
	];

	/**
	 * Get Data options row name as in wp_options
	 *
	 * @return string
	 */
	public static function get_data_person_tablename(): string {
		return self::LUM_DATA_PERSON_OPTIONS;
	}

	/**
	 * Get People fields
	 * @see \Lumiere\Frontend\Post\Person_Factory::factory_person_items_methods()
	 * @see \Lumiere\Config\Get_Options::get_default_data_person_option()
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 */
	public static function get_all_person_fields( int $number = 1 ): array {
		return [
			'title'        => __( 'title', 'lumiere-movies' ),
			'pic'          => __( 'pic', 'lumiere-movies' ),
			'born'         => __( 'born', 'lumiere-movies' ),
			'died'         => __( 'died', 'lumiere-movies' ),
			'bio'          => __( 'biography', 'lumiere-movies' ),
			'nickname'     => _n( 'nickname', 'nicknames', $number, 'lumiere-movies' ),
			'spouse'       => _n( 'spouse', 'spouses', $number, 'lumiere-movies' ),
			'children'     => _n( 'child', 'children', $number, 'lumiere-movies' ),
			'credit'       => _n( 'credit', 'credits', $number, 'lumiere-movies' ),
			'news'         => __( 'news', 'lumiere-movies' ),
			'pubinterview' => _n( 'publicity interview', 'publicity interviews', $number, 'lumiere-movies' ),
			'pubmovies'    => _n( 'biographical movie', 'biographical movies', $number, 'lumiere-movies' ),
			'pubportrayal' => __( 'portrayal movies', 'lumiere-movies' ),
			'pubprints'    => _n( 'printed publicity', 'printed publicity', $number, 'lumiere-movies' ),
			'quotes'       => _n( 'quote', 'quotes', $number, 'lumiere-movies' ),
			'trivia'       => _n( 'trivia', 'trivias', $number, 'lumiere-movies' ),
			'trademark'    => _n( 'trademark', 'trademarks', $number, 'lumiere-movies' ),
			'award'        => _n( 'award', 'awards', $number, 'lumiere-movies' ),
			'birthname'    => __( 'birthname', 'lumiere-movies' ),
			'name'         => __( 'name', 'lumiere-movies' ),
		];
	}

	/**
	 * Get activated credit roles, translating Settings_Popup::PERSON_SUMMARY_CREDIT and Settings_Popup::PERSON_ALL_ROLES constants
	 *
	 * @see \Lumiere\Vendor\Imdb\Name::credit() must match the list
	 * @see \Lumiere\Frontend\Popups\Popup_Person implemented there
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<array-key, string>
	 */
	public static function get_all_credit_role( int $number = 1 ): array {
		return [
			'archiveFootage'     => _n( 'archive footage', 'archive footages', $number, 'lumiere-movies' ),
			'artDepartment'      => __( 'art department', 'lumiere-movies' ),
			'cinematographer'    => __( 'cinematographer', 'lumiere-movies' ),
			'costume_supervisor' => __( 'costume supervisor', 'lumiere-movies' ),
			'costume_department' => __( 'costume department', 'lumiere-movies' ),
			'director'           => __( 'director', 'lumiere-movies' ),
			'actor'              => __( 'actor', 'lumiere-movies' ),
			'actress'            => __( 'actress', 'lumiere-movies' ),
			'assistantDirector'  => __( 'assistant director', 'lumiere-movies' ),
			'editor'             => __( 'editor', 'lumiere-movies' ),
			'miscellaneous'      => __( 'miscellaneous', 'lumiere-movies' ),
			'producer'           => __( 'producer', 'lumiere-movies' ),
			'self'               => __( 'self', 'lumiere-movies' ),
			'showrunner'         => __( 'showrunner', 'lumiere-movies' ),
			'soundtrack'         => _n( 'soundtrack', 'soundtracks', $number, 'lumiere-movies' ),
			'stunts'             => __( 'stunts', 'lumiere-movies' ),
			'thanks'             => _n( 'thanks movie', 'thanks movies', $number, 'lumiere-movies' ),
			'writer'             => __( 'writer', 'lumiere-movies' ),
		];
	}

	/**
	 * Get list of comments for item details
	 * Must match list in {@see Get_Options_Person::get_all_person_fields()}
	 *
	 * @since 4.6 method added
	 *
	 * @return array<string, string>
	 */
	public static function get_items_person_details_comments(): array {
		return [
			'title'        => __( 'Display title (always activated)', 'lumiere-movies' ),
			'name'         => __( 'Display the name (always activated)', 'lumiere-movies' ),
			'pic'          => __( 'Display photography (always activated)', 'lumiere-movies' ),
			'bio'          => __( 'Display biography', 'lumiere-movies' ),
			'died'         => __( 'Display date of death', 'lumiere-movies' ),
			'born'         => __( 'Display date of birth', 'lumiere-movies' ),
			'nickname'     => __( 'Display nicknames', 'lumiere-movies' ),
			'spouse'       => __( 'Display spouses', 'lumiere-movies' ),
			'children'     => __( 'Display children', 'lumiere-movies' ),
			'credit'       => __( 'Display (a number of) movies that participated in (various categories)', 'lumiere-movies' ),
			'news'         => __( 'Display (a number of) latests news', 'lumiere-movies' ),
			'pubinterview' => __( 'Display (a number of) publicity interviews', 'lumiere-movies' ),
			'pubmovies'    => __( 'Display (a number of) biographical movies', 'lumiere-movies' ),
			'pubportrayal' => __( 'Display (a number of) portrayal movies', 'lumiere-movies' ),
			'pubprints'    => __( 'Display (a number of) printed publicity', 'lumiere-movies' ),
			'quotes'       => __( 'Display (a number of) quotes', 'lumiere-movies' ),
			'trivia'       => __( 'Display (a number of) trivias', 'lumiere-movies' ),
			'trademark'    => __( 'Display (a number of) trademarks', 'lumiere-movies' ),
			'award'        => __( 'Display (a number of) awards', 'lumiere-movies' ),
		];
	}
}
