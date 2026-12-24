<?php
/**
 * Class to send variables to IMDbQuery class.
 *
 * @copyright (c) 2021, Lost Highway
 *
 * @version       3.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Plugins\Manual;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Get_Options;
use Lumiere\Config\Settings_Service;
use Lumiere\Plugins\Plugins_Interface;

// Vendor
use Lumiere\Vendor\Imdb\Config as Imdbphp_Config;
use Lumiere\Vendor\Imdb\Name;
use Lumiere\Vendor\Imdb\NameSearch;
use Lumiere\Vendor\Imdb\Title;
use Lumiere\Vendor\Imdb\TitleSearch;
use Lumiere\Vendor\Psr\Log\LoggerInterface;

/**
 * Get the settings and sends them to \Imdb\Config
 * Provide wrapping methods to call main IMDbQuery classes
 *
 * Imdb\Title returns definition
 * @phpstan-import-type SearchArray from \Lumiere\Vendor\Imdb\TitleSearch as TITLESEARCH_RETURNSEARCH
 * @phpstan-import-type SearchArray from \Lumiere\Vendor\Imdb\NameSearch as NAMESEARCH_RETURNSEARCH
 *
 */
final class Imdbphp implements Plugins_Interface {

	/**
	 * Constructor
	 * @param null|int $cache_expire_override Override the expiration time as saved in database @see Lumiere\Admin\Cache\Cache_Files_Management
	 * @param Settings_Service $settings Settings service providing typed admin and cache options.
	 * @param Imdbphp_Config $config IMDbPHP configuration instance.
	 */
	public function __construct(
		?int $cache_expire_override = null,
		private readonly Settings_Service $settings = new Settings_Service(),
		private readonly Imdbphp_Config $config = new Imdbphp_Config(),
	) {

		$raw_language = $this->settings->get_admin_option( 'imdblanguage' );
		$imdb_language = is_string( $raw_language ) ? $raw_language : null;

		$raw_photodir = $this->settings->get_cache_option( 'imdbphotodir' );
		$raw_photoroot = $this->settings->get_cache_option( 'imdbphotoroot' );
		$raw_api_url = $this->settings->get_admin_option( 'imdbapiurl' );
		$raw_cache_dir = $this->settings->get_cache_option( 'imdbcachedir' );
		$raw_use_cache = $this->settings->get_cache_option( 'imdbusecache' );
		$raw_timeout = $this->settings->get_admin_option( 'imdbdelayimdbrequest' );

		/**
		 * Send Lumiere options to IMDbQuery config
		 * The values here will overwrite the properties in the config instance
		 *
		 * @see \Lumiere\Vendor\Imdb\Config
		 */
		$this->config->throwHttpExceptions = false; // Not an option in Lumière!, prevent throwing Exceptions that stop the execution and prevent pages display
		$this->config->useLocalization = true; // Not an option in Lumière!, always use localization
		$this->config->language = $this->convert_lang( $imdb_language );
		$this->config->country = $this->convert_lang_country( $imdb_language );

		$this->config->photodir = is_string( $raw_photodir ) ? $raw_photodir : $this->config->photodir;
		$this->config->photoroot = is_string( $raw_photoroot ) ? $raw_photoroot : $this->config->photoroot;
		$this->config->apiUrl = is_string( $raw_api_url ) && $raw_api_url !== '' ? $raw_api_url : $this->config->apiUrl;

		$this->config->cacheDir = is_string( $raw_cache_dir ) ? rtrim( $raw_cache_dir, '/' ) : $this->config->cacheDir; // get rid of last '/'
		$this->config->cacheExpire = (int) $cache_expire_override;
		$this->config->cacheUse = $raw_use_cache === '1';
		$this->config->cacheStore = $this->config->cacheUse; // Not an option in Lumière!, don't store cache if cache is not used
		$this->config->cacheUseZip = $this->config->cacheUse; // Not an option in Lumière!, not in admin interface, always true if using cache
		$this->config->cacheConvertZip = $this->config->cacheUse; // Not an option in Lumière!, not in admin interface, always true if using cache
		$this->config->curloptTimeout = is_scalar( $raw_timeout ) ? (int) $raw_timeout : $this->config->curloptTimeout;
	}

