<?php
/**
 * Class for displaying person module Pubprints.
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Frontend\Module\Person;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Get_Options_Person;
use Lumiere\Frontend\Module\Parent_Module;

/**
 * Method to display Pubprints for persons
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-type Pubprints array{title: string|null, author: list<string>|null, publisher: string|null, isbn: string|null}
 * @phpstan-extends Parent_Module<'pubprints', list<Pubprints>, \Lumiere\Vendor\Imdb\Name>
 * @phan-type PubprintsPhan = array{title: string|null, author: list<string>|null, publisher: string|null, isbn: string|null}
 * @phan-extends Parent_Module<'pubprints', list<PubprintsPhan>, \Lumiere\Vendor\Imdb\Name>
 */
final class Person_Pubprints extends Parent_Module {

	/**
	 * Display the main module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->$item_name();
		$nb_total_items = count( $item_results );

		if ( $nb_total_items === 0 ) {
			return '';
		}

		if ( $this->is_popup_page() === true ) { // Method in trait Main.
			return $this->get_module_popup( $item_name, $item_results, $nb_total_items );
		}

		$nb_rows_display_clickmore = $this->settings->get_person_option( 'number' )[ $item_name . '_number' ] !== null ? intval( $this->settings->get_person_option( 'number' )[ $item_name . '_number' ] ) : 10; /** max number of movies before breaking with "see all" */

		$output = $this->output_class->misc_layout(
			'frontend_subtitle_item',
			ucfirst( Get_Options_Person::get_all_person_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {

			if ( isset( $item_results[ $i ]['author'][0] ) && strlen( $item_results[ $i ]['author'][0] ) > 0 ) {
				$output .= "\n\t\t" . $item_results[ $i ]['author'][0];
			}

			if ( isset( $item_results[ $i ]['title'] ) && strlen( $item_results[ $i ]['title'] ) > 0 ) {
				$output .= ' &ldquo;<i>' . $item_results[ $i ]['title'] . '</i>&rdquo;';
			}

			// Display a "click to show more" after XX results
			if ( $i === $nb_rows_display_clickmore ) {
				$isset_next = isset( $item_results[ $i + 1 ] ) ? true : false;
				$output .= $isset_next === true ? $this->output_class->misc_layout( 'see_all_start', $item_name ) : '';
			}

			if ( $i < ( $nb_total_items - 1 ) ) {
				$output .= ', ';
			}

			if ( $i === ( $nb_total_items - 1 ) ) {
				$output .= "\n\t" . '</span>';
			}

			// End of "click to show more"
			if ( $i > $nb_rows_display_clickmore && $i === ( $nb_total_items - 1 ) ) {
				$output .= $this->output_class->misc_layout( 'see_all_end' );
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

		$nb_rows_display_clickmore = 5;

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Person::get_all_person_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {
			$authors = $item_results[ $i ]['author'] ?? null;
			if ( is_array( $authors ) && isset( $authors[0] ) && strlen( $authors[0] ) > 0 ) {
				$output .= "\n\t\t" . $authors[0];
			}
			$title = $item_results[ $i ]['title'];
			if ( isset( $title ) && strlen( $title ) > 0 ) {
				$output .= ' &ldquo;<i>' . $title . '</i>&rdquo;';
			}

			// Display a "click to show more" after XX results
			if ( $i === $nb_rows_display_clickmore ) {
				$isset_next = isset( $item_results[ $i + 1 ] ) ? true : false;
				$output .= $isset_next === true ? $this->output_class->misc_layout( 'see_all_start', $item_name ) : '';
			}

			if ( $i < ( $nb_total_items - 1 ) ) {
				$output .= ', ';
			}

			// End of "click to show more"
			if ( $i > $nb_rows_display_clickmore && $i === ( $nb_total_items - 1 ) ) {
				$output .= $this->output_class->misc_layout( 'see_all_end' );
			}
		}
		return $output;
	}
}
