<?php
/**
 * Getting Settings and database options for Movies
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
 * Movie settings and option helpers.
 * If a new IMDb field is added here, it will automatically create new fields in the database and admin options.
 * IMDb fields are automatically translated if plural.
 *
 * @since 4.5 Split into Settings_Movie
 * @since 4.8.2 Consolidated Settings_Movie and Get_Options_Movie into a single class
 * @see \Lumiere\Vendor\Imdb\Title Function and constants here are related to data coming from there
 */
final class Get_Options_Movie {

	/**
	 * Name of the database option as stored in WordPress wp_options
	 */
	private const LUM_DATA_MOVIE_OPTIONS = 'lumiere_data_options';

	/**
	 * Partial namespace of movie modules
	 * Used to build the full film namespace
	 * @see \Lumiere\Frontend\Popups\Popup_Film
	 */
	public const LUM_FILM_MODULE_CLASS = '\Lumiere\Frontend\Module\Movie\Movie_';

	/**
	 * Default IMDb fields when creating DATA_OPTIONS
	 *
	 * @see \Lumiere\Config\Get_Options::get_default_data_movie_option()
	 * @see \Lumiere\Config\Settings_Helper::get_data_rows_withnumbers()
	 */
	public const LUM_DATA_DEFAULT_TAXO_ACTIVE   = [ 'director', 'genre' ];
	public const LUM_DATA_DEFAULT_WITHNUMBER    = [
		'actor'       => '10',
		'alsoknow'    => '5',
		'connection'  => '3',
		'goof'        => '3',
		'plot'        => '3',
		'producer'    => '10',
		'quote'       => '3',
		'soundtrack'  => '10',
		'tagline'     => '1',
		'trailer'     => '5',
		'trivia'      => '3',
		'writer'      => '10',
	];
	public const LUM_DATA_DEFAULT_WIDGET_ACTIVE = [ 'title', 'pic', 'actor', 'connection', 'director', 'genre', 'goof', 'plot', 'tagline', 'writer' ];

	/**
	 * List of modules that have no method in Imdb\Title
	 *
	 * @see \Lumiere\Admin\Cache\Cache_Files_Management::create_movie_file()
	 */
	public const LUM_DATA_MOVIE_NO_METHOD = [
		'pic',          /* local module, this doesn't exist in Title */
		'source',       /* doesn't exist in Title */
		'actor',        /* must be replaced by cast(), actor() is no method in Title */
	];

	/**
	 * List of items that are not available as module but are available as methods in Imdb\Title
	 *
	 * @see \Lumiere\Vendor\Imdb\Title List of methods
	 * @see \Lumiere\Admin\Cache\Cache_Files_Management::create_movie_file()
	 */
	public const LUM_DATA_MOVIE_EXTRA_GENERATION = [
		'votes',        /* There is no module named this, but we want it */
		'cast',         /* Replaces "actor" */
		'video',        /* There is no module named this, but we want it */
	];

	/**
	 * Get Data options row name as in wp_options
	 *
	 * @return string
	 */
	public static function get_data_tablename(): string {
		return self::LUM_DATA_MOVIE_OPTIONS;
	}

	/**
	 * Get all type items (taxo+non taxo)
	 *
	 * @since 4.4 method added
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 */
	public static function get_all_fields( int $number = 1 ): array {
		return [
			...self::get_list_non_taxo_items( $number ),
			...self::get_list_people_taxo( $number ),
			...self::get_list_items_taxo( $number ),
		];
	}

	/**
	 * Get the type items elements that are used for taxonomy
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 * @phpstan-return array{ 'country': string, 'genre':string, 'keyword':string, 'language':string }
	 */
	public static function get_list_items_taxo( int $number = 1 ): array {
		return [
			'country'  => _n( 'country', 'countries', $number, 'lumiere-movies' ),
			'language' => _n( 'language', 'language', $number, 'lumiere-movies' ),
			'genre'    => _n( 'genre', 'genres', $number, 'lumiere-movies' ),
			'keyword'  => _n( 'keyword', 'keywords', $number, 'lumiere-movies' ),
		];
	}

	/**
	 * Get all types of items elements
	 * @see \Lumiere\Admin\Cache\Cache_Files_Management::create_movie_file() use this to refresh the cache
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 */
	public static function get_list_all_items( int $number = 1 ): array {
		return self::get_all_fields( $number );
	}

	/**
	 * Get All taxonomy types: all people and items elements that are used for taxonomy
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 */
	public static function get_list_fields_taxo( int $number = 1 ): array {
		return [
			...self::get_list_people_taxo( $number ),
			...self::get_list_items_taxo( $number ),
		];
	}

