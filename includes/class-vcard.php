<?php
/**
 * Download als vCard („Kontakt speichern“).
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Liefert eine .vcf-Datei für einen veröffentlichten Mitarbeiter.
 */
class Vcard {

	public const QUERY_VAR = 'esecom_team_vcard';

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_filter( 'query_vars', array( self::class, 'query_vars' ) );
		add_action( 'template_redirect', array( self::class, 'maybe_send' ) );
	}

	/**
	 * Query-Variable bekannt machen.
	 *
	 * @param string[] $vars Variablen.
	 */
	public static function query_vars( array $vars ): array {
		$vars[] = self::QUERY_VAR;

		return $vars;
	}

	/**
	 * Download-Adresse.
	 *
	 * @param Member $member Mitarbeiter.
	 */
	public static function url( Member $member ): string {
		return add_query_arg( self::QUERY_VAR, $member->id(), home_url( '/' ) );
	}

	/**
	 * Kontakt als vCard ausliefern, wenn angefragt.
	 */
	public static function maybe_send(): void {
		$id = absint( get_query_var( self::QUERY_VAR ) );
		if ( ! $id || ! Settings::get( 'vcard' ) ) {
			return;
		}

		$member = Member::find( $id );
		if ( ! $member ) {
			status_header( 404 );
			return;
		}

		$filename = sanitize_file_name( $member->name() ) . '.vcf';

		nocache_headers();
		header( 'Content-Type: text/vcard; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		echo self::build( $member ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Klartextformat, Werte werden in build() maskiert.
		exit;
	}

	/**
	 * Inhalt im Format vCard 3.0 erzeugen.
	 *
	 * @param Member $member Mitarbeiter.
	 */
	public static function build( Member $member ): string {
		$e = static fn( $value ) => str_replace( array( '\\', ',', ';', "\r\n", "\n" ), array( '\\\\', '\,', '\;', '\n', '\n' ), (string) $value );

		$lines = array(
			'BEGIN:VCARD',
			'VERSION:3.0',
			sprintf( 'N:%s;%s;;%s;', $e( $member->get( 'last_name' ) ), $e( $member->get( 'first_name' ) ), $e( $member->get( 'title' ) ) ),
			'FN:' . $e( $member->name() ),
			'ORG:' . $e( get_bloginfo( 'name' ) ) . ( $member->term_names( Post_Type::DEPARTMENT ) ? ';' . $e( $member->term_names( Post_Type::DEPARTMENT ) ) : '' ),
		);

		$optional = array(
			'TITLE:'               => $member->get( 'position' ),
			'TEL;TYPE=WORK,VOICE:' => $member->get( 'phone' ),
			'TEL;TYPE=CELL:'       => $member->get( 'mobile' ),
			'EMAIL;TYPE=INTERNET:' => $member->get( 'email' ),
			'URL:'                 => $member->permalink() ? $member->permalink() : home_url( '/' ),
		);
		foreach ( $optional as $prefix => $value ) {
			if ( '' !== (string) $value ) {
				$lines[] = $prefix . $e( $value );
			}
		}

		if ( $member->image_id() ) {
			$file = get_attached_file( $member->image_id() );
			$path = $file ? image_get_intermediate_size( $member->image_id(), 'thumbnail' ) : false;
			$path = $path ? path_join( dirname( $file ), $path['file'] ) : $file;
			if ( $path && is_readable( $path ) ) {
				$type    = 'png' === strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) ? 'PNG' : 'JPEG';
				$lines[] = 'PHOTO;ENCODING=b;TYPE=' . $type . ':' . base64_encode( (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents, WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Foto in der vCard.
			}
		}

		$lines[] = 'END:VCARD';

		return implode( "\r\n", $lines ) . "\r\n";
	}
}
