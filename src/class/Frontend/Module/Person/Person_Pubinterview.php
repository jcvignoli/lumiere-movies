<?php
/**
 * Class for displaying person module Pubinterview.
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
 * Method to display pubinterview for persons
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type PublicityDef from \Lumiere\Vendor\Imdb\Name
 * @phpstan-extends Parent_Module<'pubinterview', list<PublicityDef>, \Lumiere\Vendor\Imdb\Name>
 * @phan-type PublicityDefPhan = array{ publication: string|null, regionId: string|null, title: string|null, date: array{ day: int, month: int, year: int|null }, reference: string, authors: list<string> }
 * @phan-extends Parent_Module<'pubportrayal', list<PublicityDefPhan>, \Lumiere\Vendor\Imdb\Name>
 */
final class Person_Pubinterview extends Parent_Module {

	/**
	 * Display the main module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->$item_name();
		$nb_total_items = count( $item_results );
		$nb_rows_click_more = $this->settings->get_person_option( 'number' )[ $item_name . '_number' ] !== null ? intval( $this->settings->get_person_option( 'number' )[ $item_name . '_number' ] ) : 5; /** max number of movies before breaking with "see all" */

		if ( $nb_total_items === 0 ) {
			return '';
		}

		if ( $this->is_popup_page() === true ) { // Method in trait Main.
			return $this->get_module_popup( $item_name, $item_results, $nb_total_items );
		}

		$output = $this->output_class->misc_layout(
			'frontend_subtitle_item',
			ucfirst( Get_Options_Person::get_all_person_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {
			$output .= isset( $item_results[ $i ] ) && isset( $item_results[ $i ]['title'] ) ? '<i>' . $item_results[ $i ]['title'] . '</i> ' : '';
			if ( isset( $item_results[ $i ]['date']['year'] ) && strlen( strval( $item_results[ $i ]['date']['year'] ) ) > 1 ) {
				$output .= ' (' . strval( $item_results[ $i ]['date']['year'] ) . ')';
			}
			if ( isset( $item_results[ $i ]['reference'] ) && strlen( $item_results[ $i ]['reference'] ) !== 0 ) {
				$output .= ' ' . $item_results[ $i ]['reference'];
			}
			// Display a "show more" after XX results, only if a next result exists.
			if ( $i === $nb_rows_click_more ) {
				$isset_next = isset( $item_results[ $i + 1 ] ) ? true : false;
				$output .= $isset_next === true ? "\t\t\t" . $this->output_class->misc_layout( 'see_all_start' ) : '';
			}

			if ( $i > $nb_rows_click_more && $i === ( $nb_total_items - 1 ) ) {
				$output .= $this->output_class->misc_layout( 'see_all_end' );
			}
			if ( $i < $nb_total_items - 1 ) {
				$output .= ', ';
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

		$nb_rows_click_more = 5; /** max number of movies before breaking with "see all" */

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Person::get_all_person_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {
			$output .= isset( $item_results[ $i ] ) && isset( $item_results[ $i ]['title'] ) ? '<i>' . $item_results[ $i ]['title'] . '</i> ' : '';
			if ( isset( $item_results[ $i ]['date']['year'] ) && strlen( strval( $item_results[ $i ]['date']['year'] ) ) > 1 ) {
				$output .= ' (' . strval( $item_results[ $i ]['date']['year'] ) . ')';
			}
			if ( isset( $item_results[ $i ]['reference'] ) && strlen( $item_results[ $i ]['reference'] ) !== 0 ) {
				$output .= ' ' . $item_results[ $i ]['reference'];
			}
			// Display a "show more" after XX results, only if a next result exists.
			if ( $i === $nb_rows_click_more ) {
				$isset_next = isset( $item_results[ $i + 1 ] ) ? true : false;
				$output .= $isset_next === true ? "\t\t\t" . $this->output_class->misc_layout( 'see_all_start' ) : '';
			}

			if ( $i > $nb_rows_click_more && $i === ( $nb_total_items - 1 ) ) {
				$output .= $this->output_class->misc_layout( 'see_all_end' );
			}
			if ( $i < $nb_total_items - 1 ) {
				$output .= ', ';
			}
		}
		return $output;
	}
}
