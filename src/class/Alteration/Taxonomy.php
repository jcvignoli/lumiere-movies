<?php
/**
 * Taxonomy
 *
 * @copyright     2023, Lost Highway
 *
 * @version       1.0
 * @package       lumieremovies
 */
declare( strict_types = 1 );

namespace Lumiere\Alteration;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	wp_die( 'Lumière Movies: You can not call directly this page' );
}

use Lumiere\Config\Get_Options;
use Lumiere\Config\Options\Admin_Options;
use Lumiere\Config\Settings_Service;
use Lumiere\Plugins\Logger;
use Exception;
use WP_Query;

/**
 * Create Lumière! Taxonomy system
 * 1/ Taxonomy terms are made available
 * 2/ Once taxonomy is registered, by visiting a post/page the terms are saved in db
 * 2/ URL based on taxonomy  Taxonomy Pages names are added to the database
 */
final class Taxonomy {

	/**
	 * Admin options DTO.
	 */
	private Admin_Options $imdb_admin_values;

	/**
	 * Constructor
	 */
	public function __construct(
		private string $old_taxonomy = '',
		private string $new_taxonomy = '',
		private string $action = '',
		private ?Logger $logger = new Logger( 'Taxonomy' ), // Can be null for certain functions that execute early.
		private readonly Settings_Service $settings = new Settings_Service(),
	) {
		$this->imdb_admin_values = $this->settings->get_admin_options();
	}

	/**
	 * Register hooks
	 */
	private function register_hooks(): void {

		// If taxonomy is not activated, exit.
		if ( $this->imdb_admin_values->imdbtaxonomy !== '1' ) {
			return;
		}

		// Register new taxonomy and create custom taxonomy pages.
		add_action( 'init', [ $this, 'create_custom_taxonomy' ], 11 );

		// Must be registered before in order to delete its terms.
		if ( $this->action === 'update_old_taxo' ) {
			add_action( 'init', fn() => $this->update_custom_terms( $this->old_taxonomy, $this->new_taxonomy ), 13 );
		}
	}

	/**
	 * Static instanciation of the class
	 *
	 * @return void The class was instanciated
	 * @see \Lumiere\Core class calling in ini hook (no arguments used)
	 * @see \Lumiere\Admin\Save_Options in init hook (with arguments passed)
	 */
	public static function start( string $old_taxonomy = '', string $new_taxonomy = '', string $action = '' ): void {
		$taxonomy_class = new self( $old_taxonomy, $new_taxonomy, $action );
		$taxonomy_class->register_hooks();
	}

	/**
	 * Update all terms according to a new taxonomy.
	 * Unactivated the Logger if it's before wp_loaded hook (just deactivate to get the log, it's always false)
	 *
	 * @param string $old_taxonomy the taxonomy to be replaced, ie 'lumiere-'
	 * @param string $new_taxonomy the new taxonomy, , ie 'lumiere-'
	 * @return void The class was instanciated
	 */
	public function update_custom_terms( string $old_taxonomy, string $new_taxonomy ): void {

		// Method executed in init so logging prevents throws a "headers already sent" -> trick to prevent logger to be run
		if ( did_action( 'wp_loaded' ) !== 1 ) {
			$this->logger = null;
		}

		$this->logger?->debug( '[Taxonomy][Start] Replacing taxonomy *' . $old_taxonomy . '* by ' . $new_taxonomy . ' started' );

		$get_taxo_array = Get_Options::get_taxonomy_activated(); // Retrieve an array of vars such as "lumiere-director"

		foreach ( $get_taxo_array as $taxonomy_name ) {

			$taxonomy_item = str_replace( (string) $this->imdb_admin_values->imdburlstringtaxo, '', $taxonomy_name ); // Such as "director"

			// Build taxonomy name from the Lumière option row.
			$full_old_taxonomy = str_replace( 'imdbtaxonomy', '', esc_html( $old_taxonomy . $taxonomy_item ) );
			$full_new_taxonomy = str_replace( 'imdbtaxonomy', '', esc_html( $new_taxonomy . $taxonomy_item ) );

			$lowered_full_new_taxonomy = strtolower( $full_new_taxonomy );

			if ( $lowered_full_new_taxonomy === '' || $lowered_full_new_taxonomy === '0' ) {
				$this->logger?->warning( '[Taxonomy][Update terms] Taxonomy is empty.' );
				continue;
			}

			// Register new taxonomy to make sure they are available to below functions.
			/** @psalm-var lowercase-string&non-falsy-string $lowered_full_new_taxonomy */
			register_taxonomy( $lowered_full_new_taxonomy, [ 'page', 'post' ], [ 'public' => true ] );

			// Run update query
			$this->lum_query_update_taxo(
				$full_old_taxonomy,
				$lowered_full_new_taxonomy,
				// Retrieve all posts with the old taxonomy.
				[
					'post_type'      => [ 'post', 'page' ],
					'post_status'    => 'publish',
					'fields'         => 'ids',
					'posts_per_page' => -1,
					'tax_query'      => [
						[
							'taxonomy' => $full_old_taxonomy,
							'operator' => 'EXISTS',
						],
					],
				]
			);

			// Get all terms available for the old taxonomy.
			$terms = get_terms( [ 'taxonomy' => $full_old_taxonomy ] );
			$sanitized_old_taxonomy = sanitize_text_field( $full_old_taxonomy );

			if ( ! $terms instanceof \WP_Error && $sanitized_old_taxonomy !== '' ) {
				foreach ( $terms as $term ) {
					$term_deleted = wp_delete_term( intval( $term->term_id ), $sanitized_old_taxonomy, [ 'force_default' => true ] );
					if ( $term_deleted === true ) {
						$this->logger?->debug( '[Taxonomy][Update terms][Deleted] Term "' . $term->name . '" deleted from taxonomy "' . sanitize_text_field( $full_old_taxonomy . '"' ) );
					}
				}
			}
			$this->logger?->debug( '[Taxonomy][Update terms][Processed] Term "' . sanitize_text_field( $lowered_full_new_taxonomy ) );
		}
		$this->logger?->debug( '[Taxonomy][Update terms][End] taxonomy terms have been processed.' );
	}

