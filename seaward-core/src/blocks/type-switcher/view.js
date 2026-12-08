/**
 * seaward/type-switcher front end, in the shared `seaward` store.
 *
 * state.type    the listings filter ('' = all types), shared with the listings.
 * state.heroType the last type picked, so the hero keeps a model on "All".
 */
import { store, getContext } from '@wordpress/interactivity';

const { state } = store( 'seaward', {
	state: {
		get modelType() {
			return state.type || state.heroType;
		},
		get isHeroPressed() {
			return getContext().value === state.modelType;
		},
		get heroCta() {
			return state.heroTypes[ state.modelType ].cta;
		},
		get heroUrl() {
			return state.heroTypes[ state.modelType ].url;
		},
		get modelLabel() {
			return state.heroTypes[ state.modelType ].alt;
		},
	},
	actions: {
		pickType() {
			const { value } = getContext();
			state.heroType = value;
			state.type = value; // The listings below filter to match.
		},
	},
	callbacks: {
		// A type picked in the listings becomes the hero's type too.
		followListingsType() {
			if ( state.type && state.heroTypes[ state.type ] ) {
				state.heroType = state.type;
			}
		},
	},
} );
