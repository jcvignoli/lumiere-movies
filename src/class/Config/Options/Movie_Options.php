<?php
/**
 * Movie Data Options DTO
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
 * Typed DTO for `lumiere_data_options`.
 *
 * @see \Lumiere\Config\Get_Options_Movie
 * @see \Lumiere\Config\Settings_Service
 */
final class Movie_Options extends Abstract_Options {

	/**
	 * Display order of movie items.
	 *
	 * @var array<string, string>
	 */
	public array $imdbwidgetorder = [];

	/**
	 * Taxonomy activation flags.
	 */
	public ?string $imdbtaxonomyactor = null;
	public ?string $imdbtaxonomycinematographer = null;
	public ?string $imdbtaxonomycomposer = null;
	public ?string $imdbtaxonomycountry = null;
	public ?string $imdbtaxonomydirector = null;
	public ?string $imdbtaxonomygenre = null;
	public ?string $imdbtaxonomykeyword = null;
	public ?string $imdbtaxonomylanguage = null;
	public ?string $imdbtaxonomyproducer = null;
	public ?string $imdbtaxonomywriter = null;

	/**
	 * Widget activation flags and item counts.
	 */
	public ?string $imdbwidgetactor = null;
	public ?string $imdbwidgetactornumber = null;
	public ?string $imdbwidgetalsoknow = null;
	public ?string $imdbwidgetalsoknownumber = null;
	public ?string $imdbwidgetcinematographer = null;
	public ?string $imdbwidgetcomposer = null;
	public ?string $imdbwidgetconnection = null;
	public ?string $imdbwidgetconnectionnumber = null;
	public ?string $imdbwidgetcountry = null;
	public ?string $imdbwidgetdirector = null;
	public ?string $imdbwidgetextSites = null; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.PropertyNotSnakeCase
	public ?string $imdbwidgetgenre = null;
	public ?string $imdbwidgetgoof = null;
	public ?string $imdbwidgetgoofnumber = null;
	public ?string $imdbwidgetkeyword = null;
	public ?string $imdbwidgetlanguage = null;
	public ?string $imdbwidgetpic = null;
	public ?string $imdbwidgetplot = null;
	public ?string $imdbwidgetplotnumber = null;
	public ?string $imdbwidgetprodCompany = null; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.PropertyNotSnakeCase
	public ?string $imdbwidgetproducer = null;
	public ?string $imdbwidgetproducernumber = null;
	public ?string $imdbwidgetquote = null;
	public ?string $imdbwidgetquotenumber = null;
	public ?string $imdbwidgetrating = null;
	public ?string $imdbwidgetruntime = null;
	public ?string $imdbwidgetsoundtrack = null;
	public ?string $imdbwidgetsoundtracknumber = null;
	public ?string $imdbwidgetsource = null;
	public ?string $imdbwidgettagline = null;
	public ?string $imdbwidgettaglinenumber = null;
	public ?string $imdbwidgettitle = null;
	public ?string $imdbwidgettrailer = null;
	public ?string $imdbwidgettrailernumber = null;
	public ?string $imdbwidgettrivia = null;
	public ?string $imdbwidgettrivianumber = null;
	public ?string $imdbwidgetwriter = null;
	public ?string $imdbwidgetwriternumber = null;
	public ?string $imdbwidgetyear = null;
}
