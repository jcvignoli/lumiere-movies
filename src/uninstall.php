<?php
/**
 * Uninstall Class : Lumière gets blind forever
 *
 * @version       1.0
 * @package       lumieremovies
 * @copyright (c) 2021, Lost Highway
 * @phpcs:disable WordPress.Files.FileName
 */
declare( strict_types = 1 );

namespace Lumiere;

// If uninstall is not called from WordPress exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit();
}
// Include composer bootstrap.
require_once plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';

use Lumiere\Config\Get_Options;
use Lumiere\Config\Get_Options_Movie;
use Lumiere\Config\Get_Options_Person;
use Lumiere\Config\Options\Admin_Options;
use Lumiere\Config\Options\Cache_Options;
use Lumiere\Config\Options\Movie_Options;
use Lumiere\Config\Options\Person_Options;
use Lumiere\Plugins\Logger;
use Lumiere\Tools\Data;
use Lumiere\Tools\Files;

/**
 * Uninstall plugin
 * If imdbkeepsettings is set (advanced admin options), exit earlier to keep database settings
 * Custom metadatas (Settings::define_lum_all_type_search() and '_lum_autotitle_perpost') are not removed, even if imdbkeepsettings is set
 *
 * @since 4.0 option properties can be null and construct is different.
 */
final class Uninstall {

	/**
	 * Traits
	 */
	use Files;

	/**
	 * Admin options
	 */
	private ?Admin_Options $imdb_admin_values;

	/**
	 * Data movie options
	 */
	private ?Movie_Options $imdb_data_values;

	/**
	 * Data options
	 */
	private ?Person_Options $imdb_data_person_values;

	/**
	 * Cache options
	 */
	private ?Cache_Options $imdb_cache_values;

	/**
	 * Constructor
	 */
	public function __construct(
		private Logger $logger = new Logger( 'uninstallClass', false )
	) {
		// Using raw get_option(..., null) intentionally instead of Settings_Service:
		// uninstall runs standalone and must distinguish missing DB rows (null) from empty DTOs.
		$admin_raw = get_option( Get_Options::get_admin_tablename(), null );
		$data_raw = get_option( Get_Options_Movie::get_data_tablename(), null );
		$person_raw = get_option( Get_Options_Person::get_data_person_tablename(), null );
		$cache_raw = get_option( Get_Options::get_cache_tablename(), null );

		$this->imdb_admin_values = is_array( $admin_raw ) ? Admin_Options::from_array( $admin_raw ) : null;
		$this->imdb_data_values = is_array( $data_raw ) ? Movie_Options::from_array( $data_raw ) : null;
		$this->imdb_data_person_values = is_array( $person_raw ) ? Person_Options::from_array( $person_raw ) : null;
		$this->imdb_cache_values = is_array( $cache_raw ) ? Cache_Options::from_array( $cache_raw ) : null;
	}

	/**
	 * Clean Plugin's traces
	 *
	 * @since 4.0 created private methods to deal with processes, added precheck of database exists
	 */
	public function run_uninstall(): void {

		// If databases were not created, exit as the plugin was not installed
		if (
			! isset( $this->imdb_admin_values )
			|| ! isset( $this->imdb_data_values )
			|| ! isset( $this->imdb_cache_values )
			|| ! isset( $this->imdb_data_person_values )
		) {
			$this->logger->debug( '[uninstall] Lumiere was not installed, exiting' );
			return;
		}

		$this->logger->debug( '[uninstall] Processing uninstall' );

		/********* Below actions are executed for everybody */

		// Remove WP Cron should they exist.
		$this->lumiere_delete_crons();

		// Keep the settings, exit at this point if 'imdbkeepsettings' is selected.
		if ( $this->imdb_admin_values->imdbkeepsettings === '1' ) {
			$this->logger->info( '[uninstall] Lumière uninstall: keep settings selected, process finished.' );
			return;
		}

		/********* Below actions are executed only if the user selected to not keep their settings */

		// Delete cache folder.
		$this->delete_cache();

		// Delete Taxonomy.
		$this->delete_taxonomy();
		$this->delete_taxonomy_templates();

		// Delete transients.
		$this->lumiere_delete_transients();

		// Delete Lumière options.
		$this->delete_options();
	}

