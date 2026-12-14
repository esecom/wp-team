<?php
/**
 * Felder eines Mitarbeiters und Zugriff darauf.
 *
 * Die Felddefinition ist die einzige Quelle für Meta-Box, REST-Registrierung,
 * Ausgabe und vCard.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

use WP_Post;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ein Mitarbeiter (Lese-Objekt über einem Beitrag).
 */
class Member {

	public const META_PREFIX = 'esecom_team_';

	/**
	 * Beitrag.
	 *
	 * @var WP_Post
	 */
	private WP_Post $post;

	/**
	 * Felddefinitionen, gruppiert für die Pflegemaske.
	 *
	 * Typen: text, email, tel, url, textarea, select, checkbox.
	 *
	 * @return array<string, array{label: string, fields: array<string, array<string, mixed>>}>
	 */
	public static function field_groups(): array {
		return array(
			'person'  => array(
				'label'  => __( 'Person', 'esecom-team' ),
				'fields' => array(
					'salutation' => array(
						'label'   => __( 'Salutation', 'esecom-team' ),
						'type'    => 'select',
						'options' => array(
							''     => __( '– none –', 'esecom-team' ),
							'frau' => __( 'Ms.', 'esecom-team' ),
							'herr' => __( 'Mr.', 'esecom-team' ),
						),
						'width'   => 'quarter',
					),
					'title'      => array(
						'label'       => __( 'Title', 'esecom-team' ),
						'type'        => 'text',
						'placeholder' => __( 'e.g. Dr.', 'esecom-team' ),
						'width'       => 'quarter',
					),
					'first_name' => array(
						'label'    => __( 'First name', 'esecom-team' ),
						'type'     => 'text',
						'required' => true,
						'width'    => 'quarter',
					),
					'last_name'  => array(
						'label'    => __( 'Last name', 'esecom-team' ),
						'type'     => 'text',
						'required' => true,
						'width'    => 'quarter',
					),
				),
			),
			'role'    => array(
				'label'  => __( 'Role', 'esecom-team' ),
				'fields' => array(
					'position'         => array(
						'label'       => __( 'Position', 'esecom-team' ),
						'type'        => 'text',
						'placeholder' => __( 'e.g. Head of Sales', 'esecom-team' ),
						'width'       => 'full',
					),
					'responsibilities' => array(
						'label'       => __( 'Responsibilities / short info', 'esecom-team' ),
						'type'        => 'textarea',
						'placeholder' => __( 'One or two sentences, shown in the team overview.', 'esecom-team' ),
						'width'       => 'full',
					),
					'languages'        => array(
						'label'       => __( 'Languages', 'esecom-team' ),
						'type'        => 'text',
						'placeholder' => __( 'e.g. English, German', 'esecom-team' ),
						'width'       => 'full',
					),
				),
			),
			'contact' => array(
				'label'  => __( 'Contact', 'esecom-team' ),
				'fields' => array(
					'phone'    => array(
						'label'       => __( 'Phone', 'esecom-team' ),
						'type'        => 'tel',
						'placeholder' => '+49 2864 1234-0',
						'width'       => 'half',
					),
					'mobile'   => array(
						'label'       => __( 'Mobile', 'esecom-team' ),
						'type'        => 'tel',
						'placeholder' => '+49 170 1234567',
						'width'       => 'half',
					),
					'email'    => array(
						'label' => __( 'Email', 'esecom-team' ),
						'type'  => 'email',
						'width' => 'full',
					),
					'linkedin' => array(
						'label'       => __( 'LinkedIn', 'esecom-team' ),
						'type'        => 'url',
						'placeholder' => 'https://www.linkedin.com/in/…',
						'width'       => 'half',
					),
					'xing'     => array(
						'label'       => __( 'XING', 'esecom-team' ),
						'type'        => 'url',
						'placeholder' => 'https://www.xing.com/profile/…',
						'width'       => 'half',
					),
				),
			),
			'display' => array(
				'label'  => __( 'Display', 'esecom-team' ),
				'fields' => array(
					'image_focus' => array(
						'label'       => __( 'Photo focus', 'esecom-team' ),
						'type'        => 'select',
						'options'     => array(
							'top'    => __( 'Top (keeps the head visible)', 'esecom-team' ),
							'center' => __( 'Center', 'esecom-team' ),
							'bottom' => __( 'Bottom', 'esecom-team' ),
						),
						'default'     => 'top',
						'description' => __( 'Important when the photo is cropped square or landscape.', 'esecom-team' ),
						'width'       => 'half',
					),
					'hidden'      => array(
						'label'       => __( 'Hide in team overviews', 'esecom-team' ),
						'type'        => 'checkbox',
						'description' => __( 'Then only shown in the single staff member block, e.g. for contact persons who should not appear in the team grid.', 'esecom-team' ),
						'width'       => 'half',
					),
				),
			),
		);
	}

