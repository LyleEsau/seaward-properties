<?php
/**
 * Server render for seaward/bond-calculator.
 *
 * Inputs (price, deposit, rate, term, income, cash, mode) live in this block's
 * context, so two calculators on a page never clash. The one shared value is
 * state.budget: "Show homes in my budget" sets it and the listings add badges.
 *
 * Every figure is derived state, given twice with the same maths: PHP closures
 * here (so the first paint already shows real numbers) and getters in view.js.
 * Transfer duty comes from Seaward_Transfer_Duty::BANDS, passed to view.js.
 *
 * @package Seaward
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var WP_Block             $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$seaward_min_price    = 1000000;
$seaward_max_price    = 20000000;
$seaward_afford_share = 0.3; // Banks cap repayments at about 30% of gross income.

// On a property page, start from that property's price (sales only).
$seaward_post_id = (int) ( $block->context['postId'] ?? 0 );
$seaward_price   = 'sw_property' === get_post_type( $seaward_post_id ) ? (int) get_post_meta( $seaward_post_id, 'price', true ) : 0;
$seaward_max     = max( $seaward_max_price, $seaward_price );

// A property to let, or with its price on request, has no bond to work out.
if ( 'sw_property' === get_post_type( $seaward_post_id ) && $seaward_price <= 0 ) {
	return;
}

$seaward_context = array(
	'mode'    => 'pay',
	'price'   => $seaward_price > 0 ? $seaward_price : 6200000,
	'deposit' => 10,
	'rate'    => 10.5,
	'years'   => 20,
	'income'  => 160000,
	'cash'    => 700000,
);

$seaward_rands = static fn( float $amount ): string => 'R' . number_format( round( $amount ), 0, '', ' ' );

/**
 * All figures for one set of inputs. Mirrors figures() in view.js.
 *
 * @param array<string, mixed> $c Calculator context.
 * @return array<string, mixed>
 */
$seaward_figures = static function ( array $c ) use ( $seaward_rands, $seaward_afford_share ): array {
	$r = (float) $c['rate'] / 1200;
	$n = (int) $c['years'] * 12;

	$deposit  = $c['price'] * $c['deposit'] / 100;
	$loan     = $c['price'] - $deposit;
	$monthly  = $loan > 0 ? $loan * $r / ( 1 - ( 1 + $r ) ** -$n ) : 0;
	$total    = $monthly * $n;
	$interest = max( $total - $loan, 0 );
	$duty     = Seaward_Transfer_Duty::on( (float) $c['price'] );
	$share    = $total > 0 ? (int) round( $loan / $total * 100 ) : 100;

	$pay       = $c['income'] * $seaward_afford_share;
	$max_loan  = $pay * ( 1 - ( 1 + $r ) ** -$n ) / $r;
	$max_price = (int) ( round( ( $max_loan + $c['cash'] ) / 10000 ) * 10000 );

	return array(
		'isPay'         => 'pay' === $c['mode'],
		'isAfford'      => 'afford' === $c['mode'],
		'priceText'     => $seaward_rands( $c['price'] ),
		'depositText'   => $c['deposit'] . '% · ' . $seaward_rands( $deposit ),
		'rateText'      => number_format( (float) $c['rate'], 2 ) . '%',
		'monthlyText'   => $seaward_rands( $monthly ),
		'loanText'      => $seaward_rands( $loan ),
		'interestText'  => $seaward_rands( $interest ),
		'totalText'     => $seaward_rands( $total ),
		'depositAmount' => $seaward_rands( $deposit ),
		'dutyText'      => $seaward_rands( $duty ),
		'upfrontText'   => $seaward_rands( $deposit + $duty ),
		'principalW'    => $share . '%',
		'interestW'     => ( 100 - $share ) . '%',
		'incomeText'    => $seaward_rands( $c['income'] ),
		'cashText'      => $seaward_rands( $c['cash'] ),
		'payText'       => $seaward_rands( $pay ),
		'maxLoanText'   => $seaward_rands( $max_loan ),
		'maxPriceText'  => $seaward_rands( $max_price ),
		'maxDutyText'   => $seaward_rands( Seaward_Transfer_Duty::on( $max_price ) ),
		'budgetUrl'     => add_query_arg( 'max_price', $max_price, (string) get_post_type_archive_link( 'sw_property' ) ),
	);
};

