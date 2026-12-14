/**
 * Gemeinsame Einstell-Bausteine für alle Team-Blöcke.
 *
 * Design, Bildformat, sichtbare Angaben und Akzentfarbe werden in beiden
 * Blöcken mit denselben Komponenten eingestellt.
 */
import { __ } from '@wordpress/i18n';
import { PanelBody, ToggleControl, Button } from '@wordpress/components';
import { PanelColorSettings } from '@wordpress/block-editor';

const settings = window.esecomTeam || {};

/* Kleine Skizzen der Designs (24×18), damit die Auswahl ohne Ausprobieren verständlich ist. */
const DESIGN_ICONS = {
	card: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="10"
				y="2"
				width="28"
				height="32"
				rx="3"
				fill="none"
				stroke="currentColor"
				strokeWidth="2"
			/>
			<rect
				x="10"
				y="2"
				width="28"
				height="18"
				rx="3"
				fill="currentColor"
				opacity=".35"
			/>
			<rect
				x="14"
				y="24"
				width="20"
				height="3"
				rx="1.5"
				fill="currentColor"
			/>
			<rect
				x="14"
				y="29"
				width="14"
				height="2"
				rx="1"
				fill="currentColor"
				opacity=".6"
			/>
		</svg>
	),
	minimal: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<circle cx="24" cy="12" r="9" fill="currentColor" opacity=".35" />
			<rect
				x="14"
				y="25"
				width="20"
				height="3"
				rx="1.5"
				fill="currentColor"
			/>
			<rect
				x="17"
				y="30"
				width="14"
				height="2"
				rx="1"
				fill="currentColor"
				opacity=".6"
			/>
		</svg>
	),
	horizontal: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="3"
				y="6"
				width="17"
				height="24"
				rx="2"
				fill="currentColor"
				opacity=".35"
			/>
			<rect
				x="24"
				y="9"
				width="20"
				height="3"
				rx="1.5"
				fill="currentColor"
			/>
			<rect
				x="24"
				y="15"
				width="14"
				height="2"
				rx="1"
				fill="currentColor"
				opacity=".6"
			/>
			<rect
				x="24"
				y="21"
				width="17"
				height="2"
				rx="1"
				fill="currentColor"
				opacity=".6"
			/>
			<rect
				x="24"
				y="25"
				width="12"
				height="2"
				rx="1"
				fill="currentColor"
				opacity=".6"
			/>
		</svg>
	),
	overlay: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="10"
				y="2"
				width="28"
				height="32"
				rx="3"
				fill="currentColor"
				opacity=".35"
			/>
			<rect
				x="10"
				y="22"
				width="28"
				height="12"
				rx="0"
				fill="currentColor"
				opacity=".8"
			/>
			<rect x="14" y="25" width="18" height="3" rx="1.5" fill="#fff" />
			<rect
				x="14"
				y="30"
				width="12"
				height="2"
				rx="1"
				fill="#fff"
				opacity=".8"
			/>
		</svg>
	),
	compact: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			{ [ 4, 14, 24 ].map( ( y ) => (
				<g key={ y }>
					<circle
						cx="8"
						cy={ y + 4 }
						r="4"
						fill="currentColor"
						opacity=".35"
					/>
					<rect
						x="15"
						y={ y + 2 }
						width="14"
						height="3"
						rx="1.5"
						fill="currentColor"
					/>
					<rect
						x="32"
						y={ y + 2.5 }
						width="12"
						height="2"
						rx="1"
						fill="currentColor"
						opacity=".6"
					/>
				</g>
			) ) }
		</svg>
	),
};

const FORMAT_ICONS = {
	portrait: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="16"
				y="3"
				width="16"
				height="30"
				rx="2"
				fill="currentColor"
				opacity=".45"
			/>
		</svg>
	),
	square: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="11"
				y="5"
				width="26"
				height="26"
				rx="2"
				fill="currentColor"
				opacity=".45"
			/>
		</svg>
	),
	landscape: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="5"
				y="8"
				width="38"
				height="22"
				rx="2"
				fill="currentColor"
				opacity=".45"
			/>
		</svg>
	),
	round: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<circle cx="24" cy="18" r="13" fill="currentColor" opacity=".45" />
		</svg>
	),
	none: (
		<svg viewBox="0 0 48 36" aria-hidden="true">
			<rect
				x="11"
				y="5"
				width="26"
				height="26"
				rx="2"
				fill="none"
				stroke="currentColor"
				strokeDasharray="3 3"
				strokeWidth="2"
			/>
			<path d="M13 7l22 22" stroke="currentColor" strokeWidth="2" />
		</svg>
	),
};

export const DESIGNS = [
	{ value: 'card', label: __( 'Karte', 'esecom-team' ) },
	{ value: 'minimal', label: __( 'Minimal', 'esecom-team' ) },
	{ value: 'horizontal', label: __( 'Nebeneinander', 'esecom-team' ) },
	{ value: 'overlay', label: __( 'Overlay', 'esecom-team' ) },
	{ value: 'compact', label: __( 'Kompakte Liste', 'esecom-team' ) },
];

export const FORMATS = [
	{ value: 'portrait', label: __( 'Hochkant', 'esecom-team' ) },
	{ value: 'square', label: __( 'Quadratisch', 'esecom-team' ) },
	{ value: 'landscape', label: __( 'Querformat', 'esecom-team' ) },
	{ value: 'round', label: __( 'Rund', 'esecom-team' ) },
	{ value: 'none', label: __( 'Kein Foto', 'esecom-team' ) },
];

