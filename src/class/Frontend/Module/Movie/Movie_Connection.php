<?php
/**
 * Class for displaying movies module Connection.
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Frontend\Module\Movie;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Get_Options_Movie;
use Lumiere\Frontend\Module\Parent_Module;

/**
 * Method to display connection for movies
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type ConnectionDef from \Lumiere\Vendor\Imdb\Title
 * @phpstan-extends Parent_Module<'connection', ConnectionDef, \Lumiere\Vendor\Imdb\Title>
 * @phan-extends Parent_Module<'connection', array<array<array{titleId: string|null, titleName: string|null, titleType: string|null, year: string|null, endYear: string|null, seriesName: string|null, description: string|null}>>, \Lumiere\Vendor\Imdb\Title>
 */
final class Movie_Connection extends Parent_Module {

	/**
	 * Display the main module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		/** @phpstan-var ConnectionDef $item_results */
		$item_results = $imdb_class->$item_name();
		$admin_total_items = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : 0;
		$nb_total_items = count( $item_results );

		// count the actual results in values associative arrays
		$item_results_sub = array_filter( $item_results, fn( array $item_results ) => ( count( array_values( $item_results ) ) > 0 ) );
		$nbtotal_item_results_sub = count( $item_results_sub );

		if ( $nb_total_items === 0 || $nbtotal_item_results_sub === 0 ) {
			return '';
		}

		if ( $this->is_popup_page() === true ) { // Method in trait Main.
			return $this->get_module_popup( $item_name, $item_results, $nb_total_items );
		}

		$output = $this->output_class->misc_layout(
			'frontend_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		foreach ( Get_Options_Movie::get_list_connect_cat() as $category => $data_explain ) {

			// @since 4.8: some cats in get_list_connect_cat() may actually not exists, should be updated
			if ( ! isset( $item_results[ $category ] ) ) {
				continue;
			}

			// Total items for this category.
			$nb_items_cat = count( $item_results[ $category ] );

			for ( $i = 0; $i < $admin_total_items; $i++ ) {
				if ( ! isset( $item_results[ $category ][ $i ]['titleId'] ) || ! isset( $item_results[ $category ][ $i ]['titleName'] ) ) {
					continue;
				}

				if ( $i === 0 ) {
					$output .= $this->output_class->misc_layout( 'frontend_items_sub_cat_parent', $data_explain );
				}

				$content = parent::get_popup_film_byid( $item_results[ $category ][ $i ]['titleName'], $item_results[ $category ][ $i ]['titleId'] );

				$content .= isset( $item_results[ $category ][ $i ]['description'] ) ? ' (' . $item_results[ $category ][ $i ]['description'] . ')' : '';
				$output .= $this->output_class->misc_layout( 'frontend_items_sub_cat_content', $content );

				if ( $i < ( $admin_total_items - 1 ) && $i < $nb_total_items && $i < ( $nb_items_cat - 1 ) ) {
					$output .= ', '; // add comma to every connected movie but the last.
				}
			}
		}
		return $output;
	}

	/**
	 * Display the Popup version of the module, all results are displayed in one line comma-separated
	 * Array of results is sorted by column
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module_popup( string $item_name, array $item_results, int $nb_total_items ): string {

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		foreach ( Get_Options_Movie::get_list_connect_cat() as $category => $data_explain ) {

			// @since 4.8: some cats in get_list_connect_cat() may actually not exists, should be updated
			if ( ! isset( $item_results[ $category ] ) ) {
				continue;
			}

			// Total items for this category.
			$nb_items_cat = count( $item_results[ $category ] );

			for ( $i = 0; $i < $nb_total_items; $i++ ) {
				if ( ! isset( $item_results[ $category ][ $i ]['titleId'] ) || ! isset( $item_results[ $category ][ $i ]['titleName'] ) ) {
					continue;
				}

				// Add layout.
				$output .= $i === 0 ? $this->output_class->misc_layout( 'frontend_items_sub_cat_parent', $data_explain ) : '';

				// Add internal link.
				$output .= parent::get_film_url( $item_results[ $category ][ $i ]['titleId'], $item_results[ $category ][ $i ]['titleName'] );
				// Add year.
				$output .= isset( $item_results[ $category ][ $i ]['year'] ) ? ' (' . $item_results[ $category ][ $i ]['year'] . ')' : '';
				// Add description.
				$output .= isset( $item_results[ $category ][ $i ]['description'] ) ? ' (<i>' . $item_results[ $category ][ $i ]['description'] . '</i>)' : '';
				// Add comma to every item but the last.
				$output .= ( $i < ( $nb_total_items - 1 ) && $i < ( $nb_items_cat - 1 ) ) ? ', ' : '';
				// Close the frontend_items_sub_cat_parent layout
				$output .= ( $i === ( $nb_items_cat - 1 ) || $i === ( $nb_total_items - 1 ) ) ? $this->output_class->misc_layout( 'items_sub_cat_parent_close' ) : '';
			}
		}
		return $output;
	}
}