$seaward_derived = array();
foreach ( array_keys( $seaward_figures( $seaward_context ) ) as $seaward_key ) {
	$seaward_derived[ $seaward_key ] = static fn() => $seaward_figures( wp_interactivity_get_context() )[ $seaward_key ];
}

wp_interactivity_state(
	'seaward',
	array_merge(
		$seaward_derived,
		array(
			'dutyBands'     => Seaward_Transfer_Duty::BANDS,
			'propertiesUrl' => (string) get_post_type_archive_link( 'sw_property' ),
			'affordRate'    => $seaward_afford_share,
			// Buttons: context { m } for the mode switch, { term } for the loan term.
			'isMode'        => static function (): bool {
				$c = wp_interactivity_get_context();
				return $c['mode'] === $c['m'];
			},
			'isTerm'        => static function (): bool {
				$c = wp_interactivity_get_context();
				return $c['years'] === $c['term'];
			},
		)
	)
);

// A labelled range slider bound to one context field.
$seaward_range = static function ( string $field, string $label, string $text_key, int $min, int $max, float $step ) use ( $seaward_context ): void {
	$id = wp_unique_id( 'seaward-calc-' );
	?>
	<div class="seaward-calc__field">
		<label class="seaward-calc__label" for="<?php echo esc_attr( $id ); ?>">
			<span><?php echo esc_html( $label ); ?></span>
			<span class="seaward-calc__value" data-wp-text="state.<?php echo esc_attr( $text_key ); ?>"></span>
		</label>
		<input
			id="<?php echo esc_attr( $id ); ?>"
			class="seaward-calc__range"
			type="range"
			name="<?php echo esc_attr( $field ); ?>"
			min="<?php echo esc_attr( (string) $min ); ?>"
			max="<?php echo esc_attr( (string) $max ); ?>"
			step="<?php echo esc_attr( (string) $step ); ?>"
			value="<?php echo esc_attr( (string) $seaward_context[ $field ] ); ?>"
			data-wp-bind--value="context.<?php echo esc_attr( $field ); ?>"
			data-wp-bind--aria-valuetext="state.<?php echo esc_attr( $text_key ); ?>"
			data-wp-on--input="actions.setCalcField"
		>
	</div>
	<?php
};

$seaward_row = static function ( string $label, string $key, string $modifier = '' ): void {
	printf(
		'<div class="seaward-calc__row %1$s"><span>%2$s</span><span data-wp-text="state.%3$s"></span></div>',
		esc_attr( $modifier ),
		esc_html( $label ),
		esc_attr( $key )
	);
};
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-calc-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> id="calculator">
	<?php if ( $attributes['showHeading'] ) : ?>
	<div class="seaward-calc-block__head">
		<h2><?php esc_html_e( 'What will it cost?', 'seaward' ); ?></h2>
		<p><?php esc_html_e( 'Work out your repayments, or find out what you can afford.', 'seaward' ); ?></p>
	</div>
	<?php endif; ?>
