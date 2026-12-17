<?php
/**
 * Admin Options DTO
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
 * Typed DTO for `lumiere_admin_options`.
 *
 * @see \Lumiere\Config\Get_Options
 * @see \Lumiere\Config\Settings_Service
 */
final class Admin_Options extends Abstract_Options {

	public ?string $imdbHowManyUpdates = null; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.PropertyNotSnakeCase
	public ?string $imdbapiurl = null;
	public ?string $imdbautopostwidget = null;
	public ?string $imdbcoversize = null;
	public ?string $imdbcoversizewidth = null;
	public ?string $imdbdebug = null;
	public ?string $imdbdebuglevel = null;
	public ?string $imdbdebuglog = null;
	public string|false|null $imdbdebuglogpath = null;
	public ?string $imdbdebugscreen = null;
	public ?string $imdbdelayimdbrequest = null;
	public ?string $imdbintotheposttheme = null;
	public ?string $imdbirpdisplay = null;
	public ?string $imdbkeepsettings = null;
	public ?string $imdblanguage = null;
	public ?string $imdblinkingkill = null;
	public ?string $imdbmaxresults = null;
	public ?string $imdbplugindirectory = null;
	public ?string $imdbplugindirectory_partial = null;
	public string|false|null $imdbpluginpath = null;
	public ?string $imdbpopup_modal_window = null;
	public ?string $imdbpopuplarg = null;
	public ?string $imdbpopuplong = null;
	public ?string $imdbpopuptheme = null;
	public ?string $imdbseriemovies = null;
	public ?string $imdbtaxonomy = null;
	public ?string $imdburlpopups = null;
	public ?string $imdburlstringtaxo = null;
	public ?string $imdbwordpress_bigmenu = null;
	public ?string $imdbwordpress_tooladminmenu = null;

	/**
	 * Static default values for `lumiere_admin_options` (single source of truth).
	 * Runtime-dependent values (site URL, WP_DEBUG_LOG, blog language, plugin path)
	 * are merged in {@see \Lumiere\Config\Get_Options::get_default_admin_option()}.
	 *
	 * @return array<string, string>
	 */
	public static function get_defaults(): array {
		return [
			'imdbplugindirectory_partial' => '/wp-content/plugins/lumiere-movies/',
			'imdburlpopups'               => '/lumiere/',
			'imdbkeepsettings'            => '1',
			'imdbcoversize'               => '1',
			'imdbcoversizewidth'          => '100',
			'imdbmaxresults'              => '10',
			'imdbapiurl'                  => 'https://api.graphql.imdb.com/',
			'imdbdelayimdbrequest'        => '20',
			'imdbpopuptheme'              => 'white',
			'imdbpopuplarg'               => '800',
			'imdbpopuplong'               => '500',
			'imdbintotheposttheme'        => 'grey',
			'imdblinkingkill'             => '0',
			'imdbautopostwidget'          => '0',
			'imdbdebug'                   => '0',
			'imdbdebuglog'                => '0',
			'imdbdebuglevel'              => 'DEBUG',
			'imdbdebugscreen'             => '1',
			'imdbwordpress_bigmenu'       => '0',
			'imdbwordpress_tooladminmenu' => '1',
			'imdbtaxonomy'                => '1',
			'imdbseriemovies'             => 'movies+series',
			'imdbirpdisplay'              => '0',
		];
	}
}
