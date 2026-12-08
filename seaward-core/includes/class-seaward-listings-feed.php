<?php
/**
 * Public listings feed, the starting point for portal syndication:
 *
 *   GET /wp-json/seaward/v1/listings-feed
 *   GET /wp-json/seaward/v1/listings-feed?type=house&area[]=constantia&max_price=20000000
 *
 * Read-only and public by design (it holds only what the website already
 * shows), so the permission callback is __return_true. Filters go through
 * Seaward_Listings_Query, the same rules as the listings block.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the feed route.
 */
final class Seaward_Listings_Feed {

	/**
	 * Hook in.
	 */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'register_route' ) );
	}

	/**
	 * Declare the route.
	 */
	public function register_route(): void {
		register_rest_route(
			Seaward_Enquiries::NAMESPACE,
			'/listings-feed',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'handle' ),
				'permission_callback' => '__return_true', // Public data only.
				'args'                => array(
					'per_page' => array(
						'type'    => 'integer',
						'default' => 50,
						'minimum' => 1,
						'maximum' => 100,
					),
				),
			)
		);
	}

	/**
	 * Active listings as JSON.
	 *
	 * @param WP_REST_Request $request The request.
	 */
	public function handle( WP_REST_Request $request ): WP_REST_Response {
		$filters = Seaward_Listings_Query::filters( $request->get_query_params() );
		$query   = new WP_Query( Seaward_Listings_Query::args( $filters, (int) $request['per_page'] ) );

		$items = array_map( array( $this, 'item' ), $query->posts );

		$response = new WP_REST_Response(
			array(
				'generated' => gmdate( 'c' ),
				'count'     => count( $items ),
				'filters'   => $filters,
				'listings'  => $items,
			)
		);
		$response->header( 'Cache-Control', 'public, max-age=300' );
		return $response;
	}

	/**
	 * One listing for the feed.
	 *
	 * @param WP_Post $post Property post.
	 * @return array<string, mixed>
	 */
	private function item( WP_Post $post ): array {
		$terms = static function ( string $taxonomy ) use ( $post ): array {
			$slugs = wp_get_post_terms( $post->ID, $taxonomy, array( 'fields' => 'slugs' ) );
			return is_wp_error( $slugs ) ? array() : $slugs;
		};
		$int   = static fn( string $key ): int => (int) get_post_meta( $post->ID, $key, true );

		return array(
			'id'         => $post->ID,
			'reference'  => (string) get_post_meta( $post->ID, 'reference', true ),
			'title'      => get_the_title( $post ),
			'url'        => get_permalink( $post ),
			'type'       => $terms( 'sw_type' )[0] ?? '',
			'areas'      => $terms( 'sw_area' ),
			'status'     => $terms( 'sw_status' ),
			'essentials' => $terms( 'sw_essential' ),
			'price'      => $int( 'price' ),
			'lease_rate' => $int( 'lease_rate' ),
			'beds'       => $int( 'beds' ),
			'baths'      => $int( 'baths' ),
			'garages'    => $int( 'garages' ),
			'floor_size' => $int( 'floor_size' ),
			'erf_size'   => $int( 'erf_size' ),
			'image'      => $this->image( $post->ID ),
			'modified'   => get_post_modified_time( 'c', true, $post ),
		);
	}

	/**
	 * URL of the main photo: a media-library image, or the linked demo photo.
	 *
	 * @param int $post_id Property post ID.
	 */
	private function image( int $post_id ): string {
		$photo = Seaward_Images::for_post( $post_id )[0] ?? array();
		if ( ! empty( $photo['id'] ) ) {
			return (string) wp_get_attachment_image_url( (int) $photo['id'], 'large' );
		}
		return empty( $photo['url'] ) ? '' : Seaward_Images::url( (string) $photo['url'], 1200 );
	}
}
