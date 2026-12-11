import { __ } from '@wordpress/i18n';
import { useBlockProps, InnerBlocks, RichText, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { TextControl, TextareaControl, RadioControl, ToggleControl, Button } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { attr, layout } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Quote" textDomain="cb-inspired2024">
			<div className="cb-inspired2024-editor-field-pair cb-inspired2024-editor-field-pair--radios cb-inspired2024-editor-field-pair--single">
				<RadioControl
					label={ __( 'Layout', 'cb-inspired2024' ) }
					selected={ layout || 'banner' }
					options={ [
						{ label: 'Full-width banner', value: 'banner' },
						{ label: 'Inline (within text)', value: 'inline' },
					] }
					onChange={ ( value ) => setAttributes( { layout: value } ) }
				/>
			</div>
			<div className="cb-inspired2024-editor-field">
				<label className="cb-inspired2024-editor-field__label">{ __( 'Quote', 'cb-inspired2024' ) }</label>
				<div className="cb-inspired2024-editor-field__control">
					<InnerBlocks
						allowedBlocks={ [ 'core/paragraph', 'core/list' ] }
						template={ [ [ 'core/paragraph' ] ] }
						templateLock={ false }
					/>
				</div>
			</div>
			<TextControl
				label={ __( 'Attribution', 'cb-inspired2024' ) }
				value={ attr }
				onChange={ ( value ) => setAttributes( { attr: value } ) }
			/>
		</EditorBlockShell>
	);
}
