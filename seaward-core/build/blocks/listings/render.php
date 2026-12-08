<?php
/**
 * Server render for seaward/listings.
 *
 * 1. Seaward_Listings_Query turns URL filters into a WP_Query (server-side first page).
 * 2. Each card carries its listing ID in context; the listing facts go into the
 *    shared "seaward" Interactivity store, so view.js can filter without a request
 *    and other blocks (type switcher, bond calculator) can change the filters.
 *
 * @package Seaward
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

// Public, read-only filters from the URL: no nonce needed, sanitised in filters().
$seaward_filters = Seaward_Listings_Query::filters( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// Card titles are h3 under a section heading, h2 straight under a page's h1.
$seaward_level = 2 === (int) ( $attributes['titleLevel'] ?? 3 ) ? 2 : 3;

// On an area's page (/area/camps-bay/), start with that area chosen.
if ( ! $seaward_filters['areas'] && is_tax( 'sw_area' ) ) {
	$seaward_filters['areas'] = array( get_queried_object()->slug );
}
// Every active listing, unfiltered: view.js filters on the client, and it can
// only show listings the page already has (clearing a filter must bring them back).
$seaward_query = new WP_Query( Seaward_Listings_Query::args( Seaward_Listings_Query::filters( array() ), (int) $attributes['perPage'] ) );

$seaward_slugs = static function ( int $post_id, string $taxonomy ): array {
	$slugs = wp_get_post_terms( $post_id, $taxonomy, array( 'fields' => 'slugs' ) );
	return is_wp_error( $slugs ) ? array() : $slugs;
};

$seaward_icons = array(
	'solar-inverter' => 'M12 3v2M12 19v2M5.6 5.6l1.4 1.4M17 17l1.4 1.4M3 12h2M19 12h2M5.6 18.4L7 17M17 7l1.4-1.4M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z',
	'backup-water'   => 'M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z',
	'fibre'          => 'M2 9a15 15 0 0 1 20 0M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0M12 19.5h.01',
	'pet-friendly'   => 'M7 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM17 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM12 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM8 19c0-3 2-6 4-6s4 3 4 6c0 1.5-2 2-4 1-2 1-4 .5-4-1z',
	'secure-estate'  => 'M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z',
);
$seaward_icon  = static function ( string $slug, int $size ) use ( $seaward_icons ): string {
	$path = $seaward_icons[ $slug ] ?? 'M5 12l5 5 9-10';
	return sprintf(
		'<svg aria-hidden="true" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="%2$s"/></svg>',
		$size,
		esc_attr( $path )
	);
};

// Listing facts for the client-side filters, keyed by post ID.
$seaward_listings = array();
foreach ( $seaward_query->posts as $seaward_post ) {
	$seaward_listings[ $seaward_post->ID ] = array(
		'type'       => $seaward_slugs( $seaward_post->ID, 'sw_type' )[0] ?? '',
		'areas'      => $seaward_slugs( $seaward_post->ID, 'sw_area' ),
		'essentials' => $seaward_slugs( $seaward_post->ID, 'sw_essential' ),
		'price'      => (int) get_post_meta( $seaward_post->ID, 'price', true ),
	);
}

// The URL filters still apply on the first paint: the same rule as view.js, in PHP.
$seaward_count     = count( array_filter( $seaward_listings, static fn( array $l ): bool => Seaward_Listings_Query::matches( $l, $seaward_filters ) ) );
$seaward_is_hidden = static function () use ( $seaward_listings, $seaward_filters ): bool {
	$listing = $seaward_listings[ wp_interactivity_get_context()['id'] ?? 0 ] ?? null;
	return ! $listing || ! Seaward_Listings_Query::matches( $listing, $seaward_filters );
};
wp_interactivity_state(
	'seaward',
	array(
		// Shared filters: the type switcher and bond calculator write to these too.
		'type'       => $seaward_filters['type'],
		'areas'      => $seaward_filters['areas'],
		'essentials' => $seaward_filters['essentials'],
		'budget'     => $seaward_filters['max_price'],
		'listings'   => (object) $seaward_listings,
		// Server values for derived state, so the first paint is right before view.js runs.
		'shownCount' => $seaward_count,
		'noResults'  => 0 === $seaward_count,
		'isHidden'   => $seaward_is_hidden,
		'countText'  => sprintf(
			/* translators: %d: number of listings shown. */
			_n( 'Showing %d listing', 'Showing %d listings', $seaward_count, 'seaward' ),
			$seaward_count
		),
		'i18n'       => array(
			/* translators: %d: number of listings shown (singular). */
			'countOne'   => __( 'Showing %d listing', 'seaward' ),
			/* translators: %d: number of listings shown (plural). */
			'countOther' => __( 'Showing %d listings', 'seaward' ),
			'within'     => __( 'Within your budget', 'seaward' ),
			'stretch'    => __( 'A stretch', 'seaward' ),
			'over'       => __( 'Over your budget', 'seaward' ),
			/* translators: %s: budget in rands, e.g. R4 500 000. */
			'budgetUpTo' => __( 'Budget up to %s', 'seaward' ),
		),
	)
);

