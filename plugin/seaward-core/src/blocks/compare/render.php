<?php
/**
 * Server render for seaward/compare.
 *
 * Compares this property with up to two others of the same kind (homes with
 * homes, commercial with commercial; sales with sales, to-let with to-let).
 * Every value is formatted here once, so view.js only looks values up:
 *   state.compare.homes[id].values[row] = { v: number|null, text: "R7 650 000" }
 *   state.compare.better[row]           = 'low' | 'high'
 * Context: the table holds { ids: [ this, a, b ] } (0 = empty column); rows
 * add { row }, cells and column headers add { col }.
 *
 * @package Seaward
 *
 * @var WP_Block $block Block instance.
 */

defined( 'ABSPATH' ) || exit;

$seaward_id = (int) ( $block->context['postId'] ?? get_the_ID() );
if ( 'sw_property' !== get_post_type( $seaward_id ) ) {
	return;
}

// "home-sale", "commercial-lease" and so on: only like is compared with like.
$seaward_kind      = static function ( int $id ): string {
	$types = wp_get_post_terms( $id, 'sw_type', array( 'fields' => 'slugs' ) );
	$group = ! is_wp_error( $types ) && in_array( 'commercial', $types, true ) ? 'commercial' : 'home';
	$lease = (int) get_post_meta( $id, 'lease_rate', true ) > 0 && (int) get_post_meta( $id, 'price', true ) <= 0;
	return $group . ( $lease ? '-lease' : '-sale' );
};
$seaward_this_kind = $seaward_kind( $seaward_id );
$seaward_is_lease  = str_ends_with( $seaward_this_kind, '-lease' );

$seaward_others = array_values(
	array_filter(
		get_posts(
			array(
				'post_type'   => 'sw_property',
				'numberposts' => 40,
				'fields'      => 'ids',
			)
		),
		static fn( int $id ): bool => $id !== $seaward_id && $seaward_kind( $id ) === $seaward_this_kind
	)
);
if ( ! $seaward_others ) {
	return;
}

// Rows: key => [ label, which end is better ].
$seaward_rows = $seaward_is_lease
	? array(
		'lease' => array( __( 'Rental per m²', 'seaward' ), 'low' ),
		'rent'  => array( __( 'Monthly rental', 'seaward' ), 'low' ),
		'area'  => array( __( 'Lettable area', 'seaward' ), 'high' ),
		'eave'  => array( __( 'Eave height', 'seaward' ), 'high' ),
		'kva'   => array( __( 'Power supply', 'seaward' ), 'high' ),
		'must'  => array( __( 'Must-haves', 'seaward' ), 'high' ),
	)
	: ( str_starts_with( $seaward_this_kind, 'commercial' )
		? array(
			'price' => array( __( 'Price', 'seaward' ), 'low' ),
			'ppm2'  => array( __( 'Price per m²', 'seaward' ), 'low' ),
			'area'  => array( __( 'Lettable area', 'seaward' ), 'high' ),
			'eave'  => array( __( 'Eave height', 'seaward' ), 'high' ),
			'kva'   => array( __( 'Power supply', 'seaward' ), 'high' ),
			'rates' => array( __( 'Rates and taxes', 'seaward' ), 'low' ),
			'must'  => array( __( 'Must-haves', 'seaward' ), 'high' ),
		)
		: array(
			'price'   => array( __( 'Price', 'seaward' ), 'low' ),
			'ppm2'    => array( __( 'Price per m²', 'seaward' ), 'low' ),
			'beds'    => array( __( 'Bedrooms', 'seaward' ), 'high' ),
			'baths'   => array( __( 'Bathrooms', 'seaward' ), 'high' ),
			'garages' => array( __( 'Garages', 'seaward' ), 'high' ),
			'area'    => array( __( 'Floor size', 'seaward' ), 'high' ),
			'erf'     => array( __( 'Erf size', 'seaward' ), 'high' ),
			'rates'   => array( __( 'Rates and taxes', 'seaward' ), 'low' ),
			'levies'  => array( __( 'Levies', 'seaward' ), 'low' ),
			'must'    => array( __( 'Must-haves', 'seaward' ), 'high' ),
		) );

$seaward_essentials = (int) wp_count_terms( array( 'taxonomy' => 'sw_essential' ) );

