/**
 * seaward/listings on the front end.
 *
 * Shared store "seaward": state.type, state.areas, state.essentials and state.budget
 * are the filters. This block reads and writes them; the type switcher (hero) and
 * bond calculator ("Show homes in my budget") write them too, and the cards react.
 *
 * Filtering rules (keep in step with Seaward_Listings_Query on the server):
 * - type: one slug, or '' for all.
 * - areas: any of the chosen areas (empty = all).
 * - essentials: every chosen essential must be present.
 * - budget: never hides a listing, it adds a badge (within / stretch / over).
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const STRETCH = 1.15; // Up to 15% over budget counts as "a stretch".

const rands = ( amount ) =>
	'R' +
	Math.round( amount )
		.toString()
		.replace( /\B(?=(\d{3})+(?!\d))/g, ' ' );

const listing = () => state.listings[ getContext().id ];

const matches = ( item ) =>
	( ! state.type || item.type === state.type ) &&
	( ! state.areas.length ||
		item.areas.some( ( area ) => state.areas.includes( area ) ) ) &&
	state.essentials.every( ( essential ) =>
		item.essentials.includes( essential )
	);

const { state } = store( 'seaward', {
	state: {
		get shownCount() {
			return Object.values( state.listings ).filter( matches ).length;
		},
		get noResults() {
			return state.shownCount === 0;
		},
		get countText() {
			const template =
				state.shownCount === 1
					? state.i18n.countOne
					: state.i18n.countOther;
			return template.replace( '%d', state.shownCount );
		},
		get isHidden() {
			return ! matches( listing() );
		},

		// Filter chips: context { group: 'type' | 'areas' | 'essentials', value }.
		get isPressed() {
			const { group, value } = getContext();
			if ( group === 'type' ) {
				return state.type === value;
			}
			return value === ''
				? state[ group ].length === 0
				: state[ group ].includes( value );
		},
		// Badge on a menu button: how many of its options are on (context { group }).
		get menuCount() {
			return state[ getContext().group ].length;
		},

		// Budget badges (sales only; to-let listings have no price).
		get hasBudget() {
			return state.budget > 0 && listing().price > 0;
		},
		get isWithin() {
			return listing().price <= state.budget;
		},
		get isStretch() {
			return (
				! state.isWithin && listing().price <= state.budget * STRETCH
			);
		},
		get budgetLabel() {
			if ( ! state.hasBudget ) {
				return '';
			}
			if ( state.isWithin ) {
				return state.i18n.within;
			}
			return state.isStretch ? state.i18n.stretch : state.i18n.over;
		},
		get budgetText() {
			return state.budget
				? state.i18n.budgetUpTo.replace( '%s', rands( state.budget ) )
				: '';
		},
	},
	actions: {
		toggleFilter() {
			const { group, value } = getContext();
			if ( group === 'type' ) {
				state.type = value;
				return;
			}
			if ( value === '' ) {
				state[ group ] = [];
				return;
			}
			state[ group ] = state[ group ].includes( value )
				? state[ group ].filter( ( item ) => item !== value )
				: [ ...state[ group ], value ];
		},
		clearBudget() {
			state.budget = 0;
		},

		// Area / Must have menus are <details>: native open/close and keyboard.
		// These close them on an outside click, Escape and "Done".
		closeMenus( event ) {
			getElement()
				.ref.querySelectorAll( '.seaward-menu[open]' )
				.forEach( ( menu ) => {
					if ( ! menu.contains( event.target ) ) {
						menu.open = false;
					}
				} );
		},
		closeMenu() {
			const menu = getElement().ref.closest( '.seaward-menu' );
			menu.open = false;
			menu.querySelector( 'summary' ).focus();
		},
		menuKey( event ) {
			const menu = getElement().ref;
			if ( event.key === 'Escape' && menu.open ) {
				event.preventDefault();
				menu.open = false;
				menu.querySelector( 'summary' ).focus();
			}
		},
	},
} );
