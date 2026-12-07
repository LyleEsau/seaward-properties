<?php
/**
 * The sw_property post type and its meta.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers sw_property and its typed, sanitised, REST-visible meta.
 */
final class Seaward_Property {

	/**
	 * Whole-number fields. Money is stored in rands, sizes in m².
	 * lease_rate is R/m² per month (commercial to-let only).
	 */
	const INT_FIELDS = array(
		'price',
		'lease_rate',
		'beds',
		'baths',
		'garages',
		'floor_size',
		'erf_size',
		'rates_taxes',
		'levies',
	);

	/**
	 * Y-m-d date fields.
	 */
	const DATE_FIELDS = array( 'verified_date', 'on_show_date' );

	/**
	 * Hook into WordPress.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Register the post type.
	 */
	public function register_post_type(): void {
		register_post_type(
			'sw_property',
			array(
				'labels'        => array(
					'name'                  => __( 'Properties', 'seaward' ),
					'singular_name'         => __( 'Property', 'seaward' ),
					'add_new_item'          => __( 'Add property', 'seaward' ),
					'edit_item'             => __( 'Edit property', 'seaward' ),
					'new_item'              => __( 'New property', 'seaward' ),
					'view_item'             => __( 'View property', 'seaward' ),
					'all_items'             => __( 'All properties', 'seaward' ),
					'search_items'          => __( 'Search properties', 'seaward' ),
					'not_found'             => __( 'No properties found.', 'seaward' ),
					'not_found_in_trash'    => __( 'No properties found in the bin.', 'seaward' ),
					'featured_image'        => __( 'Main photo', 'seaward' ),
					'set_featured_image'    => __( 'Set main photo', 'seaward' ),
					'remove_featured_image' => __( 'Remove main photo', 'seaward' ),
					'use_featured_image'    => __( 'Use as main photo', 'seaward' ),
				),
				'public'        => true,
				'has_archive'   => 'properties',
				'rewrite'       => array(
					'slug'       => 'properties',
					'with_front' => false,
				),
				'show_in_rest'  => true, // Block editor + REST API.
				'menu_icon'     => 'dashicons-admin-home',
				'menu_position' => 5,
				// custom-fields is required for meta to appear in the REST response.
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
			)
		);
	}

	/**
	 * Register property meta.
	 */
	public function register_meta(): void {
		foreach ( self::INT_FIELDS as $key ) {
			$this->meta(
				$key,
				array(
					'type'              => 'integer',
					'default'           => 0,
					'sanitize_callback' => 'absint', // All of these are non-negative.
				)
			);
		}

		foreach ( self::DATE_FIELDS as $key ) {
			$this->meta(
				$key,
				array(
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => array( $this, 'sanitize_date' ),
					'show_in_rest'      => array( 'schema' => array( 'format' => 'date' ) ),
				)
			);
		}

		$this->meta(
			'reference',
			array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$this->meta(
			'agent_id',
			array(
				'type'              => 'integer',
				'default'           => 0,
				'sanitize_callback' => array( $this, 'sanitize_agent_id' ),
			)
		);

		// Commercial specifications: gross lettable area (m²), eave height (m), power supply (kVA).
		$this->meta(
			'specs',
			array(
				'type'              => 'object',
				'default'           => array(),
				'sanitize_callback' => array( $this, 'sanitize_specs' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => array(
							'gla'         => array( 'type' => 'integer' ),
							'eave_height' => array( 'type' => 'number' ),
							'power_kva'   => array( 'type' => 'integer' ),
						),
					),
				),
			)
		);

		// Gallery: ordered attachment IDs (the featured image is the main photo).
		$this->meta(
			'gallery',
			array(
				'type'              => 'array',
				'default'           => array(),
				'sanitize_callback' => array( $this, 'sanitize_gallery' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type'  => 'array',
						'items' => array( 'type' => 'integer' ),
					),
				),
			)
		);
	}

	/**
	 * Register one meta key with the shared defaults.
	 *
	 * @param string               $key  Meta key.
	 * @param array<string, mixed> $args Overrides.
	 */
	private function meta( string $key, array $args ): void {
		register_post_meta(
			'sw_property',
			$key,
			array_merge(
				array(
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => array( $this, 'can_edit' ),
				),
				$args
			)
		);
	}

	/**
	 * Capability check for every meta write: the user must be able to edit this post.
	 *
	 * @param bool   $allowed  Unused.
	 * @param string $meta_key Unused.
	 * @param int    $post_id  Post ID.
	 */
	public function can_edit( $allowed, $meta_key, $post_id ): bool {
		return current_user_can( 'edit_post', (int) $post_id );
	}

	/**
	 * Accept only a real Y-m-d date; anything else becomes empty.
	 *
	 * @param mixed $value Raw value.
	 */
	public function sanitize_date( $value ): string {
		$value = sanitize_text_field( (string) $value );
		$date  = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
		return ( $date && $date->format( 'Y-m-d' ) === $value ) ? $value : '';
	}

	/**
	 * The ID must belong to an existing agent, otherwise 0.
	 *
	 * @param mixed $value Raw value.
	 */
	public function sanitize_agent_id( $value ): int {
		$id = absint( $value );
		return ( $id && 'sw_agent' === get_post_type( $id ) ) ? $id : 0;
	}

	/**
	 * Keep only the known spec keys, cast to the right types.
	 *
	 * @param mixed $value Raw value.
	 * @return array{gla?: int, eave_height?: float, power_kva?: int}
	 */
	public function sanitize_specs( $value ): array {
		$value = (array) $value;
		$specs = array();
		if ( isset( $value['gla'] ) ) {
			$specs['gla'] = absint( $value['gla'] );
		}
		if ( isset( $value['eave_height'] ) ) {
			$specs['eave_height'] = max( 0.0, round( (float) $value['eave_height'], 1 ) );
		}
		if ( isset( $value['power_kva'] ) ) {
			$specs['power_kva'] = absint( $value['power_kva'] );
		}
		return $specs;
	}

	/**
	 * Keep unique IDs that are real image attachments, in their given order.
	 *
	 * @param mixed $value Raw value.
	 * @return int[]
	 */
	public function sanitize_gallery( $value ): array {
		$ids = array_unique( array_map( 'absint', (array) $value ) );
		return array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
	}
}
