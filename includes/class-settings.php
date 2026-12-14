<?php
/**
 * Plugin-Einstellungen (eine Option als Array).
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Zugriff auf die Einstellungen mit Standardwerten.
 */
class Settings {

	public const OPTION = 'esecom_team_settings';

	/**
	 * Standardwerte.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults(): array {
		return array(
			'profile_pages' => true,
			'slug'          => 'team',
			'vcard'         => true,
			'accent'        => '#1d4ed8',
			'delete_data'   => false,
		);
	}

	/**
	 * Alle Einstellungen.
	 *
	 * @return array<string, mixed>
	 */
	public static function all(): array {
		$saved = get_option( self::OPTION, array() );

		return array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Einzelne Einstellung.
	 *
	 * @param string $key Schlüssel.
	 * @return mixed
	 */
	public static function get( string $key ) {
		$all = self::all();

		return $all[ $key ] ?? null;
	}

	/**
	 * Eingaben aus dem Formular bereinigen.
	 *
	 * @param mixed $input Rohdaten.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : array();
		$slug  = sanitize_title( $input['slug'] ?? '' );
		$color = sanitize_hex_color( $input['accent'] ?? '' );

		$clean = array(
			'profile_pages' => ! empty( $input['profile_pages'] ),
			'slug'          => '' !== $slug ? $slug : 'team',
			'vcard'         => ! empty( $input['vcard'] ),
			'accent'        => $color ? $color : self::defaults()['accent'],
			'delete_data'   => ! empty( $input['delete_data'] ),
		);

		$old = self::all();
		if ( $old['slug'] !== $clean['slug'] || $old['profile_pages'] !== $clean['profile_pages'] ) {
			// Permalinks nach dem Speichern neu aufbauen lassen.
			update_option( 'esecom_team_flush_rewrite', 1 );
		}

		return $clean;
	}
}
