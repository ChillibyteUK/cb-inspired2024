import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { clientId } ) {
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Portfolio" textDomain="cb-inspired2024">
			<p>{ __( 'This block has no fields. It shows a slider of the latest Portfolio items.', 'cb-inspired2024' ) }</p>
		</EditorBlockShell>
	);
}
