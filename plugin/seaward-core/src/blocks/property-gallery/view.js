/**
 * seaward/property-gallery front end. Shares the `seaward` store; all gallery
 * state lives in the block context ({ index, count }), so it never collides
 * with the listings or calculator state.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const SWIPE_MIN = 40; // px a touch must travel to count as a swipe.

// A slide's or thumbnail's context inherits { index, count } from the gallery,
// and writing `index` through it updates the gallery's own context.
const gallery = () => getContext();

const go = ( to ) => {
	const g = gallery();
	g.index = ( to + g.count ) % g.count;
};

let touchX = null;

const { state } = store( 'seaward', {
	state: {
		get galleryReady() {
			return true;
		},
		get isCurrentPhoto() {
			return getContext().i === gallery().index;
		},
		get isOtherPhoto() {
			return ! state.isCurrentPhoto;
		},
		get galleryCounter() {
			const g = gallery();
			return state.i18n.galleryCounter
				.replace( '%1$d', g.index + 1 )
				.replace( '%2$d', g.count );
		},
	},
	actions: {
		prevPhoto() {
			go( gallery().index - 1 );
		},
		nextPhoto() {
			go( gallery().index + 1 );
		},
		showPhoto() {
			go( getContext().i );
		},
		galleryKey( event ) {
			const g = gallery();
			const keys = {
				ArrowLeft: g.index - 1,
				ArrowRight: g.index + 1,
				Home: 0,
				End: g.count - 1,
			};
			if ( ! ( event.key in keys ) || g.count < 2 ) {
				return;
			}
			event.preventDefault();
			go( keys[ event.key ] );

			// Keep focus on the thumbnails in step with the photo.
			if ( event.target.matches( '.seaward-gallery__thumb' ) ) {
				const { ref } = getElement();
				ref.querySelectorAll( '.seaward-gallery__thumb' )[
					g.index
				]?.focus();
			}
		},
		gallerySwipeStart( event ) {
			touchX = event.changedTouches[ 0 ].clientX;
		},
		gallerySwipeEnd( event ) {
			if ( null === touchX ) {
				return;
			}
			const dx = event.changedTouches[ 0 ].clientX - touchX;
			touchX = null;
			if ( Math.abs( dx ) >= SWIPE_MIN ) {
				go( gallery().index + ( dx < 0 ? 1 : -1 ) );
			}
		},
	},
} );
