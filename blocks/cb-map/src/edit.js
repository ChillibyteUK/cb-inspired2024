import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl, RangeControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, embed, height } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Map" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Heading (optional)', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextareaControl
				label={ __( 'Google Maps embed', 'cb-inspired2024' ) }
				help={ __( 'Paste the embed code from Google Maps (Share → Embed a map) or just its src URL. Only google.com/maps embeds are accepted.', 'cb-inspired2024' ) }
				value={ embed }
				onChange={ ( value ) => setAttributes( { embed: value } ) }
				rows={ 4 }
			/>
			<RangeControl
				label={ __( 'Height (px)', 'cb-inspired2024' ) }
				value={ height }
				min={ 250 }
				max={ 800 }
				onChange={ ( value ) => setAttributes( { height: value } ) }
			/>
		</EditorBlockShell>
	);
}
