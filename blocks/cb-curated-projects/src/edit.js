import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import PostTypePicker from '../../_shared/PostTypePicker';
import EditorBlockShell from '../../_shared/EditorBlockShell';

// The old ACF relationship field was rendered as at most 3 projects
// (1 featured + 2 stacked), so the editor offers three ordered slots.
const SLOTS = 3;

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, subtitle, projectsIds } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	const setSlot = ( index, id ) => {
		const next = Array.from( { length: SLOTS }, ( _, i ) => ( projectsIds || [] )[ i ] || 0 );
		next[ index ] = id;
		setAttributes( { projectsIds: next.filter( Boolean ) } );
	};

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Curated Projects" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextControl
				label={ __( 'Subtitle', 'cb-inspired2024' ) }
				value={ subtitle }
				onChange={ ( value ) => setAttributes( { subtitle: value } ) }
			/>
			{ Array.from( { length: SLOTS }, ( _, index ) => (
				<PostTypePicker
					key={ index }
					label={ index === 0 ? __( 'Projects: featured', 'cb-inspired2024' ) : `${ __( 'Projects: stacked', 'cb-inspired2024' ) } ${ index }` }
					postType="portfolio"
					value={ ( projectsIds || [] )[ index ] || 0 }
					onChange={ ( id ) => setSlot( index, id ) }
				/>
			) ) }
		</EditorBlockShell>
	);
}
