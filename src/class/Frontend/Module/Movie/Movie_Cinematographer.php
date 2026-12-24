<?php
/**
 * Class for displaying movies module Cinematographer.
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
use Lumiere\Config\Settings_Service;
use Lumiere\Frontend\Link_Maker\Interface_Linkmaker;
use Lumiere\Frontend\Module\Interface_Movie_Taxonomy;
use Lumiere\Frontend\Module\Interface_Module_Two_Columns;
use Lumiere\Frontend\Module\Parent_Module;
use Lumiere\Frontend\Taxonomy\Add_Taxonomy;

/**
 * Method to display Cinematographer for movies
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type CreditsArrayDef from \Lumiere\Vendor\Imdb\Title
 * @phpstan-extends Parent_Module<'cinematographer', CreditsArrayDef, \Lumiere\Vendor\Imdb\Title>
 * @phan-type CreditsArrayDefPhan = array<int, array{imdb: string, name: string, jobs?: array<int, string>}>
 * @phan-extends Parent_Module<'cinematographer', CreditsArrayDefPhan, \Lumiere\Vendor\Imdb\Title>
 * @implements Interface_Movie_Taxonomy<'cinematographer'>
 * @implements Interface_Module_Two_Columns<'cinematographer'>
 */
final class Movie_Cinematographer extends Parent_Module implements Interface_Movie_Taxonomy, Interface_Module_Two_Columns {

	/**
	 * Constructor
	 */
	public function __construct(
		protected Settings_Service $settings,
		protected Interface_Linkmaker $link_maker,
		protected Add_Taxonomy $add_taxo_class = new Add_Taxonomy()
	) {
		parent::__construct( settings: $this->settings, link_maker: $this->link_maker );
	}

	/**
	 * Display the main module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->$item_name();
		$nb_total_items = count( $item_results );

		// if no result, exit.
		if ( $nb_total_items === 0 ) {
			return '';
		}

		if ( $this->is_popup_page() === true ) { // Method in trait Main.
			return $this->get_module_popup( $item_name, $item_results, $nb_total_items );
		}

		$output = $this->output_class->misc_layout(
			'frontend_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {
			$output .= parent::get_popup_person( $item_results[ $i ]['imdb'], $item_results[ $i ]['name'] );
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

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++  ) {

			$output .= parent::get_person_url( $item_results[ $i ]['imdb'], $item_results[ $i ]['name'] );

			if ( $i < ( $nb_total_items - 1 ) ) {
				$output .= ', ';
			}

		}
		return $output;
	}

	/**
	 * Display the Popup version of the module, displaying all results on two columns
	 *
	 * @param \Lumiere\Vendor\Imdb\Title $imdb_class IMDbPHP title class
	 * @param 'cinematographer' $item_name The name of the item
	 */
	#[\Override]
	public function get_module_popup_two_columns( \Lumiere\Vendor\Imdb\Title $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->$item_name();
		$nb_total_items = count( $item_results );

		// if no result, exit.
		if ( $nb_total_items === 0 ) {
			return '';
		}

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {

			$output .= $this->output_class->misc_layout(
				'two_columns_first',
				implode( ', ', $item_results[ $i ]['jobs'] )
			);

			$output .= $this->output_class->misc_layout( 'two_columns_second', parent::get_person_url( $item_results[ $i ]['imdb'], $item_results[ $i ]['name'] ) );

		}
		return $output;
	}

	/**
	 * Display the Taxonomy module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module_taxo( \Lumiere\Vendor\Imdb\Title $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->$item_name();
		$nb_total_items = count( $item_results );

		// if no result, exit.
		if ( $nb_total_items === 0 ) {
			return '';
		}

		$output = $this->output_class->misc_layout(
			'popup_subtitle_item',
			ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] )
		);

		for ( $i = 0; $i < $nb_total_items; $i++ ) {
			$taxo_options = $this->add_taxo_class->create_taxonomy_options( 'cinematographer', $item_results[ $i ]['name'], $this->settings->get_admin_options() );
			$output .= $this->output_class->get_taxo_layout_items(
				$imdb_class->title() ?? __( 'Unknown', 'lumiere-movies' ),
				$taxo_options,
				$this->add_taxo_class->get_taxonomy_url_href( $taxo_options['taxonomy_term'], $taxo_options['custom_taxonomy_fullname'] )
			);
			if ( $i < $nb_total_items - 1 ) {
				$output .= ', ';
			}
		}
		return $output;
	}
}
