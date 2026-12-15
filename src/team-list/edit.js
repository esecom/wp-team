import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
	CheckboxControl,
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
	MemberListPicker,
} from '../shared/controls';

/**
 * Mehrfachauswahl von Begriffen (Abteilungen, Standorte) als Checkboxen.
 *
 * @param {Object}   props
 * @param {string}   props.taxonomy Taxonomie.
 * @param {number[]} props.value    Gewählte IDs.
 * @param {Function} props.onChange Änderung.
 * @param {string}   props.help     Hinweis.
 */
function TermChecklist( { taxonomy, value, onChange, help } ) {
	const terms = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'taxonomy', taxonomy, {
				per_page: -1,
				orderby: 'name',
				context: 'view',
			} ),
		[ taxonomy ]
	);

	if ( ! terms ) {
		return <Spinner />;
	}
	if ( ! terms.length ) {
		return (
			<p className="esecom-team-tiles__help">
				{ __( 'None created yet.', 'esecom-team' ) }
			</p>
		);
	}

	return (
		<div className="esecom-team-checklist">
			{ terms.map( ( term ) => (
				<CheckboxControl
					key={ term.id }
					__nextHasNoMarginBottom
					label={ `${ term.name } (${ term.count })` }
					checked={ value.includes( term.id ) }
					onChange={ ( checked ) =>
						onChange(
							checked
								? [ ...value, term.id ]
								: value.filter( ( id ) => id !== term.id )
						)
					}
				/>
			) ) }
			{ help && <p className="esecom-team-tiles__help">{ help }</p> }
		</div>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		departments,
		locations,
		extraMembers,
		orderBy,
		limit,
		columns,
		showFilter,
		showSearch,
		groupByDepartment,
		groupHeadingTag,
		design,
		mobileSlider,
	} = attributes;

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<DesignPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				>
					{ design !== 'compact' && (
						<RangeControl
							__nextHasNoMarginBottom
							label={ __( 'Columns', 'esecom-team' ) }
							value={ columns }
							min={ 1 }
							max={ 6 }
							onChange={ ( value ) =>
								setAttributes( { columns: value } )
							}
							help={ __(
								'Fewer columns are used automatically on narrow screens.',
								'esecom-team'
							) }
						/>
					) }
					{ design !== 'compact' && (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Swipe sideways on phones',
								'esecom-team'
							) }
							help={ __(
								'On narrow screens the cards sit side by side and can be swiped instead of stacked.',
								'esecom-team'
							) }
							checked={ mobileSlider }
							onChange={ ( value ) =>
								setAttributes( { mobileSlider: value } )
							}
						/>
					) }
				</DesignPanel>

				<PanelBody
					title={ __( 'Selection & sorting', 'esecom-team' ) }
					initialOpen={ false }
				>
					<ManageLink />
					<p className="esecom-team-tiles__label">
						{ __( 'Departments', 'esecom-team' ) }
					</p>
					<TermChecklist
						taxonomy="esecom_team_department"
						value={ departments }
						onChange={ ( value ) =>
							setAttributes( { departments: value } )
						}
						help={ __(
							'Nothing selected = all departments.',
							'esecom-team'
						) }
					/>
					<p className="esecom-team-tiles__label">
						{ __( 'Locations', 'esecom-team' ) }
					</p>
					<TermChecklist
						taxonomy="esecom_team_location"
						value={ locations }
						onChange={ ( value ) =>
							setAttributes( { locations: value } )
						}
						help={ __(
							'Nothing selected = all locations.',
							'esecom-team'
						) }
					/>
					<MemberListPicker
						label={ __(
							'Additional staff members',
							'esecom-team'
						) }
						value={ extraMembers }
						onChange={ ( value ) =>
							setAttributes( { extraMembers: value } )
						}
						help={ __(
							'Shown in addition to the selection above, e.g. all of sales plus the managing director.',
							'esecom-team'
						) }
					/>
					<SelectControl
						__nextHasNoMarginBottom
						label={ __( 'Sorting', 'esecom-team' ) }
						value={ orderBy }
						options={ [
							{
								value: 'manual',
								label: __(
									'Custom order (Team → Order)',
									'esecom-team'
								),
							},
							{
								value: 'last_name',
								label: __( 'Last name A–Z', 'esecom-team' ),
							},
							{
								value: 'first_name',
								label: __( 'First name A–Z', 'esecom-team' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { orderBy: value } )
						}
					/>
					<RangeControl
						__nextHasNoMarginBottom
						label={ __(
							'Maximum number (0 = all)',
							'esecom-team'
						) }
						value={ limit }
						min={ 0 }
						max={ 50 }
						onChange={ ( value ) =>
							setAttributes( { limit: value || 0 } )
						}
					/>
				</PanelBody>

				<PanelBody
					title={ __( 'Filter & grouping', 'esecom-team' ) }
					initialOpen={ false }
				>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Department filter buttons',
							'esecom-team'
						) }
						checked={ showFilter }
						onChange={ ( value ) =>
							setAttributes( { showFilter: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show search field', 'esecom-team' ) }
						checked={ showSearch }
						onChange={ ( value ) =>
							setAttributes( { showSearch: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Group by department (with headings)',
							'esecom-team'
						) }
						checked={ groupByDepartment }
						onChange={ ( value ) =>
							setAttributes( { groupByDepartment: value } )
						}
					/>
					{ groupByDepartment && (
						<SelectControl
							__nextHasNoMarginBottom
							label={ __( 'Group heading level', 'esecom-team' ) }
							value={ groupHeadingTag }
							options={ [
								{ value: 'h2', label: 'H2' },
								{ value: 'h3', label: 'H3' },
								{ value: 'h4', label: 'H4' },
							] }
							onChange={ ( value ) =>
								setAttributes( { groupHeadingTag: value } )
							}
						/>
					) }
				</PanelBody>

				<FieldsPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<AccentPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			<ServerSideRender
				block="esecom-team/team-list"
				attributes={ attributes }
			/>
		</div>
	);
}
