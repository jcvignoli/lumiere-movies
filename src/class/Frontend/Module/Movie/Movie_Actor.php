<?php
/**
 * Class for displaying movies module Actor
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
 * Display actors in movies
 *
 * @since 4.5 new class
 * @since 4.8.2 Using interface
 *
 * @phpstan-import-type CastMemberDef from \Lumiere\Vendor\Imdb\Title
 * @phpstan-extends Parent_Module<'actor', array<CastMemberDef>, \Lumiere\Vendor\Imdb\Title>
 * @phan-type ActorsArray = array{imdb: string|null, name: string|null, alias: string|null, credited: bool, character: list<string>, comment: list<string>, thumb: string|null }
 * @phan-extends Parent_Module<'actor', array<ActorsArray>, \Lumiere\Vendor\Imdb\Title>
 * @implements Interface_Movie_Taxonomy<'actor'>
 * @implements Interface_Module_Two_Columns<'actor'>
 */
final class Movie_Actor extends Parent_Module implements Interface_Movie_Taxonomy, Interface_Module_Two_Columns {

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
	 * Display the module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {

		/** @phpstan-var array<CastMemberDef> $item_results */
		/** @phan-var array<ActorsArray> $item_results */
		$item_results = $imdb_class->cast();
		$admin_total_items = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : 0;
		$nb_total_items = count( $item_results );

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

			$output .= $this->output_class->misc_layout(
				'two_columns_first',
				parent::get_popup_person( $item_results[ $i ]['imdb'] ?? '', $item_results[ $i ]['name'] ?? '' )
			);

			$second_column = isset( $item_results[ $i ]['character'][0] ) && strlen( $item_results[ $i ]['character'][0] ) > 0
				? $item_results[ $i ]['character'][0]
				: '<i>' . __( 'role unknown', 'lumiere-movies' ) . '</i>';

			$output .= $this->output_class->misc_layout(
				'two_columns_second',
				$second_column
			);

		}

		return $output;
	}

	/**
	 * Display the Popup version of the module, all results are displayed in one line comma-separated
	 *
	 * @since 4.6.2 Click more added, since a lot of actors are displayed in popup main display
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module_popup( string $item_name, array $item_results, int $nb_total_items ): string {

		$output = $this->output_class->misc_layout( 'popup_subtitle_item', ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] ) );

		$nb_rows_click_more = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : $nb_total_items; /** max number of movies before breaking with "see all" */

		// Sort by column name the array of results.
		// $column_item_results = array_column( $item_results, 'name' );
		// array_multisort( $column_item_results, SORT_ASC, $item_results ); // Keep sorting by actor popularity

		for ( $i = 0; $i < $nb_total_items; $i++ ) {

			// Display a "show more" after XX results
			if ( $i === $nb_rows_click_more ) {
				$isset_next = isset( $item_results[ $i + 1 ] ) ? true : false;
				$output .= $isset_next === true ? $this->output_class->misc_layout( 'see_all_start' ) : '';
			}
			if ( $i > 0 && $i < $nb_total_items - 1 && $i !== $nb_rows_click_more ) {
				$output .= ', ';
			}
			$output .= parent::get_person_url( $item_results[ $i ]['imdb'] ?? '', $item_results[ $i ]['name'] ?? '' );

			if ( $i > $nb_rows_click_more && $i === ( $nb_total_items - 1 ) ) {
				$output .= $this->output_class->misc_layout( 'see_all_end' );
			}
		}
		return $output;
	}

	/**
	 * Display the Popup version of the module, displaying all results on two columns
	 *
	 * @param \Lumiere\Vendor\Imdb\Title $imdb_class IMDbPHP title class
	 * @param 'actor' $item_name The name of the item
	 */
	#[\Override]
	public function get_module_popup_two_columns( \Lumiere\Vendor\Imdb\Title $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->cast();
		$nb_total_items = count( $item_results );

		// if no result, exit.
		if ( $nb_total_items === 0 ) {
			return '';
		}

		$output = $this->output_class->misc_layout( 'popup_subtitle_item', ucfirst( Get_Options_Movie::get_all_fields( $nb_total_items )[ $item_name ] ) );

		for ( $i = 0; $i < $nb_total_items; $i++ ) {

			$output .= $this->output_class->misc_layout( 'two_columns_first', $item_results[ $i ]['character'][0] ?? '<i>' . __( 'role unknown', 'lumiere-movies' ) . '</i>' );

			$output .= $this->output_class->misc_layout( 'two_columns_second', parent::get_person_url( $item_results[ $i ]['imdb'] ?? '', $item_results[ $i ]['name'] ?? '' ) );

		}
		return $output;
	}

	/**
	 * Display the Taxonomy module version
	 * {@inheritDoc}
	 */
	#[\Override]
	public function get_module_taxo( \Lumiere\Vendor\Imdb\Title $imdb_class, string $item_name ): string {

		$item_results = $imdb_class->cast();
		$admin_total_items = $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) !== null ? intval( $this->settings->get_movie_option( 'imdbwidget' . $item_name . 'number' ) ) : 0;
		$nb_total_items = count( $item_results );

		if ( $nb_total_items === 0 ) {
			return '';
		}

		$total_displayed = $admin_total_items > $nb_total_items ? $nb_total_items : $admin_total_items;
		$output = $this->output_class->misc_layout( 'frontend_subtitle_item', ucfirst( Get_Options_Movie::get_all_fields( $total_displayed )[ $item_name ] ) );

		for ( $i = 0; ( $i < $nb_total_items ) && ( $i < $admin_total_items ); $i++ ) {

			// If either name or character are not available, jump.
			if ( ! isset( $item_results[ $i ]['character'][0] ) || ! isset( $item_results[ $i ]['name'] ) ) {
				continue;
			}

			$taxo_options = $this->add_taxo_class->create_taxonomy_options(
				$item_name,
				$item_results[ $i ]['name'],
				$this->settings->get_admin_options()
			);
			$output .= $this->output_class->get_taxo_layout_items(
				$imdb_class->title() ?? __( 'Unknown', 'lumiere-movies' ),
				$taxo_options,
				$this->add_taxo_class->get_taxonomy_url_href( $taxo_options['taxonomy_term'], $taxo_options['custom_taxonomy_fullname'] ),
				esc_attr( $item_results[ $i ]['character'][0] )
			);

		}
		return $output;
	}
}