/**
 * Auswahl als Kacheln mit Skizze (für Design und Bildformat).
 *
 * @param {Object}   props
 * @param {string}   props.label    Überschrift.
 * @param {Array}    props.options  Optionen { value, label }.
 * @param {Object}   props.icons    Skizzen je Wert.
 * @param {string}   props.value    Aktueller Wert.
 * @param {Function} props.onChange Änderung.
 * @param {string}   props.help     Hinweis.
 */
export function TilePicker( { label, options, icons, value, onChange, help } ) {
	return (
		<div className="esecom-team-tiles">
			<p className="esecom-team-tiles__label">{ label }</p>
			<div
				className="esecom-team-tiles__grid"
				role="radiogroup"
				aria-label={ label }
			>
				{ options.map( ( option ) => (
					<Button
						key={ option.value }
						className="esecom-team-tiles__tile"
						isPressed={ value === option.value }
						role="radio"
						aria-checked={ value === option.value }
						onClick={ () => onChange( option.value ) }
					>
						{ icons[ option.value ] }
						<span>{ option.label }</span>
					</Button>
				) ) }
			</div>
			{ help && <p className="esecom-team-tiles__help">{ help }</p> }
		</div>
	);
}

/**
 * Panel „Design“: Layout und Bildformat.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block-Attribute.
 * @param {Function} props.setAttributes Setter.
 * @param {*}        props.children      Zusätzliche Einstellungen (z. B. Spalten).
 */
export function DesignPanel( { attributes, setAttributes, children } ) {
	const { design, imageFormat } = attributes;

	return (
		<PanelBody title={ __( 'Design', 'esecom-team' ) } initialOpen>
			<TilePicker
				label={ __( 'Layout', 'esecom-team' ) }
				options={ DESIGNS }
				icons={ DESIGN_ICONS }
				value={ design }
				onChange={ ( value ) => setAttributes( { design: value } ) }
			/>
			{ design !== 'compact' && (
				<TilePicker
					label={ __( 'Foto-Format', 'esecom-team' ) }
					options={
						design === 'overlay'
							? FORMATS.filter(
									( f ) =>
										! [ 'round', 'none' ].includes(
											f.value
										)
							  )
							: FORMATS
					}
					icons={ FORMAT_ICONS }
					value={ imageFormat }
					onChange={ ( value ) =>
						setAttributes( { imageFormat: value } )
					}
					help={ __(
						'Der Bildausschnitt wird je Mitarbeiter unter „Anzeige“ festgelegt.',
						'esecom-team'
					) }
				/>
			) }
			{ children }
		</PanelBody>
	);
}

/**
 * Panel „Angaben“: welche Felder sichtbar sind.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block-Attribute.
 * @param {Function} props.setAttributes Setter.
 * @param {Array}    props.extra         Weitere Schalter [{ key, label }].
 */
export function FieldsPanel( { attributes, setAttributes, extra = [] } ) {
	const toggles = [
		{ key: 'showPosition', label: __( 'Position', 'esecom-team' ) },
		{ key: 'showDepartment', label: __( 'Abteilung', 'esecom-team' ) },
		{ key: 'showLocation', label: __( 'Standort', 'esecom-team' ) },
		{
			key: 'showResponsibilities',
			label: __( 'Zuständigkeiten / Kurzinfo', 'esecom-team' ),
		},
		{ key: 'showLanguages', label: __( 'Sprachen', 'esecom-team' ) },
		{ key: 'showPhone', label: __( 'Telefon', 'esecom-team' ) },
		{ key: 'showMobile', label: __( 'Mobil', 'esecom-team' ) },
		{ key: 'showEmail', label: __( 'E-Mail', 'esecom-team' ) },
		{ key: 'showSocial', label: __( 'LinkedIn / XING', 'esecom-team' ) },
		...( settings.vcard
			? [
					{
						key: 'showVcard',
						label: __( 'vCard-Download', 'esecom-team' ),
					},
			  ]
			: [] ),
		...( settings.profilePages
			? [
					{
						key: 'showProfileLink',
						label: __( 'Link zur Profilseite', 'esecom-team' ),
					},
			  ]
			: [] ),
		...extra,
	];

	return (
		<PanelBody
			title={ __( 'Angezeigte Angaben', 'esecom-team' ) }
			initialOpen={ false }
		>
			{ toggles.map( ( toggle ) => (
				<ToggleControl
					key={ toggle.key }
					__nextHasNoMarginBottom
					label={ toggle.label }
					checked={ !! attributes[ toggle.key ] }
					onChange={ ( value ) =>
						setAttributes( { [ toggle.key ]: value } )
					}
				/>
			) ) }
		</PanelBody>
	);
}

/**
 * Akzentfarbe (überschreibt die Farbe aus den Einstellungen).
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block-Attribute.
 * @param {Function} props.setAttributes Setter.
 */
export function AccentPanel( { attributes, setAttributes } ) {
	return (
		<PanelColorSettings
			title={ __( 'Akzentfarbe', 'esecom-team' ) }
			initialOpen={ false }
			colorSettings={ [
				{
					value: attributes.accentColor || undefined,
					onChange: ( value ) =>
						setAttributes( { accentColor: value || '' } ),
					label: __( 'Links, Symbole, Filter', 'esecom-team' ),
				},
			] }
		/>
	);
}

/**
 * Link zur Mitarbeiterverwaltung.
 */
export function ManageLink() {
	return settings.adminUrl ? (
		<p className="esecom-team-manage">
			<a href={ settings.adminUrl } target="_blank" rel="noreferrer">
				{ __( 'Mitarbeiter verwalten ↗', 'esecom-team' ) }
			</a>
		</p>
	) : null;
}
