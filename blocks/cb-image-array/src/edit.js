import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, TextareaControl, RadioControl, ToggleControl, Button } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, intro, imagesIds, outro } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Image Array" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextControl
				label={ __( 'Intro', 'cb-inspired2024' ) }
				value={ intro }
				onChange={ ( value ) => setAttributes( { intro: value } ) }
			/>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Images', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) => setAttributes( { imagesIds: media.map( ( m ) => m.id ) } ) }
						allowedTypes={ [ 'image' ] }
						multiple
						gallery
						addToGallery={ false }
						value={ imagesIds }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								<p>{ imagesIds.length } { __( 'image(s) selected', 'cb-inspired2024' ) }</p>
								<Button variant="secondary" onClick={ open }>
									{ imagesIds.length ? __( 'Edit Gallery', 'cb-inspired2024' ) : __( 'Select Images', 'cb-inspired2024' ) }
								</Button>
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
			<TextControl
				label={ __( 'Outro', 'cb-inspired2024' ) }
				value={ outro }
				onChange={ ( value ) => setAttributes( { outro: value } ) }
			/>
		</EditorBlockShell>
	);
}
