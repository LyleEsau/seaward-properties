<?php
/**
 * Demo content: terms, 4 agents, 4 neighbourhoods, 8 homes, 4 commercial listings.
 * Idempotent: re-running updates posts in place (matched by slug).
 *
 * Run: docker compose run --rm cli wp eval-file /scripts/seed.php
 *
 * Seaward Properties is fictional. Phone numbers use the unallocated 021 000 range.
 *
 * @package Seaward
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

/**
 * Find a post ID by type and slug (0 if none).
 *
 * @param string $type Post type.
 * @param string $slug Post slug.
 */
function seaward_seed_find( string $type, string $slug ): int {
	$ids = get_posts(
		array(
			'post_type'      => $type,
			'name'           => $slug,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Import an image from the content folder once; later runs reuse the attachment.
 * Returns 0 if the file is not there.
 *
 * @param string $file    Absolute path.
 * @param string $alt     Alt text.
 * @param string $caption Caption (photo credit).
 */
function seaward_seed_image( string $file, string $alt, string $caption = '' ): int {
	if ( ! is_readable( $file ) ) {
		return 0;
	}
	$name = basename( $file );

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_sw_seed_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-off CLI seed.
			'meta_value'     => $name, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-off CLI seed.
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// media_handle_sideload() moves the file, so hand it a temporary copy.
	$tmp = wp_tempnam( $name );
	copy( $file, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => $name,
			'tmp_name' => $tmp,
		),
		0,
		$alt,
		array( 'post_excerpt' => $caption )
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "{$name}: " . $id->get_error_message() );
		return 0;
	}

	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_sw_seed_file', $name );
	return (int) $id;
}

/**
 * Link the Unsplash photos from content/photos.json (hotlinked, not downloaded)
 * and attach the agent monograms from content/images.
 *
 * @param array<string, string> $agent_names Agent slug => name.
 */
function seaward_seed_photos( array $agent_names ): void {
	$dir      = getenv( 'SEAWARD_CONTENT_DIR' ) ? getenv( 'SEAWARD_CONTENT_DIR' ) : '/content';
	$manifest = json_decode( (string) file_get_contents( "{$dir}/photos.json" ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
	if ( ! is_array( $manifest ) ) {
		WP_CLI::warning( 'No content/photos.json, skipping photos.' );
		return;
	}

	$photo = static function ( string $cdn_id ) use ( $manifest ): array {
		[ $who, $alt ] = $manifest['photos'][ $cdn_id ];
		return array(
			'url'        => "https://images.unsplash.com/photo-{$cdn_id}",
			'alt'        => $alt,
			'credit'     => "@{$who} on Unsplash",
			'credit_url' => "https://unsplash.com/@{$who}",
		);
	};

	// Remote photos are only used when there is no featured image, so clear any from older seeds.
	$use_links = static function ( int $post_id, array $photos ): void {
		delete_post_thumbnail( $post_id );
		delete_post_meta( $post_id, 'gallery' );
		update_post_meta( $post_id, 'photos', $photos );
	};

	$linked = 0;
	foreach ( $manifest['sw_property'] as $slug => $cdn_ids ) {
		$post_id = seaward_seed_find( 'sw_property', $slug );
		if ( $post_id ) {
			$use_links( $post_id, array_map( $photo, $cdn_ids ) );
			$linked += count( $cdn_ids );
		}
	}

	foreach ( $manifest['sw_neighbourhood'] as $slug => $n ) {
		$post_id = seaward_seed_find( 'sw_neighbourhood', $slug );
		if ( ! $post_id ) {
			continue;
		}
		$use_links( $post_id, array( $photo( $n['hero'] ) ) );
		$moments = (array) get_post_meta( $post_id, 'moments', true );
		foreach ( $n['moments'] as $i => $cdn_id ) {
			if ( isset( $moments[ $i ] ) ) {
				$moments[ $i ]['image_id'] = 0;
				$moments[ $i ]['photo']    = $photo( $cdn_id );
			}
		}
		update_post_meta( $post_id, 'moments', $moments );
		$linked += 1 + count( $n['moments'] );
	}

	$avatars = 0;
	foreach ( $agent_names as $slug => $name ) {
		$post_id = seaward_seed_find( 'sw_agent', $slug );
		$avatar  = seaward_seed_image( "{$dir}/images/agent-{$slug}.png", sprintf( 'Monogram for %s', $name ) );
		if ( $post_id && $avatar ) {
			set_post_thumbnail( $post_id, $avatar );
			++$avatars;
		}
	}

	WP_CLI::log( "Photos: {$linked} Unsplash links, {$avatars} agent avatars." );
}

/**
 * Create or update a post matched by slug. Returns the post ID.
 *
 * @param string               $type Post type.
 * @param string               $slug Post slug.
 * @param array<string, mixed> $args Extra wp_insert_post args (title, content, meta_input…).
 */
function seaward_seed_post( string $type, string $slug, array $args ): int {
	$id = wp_insert_post(
		array_merge(
			array(
				'ID'          => seaward_seed_find( $type, $slug ),
				'post_type'   => $type,
				'post_name'   => $slug,
				'post_status' => 'publish',
			),
			$args
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		WP_CLI::error( "{$type} {$slug}: " . $id->get_error_message() );
	}
	return (int) $id;
}

/**
 * Assign terms by slug.
 *
 * @param int                     $post_id Post ID.
 * @param array<string, string[]> $terms   Taxonomy => term slugs.
 */
function seaward_seed_terms( int $post_id, array $terms ): void {
	foreach ( $terms as $taxonomy => $slugs ) {
		wp_set_object_terms( $post_id, $slugs, $taxonomy );
	}
}

/**
 * Run the seed.
 */
function seaward_seed(): void {
	$next_saturday = gmdate( 'Y-m-d', strtotime( 'next saturday' ) );
	$next_sunday   = gmdate( 'Y-m-d', strtotime( 'next sunday' ) );
	$verified      = gmdate( 'Y-m-d', strtotime( '-3 days' ) );

	// Terms.
	$terms = array(
		'sw_type'      => array(
			'house'      => 'House',
			'apartment'  => 'Apartment',
			'commercial' => 'Commercial',
		),
		'sw_area'      => array(
			'camps-bay'         => 'Camps Bay',
			'sea-point'         => 'Sea Point',
			'constantia'        => 'Constantia',
			'woodstock'         => 'Woodstock',
			'montague-gardens'  => 'Montague Gardens',
			'epping-industria'  => 'Epping Industria',
			'paarden-eiland'    => 'Paarden Eiland',
			'airport-industria' => 'Airport Industria',
		),
		'sw_essential' => array(
			'solar-inverter' => 'Solar + inverter',
			'backup-water'   => 'Backup water',
			'fibre'          => 'Fibre',
			'pet-friendly'   => 'Pet-friendly',
			'secure-estate'  => 'Secure estate',
		),
		'sw_status'    => array(
			'new'           => 'New',
			'price-reduced' => 'Price reduced',
			'on-show'       => 'On show',
			'coming-soon'   => 'Coming soon',
			'exclusive'     => 'Exclusive',
			'to-let'        => 'To let',
			'for-sale'      => 'For sale',
		),
	);
	foreach ( $terms as $taxonomy => $list ) {
		foreach ( $list as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}

	// Area intros, shown on each area's page (taxonomy-sw_area template).
	$area_intros = array(
		'camps-bay'         => 'Palm-lined beachfront under the Twelve Apostles, ten minutes from the city.',
		'sea-point'         => 'Apartment living on the Promenade, with cafés, sea air and the city on your doorstep.',
		'constantia'        => 'Oak-lined avenues, wine farms and big gardens in the green heart of the Southern Suburbs.',
		'woodstock'         => 'Restored Victorian semis, design studios and Saturday markets on the edge of the city.',
		'montague-gardens'  => 'Modern warehousing and distribution with quick access to the N1 and N7.',
		'epping-industria'  => 'Established manufacturing node with three-phase power and rail nearby.',
		'paarden-eiland'    => 'Compact industrial units between the harbour and the city, ideal for makers.',
		'airport-industria' => 'Logistics space minutes from Cape Town International and the N2.',
	);
	foreach ( $area_intros as $slug => $intro ) {
		$term = get_term_by( 'slug', $slug, 'sw_area' );
		if ( $term && '' === $term->description ) {
			wp_update_term( $term->term_id, 'sw_area', array( 'description' => $intro ) );
		}
	}

	// Agents.
	$agents    = array(
		'thandi-mokoena' => array(
			'name'  => 'Thandi Mokoena',
			'bio'   => 'Thandi has sold homes on the Atlantic Seaboard for eleven years. She knows which apartments catch the afternoon light and which streets the south-easter skips.',
			'areas' => array( 'camps-bay', 'sea-point' ),
			'phone' => '+27 21 000 0101',
		),
		'pieter-van-wyk' => array(
			'name'  => 'Pieter van Wyk',
			'bio'   => 'Pieter grew up in the Constantia valley and now helps families find space, trees and good schools in the Southern Suburbs.',
			'areas' => array( 'constantia' ),
			'phone' => '+27 21 000 0102',
		),
		'aisha-davids'   => array(
			'name'  => 'Aisha Davids',
			'bio'   => 'Aisha specialises in first homes and investment flats close to the city, from restored Victorian semis to new loft conversions.',
			'areas' => array( 'woodstock' ),
			'phone' => '+27 21 000 0103',
		),
		'sipho-ndlovu'   => array(
			'name'  => 'Sipho Ndlovu',
			'bio'   => 'Sipho leads Seaward Commercial, matching manufacturers, distributors and start-ups with warehouses and workshops across the northern industrial nodes.',
			'areas' => array( 'montague-gardens', 'epping-industria', 'paarden-eiland', 'airport-industria' ),
			'phone' => '+27 21 000 0104',
		),
	);
	$agent_ids = array();
	foreach ( $agents as $slug => $a ) {
		$id = seaward_seed_post(
			'sw_agent',
			$slug,
			array(
				'post_title'   => $a['name'],
				'post_content' => "<!-- wp:paragraph -->\n<p>{$a['bio']}</p>\n<!-- /wp:paragraph -->",
				'post_excerpt' => $a['bio'],
				'meta_input'   => array(
					'phone'    => $a['phone'],
					'whatsapp' => $a['phone'],
					// Fictional: lands in Mailpit locally.
					'email'    => sanitize_title( strtok( $a['name'], ' ' ) ) . '@seaward.test',
				),
			)
		);
		seaward_seed_terms( $id, array( 'sw_area' => $a['areas'] ) );
		$agent_ids[ $slug ] = $id;
	}

	// Neighbourhoods.
	$neighbourhoods = array(
		'camps-bay'  => array(
			'name'       => 'Camps Bay',
			'blurb'      => 'Palm-lined beachfront below the Twelve Apostles, with sunset views that never get old.',
			'drive'      => '12 min to the CBD',
			'lat'        => -33.9507,
			'lng'        => 18.3776,
			'highlights' => array( 'Blue Flag beach', 'Sunset restaurants on Victoria Road', 'Tidal pool at Bakoven', 'Lion\'s Head trailheads' ),
			'moments'    => array(
				array( '06:30', 'Early swim at the tidal pool before the beach fills up.' ),
				array( '10:00', 'Flat white and pastries on the Strip.' ),
				array( '16:00', 'Volleyball and boules on the lawns under the palms.' ),
				array( '19:30', 'Sundowners as the Apostles turn pink.' ),
			),
		),
		'sea-point'  => array(
			'name'       => 'Sea Point',
			'blurb'      => 'A walkable, mixed-up neighbourhood strung along the city\'s favourite promenade.',
			'drive'      => '8 min to the CBD',
			'lat'        => -33.9175,
			'lng'        => 18.3870,
			'highlights' => array( 'The Promenade', 'Sea Point Pavilion pool', 'Main Road cafés and delis', 'MyCiTi bus to town' ),
			'moments'    => array(
				array( '06:00', 'Run the Promenade from the lighthouse to Bantry Bay.' ),
				array( '09:00', 'Ocean swim at the Pavilion\'s saltwater pool.' ),
				array( '13:00', 'Lunch on Regent Road, there is a cuisine for every day of the week.' ),
				array( '18:30', 'Evening stroll as the lights come on along the seawall.' ),
			),
		),
		'constantia' => array(
			'name'       => 'Constantia',
			'blurb'      => 'Old oaks, wine farms and big gardens in the green heart of the Southern Suburbs.',
			'drive'      => '25 min to the CBD',
			'lat'        => -34.0247,
			'lng'        => 18.4417,
			'highlights' => array( 'Historic wine estates', 'Top schools nearby', 'Greenbelt walking trails', 'Large, leafy erven' ),
			'moments'    => array(
				array( '07:00', 'Dog walk along the greenbelt under the oaks.' ),
				array( '11:00', 'Farm-stall shopping and coffee in the Village.' ),
				array( '15:00', 'School pick-up, then the kids head for the garden.' ),
				array( '18:00', 'A glass of something local on a wine-farm lawn.' ),
			),
		),
		'woodstock'  => array(
			'name'       => 'Woodstock',
			'blurb'      => 'Victorian terraces, design studios and street art on the city\'s creative edge.',
			'drive'      => '6 min to the CBD',
			'lat'        => -33.9274,
			'lng'        => 18.4471,
			'highlights' => array( 'Saturday food market', 'Galleries and design studios', 'Restored Victorian semis', 'Easy access to the N2' ),
			'moments'    => array(
				array( '08:00', 'Coffee roasted on the same street you live on.' ),
				array( '10:30', 'Browse the Saturday market for lunch and local makers.' ),
				array( '14:00', 'Gallery-hop between the old warehouses.' ),
				array( '19:00', 'Dinner at a neighbourhood spot with a mural on the wall.' ),
			),
		),
	);
	foreach ( $neighbourhoods as $slug => $n ) {
		$moments = array();
		foreach ( $n['moments'] as $m ) {
			$moments[] = array(
				'time'     => $m[0],
				'text'     => $m[1],
				'image_id' => 0,
			);
		}
		$id = seaward_seed_post(
			'sw_neighbourhood',
			$slug,
			array(
				'post_title'   => $n['name'],
				'post_excerpt' => $n['blurb'],
				'post_content' => "<!-- wp:paragraph -->\n<p>{$n['blurb']}</p>\n<!-- /wp:paragraph -->",
				'meta_input'   => array(
					'drive_time' => $n['drive'],
					'lat'        => $n['lat'],
					'lng'        => $n['lng'],
					'highlights' => $n['highlights'],
					'moments'    => $moments,
				),
			)
		);
		seaward_seed_terms( $id, array( 'sw_area' => array( $slug ) ) );
	}

	/*
	 * Listings. Meta keys follow the data model in the README; sw_property and its
	 * meta registration are written separately (milestone 2).
	 */
	$listings = array(
		// Homes.
		array(
			'slug'   => 'camps-bay-glass-house',
			'title'  => 'Glass-fronted family home below Lion\'s Head',
			'body'   => 'Floor-to-ceiling glass on three levels frames the Atlantic from every living space. An infinity pool, a separate guest suite and a double garage complete a home made for summer entertaining.',
			'type'   => 'house',
			'area'   => 'camps-bay',
			'agent'  => 'thandi-mokoena',
			'ess'    => array( 'solar-inverter', 'backup-water', 'fibre' ),
			'status' => array( 'for-sale', 'exclusive' ),
			'meta'   => array(
				'price'       => 28500000,
				'beds'        => 5,
				'baths'       => 5,
				'garages'     => 2,
				'floor_size'  => 520,
				'erf_size'    => 980,
				'rates_taxes' => 9850,
				'reference'   => 'SW-CB-1001',
			),
		),
		array(
			'slug'   => 'camps-bay-beachfront-apartment',
			'title'  => 'Beachfront apartment steps from the sand',
			'body'   => 'A rare ground-floor apartment with a wraparound terrace onto the palms. Open-plan living, two en-suite bedrooms plus a third, and secure parking for two cars.',
			'type'   => 'apartment',
			'area'   => 'camps-bay',
			'agent'  => 'thandi-mokoena',
			'ess'    => array( 'fibre', 'backup-water' ),
			'status' => array( 'for-sale', 'on-show' ),
			'show'   => $next_sunday,
			'meta'   => array(
				'price'       => 11950000,
				'beds'        => 3,
				'baths'       => 2,
				'garages'     => 2,
				'floor_size'  => 185,
				'rates_taxes' => 4200,
				'levies'      => 6800,
				'reference'   => 'SW-CB-1002',
			),
		),
		array(
			'slug'   => 'sea-point-promenade-apartment',
			'title'  => 'Two-bedroom apartment on the Promenade',
			'body'   => 'Wake up to the ocean in this renovated two-bedroom flat with a sunny balcony. Walk to the Pavilion pool, cafés and the MyCiTi bus.',
			'type'   => 'apartment',
			'area'   => 'sea-point',
			'agent'  => 'thandi-mokoena',
			'ess'    => array( 'fibre', 'pet-friendly' ),
			'status' => array( 'for-sale', 'new' ),
			'meta'   => array(
				'price'       => 4250000,
				'beds'        => 2,
				'baths'       => 2,
				'garages'     => 1,
				'floor_size'  => 98,
				'rates_taxes' => 1650,
				'levies'      => 4200,
				'reference'   => 'SW-SP-1003',
			),
		),
		array(
			'slug'   => 'sea-point-penthouse',
			'title'  => 'Penthouse with a private rooftop deck',
			'body'   => 'The whole top floor: three bedrooms, a chef\'s kitchen and a rooftop deck with a plunge pool and 270-degree views from Signal Hill to the sea.',
			'type'   => 'apartment',
			'area'   => 'sea-point',
			'agent'  => 'thandi-mokoena',
			'ess'    => array( 'solar-inverter', 'fibre', 'backup-water' ),
			'status' => array( 'for-sale', 'price-reduced' ),
			'meta'   => array(
				'price'       => 8750000,
				'beds'        => 3,
				'baths'       => 3,
				'garages'     => 2,
				'floor_size'  => 210,
				'rates_taxes' => 3400,
				'levies'      => 7100,
				'reference'   => 'SW-SP-1004',
			),
		),
		array(
			'slug'   => 'constantia-oak-family-home',
			'title'  => 'Family home on an oak-lined acre',
			'body'   => 'A gracious four-bedroom home on almost an acre, with a pool, a vegetable garden and a separate cottage. Close to top schools and the Constantia greenbelt.',
			'type'   => 'house',
			'area'   => 'constantia',
			'agent'  => 'pieter-van-wyk',
			'ess'    => array( 'solar-inverter', 'backup-water', 'fibre', 'pet-friendly' ),
			'status' => array( 'for-sale', 'on-show' ),
			'show'   => $next_saturday,
			'meta'   => array(
				'price'       => 14900000,
				'beds'        => 4,
				'baths'       => 4,
				'garages'     => 3,
				'floor_size'  => 420,
				'erf_size'    => 4000,
				'rates_taxes' => 6200,
				'reference'   => 'SW-CO-1005',
			),
		),
		array(
			'slug'   => 'constantia-estate-home',
			'title'  => 'Lock-up-and-go home in a secure estate',
			'body'   => 'Single-level living in a guarded estate with shared green spaces. Three bedrooms, a covered patio and a low-maintenance garden.',
			'type'   => 'house',
			'area'   => 'constantia',
			'agent'  => 'pieter-van-wyk',
			'ess'    => array( 'secure-estate', 'solar-inverter', 'fibre', 'pet-friendly' ),
			'status' => array( 'for-sale', 'coming-soon' ),
			'meta'   => array(
				'price'       => 7650000,
				'beds'        => 3,
				'baths'       => 2,
				'garages'     => 2,
				'floor_size'  => 240,
				'erf_size'    => 1200,
				'rates_taxes' => 3900,
				'levies'      => 2850,
				'reference'   => 'SW-CO-1006',
			),
		),
		array(
			'slug'   => 'woodstock-victorian-semi',
			'title'  => 'Restored Victorian semi with a courtyard',
			'body'   => 'Pressed ceilings, wooden floors and a modern kitchen opening onto a sunny courtyard. Three bedrooms on a quiet street, minutes from the Saturday market.',
			'type'   => 'house',
			'area'   => 'woodstock',
			'agent'  => 'aisha-davids',
			'ess'    => array( 'fibre', 'pet-friendly' ),
			'status' => array( 'for-sale', 'new' ),
			'meta'   => array(
				'price'       => 3450000,
				'beds'        => 3,
				'baths'       => 2,
				'garages'     => 0,
				'floor_size'  => 145,
				'erf_size'    => 190,
				'rates_taxes' => 1400,
				'reference'   => 'SW-WS-1007',
			),
		),
		array(
			'slug'   => 'woodstock-loft-apartment',
			'title'  => 'Warehouse loft, ideal first home',
			'body'   => 'High ceilings, steel windows and polished concrete in a converted warehouse. One bedroom, secure parking and a rooftop with mountain views.',
			'type'   => 'apartment',
			'area'   => 'woodstock',
			'agent'  => 'aisha-davids',
			'ess'    => array( 'fibre', 'backup-water' ),
			'status' => array( 'for-sale', 'price-reduced' ),
			'meta'   => array(
				'price'       => 1795000,
				'beds'        => 1,
				'baths'       => 1,
				'garages'     => 1,
				'floor_size'  => 52,
				'rates_taxes' => 720,
				'levies'      => 1950,
				'reference'   => 'SW-WS-1008',
			),
		),
		// Commercial.
		array(
			'slug'   => 'montague-gardens-distribution-warehouse',
			'title'  => 'Distribution warehouse with yard',
			'body'   => 'A modern A-grade warehouse with dock levellers, a large secure yard for truck turning and offices on the mezzanine. Close to the N7 and R27.',
			'type'   => 'commercial',
			'area'   => 'montague-gardens',
			'agent'  => 'sipho-ndlovu',
			'ess'    => array( 'solar-inverter', 'fibre' ),
			'status' => array( 'to-let' ),
			'meta'   => array(
				'lease_rate' => 85,
				'floor_size' => 1850,
				'reference'  => 'SW-MG-2001',
				'specs'      => array(
					'gla'         => 1850,
					'eave_height' => 9,
					'power_kva'   => 150,
				),
			),
		),
		array(
			'slug'   => 'epping-industria-factory',
			'title'  => 'Freestanding factory with three-phase power',
			'body'   => 'A freestanding manufacturing facility on its own stand, with heavy-duty floors, overhead cranes and generous staff facilities.',
			'type'   => 'commercial',
			'area'   => 'epping-industria',
			'agent'  => 'sipho-ndlovu',
			'ess'    => array( 'backup-water' ),
			'status' => array( 'for-sale' ),
			'meta'   => array(
				'price'       => 18500000,
				'floor_size'  => 3200,
				'erf_size'    => 5100,
				'rates_taxes' => 21500,
				'reference'   => 'SW-EI-2002',
				'specs'       => array(
					'gla'         => 3200,
					'eave_height' => 8,
					'power_kva'   => 250,
				),
			),
		),
		array(
			'slug'   => 'paarden-eiland-mini-unit',
			'title'  => 'Mini-unit for makers and small brands',
			'body'   => 'A flexible workshop with roller-door access, a small office and a kitchenette, in a secure park five minutes from the city.',
			'type'   => 'commercial',
			'area'   => 'paarden-eiland',
			'agent'  => 'sipho-ndlovu',
			'ess'    => array( 'fibre' ),
			'status' => array( 'to-let', 'new' ),
			'meta'   => array(
				'lease_rate' => 95,
				'floor_size' => 420,
				'reference'  => 'SW-PE-2003',
				'specs'      => array(
					'gla'         => 420,
					'eave_height' => 6,
					'power_kva'   => 60,
				),
			),
		),
		array(
			'slug'   => 'airport-industria-logistics-hub',
			'title'  => 'Logistics hub near Cape Town International',
			'body'   => 'A large-format logistics facility with twelve dock doors, sprinklers and high eaves, minutes from the airport and the N2.',
			'type'   => 'commercial',
			'area'   => 'airport-industria',
			'agent'  => 'sipho-ndlovu',
			'ess'    => array( 'solar-inverter', 'backup-water' ),
			'status' => array( 'for-sale', 'exclusive' ),
			'meta'   => array(
				'price'       => 32000000,
				'floor_size'  => 5600,
				'erf_size'    => 9800,
				'rates_taxes' => 34800,
				'reference'   => 'SW-AI-2004',
				'specs'       => array(
					'gla'         => 5600,
					'eave_height' => 12,
					'power_kva'   => 400,
				),
			),
		),
	);

	foreach ( $listings as $l ) {
		$meta                  = $l['meta'];
		$meta['agent_id']      = $agent_ids[ $l['agent'] ];
		$meta['verified_date'] = $verified;
		if ( isset( $l['show'] ) ) {
			$meta['on_show_date'] = $l['show'];
		}

		$id = seaward_seed_post(
			'sw_property',
			$l['slug'],
			array(
				'post_title'   => $l['title'],
				'post_content' => "<!-- wp:paragraph -->\n<p>{$l['body']}</p>\n<!-- /wp:paragraph -->",
				'meta_input'   => $meta,
			)
		);
		seaward_seed_terms(
			$id,
			array(
				'sw_type'      => array( $l['type'] ),
				'sw_area'      => array( $l['area'] ),
				'sw_essential' => $l['ess'],
				'sw_status'    => $l['status'],
			)
		);
	}

	seaward_seed_photos( wp_list_pluck( $agents, 'name' ) );

	WP_CLI::success(
		sprintf( 'Seeded %d agents, %d neighbourhoods, %d listings.', count( $agents ), count( $neighbourhoods ), count( $listings ) )
	);
}

seaward_seed();
