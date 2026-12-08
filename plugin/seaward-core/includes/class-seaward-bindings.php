<?php
/**
 * Block Bindings source "seaward/fields": formatted listing, agent and
 * neighbourhood data for core blocks in templates (paragraph, heading, button, image).
 *
 * Example: <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"seaward/fields","args":{"key":"price"}}}}} -->
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the bindings source and formats each field for display.
 */
final class Seaward_Bindings {

	/**
	 * Hook into WordPress.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_source' ) );
	}

	/**
	 * Register the source (WordPress 6.5+).
	 */
	public function register_source(): void {
		register_block_bindings_source(
			'seaward/fields',
			array(
				'label'              => __( 'Seaward fields', 'seaward' ),
				'get_value_callback' => array( $this, 'get_value' ),
				'uses_context'       => array( 'postId', 'postType' ),
			)
		);
	}

	/**
	 * Value for one binding. Returns '' when a field does not apply (e.g. bedrooms on a warehouse).
	 *
	 * @param array<string, mixed> $args  Binding args; `key` names the field.
	 * @param WP_Block             $block The bound block.
	 */
	public function get_value( array $args, $block ): string {
		$post_id = (int) ( $block->context['postId'] ?? get_the_ID() );
		$key     = sanitize_key( $args['key'] ?? '' );
		if ( ! $post_id || ! $key ) {
			return '';
		}
		return self::field( $post_id, $key );
	}

	/**
	 * Formatted field value for a post.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Field key.
	 */
	public static function field( int $post_id, string $key ): string {
		$meta = static fn( string $name ) => get_post_meta( $post_id, $name, true );
		$int  = static fn( string $name ) => (int) $meta( $name );

		switch ( $key ) {
			case 'price':
				$lease = $int( 'lease_rate' );
				if ( $lease ) {
					/* translators: %s: lease rate in rands per square metre. */
					return sprintf( __( 'R%s/m² pm', 'seaward' ), self::number( $lease ) );
				}
				return $int( 'price' ) ? self::rands( $int( 'price' ) ) : __( 'Price on request', 'seaward' );

			case 'area':
				return self::term( $post_id, 'sw_area' );

			case 'areas':
				$names = wp_get_post_terms( $post_id, 'sw_area', array( 'fields' => 'names' ) );
				return is_wp_error( $names ) ? '' : implode( ', ', $names );

			case 'summary':
				return implode(
					' · ',
					array_filter(
						array(
							self::term( $post_id, 'sw_area' ),
							self::term( $post_id, 'sw_type' ),
							/* translators: %s: listing reference, e.g. SW-CB-1001. */
							$meta( 'reference' ) ? sprintf( __( 'Ref %s', 'seaward' ), $meta( 'reference' ) ) : '',
						)
					)
				);

			case 'beds':
				/* translators: %d: number of bedrooms. */
				return $int( 'beds' ) ? sprintf( _n( '%d bed', '%d beds', $int( 'beds' ), 'seaward' ), $int( 'beds' ) ) : '';

			case 'baths':
				/* translators: %d: number of bathrooms. */
				return $int( 'baths' ) ? sprintf( _n( '%d bath', '%d baths', $int( 'baths' ), 'seaward' ), $int( 'baths' ) ) : '';

			case 'garages':
				/* translators: %d: number of garages. */
				return $int( 'garages' ) ? sprintf( _n( '%d garage', '%d garages', $int( 'garages' ), 'seaward' ), $int( 'garages' ) ) : '';

			case 'floor_size':
				// Commercial listings show GLA in `specs` instead.
				$has_gla = ! empty( ( (array) $meta( 'specs' ) )['gla'] );
				return ( $int( 'floor_size' ) && ! $has_gla ) ? self::number( $int( 'floor_size' ) ) . ' m²' : '';

			case 'erf_size':
				/* translators: %s: erf (plot) size in square metres. */
				return $int( 'erf_size' ) ? sprintf( __( '%s m² erf', 'seaward' ), self::number( $int( 'erf_size' ) ) ) : '';

			case 'specs':
				$specs = (array) $meta( 'specs' );
				return implode(
					' · ',
					array_filter(
						array(
							/* translators: %s: gross lettable area in square metres. */
							! empty( $specs['gla'] ) ? sprintf( __( '%s m² GLA', 'seaward' ), self::number( (int) $specs['gla'] ) ) : '',
							/* translators: %s: eave height in metres. */
							! empty( $specs['eave_height'] ) ? sprintf( __( '%s m eave height', 'seaward' ), (string) $specs['eave_height'] ) : '',
							/* translators: %s: power supply in kVA. */
							! empty( $specs['power_kva'] ) ? sprintf( __( '%s kVA power', 'seaward' ), self::number( (int) $specs['power_kva'] ) ) : '',
						)
					)
				);

			case 'rates_taxes':
			case 'levies':
				/* translators: %s: monthly amount in rands. */
				return $int( $key ) ? sprintf( __( '%s / month', 'seaward' ), self::rands( $int( $key ) ) ) : __( 'None', 'seaward' );

			case 'reference':
			case 'drive_time':
				return (string) $meta( $key );

			case 'agent_name':
				$agent = self::agent_id( $post_id );
				return $agent ? get_the_title( $agent ) : '';

			case 'whatsapp_url':
				$number = (string) get_post_meta( self::agent_id( $post_id ), 'whatsapp', true );
				return $number ? 'https://wa.me/' . rawurlencode( $number ) : '';

			case 'phone_url':
				$phone = (string) get_post_meta( self::agent_id( $post_id ), 'phone', true );
				return $phone ? 'tel:' . str_replace( ' ', '', $phone ) : '';

			case 'photo_url':
			case 'photo_alt':
				return self::photo( $post_id, 'photo_url' === $key );
		}
		return '';
	}

	/**
	 * First photo of a post, as a URL (800px, 3:2) or its alt text.
	 *
	 * @param int  $post_id Post ID.
	 * @param bool $url     True for the URL, false for alt text.
	 */
	private static function photo( int $post_id, bool $url ): string {
		$photo = Seaward_Images::for_post( $post_id )[0] ?? null;
		if ( ! $photo ) {
			return '';
		}
		if ( ! empty( $photo['id'] ) ) {
			return $url
				? (string) wp_get_attachment_image_url( (int) $photo['id'], 'large' )
				: (string) get_post_meta( (int) $photo['id'], '_wp_attachment_image_alt', true );
		}
		return $url ? Seaward_Images::url( (string) $photo['url'], 800 ) : (string) $photo['alt'];
	}

	/**
	 * The agent for a property, or the post itself when it is an agent.
	 *
	 * @param int $post_id Post ID.
	 */
	private static function agent_id( int $post_id ): int {
		return 'sw_agent' === get_post_type( $post_id ) ? $post_id : (int) get_post_meta( $post_id, 'agent_id', true );
	}

	/**
	 * First term name in a taxonomy.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy.
	 */
	private static function term( int $post_id, string $taxonomy ): string {
		$terms = get_the_terms( $post_id, $taxonomy );
		return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	}

	/**
	 * Rands, South African style: R8 950 000.
	 *
	 * @param int $amount Whole rands.
	 */
	public static function rands( int $amount ): string {
		return 'R' . self::number( $amount );
	}

	/**
	 * Thousands separated by spaces.
	 *
	 * @param int $value Number.
	 */
	private static function number( int $value ): string {
		return number_format( $value, 0, '.', ' ' );
	}
}
