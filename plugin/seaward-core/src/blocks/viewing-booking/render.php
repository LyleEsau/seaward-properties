<?php
/**
 * Server render for seaward/viewing-booking.
 *
 * Offers the slots from Seaward_Viewing_Slots (the REST route accepts only
 * those), then posts name + mobile to /seaward/v1/viewings via the shared
 * enquiry module. Every value printed here is escaped at the point of output.
 *
 * @package Seaward
 *
 * @var WP_Block $block Block instance.
 */

defined( 'ABSPATH' ) || exit;

$seaward_id = (int) ( $block->context['postId'] ?? get_the_ID() );
if ( 'sw_property' !== get_post_type( $seaward_id ) ) {
	return;
}

$seaward_days  = Seaward_Viewing_Slots::for_property( $seaward_id );
$seaward_zone  = new DateTimeZone( Seaward_Viewing_Slots::TIMEZONE );
$seaward_taken = array();
$seaward_first = '';
foreach ( $seaward_days as $seaward_day ) {
	foreach ( $seaward_day['times'] as $seaward_slot ) {
		if ( $seaward_slot['taken'] ) {
			$seaward_taken[] = $seaward_day['date'] . ' ' . $seaward_slot['time'];
		} elseif ( '' === $seaward_first ) {
			$seaward_first = $seaward_day['date'];
		}
	}
}
$seaward_first = $seaward_first ? $seaward_first : $seaward_days[0]['date'];

Seaward_Enquiries::client_state();

// Derived state for the first paint; view.js has getters with the same names.
$seaward_is_day = static function (): bool {
	$ctx = wp_interactivity_get_context();
	return ( $ctx['day'] ?? '' ) === ( $ctx['fields']['date'] ?? null );
};
wp_interactivity_state(
	'seaward',
	array(
		'isViewDay'      => $seaward_is_day,
		'isOtherViewDay' => static fn(): bool => ! $seaward_is_day(),
		'isViewTime'     => static fn(): bool => $seaward_is_day() && ( wp_interactivity_get_context()['slot'] ?? '' ) === ( wp_interactivity_get_context()['fields']['time'] ?? null ),
		'isViewTaken'    => static function (): bool {
			$ctx = wp_interactivity_get_context();
			return in_array( ( $ctx['day'] ?? '' ) . ' ' . ( $ctx['slot'] ?? '' ), $ctx['taken'] ?? array(), true );
		},
	)
);

$seaward_context = array(
	'route'   => 'viewings',
	'fields'  => array(
		'property_id' => $seaward_id,
		'date'        => $seaward_first,
		'time'        => '',
		'name'        => '',
		'mobile'      => '',
		'website'     => '',
	),
	'taken'   => $seaward_taken,
	'busy'    => false,
	'done'    => false,
	'error'   => '',
	'message' => '',
);

$seaward_uid = wp_unique_id( 'seaward-book-' );
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-book seaward-form' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	data-wp-interactive="seaward"
	<?php echo wp_interactivity_data_wp_context( $seaward_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
>
	<form class="seaward-form__body" data-wp-on--submit="actions.sendEnquiry" data-wp-bind--hidden="context.done" aria-labelledby="<?php echo esc_attr( $seaward_uid ); ?>-title">
		<h3 class="seaward-form__title" id="<?php echo esc_attr( $seaward_uid ); ?>-title"><?php esc_html_e( 'Book a viewing', 'seaward' ); ?></h3>

		<fieldset class="seaward-book__days">
			<legend class="seaward-form__label"><?php esc_html_e( 'Day', 'seaward' ); ?></legend>
			<?php
			foreach ( $seaward_days as $seaward_day ) :
				$seaward_ts = ( new DateTimeImmutable( $seaward_day['date'], $seaward_zone ) )->getTimestamp();
				?>
			<button type="button" class="seaward-book__day" <?php echo wp_interactivity_data_wp_context( array( 'day' => $seaward_day['date'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--click="actions.pickViewDay" data-wp-bind--aria-pressed="state.isViewDay" aria-label="<?php echo esc_attr( wp_date( 'l j F', $seaward_ts, $seaward_zone ) ); ?>">
				<span><?php echo esc_html( wp_date( 'D', $seaward_ts, $seaward_zone ) ); ?></span>
				<strong><?php echo esc_html( wp_date( 'j', $seaward_ts, $seaward_zone ) ); ?></strong>
			</button>
			<?php endforeach; ?>
		</fieldset>

		<?php foreach ( $seaward_days as $seaward_day ) : ?>
		<fieldset class="seaward-book__times" <?php echo wp_interactivity_data_wp_context( array( 'day' => $seaward_day['date'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-bind--hidden="state.isOtherViewDay">
			<legend class="seaward-form__label"><?php esc_html_e( 'Time', 'seaward' ); ?></legend>
			<?php foreach ( $seaward_day['times'] as $seaward_slot ) : ?>
			<button type="button" class="seaward-book__time" <?php echo wp_interactivity_data_wp_context( array( 'slot' => $seaward_slot['time'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?> data-wp-on--click="actions.pickViewTime" data-wp-bind--aria-pressed="state.isViewTime" data-wp-bind--disabled="state.isViewTaken"><?php echo esc_html( $seaward_slot['time'] ); ?></button>
			<?php endforeach; ?>
		</fieldset>
		<?php endforeach; ?>

		<div class="seaward-form__row">
			<p class="seaward-form__field">
				<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-name"><?php esc_html_e( 'Your name', 'seaward' ); ?></label>
				<input id="<?php echo esc_attr( $seaward_uid ); ?>-name" name="name" type="text" autocomplete="name" required minlength="2" maxlength="80" data-wp-on--input="actions.enquiryField">
			</p>
			<p class="seaward-form__field">
				<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-mobile"><?php esc_html_e( 'Mobile', 'seaward' ); ?></label>
				<input id="<?php echo esc_attr( $seaward_uid ); ?>-mobile" name="mobile" type="tel" autocomplete="tel" inputmode="tel" required maxlength="20" placeholder="082 000 0000" data-wp-on--input="actions.enquiryField">
			</p>
		</div>

		<?php // Honeypot: hidden from people and screen readers; bots fill it in. ?>
		<p class="seaward-form__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $seaward_uid ); ?>-website"><?php esc_html_e( 'Leave this empty', 'seaward' ); ?></label>
			<input id="<?php echo esc_attr( $seaward_uid ); ?>-website" name="website" type="text" tabindex="-1" autocomplete="off" data-wp-on--input="actions.enquiryField">
		</p>

		<p class="seaward-form__error" role="alert" data-wp-text="context.error"></p>

		<button type="submit" class="seaward-form__submit" data-wp-bind--aria-disabled="context.busy">
			<span data-wp-bind--hidden="context.busy"><?php esc_html_e( 'Request this viewing', 'seaward' ); ?></span>
			<span hidden data-wp-bind--hidden="!context.busy"><?php esc_html_e( 'Sending…', 'seaward' ); ?></span>
		</button>
		<p class="seaward-form__note"><?php esc_html_e( 'We only use your number to arrange this viewing.', 'seaward' ); ?></p>
	</form>

	<div class="seaward-form__done" tabindex="-1" hidden data-wp-bind--hidden="!context.done" data-wp-watch="callbacks.focusWhenDone">
		<svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg>
		<p data-wp-text="context.message"></p>
	</div>
</div>
