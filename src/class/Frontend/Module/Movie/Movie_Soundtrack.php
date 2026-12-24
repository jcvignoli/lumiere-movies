<?php
/**
 * Class for displaying movies module Soundtrack.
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
 * Method to display soundtrack for movies
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type SoundtrackDef from \Lumiere\Vendor\Imdb\Title
 * @phpstan-extends Parent_Module<'soundtrack', SoundtrackDef, \Lumiere\Vendor\Imdb\Title>
 * @phan-extends Parent_Module<'soundtrack', list<array{soundtrack: string,credits: list<string>, creditSplit: array{creditors: list<array{creditType: string|null, name: string, nameId: string|null, attribute: string|null }>, comment: list<string> } }>, \Lumiere\Vendor\Imdb\Title>
 */
final class Movie_Soundtrack extends Parent_Module {

	/**
	 * Display the main module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		/** @phpstan-var SoundtrackDef $item_results */
		$item_results = $imdb_class->$item_name();
		$nb_total_items = count( $item_results );
		$admin_total_items = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : 0;

		if ( $nb_total_items === 0 ) {
			return '';
		}

		if ( $this->is_popup_page() === true ) { // Method in trait Main.
			return $this->get_module_popup( $item_name, $item_results, $nb_total_items );
		}

		$total_displayed = $admin_total_items > $nb_total_items ? $nb_total_items : $admin_total_items;
		$output = $this->output_class->misc_layout(
			'frontend_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $total_displayed )[ $item_name ] )
		);

		for ( $i = 0; $i < $admin_total_items && ( $i < $nb_total_items ); $i++ ) {

			$output .= ucfirst( strtolower( $item_results[ $i ]['soundtrack'] ) );
			$output .= isset( $item_results[ $i ]['credits'][0] ) ? ' <i>' . $item_results[ $i ]['credits'][0] . '</i>' : '';
			if ( isset( $item_results[ $i ]['creditSplit']['creditors'][0]['name'] ) && isset( $item_results[ $i ]['creditSplit']['creditors'][0]['nameId'] ) ) {
				$output .= ' <i>' . $item_results[ $i ]['creditSplit']['creditors'][0]['creditType'] . ' ';
				$output .= parent::get_popup_person( $item_results[ $i ]['creditSplit']['creditors'][0]['nameId'], $item_results[ $i ]['creditSplit']['creditors'][0]['name'] );
				$output .= '</i>';
			}
			if ( $i < ( $admin_total_items - 1 ) && $i < ( $nb_total_items - 1 ) ) {
				$output .= ', ';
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

		$nb_rows_display_clickmore = 5;

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {

			$output .= "\n\t\t\t\t\t" . ucfirst( strtolower( $item_results[ $i ]['soundtrack'] ) );

			if (
				isset( $item_results[ $i ]['creditSplit']['creditors'][0]['name'] )
				&& isset( $item_results[ $i ]['creditSplit']['creditors'][0]['nameId'] )
			) {
				$output .= ' <i>' . $item_results[ $i ]['creditSplit']['creditors'][0]['creditType'] . ' ' . parent::get_film_url( $item_results[ $i ]['creditSplit']['creditors'][0]['nameId'], $item_results[ $i ]['creditSplit']['creditors'][0]['name'] ) . '</i>';
			}
			$output .= ( $i < $nb_total_items - 1 ) ? ', ' : '';

			if ( $i === $nb_rows_display_clickmore ) {
				$isset_next = isset( $item_results[ $i + 1 ] ) ? true : false;
				$output .= $isset_next === true ? $this->output_class->misc_layout( 'see_all_start', Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] ) : '';
			}

			if ( $i > $nb_rows_display_clickmore && $i === ( $nb_total_items - 1 ) ) {
				$output .= $this->output_class->misc_layout( 'see_all_end' );
			}

		}
		return $output;
	}
}