	/**
	 * Get all categories of connected movies
	 *
	 * @since 4.4 method added
	 * @see \Lumiere\Vendor\Imdb\Title::connection() List of connection categories
	 * @return array<string, string>
	 */
	public static function get_list_connect_cat(): array {
		return [
			'featuredIn' => __( 'Featured in', 'lumiere-movies' ),
			'follows'    => __( 'Follows', 'lumiere-movies' ),
			'followedBy' => __( 'Followed by', 'lumiere-movies' ),
			'remakeOf'   => __( 'Remake of', 'lumiere-movies' ),
		];
	}

	/**
	 * Get all categories of goofs
	 *
	 * @since 4.4 method added
	 * @see \Lumiere\Vendor\Imdb\Title::goof() List of goof categories
	 * @return array<string, string>
	 */
	public static function get_list_goof_cat(): array {
		return [
			'continuity'                => __( 'continuity', 'lumiere-movies' ),
			'factualError'              => __( 'factual error', 'lumiere-movies' ),
			'notAGoof'                  => __( 'not a goof', 'lumiere-movies' ),
			'revealingMistake'          => __( 'revealing mistake', 'lumiere-movies' ),
			'miscellaneous'             => __( 'miscellaneous', 'lumiere-movies' ),
			'anachronism'               => __( 'anachronism', 'lumiere-movies' ),
			'audioVisualUnsynchronized' => __( 'audio visual unsynchronized', 'lumiere-movies' ),
			'crewOrEquipmentVisible'    => __( 'stuff visible', 'lumiere-movies' ),
			'errorInGeography'          => __( 'error in geography', 'lumiere-movies' ),
			'plotHole'                  => __( 'plot hole', 'lumiere-movies' ),
			'boomMicVisible'            => __( 'boom mic visible', 'lumiere-movies' ),
			'characterError'            => __( 'character error', 'lumiere-movies' ),
		];
	}

	/**
	 * Get all categories of trivias
	 *
	 * @since 4.5 method added
	 * @see \Lumiere\Vendor\Imdb\Title::trivia() List of trivia categories
	 * @return array<string, string>
	 */
	public static function get_list_trivia_cat(): array {
		return [
			'uncategorized'     => __( 'uncategorized', 'lumiere-movies' ),
			'cameo'             => __( 'cameo', 'lumiere-movies' ),
			'directorTrademark' => __( 'director trademark', 'lumiere-movies' ),
			'actorTrademark'    => __( 'actor trademark', 'lumiere-movies' ),
		];
	}

	/**
	 * Get all items non-taxonomy
	 *
	 * @since 4.6 method added
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 * @phpstan-return array{ 'extSites':string,'prodCompany':string, 'rating':string,'runtime':string, 'source':string, 'year':string, 'title': string, 'pic':string, 'alsoknow': string, 'connection':string, 'goof': string, 'plot':string, 'quote':string, 'soundtrack':string, 'tagline':string, 'trailer':string, 'trivia': string }
	 */
	public static function get_list_non_taxo_items( int $number = 1 ): array {
		return [
			'title'       => _n( 'title', 'titles', $number, 'lumiere-movies' ),
			'pic'         => _n( 'pic', 'pics', $number, 'lumiere-movies' ),
			'runtime'     => __( 'runtime', 'lumiere-movies' ),                                           /* always singular */
			'alsoknow'    => __( 'also known as', 'lumiere-movies' ),                                     /* always singular */
			'rating'      => _n( 'rating', 'ratings', $number, 'lumiere-movies' ),
			'prodCompany' => _n( 'production company', 'production companies', $number, 'lumiere-movies' ),
			'connection'  => _n( 'related movie', 'related movies', $number, 'lumiere-movies' ),          /* @since 4.4 added */
			'goof'        => _n( 'goof', 'goofs', $number, 'lumiere-movies' ),
			'quote'       => _n( 'quote', 'quotes', $number, 'lumiere-movies' ),                          /* @since 4.4 back in use */
			'tagline'     => _n( 'tagline', 'taglines', $number, 'lumiere-movies' ),
			'plot'        => _n( 'plot', 'plots', $number, 'lumiere-movies' ),
			'trailer'     => _n( 'trailer', 'trailers', $number, 'lumiere-movies' ),
			'soundtrack'  => _n( 'soundtrack', 'soundtracks', $number, 'lumiere-movies' ),
			'extSites'    => _n( 'official website', 'official websites', $number, 'lumiere-movies' ),
			'source'      => _n( 'source', 'sources', $number, 'lumiere-movies' ),
			'year'        => __( 'year of release', 'lumiere-movies' ),                                   /* always singular */
			'trivia'      => _n( 'trivia', 'trivias', $number, 'lumiere-movies' ),
		];
	}

