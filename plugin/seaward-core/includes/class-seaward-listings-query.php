<?php
/**
 * The listings filter query: URL filters in, WP_Query args out.
 *
 * Used by the seaward/listings block (render.php) for the server-rendered first
 * page, so filtered links work without JavaScript and can be shared, e.g.
 *   /properties/?type=house&area[]=camps-bay&area[]=sea-point&essential[]=fibre&max_price=9000000
 * After load, the block filters on the client (view.js) with the same rules.
 *
 * TODO (Lyle): this class is yours to write. The block already works with the
 * placeholders below (it shows the latest listings, unfiltered).
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the filters and the WP_Query arguments for the listings block.
 */
final class Seaward_Listings_Query {

	/**
	 * Read and sanitise the filters from the request (usually $_GET).
	 *
	 * TODO (Lyle):
	 * - `type`:      one sw_type slug (house, apartment, commercial), or '' for all.
	 * - `area`:      array of sw_area slugs; accept a single string too.
	 * - `essential`: array of sw_essential slugs.
	 * - `max_price`: whole rands, 0 for no limit.
	 * - Sanitise every value (wp_unslash, sanitize_key / absint) and drop slugs
	 *   that are not real terms, so the query never sees unknown input.
	 *
	 * @param array<string, mixed> $request Raw request values.
	 * @return array{type: string, areas: string[], essentials: string[], max_price: int}
	 */
	public static function filters( array $request ): array {
		unset( $request ); // Placeholder until the TODO above is done.
		return array(
			'type'       => '',
			'areas'      => array(),
			'essentials' => array(),
			'max_price'  => 0,
		);
	}

	/**
	 * WP_Query arguments for the given filters.
	 *
	 * TODO (Lyle):
	 * - tax_query: sw_type = type; sw_area IN areas; every essential must match
	 *   (operator AND); relation AND between them. Skip empty filters.
	 * - meta_query: price <= max_price when set, as a NUMERIC compare. Decide
	 *   what happens to to-let listings (price 0, lease_rate set) under a budget.
	 * - Keep `no_found_rows` unless you add pagination.
	 *
	 * @param array{type: string, areas: string[], essentials: string[], max_price: int} $filters  From filters().
	 * @param int                                                                        $per_page Posts to show.
	 * @return array<string, mixed>
	 */
	public static function args( array $filters, int $per_page = 12 ): array {
		unset( $filters ); // Placeholder until the TODO above is done.
		return array(
			'post_type'      => 'sw_property',
			'post_status'    => 'publish',
			'posts_per_page' => $per_page,
			'no_found_rows'  => true,
		);
	}
}
