import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, TextareaControl, RadioControl, ToggleControl, Button } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { order, imageId, imageUrl, imageAlt, title, linkText, linkUrl, linkTarget, linkStyle } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Split" textDomain="cb-inspired2024">
			<div className="cb-inspired2024-editor-field-pair cb-inspired2024-editor-field-pair--radios cb-inspired2024-editor-field-pair--single">
				<RadioControl
					label={ __( 'Order', 'cb-inspired2024' ) }
					selected={ order }
					options={ [
						{ label: 'Image/Text', value: 'Image/Text' },
						{ label: 'Text/Image', value: 'Text/Image' },
					] }
					onChange={ ( value ) => setAttributes( { order: value } ) }
				/>
			</div>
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
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Content', 'cb-inspired2024' ) }</label>
				<div className="cb-inspired2024-editor-field__control">
					<InnerBlocks
						allowedBlocks={ [ 'core/paragraph', 'core/list', 'core/heading', 'core/spacer' ] }
						template={ [ [ 'core/paragraph' ] ] }
						templateLock={ false }
					/>
				</div>
			</div>
			<div className="cb-inspired2024-editor-field-pair">
				<TextControl
					label={ __( 'Link Text', 'cb-inspired2024' ) }
					value={ linkText }
					onChange={ ( value ) => setAttributes( { linkText: value } ) }
				/>
				<SiteUrlInput
					label={ __( 'Link URL', 'cb-inspired2024' ) }
					value={ linkUrl || '' }
					onChange={ ( value ) => setAttributes( { linkUrl: value } ) }
				/>
			</div>
			<div className="cb-inspired2024-editor-field-pair cb-inspired2024-editor-field-pair--radios">
				<RadioControl
					label={ __( 'Link style', 'cb-inspired2024' ) }
					selected={ linkStyle || 'button' }
					options={ [
						{ label: 'Button', value: 'button' },
						{ label: 'Text link', value: 'text' },
					] }
					onChange={ ( value ) => setAttributes( { linkStyle: value } ) }
				/>
				<ToggleControl
					label={ __( 'Open Link in a new tab', 'cb-inspired2024' ) }
					checked={ linkTarget }
					onChange={ ( value ) => setAttributes( { linkTarget: value } ) }
				/>
			</div>
		</EditorBlockShell>
	);
}