/*
 * A filter toggle. $look picks the look: a segment of the type control, or an
 * option (with a check box) inside the Area / Must have menus.
 */
$seaward_chip = static function ( string $group, string $value, string $label, string $look, string $icon = '' ): string {
	$check = 'seaward-option' === $look
		? '<span class="seaward-option__box" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span>'
		: '';
	return sprintf(
		'<button type="button" class="%1$s" %2$s data-wp-on--click="actions.toggleFilter" data-wp-bind--aria-pressed="state.isPressed">%3$s%4$s<span>%5$s</span></button>',
		esc_attr( $look ),
		wp_interactivity_data_wp_context(
			array(
				'group' => $group,
				'value' => $value,
			)
		),
		$check,
		$icon, // Built from fixed paths above.
		esc_html( $label )
	);
};

$seaward_chevron = '<svg class="seaward-menu__chevron" aria-hidden="true" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>';

$seaward_terms = static function ( string $taxonomy ): array {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
};
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-listings' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-interactive="seaward" data-wp-on-document--click="actions.closeMenus">
	<?php if ( $attributes['showFilters'] ) : ?>
	<div class="seaward-listings__toolbar">
		<div class="seaward-segmented" role="group" aria-label="<?php esc_attr_e( 'Property type', 'seaward' ); ?>">
			<?php
			echo $seaward_chip( 'type', '', __( 'All', 'seaward' ), 'seaward-segment' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in $seaward_chip.
			foreach ( $seaward_terms( 'sw_type' ) as $seaward_term ) {
				echo $seaward_chip( 'type', $seaward_term->slug, $seaward_term->name, 'seaward-segment' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in $seaward_chip.
			}
			?>
		</div>

		<?php
		$seaward_menus = array(
			'areas'      => array( __( 'Area', 'seaward' ), __( 'Areas', 'seaward' ), 'sw_area' ),
			'essentials' => array( __( 'Must have', 'seaward' ), __( 'Must have', 'seaward' ), 'sw_essential' ),
		);
		foreach ( $seaward_menus as $seaward_group => list( $seaward_label, $seaward_panel_label, $seaward_taxonomy ) ) :
			?>
		<details class="seaward-menu" name="seaward-filter-menu" <?php echo wp_interactivity_data_wp_context( array( 'group' => $seaward_group ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--keydown="actions.menuKey">
			<summary class="seaward-menu__button">
				<?php echo esc_html( $seaward_label ); ?>
				<span class="seaward-menu__count" hidden data-wp-bind--hidden="!state.menuCount" data-wp-text="state.menuCount"></span>
				<?php echo $seaward_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?>
			</summary>
			<div class="seaward-menu__panel">
				<div class="seaward-menu__options" role="group" aria-label="<?php echo esc_attr( $seaward_panel_label ); ?>">
					<?php
					foreach ( $seaward_terms( $seaward_taxonomy ) as $seaward_term ) {
						$seaward_term_icon = 'sw_essential' === $seaward_taxonomy ? $seaward_icon( $seaward_term->slug, 16 ) : '';
						echo $seaward_chip( $seaward_group, $seaward_term->slug, $seaward_term->name, 'seaward-option', $seaward_term_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in $seaward_chip.
					}
					?>
				</div>
				<div class="seaward-menu__foot">
					<button type="button" class="seaward-menu__clear" <?php echo wp_interactivity_data_wp_context( array( 'value' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--click="actions.toggleFilter"><?php esc_html_e( 'Clear', 'seaward' ); ?></button>
					<button type="button" class="seaward-menu__done" data-wp-on--click="actions.closeMenu"><?php esc_html_e( 'Done', 'seaward' ); ?></button>
				</div>
			</div>
		</details>
		<?php endforeach; ?>

		<button type="button" class="seaward-chip seaward-chip--budget" hidden data-wp-bind--hidden="!state.budget" data-wp-on--click="actions.clearBudget">
			<span data-wp-text="state.budgetText"></span>
			<span aria-hidden="true">×</span>
			<span class="screen-reader-text"><?php esc_html_e( '(clear budget)', 'seaward' ); ?></span>
		</button>

		<p class="seaward-listings__count" aria-live="polite" data-wp-text="state.countText"></p>
	</div>
	<?php else : ?>
	<p class="seaward-listings__count" aria-live="polite" data-wp-text="state.countText"></p>
	<?php endif; ?>

	<div class="seaward-listings__grid">
		<?php
		foreach ( $seaward_query->posts as $seaward_index => $seaward_post ) :
			$seaward_id     = $seaward_post->ID;
			$seaward_url    = get_permalink( $seaward_id );
			$seaward_photo  = Seaward_Images::for_post( $seaward_id )[0] ?? null;
			$seaward_status = get_the_terms( $seaward_id, 'sw_status' );
			$seaward_facts  = array_filter(
				array_map(
					static fn( $key ) => Seaward_Bindings::field( $seaward_id, $key ),
					array( 'beds', 'baths', 'floor_size', 'specs' )
				)
			);
			?>
		<article class="seaward-listing is-style-glass" data-wp-key="listing-<?php echo (int) $seaward_id; ?>" <?php echo wp_interactivity_data_wp_context( array( 'id' => $seaward_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-bind--hidden="state.isHidden">
			<a class="seaward-listing__photo" href="<?php echo esc_url( $seaward_url ); ?>" tabindex="-1" aria-hidden="true">
				<?php
				if ( $seaward_photo ) {
					$seaward_img = Seaward_Images::render(
						$seaward_photo,
						array(
							'sizes' => '(min-width: 1240px) 400px, (min-width: 700px) 50vw, 100vw',
							'lazy'  => $seaward_index > 2, // The first row loads eagerly for LCP.
						)
					);
					echo $seaward_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
				}
				?>
				<?php if ( $seaward_status && ! is_wp_error( $seaward_status ) ) : ?>
				<span class="seaward-listing__badge"><?php echo esc_html( $seaward_status[0]->name ); ?></span>
				<?php endif; ?>
			</a>

			<div class="seaward-listing__body">
				<div class="seaward-listing__top">
					<p class="seaward-listing__price"><?php echo esc_html( Seaward_Bindings::field( $seaward_id, 'price' ) ); ?></p>
					<p class="seaward-listing__area"><?php echo esc_html( Seaward_Bindings::field( $seaward_id, 'area' ) ); ?></p>
				</div>

				<h<?php echo (int) $seaward_level; ?> class="seaward-listing__title"><a href="<?php echo esc_url( $seaward_url ); ?>"><?php echo esc_html( get_the_title( $seaward_id ) ); ?></a></h<?php echo (int) $seaward_level; ?>>

				<p class="seaward-listing__budget" hidden data-wp-bind--hidden="!state.hasBudget" data-wp-class--is-within="state.isWithin" data-wp-class--is-stretch="state.isStretch" data-wp-text="state.budgetLabel"></p>

				<?php $seaward_essentials = get_the_terms( $seaward_id, 'sw_essential' ); ?>
				<?php if ( $seaward_essentials && ! is_wp_error( $seaward_essentials ) ) : ?>
				<ul class="seaward-listing__essentials">
					<?php foreach ( $seaward_essentials as $seaward_term ) : ?>
					<li><?php echo $seaward_icon( $seaward_term->slug, 13 ) . esc_html( $seaward_term->name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Icon built from fixed paths. ?></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>

				<?php if ( $seaward_facts ) : ?>
				<ul class="seaward-listing__facts">
					<?php foreach ( $seaward_facts as $seaward_fact ) : ?>
					<li><?php echo esc_html( $seaward_fact ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</article>
		<?php endforeach; ?>
	</div>

	<div class="seaward-listings__empty is-style-glass" data-wp-bind--hidden="!state.noResults">
		<p><?php esc_html_e( 'No listings match these filters right now. Try another area, or remove an essential.', 'seaward' ); ?></p>
	</div>
</div>
