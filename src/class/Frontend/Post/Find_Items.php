<?php
/**
 * Class for displaying movies data.
 *
 * @copyright (c) 2024, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Frontend\Post;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Settings_Service;
use Lumiere\Frontend\Post\Front_Parser;

/**
 * Find items
 * Look for movies and persons
 *
 * @since 4.6 new class, method find_movie_imdb_id() was extracted from Front_Parser class, method find_person_imdb_id() was created
 */
final class Find_Items extends Front_Parser {

	/**
	 * Singleton: Make sure events are runned once in this class
	 *
	 * @var bool $movie_run_once
	 */
	private bool $movie_run_once = false;

	/**
	 * Keep track of the number of movies called
	 * Static public property meant to be called from another class
	 */
	public static int $nb_of_movies = 0;

	/**
	 * Constructor
	 */
	public function __construct(
		protected Settings_Service $settings,
	) {
		parent::__construct( settings: $this->settings );
	}

	/**
	 * Search movies: if title is provied, search its imdbid; use directly imdbid otherwise
	 * Is a hook declared in {@see \Lumiere\Frontend\Frontend::__construct()}
	 *
	 * @since 4.3.2 method created
	 * @since 4.4 An array of movies's name without ['bymid'] can be passed
	 *
	 * @param array<array-key, array<string, string>|string> $films_array Th
	 * @phpstan-param array<array{bymid?: string, byname?: string}|string> $films_array
	 * @return list<string> Array of results of imdbids
	 */
	public function find_movie_imdb_id( array $films_array ): array {

		self::$nb_of_movies = count( $films_array );
		$movies_found = [];

		// Using singleton to display only once.
		if ( $this->movie_run_once === false ) {
			$this->logger->debug( '[Front_Parser] Using the link maker class: ' . str_replace( 'Lumiere\Link_Maker\\', '', get_class( $this->link_maker ) ) );
			$this->logger->debug( '[Front_Parser] The following plugins compatible with Lumière! are in use: [' . join( ', ', array_keys( $this->plugins_classes_active ) ) . ']' );
			$this->movie_run_once = true;
		}

		for ( $i = 0; $i < self::$nb_of_movies; $i++ ) {
			$film_item = $films_array[ $i ];

			// A movie's ID was passed, which is a numeric-string.
			if ( is_array( $film_item ) && isset( $film_item['bymid'] ) && ctype_digit( $film_item['bymid'] ) ) {
				$movies_found[] = esc_html( strval( $film_item['bymid'] ) );
				$this->logger->debug( '[Find_Items] Storing IMDb ID: *' . $movies_found[0] . '*' );
				continue;
				// A movie's title was provided
			} elseif ( is_array( $film_item ) && isset( $film_item['byname'] ) ) {
				$movie_name = strtolower( $film_item['byname'] );
				$this->logger->debug( '[Find_Items] ' . ucfirst( 'The following "' . esc_html( $this->settings->get_admin_option( 'imdbseriemovies' ) ) ) . '" title provided: ' . esc_html( $movie_name ) );
				// If ['byname'] is not provided, assume a movie's name was in the array (string in the loop)
			} elseif ( is_string( $film_item ) ) {
				$movie_name = strtolower( $film_item );
				$this->logger->debug( '[Find_Items] ' . ucfirst( 'The following "' . esc_html( $this->settings->get_admin_option( 'imdbseriemovies' ) ) ) . '" title provided: ' . esc_html( $movie_name ) );
			} else {
				$this->logger->debug( '[Find_Items] Invalid IMDb ID or title provided, aborting' );
				continue;
			}

			$this->logger->debug( '[Find_Items] Searching ' . esc_html( $movie_name ) );

			/** @var \Lumiere\Plugins\Manual\Imdbphp $imdb_plugin */
			$imdb_plugin = $this->plugins_classes_active['imdbphp'];
			$results = strlen( $movie_name ) > 0
				? $imdb_plugin->search_movie_title( $movie_name, $this->logger )
				: null;

			// No results were found in imdbphp query.
			if ( ! isset( $results[0] ) ) {
				$this->logger->info( '[Find_Items] No ' . ucfirst( esc_html( $this->settings->get_admin_option( 'imdbseriemovies' ) ) ) . ' found for ' . esc_html( $movie_name ) . ', aborting.' );
				continue;
			}

			// Get the first result from the search
			$movies_found[] = esc_html( $results[0]['imdbid'] );
			$this->logger->debug( '[Find_Items] IMDb ID found: *' . $results[0]['imdbid'] . '*' );

		}
		return $movies_found;
	}

