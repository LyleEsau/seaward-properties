<?php
/**
 * Server render for seaward/property-gallery.
 *
 * Every photo is stacked in one frame; CSS fades in the current one. Before
 * view.js runs, the first photo shows (no layout shift, works without JS).
 * Photos come from Seaward_Images: the featured image + gallery meta, or the
 * hotlinked demo photos.
 *
 * @package Seaward
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var WP_Block             $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$seaward_post_id = (int) ( $block->context['postId'] ?? get_the_ID() );
$seaward_photos  = $seaward_post_id ? Seaward_Images::for_post( $seaward_post_id ) : array();
$seaward_count   = count( $seaward_photos );
if ( ! $seaward_count ) {
	return;
}

$seaward_label = static function ( array $photo, int $index ): string {
	$alt = ! empty( $photo['id'] )
		? (string) get_post_meta( (int) $photo['id'], '_wp_attachment_image_alt', true )
		: (string) ( $photo['alt'] ?? '' );
	/* translators: %d: photo number. */
	return '' !== $alt ? $alt : sprintf( __( 'Photo %d', 'seaward' ), $index + 1 );
};

/* translators: 1: current photo number, 2: number of photos. */
$seaward_counter = __( '%1$d of %2$d', 'seaward' );
wp_interactivity_state(
	'seaward',
	array(
		'galleryCounter' => sprintf( $seaward_counter, 1, $seaward_count ),
		'i18n'           => array( 'galleryCounter' => $seaward_counter ),
	)
);

$seaward_context = array(
	'index' => 0,
	'count' => $seaward_count,
);
?>
<section
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-gallery' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	aria-label="<?php esc_attr_e( 'Photos', 'seaward' ); ?>"
	data-wp-interactive="seaward"
	<?php echo wp_interactivity_data_wp_context( $seaward_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	data-wp-class--is-ready="state.galleryReady"
	data-wp-on--keydown="actions.galleryKey"
>
	<div class="seaward-gallery__stage" data-wp-on--touchstart="actions.gallerySwipeStart" data-wp-on--touchend="actions.gallerySwipeEnd">
		<?php foreach ( $seaward_photos as $seaward_index => $seaward_photo ) : ?>
		<figure
			class="seaward-gallery__slide"
			<?php echo wp_interactivity_data_wp_context( array( 'i' => $seaward_index ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
			data-wp-class--is-current="state.isCurrentPhoto"
			data-wp-bind--aria-hidden="state.isOtherPhoto"
		>
			<?php
			$seaward_img = Seaward_Images::render(
				$seaward_photo,
				array(
					'ratio' => 16 / 9,
					'sizes' => '(min-width: 1280px) 1240px, 100vw',
					'lazy'  => $seaward_index > 0, // The first photo is the LCP element.
				)
			);
			echo $seaward_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
			?>
			<?php if ( ! empty( $seaward_photo['credit'] ) ) : ?>
			<figcaption class="seaward-gallery__credit">
				<?php if ( ! empty( $seaward_photo['credit_url'] ) ) : ?>
				<a href="<?php echo esc_url( $seaward_photo['credit_url'] ); ?>"><?php echo esc_html( $seaward_photo['credit'] ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $seaward_photo['credit'] ); ?>
				<?php endif; ?>
			</figcaption>
			<?php endif; ?>
		</figure>
		<?php endforeach; ?>

		<?php if ( $seaward_count > 1 ) : ?>
		<p class="seaward-gallery__counter" aria-live="polite" data-wp-text="state.galleryCounter"></p>
		<div class="seaward-gallery__nav">
			<button type="button" class="seaward-gallery__arrow" data-wp-on--click="actions.prevPhoto" aria-label="<?php esc_attr_e( 'Previous photo', 'seaward' ); ?>">
				<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
			</button>
			<button type="button" class="seaward-gallery__arrow" data-wp-on--click="actions.nextPhoto" aria-label="<?php esc_attr_e( 'Next photo', 'seaward' ); ?>">
				<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
			</button>
		</div>
		<?php endif; ?>
	</div>

	<?php if ( $seaward_count > 1 ) : ?>
	<div class="seaward-gallery__thumbs" role="group" aria-label="<?php esc_attr_e( 'Choose a photo', 'seaward' ); ?>">
		<?php foreach ( $seaward_photos as $seaward_index => $seaward_photo ) : ?>
		<button
			type="button"
			class="seaward-gallery__thumb"
			<?php echo wp_interactivity_data_wp_context( array( 'i' => $seaward_index ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
			data-wp-on--click="actions.showPhoto"
			data-wp-bind--aria-pressed="state.isCurrentPhoto"
			aria-label="<?php echo esc_attr( sprintf( /* translators: 1: photo number, 2: photo description. */ __( 'Show photo %1$d: %2$s', 'seaward' ), $seaward_index + 1, $seaward_label( $seaward_photo, $seaward_index ) ) ); ?>"
		>
			<?php
			$seaward_thumb = Seaward_Images::render(
				$seaward_photo,
				array(
					'ratio' => 1.5,
					'sizes' => '160px',
				)
			);
			echo $seaward_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render().
			?>
		</button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</section>
