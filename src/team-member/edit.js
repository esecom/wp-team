import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	ComboboxControl,
	TextControl,
	Placeholder,
	Spinner,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';
import {
	DesignPanel,
	FieldsPanel,
	AccentPanel,
	ManageLink,
} from '../shared/controls';

/**
 * Auswahl eines Mitarbeiters mit Suche.
 *
 * @param {Object}   props
 * @param {number}   props.value    Gewählte ID.
 * @param {Function} props.onChange Änderung.
 */
function MemberPicker( { value, onChange } ) {
	const members = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'postType',
				'esecom_team_member',
				{
					per_page: -1,
					status: 'publish',
					orderby: 'title',
					order: 'asc',
					_fields: 'id,title,meta',
				}
			),
		[]
	);

	if ( ! members ) {
		return <Spinner />;
	}

	return (
		<ComboboxControl
			__nextHasNoMarginBottom
			label={ __( 'Staff member', 'esecom-team' ) }
			value={ value || null }
			onChange={ ( id ) => onChange( Number( id ) || 0 ) }
			options={ members.map( ( m ) => ( {
				value: m.id,
				label: [ m.title?.rendered, m.meta?.esecom_team_position ]
					.filter( Boolean )
					.join( ' – ' ),
			} ) ) }
			help={
				members.length
					? __( 'Type to search.', 'esecom-team' )
					: __( 'No staff members created yet.', 'esecom-team' )
			}
		/>
	);
}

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
