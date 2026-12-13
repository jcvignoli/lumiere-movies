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
 * @see \Lumiere\Config\Settings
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
}
