<?php
/**
 * Supporting post types: agents, neighbourhoods and (private) viewing bookings.
 * The sw_property type and its meta live in their own class.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers sw_agent, sw_neighbourhood and sw_viewing, plus agent and neighbourhood meta.
 */
final class Seaward_Content_Types {

	/**
	 * Number of "A day in…" moments per neighbourhood.
	 */
	const MOMENTS = 4;

	/**
	 * Hook into WordPress.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Register the post types.
	 */
	public function register_post_types(): void {
		register_post_type(
			'sw_agent',
			array(
				'labels'       => array(
					'name'          => __( 'Agents', 'seaward' ),
					'singular_name' => __( 'Agent', 'seaward' ),
					'add_new_item'  => __( 'Add agent', 'seaward' ),
					'edit_item'     => __( 'Edit agent', 'seaward' ),
					'all_items'     => __( 'All agents', 'seaward' ),
					'search_items'  => __( 'Search agents', 'seaward' ),
					'not_found'     => __( 'No agents found.', 'seaward' ),
				),
				'public'       => true,
				'has_archive'  => false,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-businessperson',
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
				'rewrite'      => array( 'slug' => 'agents' ),
			)
		);

		register_post_type(
			'sw_neighbourhood',
			array(
				'labels'       => array(
					'name'          => __( 'Neighbourhoods', 'seaward' ),
					'singular_name' => __( 'Neighbourhood', 'seaward' ),
					'add_new_item'  => __( 'Add neighbourhood', 'seaward' ),
					'edit_item'     => __( 'Edit neighbourhood', 'seaward' ),
					'all_items'     => __( 'All neighbourhoods', 'seaward' ),
					'search_items'  => __( 'Search neighbourhoods', 'seaward' ),
					'not_found'     => __( 'No neighbourhoods found.', 'seaward' ),
				),
				'public'       => true,
				'has_archive'  => false,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-location-alt',
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
				'rewrite'      => array( 'slug' => 'neighbourhoods' ),
			)
		);

		// Bookings hold personal data: admin-only, never public or in REST.
		register_post_type(
			'sw_viewing',
			array(
				'labels'              => array(
					'name'          => __( 'Viewings', 'seaward' ),
					'singular_name' => __( 'Viewing', 'seaward' ),
					'edit_item'     => __( 'Viewing booking', 'seaward' ),
					'all_items'     => __( 'All viewings', 'seaward' ),
					'search_items'  => __( 'Search viewings', 'seaward' ),
					'not_found'     => __( 'No viewings yet.', 'seaward' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_rest'        => false,
				'query_var'           => false,
				'rewrite'             => false,
				'menu_icon'           => 'dashicons-calendar-alt',
				'supports'            => array( 'title' ),
				'map_meta_cap'        => true,
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ), // Created only via the REST route.
			)
		);

		// Valuation requests: the same rules as viewings.
		register_post_type(
			'sw_valuation',
			array(
				'labels'              => array(
					'name'          => __( 'Valuations', 'seaward' ),
					'singular_name' => __( 'Valuation', 'seaward' ),
					'edit_item'     => __( 'Valuation request', 'seaward' ),
					'all_items'     => __( 'All valuations', 'seaward' ),
					'search_items'  => __( 'Search valuations', 'seaward' ),
					'not_found'     => __( 'No valuation requests yet.', 'seaward' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_rest'        => false,
				'query_var'           => false,
				'rewrite'             => false,
				'menu_icon'           => 'dashicons-chart-line',
				'supports'            => array( 'title' ),
				'map_meta_cap'        => true,
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ), // Created only via the REST route.
			)
		);
	}

	/**
	 * Register agent and neighbourhood meta. Typed, sanitised, exposed to REST.
	 */
	public function register_meta(): void {
		$auth = array( $this, 'can_edit' );

		foreach ( array( 'phone', 'whatsapp' ) as $key ) {
			register_post_meta(
				'sw_agent',
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => 'whatsapp' === $key ? array( $this, 'sanitize_whatsapp' ) : array( $this, 'sanitize_phone' ),
					'auth_callback'     => $auth,
				)
			);
		}

		// Where viewing requests go. Private: agents are public in REST, this is not.
		register_post_meta(
			'sw_agent',
			'email',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => false,
				'sanitize_callback' => 'sanitize_email',
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			'sw_neighbourhood',
			'drive_time',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => $auth,
			)
		);

		foreach ( array( 'lat', 'lng' ) as $key ) {
			register_post_meta(
				'sw_neighbourhood',
				$key,
				array(
					'type'              => 'number',
					'single'            => true,
					'default'           => 0,
					'show_in_rest'      => true,
					'sanitize_callback' => array( $this, 'sanitize_coordinate' ),
					'auth_callback'     => $auth,
				)
			);
		}

		register_post_meta(
			'sw_neighbourhood',
			'highlights',
			array(
				'type'              => 'array',
				'single'            => true,
				'default'           => array(),
				'show_in_rest'      => array(
					'schema' => array(
						'type'  => 'array',
						'items' => array( 'type' => 'string' ),
					),
				),
				'sanitize_callback' => array( $this, 'sanitize_highlights' ),
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			'sw_neighbourhood',
			'moments',
			array(
				'type'              => 'array',
				'single'            => true,
				'default'           => array(),
				'show_in_rest'      => array(
					'schema' => array(
						'type'     => 'array',
						'maxItems' => self::MOMENTS,
						'items'    => array(
							'type'                 => 'object',
							'additionalProperties' => false,
							'properties'           => array(
								'time'     => array( 'type' => 'string' ),
								'text'     => array( 'type' => 'string' ),
								'image_id' => array( 'type' => 'integer' ),
								// Remote photo, used when image_id is 0 (see Seaward_Images).
								'photo'    => Seaward_Images::PHOTO_SCHEMA,
							),
						),
					),
				),
				'sanitize_callback' => array( $this, 'sanitize_moments' ),
				'auth_callback'     => $auth,
			)
		);
	}

	/**
	 * Only users who can edit the post may write its meta.
	 *
	 * @param bool   $allowed  Unused.
	 * @param string $meta_key Unused.
	 * @param int    $post_id  Post ID.
	 */
	public function can_edit( $allowed, $meta_key, $post_id ): bool {
		return current_user_can( 'edit_post', (int) $post_id );
	}

	/**
	 * Phone numbers: digits, spaces and a leading plus.
	 *
	 * @param mixed $value Raw value.
	 */
	public function sanitize_phone( $value ): string {
		return trim( (string) preg_replace( '/[^0-9+ ]/', '', (string) $value ) );
	}

	/**
	 * WhatsApp: international digits only (e.g. 27210000101), ready for wa.me links.
	 *
	 * @param mixed $value Raw value.
	 */
	public function sanitize_whatsapp( $value ): string {
		return (string) preg_replace( '/\D/', '', (string) $value );
	}

	/**
	 * Latitude/longitude, clamped to the valid range.
	 *
	 * @param mixed  $value    Raw value.
	 * @param string $meta_key "lat" or "lng".
	 */
	public function sanitize_coordinate( $value, $meta_key = 'lng' ): float {
		$limit = 'lat' === $meta_key ? 90.0 : 180.0;
		return max( -$limit, min( $limit, round( (float) $value, 6 ) ) );
	}

	/**
	 * A list of short highlight strings.
	 *
	 * @param mixed $value Raw value.
	 * @return string[]
	 */
	public function sanitize_highlights( $value ): array {
		$clean = array_map( 'sanitize_text_field', array_filter( (array) $value, 'is_scalar' ) );
		return array_values( array_filter( $clean, 'strlen' ) );
	}

	/**
	 * "A day in…" moments: up to four { time, text, image_id, photo? } items.
	 *
	 * @param mixed $value Raw value.
	 * @return array<int, array<string, mixed>>
	 */
	public function sanitize_moments( $value ): array {
		$moments = array();
		foreach ( (array) $value as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$moment = array(
				'time'     => sanitize_text_field( $item['time'] ?? '' ),
				'text'     => sanitize_text_field( $item['text'] ?? '' ),
				'image_id' => absint( $item['image_id'] ?? 0 ),
			);
			$photo  = Seaward_Images::sanitize_photo( $item['photo'] ?? null );
			if ( $photo ) {
				$moment['photo'] = $photo;
			}
			$moments[] = $moment;
		}
		return array_slice( $moments, 0, self::MOMENTS );
	}
}
