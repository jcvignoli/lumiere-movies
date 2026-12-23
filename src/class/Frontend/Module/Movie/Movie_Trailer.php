<?php
/**
 * Class for displaying movies module Trailer.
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
 * Method to display Trailer for movies
 * Using video() method, not trailer()
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type TitleVideoDef from \Lumiere\Vendor\Imdb\Title
 * @phpstan-extends Parent_Module<'trailer', value-of<TitleVideoDef>, \Lumiere\Vendor\Imdb\Title>
 * @phan-extends Parent_Module<'trailer', list<array{id: array<string>|string|null, name: string, runtime: string, description: string, titleName: string, titleYear: int, playbackUrl: string|null, imageUrl: string|null}>, \Lumiere\Vendor\Imdb\Title>
 */
final class Movie_Trailer extends Parent_Module {

	/**
	 * Display the module
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->video(); // Title::video() works faster than Title::trailer()
		$item_results = $item_results['Trailer'] ?? []; // Two rows available: Clip and Trailer
		$admin_max_items = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : 0;
		$nb_total_items = count( $item_results );

		// if no results, exit.
		if ( $nb_total_items === 0 ) {
			return '';
		}

		if ( $this->is_popup_page() === true ) { // Method in trait Main.

			return $this->get_module_popup( $item_name, $item_results, $nb_total_items );
		}

		$total_displayed = $admin_max_items > $nb_total_items ? $nb_total_items : $admin_max_items;
		$output = $this->output_class->misc_layout(
			'frontend_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $total_displayed )[ $item_name ] )
		);

		for ( $i = 0; $i < $admin_max_items && $i < $nb_total_items; $i++ ) {

			if ( ! isset( $item_results[ $i ]['playbackUrl'] ) ) {
				continue;
			}

			$output .= $this->link_maker->get_trailer( $item_results[ $i ]['playbackUrl'], $item_results[ $i ]['name'] );

			if ( $i < ( $admin_max_items - 1 ) && $i < ( $nb_total_items - 1 ) ) {
				$output .= ', '; // add comma to every trailer but the last.
			}
		}
		return $output;
	}

	/**
	 * Display the Popup version of the module
	 *
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module_popup( string $item_name, array $item_results, int $nb_total_items ): string {

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {
			if ( ! isset( $item_results[ $i ]['playbackUrl'] ) ) {
				continue;
			}
			$output .= $this->link_maker->get_trailer( $item_results[ $i ]['playbackUrl'], $item_results[ $i ]['name'] );
			if ( $i < $nb_total_items - 1 ) {
				$output .= ', '; // add comma to every trailer but the last.
			}
		}
		return $output;
	}
}
