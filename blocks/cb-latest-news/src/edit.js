import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { clientId } ) {
	const blockProps = useBlockProps( { className: 'container cb-inspired2024-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Latest News" textDomain="cb-inspired2024">
			<p>{ __( 'Shows the three most recent posts. This block has no fields.', 'cb-inspired2024' ) }</p>
		</EditorBlockShell>
	);
}
