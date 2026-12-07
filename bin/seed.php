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
 * Create or update a post matched by slug. Returns the post ID.
 *
 * @param string               $type Post type.
 * @param string               $slug Post slug.
 * @param array<string, mixed> $args Extra wp_insert_post args (title, content, meta_input…).
 */
function seaward_seed_post( string $type, string $slug, array $args ): int {
	$existing = get_posts(
		array(
			'post_type'      => $type,
			'name'           => $slug,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	$id = wp_insert_post(
		array_merge(
			array(
				'ID'          => $existing ? (int) $existing[0] : 0,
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

	WP_CLI::success(
		sprintf( 'Seeded %d agents, %d neighbourhoods, %d listings.', count( $agents ), count( $neighbourhoods ), count( $listings ) )
	);
}

seaward_seed();