	/**
	 * Alle Felder flach.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function fields(): array {
		$fields = array();
		foreach ( self::field_groups() as $group ) {
			$fields = array_merge( $fields, $group['fields'] );
		}

		return $fields;
	}

	/**
	 * Meta-Schlüssel eines Feldes.
	 *
	 * @param string $field Feldname.
	 */
	public static function meta_key( string $field ): string {
		return self::META_PREFIX . $field;
	}

	/**
	 * Wert passend zum Feldtyp bereinigen.
	 *
	 * @param string $type  Feldtyp.
	 * @param mixed  $value Rohwert.
	 * @param array  $def   Felddefinition.
	 * @return string|bool
	 */
	public static function sanitize_value( string $type, $value, array $def = array() ) {
		$value = is_scalar( $value ) ? (string) $value : '';

		switch ( $type ) {
			case 'email':
				return sanitize_email( $value );
			case 'url':
				return esc_url_raw( $value );
			case 'textarea':
				return sanitize_textarea_field( $value );
			case 'tel':
				return preg_replace( '/[^0-9+\-\/() ]/', '', sanitize_text_field( $value ) );
			case 'checkbox':
				return '' !== $value && '0' !== $value;
			case 'select':
				$options = $def['options'] ?? array();
				return array_key_exists( $value, $options ) ? $value : (string) ( $def['default'] ?? '' );
			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Konstruktor.
	 *
	 * @param WP_Post $post Mitarbeiter-Beitrag.
	 */
	public function __construct( WP_Post $post ) {
		$this->post = $post;
	}

	/**
	 * Mitarbeiter per ID laden.
	 *
	 * @param int $id Beitrags-ID.
	 */
	public static function find( int $id ): ?self {
		$post = get_post( $id );

		return ( $post && Post_Type::NAME === $post->post_type && 'publish' === $post->post_status ) ? new self( $post ) : null;
	}

	/**
	 * Beitrags-ID.
	 */
	public function id(): int {
		return (int) $this->post->ID;
	}

	/**
	 * Rohwert eines Feldes.
	 *
	 * @param string $field Feldname.
	 * @return mixed
	 */
	public function get( string $field ) {
		$value = get_post_meta( $this->post->ID, self::meta_key( $field ), true );
		$def   = self::fields()[ $field ] ?? array();

		if ( '' === $value && isset( $def['default'] ) ) {
			return $def['default'];
		}

		return $value;
	}

	/**
	 * Vollständiger Name inkl. Titel.
	 */
	public function name(): string {
		$parts = array_filter(
			array(
				(string) $this->get( 'title' ),
				(string) $this->get( 'first_name' ),
				(string) $this->get( 'last_name' ),
			)
		);

		return $parts ? implode( ' ', $parts ) : get_the_title( $this->post );
	}

	/**
	 * Initialen für das Platzhalterbild.
	 */
	public function initials(): string {
		$first = (string) $this->get( 'first_name' );
		$last  = (string) $this->get( 'last_name' );

		if ( '' === $first && '' === $last ) {
			$words = preg_split( '/\s+/', get_the_title( $this->post ) );
			$first = $words[0] ?? '';
			$last  = count( $words ) > 1 ? end( $words ) : '';
		}

		return mb_strtoupper( mb_substr( $first, 0, 1 ) . mb_substr( $last, 0, 1 ) );
	}

	/**
	 * Begriffe einer Taxonomie (Abteilung, Standort).
	 *
	 * @param string $taxonomy Taxonomie.
	 * @return \WP_Term[]
	 */
	public function terms( string $taxonomy ): array {
		$terms = get_the_terms( $this->post, $taxonomy );

		return is_array( $terms ) ? $terms : array();
	}

	/**
	 * Namen der Begriffe als Text.
	 *
	 * @param string $taxonomy Taxonomie.
	 */
	public function term_names( string $taxonomy ): string {
		return implode( ', ', wp_list_pluck( $this->terms( $taxonomy ), 'name' ) );
	}

	/**
	 * Foto-ID (Beitragsbild).
	 */
	public function image_id(): int {
		return (int) get_post_thumbnail_id( $this->post );
	}

	/**
	 * Ausführliche Beschreibung (Editor-Inhalt).
	 */
	public function bio(): string {
		return (string) $this->post->post_content;
	}

	/**
	 * Link zur Profilseite oder leer, wenn Profilseiten aus sind.
	 */
	public function permalink(): string {
		return Settings::get( 'profile_pages' ) ? (string) get_permalink( $this->post ) : '';
	}

	/**
	 * Telefonnummer als tel:-Ziel.
	 *
	 * @param string $number Nummer wie gepflegt.
	 */
	public static function tel_href( string $number ): string {
		$clean = preg_replace( '/\(0\)/', '', $number );
		$clean = preg_replace( '/[^0-9+]/', '', (string) $clean );

		return 'tel:' . $clean;
	}
}
