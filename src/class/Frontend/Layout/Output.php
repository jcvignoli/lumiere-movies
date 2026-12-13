<?php
/**
 * Class for displaying movies' layout.
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Frontend\Layout;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Options\Admin_Options;

/**
 * Layouts
 *
 * @since 4.4 Class created, using methods that were in Front_Parser
 */
class Output {

	/**
	 * Display misceallenous layouts
	 *
	 * @param string $selector Select which column to return
	 * @param string $text_one Optional, an extra text to use
	 * @param string $text_two Optional, an extra text to use
	 * @param string $text_three Optional, an extra text to use
	 * @return string
	 */
	public function misc_layout( string $selector, string $text_one = '', string $text_two = '', string $text_three = '' ): string {
		$container = [
			/* translators: %1s is a movie field string, such as director, actor */
			'click_more_start'               => "\n\t\t\t<!-- start hidesection -->\n\t\t\t" . '<div class="activatehidesection lumiere_align_center"><span class="lumiere_bold">(' . wp_sprintf( esc_html__( 'click to show more %1s', 'lumiere-movies' ), esc_html( $text_one ) ) . ')</span></div>' . "\n\t\t\t<div class=\"hidesection\">",
			'click_more_end'                 => "\n\t\t\t</div>\n\t\t\t<!-- end hidesection -->",
			'see_all_start'                  => "\n\t\t\t<!-- start hidesection -->\n\t\t\t" . '&nbsp;<span class="activatehidesection lumiere_font_small"><strong>(' . esc_html__( 'see all', 'lumiere-movies' ) . ")</strong></span>\n\t\t\t<span class=\"hidesection\">",
			'see_all_end'                    => "\n\t\t\t</span>\n\t\t\t<!-- end hidesection -->",
			'frontend_items_sub_cat_parent'  => "\n\t\t\t\t<br>\n\t\t\t\t<span class=\"lum_results_section_subtitle_parent\">\n\t\t\t\t\t<span class=\"lum_results_section_subtitle_subcat\">" . esc_html( $text_one ) . '</span>: ',
			// $text_one contains HTML, using wp_kses_post()
			'frontend_items_sub_cat_content' => "\n\t\t\t\t\t<span class=\"lum_results_section_subtitle_subcat_content\">" . wp_kses_post( $text_one ) . "</span>\n\t\t\t\t</span>",
			'items_sub_cat_parent_close'     => "\n\t\t\t\t\t</span>\n\t\t\t\t</span>",
			// $text_one contains HTML, using wp_kses_post()
			'two_columns_first'              => "\n\t\t\t<div class=\"lumiere_align_center lumiere_container\">\n\t\t\t\t<div class=\"lumiere_align_left lumiere_flex_auto\">" . wp_kses_post( $text_one ) . "\n\t\t\t\t</div>", // $text_one contains HTML from get_link() or similar
			'two_columns_second'             => "\n\t\t\t\t<div class=\"lumiere_align_right lumiere_flex_auto\">" . $text_one . "\n\t\t\t\t</div>\n\t\t\t</div>",
			'frontend_title'                 => "\n\t\t\t<span id=\"title_" . esc_attr( preg_replace( '/[^A-Za-z0-9\-]/', '', $text_one ) ?? '' ) . '">' . esc_html( $text_one ) . '</span>',
			'frontend_subtitle_item'         => "\n\t\t\t<span class=\"lum_results_section_subtitle\">" . esc_html( $text_one ) . ':</span>',
			'popup_title_film'               => "\n\t\t\t<div class=\"titrefilm\" id=\"title_" . esc_attr( preg_replace( '/[^A-Za-z0-9\-]/', '', $text_one ) ?? '' ) . '">' . esc_html( $text_one ) . '</div><div class="lumiere_align_center"><span class="lum_minus10">' . esc_html( $text_two ) . '</span></div>',
			'popup_title_perso'              => "\n\t\t\t<div class=\"identity\">" . esc_html( $text_one ) . '</div>',
			'popup_subtitle_item'            => "\n\t\t\t\t<span class=\"lum_results_section_subtitle\">" . esc_html( $text_one ) . '</span>',
			// $text_three contains HTML, using wp_kses_post()
			'numbered_list'                  => "\n\t\t\t<div>\n\t\t\t\t[#" . esc_html( strval( $text_one ) ) . '] <i>' . esc_html( $text_two ) . '</i>&nbsp;' . wp_kses_post( $text_three ) . "\n\t\t\t" . '</div>',
			'frontend_no_results'            => "\n\t\t\t<span class=\"lumiere_font_small\">" . esc_html( $text_one ) . '</span>',
			// $text_three contains HTML, using wp_kses_post()
			'date_outside'                   => "\n\n\t\t\t\t\t\t\t\t\t\t\t<!-- " . esc_html( $text_one ) . " -->\n\t\t\t\t<div class=\"lumiere-lines-common lumiere-lines-common_" . esc_attr( $text_two ) . "\">\n\t\t\t\t\t<span class=\"lumiere_font_small\">" . wp_kses_post( $text_three ) . "\n\t\t\t\t\t</span>\n\t\t\t\t</div>",
			'date_inside'                    => "\n\t\t\t\t\t\t<span class=\"lum_results_section_subtitle\">" . esc_html( $text_one ) . '</span>' . esc_html( $text_two ),
		];
		return $container[ $selector ];
	}

