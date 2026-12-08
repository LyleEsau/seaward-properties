<?php
/**
 * The listings filter query: URL filters in, WP_Query args out.
 *
 * One set of rules, used in three places:
 * - filters(): reads and sanitises the filters from a request, e.g.
 *     /properties/?type=house&area[]=camps-bay&area[]=sea-point&essential[]=fibre&max_price=9000000
 * - args():    turns them into WP_Query arguments (the listings feed uses this).
 * - matches(): the same rule for one listing, in PHP. The listings block uses it
 *              so a filtered URL paints correctly before JavaScript runs; view.js
 *              has the same rule as `matches()` in JS. Keep the three in step.
 *
 * The rules:
 * - type:       one sw_type slug, or '' for all.
 * - areas:      any of the chosen sw_area slugs (empty = all).
 * - essentials: every chosen sw_essential slug must be present.
 * - max_price:  in args() a sales budget (to-let listings have no price, so
 *               they drop out). The listings block never hides by budget; it
 *               shows a badge instead, so matches() ignores it.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the filters and the WP_Query arguments for listings.
 */
final class Seaward_Listings_Query {

	/**
	 * Read and sanitise the filters from a request (usually $_GET, unslashed).
	 *
	 * Every slug is checked against the real terms, so nothing unknown ever
	 * reaches a query or the page.
	 *
	 * @param array<string, mixed> $request Raw request values.
	 * @return array{type: string, areas: string[], essentials: string[], max_price: int}
	 */
	public static function filters( array $request ): array {
		$types = self::known_slugs( 'sw_type', self::slug_list( $request['type'] ?? '' ) );

		return array(
			'type'       => $types[0] ?? '',
			'areas'      => self::known_slugs( 'sw_area', self::slug_list( $request['area'] ?? array() ) ),
			'essentials' => self::known_slugs( 'sw_essential', self::slug_list( $request['essential'] ?? array() ) ),
			'max_price'  => is_scalar( $request['max_price'] ?? null ) ? absint( $request['max_price'] ) : 0,
		);
	}

	/**
	 * WP_Query arguments for the given filters.
	 *
	 * @param array{type: string, areas: string[], essentials: string[], max_price: int} $filters  From filters().
	 * @param int                                                                        $per_page Posts to return.
	 * @return array<string, mixed>
	 */
	public static function args( array $filters, int $per_page = 12 ): array {
		$args = array(
			'post_type'      => 'sw_property',
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, min( 100, $per_page ) ),
			'no_found_rows'  => true, // No pagination, so skip the COUNT query.
		);

		$tax_query = array();
		if ( $filters['type'] ) {
			$tax_query[] = array(
				'taxonomy' => 'sw_type',
				'field'    => 'slug',
				'terms'    => $filters['type'],
			);
		}
		if ( $filters['areas'] ) {
			$tax_query[] = array(
				'taxonomy' => 'sw_area',
				'field'    => 'slug',
				'terms'    => $filters['areas'],
				'operator' => 'IN', // Any of the areas.
			);
		}
		if ( $filters['essentials'] ) {
			$tax_query[] = array(
				'taxonomy' => 'sw_essential',
				'field'    => 'slug',
				'terms'    => $filters['essentials'],
				'operator' => 'AND', // Every essential.
			);
		}
		if ( $tax_query ) {
			$args['tax_query'] = array( 'relation' => 'AND' ) + $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering by term is the point.
		}

		if ( $filters['max_price'] > 0 ) {
			// A budget is for buying: priced listings at or under it. To-let
			// listings store price 0, so "> 0" leaves them out.
			$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Small, bounded listings table.
				array(
					'key'     => 'price',
					'value'   => array( 1, $filters['max_price'] ),
					'compare' => 'BETWEEN',
					'type'    => 'NUMERIC',
				),
			);
		}

		return $args;
	}

	/**
	 * Does one listing pass the filters? The PHP twin of matches() in the
	 * listings block's view.js (budget is a badge there, so it is ignored here).
	 *
	 * @param array{type: string, areas: string[], essentials: string[]}                 $listing Listing facts (term slugs).
	 * @param array{type: string, areas: string[], essentials: string[], max_price: int} $filters From filters().
	 */
	public static function matches( array $listing, array $filters ): bool {
		return ( '' === $filters['type'] || $listing['type'] === $filters['type'] )
			&& ( ! $filters['areas'] || array_intersect( $listing['areas'], $filters['areas'] ) )
			&& ! array_diff( $filters['essentials'], $listing['essentials'] );
	}

	/**
	 * Accept one slug or a list of them; return clean, unique slugs.
	 *
	 * @param mixed $value Raw value: string or array.
	 * @return string[]
	 */
	private static function slug_list( $value ): array {
		$values = is_array( $value ) ? $value : array( $value );
		$slugs  = array_map(
			static fn( $slug ): string => is_scalar( $slug ) ? sanitize_title( (string) $slug ) : '',
			array_slice( $values, 0, 20 ) // Bound the work on hostile input.
		);
		return array_values( array_unique( array_filter( $slugs ) ) );
	}

	/**
	 * Keep only slugs that are real terms in the taxonomy.
	 *
	 * @param string   $taxonomy Taxonomy name.
	 * @param string[] $slugs    Clean slugs.
	 * @return string[]
	 */
	private static function known_slugs( string $taxonomy, array $slugs ): array {
		if ( ! $slugs ) {
			return array();
		}
		$known = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'slug'       => $slugs,
				'hide_empty' => false,
				'fields'     => 'slugs',
			)
		);
		return is_wp_error( $known ) ? array() : array_values( array_intersect( $slugs, $known ) );
	}
}
