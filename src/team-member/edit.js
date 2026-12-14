import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, Placeholder } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import {
	DesignPanel,
	FieldsPanel,
	AccentPanel,
	ManageLink,
	MemberPicker,
} from '../shared/controls';

export default function Edit( { attributes, setAttributes } ) {
	const { memberId, heading } = attributes;
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title={ __( 'Staff member', 'esecom-team' ) }>
					<MemberPicker
						value={ memberId }
						onChange={ ( id ) => setAttributes( { memberId: id } ) }
					/>
					<TextControl
						__nextHasNoMarginBottom
						label={ __(
							'Small heading (optional)',
							'esecom-team'
						) }
						value={ heading }
						placeholder={ __(
							'e.g. Your contact person',
							'esecom-team'
						) }
						onChange={ ( value ) =>
							setAttributes( { heading: value } )
						}
					/>
					<ManageLink />
				</PanelBody>
				<DesignPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<FieldsPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
					extra={ [
						{
							key: 'showBio',
							label: __( 'Detailed description', 'esecom-team' ),
						},
					] }
				/>
				<AccentPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			{ memberId ? (
				<ServerSideRender
					block="esecom-team/team-member"
					attributes={ attributes }
				/>
			) : (
				<Placeholder
					icon="id-alt"
					label={ __( 'Staff member', 'esecom-team' ) }
					instructions={ __(
						'Choose who should be shown here.',
						'esecom-team'
					) }
				>
					<div style={ { minWidth: 280 } }>
						<MemberPicker
							value={ memberId }
							onChange={ ( id ) =>
								setAttributes( { memberId: id } )
							}
						/>
					</div>
				</Placeholder>
			) }
		</div>
	);
}