	/**
	 * Display misceallenous links
	 *
	 * @param string $selector Select which column to return
	 * @param string $text_one Optional, an extra text to use
	 * @param string $text_two Optional, an extra text to use
	 * @param string $text_three Optional, an extra text to use
	 * @param string $text_four Optional, an extra text to use
	 * @return string
	 */
	public function get_link( string $selector, string $text_one = '', string $text_two = '', string $text_three = '', string $text_four = '' ): string {
		$container = [
			'taxonomy'              => "\n\t\t\t" . '<a id="' . esc_attr( $text_one ) . '" class="lum_link_taxo_page" href="' . esc_url( $text_two ) . '" title="' . esc_attr( $text_three ) . '">' . esc_html( $text_four ) . '</a>',
			'internal_with_spinner' => '<a rel="nofollow" class="lum_popup_internal_link lum_add_spinner" title="' . esc_attr( __( 'internal link', 'lumiere-movies' ) . ' ' . $text_two ) . '" href="' . esc_url( $text_one ) . '">' . esc_html( $text_two ) . '</a>',
		];
		return $container[ $selector ];
	}

	/**
	 * Function wrapping items with the theme selected in admin options
	 * Make sure the theme selected in admin options is used
	 * @see \Lumiere\Frontend\Movie\Movie_Factory::factory_items_methods()
	 *
	 * @param string                             $text              The text to be embeded with the layout
	 * @param string                             $item              The item to transform, such as director, title, etc
	 * @param Admin_Options|array<string, mixed> $imdb_admin_values Admin options DTO or array.
	 * @return string
	 */
	public function front_item_wrapper( string $text, string $item, Admin_Options|array $imdb_admin_values ): string {

		$item = sanitize_text_field( $item );
		$item_caps = strtoupper( $item );

		$output = "\n\t\t\t\t\t\t\t" . '<!-- ' . esc_html( $item ) . ' -->';
		$output .= "\n\t\t" . '<div class="';

		// title doesn't take item 'lumiere-lines-common' but a dedicated class instead.
		if ( $item !== 'title' ) {
			$output .= 'lumiere-lines-common ';
		}

		$theme = $imdb_admin_values instanceof Admin_Options
			? (string) $imdb_admin_values->imdbintotheposttheme
			: (string) ( $imdb_admin_values['imdbintotheposttheme'] ?? '' );
		$output .= 'lumiere-lines-common_' . esc_attr( $theme ) . ' imdbelement' . esc_attr( $item_caps ) . '_' . esc_attr( $theme );
		$output .= '">';
		$output .= wp_kses_post( $text );
		$output .= "\n\t\t" . '</div>';

		return $output;
	}

	/**
	 * Function wrapping with "<!-- Lumière! movies plugin -->" the final text
	 * Make sure the theme selected in admin options is used
	 * @see \Lumiere\Frontend\Movie\Front_Parser::lum_display_movies_box()
	 *
	 * @param Admin_Options|array<string, mixed> $imdb_admin_values Admin options DTO or array.
	 * @param string                             $text              The text to be embeded with the layout
	 * @return string
	 */
	public function front_main_wrapper( Admin_Options|array $imdb_admin_values, string $text ): string {
		$theme = $imdb_admin_values instanceof Admin_Options
			? (string) $imdb_admin_values->imdbintotheposttheme
			: (string) ( $imdb_admin_values['imdbintotheposttheme'] ?? '' );
		return "\n\t\t\t\t\t\t\t\t\t<!-- Lumière! movies plugin -->\n\t<div class=\"lum_results_frame lum_results_frame_" . esc_attr( $theme ) . '">' . wp_kses_post( $text ) . "\n\t</div>\n\t\t\t\t\t\t\t\t\t<!-- /Lumière! movies plugin -->";
	}

	/**
	 * Get the layout for taxonomy-compatible modules
	 *
	 * Layout selection depends on $item_line_name value
	 * If data was passed, use the first layout, if null was passed, use the second layout
	 * First layout display two items per row
	 * Second layout display items comma-separated
	 * @see Movie_Factory
	 *
	 * @param string $movie_title
	 * @param array<string, string> $taxo_options
	 * @phstan-param array{'custom_taxonomy_fullname': string, 'taxonomy_term': string} $taxo_options
	 * @param string $taxo_url The url for taxonomy, built with Add_Taxonomy::get_taxonomy_url_href()
	 * @param string|null $item_line_name Null if the layout two should be utilised
	 * @return string
	 */
	public function get_taxo_layout_items( string $movie_title, array $taxo_options, string $taxo_url, ?string $item_line_name = null ): string {

		$lang = strtok( get_bloginfo( 'language' ), '-' );
		$lang_term = $lang !== false ? $lang : '';
		$output = '';

		// Build the id for the link <a id="$link_id">
		$link_id = $movie_title . '_' . $lang_term . '_' . $taxo_options['custom_taxonomy_fullname'] . '_' . $taxo_options['taxonomy_term'];
		$link_id_cleaned = preg_replace( "/^'|[^A-Za-z0-9\'-]|'|\-$/", '_', $link_id ) ?? '';
		$link_id_final = 'link_taxo_' . strtolower( str_replace( '-', '_', $link_id_cleaned ) );

		// layout one: display the layout for two items per row, ie actors, writers, producers
		if ( is_string( $item_line_name ) === true ) {
			$output .= $this->misc_layout(
				'two_columns_first',
				$this->get_link(
					'taxonomy',
					$link_id_final,
					$taxo_url,
					__( 'Find similar taxonomy results', 'lumiere-movies' ),
					$taxo_options['taxonomy_term'],
				),
			);

			$output .= $this->misc_layout(
				'two_columns_second',
				preg_replace( '/\n/', '', $item_line_name ) ?? '' // remove breaking space.
			);
			return $output;
		}

		// layout two: display the layout for all details separated by commas, ie keywords
		$output .= $this->get_link(
			'taxonomy',
			$link_id_final,
			$taxo_url,
			__( 'Find similar taxonomy results', 'lumiere-movies' ),
			$taxo_options['taxonomy_term'],
		);
		return $output;
	}
}
