<?php
/**
 * Server render for seaward/neighbourhood-map.
 *
 * Everything a visitor reads is server-rendered: the area buttons, one detail
 * panel and one "A day in…" row per neighbourhood (only the chosen one shows).
 * view.js adds the Leaflet map on top; its pins and the buttons set the same
 * context.area. Without JavaScript the first neighbourhood shows and the
 * buttons are still plain, labelled controls.
 *
 * @package Seaward
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$seaward_posts = get_posts(
	array(
		'post_type'   => 'sw_neighbourhood',
		'numberposts' => 12,
		'orderby'     => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	)
);
if ( ! $seaward_posts ) {
	return;
}

$seaward_areas = array();
foreach ( $seaward_posts as $seaward_post ) {
	$seaward_term                              = get_term_by( 'slug', $seaward_post->post_name, 'sw_area' );
	$seaward_link                              = $seaward_term ? get_term_link( $seaward_term ) : '';
	$seaward_areas[ $seaward_post->post_name ] = array(
		'post'       => $seaward_post,
		'name'       => get_the_title( $seaward_post ),
		'lat'        => (float) get_post_meta( $seaward_post->ID, 'lat', true ),
		'lng'        => (float) get_post_meta( $seaward_post->ID, 'lng', true ),
		'drive'      => (string) get_post_meta( $seaward_post->ID, 'drive_time', true ),
		'highlights' => (array) get_post_meta( $seaward_post->ID, 'highlights', true ),
		'moments'    => (array) get_post_meta( $seaward_post->ID, 'moments', true ),
		// Listings only: the term count also includes agents and neighbourhoods.
		'homes'      => $seaward_term ? count( get_posts( array( 'fields' => 'ids' ) + Seaward_Listings_Query::args( Seaward_Listings_Query::filters( array( 'area' => $seaward_term->slug ) ), 100 ) ) ) : 0,
		'url'        => is_wp_error( $seaward_link ) ? '' : $seaward_link,
	);
}
$seaward_first = array_key_first( $seaward_areas );

// Pins for view.js (coordinates and names only; the panels are already in the page).
$seaward_pins = array();
foreach ( $seaward_areas as $seaward_slug => $seaward_a ) {
	$seaward_pins[] = array(
		'slug' => $seaward_slug,
		'name' => $seaward_a['name'],
		'lat'  => $seaward_a['lat'],
		'lng'  => $seaward_a['lng'],
	);
}

$seaward_is_area = static function (): bool {
	$context = wp_interactivity_get_context();
	return ( $context['slug'] ?? '' ) === ( $context['area'] ?? '' );
};
wp_interactivity_state(
	'seaward',
	array(
		'mapPins'     => $seaward_pins,
		// OpenStreetMap's standard tiles: free, no key, attribution required.
		// Day softens them and Dusk darkens them with a CSS filter (style.scss).
		'mapTiles'    => array(
			'url'         => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
			'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
		),
		// Derived state, mirrored by getters in view.js.
		'isArea'      => $seaward_is_area,
		'isOtherArea' => static fn(): bool => ! $seaward_is_area(),
	)
);

$seaward_pin_svg = '<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>';
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-map' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	data-wp-interactive="seaward"
	<?php echo wp_interactivity_data_wp_context( array( 'area' => $seaward_first ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
>
	<div class="seaward-map__picker" role="group" aria-label="<?php esc_attr_e( 'Choose a neighbourhood', 'seaward' ); ?>">
		<?php foreach ( $seaward_areas as $seaward_slug => $seaward_a ) : ?>
		<button type="button" class="seaward-map__pick" <?php echo wp_interactivity_data_wp_context( array( 'slug' => $seaward_slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--click="actions.pickArea" data-wp-bind--aria-pressed="state.isArea"><?php echo esc_html( $seaward_a['name'] ); ?></button>
		<?php endforeach; ?>
	</div>

	<div class="seaward-map__grid">
		<div class="seaward-map__frame">
			<div class="seaward-map__canvas" aria-label="<?php esc_attr_e( 'Map of the neighbourhoods', 'seaward' ); ?>" role="region" data-wp-init="callbacks.initMap" data-wp-watch="callbacks.syncMap"></div>
		</div>

		<?php foreach ( $seaward_areas as $seaward_slug => $seaward_a ) : ?>
		<article class="seaward-map__panel is-style-glass" <?php echo wp_interactivity_data_wp_context( array( 'slug' => $seaward_slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-bind--hidden="state.isOtherArea">
			<p class="seaward-map__meta">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: number of homes, 2: drive time, e.g. "12 min to the CBD". */
						_n( '%1$d home on our books · %2$s', '%1$d homes on our books · %2$s', $seaward_a['homes'], 'seaward' ),
						$seaward_a['homes'],
						$seaward_a['drive']
					)
				);
				?>
			</p>
			<h3 class="seaward-map__name"><?php echo esc_html( $seaward_a['name'] ); ?></h3>
			<p class="seaward-map__blurb"><?php echo esc_html( get_the_excerpt( $seaward_a['post'] ) ); ?></p>
			<?php if ( $seaward_a['highlights'] ) : ?>
			<ul class="seaward-map__spots">
				<?php foreach ( array_filter( $seaward_a['highlights'] ) as $seaward_spot ) : ?>
				<li><span class="seaward-map__spot-icon"><?php echo $seaward_pin_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup. ?></span><?php echo esc_html( (string) $seaward_spot ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<div class="seaward-map__actions">
				<?php if ( $seaward_a['url'] ) : ?>
				<a class="seaward-map__cta" href="<?php echo esc_url( $seaward_a['url'] ); ?>" data-wp-on--click="actions.viewArea">
					<?php
					/* translators: %s: neighbourhood name. */
					echo esc_html( sprintf( __( 'View homes in %s', 'seaward' ), $seaward_a['name'] ) );
					?>
				</a>
				<?php endif; ?>
				<span class="seaward-map__note"><?php esc_html_e( 'Drive times are approximate, off-peak.', 'seaward' ); ?></span>
			</div>
		</article>
		<?php endforeach; ?>
	</div>

	<?php foreach ( $seaward_areas as $seaward_slug => $seaward_a ) : ?>
		<?php
		if ( ! $seaward_a['moments'] ) {
			continue;
		}
		?>
	<section class="seaward-map__day" <?php echo wp_interactivity_data_wp_context( array( 'slug' => $seaward_slug ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-bind--hidden="state.isOtherArea">
		<h3 class="seaward-map__day-title">
			<?php
			/* translators: %s: neighbourhood name. */
			echo esc_html( sprintf( __( 'A day in %s.', 'seaward' ), $seaward_a['name'] ) );
			?>
		</h3>
		<ol class="seaward-map__moments">
			<?php foreach ( $seaward_a['moments'] as $seaward_moment ) : ?>
			<li class="seaward-map__moment is-style-glass">
				<div class="seaward-map__moment-photo">
					<?php
					// A media-library image wins over a linked demo photo.
					$seaward_photo = ! empty( $seaward_moment['image_id'] ) ? array( 'id' => (int) $seaward_moment['image_id'] ) : ( $seaward_moment['photo'] ?? null );
					if ( $seaward_photo ) {
						$seaward_img = Seaward_Images::render(
							$seaward_photo,
							array(
								'ratio' => 16 / 9,
								'sizes' => '(min-width: 1240px) 300px, (min-width: 600px) 50vw, 100vw',
							)
						);
						echo $seaward_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
					}
					?>
					<span class="seaward-map__time"><?php echo esc_html( (string) ( $seaward_moment['time'] ?? '' ) ); ?></span>
				</div>
				<p><?php echo esc_html( (string) ( $seaward_moment['text'] ?? '' ) ); ?></p>
			</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<?php endforeach; ?>
</div>
