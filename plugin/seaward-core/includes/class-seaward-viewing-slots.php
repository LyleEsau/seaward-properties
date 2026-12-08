<?php
/**
 * Viewing slots: which days and times a property can be viewed.
 *
 * One source of truth for the booking block (what to offer) and the REST route
 * (what to accept), so a visitor can never book a slot the page did not offer.
 *
 * Rules: the next DAYS open days from tomorrow (no Sundays), fixed times
 * (Saturdays mornings only), Cape Town time, and minus slots already booked
 * for that property.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Days, times and availability for viewings.
 */
final class Seaward_Viewing_Slots {

	/** How many open days to offer. */
	const DAYS = 6;

	/** Weekday viewing times. */
	const TIMES = array( '10:00', '11:30', '14:00', '15:30' );

	/** Saturday viewing times. */
	const SATURDAY_TIMES = array( '10:00', '11:30' );

	/** The agency's time zone, whatever the site's setting. */
	const TIMEZONE = 'Africa/Johannesburg';

	/**
	 * Open days with their times, each marked free or taken.
	 *
	 * @param int $property_id Property post ID.
	 * @return array<int, array{date: string, times: array<int, array{time: string, taken: bool}>}>
	 */
	public static function for_property( int $property_id ): array {
		$taken = self::taken( $property_id );
		$days  = array();
		$day   = new DateTimeImmutable( 'tomorrow', new DateTimeZone( self::TIMEZONE ) );

		$found = 0;
		while ( $found < self::DAYS ) {
			$weekday = (int) $day->format( 'N' ); // 1 = Monday … 7 = Sunday.
			if ( 7 !== $weekday ) {
				++$found;
				$date   = $day->format( 'Y-m-d' );
				$days[] = array(
					'date'  => $date,
					'times' => array_map(
						static fn( string $time ): array => array(
							'time'  => $time,
							'taken' => in_array( "$date $time", $taken, true ),
						),
						6 === $weekday ? self::SATURDAY_TIMES : self::TIMES
					),
				);
			}
			$day = $day->modify( '+1 day' );
		}
		return $days;
	}

	/**
	 * Is this date and time an offered, free slot for the property right now?
	 *
	 * @param int    $property_id Property post ID.
	 * @param string $date        Y-m-d.
	 * @param string $time        H:i.
	 */
	public static function is_open( int $property_id, string $date, string $time ): bool {
		foreach ( self::for_property( $property_id ) as $day ) {
			if ( $day['date'] !== $date ) {
				continue;
			}
			foreach ( $day['times'] as $slot ) {
				if ( $slot['time'] === $time ) {
					return ! $slot['taken'];
				}
			}
		}
		return false;
	}

	/**
	 * Slots already booked for the property, as "Y-m-d H:i" strings.
	 *
	 * @param int $property_id Property post ID.
	 * @return string[]
	 */
	private static function taken( int $property_id ): array {
		$ids = get_posts(
			array(
				'post_type'   => 'sw_viewing',
				'post_status' => 'private',
				'numberposts' => 100,
				'fields'      => 'ids',
				'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Few bookings per property.
					array(
						'key'   => 'property_id',
						'value' => $property_id,
						'type'  => 'NUMERIC',
					),
					array(
						'key'     => 'slot',
						'value'   => gmdate( 'Y-m-d' ),
						'compare' => '>=',
					),
				),
			)
		);
		return array_map( static fn( int $id ): string => (string) get_post_meta( $id, 'slot', true ), $ids );
	}
}
