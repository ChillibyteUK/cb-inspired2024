import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, Button } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import GalleryField from './GalleryField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { video, videoWebm, posterId, posterUrl, title, logosIds } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Video Hero" textDomain="cb-inspired2024">
			<div className="cb-inspired2024-editor-field-pair">
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Video', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) => setAttributes( { video: media.url } ) }
						allowedTypes={ [ 'video' ] }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								{ video && <p style={ { wordBreak: 'break-all' } }>{ video }</p> }
								<Button variant="secondary" onClick={ open }>
									{ video ? __( 'Replace Video', 'cb-inspired2024' ) : __( 'Select Video', 'cb-inspired2024' ) }
								</Button>
								{ video && (
									<Button variant="link" isDestructive onClick={ () => setAttributes( { video: '' } ) } style={ { marginLeft: '12px' } }>
										{ __( 'Remove', 'cb-inspired2024' ) }
									</Button>
								) }
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Video (WebM, optional)', 'cb-inspired2024' ) }</label>
				<p className="components-base-control__help">{ __( 'Played first by browsers that support it; the MP4 above is the fallback.', 'cb-inspired2024' ) }</p>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) => setAttributes( { videoWebm: media.url } ) }
						allowedTypes={ [ 'video/webm' ] }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								{ videoWebm && <p style={ { wordBreak: 'break-all' } }>{ videoWebm }</p> }
								<Button variant="secondary" onClick={ open }>
									{ videoWebm ? __( 'Replace WebM', 'cb-inspired2024' ) : __( 'Select WebM', 'cb-inspired2024' ) }
								</Button>
								{ videoWebm && (
									<Button variant="link" isDestructive onClick={ () => setAttributes( { videoWebm: '' } ) } style={ { marginLeft: '12px' } }>
										{ __( 'Remove', 'cb-inspired2024' ) }
									</Button>
								) }
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Poster image', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) => setAttributes( { posterId: media.id, posterUrl: media.url } ) }
						allowedTypes={ [ 'image' ] }
						value={ posterId }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								{ posterUrl && (
									<img src={ posterUrl } alt="" style={ { display: 'block', maxWidth: '160px', height: 'auto', marginBottom: '8px' } } />
								) }
								<Button variant="secondary" onClick={ open }>
									{ posterUrl ? __( 'Replace Image', 'cb-inspired2024' ) : __( 'Select Image', 'cb-inspired2024' ) }
								</Button>
								{ posterUrl && (
									<Button variant="link" isDestructive onClick={ () => setAttributes( { posterId: 0, posterUrl: '' } ) } style={ { marginLeft: '12px' } }>
										{ __( 'Remove', 'cb-inspired2024' ) }
									</Button>
								) }
								<p style={ { margin: '8px 0 0', fontSize: '12px', color: '#757575' } }>
									{ __( 'Shown while the video loads, and if it cannot play.', 'cb-inspired2024' ) }
								</p>
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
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
			<GalleryField
				label={ __( 'Logos', 'cb-inspired2024' ) }
				value={ logosIds }
				onChange={ ( value ) => setAttributes( { logosIds: value } ) }
			/>
		</EditorBlockShell>
	);
}