	/**
	 * Get all elements (people and items) that can take numbers as options
	 * Find all {@see self::LUM_DATA_DEFAULT_WITHNUMBER} available in {@see self::get_all_fields()}
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 * @phpstan-return array{actor?: string, alsoknow?: string, connection?: string, goof?: string, plot?: string, producer?: string, quote?: string, soundtrack?: string, tagline?: string, trailer?: string, trivia?: string, writer?: string}
	 */
	public static function get_items_with_numbers( int $number = 1 ): array {
		$list_all = self::get_all_fields( $number );
		$list_elements_with_numbers = [];
		$list_keys_with_numbers = array_keys( self::LUM_DATA_DEFAULT_WITHNUMBER );
		foreach ( $list_all as $element => $translation ) {
			if ( in_array( $element, $list_keys_with_numbers, true ) ) {
				$list_elements_with_numbers[ $element ] = $translation;
			}
		}
		return $list_elements_with_numbers;
	}

	/**
	 * Get the type of people elements that are used for taxonomy
	 * All items in type people are actually taxonomy
	 *
	 * @param int $number Optional: a number to turn into plural if needed
	 * @return array<string, string>
	 * @phpstan-return array{ 'actor': string, 'composer': string, 'cinematographer':string, 'director':string, 'producer':string, 'writer':string }
	 */
	public static function get_list_people_taxo( int $number = 1 ): array {
		return [
			'director'        => _n( 'director', 'directors', $number, 'lumiere-movies' ),
			'actor'           => _n( 'actor', 'actors', $number, 'lumiere-movies' ),
			'cinematographer' => _n( 'cinematographer', 'cinematographers', $number, 'lumiere-movies' ),
			'composer'        => _n( 'composer', 'composers', $number, 'lumiere-movies' ),
			'writer'          => _n( 'writer', 'writers', $number, 'lumiere-movies' ),
			'producer'        => _n( 'producer', 'producers', $number, 'lumiere-movies' ),
		];
	}

	/**
	 * Define the list of data comments displayed in admin data options
	 *
	 * @since 4.6 method added
	 *
	 * @return array<string, string>
	 */
	public static function get_items_details_comments(): array {
		return [
			'actor'           => __( 'Display (a number of) actors', 'lumiere-movies' ),
			'alsoknow'        => __( 'Display (a number of) alternative movie names and in other languages', 'lumiere-movies' ),
			'composer'        => __( 'Display composer', 'lumiere-movies' ),
			'connection'      => __( 'Display (a number of) related movies', 'lumiere-movies' ),
			'country'         => __( 'Display country', 'lumiere-movies' ),
			'cinematographer' => __( 'Display cinematographers', 'lumiere-movies' ),
			'director'        => __( 'Display directors', 'lumiere-movies' ),
			'genre'           => __( 'Display genre', 'lumiere-movies' ),
			'goof'            => __( 'Display (a number of) goofs (per category limit)', 'lumiere-movies' ),
			'keyword'         => __( 'Display keywords', 'lumiere-movies' ),
			'language'        => __( 'Display languages', 'lumiere-movies' ),
			'extSites'        => __( 'Display official websites', 'lumiere-movies' ),
			'pic'             => __( 'Display the main poster', 'lumiere-movies' ),
			'plot'            => __( 'Display plots. This field may require much size in your page.', 'lumiere-movies' ),
			'producer'        => __( 'Display (a number of) producers', 'lumiere-movies' ),
			'prodCompany'     => __( 'Display the production companies', 'lumiere-movies' ),
			'quote'           => __( 'Display (a number of) quotes', 'lumiere-movies' ),
			'rating'          => __( 'Display rating', 'lumiere-movies' ),
			'runtime'         => __( 'Display the runtime', 'lumiere-movies' ),
			'soundtrack'      => __( 'Display (a number of) soundtracks', 'lumiere-movies' ),
			'source'          => __( 'Display IMDb website source of the movie', 'lumiere-movies' ),
			'tagline'         => __( 'Display (a number of) taglines', 'lumiere-movies' ),
			'title'           => __( 'Display the title', 'lumiere-movies' ),
			'trailer'         => __( 'Display (a number of) trailers', 'lumiere-movies' ),
			'trivia'          => __( 'Display (a number of) trivias (per category limit)', 'lumiere-movies' ),
			'writer'          => __( 'Display writers', 'lumiere-movies' ),
			'year'            => __( 'Display release year. The release year will appear next to the movie title into brackets', 'lumiere-movies' ),
		];
	}
}