	/**
	 * Search persons: if name is provied, search its id; use directly id otherwise
	 * Is a hook declared in {@see \Lumiere\Frontend\Frontend::__construct()}
	 *
	 * @since 4.6 method created
	 *
	 * @param array<array-key, array<string, string>|string> $persons_array Th
	 * @phpstan-param array<array{bymid?: string, byname?: string}|string> $persons_array
	 * @return list<string> Array of results of imdbids
	 */
	public function find_person_imdb_id( array $persons_array ): array {

		self::$nb_of_movies = count( $persons_array );
		$names_found = [];

		// Using singleton to display only once.
		if ( $this->movie_run_once === false ) {
			$this->logger->debug( '[Find_Items] Using the link maker class: ' . str_replace( 'Lumiere\Link_Maker\\', '', get_class( $this->link_maker ) ) );
			$this->logger->debug( '[Find_Items] The following plugins compatible with Lumière! are in use: [' . join( ', ', array_keys( $this->plugins_classes_active ) ) . ']' );
			$this->movie_run_once = true;
		}

		for ( $i = 0; $i < self::$nb_of_movies; $i++ ) {
			$person_item = $persons_array[ $i ];

			// A movie's ID was passed, which is a numeric-string.
			if ( is_array( $person_item ) && isset( $person_item['bymid'] ) && ctype_digit( $person_item['bymid'] ) ) {
				$names_found[] = esc_html( strval( $person_item['bymid'] ) );
				$this->logger->debug( '[Find_Items] Storing Name IMDb ID: *' . $names_found[0] . '*' );
				continue;
				// A person's name was provided
			} elseif ( is_array( $person_item ) && isset( $person_item['byname'] ) ) {
				$name_nm = strtolower( $person_item['byname'] );
				$this->logger->debug( '[Find_Items] ' . ucfirst( 'The following "' . esc_html( $this->settings->get_admin_option( 'imdbseriemovies' ) ) ) . '" name provided: ' . esc_html( $name_nm ) );
				// If ['byname'] is not provided, assume a person's name was in the array (string in the loop)
			} elseif ( is_string( $person_item ) ) {
				$name_nm = strtolower( $person_item );
				$this->logger->debug( '[Find_Items] ' . ucfirst( 'The following "' . esc_html( $this->settings->get_admin_option( 'imdbseriemovies' ) ) ) . '" name provided: ' . esc_html( $name_nm ) );
			} else {
				$this->logger->debug( '[Find_Items] Invalid IMDb ID or name provided, aborting' );
				continue;
			}

			$this->logger->debug( '[Find_Items] Searching ' . esc_html( $name_nm ) );

			/** @var \Lumiere\Plugins\Manual\Imdbphp $imdb_plugin */
			$imdb_plugin = $this->plugins_classes_active['imdbphp'];
			$results = strlen( $name_nm ) > 0
				? $imdb_plugin->search_person_name( $name_nm, $this->logger )
				: null;

			// No results were found in imdbphp query.
			if ( ! isset( $results[0] ) ) {
				$this->logger->info( '[Find_Items] No ' . ucfirst( esc_html( $this->settings->get_admin_option( 'imdbseriemovies' ) ) ) . ' found for ' . esc_html( $name_nm ) . ', aborting.' );
				continue;
			}

			// Get the first result from the search
			$names_found[] = esc_html( $results[0]['id'] );
			$this->logger->debug( '[Find_Items] IMDb ID found: *' . $results[0]['id'] . '*' );
		}
		return $names_found;
	}
}
