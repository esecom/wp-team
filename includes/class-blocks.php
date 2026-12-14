<?php
/**
 * Registrierung der Blöcke „Team-Übersicht“ und „Mitarbeiter“.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Blöcke und gemeinsame Assets.
 */
class Blocks {

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_action( 'init', array( self::class, 'register' ) );
		add_filter( 'block_categories_all', array( self::class, 'category' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'editor_data' ) );
	}

	/**
	 * Gemeinsames Stylesheet (Karten, Designs, Bildformate) und Blöcke registrieren.
	 */
	public static function register(): void {
		wp_register_style(
			'esecom-team',
			ESECOM_TEAM_URL . 'assets/css/team.css',
			array(),
			ESECOM_TEAM_VERSION
		);
		wp_add_inline_style(
			'esecom-team',
			sprintf( ':root{--esecom-team-accent:%s}', sanitize_hex_color( (string) Settings::get( 'accent' ) ) )
		);

		register_block_type( ESECOM_TEAM_DIR . 'build/team-list' );
		register_block_type( ESECOM_TEAM_DIR . 'build/team-member' );

		// Übersetzungen der Editor-Oberfläche (Sprachpakete von WordPress.org haben Vorrang).
		foreach ( array( 'esecom-team-team-list-editor-script', 'esecom-team-team-member-editor-script' ) as $handle ) {
			wp_set_script_translations( $handle, 'esecom-team', ESECOM_TEAM_DIR . 'languages' );
		}
	}

	/**
	 * Eigene Kategorie im Block-Inserter.
	 *
	 * @param array $categories Kategorien.
	 */
	public static function category( array $categories ): array {
		array_unshift(
			$categories,
			array(
				'slug'  => 'esecom',
				'title' => __( 'ES eCommerce', 'esecom-team' ),
				'icon'  => null,
			)
		);

		return $categories;
	}

	/**
	 * Einstellungen, die die Block-Oberfläche braucht.
	 */
	public static function editor_data(): void {
		$data = array(
			'vcard'        => (bool) Settings::get( 'vcard' ),
			'profilePages' => (bool) Settings::get( 'profile_pages' ),
			'adminUrl'     => admin_url( 'edit.php?post_type=' . Post_Type::NAME ),
		);

		wp_add_inline_script(
			'esecom-team-team-list-editor-script',
			'window.esecomTeam = ' . wp_json_encode( $data ) . ';',
			'before'
		);
		wp_add_inline_script(
			'esecom-team-team-member-editor-script',
			'window.esecomTeam = ' . wp_json_encode( $data ) . ';',
			'before'
		);
	}
}
