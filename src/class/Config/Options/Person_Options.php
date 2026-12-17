<?php
/**
 * Person Data Options DTO
 *
 * @copyright (c) 2025, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Config\Options;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

/**
 * Typed DTO for `lumiere_data_person_options`.
 *
 * @see \Lumiere\Config\Get_Options_Person
 * @see \Lumiere\Config\Settings_Service
 */
final class Person_Options extends Abstract_Options {

	/**
	 * Display order of person items.
	 *
	 * @var array<string, string>
	 */
	public array $order = [];

	/**
	 * Activation flags for person items.
	 *
	 * @var array<string, string>
	 */
	public array $activated = [];

	/**
	 * Item count limits for person items.
	 *
	 * @var array<string, string>
	 */
	public array $number = [];
}
