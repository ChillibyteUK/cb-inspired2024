import { __ } from '@wordpress/i18n';
import { useBlockProps, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, TextareaControl, Button } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { backgroundImageId, backgroundImageUrl, backgroundImageAlt, strap, title, intro, formTitle, formIntro, gravityFormId } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB LP Hero" textDomain="cb-inspired2024">
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Background Image', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) =>
							setAttributes( {
								backgroundImageId: media.id,
								backgroundImageUrl: media.url,
								backgroundImageAlt: media.alt || '',
							} )
						}
						allowedTypes={ [ 'image' ] }
						value={ backgroundImageId }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								{ backgroundImageUrl && (
									<img
										src={ backgroundImageUrl }
										alt={ backgroundImageAlt }
										style={ { maxWidth: '200px', display: 'block', marginBottom: '8px' } }
									/>
								) }
								<Button variant="secondary" onClick={ open }>
									{ backgroundImageUrl ? __( 'Replace Image', 'cb-inspired2024' ) : __( 'Select Image', 'cb-inspired2024' ) }
								</Button>
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
			<TextControl
				label={ __( 'Strap', 'cb-inspired2024' ) }
				value={ strap }
				onChange={ ( value ) => setAttributes( { strap: value } ) }
			/>
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextareaControl
				label={ __( 'Intro', 'cb-inspired2024' ) }
				value={ intro }
				onChange={ ( value ) => setAttributes( { intro: value } ) }
			/>
			<TextControl
				label={ __( 'Form Title', 'cb-inspired2024' ) }
				placeholder="Speak to a designer"
				value={ formTitle }
				onChange={ ( value ) => setAttributes( { formTitle: value } ) }
			/>
			<TextareaControl
				label={ __( 'Form Intro', 'cb-inspired2024' ) }
				placeholder="Or send your project details below and we will be in touch."
				value={ formIntro }
				onChange={ ( value ) => setAttributes( { formIntro: value } ) }
			/>
			<TextControl
				label={ __( 'Gravity Form ID', 'cb-inspired2024' ) }
				value={ gravityFormId }
				onChange={ ( value ) => setAttributes( { gravityFormId: value } ) }
			/>
		</EditorBlockShell>
	);
}
