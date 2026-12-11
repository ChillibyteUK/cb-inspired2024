import { __ } from '@wordpress/i18n';
import { useBlockProps, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, Button } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { intro, imagesIds } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Instagram Panel" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Intro', 'cb-inspired2024' ) }
				value={ intro }
				onChange={ ( value ) => setAttributes( { intro: value } ) }
			/>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Images', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) => setAttributes( { imagesIds: media.map( ( item ) => item.id ) } ) }
						allowedTypes={ [ 'image' ] }
						gallery
						multiple
						value={ imagesIds }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								<p>
									{ imagesIds.length
										? imagesIds.length + ' ' + __( 'image(s) selected', 'cb-inspired2024' )
										: __( 'No images selected', 'cb-inspired2024' ) }
								</p>
								<Button variant="secondary" onClick={ open }>
									{ imagesIds.length ? __( 'Edit Gallery', 'cb-inspired2024' ) : __( 'Select Images', 'cb-inspired2024' ) }
								</Button>
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
		</EditorBlockShell>
	);
}
