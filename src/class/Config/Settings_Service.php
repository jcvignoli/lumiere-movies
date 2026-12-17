<?php
/**
 * Settings Service
 *
 * @copyright (c) 2025, Lost Highway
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

use Lumiere\Config\Get_Options;
use Lumiere\Config\Get_Options_Movie;
use Lumiere\Config\Get_Options_Person;
use Lumiere\Config\Options\Admin_Options;
use Lumiere\Config\Options\Cache_Options;
use Lumiere\Config\Options\Movie_Options;
use Lumiere\Config\Options\Person_Options;

/**
 * Service for managing plugin settings.
 */
final class Settings_Service {

	/**
	 * Admin options DTO.
	 */
	private Admin_Options $admin_options;

	/**
	 * Cache options DTO.
	 */
	private Cache_Options $cache_options;

	/**
	 * Movie data options DTO.
	 */
	private Movie_Options $movie_options;

	/**
	 * Person data options DTO.
	 */
	private Person_Options $person_options;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->refresh();
	}

	/**
	 * Refresh options from database.
	 */
	public function refresh(): void {
		$admin_raw  = get_option( Get_Options::get_admin_tablename(), [] );
		$cache_raw  = get_option( Get_Options::get_cache_tablename(), [] );
		$movie_raw  = get_option( Get_Options_Movie::get_data_tablename(), [] );
		$person_raw = get_option( Get_Options_Person::get_data_person_tablename(), [] );

		$this->admin_options  = Admin_Options::from_array( is_array( $admin_raw ) ? $admin_raw : [] );
		$this->cache_options  = Cache_Options::from_array( is_array( $cache_raw ) ? $cache_raw : [] );
		$this->movie_options  = Movie_Options::from_array( is_array( $movie_raw ) ? $movie_raw : [] );
		$this->person_options = Person_Options::from_array( is_array( $person_raw ) ? $person_raw : [] );
	}

	/**
	 * Check if plugin is installed (admin options exist).
	 *
	 * @return bool
	 */
	public function is_installed(): bool {
		return $this->admin_options->is_empty() === false;
	}

	/**
	 * Get all admin options.
	 *
	 * @return Admin_Options
	 */
	public function get_admin_options(): Admin_Options {
		return $this->admin_options;
	}

	/**
	 * Get a specific admin option.
	 *
	 * @param string $key     Option key.
	 * @param mixed  $default Default value if key is not set.
	 * @return mixed
	 */
	public function get_admin_option( string $key, mixed $default = null ): mixed {
		return $this->admin_options->get( $key ) ?? $default ?? ( Admin_Options::get_defaults()[ $key ] ?? null );
	}

	/**
	 * Get all cache options.
	 *
	 * @return Cache_Options
	 */
	public function get_cache_options(): Cache_Options {
		return $this->cache_options;
	}

	/**
	 * Get a specific cache option.
	 *
	 * @param string $key     Option key.
	 * @param mixed  $default Default value if key is not set.
	 * @return mixed
	 */
	public function get_cache_option( string $key, mixed $default = null ): mixed {
		return $this->cache_options->get( $key ) ?? $default ?? ( Cache_Options::get_defaults()[ $key ] ?? null );
	}

	/**
	 * Get all movie data options.
	 *
	 * @return Movie_Options
	 */
	public function get_movie_options(): Movie_Options {
		return $this->movie_options;
	}

	/**
	 * Get a specific movie data option.
	 *
	 * @param string $key     Option key.
	 * @param mixed  $default Default value if key is not set.
	 * @return mixed
	 */
	public function get_movie_option( string $key, mixed $default = null ): mixed {
		return $this->movie_options->get( $key ) ?? $default;
	}

	/**
	 * Get all person data options.
	 *
	 * @return Person_Options
	 */
	public function get_person_options(): Person_Options {
		return $this->person_options;
	}

	/**
	 * Get a specific person data option.
	 *
	 * @param string $key     Option key.
	 * @param mixed  $default Default value if key is not set.
	 * @return mixed
	 */
	public function get_person_option( string $key, mixed $default = null ): mixed {
		return $this->person_options->get( $key ) ?? $default;
	}

	/**
	 * Update cache options.
	 *
	 * @param Cache_Options|array<string, mixed> $options Cache options DTO or array.
	 */
	public function update_cache_options( Cache_Options|array $options ): void {
		$dto = $options instanceof Cache_Options ? $options : Cache_Options::from_array( $options );
		update_option( Get_Options::get_cache_tablename(), $dto->to_array() );
		$this->cache_options = $dto;
	}

	/**
	 * Update admin options.
	 *
	 * @param Admin_Options|array<string, mixed> $options Admin options DTO or array.
	 */
	public function update_admin_options( Admin_Options|array $options ): void {
		$dto = $options instanceof Admin_Options ? $options : Admin_Options::from_array( $options );
		update_option( Get_Options::get_admin_tablename(), $dto->to_array() );
		$this->admin_options = $dto;
	}

	/**
	 * Update movie data options.
	 *
	 * @param Movie_Options|array<string, mixed> $options Movie options DTO or array.
	 */
	public function update_movie_options( Movie_Options|array $options ): void {
		$dto = $options instanceof Movie_Options ? $options : Movie_Options::from_array( $options );
		update_option( Get_Options_Movie::get_data_tablename(), $dto->to_array() );
		$this->movie_options = $dto;
	}

	/**
	 * Update person data options.
	 *
	 * @param Person_Options|array<string, mixed> $options Person options DTO or array.
	 */
	public function update_person_options( Person_Options|array $options ): void {
		$dto = $options instanceof Person_Options ? $options : Person_Options::from_array( $options );
		update_option( Get_Options_Person::get_data_person_tablename(), $dto->to_array() );
		$this->person_options = $dto;
	}
}
