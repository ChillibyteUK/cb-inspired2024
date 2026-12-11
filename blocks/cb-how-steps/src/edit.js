import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import RepeaterField from '../../_shared/RepeaterField';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, steps } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB How Steps" textDomain="cb-inspired2024">
			<TextControl
				label={ __( 'Title', 'cb-inspired2024' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<RepeaterField
				label={ __( 'Steps', 'cb-inspired2024' ) }
				value={ steps }
				onChange={ ( value ) => setAttributes( { steps: value } ) }
				fields={ [
					{ name: 'stepTitle', label: __( 'Step Title', 'cb-inspired2024' ), type: 'text' },
					{ name: 'stepDetail', label: __( 'Step Detail', 'cb-inspired2024' ), type: 'textarea' },
				] }
				emptyRow={ { stepTitle: '', stepDetail: '' } }
			/>
		</EditorBlockShell>
	);
}
