import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';

/**
 * Document sidebar panels for portfolio post meta:
 *  - "Gallery": `gallery` (attachment IDs) — replaces the ACF gallery field.
 *  - "Side panel": `panel_logos` (attachment IDs) and `panel_credits` ({ label, name, url } rows) — what
 *    shows in the credits panel beside the write-up on the single portfolio page.
 */

function useMeta() {
	const [ meta, setMeta ] = useEntityProp( 'postType', 'portfolio', 'meta' );
	return [ meta || {}, ( key, value ) => setMeta( { ...meta, [ key ]: value } ) ];
}

function MetaImagesField( { metaKey, label, help, addLabel, editLabel } ) {
	const [ meta, setKey ] = useMeta();
	const ids = meta[ metaKey ] || [];
	const media = useSelect(
		( select ) => ids.map( ( id ) => select( 'core' ).getMedia( id ) ),
		[ ids.join( ',' ) ]
	);
	const setIds = ( next ) => setKey( metaKey, next );

	return (
		<div style={ { marginBottom: 16 } }>
			{ label && <strong style={ { display: 'block', marginBottom: 4 } }>{ label }</strong> }
			{ help && <p style={ { marginTop: 0, fontSize: 12, color: '#757575' } }>{ help }</p> }
			<div style={ { display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: 4, marginBottom: 8 } }>
				{ media.map( ( m, i ) => (
					<div key={ ids[ i ] } style={ { position: 'relative' } }>
						{ m ? (
							<img
								src={ m.media_details?.sizes?.thumbnail?.source_url || m.source_url }
								alt=""
								style={ { width: '100%', aspectRatio: '1', objectFit: 'contain', background: '#f0f0f0', display: 'block' } }
							/>
						) : (
							<div style={ { aspectRatio: '1', background: '#ddd' } } />
						) }
						<Button
							icon="no-alt"
							label={ __( 'Remove', 'cb-inspired2024' ) }
							size="small"
							onClick={ () => setIds( ids.filter( ( id ) => id !== ids[ i ] ) ) }
							style={ { position: 'absolute', top: 0, right: 0, background: '#fff', minWidth: 20, height: 20, padding: 0 } }
						/>
					</div>
				) ) }
			</div>
			<MediaUploadCheck>
				<MediaUpload
					onSelect={ ( sel ) => setIds( sel.map( ( m ) => m.id ) ) }
					allowedTypes={ [ 'image' ] }
					multiple
					gallery
					addToGallery={ false }
					value={ ids }
					render={ ( { open } ) => (
						<Button variant="secondary" onClick={ open }>
							{ ids.length ? editLabel : addLabel }
						</Button>
					) }
				/>
			</MediaUploadCheck>
		</div>
	);
}

function CreditsField() {
	const [ meta, setKey ] = useMeta();
	const rows = meta.panel_credits || [];
	const setRows = ( next ) => setKey( 'panel_credits', next );
	const update = ( i, patch ) => setRows( rows.map( ( r, n ) => ( n === i ? { ...r, ...patch } : r ) ) );

	return (
		<div>
			<strong style={ { display: 'block', marginBottom: 4 } }>{ __( 'Credits', 'cb-inspired2024' ) }</strong>
			<p style={ { marginTop: 0, fontSize: 12, color: '#757575' } }>
				{ __( 'Shown under the logos. Link is optional.', 'cb-inspired2024' ) }
			</p>
			{ rows.map( ( row, i ) => (
				<div key={ i } style={ { border: '1px solid #ddd', padding: 8, marginBottom: 8 } }>
					<TextControl
						__nextHasNoMarginBottom
						label={ __( 'Role', 'cb-inspired2024' ) }
						placeholder="Photography"
						value={ row.label || '' }
						onChange={ ( v ) => update( i, { label: v } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						label={ __( 'Name', 'cb-inspired2024' ) }
						value={ row.name || '' }
						onChange={ ( v ) => update( i, { name: v } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						label={ __( 'Link', 'cb-inspired2024' ) }
						type="url"
						placeholder="https://"
						value={ row.url || '' }
						onChange={ ( v ) => update( i, { url: v } ) }
					/>
					<Button
						variant="link"
						isDestructive
						onClick={ () => setRows( rows.filter( ( r, n ) => n !== i ) ) }
						style={ { marginTop: 8 } }
					>
						{ __( 'Remove credit', 'cb-inspired2024' ) }
					</Button>
				</div>
			) ) }
			<Button variant="secondary" onClick={ () => setRows( [ ...rows, { label: '', name: '', url: '' } ] ) }>
				{ __( 'Add credit', 'cb-inspired2024' ) }
			</Button>
		</div>
	);
}

function PortfolioPanels() {
	const postType = useSelect( ( select ) => select( 'core/editor' ).getCurrentPostType(), [] );
	if ( 'portfolio' !== postType ) {
		return null;
	}
	return (
		<>
			<PluginDocumentSettingPanel name="cb-portfolio-gallery" title={ __( 'Gallery', 'cb-inspired2024' ) } initialOpen>
				<MetaImagesField
					metaKey="gallery"
					addLabel={ __( 'Select images', 'cb-inspired2024' ) }
					editLabel={ __( 'Edit gallery (add / reorder)', 'cb-inspired2024' ) }
				/>
			</PluginDocumentSettingPanel>
			<PluginDocumentSettingPanel name="cb-portfolio-side-panel" title={ __( 'Side panel', 'cb-inspired2024' ) } initialOpen>
				<MetaImagesField
					metaKey="panel_logos"
					label={ __( 'Logos', 'cb-inspired2024' ) }
					help={ __( 'Award badges or partner logos, shown at the top of the panel beside the text.', 'cb-inspired2024' ) }
					addLabel={ __( 'Select logos', 'cb-inspired2024' ) }
					editLabel={ __( 'Edit logos (add / reorder)', 'cb-inspired2024' ) }
				/>
				<CreditsField />
			</PluginDocumentSettingPanel>
		</>
	);
}

registerPlugin( 'cb-portfolio-gallery', { render: PortfolioPanels } );
