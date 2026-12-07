<?php
/**
 * Taxonomies: property type, area, essentials and listing status.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the sw_* taxonomies. Terms themselves come from the demo seed.
 */
final class Seaward_Taxonomies {

	/**
	 * Hook into WordPress.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_taxonomies' ) );
	}

	/**
	 * Register all taxonomies.
	 */
	public function register_taxonomies(): void {
		register_taxonomy(
			'sw_type',
			array( 'sw_property' ),
			array(
				'labels'            => array(
					'name'          => __( 'Property types', 'seaward' ),
					'singular_name' => __( 'Property type', 'seaward' ),
					'all_items'     => __( 'All property types', 'seaward' ),
					'edit_item'     => __( 'Edit property type', 'seaward' ),
					'add_new_item'  => __( 'Add property type', 'seaward' ),
					'search_items'  => __( 'Search property types', 'seaward' ),
					'not_found'     => __( 'No property types found.', 'seaward' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'property-type' ),
			)
		);

		// Areas also tag agents (who covers where) and neighbourhoods (map pin to listings).
		register_taxonomy(
			'sw_area',
			array( 'sw_property', 'sw_agent', 'sw_neighbourhood' ),
			array(
				'labels'            => array(
					'name'          => __( 'Areas', 'seaward' ),
					'singular_name' => __( 'Area', 'seaward' ),
					'all_items'     => __( 'All areas', 'seaward' ),
					'edit_item'     => __( 'Edit area', 'seaward' ),
					'add_new_item'  => __( 'Add area', 'seaward' ),
					'search_items'  => __( 'Search areas', 'seaward' ),
					'not_found'     => __( 'No areas found.', 'seaward' ),
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'area' ),
			)
		);

		register_taxonomy(
			'sw_essential',
			array( 'sw_property' ),
			array(
				'labels'             => array(
					'name'          => __( 'Essentials', 'seaward' ),
					'singular_name' => __( 'Essential', 'seaward' ),
					'all_items'     => __( 'All essentials', 'seaward' ),
					'edit_item'     => __( 'Edit essential', 'seaward' ),
					'add_new_item'  => __( 'Add essential', 'seaward' ),
					'search_items'  => __( 'Search essentials', 'seaward' ),
					'not_found'     => __( 'No essentials found.', 'seaward' ),
				),
				'hierarchical'       => true, // Checkbox UI in the editor.
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_rest'       => true,
				'show_admin_column'  => true,
				'rewrite'            => false,
			)
		);

		register_taxonomy(
			'sw_status',
			array( 'sw_property' ),
			array(
				'labels'             => array(
					'name'          => __( 'Listing statuses', 'seaward' ),
					'singular_name' => __( 'Listing status', 'seaward' ),
					'all_items'     => __( 'All listing statuses', 'seaward' ),
					'edit_item'     => __( 'Edit listing status', 'seaward' ),
					'add_new_item'  => __( 'Add listing status', 'seaward' ),
					'search_items'  => __( 'Search listing statuses', 'seaward' ),
					'not_found'     => __( 'No listing statuses found.', 'seaward' ),
				),
				'hierarchical'       => true,
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_rest'       => true,
				'show_admin_column'  => true,
				'rewrite'            => false,
			)
		);
	}
}
