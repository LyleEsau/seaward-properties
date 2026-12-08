/**
 * Editor placeholder for the server-rendered Day/Dusk switch (no build step needed).
 */
( function ( blocks, element, blockEditor ) {
	const el = element.createElement;
	blocks.registerBlockType( 'seaward/scheme-toggle', {
		edit: function () {
			return el(
				'span',
				blockEditor.useBlockProps( { className: 'seaward-scheme-toggle', 'aria-hidden': 'true' } ),
				'☾'
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );
