/**
 * Editor side of seaward/property-gallery: a server-rendered preview.
 * In a template (no post yet) it shows a placeholder instead.
 */
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { Placeholder } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';
import './style.scss';

function Edit( { context } ) {
	const blockProps = useBlockProps();

	if ( ! context.postId ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon="format-gallery"
					label={ __( 'Property gallery', 'seaward' ) }
					instructions={ __(
						'Shows the property’s photos: the featured image and gallery, or the linked demo photos.',
						'seaward'
					) }
				/>
			</div>
		);
	}

	return (
		<div { ...blockProps }>
			<ServerSideRender
				block={ metadata.name }
				urlQueryArgs={ { post_id: context.postId } }
			/>
		</div>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
