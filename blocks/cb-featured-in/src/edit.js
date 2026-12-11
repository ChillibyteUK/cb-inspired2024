import { __ } from '@wordpress/i18n';
import { useBlockProps, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { logosIds } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Featured In" textDomain="cb-inspired2024">
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Logos', 'cb-inspired2024' ) }</label>
				<MediaUploadCheck>
					<MediaUpload
						onSelect={ ( media ) => setAttributes( { logosIds: media.map( ( item ) => item.id ) } ) }
						allowedTypes={ [ 'image' ] }
						gallery
						multiple
						value={ logosIds }
						render={ ( { open } ) => (
							<div className="cb-inspired2024-editor-field__control">
								<p>
									{ logosIds.length
										? logosIds.length + ' ' + __( 'image(s) selected', 'cb-inspired2024' )
										: __( 'No images selected', 'cb-inspired2024' ) }
								</p>
								<Button variant="secondary" onClick={ open }>
									{ logosIds.length ? __( 'Edit Gallery', 'cb-inspired2024' ) : __( 'Select Images', 'cb-inspired2024' ) }
								</Button>
							</div>
						) }
					/>
				</MediaUploadCheck>
			</div>
		</EditorBlockShell>
	);
}
