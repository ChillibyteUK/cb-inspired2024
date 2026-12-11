import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { clientId } ) {
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Awards Slider" textDomain="cb-inspired2024">
			<p>{ __( 'This block has no fields. It shows the Badges gallery from Site Settings as a slider.', 'cb-inspired2024' ) }</p>
		</EditorBlockShell>
	);
}
