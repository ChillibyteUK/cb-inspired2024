import { __ } from '@wordpress/i18n';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

/**
 * Gallery picker storing an ordered array of attachment IDs.
 *
 * @param {Object}   props
 * @param {string}   props.label    Field label.
 * @param {number[]} props.value    Attachment IDs.
 * @param {Function} props.onChange ( ids ) => void
 */
export default function GalleryField( { label, value, onChange } ) {
	const ids = value || [];
	const items = useSelect(
		( select ) => ids.map( ( id ) => select( coreStore ).getMedia( id ) ),
		[ ids.join( ',' ) ]
	);

	return (
		<div className="cb-inspired2024-editor-field">
			<label className="cb-inspired2024-editor-field__label">{ label }</label>
			<MediaUploadCheck>
				<MediaUpload
					onSelect={ ( media ) => onChange( media.map( ( m ) => m.id ) ) }
					allowedTypes={ [ 'image' ] }
					gallery
					multiple
					value={ ids }
					render={ ( { open } ) => (
						<div className="cb-inspired2024-editor-field__control">
							<div style={ { display: 'flex', flexWrap: 'wrap', gap: '8px', marginBottom: '8px' } }>
								{ items.map( ( item, i ) =>
									item ? (
										<img
											key={ ids[ i ] }
											src={ item.media_details?.sizes?.thumbnail?.source_url || item.source_url }
											alt={ item.alt_text || '' }
											style={ { width: '80px', height: '80px', objectFit: 'cover' } }
										/>
									) : null
								) }
							</div>
							<Button variant="secondary" onClick={ open }>
								{ ids.length ? __( 'Edit Gallery', 'cb-inspired2024' ) : __( 'Select Images', 'cb-inspired2024' ) }
							</Button>
							{ ids.length > 0 && (
								<Button variant="link" isDestructive onClick={ () => onChange( [] ) } style={ { marginLeft: '12px' } }>
									{ __( 'Clear', 'cb-inspired2024' ) }
								</Button>
							) }
						</div>
					) }
				/>
			</MediaUploadCheck>
		</div>
	);
}
