/**
 * Shared by the viewing booking and valuation forms (both in the `seaward`
 * store). Each form's context:
 *   { route, fields: { …values sent to the REST route }, busy, done, error, message }
 *
 * Sending: POST JSON to /wp-json/seaward/v1/{route} with the X-WP-Nonce header
 * the server printed into state.enquiry. The server re-checks everything; the
 * checks here are only there to help people fill the form in.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const { state } = store( 'seaward', {
	actions: {
		// Inputs: <input name="…" data-wp-on--input="actions.enquiryField">.
		enquiryField( event ) {
			const { name, value } = event.target;
			getContext().fields[ name ] = value;
		},

		*sendEnquiry( event ) {
			event.preventDefault();
			const ctx = getContext();
			if ( ctx.busy ) {
				return;
			}
			if ( 'time' in ctx.fields && ! ctx.fields.time ) {
				ctx.error = state.enquiry.i18n.pickTime;
				return;
			}

			ctx.busy = true;
			ctx.error = '';
			try {
				const response = yield fetch( state.enquiry.root + ctx.route, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': state.enquiry.nonce,
					},
					body: JSON.stringify( ctx.fields ),
				} );
				const data = yield response.json().catch( () => ( {} ) );

				if ( response.ok ) {
					ctx.done = true;
					ctx.message = data.message;
				} else {
					// Field errors arrive as data.data.params { field: message }.
					const params = data.data?.params;
					ctx.error =
						( params && Object.values( params )[ 0 ] ) ||
						data.message ||
						state.enquiry.i18n.failed;
					if ( 409 === response.status && ctx.taken ) {
						// That slot just went: grey it out and ask again.
						ctx.taken.push(
							`${ ctx.fields.date } ${ ctx.fields.time }`
						);
						ctx.fields.time = '';
					}
				}
			} catch {
				ctx.error = state.enquiry.i18n.offline;
			} finally {
				ctx.busy = false;
			}
		},
	},
	callbacks: {
		// The form disappears on success, so move focus to the confirmation
		// (it has tabindex="-1"); screen readers then read it out.
		focusWhenDone() {
			if ( getContext().done ) {
				getElement().ref.focus();
			}
		},
	},
} );
