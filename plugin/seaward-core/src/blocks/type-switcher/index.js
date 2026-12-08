/**
 * Editor side of seaward/type-switcher. The hero copy (tag, heading, lede) is
 * ordinary inner blocks; the switch and the models are drawn by render.php,
 * so the editor shows a note in their place.
 */
import { registerBlockType } from '@wordpress/blocks';
import {
	InnerBlocks,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

import metadata from './block.json';
import './style.scss';

const TEMPLATE = [
	[
		'core/paragraph',
		{
			className: 'seaward-tag',
			fontSize: 'x-small',
			placeholder: __( 'Short label', 'seaward' ),
		},
	],
	[ 'core/heading', { level: 1, placeholder: __( 'Headline', 'seaward' ) } ],
	[
		'core/paragraph',
		{
			className: 'seaward-hero__lede',
			fontSize: 'medium',
			placeholder: __( 'One or two lines under the headline', 'seaward' ),
		},
	],
];

function Edit() {
	const blockProps = useBlockProps( { className: 'seaward-switcher' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'seaward-switcher__copy' },
		{ template: TEMPLATE }
	);

	return (
		<div { ...blockProps }>
			<div className="seaward-switcher__text">
				<div { ...innerBlocksProps } />
				<p className="seaward-switcher__editor-note">
					{ __(
						'House / Apartment / Commercial switch and the animated models appear here on the site.',
						'seaward'
					) }
				</p>
			</div>
		</div>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