	/**
	 * Delete cache
	 */
	private function delete_cache(): void {

		global $wp_filesystem;

		$lumiere_cache_path = $this->imdb_cache_values->imdbcachedir ?? null;
		if ( $lumiere_cache_path === null ) {
			$this->logger->warning( '[uninstall][Cache] Lumière Cache Options unavailable' );
			return;
		}

		// Remove cache.
		$this->wp_filesystem_cred( $lumiere_cache_path ); // in trait Files.

		if ( strlen( $lumiere_cache_path ) === 0 || $wp_filesystem->is_dir( $lumiere_cache_path ) === false ) {
			$this->logger->warning( '[uninstall][Cache] Standard cache folder was not found. Could not delete ' . $lumiere_cache_path );
			return;
		}

		if ( $wp_filesystem->delete( $lumiere_cache_path, true ) === true ) {
			$this->logger->debug( '[uninstall][Cache] Cache files and folder deleted' );
		}
		$this->logger->debug( '[uninstall][Cache] Lumière cache deletion processed' );
	}

	/**
	 * Delete taxonomy
	 * Search for all imdbtaxonomy* in config array.
	 * If a taxonomy is found, let's get related terms and delete them.
	 */
	private function delete_taxonomy(): void {

		if ( ! isset( $this->imdb_data_values ) || ! isset( $this->imdb_admin_values ) || $this->imdb_admin_values->imdburlstringtaxo === null ) {
			$this->logger->warning( '[uninstall][Taxonomy terms] Lumière Options unavailable' );
			return;
		}

		foreach ( Data::lumiere_array_key_exists_wildcard( $this->imdb_data_values->to_array(), 'imdbtaxonomy*', 'key-value' ) as $key => $value ) {

			$raw_taxonomy = str_replace( 'imdbtaxonomy', '', $this->imdb_admin_values->imdburlstringtaxo . (string) $key );
			$filter_taxonomy = strtolower( $raw_taxonomy );

			if ( $filter_taxonomy === '' || $filter_taxonomy === '0' ) {
				$this->logger->warning( '[uninstall][Taxonomy terms] Empty taxonomy name for key ' . (string) $key . ', skipping.' );
				continue;
			}

			// Register taxonomy: must be registered in order to delete its terms.
			/** @var lowercase-string&non-falsy-string $filter_taxonomy */
			register_taxonomy(
				$filter_taxonomy,
				[ 'page', 'post' ],
				[
					'labels' => [ 'name' => 'Lumière ' . $filter_taxonomy . 's' ],
					'public' => false,
					'query_var' => false,
					'rewrite' => false,
				]
			);

			// Get all terms, even if empty.
			$terms = get_terms(
				[
					'taxonomy' => $filter_taxonomy,
					'hide_empty' => false,
				]
			);

			// Filer: Get rid of errors, keep arrays only.
			if ( $terms instanceof \WP_Error ) {
				$this->logger->error( '[uninstall][Taxonomy terms] Invalid terms: ' . $terms->get_error_message() );
				continue;
			}

			foreach ( $terms as $term ) {

				// Filter: Get rid of integers and strings, keep objects only.
				/* removed, PHPStan says it's useless, kept for the logic
				if ( $term instanceof \WP_Term === false ) {
					$this->logger->error( '[uninstall] Invalid term: ' . $term );
					continue;
				}
				*/

				// Retrieve and sanitize the term object vars.
				$term_id = intval( $term->term_id );
				$term_name = sanitize_text_field( $term->name );
				$term_taxonomy = sanitize_text_field( $term->taxonomy );

				// Delete the term.
				if ( wp_delete_term( $term_id, $filter_taxonomy ) !== true ) {
					$this->logger->error( '[uninstall][Taxonomy terms] Taxonomy: failed to delete ' . $term_name . ' in ' . $term_taxonomy );
					continue;
				}

				// Confirm success.
				$this->logger->debug( '[uninstall][Taxonomy terms] Taxonomy: term ' . $term_name . ' in ' . $term_taxonomy . ' deleted.' );
			}

			unregister_taxonomy( $filter_taxonomy );
			$this->logger->debug( '[uninstall][Taxonomy terms] Taxonomy ' . $filter_taxonomy . ' deleted.' );
		}
		$this->logger->debug( '[uninstall][Taxonomy terms] Lumière taxonomy terms deletion processed.' );
	}

	/**
	 * Delete taxonomy templates
	 */
	private function delete_taxonomy_templates(): void {

		global $wp_filesystem;

		if ( ! isset( $this->imdb_admin_values ) || $this->imdb_admin_values->imdburlstringtaxo === null ) {
			$this->logger->warning( '[uninstall][Taxonomy template] Lumière Admin Options unavailable' );
			return;
		}

		$get_taxo_templates = glob( get_stylesheet_directory() . '/' . Get_Options::LUM_THEME_TAXO_FILENAME_START . $this->imdb_admin_values->imdburlstringtaxo . '*' );

		// No taxo files found
		if ( $get_taxo_templates === false || count( $get_taxo_templates ) === 0 ) {
			$this->logger->debug( '[uninstall][Taxonomy template] No taxonomy files found in the template folder ' . get_stylesheet_directory() );
			return;
		}

		foreach ( $get_taxo_templates as $tax_file ) {
			$this->wp_filesystem_cred( $tax_file ); // in trait Files.
			$wp_filesystem->delete( $tax_file );
			$this->logger->debug( '[uninstall][Taxonomy template] File ' . $tax_file . ' deleted' );
		}
		$this->logger->debug( '[uninstall][Taxonomy template] Lumière taxonomy templates deletion processed.' );
	}

	/**
	 * Delete crons
	 * @return void Crons deleted
	 */
	private function lumiere_delete_crons(): void {

		// Remove WP lumiere crons should they exist.
		$list_crons_available = [ 'lumiere_exec_once_update', 'lumiere_cron_deletecacheoversized', 'lumiere_cron_autofreshcache' ];
		foreach ( $list_crons_available as $cron_installed ) {
			if ( wp_clear_scheduled_hook( $cron_installed ) > 0 ) {
				$this->logger->debug( '[uninstall][Crons] Cron ' . $cron_installed . ' deleted.' );
			}
		}
		$this->logger->debug( '[uninstall][Crons] Lumière crons deletion processed.' );
	}

	/**
	 * Delete transients
	 * Probably too much, who deletes transients anyway? Wordpress does it by itsefl.
	 * @return void Transient deleted
	 */
	private function lumiere_delete_transients(): void {

		$list_transients = [ 'cron_settings_updated', 'notice_lumiere_msg', 'admin_template_pass_vars', 'lum_cache_cron_refresh_store_movie', 'lum_cache_cron_refresh_store_people', 'lum_cache_cron_refresh_time_started' ];

		foreach ( $list_transients as $transient ) {
			if ( delete_transient( $transient ) ) {
				$this->logger->debug( '[uninstall][Transients] Lumière ' . $transient . ' transients deleted.' );
			}
		}

		$this->logger->debug( '[uninstall][Transients] Lumière transients deletion processed.' );
	}

	/**
	 * Delete options
	 * @return void Lumière options rows deleted
	 */
	private function delete_options(): void {

		if ( delete_option( Get_Options::get_admin_tablename() ) === true ) {
			$this->logger->debug( '[uninstall][Options] Successfully deleted ' . Get_Options::get_admin_tablename() );
		}
		if ( delete_option( Get_Options_Movie::get_data_tablename() ) === true ) {
			$this->logger->debug( '[uninstall][Options] Successfully deleted ' . Get_Options_Movie::get_data_tablename() );
		}
		if ( delete_option( Get_Options_Person::get_data_person_tablename() ) === true ) {
			$this->logger->debug( '[uninstall][Options] Successfully deleted ' . Get_Options_Person::get_data_person_tablename() );
		}
		if ( delete_option( Get_Options::get_cache_tablename() ) === true ) {
			$this->logger->debug( '[uninstall][Options] Successfully deleted ' . Get_Options::get_cache_tablename() );
		}
		$this->logger->debug( '[uninstall][Delete options] Lumière options deletion processed.' );
	}
}

// Run uninstall.
( new Uninstall() )->run_uninstall();