	/**
	 * Register custom taxonomy
	 *  a Taxonomies are available in admin menu under Posts (=> 'show_ui')
	 *  b URL rewrite activated (=>'query_var' and 'rewrite', but it is by default)
	 *
	 * @param string $taxonomy Optional. Used when using add_action()
	 * @param string $object_type Optional. Used when using add_action()
	 * @param array<string, string|array<string>> $args Optional. Used when using add_action()
	 * @return void The taxonomy has been created
	 * @throws Exception if the taxonomy doesn't exist
	 */
	public function create_custom_taxonomy( string $taxonomy = '', string $object_type = '', array $args = [] ): void {

		// $this->logger?->debug( '[Taxonomy] create_custom_taxonomy()' . $taxonomy);
		$get_taxo_array = Get_Options::get_taxonomy_activated(); // Retrieve an array of vars such as "lumiere-director"

		foreach ( $get_taxo_array as $taxonomy_name ) {

			$taxonomy_item = str_replace( (string) $this->imdb_admin_values->imdburlstringtaxo, '', $taxonomy_name ); // Such as "director"
			$lowered_taxonomy_name = strtolower( $taxonomy_name );

			if ( $lowered_taxonomy_name === '' || $lowered_taxonomy_name === '0' ) {
				$this->logger?->warning( '[Taxonomy][Update terms] Taxonomy is empty.' );
				continue;
			}

			// Register activated taxonomies
			/** @psalm-var lowercase-string&non-falsy-string $lowered_taxonomy_name */
			register_taxonomy(
				$lowered_taxonomy_name,
				[ 'page', 'post' ],
				[
					/* remove metaboxes from edit interface, keep the menu of post */
					'show_ui'                   => true,            /* whether to show taxo in UI */
					'show_in_quick_edit'        => false,           /* whether to show taxo in edit interface */
					'show_tagcloud'             => false,           /* whether to show Tag Cloud Widget controls */
					'meta_box_cb'               => false,           /* whether to show taxo in metabox */
					/* other settings */
					'labels'                    => [
						'name'              => 'Lumière ' . $taxonomy_item . 's ' . __( 'Tags', 'lumiere-movies' ),
						'singular_name'     => ucfirst( $taxonomy_item ) . ' name',
						'menu_name'         => __( 'Tags', 'lumiere-movies' ) . ' Lumière ' . $taxonomy_item,
						'search_items'      => __( 'Search', 'lumiere-movies' ) . ' ' . $taxonomy_item . 's',
						/* 'add_new_item'   => __( 'Add new', 'lumiere-movies' ) . ' ' . ucfirst( $taxonomy_item ),*/ // edit_terms false
					],
					'capabilities'              => [
						'edit_terms'        => 'none',          /* Whether to allow editing terms in UI (Fake option value) */
					],
					'hierarchical'              => false,           /* Whether there is a relationship between added terms, it's true! */
					'public'                    => true,
					// These will allow to reach in URL ie /lumiere-director/stanley-kubrick/
					'query_var'                 => $lowered_taxonomy_name,  /* Optional, use by default $lowered_taxonomy_name for ?query_var */
					'rewrite'                   => true,            /* Optional, use by default $lowered_taxonomy_name as URL rewrite for slug */
				]
			);
		}
	}

