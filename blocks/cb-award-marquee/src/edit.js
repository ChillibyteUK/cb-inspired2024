import { __ } from '@wordpress/i18n';
import { useBlockProps, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { Button } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { awardsIds } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	const media = useSelect(
		( select ) =>
			( awardsIds || [] ).map( ( id ) => select( coreStore ).getMedia( id ) ).filter( Boolean ),
		[ awardsIds ]
	);

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Award Marquee" textDomain="cb-inspired2024">
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Awards', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( items ) => setAttributes( { awardsIds: items.map( ( item ) => item.id ) } ) }
						allowedTypes={ [ 'image' ] }
						gallery
						multiple
						addToGallery={ false }
						value={ awardsIds }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								<div style={ { display: 'flex', flexWrap: 'wrap', gap: '8px', marginBottom: '8px' } }>
									{ media.map( ( item ) => (
										<img
											key={ item.id }
											src={ item.media_details?.sizes?.thumbnail?.source_url || item.source_url }
											alt={ item.alt_text || '' }
											style={ { maxWidth: '80px', maxHeight: '80px', objectFit: 'contain' } }
										/>
									) ) }
								</div>
								<Button variant="secondary" onClick={ open }>
									{ awardsIds && awardsIds.length ? __( 'Edit Gallery', 'cb-inspired2024' ) : __( 'Select Images', 'cb-inspired2024' ) }
								</Button>
								{ awardsIds && awardsIds.length > 0 && (
									<Button variant="tertiary" isDestructive onClick={ () => setAttributes( { awardsIds: [] } ) }>
										{ __( 'Clear', 'cb-inspired2024' ) }
									</Button>
								) }
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
		</EditorBlockShell>
	);
}
