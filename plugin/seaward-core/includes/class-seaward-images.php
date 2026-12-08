<?php
/**
 * Photos: media-library attachments, or remote images from an allowed CDN.
 *
 * The demo content hotlinks Unsplash photos (as the Unsplash API guidelines ask)
 * instead of shipping copies. A real agency uploads its own photos: when a post
 * has a featured image, attachments win and the remote list is ignored.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the `photos` meta and renders responsive <img> tags for either source.
 */
final class Seaward_Images {

	/**
	 * Post types that carry a `photos` list. For neighbourhoods the first photo is the hero.
	 */
	const POST_TYPES = array( 'sw_property', 'sw_neighbourhood' );

	/**
	 * Widths offered in srcset for remote images.
	 */
	const WIDTHS = array( 480, 800, 1200, 1600 );

	/**
	 * JSON schema for one remote photo.
	 */
	const PHOTO_SCHEMA = array(
		'type'                 => 'object',
		'additionalProperties' => false,
		'properties'           => array(
			'url'        => array(
				'type'   => 'string',
				'format' => 'uri',
			),
			'alt'        => array( 'type' => 'string' ),
			'credit'     => array( 'type' => 'string' ),
			'credit_url' => array( 'type' => 'string' ),
		),
	);

	/**
	 * Hook into WordPress.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Register the `photos` meta on each post type.
	 */
	public function register_meta(): void {
		foreach ( self::POST_TYPES as $post_type ) {
			register_post_meta(
				$post_type,
				'photos',
				array(
					'type'              => 'array',
					'single'            => true,
					'default'           => array(),
					'show_in_rest'      => array(
						'schema' => array(
							'type'  => 'array',
							'items' => self::PHOTO_SCHEMA,
						),
					),
					'sanitize_callback' => array( self::class, 'sanitize_photos' ),
					'auth_callback'     => static fn( $allowed, $key, $post_id ) => current_user_can( 'edit_post', (int) $post_id ),
				)
			);
		}
	}

	/**
	 * Hosts that remote photos may come from. Filterable for other image CDNs.
	 *
	 * @return string[]
	 */
	public static function allowed_hosts(): array {
		return (array) apply_filters( 'seaward_remote_image_hosts', array( 'images.unsplash.com' ) );
	}

	/**
	 * Keep valid photos only.
	 *
	 * @param mixed $value Raw value.
	 * @return array<int, array{url: string, alt: string, credit: string, credit_url: string}>
	 */
	public static function sanitize_photos( $value ): array {
		return array_values( array_filter( array_map( array( self::class, 'sanitize_photo' ), (array) $value ) ) );
	}

	/**
	 * One photo: an https URL on an allowed host (query string dropped, sizes are added when rendering).
	 *
	 * @param mixed $item Raw value.
	 * @return array{url: string, alt: string, credit: string, credit_url: string}|null
	 */
	public static function sanitize_photo( $item ): ?array {
		if ( ! is_array( $item ) ) {
			return null;
		}
		$url   = esc_url_raw( strtok( (string) ( $item['url'] ?? '' ), '?' ), array( 'https' ) );
		$host  = (string) wp_parse_url( $url, PHP_URL_HOST );
		$hosts = self::allowed_hosts();
		if ( ! $url || ! in_array( $host, $hosts, true ) ) {
			return null;
		}
		return array(
			'url'        => $url,
			'alt'        => sanitize_text_field( $item['alt'] ?? '' ),
			'credit'     => sanitize_text_field( $item['credit'] ?? '' ),
			'credit_url' => esc_url_raw( (string) ( $item['credit_url'] ?? '' ), array( 'https' ) ),
		);
	}

	/**
	 * A post's photos, in order: the featured image + gallery if set, otherwise the remote list.
	 * Each item is either array( 'id' => attachment ID ) or a remote photo array.
	 *
	 * @param int $post_id Post ID.
	 * @return array<int, array<string, mixed>>
	 */
	public static function for_post( int $post_id ): array {
		$thumbnail = (int) get_post_thumbnail_id( $post_id );
		if ( $thumbnail ) {
			$ids = array_merge( array( $thumbnail ), array_map( 'intval', (array) get_post_meta( $post_id, 'gallery', true ) ) );
			return array_map( static fn( $id ) => array( 'id' => $id ), array_values( array_unique( array_filter( $ids ) ) ) );
		}
		return (array) get_post_meta( $post_id, 'photos', true );
	}

	/**
	 * Responsive <img> for an attachment or a remote photo.
	 *
	 * @param array<string, mixed> $photo Item from for_post() or a moment's photo.
	 * @param array<string, mixed> $args  {
	 *     Optional.
	 *
	 *     @type float  $ratio   Width / height of the crop. Default 1.5 (3:2).
	 *     @type string $sizes   sizes attribute. Default '100vw'.
	 *     @type string $class   class attribute.
	 *     @type bool   $lazy    Lazy-load. Default true; pass false for the first image on screen.
	 * }
	 * @return string Escaped HTML, or '' if there is no usable image.
	 */
	public static function render( array $photo, array $args = array() ): string {
		$args = wp_parse_args(
			$args,
			array(
				'ratio' => 1.5,
				'sizes' => '100vw',
				'class' => '',
				'lazy'  => true,
			)
		);
		$attr = array(
			'class'    => (string) $args['class'],
			'sizes'    => (string) $args['sizes'],
			'loading'  => $args['lazy'] ? 'lazy' : 'eager',
			'decoding' => 'async',
		);
		if ( ! $args['lazy'] ) {
			$attr['fetchpriority'] = 'high';
		}

		if ( ! empty( $photo['id'] ) ) {
			return wp_get_attachment_image( (int) $photo['id'], 'large', false, $attr );
		}

		$photo = self::sanitize_photo( $photo );
		if ( ! $photo ) {
			return '';
		}

		$ratio  = max( 0.2, (float) $args['ratio'] );
		$srcset = array();
		foreach ( self::WIDTHS as $width ) {
			$srcset[] = esc_url( self::remote_url( $photo['url'], $width, $ratio ) ) . " {$width}w";
		}
		$width  = self::WIDTHS[1];
		$height = (int) round( $width / $ratio );

		return sprintf(
			'<img src="%1$s" srcset="%2$s" width="%3$d" height="%4$d" alt="%5$s"%6$s>',
			esc_url( self::remote_url( $photo['url'], $width, $ratio ) ),
			esc_attr( implode( ', ', $srcset ) ),
			$width,
			$height,
			esc_attr( $photo['alt'] ),
			self::attributes( $attr )
		);
	}

	/**
	 * Resized, cropped URL on the image CDN (Unsplash serves through imgix; auto=format gives WebP/AVIF).
	 *
	 * @param string $url   Base URL without a query string.
	 * @param int    $width Pixel width.
	 * @param float  $ratio Width / height.
	 */
	private static function remote_url( string $url, int $width, float $ratio ): string {
		return add_query_arg(
			array(
				'w'    => $width,
				'h'    => (int) round( $width / $ratio ),
				'fit'  => 'crop',
				'q'    => 70,
				'auto' => 'format',
			),
			$url
		);
	}

	/**
	 * Render extra attributes, skipping empty ones.
	 *
	 * @param array<string, string> $attr Name => value.
	 */
	private static function attributes( array $attr ): string {
		$html = '';
		foreach ( array_filter( $attr, 'strlen' ) as $name => $value ) {
			$html .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
		}
		return $html;
	}
}
