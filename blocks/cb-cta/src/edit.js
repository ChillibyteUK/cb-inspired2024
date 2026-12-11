import { __ } from '@wordpress/i18n';
import { useBlockProps, RichText, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, TextareaControl, RadioControl, ToggleControl, Button } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, level, content, linkText, linkUrl, linkTarget, bgImageId, bgImageUrl, parallax } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB CTA" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<div className="cb-inspired2024-editor-field-pair cb-inspired2024-editor-field-pair--radios cb-inspired2024-editor-field-pair--single">
				<RadioControl
					label={ __( 'Level', 'cb-inspired2024' ) }
					selected={ level }
					options={ [
						{ label: 'h2', value: 'h2' },
						{ label: 'h3', value: 'h3' },
					] }
					onChange={ ( value ) => setAttributes( { level: value } ) }
				/>
			</div>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Content', 'cb-inspired2024' ) }</label>
				<RichText
					tagName="div"
					className="cb-inspired2024-editor-field__control"
					aria-label={ __( 'Content', 'cb-inspired2024' ) }
					placeholder={ __( 'Content', 'cb-inspired2024' ) }
					value={ content }
					onChange={ ( value ) => setAttributes( { content: value } ) }
				/>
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
			<div className="cb-inspired2024-editor-field-pair">
				<div className="cb-inspired2024-editor-field">
					<label className="cb-inspired2024-editor-field__label">{ __( 'Background image (optional)', 'cb-inspired2024' ) }</label>
					<MediaUploadCheck>
						<MediaUpload
							onSelect={ ( media ) => setAttributes( { bgImageId: media.id, bgImageUrl: media.url } ) }
							allowedTypes={ [ 'image' ] }
							value={ bgImageId }
							render={ ( { open } ) => (
								<div className="cb-inspired2024-editor-field__control">
									{ bgImageUrl && (
										<img src={ bgImageUrl } alt="" style={ { display: 'block', maxWidth: '160px', height: 'auto', marginBottom: '8px' } } />
									) }
									<Button variant="secondary" onClick={ open }>
										{ bgImageUrl ? __( 'Replace Image', 'cb-inspired2024' ) : __( 'Select Image', 'cb-inspired2024' ) }
									</Button>
									{ bgImageUrl && (
										<Button variant="link" isDestructive onClick={ () => setAttributes( { bgImageId: 0, bgImageUrl: '', parallax: false } ) } style={ { marginLeft: '12px' } }>
											{ __( 'Remove', 'cb-inspired2024' ) }
										</Button>
									) }
								</div>
							) }
						/>
					</MediaUploadCheck>
				</div>
				<div className="cb-inspired2024-editor-field">
					<label className="cb-inspired2024-editor-field__label">{ __( 'Parallax', 'cb-inspired2024' ) }</label>
					<div className="cb-inspired2024-editor-field__control">
						<ToggleControl
							label={ __( 'Parallax effect', 'cb-inspired2024' ) }
							help={ __( 'The image stays fixed as the page scrolls past (large screens; off for reduced motion).', 'cb-inspired2024' ) }
							checked={ !! parallax }
							disabled={ ! bgImageUrl }
							onChange={ ( value ) => setAttributes( { parallax: value } ) }
						/>
					</div>
				</div>
			</div>
			<ToggleControl
				label={ __( 'Open Link in a new tab', 'cb-inspired2024' ) }
				checked={ linkTarget }
				onChange={ ( value ) => setAttributes( { linkTarget: value } ) }
			/>
		</EditorBlockShell>
	);
}
