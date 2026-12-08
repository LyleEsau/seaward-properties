/**
 * seaward/viewing-booking front end.
 *
 * Context (see render.php): { route, fields: { property_id, date, time, name,
 * mobile, website }, taken: [ 'Y-m-d H:i' ], busy, done, error, message }.
 * Day buttons carry { day }, time buttons { day, slot }. Sending is shared
 * with the valuation form (../../shared/enquiry.js).
 */
import { store, getContext } from '@wordpress/interactivity';
import '../../shared/enquiry';

const { state } = store( 'seaward', {
	state: {
		get isViewDay() {
			const ctx = getContext();
			return ctx.day === ctx.fields.date;
		},
		get isOtherViewDay() {
			return ! state.isViewDay;
		},
		get isViewTime() {
			const ctx = getContext();
			return state.isViewDay && ctx.slot === ctx.fields.time;
		},
		get isViewTaken() {
			const ctx = getContext();
			return ctx.taken.includes( `${ ctx.day } ${ ctx.slot }` );
		},
	},
	actions: {
		pickViewDay() {
			const ctx = getContext();
			if ( ctx.fields.date !== ctx.day ) {
				ctx.fields.date = ctx.day;
				ctx.fields.time = '';
			}
		},
		pickViewTime() {
			const ctx = getContext();
			ctx.fields.time = ctx.slot;
			ctx.error = '';
		},
	},
} );