	/**
	 * Determine whether Imdbphp is activated
	 *
	 * @return bool true if Imdbphp is active
	 */
	#[\Override]
	public static function is_active(): bool {
		return true;
	}

	/**
	 * Start the plugin
	 * @param array<string, class-string<Plugins_Interface>> $active_plugins Plugins that are activated
	 */
	#[\Override]
	public function init( array $active_plugins ): void {}


	/**
	 * Force the cache activation
	 * Ensure that cache is active
	 *
	 * @see \Lumiere\Frontend\Popup\Head_Popups::add_metas_popups()
	 */
	public function activate_cache(): void {
		$this->config->cacheUse = true;
		$this->config->cacheStore = true;
		$this->config->cacheUseZip = true;
	}

	/**
	 * Convert the WordPress style language to IMDbphp country style
	 * Country set country code
	 * possible values:
	 * EN (English), FR (French), ES (Spanish), etc.
	 *
	 * @param null|string $language lang in WP style, ie en_GB, fr_FR, es_ES
	 * @return string language in two positions, ie EN, FR, ES
	 */
	private function convert_lang_country( ?string $language ): string {
		if ( $language === null ) {
			return 'EN';
		}
		$lang_shortened = str_contains( $language, '_' ) ? explode( '_', $language ) : [ $language ];
		return strtoupper( $lang_shortened[0] );
	}

	/**
	 * Convert the WordPress style language to IMDbphp languague style
	 * Language set country code => transform underscore into hyphen
	 * possible values:
	 * EN-en (English), FR-fr (French), ES-es (Spanish), etc.
	 *
	 * @param null|string $language lang in WP style, ie en_GB, fr_FR, es_ES
	 * @return string language with hyphen, ie EN-en, FR-fr, ES-es
	 */
	private function convert_lang( ?string $language ): string {
		if ( $language === null ) {
			return 'EN-en';
		}
		return str_contains( $language, '_' ) ? str_replace( '_', '-', $language ) : $language;
	}

	/**
	 * Search a film according to its title, return an array of results
	 *
	 * @param string $title Movie's name
	 * @param LoggerInterface|null $logger
	 * @return list<array<string, string|null|\Lumiere\Vendor\Imdb\Title>>
	 * @phpstan-return TITLESEARCH_RETURNSEARCH
	 */
	public function search_movie_title( string $title, ?LoggerInterface $logger = null ): array {
		$search = new TitleSearch( $this->config, $logger );
		$return = $search->search( esc_html( $title ), Get_Options::get_type_search( $this->settings ) );
		/** @psalm-var TITLESEARCH_RETURNSEARCH $return Dunno why it must be specified here again... */
		return $return;
	}

	/**
	 * Search a Person according to its name, return an array of results
	 *
	 * @param string $name Person's name
	 * @param LoggerInterface|null $logger
	 * @return list<array<string, string|null|\Lumiere\Vendor\Imdb\Name>>
	 * @phpstan-return NAMESEARCH_RETURNSEARCH
	 */
	public function search_person_name( string $name, ?LoggerInterface $logger = null ): array {
		$search = new NameSearch( $this->config, $logger );
		/** @psalm-var NAMESEARCH_RETURNSEARCH $return Dunno why it must be specified here again... */
		$return = $search->search( esc_html( $name ) );
		return $return;
	}

	/**
	 * Get the Title class
	 * Can execute all methods of the class Title, fits perfectly in a class property
	 *
	 * @param string $movie_id Movie's id to do the Title's query
	 * @param LoggerInterface|null $logger
	 * @return \Lumiere\Vendor\Imdb\Title class instanciated with the movie's id
	 */
	public function get_title_class( string $movie_id, ?LoggerInterface $logger = null ): Title {
		return new Title( $movie_id, $this->config, $logger );
	}

	/**
	 * Get the Name class
	 * Can execute all methods of the class Title, fits perfectly in a class property
	 *
	 * @param string $person_id Person's id to do the Name's query
	 * @param LoggerInterface|null $logger
	 * @return \Lumiere\Vendor\Imdb\Name class instanciated with the person's id
	 */
	public function get_name_class( string $person_id, ?LoggerInterface $logger = null ): Name {
		return new Name( $person_id, $this->config, $logger );
	}
}
