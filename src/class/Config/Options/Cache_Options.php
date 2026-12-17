<?php
/**
 * Cache Options DTO
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Config\Options;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

/**
 * Typed DTO for `lumiere_cache_options`.
 *
 * @see \Lumiere\Config\Get_Options
 * @see \Lumiere\Config\Settings_Service
 */
final class Cache_Options extends Abstract_Options {

	public ?string $imdbcacheautorefreshcron = null;
	public ?string $imdbcachedetailshidden = null;
	public ?string $imdbcachedetailsshort = null;
	public ?string $imdbcachedir = null;
	public ?string $imdbcachedir_partial = null;
	public ?string $imdbcacheexpire = null;
	public ?string $imdbcachekeepsizeunder = null;
	public ?string $imdbcachekeepsizeunder_sizelimit = null;
	public ?string $imdbphotodir = null;
	public ?string $imdbphotoroot = null;
	public ?string $imdbusecache = null;

	/**
	 * Static default values for `lumiere_cache_options` (single source of truth).
	 * Runtime-dependent paths/URLs (`imdbcachedir`, `imdbphotoroot`, `imdbphotodir`)
	 * are merged in {@see \Lumiere\Config\Get_Options::get_default_cache_option()}.
	 *
	 * @return array<string, string>
	 */
	public static function get_defaults(): array {
		return [
			'imdbusecache'                     => '1',
			'imdbcacheexpire'                  => '2592000',
			'imdbcacheautorefreshcron'         => '0',
			'imdbcachekeepsizeunder'           => '0',
			'imdbcachekeepsizeunder_sizelimit' => '100',
			'imdbcachedetailshidden'           => '0',
			'imdbcachedetailsshort'            => '0',
		];
	}
}
