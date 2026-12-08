<?php
/**
 * Server render for seaward/valuation-form.
 *
 * Posts to /seaward/v1/valuations via the shared enquiry module. The area and
 * type options come from the taxonomies; the REST route checks them again.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;

$seaward_areas = get_terms(
	array(
		'taxonomy'   => 'sw_area',
		'hide_empty' => false,
	)
);
$seaward_areas = is_wp_error( $seaward_areas ) ? array() : $seaward_areas;
$seaward_types = array(
	'house'      => __( 'House', 'seaward' ),
	'apartment'  => __( 'Apartment', 'seaward' ),
	'commercial' => __( 'Commercial', 'seaward' ),
);

Seaward_Enquiries::client_state();

$seaward_context = array(
	'route'   => 'valuations',
	'fields'  => array(
		'name'    => '',
		'mobile'  => '',
		'email'   => '',
		'area'    => '',
		'type'    => '',
		'address' => '',
		'notes'   => '',
		'website' => '',
	),
	'busy'    => false,
	'done'    => false,
	'error'   => '',
	'message' => '',
);

$seaward_uid = wp_unique_id( 'seaward-val-' );

?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'seaward-valuation seaward-form' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
	data-wp-interactive="seaward"
	<?php echo wp_interactivity_data_wp_context( $seaward_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>
>
	<form class="seaward-form__body" data-wp-on--submit="actions.sendEnquiry" data-wp-bind--hidden="context.done" aria-label="<?php esc_attr_e( 'Request a valuation', 'seaward' ); ?>">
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

		<p class="seaward-form__field">
			<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-email"><?php esc_html_e( 'Email (optional)', 'seaward' ); ?></label>
			<input id="<?php echo esc_attr( $seaward_uid ); ?>-email" name="email" type="email" autocomplete="email" maxlength="120" data-wp-on--input="actions.enquiryField">
		</p>

		<div class="seaward-form__row">
			<p class="seaward-form__field">
				<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-area"><?php esc_html_e( 'Area', 'seaward' ); ?></label>
				<select id="<?php echo esc_attr( $seaward_uid ); ?>-area" name="area" required data-wp-on--input="actions.enquiryField">
					<option value=""><?php esc_html_e( 'Choose…', 'seaward' ); ?></option>
					<?php foreach ( $seaward_areas as $seaward_area ) : ?>
					<option value="<?php echo esc_attr( $seaward_area->slug ); ?>"><?php echo esc_html( $seaward_area->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="seaward-form__field">
				<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-type"><?php esc_html_e( 'Property type', 'seaward' ); ?></label>
				<select id="<?php echo esc_attr( $seaward_uid ); ?>-type" name="type" required data-wp-on--input="actions.enquiryField">
					<option value=""><?php esc_html_e( 'Choose…', 'seaward' ); ?></option>
					<?php foreach ( $seaward_types as $seaward_value => $seaward_label ) : ?>
					<option value="<?php echo esc_attr( $seaward_value ); ?>"><?php echo esc_html( $seaward_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
		</div>

		<p class="seaward-form__field">
			<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-address"><?php esc_html_e( 'Street address (optional)', 'seaward' ); ?></label>
			<input id="<?php echo esc_attr( $seaward_uid ); ?>-address" name="address" type="text" autocomplete="street-address" maxlength="160" data-wp-on--input="actions.enquiryField">
		</p>

		<p class="seaward-form__field">
			<label class="seaward-form__label" for="<?php echo esc_attr( $seaward_uid ); ?>-notes"><?php esc_html_e( 'Anything we should know? (optional)', 'seaward' ); ?></label>
			<textarea id="<?php echo esc_attr( $seaward_uid ); ?>-notes" name="notes" rows="3" maxlength="800" data-wp-on--input="actions.enquiryField"></textarea>
		</p>

		<?php // Honeypot: hidden from people and screen readers; bots fill it in. ?>
		<p class="seaward-form__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $seaward_uid ); ?>-website"><?php esc_html_e( 'Leave this empty', 'seaward' ); ?></label>
			<input id="<?php echo esc_attr( $seaward_uid ); ?>-website" name="website" type="text" tabindex="-1" autocomplete="off" data-wp-on--input="actions.enquiryField">
		</p>

		<p class="seaward-form__error" role="alert" data-wp-text="context.error"></p>

		<button type="submit" class="seaward-form__submit" data-wp-bind--aria-disabled="context.busy">
			<span data-wp-bind--hidden="context.busy"><?php esc_html_e( 'Request my valuation', 'seaward' ); ?></span>
			<span hidden data-wp-bind--hidden="!context.busy"><?php esc_html_e( 'Sending…', 'seaward' ); ?></span>
		</button>
	</form>

	<div class="seaward-form__done" tabindex="-1" hidden data-wp-bind--hidden="!context.done" data-wp-watch="callbacks.focusWhenDone">
		<svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg>
		<p data-wp-text="context.message"></p>
	</div>
</div>
