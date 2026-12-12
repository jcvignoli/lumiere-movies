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
 * @see \Lumiere\Config\Settings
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
}
