<?php
/**
 * SARS transfer duty: the one copy of the table.
 *
 * The bond calculator's view.js receives BANDS through the Interactivity
 * store, so PHP and JavaScript never disagree. Update BANDS when SARS changes
 * the table (usually announced in the February budget, in force from 1 March
 * or 1 April).
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

/**
 * Transfer duty on a residential purchase by a natural person.
 */
final class Seaward_Transfer_Duty {

	/**
	 * Duty bands, lowest first: [ from (rand), base duty on `from`, rate above `from` ].
	 *
	 * Source: SARS, "Transfer Duty", table for properties acquired on or after
	 * 1 April 2025 (unchanged for 2026/27). https://www.sars.gov.za/types-of-tax/transfer-duty/
	 *
	 * @var array<int, array{0: int, 1: int, 2: float}>
	 */
	public const BANDS = array(
		array( 0, 0, 0.0 ),
		array( 1210000, 0, 0.03 ),
		array( 1663800, 13614, 0.06 ),
		array( 2329300, 53544, 0.08 ),
		array( 2994800, 106784, 0.11 ),
		array( 13310000, 1241456, 0.13 ),
	);

	/**
	 * Duty payable on a purchase price, in whole rands.
	 *
	 * @param float $price Purchase price in rands.
	 */
	public static function on( float $price ): int {
		$duty = 0.0;
		foreach ( self::BANDS as list( $from, $base, $rate ) ) {
			if ( $price > $from ) {
				$duty = $base + ( $price - $from ) * $rate;
			}
		}
		return (int) round( $duty );
	}
}