<section
	class="seaward-calc is-style-glass"
	aria-label="<?php esc_attr_e( 'Bond calculator', 'seaward' ); ?>"
	data-wp-interactive="seaward"
	<?php echo wp_interactivity_data_wp_context( $seaward_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
>
	<div class="seaward-calc__inputs">
		<div class="seaward-calc__modes" role="group" aria-label="<?php esc_attr_e( 'Calculator mode', 'seaward' ); ?>">
			<?php
			foreach ( array(
				'pay'    => __( 'Repayments', 'seaward' ),
				'afford' => __( 'What can I afford?', 'seaward' ),
			) as $seaward_m => $seaward_label ) :
				?>
			<button type="button" class="seaward-calc__mode" <?php echo wp_interactivity_data_wp_context( array( 'm' => $seaward_m ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--click="actions.pickCalcMode" data-wp-bind--aria-pressed="state.isMode"><?php echo esc_html( $seaward_label ); ?></button>
			<?php endforeach; ?>
		</div>

		<div class="seaward-calc__group" data-wp-bind--hidden="!state.isPay">
			<?php
			$seaward_range( 'price', __( 'Purchase price', 'seaward' ), 'priceText', $seaward_min_price, $seaward_max, 50000 );
			$seaward_range( 'deposit', __( 'Deposit', 'seaward' ), 'depositText', 0, 50, 1 );
			?>
		</div>

		<div class="seaward-calc__group" data-wp-bind--hidden="!state.isAfford">
			<?php
			$seaward_range( 'income', __( 'Gross monthly income', 'seaward' ), 'incomeText', 15000, 300000, 1000 );
			$seaward_range( 'cash', __( 'Cash for deposit', 'seaward' ), 'cashText', 0, 3000000, 25000 );
			?>
		</div>

		<?php $seaward_range( 'rate', __( 'Interest rate', 'seaward' ), 'rateText', 7, 15, 0.25 ); ?>

		<?php $seaward_term_id = wp_unique_id( 'seaward-term-' ); ?>
		<div class="seaward-calc__field" role="group" aria-labelledby="<?php echo esc_attr( $seaward_term_id ); ?>">
			<span class="seaward-calc__label" id="<?php echo esc_attr( $seaward_term_id ); ?>"><?php esc_html_e( 'Loan term', 'seaward' ); ?></span>
			<div class="seaward-calc__terms">
				<?php foreach ( array( 20, 25, 30 ) as $seaward_years ) : ?>
				<button type="button" class="seaward-calc__term" <?php echo wp_interactivity_data_wp_context( array( 'term' => $seaward_years ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--click="actions.pickTerm" data-wp-bind--aria-pressed="state.isTerm">
					<?php
					/* translators: %d: loan term in years. */
					echo esc_html( sprintf( __( '%d years', 'seaward' ), $seaward_years ) );
					?>
				</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div class="seaward-calc__result">
		<div class="seaward-calc__group" data-wp-bind--hidden="!state.isPay">
			<p class="seaward-calc__kicker"><?php esc_html_e( 'Estimated monthly repayment', 'seaward' ); ?></p>
			<p class="seaward-calc__big" aria-live="polite" data-wp-text="state.monthlyText"></p>
			<div>
				<div class="seaward-calc__bar" aria-hidden="true">
					<span class="is-principal" data-wp-style--width="state.principalW"></span>
					<span class="is-interest" data-wp-style--width="state.interestW"></span>
				</div>
				<p class="seaward-calc__legend">
					<span><?php esc_html_e( 'Loan', 'seaward' ); ?> <span data-wp-text="state.loanText"></span></span>
					<span><?php esc_html_e( 'Interest', 'seaward' ); ?> <span data-wp-text="state.interestText"></span></span>
					<span><?php esc_html_e( 'Total repaid', 'seaward' ); ?> <span data-wp-text="state.totalText"></span></span>
				</p>
			</div>
			<div class="seaward-calc__rows">
				<?php
				$seaward_row( __( 'Deposit', 'seaward' ), 'depositAmount' );
				$seaward_row( __( 'Transfer duty (SARS)', 'seaward' ), 'dutyText' );
				$seaward_row( __( 'Cash needed upfront', 'seaward' ), 'upfrontText', 'is-total' );
				?>
			</div>
			<p class="seaward-calc__note"><?php esc_html_e( 'Estimate only. Transfer duty uses the SARS table in force since 1 April 2025. Excludes attorney, bond registration and bank fees.', 'seaward' ); ?></p>
		</div>

		<div class="seaward-calc__group" data-wp-bind--hidden="!state.isAfford">
			<p class="seaward-calc__kicker"><?php esc_html_e( 'You could afford a home up to', 'seaward' ); ?></p>
			<p class="seaward-calc__big" aria-live="polite" data-wp-text="state.maxPriceText"></p>
			<div class="seaward-calc__rows">
				<?php
				$seaward_row( __( 'Max monthly repayment (30% of income)', 'seaward' ), 'payText' );
				$seaward_row( __( 'Max bond', 'seaward' ), 'maxLoanText' );
				$seaward_row( __( 'Your deposit', 'seaward' ), 'cashText' );
				$seaward_row( __( 'Transfer duty at that price', 'seaward' ), 'maxDutyText' );
				?>
			</div>
			<a class="seaward-calc__cta" href="<?php echo esc_url( $seaward_figures( $seaward_context )['budgetUrl'] ); ?>" data-wp-bind--href="state.budgetUrl" data-wp-on--click="actions.applyBudget"><?php esc_html_e( 'Show homes in my budget', 'seaward' ); ?></a>
			<p class="seaward-calc__note"><?php esc_html_e( 'Banks usually cap bond repayments at about 30% of gross income. Approval also depends on your credit record and expenses. Keep the transfer duty and fees in mind on top of your deposit.', 'seaward' ); ?></p>
		</div>
	</div>
</section>
</div>
