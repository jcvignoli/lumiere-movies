<?php
/**
 * Class for displaying movies module Trivia.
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
 * Method to display trivia for movies
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type TriviaArrayDef from \Lumiere\Vendor\Imdb\Title
 * @phpstan-extends Parent_Module<'trivia', TriviaArrayDef, \Lumiere\Vendor\Imdb\Title>
 * @phan-type TriviaArrayDefPhan = array<string, list<array{content: string|null, names: list<array{name: string|null, id: string|null}>, trademark: string|null, isSpoiler: bool}>>
 * @phan-extends Parent_Module<'trivia', TriviaArrayDefPhan, \Lumiere\Vendor\Imdb\Title>
 */
final class Movie_Trivia extends Parent_Module {

	/**
	 * Display the main module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->$item_name();
		$nb_total_items = 0;
		$admin_total_items = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : 0;

		foreach ( $item_results as $trivia_type => $trivia_content ) {
			// Process only categories in settings.
			if ( in_array( $trivia_type, Get_Options_Movie::get_list_trivia_cat(), true ) === true ) {
				$nb_total_items += count( $trivia_content );
			}
		}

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

		foreach ( $item_results as $trivia_cat => $trivia_content ) {

			// Process only categories in settings.
			if ( in_array( $trivia_cat, Get_Options_Movie::get_list_trivia_cat(), true ) === false ) {
				continue;
			}

			for ( $i = 0; $i < $total_displayed; $i++ ) {
				if ( ! isset( $item_results[ $trivia_cat ][ $i ]['content'] ) ) {
					continue;
				}
				$output .= $this->output_class->misc_layout( 'frontend_items_sub_cat_parent', Get_Options_Movie::get_list_trivia_cat() [ $trivia_cat ] );
				$output .= $this->output_class->misc_layout( 'frontend_items_sub_cat_content', $item_results[ $trivia_cat ][ $i ]['content'] );

			}
		}
		return $output;
	}

	/**
	 * Display the Popup version of the module
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module_popup( string $item_name, array $item_results, int $nb_total_items ): string {

		$translated_item = Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ];
		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( $translated_item )
		);

		$overall_loop = 1;

		foreach ( $item_results as $trivia_cat => $trivia_content ) {

			// Process only categories in settings.
			if ( in_array( $trivia_cat, Get_Options_Movie::get_list_trivia_cat(), true ) === false ) {
				continue;
			}

			for ( $i = 0; $i < $nb_total_items; $i++ ) {

				$text = $item_results[ $trivia_cat ][ $i ]['content'] ?? '';

				// It may be empty, continue to the next result.
				if ( strlen( $text ) === 0 ) {
					continue;
				}

				$output .= $this->output_class->misc_layout( 'numbered_list', strval( $overall_loop ), Get_Options_Movie::get_list_trivia_cat() [ $trivia_cat ], $text );

				if ( $overall_loop === 5 ) {
					$isset_next = isset( $item_results[ $trivia_cat ][ $overall_loop + 1 ] ) ? true : false;
					$output .= $isset_next === true ? $this->output_class->misc_layout( 'click_more_start', $translated_item ) : '';
				}

				if ( $overall_loop > 5 && $overall_loop === $nb_total_items ) {
					$output .= $this->output_class->misc_layout( 'click_more_end' );
				}
				$overall_loop++;
			}
		}
		return $output;
	}
}
