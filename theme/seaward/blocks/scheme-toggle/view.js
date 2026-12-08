/**
 * Day/Dusk switch. The scheme itself is set before paint by an inline script in <head>
 * (see seaward_scheme_boot_script); this only handles clicks and keeps the buttons in sync.
 * "Dusk theme" + aria-pressed is the toggle's accessible name and state.
 */
( function () {
	const root = document.documentElement;
	const buttons = () => document.querySelectorAll( '.seaward-scheme-toggle' );

	const sync = () => {
		const dusk = root.getAttribute( 'data-scheme' ) === 'dusk';
		buttons().forEach( ( button ) => button.setAttribute( 'aria-pressed', dusk ? 'true' : 'false' ) );
	};

	document.addEventListener( 'click', ( event ) => {
		if ( ! event.target.closest( '.seaward-scheme-toggle' ) ) {
			return;
		}
		const next = root.getAttribute( 'data-scheme' ) === 'dusk' ? 'day' : 'dusk';
		root.setAttribute( 'data-scheme', next );
		try {
			localStorage.setItem( 'seaward-scheme', next );
		} catch ( e ) {
			// Private mode or storage disabled: the switch still works for this page.
		}
		sync();
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', sync );
	} else {
		sync();
	}
} )();
