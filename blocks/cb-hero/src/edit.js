import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import GalleryField from './GalleryField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, content, slidesIds } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Hero" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextControl
				label={ __( 'Content (H1)', 'cb-inspired2024' ) }
				value={ content }
				onChange={ ( value ) => setAttributes( { content: value } ) }
			/>
			<GalleryField
				label={ __( 'Slides', 'cb-inspired2024' ) }
				value={ slidesIds }
				onChange={ ( value ) => setAttributes( { slidesIds: value } ) }
			/>
		</EditorBlockShell>
	);
}