	/**
	 * Run a query to update taxonomy
	 *
	 * @param string $full_old_taxonomy the taxonomy to be replaced
	 * @param string $full_new_taxonomy the new taxonomy
	 * @param array{post_type:array<string>, post_status:'publish', posts_per_page:-1, fields: string, tax_query: array{0:array{taxonomy:string,operator:'EXISTS'}}} $args The arguments for the WP_Query
	 * @phpstan-param array{post_type: array<string>, post_status: string, posts_per_page: int, fields:string, tax_query: array{array{taxonomy: string, operator: 'EXISTS'}}} $args
	 * @return void
	 * @see WP_Query
	 */
	private function lum_query_update_taxo( string $full_old_taxonomy, string $full_new_taxonomy, array $args ): void {

		$query = new WP_Query( $args );

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {

				$query->the_post();
				$the_id = get_the_ID() !== false ? get_the_ID() : 0;

				/**
				 * Filter to update taxonomy terms for Polylang if it is active.
				 *
				 * @since 4.3.0
				 *
				 * @param int    $the_id            The post ID.
				 * @param string $full_new_taxonomy The new taxonomy name.
				 * @param string $full_old_taxonomy The old taxonomy name.
				 * @param string $post_title        The post title.
				 */
				if (
					apply_filters(
						'lumiere_polylang_update_taxonomy_terms',
						intval( $the_id ),
						$full_new_taxonomy,
						$full_old_taxonomy,
						get_the_title( intval( $the_id ) )
					) === true
				) {
					continue;
				}

				// Normal update.
				$this->update_taxonomy_terms(
					intval( $the_id ),
					$full_new_taxonomy,
					$full_old_taxonomy,
					get_the_title( intval( $the_id ) )
				);
			}
		}
	}

	/**
	 * Import the taxonomy terms
	 * Do a loop of all terms found related to the current post but former taxonomy, then set the terms in the post with the new taxonomy
	 * If the term is new for the taxonomy (first loop for the term in the new taxonomy), create (insert) the term in the first loop
	 *
	 * @since 4.3
	 * @info Using "instanceof \WP_Error" instead of "is_wp_error()" because PHPStan doesn't understand the latter
	 *
	 * @param int $page_id Post Id
	 * @param string $full_new_taxonomy the new taxonomy
	 * @param string $full_old_taxonomy the taxonomy to be replaced
	 * @param string $title Post title
	 * @return bool True if terms were updated
	 */
	private function update_taxonomy_terms( int $page_id, string $full_new_taxonomy, string $full_old_taxonomy, string $title ): bool {

		$this->logger?->info( '[Taxonomy][Update terms] Regular taxonomy version started' );

		$terms_post = get_the_terms( $page_id, $full_old_taxonomy );
		$this->logger?->debug( '[Taxonomy][Update terms][Post] Title "' . esc_html( $title ) . '" being processed' );

		if ( $terms_post === false || $terms_post instanceof \WP_Error ) {
			$this->logger?->error( '[Taxonomy][Update terms][Polylang][Post] No taxonomy terms found, although there should be there due to the SQL Query.' );
			return false;
		}

		foreach ( $terms_post as $term_post ) {

			// The term doesn't exist in the post.
			$term_inserted = wp_insert_term( $term_post->name, $full_new_taxonomy );

			// Since it's a new term, the term inserted overrides the loop's slug if it was successfully inserted
			$get_term = ! $term_inserted instanceof \WP_Error ? get_term( $term_inserted['term_id'] ) : null;
			$term_final = isset( $get_term ) && ! $get_term instanceof \WP_Error ? $get_term->name : $term_post->name;

			$adding_terms = wp_set_object_terms(
				$page_id,
				$term_final,
				$full_new_taxonomy,
				true /* True: Append the term, False: Replace all previous terms by current one */
			);

			// No term found
			if ( ! $adding_terms instanceof \WP_Error && count( $adding_terms ) > 0 ) {
				$this->logger?->debug( '[Taxonomy][Update terms][Added] Term *' . esc_html( $term_post->name ) . '* to post *' . esc_html( $title ) . '*' );
			}
			$this->logger?->debug( '[Taxonomy][Update terms][Process] Term *' . esc_html( $term_post->name ) );
		}
		$this->logger?->debug( '[Taxonomy][Update terms][Post] Title *' . esc_html( $title ) . '* processed.' );
		return true;
	}
}
