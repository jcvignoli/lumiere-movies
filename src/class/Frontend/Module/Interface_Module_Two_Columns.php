<?php
/**
 * Interface for Movie Modules supporting two-column popup display
 *
 * @copyright (c) 2026, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Frontend\Module;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Vendor\Imdb\Title;

/**
 * Defines two-column popup method utilised in Movie Modules
 *
 * @since 4.8.2
 * @template ModName of string
 */
interface Interface_Module_Two_Columns {

	/**
	 * Display the Popup version of the module, displaying all results on two columns
	 *
	 * @param Title $imdb_class IMDbPHP title class
	 * @param ModName $item_name The name of the item
	 */
	public function get_module_popup_two_columns( Title $imdb_class, string $item_name ): string;
}
