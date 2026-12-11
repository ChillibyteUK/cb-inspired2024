import { __ } from '@wordpress/i18n';
import { useBlockProps, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextareaControl, Button } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { content, imageId, imageUrl, imageAlt } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Contact" textDomain="cb-inspired2024">
			<TextareaControl
				label={ __( 'Content', 'cb-inspired2024' ) }
				value={ content }
				onChange={ ( value ) => setAttributes( { content: value } ) }
			/>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Image', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) =>
							setAttributes( {
								imageId: media.id,
								imageUrl: media.url,
								imageAlt: media.alt || '',
							} )
						}
						allowedTypes={ [ 'image' ] }
						value={ imageId }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								{ imageUrl && (
									<img
										src={ imageUrl }
										alt={ imageAlt }
										style={ { maxWidth: '200px', display: 'block', marginBottom: '8px' } }
									/>
								) }
								<Button variant="secondary" onClick={ open }>
									{ imageUrl ? __( 'Replace Image', 'cb-inspired2024' ) : __( 'Select Image', 'cb-inspired2024' ) }
								</Button>
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
		</EditorBlockShell>
	);
}