// One home's values, formatted. v = null means "not applicable" (shown as a dash, never "best").
$seaward_values = static function ( int $id ) use ( $seaward_rows, $seaward_essentials ): array {
	$int   = static fn( string $key ): int => (int) get_post_meta( $id, $key, true );
	$specs = (array) get_post_meta( $id, 'specs', true );
	$cell  = static fn( ?float $v, string $text ): array => array(
		'v'    => $v,
		'text' => $text,
	);
	$dash  = $cell( null, '—' );
	$num   = array( 'Seaward_Bindings', 'number' );
	/* translators: %s: area in square metres, e.g. 1 200. */
	$m2 = static fn( int $v ): string => sprintf( __( '%s m²', 'seaward' ), $num( $v ) );
	/* translators: %s: amount in rands, e.g. R3 900. */
	$monthly = static fn( int $v ): string => sprintf( __( '%s /month', 'seaward' ), Seaward_Bindings::rands( $v ) );

	$price = $int( 'price' );
	$lease = $int( 'lease_rate' );
	$area  = (int) ( $specs['gla'] ?? 0 );
	$area  = $area ? $area : $int( 'floor_size' );
	$eave  = (float) ( $specs['eave_height'] ?? 0 );
	$kva   = (int) ( $specs['power_kva'] ?? 0 );
	$must  = wp_get_post_terms( $id, 'sw_essential', array( 'fields' => 'ids' ) );
	$must  = is_wp_error( $must ) ? 0 : count( $must );

	$all = array(
		'price'   => $price > 0 ? $cell( $price, Seaward_Bindings::rands( $price ) ) : $dash,
		/* translators: %s: amount in rands. */
		'ppm2'    => $price > 0 && $area > 0 ? $cell( round( $price / $area ), sprintf( __( '%s /m²', 'seaward' ), Seaward_Bindings::rands( (int) round( $price / $area ) ) ) ) : $dash,
		/* translators: %s: amount in rands. */
		'lease'   => $lease > 0 ? $cell( $lease, sprintf( __( '%s /m²', 'seaward' ), Seaward_Bindings::rands( $lease ) ) ) : $dash,
		'rent'    => $lease > 0 && $area > 0 ? $cell( $lease * $area, $monthly( $lease * $area ) ) : $dash,
		'beds'    => $cell( $int( 'beds' ), $num( $int( 'beds' ) ) ),
		'baths'   => $cell( $int( 'baths' ), $num( $int( 'baths' ) ) ),
		'garages' => $cell( $int( 'garages' ), $int( 'garages' ) ? $num( $int( 'garages' ) ) : __( 'None', 'seaward' ) ),
		'area'    => $area > 0 ? $cell( $area, $m2( $area ) ) : $dash,
		'erf'     => $int( 'erf_size' ) > 0 ? $cell( $int( 'erf_size' ), $m2( $int( 'erf_size' ) ) ) : $dash,
		'rates'   => $int( 'rates_taxes' ) > 0 ? $cell( $int( 'rates_taxes' ), $monthly( $int( 'rates_taxes' ) ) ) : $dash,
		// No levies (a freestanding house) is a real, and the cheapest, value.
		'levies'  => $cell( $int( 'levies' ), $int( 'levies' ) ? $monthly( $int( 'levies' ) ) : __( 'None', 'seaward' ) ),
		/* translators: %s: eave height in metres, e.g. 8.5. */
		'eave'    => $eave > 0 ? $cell( $eave, sprintf( __( '%s m', 'seaward' ), (string) $eave ) ) : $dash,
		/* translators: %s: power supply in kilovolt-amperes, e.g. 250. */
		'kva'     => $kva > 0 ? $cell( $kva, sprintf( __( '%s kVA', 'seaward' ), $num( $kva ) ) ) : $dash,
		/* translators: 1: essentials this listing has, 2: essentials in total. */
		'must'    => $cell( $must, sprintf( __( '%1$d of %2$d', 'seaward' ), $must, $seaward_essentials ) ),
	);
	return array_intersect_key( $all, $seaward_rows );
};

// Every home the table can show, keyed by ID.
$seaward_homes = array();
foreach ( array_merge( array( $seaward_id ), $seaward_others ) as $seaward_home ) {
	$seaward_homes[ $seaward_home ] = array(
		'title'  => get_the_title( $seaward_home ),
		'url'    => get_permalink( $seaward_home ),
		'values' => $seaward_values( $seaward_home ),
	);
}

// Start with the two listings closest in price (or rental) to this one.
$seaward_key   = $seaward_is_lease ? 'lease' : 'price';
$seaward_basis = $seaward_homes[ $seaward_id ]['values'][ $seaward_key ]['v'] ?? 0;
$seaward_picks = $seaward_others;
usort(
	$seaward_picks,
	static fn( int $a, int $b ): int => abs( ( $seaward_homes[ $a ]['values'][ $seaward_key ]['v'] ?? 0 ) - $seaward_basis )
		<=> abs( ( $seaward_homes[ $b ]['values'][ $seaward_key ]['v'] ?? 0 ) - $seaward_basis )
);
$seaward_ids = array( $seaward_id, $seaward_picks[0] ?? 0, $seaward_picks[1] ?? 0 );

