<?php
/**
 * Parent class for all modules
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Frontend\Module;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Get_Options;
use Lumiere\Config\Settings_Service;
use Lumiere\Enums\Item_Type;
use Lumiere\Frontend\Layout\Output;
use Lumiere\Frontend\Link_Maker\Interface_Linkmaker;
use Lumiere\Frontend\Main;
use Lumiere\Frontend\Module\Interface_Module;
use Lumiere\Plugins\Logger;

/**
 * Simplify coding, using most useful classes
 * @see \Lumiere\Frontend\Taxonomy\Add_Taxonomy extra class is only used in modules that need it
 * Child Module classes must declare "@extends Parent_Module<@template1, @template2, etc>"
 *
 * @since 4.5 new class
 * @since 4.8.2 using Interface_Module
 *
 * @template ModName of string
 * @template PopArray of array
 * @template ImdbClass of \Lumiere\Vendor\Imdb\Title|\Lumiere\Vendor\Imdb\Name
 *
 * @implements Interface_Module<ModName, PopArray, ImdbClass>
 * @phan-suppress PhanGenericConstructorTypes
 */
class Parent_Module implements Interface_Module {

	/**
	 * Traits
	 */
	use Main;

	/**
	 * Constructor
	 */
	public function __construct(
		protected Settings_Service $settings,
		protected Interface_Linkmaker $link_maker,
		protected Output $output_class = new Output(),
		protected Logger $logger = new Logger(),
	) {}

	/**
	 * Build internal link for person (no popup)
	 * Add a nounce
	 * Should be used in POPUPS
	 * Caution: these links ARE NOT changed according to Linkmaker classes
	 *
	 * @since 4.6.2 added polylang filter, that ensure the links take into accout Polylang /lang if Polylang is active
	 *
	 * @param string $imdb_id The imdb id of the person
	 * @param string $name The person's name
	 */
	protected function get_person_url( string $imdb_id, string $name = '' ): string {
		$url = wp_nonce_url( Get_Options::get_popup_url( Item_Type::PERSON, site_url() ) . '?mid=' . $imdb_id, 'popup_nonce' );
		return "\n\t\t\t\t\t\t" . $this->output_class->get_link(
			'internal_with_spinner',
			apply_filters( 'lumiere_polylang_rewrite_url_with_lang', $url ), // Polylang filter, adds "/lang" to URL if active.
			$name,
		);
	}

	/**
	 * Build internal url for movies (no popup)
	 * Adds a nounce
	 * Should be used in POPUPS
	 * Caution: these links ARE NOT changed according to Linkmaker classes
	 *
	 * @since 4.6.2 added polylang filter, that ensure the links take into accout Polylang /lang if Polylang is active
	 *
	 * @param string $imdb_id The imdb id of the movie
	 * @param string $title The movie's title
	 */
	protected function get_film_url( string $imdb_id, string $title = '' ): string {
		$url = wp_nonce_url( Get_Options::get_popup_url( Item_Type::MOVIE, site_url() ) . '?mid=' . $imdb_id, 'popup_nonce' );
		return "\n\t\t\t\t\t\t" . $this->output_class->get_link(
			'internal_with_spinner',
			apply_filters( 'lumiere_polylang_rewrite_url_with_lang', $url ), // Polylang plugin filter, adds "/lang" to URL if active.
			$title,
		);
	}

	/**
	 * Build Popup url for person
	 * Should be used in FRONTEND, to get a popup link (if relevant according to the current Link_Maker used)
	 * Adds a nounce
	 *
	 * These links ARE changed according to Linkmaker
	 * @param string $imdb_id The imdb id of the person
	 * @param string $name The person's name
	 */
	protected function get_popup_person( string $imdb_id, string $name ): string {
		return $this->link_maker->get_popup_people( $imdb_id, $name );
	}

	/**
	 * Build Popup link for films using the imdb_id
	 * Should be used in FRONTEND, to get a popup link (if relevant according to the current Link_Maker used)
	 * Add a nounce
	 * These links ARE changed according to Linkmaker
	 * @param string $imdb_id The imdb id of the movie
	 * @param string $title The movie's title
	 */
	protected function get_popup_film_byid( string $imdb_id, string $title ): string {
		return $this->link_maker->get_popup_film_id( $imdb_id, $title, '' /* specific extra class */ );
	}

	/**
	 * Build Popup link for films using the movie's title
	 * Should be used in FRONTEND, to get a popup link (if relevant according to the current Link_Maker used)
	 * Add a nounce
	 * These links ARE changed according to Linkmaker
	 * @param string $title The movie's title
	 */
	protected function get_popup_film_bytitle( string $title ): string {
		return $this->link_maker->get_popup_film_title( $title, '' /* specific extra class */ );
	}

	/**
	 * Build external urls
	 *
	 * @param string $title The text to be embeded
	 * @param string $url The external url
	 */
	protected function get_external_url( string $title, string $url ): string {
		return $this->link_maker->get_external_url( $title, $url );
	}

	/**
	 * fake Interface_Module implementation
	 * @param ImdbClass $imdb_class
	 * @param ModName $item_name
	 */
	#[\Override]
	public function get_module( object $imdb_class, string $item_name ): string {
		return '';
	}
	/**
	 * fake Interface_Module implementation
	 * @param ModName $item_name
	 * @param PopArray $item_results
	 * @param int $nb_total_items
	 */
	#[\Override]
	public function get_module_popup( string $item_name, array $item_results, int $nb_total_items ): string {
		return '';
	}

	/**
	 * Flatten grouped keyword arrays into a list of keyword strings.
	 *
	 * @param array<mixed> $raw_keywords
	 * @return list<string>
	 */
	protected function flatten_keyword_texts( array $raw_keywords ): array {
		$flattened = [];

		foreach ( $raw_keywords as $group ) {
			if ( ! is_array( $group ) ) {
				continue;
			}

			foreach ( $group as $entry ) {
				if ( isset( $entry['text'] ) ) {
					$flattened[] = $entry['text'];
				}
			}
		}

		return $flattened;
	}
}
