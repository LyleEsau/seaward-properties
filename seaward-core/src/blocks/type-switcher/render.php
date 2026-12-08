<?php
/**
 * Server render for seaward/type-switcher.
 *
 * Shared store "seaward": picking a type writes state.type, which the listings
 * block filters on; a type picked in the listings swaps the model here too.
 * Derived values are PHP closures as well as JS getters, so the server renders
 * the right model, pressed button and link before view.js runs.
 *
 * @package Seaward
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var string               $content    Inner blocks (the hero copy).
 */

defined( 'ABSPATH' ) || exit;

$seaward_count = static function ( string $slug ): int {
	$term = get_term_by( 'slug', $slug, 'sw_type' );
	return $term ? (int) $term->count : 0;
};

$seaward_archive = get_post_type_archive_link( 'sw_property' );
$seaward_types   = array();
foreach ( array( 'house', 'apartment', 'commercial' ) as $seaward_slug ) {
	$seaward_n = $seaward_count( $seaward_slug );
	switch ( $seaward_slug ) {
		case 'house':
			$seaward_label = __( 'House', 'seaward' );
			/* translators: %d: number of houses. */
			$seaward_cta = sprintf( _n( 'Browse %d house for sale', 'Browse %d houses for sale', $seaward_n, 'seaward' ), $seaward_n );
			$seaward_alt = __( 'Illustration of a house', 'seaward' );
			break;
		case 'apartment':
			$seaward_label = __( 'Apartment', 'seaward' );
			/* translators: %d: number of apartments. */
			$seaward_cta = sprintf( _n( 'Browse %d apartment for sale', 'Browse %d apartments for sale', $seaward_n, 'seaward' ), $seaward_n );
			$seaward_alt = __( 'Illustration of an apartment block', 'seaward' );
			break;
		default:
			$seaward_label = __( 'Commercial', 'seaward' );
			/* translators: %d: number of commercial properties. */
			$seaward_cta = sprintf( _n( 'Browse %d commercial property to let or buy', 'Browse %d commercial properties to let or buy', $seaward_n, 'seaward' ), $seaward_n );
			$seaward_alt = __( 'Illustration of a warehouse with a delivery truck', 'seaward' );
	}
	$seaward_types[ $seaward_slug ] = array(
		'label' => $seaward_label,
		'cta'   => $seaward_cta,
		'alt'   => $seaward_alt,
		'url'   => $seaward_archive ? add_query_arg( 'type', $seaward_slug, $seaward_archive ) : '',
	);
}

// A type in the URL (sanitised by the listings query) picks the first model.
$seaward_filters = Seaward_Listings_Query::filters( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter.
$seaward_type    = isset( $seaward_types[ $seaward_filters['type'] ] ) ? $seaward_filters['type'] : '';
$seaward_model   = $seaward_type ? $seaward_type : 'house';

wp_interactivity_state(
	'seaward',
	array(
		'type'          => $seaward_type,
		'heroType'      => $seaward_model,
		'heroTypes'     => $seaward_types,
		// Derived state, mirrored by getters of the same name in view.js.
		'modelType'     => $seaward_model,
		'heroCta'       => $seaward_types[ $seaward_model ]['cta'],
		'heroUrl'       => $seaward_types[ $seaward_model ]['url'],
		'modelLabel'    => $seaward_types[ $seaward_model ]['alt'],
		'isHeroPressed' => static function () use ( $seaward_model ): bool {
			$context = wp_interactivity_get_context();
			return ( $context['value'] ?? '' ) === $seaward_model;
		},
	)
);
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-switcher' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	data-wp-interactive="seaward"
	data-wp-bind--data-model="state.modelType"
	data-wp-watch="callbacks.followListingsType"
>
	<div class="seaward-switcher__text">
		<div class="seaward-switcher__copy">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</div>

		<div class="seaward-switcher__control" role="group" aria-label="<?php esc_attr_e( 'Property type', 'seaward' ); ?>">
			<span class="seaward-switcher__thumb" aria-hidden="true"></span>
			<?php foreach ( $seaward_types as $seaward_slug => $seaward_t ) : ?>
			<button
				type="button"
				class="seaward-switcher__option"
				<?php echo wp_interactivity_data_wp_context( array( 'value' => $seaward_slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
				data-wp-on--click="actions.pickType"
				data-wp-bind--aria-pressed="state.isHeroPressed"
			><?php echo esc_html( $seaward_t['label'] ); ?></button>
			<?php endforeach; ?>
		</div>

		<?php if ( $seaward_archive ) : ?>
		<a class="seaward-switcher__cta" href="<?php echo esc_url( $seaward_types[ $seaward_model ]['url'] ); ?>" data-wp-bind--href="state.heroUrl">
			<span data-wp-text="state.heroCta"></span> <span aria-hidden="true">›</span>
		</a>
		<?php endif; ?>
	</div>

	<div class="seaward-switcher__stage" role="img" data-wp-bind--aria-label="state.modelLabel">
		<div class="seaward-switcher__bob">
			<?php require __DIR__ . '/models.php'; ?>
		</div>
	</div>
</div>