// Derived state for the first paint; view.js has getters with the same names.
$seaward_home_at = static function () use ( $seaward_homes ): ?array {
	$ctx = wp_interactivity_get_context();
	$id  = $ctx['ids'][ $ctx['col'] ?? 0 ] ?? 0;
	return $seaward_homes[ $id ] ?? null;
};
$seaward_better  = array_map( static fn( array $row ): string => $row[1], $seaward_rows );
wp_interactivity_state(
	'seaward',
	array(
		'compare'        => array(
			'homes'  => (object) $seaward_homes,
			'better' => $seaward_better,
		),
		'compareText'    => static fn(): string => $seaward_home_at()['values'][ wp_interactivity_get_context()['row'] ?? '' ]['text'] ?? '',
		'compareTitle'   => static fn(): string => $seaward_home_at()['title'] ?? '',
		'compareUrl'     => static fn(): string => $seaward_home_at()['url'] ?? '',
		'isCompareEmpty' => static fn(): bool => null === $seaward_home_at(),
		'isCompareBest'  => static function () use ( $seaward_homes, $seaward_better, $seaward_home_at ): bool {
			$ctx  = wp_interactivity_get_context();
			$row  = $ctx['row'] ?? '';
			$mine = $seaward_home_at()['values'][ $row ]['v'] ?? null;
			$all  = array();
			foreach ( $ctx['ids'] ?? array() as $id ) {
				$v = $seaward_homes[ $id ]['values'][ $row ]['v'] ?? null;
				if ( null !== $v ) {
					$all[] = $v;
				}
			}
			// Only mark a winner when there is a real difference to show.
			if ( null === $mine || count( array_unique( $all ) ) < 2 ) {
				return false;
			}
			$best = 'low' === ( $seaward_better[ $row ] ?? 'low' ) ? min( $all ) : max( $all );
			return $best === $mine;
		},
	)
);

$seaward_uid = wp_unique_id( 'seaward-compare-' );
?>
<section
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-compare' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	data-wp-interactive="seaward"
	<?php echo wp_interactivity_data_wp_context( array( 'ids' => $seaward_ids ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	aria-labelledby="<?php echo esc_attr( $seaward_uid ); ?>-title"
>
	<h2 class="seaward-compare__title" id="<?php echo esc_attr( $seaward_uid ); ?>-title"><?php esc_html_e( 'How does it compare?', 'seaward' ); ?></h2>
	<p class="seaward-compare__lede"><?php esc_html_e( 'Put it beside up to two similar listings. The best value in each row is marked.', 'seaward' ); ?></p>

	<?php // Scrolls sideways on phones; focusable so keyboard users can scroll it too. ?>
	<div class="seaward-compare__scroll is-style-glass" role="region" tabindex="0" aria-labelledby="<?php echo esc_attr( $seaward_uid ); ?>-title">
		<table class="seaward-compare__table">
			<thead>
				<tr>
					<td class="seaward-compare__corner"></td>
					<th scope="col" class="is-this" <?php echo wp_interactivity_data_wp_context( array( 'col' => 0 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
						<span class="seaward-compare__eyebrow"><?php esc_html_e( 'This home', 'seaward' ); ?></span>
						<span class="seaward-compare__name"><?php echo esc_html( $seaward_homes[ $seaward_id ]['title'] ); ?></span>
					</th>
					<?php for ( $seaward_col = 1; $seaward_col <= 2; $seaward_col++ ) : ?>
					<th scope="col" <?php echo wp_interactivity_data_wp_context( array( 'col' => $seaward_col ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
						<label class="seaward-compare__eyebrow" for="<?php echo esc_attr( "$seaward_uid-$seaward_col" ); ?>"><?php esc_html_e( 'Compare with', 'seaward' ); ?></label>
						<select id="<?php echo esc_attr( "$seaward_uid-$seaward_col" ); ?>" data-wp-on--change="actions.pickCompare">
							<option value="0"><?php esc_html_e( 'None', 'seaward' ); ?></option>
							<?php foreach ( $seaward_others as $seaward_other ) : ?>
							<option value="<?php echo (int) $seaward_other; ?>" <?php selected( $seaward_ids[ $seaward_col ], $seaward_other ); ?>><?php echo esc_html( $seaward_homes[ $seaward_other ]['title'] ); ?></option>
							<?php endforeach; ?>
						</select>
						<a class="seaward-compare__view" href="<?php echo esc_url( $seaward_homes[ $seaward_ids[ $seaward_col ] ]['url'] ?? '#' ); ?>" data-wp-bind--href="state.compareUrl" data-wp-bind--hidden="state.isCompareEmpty">
							<?php esc_html_e( 'View listing', 'seaward' ); ?><span class="screen-reader-text">: <span data-wp-text="state.compareTitle"></span></span>
						</a>
					</th>
					<?php endfor; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $seaward_rows as $seaward_row => $seaward_def ) : ?>
				<tr <?php echo wp_interactivity_data_wp_context( array( 'row' => $seaward_row ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
					<th scope="row"><?php echo esc_html( $seaward_def[0] ); ?></th>
					<?php for ( $seaward_col = 0; $seaward_col <= 2; $seaward_col++ ) : ?>
					<td class="<?php echo 0 === $seaward_col ? 'is-this' : ''; ?>" <?php echo wp_interactivity_data_wp_context( array( 'col' => $seaward_col ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-class--is-best="state.isCompareBest">
						<span data-wp-text="state.compareText"></span>
						<span class="seaward-compare__best" hidden data-wp-bind--hidden="!state.isCompareBest"><?php esc_html_e( 'Best', 'seaward' ); ?></span>
					</td>
					<?php endfor; ?>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>
