/**
 * seaward/neighbourhood-map front end, in the shared `seaward` store.
 *
 * context.area is the chosen neighbourhood. The area buttons and the Leaflet
 * pins both set it; the server-rendered panel and "A day in…" row follow.
 * "View homes in …" writes state.areas, so the listings filter to that area.
 *
 * Leaflet is bundled into this module, so it loads only on pages with the map.
 * Tiles: OpenStreetMap; style.scss tones them for Day and darkens them for Dusk.
 */
import {
	store,
	getContext,
	getElement,
	withScope,
} from '@wordpress/interactivity';
import L from 'leaflet';

const maps = new WeakMap(); // Canvas element -> { map, markers }.

const reduceMotion = () =>
	window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

// A pin: dot plus a name label, like the design. Text set safely as textContent.
const pinIcon = ( name ) => {
	const html = document.createElement( 'span' );
	html.className = 'seaward-pin__inner';
	const dot = document.createElement( 'span' );
	dot.className = 'seaward-pin__dot';
	const label = document.createElement( 'span' );
	label.className = 'seaward-pin__label';
	label.textContent = name;
	html.append( dot, label );
	return L.divIcon( {
		className: 'seaward-pin',
		html,
		iconSize: null,
		iconAnchor: [ 9, 9 ],
	} );
};

// Mark the chosen pin; optionally pan to it.
const highlight = ( entry, area, pan ) => {
	Object.entries( entry.markers ).forEach( ( [ slug, marker ] ) => {
		const on = slug === area;
		marker.setZIndexOffset( on ? 1000 : 0 );
		const el = marker.getElement();
		if ( el ) {
			el.classList.toggle( 'is-active', on );
			el.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
		}
		if ( on && pan ) {
			entry.map.panTo( marker.getLatLng(), {
				animate: ! reduceMotion(),
			} );
		}
	} );
};

const { state } = store( 'seaward', {
	state: {
		get isArea() {
			const ctx = getContext();
			return ctx.slug === ctx.area;
		},
		get isOtherArea() {
			return ! state.isArea;
		},
	},
	actions: {
		pickArea() {
			const ctx = getContext();
			ctx.area = ctx.slug;
		},

		// With listings on this page, filter them to this area and scroll
		// there; otherwise the link opens the area's own page.
		viewArea( event ) {
			const listings = document.getElementById( 'listings' );
			if ( ! listings || ! Array.isArray( state.areas ) ) {
				return;
			}
			event.preventDefault();
			state.areas = [ getContext().slug ];
			listings.scrollIntoView( {
				behavior: reduceMotion() ? 'auto' : 'smooth',
			} );
		},
	},
	callbacks: {
		initMap() {
			const { ref } = getElement();
			const ctx = getContext();

			const map = L.map( ref, {
				scrollWheelZoom: false, // Don't hijack page scrolling.
				zoomSnap: 0.5,
			} );
			L.tileLayer( state.mapTiles.url, {
				attribution: state.mapTiles.attribution,
				maxZoom: 18,
			} ).addTo( map );

			const markers = {};
			state.mapPins.forEach( ( pin ) => {
				const marker = L.marker( [ pin.lat, pin.lng ], {
					icon: pinIcon( pin.name ),
					title: pin.name,
					alt: pin.name,
					keyboard: true,
				} ).addTo( map );
				marker.on(
					'click',
					withScope( () => {
						ctx.area = pin.slug;
					} )
				);
				markers[ pin.slug ] = marker;
			} );

			map.fitBounds(
				L.latLngBounds(
					state.mapPins.map( ( p ) => [ p.lat, p.lng ] )
				),
				{ padding: [ 70, 70 ] }
			);

			const entry = { map, markers };
			maps.set( ref, entry );
			highlight( entry, ctx.area, false );

			return () => {
				map.remove();
				maps.delete( ref );
			};
		},
		syncMap() {
			const { area } = getContext();
			const entry = maps.get( getElement().ref );
			if ( entry ) {
				highlight( entry, area, true );
			}
		},
	},
} );
