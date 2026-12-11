import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import RepeaterField from '../../_shared/RepeaterField';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, testimonials } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB LP Testimonial" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<RepeaterField
				label={ __( 'Testimonials', 'cb-inspired2024' ) }
				value={ testimonials }
				onChange={ ( rows ) => setAttributes( { testimonials: rows } ) }
				layout="column"
				fields={ [
					{ name: 'content', label: __( 'Content', 'cb-inspired2024' ), type: 'textarea' },
					{ name: 'name', label: __( 'Name', 'cb-inspired2024' ), type: 'text' },
					{ name: 'location', label: __( 'Location', 'cb-inspired2024' ), type: 'text' },
				] }
				emptyRow={ { content: '', name: '', location: '' } }
			/>
		</EditorBlockShell>
	);
}
